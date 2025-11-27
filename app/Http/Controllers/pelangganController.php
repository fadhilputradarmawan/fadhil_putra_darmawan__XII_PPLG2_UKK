<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\pelanggan;

class pelangganController extends Controller
{
   public function index()
    {
        $pelanggans = pelanggan::all();
        return view('layouts.pelanggan.index', compact('pelanggans'));
    }


    public function create()
    {
        return view('layouts.pelanggan.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'namapelanggan' => 'required|string|max:255',
            'alamat' => 'required|string',
            'nomortelepon' => 'required|string|max:15',
        ]);

        pelanggan::create($request->all());

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil ditambahkan.');
    }


    public function show(string $id)
    {
        //
    }


    public function edit(string $id)
    {
        $pelanggan = pelanggan::findOrFail($id);
        return view('layouts.pelanggan.edit', compact('pelanggan'));
    }


    public function update(Request $request, string $id)
    {
        $request->validate([
            'namapelanggan' => 'required|string|max:255',
            'alamat' => 'required|string',
            'nomortelepon' => 'required|string|max:15',
        ]);

        $pelanggan = pelanggan::findOrFail($id);
        $pelanggan->update($request->all());

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil diperbarui.');
    }

    
    public function destroy(string $id)
    {
        $pelanggan = pelanggan::findOrFail($id);
        $pelanggan->delete();

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil dihapus.');
    }
}

