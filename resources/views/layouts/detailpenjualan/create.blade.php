@extends('layouts.master')
@section('title', 'Tambah Detail Penjualan')
@section('content')

<!-- Main content -->
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <h1 class="m-0 text-dark">Tambah Detail Penjualan</h1>
    </div>
  </div>

  <!-- Main content -->
  <div class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Form Tambah Detail Penjualan</h3>
        </div>
        <div class="card-body">
          @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
          @endif
          @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
          @endif
          <form action="{{ route('detailpenjualan.store') }}" method="POST">
            @csrf

            <!-- Penjualan -->
            <div class="form-group">
              <label for="idpenjualan">Penjualan</label>
              <select class="form-control" id="idpenjualan" name="idpenjualan" required>
                <option value="">Pilih Penjualan</option>
                @foreach($penjualans as $penjualan)
                  <option value="{{ $penjualan->id }}" {{ old('idpenjualan') == $penjualan->id ? 'selected' : '' }}>
                    {{ $penjualan->tanggalpenjualan }}
                  </option>
                @endforeach
              </select>
              @error('idpenjualan')
                <div class="text-danger">{{ $message }}</div>
              @enderror
            </div>

            <!-- Produk -->
            <div class="form-group">
              <label for="idproduk">Produk</label>
              <select class="form-control" id="idproduk" name="idproduk" required>
                <option value="">Pilih Produk</option>
                @foreach($produks as $produk)
                  <option value="{{ $produk->id }}" {{ old('idproduk') == $produk->id ? 'selected' : '' }}>
                    {{ $produk->namaproduk }}
                  </option>
                @endforeach
              </select>
              @error('idproduk')
                <div class="text-danger">{{ $message }}</div>
              @enderror
            </div>

            <!-- Jumlah Produk -->
            <div class="form-group">
              <label for="jumlahproduk">Jumlah Produk</label>
              <input type="number" class="form-control" id="jumlahproduk" name="jumlahproduk" value="{{ old('jumlahproduk') }}" required min="1">
            </div>

            <!-- Diskon -->
            <div class="form-group">
              <label for="diskon">Diskon (%)</label>
              <input type="number" step="0.01" class="form-control" id="diskon" name="diskon" value="{{ old('diskon') }}" max="99" min="0">
              <small class="form-text text-muted">Opsional, maksimal 99%</small>
            </div>

            <!-- Metode Pembayaran -->
            <div class="form-group">
              <label for="metode_pembayaran">Metode Pembayaran</label>
              <input type="text" class="form-control" id="metode_pembayaran" name="metode_pembayaran" value="{{ old('metode_pembayaran') }}" required>
            </div>

            <!-- Tombol Submit -->
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('detailpenjualan.index') }}" class="btn btn-secondary">Batal</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection
