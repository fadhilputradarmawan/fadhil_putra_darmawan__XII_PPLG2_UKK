<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    /**
     *
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {

        $penjualans = Penjualan::with('pelanggan')->get();


        return view('layouts.penjualan.index', compact('penjualans'));
    }

    /**
     * 
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {

        $pelanggans = Pelanggan::all();
        return view('layouts.penjualan.create', compact('pelanggans'));
    }

    /**
     *
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'tanggalpenjualan' => 'required|date',
            'totalharga' => 'required|numeric|min:0|max:100000000000000000',
            'pelanggan_id' => 'nullable|exists:pelanggans,id',
            'uang_dibawa' => 'nullable|numeric|min:0',
        ]);


        $totalHarga = $validated['totalharga'];

        Penjualan::create([
            'tanggalpenjualan' => $validated['tanggalpenjualan'],
            'totalharga' => $totalHarga,
            'pelanggan_id' => $validated['pelanggan_id'],
            'uang_dibawa' => $validated['uang_dibawa'] ?? null,
        ]);


        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil ditambahkan');
    }

    /**
     *
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {

        $penjualan = Penjualan::findOrFail($id);
        $pelanggans = Pelanggan::all();

        return view('layouts.penjualan.edit', compact('penjualan', 'pelanggans'));
    }

    /**
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {

        $validated = $request->validate([
            'tanggalpenjualan' => 'required|date',
            'totalharga' => 'required|numeric|min:0|max:100000000000000000',
            'pelanggan_id' => 'nullable|exists:pelanggans,id',
            'uang_dibawa' => 'nullable|numeric|min:0',
        ]);


        $penjualan = Penjualan::findOrFail($id);
        $totalHarga = $validated['totalharga'];


        $penjualan->update([
            'tanggalpenjualan' => $validated['tanggalpenjualan'],
            'totalharga' => $totalHarga,
            'pelanggan_id' => $validated['pelanggan_id'],
            'uang_dibawa' => $validated['uang_dibawa'] ?? $penjualan->uang_dibawa,
        ]);


        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil diupdate');
    }

    /**
     *
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {

        $penjualan = Penjualan::findOrFail($id);
        $penjualan->delete();


        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil dihapus');
    }
}
