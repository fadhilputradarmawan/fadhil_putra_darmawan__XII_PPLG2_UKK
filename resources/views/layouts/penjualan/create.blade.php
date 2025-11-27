@extends('layouts.master')
@section('title', 'Tambah Penjualan')
@section('content')

<!-- Main content -->
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <h1 class="m-0 text-dark">Tambah Pembayaran</h1>
    </div>
  </div>

  <!-- Main content -->
  <div class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Form Tambah Penjualan</h3>
        </div>
        <div class="card-body">
          <form action="{{ route('penjualan.store') }}" method="POST">
            @csrf
            <div class="form-group">
              <label for="tanggalpenjualan">Tanggal Penjualan</label>
              <input type="date" class="form-control" id="tanggalpenjualan" name="tanggalpenjualan" required>
            </div>
            <div class="form-group">
              <label for="totalharga">Total Pembayaran</label>
              <input type="number" class="form-control" id="totalharga" name="totalharga" required>
            </div>
            <div class="form-group">
              <label for="uang_dibawa">Uang Dibawa (bayar)</label>
              <input type="number" step="0.01" class="form-control" id="uang_dibawa" name="uang_dibawa" placeholder="Masukkan jumlah uang yang dibawa (opsional)">
            </div>
            <div class="form-group">
              <label for="pelanggan_id">Pelanggan</label>
              <select class="form-control" id="pelanggan_id" name="pelanggan_id">
                <option value="">Pilih Pelanggan</option>
                @foreach($pelanggans as $pelanggan)
                  <option value="{{ $pelanggan->id }}">{{ $pelanggan->namapelanggan }}</option>
                @endforeach
              </select>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Batal</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection

