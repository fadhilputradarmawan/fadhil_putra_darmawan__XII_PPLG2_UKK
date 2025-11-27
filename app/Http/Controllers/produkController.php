<?php

namespace App\Http\Controllers;

use App\Models\produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class produkController extends Controller
{

    public function index()
    {
        $produks = Produk::all();
        return view('layouts.produk.index', compact('produks'));
    }

    public function create()
    {
        return view('layouts.produk.create');
    }


    public function store(Request $request)
    {

        $request->validate([
            'namaproduk' => 'required|string|max:255',
            'harga' => 'required|numeric|max:999999999999999',
            'stok' => 'required|integer|max:999999999999999',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Validasi gambar
        ]);


        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('produk_images', 'public');
        }


        Produk::create([
            'namaproduk' => $request->namaproduk,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'gambar' => $gambarPath,
        ]);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }


    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        return view('layouts.produk.edit', compact('produk'));
    }


    public function update(Request $request, $id)
    {

        $request->validate([
            'namaproduk' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0|max:999999999999999',
            'stok' => 'required|integer|min:0|max:9999999999999999',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $produk = Produk::findOrFail($id);

        if ($request->hasFile('gambar')) {

            if ($produk->gambar && Storage::exists('storage/' . $produk->gambar)) {
                Storage::delete('storage/' . $produk->gambar);
            }


            $gambarPath = $request->file('gambar')->store('produk_images', 'public');
        } else {

            $gambarPath = $produk->gambar;
        }


        $produk->update([
            'namaproduk' => $request->namaproduk,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'gambar' => $gambarPath,
        ]);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui.');
    }


    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);

        if ($produk->gambar && Storage::exists('storage/' . $produk->gambar)) {
            Storage::delete('storage/' . $produk->gambar);
        }

        
        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}
