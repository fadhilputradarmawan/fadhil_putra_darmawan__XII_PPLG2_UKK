@extends('layouts.master')
@section('title', 'Detail Penjualan')
@section('content')

<!-- Main content -->
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <h1 class="m-0 text-dark">Detail Pembayaran</h1>
    </div>
  </div>

  <!-- Main content -->
  <div class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Detail Penjualan</h3>
        </div>
        <div class="card-body">
          <p><strong>Tanggal Penjualan:</strong> {{ $penjualan->tanggalpenjualan }}</p>
          <p><strong>Total Harga:</strong> Rp {{ number_format($penjualan->totalharga, 2) }}</p>
          <p><strong>Pelanggan:</strong> {{ $penjualan->pelanggan->namapelanggan ?? 'N/A' }}</p>
        </div>
        <div class="card-footer">
          <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
