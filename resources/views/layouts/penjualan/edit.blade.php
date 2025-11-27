@extends('layouts.master')
@section('title', 'Edit Penjualan')
@section('content')

<!-- Main content -->
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <h1 class="m-0 text-dark">Edit Pembayaran</h1>
    </div>
  </div>

  <!-- Main content -->
  <div class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Form Edit Penjualan</h3>
        </div>
        <div class="card-body">
          <form action="{{ route('penjualan.update', $penjualan->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
              <label for="tanggalpenjualan">Tanggal Penjualan</label>
              <input type="date" class="form-control" id="tanggalpenjualan" name="tanggalpenjualan" value="{{ old('tanggalpenjualan', $penjualan->tanggalpenjualan) }}" required>
            </div>
            <div class="form-group">
              <label for="totalharga">Total Pembayaran</label>
              <input type="number" step="0.01" class="form-control" id="totalharga" name="totalharga" value="{{ old('totalharga', $penjualan->totalharga) }}" required>
            </div>
            <div class="form-group">
              <label for="uang_dibawa">Uang Dibawa (bayar)</label>
              <input type="number" step="0.01" class="form-control" id="uang_dibawa" name="uang_dibawa" value="{{ old('uang_dibawa', $penjualan->uang_dibawa) }}" placeholder="Masukkan jumlah uang yang dibawa (opsional)">
            </div>
            <div class="form-group">
              <label for="pelanggan_id">Pelanggan</label>
              <select class="form-control" id="pelanggan_id" name="pelanggan_id">
                <option value="">Pilih Pelanggan</option>
                @foreach($pelanggans as $pelanggan)
                  <option value="{{ $pelanggan->id }}" {{ old('pelanggan_id', $penjualan->pelanggan_id) == $pelanggan->id ? 'selected' : '' }}>{{ $pelanggan->namapelanggan }}</option>
                @endforeach
              </select>
              @error('pelanggan_id')
                <div class="text-danger">{{ $message }}</div>
              @enderror
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Batal</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
