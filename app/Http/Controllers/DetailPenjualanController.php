<?php

namespace App\Http\Controllers;

use App\Models\detailpenjualan;
use App\Models\penjualan;
use App\Models\produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class detailpenjualanController extends Controller
{

    public function create()
    {
        $penjualans = penjualan::all();
        $produks = produk::all();
        return view('layouts.detailpenjualan.create', compact('penjualans', 'produks'));
    }


    public function store(Request $request)
    {

        $validated = $request->validate([
            'idpenjualan' => 'required|exists:penjualans,id',
            'idproduk' => 'required|exists:produks,id',
            'jumlahproduk' => 'required|integer|min:1',
            'diskon' => 'nullable|numeric|min:0|max:99',
        ]);


        $produk = produk::findOrFail($validated['idproduk']);


        $harga_satuan = $produk->harga;
        $diskon = isset($validated['diskon']) ? $validated['diskon'] : 0;
        $harga_setelah_diskon = $harga_satuan - ($harga_satuan * ($diskon / 100));


        $subtotal = $harga_setelah_diskon * $validated['jumlahproduk'];


        if ($produk->stok < $validated['jumlahproduk']) {
            return redirect()->back()->withInput()->with('error', 'Stok tidak cukup untuk produk "' . $produk->namaproduk . '". Stok tersedia: ' . $produk->stok);
        }


        DB::transaction(function () use ($validated, $diskon, $subtotal, $produk) {

            $produk->decrement('stok', $validated['jumlahproduk']);


            detailpenjualan::create([
                'idpenjualan' => $validated['idpenjualan'],
                'idproduk' => $validated['idproduk'],
                'jumlahproduk' => $validated['jumlahproduk'],
                'diskon' => $diskon,
                'subtotal' => $subtotal,
            ]);
        });

        return redirect()->route('detailpenjualan.index')->with('success', 'Detail penjualan berhasil ditambahkan');
    }

    public function index()
    {
        $detailPenjualans = detailpenjualan::with('penjualan', 'produk')->get();
        return view('layouts.detailpenjualan.index', compact('detailPenjualans'));
    }

    public function struk($id)
    {
        $penjualanData = penjualan::with('pelanggan', 'detailpenjualans.produk')->find($id);
        if (!$penjualanData) {
            return redirect()->route('detailpenjualan.index')->with('error', 'Penjualan tidak ditemukan');
        }

        return view('layouts.detailpenjualan.struk', ['penjualan' => $penjualanData]);
    }


    public function show($id)
    {
        $detailPenjualan = detailpenjualan::find($id);
        if (!$detailPenjualan) {
            return response()->json([
                'message' => 'Detail penjualan tidak ditemukan'
            ], 404);
        }
        return response()->json([
            'message' => 'Detail penjualan ditemukan',
            'data' => $detailPenjualan
        ]);
    }


    public function update(Request $request, $id)
    {

        $validated = $request->validate([
            'idpenjualan' => 'required|exists:penjualans,id',
            'idproduk' => 'required|exists:produks,id',
            'jumlahproduk' => 'required|integer|min:1',
            'diskon' => 'nullable|numeric|min:0|max:99',
        ]);

        $detailPenjualan = detailpenjualan::find($id);
        if (!$detailPenjualan) {
            return response()->json([
                'message' => 'Detail penjualan tidak ditemukan'
            ], 404);
        }

        $newProduk = produk::findOrFail($validated['idproduk']);
        $newQty = $validated['jumlahproduk'];
        $newDiskon = isset($validated['diskon']) ? $validated['diskon'] : 0;
        $harga_satuan = $newProduk->harga;
        $harga_setelah_diskon = $harga_satuan - ($harga_satuan * ($newDiskon / 100));
        $subtotal = $harga_setelah_diskon * $newQty;


        try {
            DB::transaction(function () use ($detailPenjualan, $newProduk, $newQty, $newDiskon, $subtotal) {
                $oldProduk = produk::find($detailPenjualan->idproduk);
                $oldQty = $detailPenjualan->jumlahproduk;

                if ($oldProduk && $oldProduk->id == $newProduk->id) {

                    $diff = $newQty - $oldQty;
                    if ($diff > 0) {
                        if ($newProduk->stok < $diff) {
                            throw new \Exception('Stok tidak cukup untuk produk "' . $newProduk->namaproduk . '". Stok tersedia: ' . $newProduk->stok);
                        }
                        $newProduk->decrement('stok', $diff);
                    } elseif ($diff < 0) {
                        $newProduk->increment('stok', abs($diff));
                    }
                } else {

                    if ($oldProduk) {
                        $oldProduk->increment('stok', $oldQty);
                    }
                    if ($newProduk->stok < $newQty) {
                        throw new \Exception('Stok tidak cukup untuk produk "' . $newProduk->namaproduk . '". Stok tersedia: ' . $newProduk->stok);
                    }
                    $newProduk->decrement('stok', $newQty);
                }


                $detailPenjualan->update([
                    'idpenjualan' => $detailPenjualan->idpenjualan,
                    'idproduk' => $newProduk->id,
                    'jumlahproduk' => $newQty,
                    'diskon' => $newDiskon,
                    'subtotal' => $subtotal,
                ]);
            });
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('detailpenjualan.index')->with('success', 'Detail penjualan berhasil diupdate');
    }

    public function destroy($id)
    {
        $detailPenjualan = detailpenjualan::findOrFail($id);

        DB::transaction(function () use ($detailPenjualan) {

            $produk = produk::find($detailPenjualan->idproduk);
            if ($produk) {
                $produk->increment('stok', $detailPenjualan->jumlahproduk);
            }


            $detailPenjualan->delete();
        });

        return redirect()->route('detailpenjualan.index')->with('success', 'Detail penjualan berhasil dihapus');
    }
}
