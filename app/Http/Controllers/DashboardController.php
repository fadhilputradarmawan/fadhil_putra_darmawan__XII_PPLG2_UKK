<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\pelanggan;
use App\Models\penjualan;
use App\Models\detailpenjualan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPelanggan = pelanggan::count();
        $totalPenjualan = penjualan::count();
        $totalPendapatan = penjualan::sum('totalharga');
        $totaltransaksi = detailpenjualan::sum('jumlahproduk');

        return view('home.dashboard', compact('totalPelanggan', 'totalPenjualan', 'totalPendapatan','totaltransaksi'));
    }
}
