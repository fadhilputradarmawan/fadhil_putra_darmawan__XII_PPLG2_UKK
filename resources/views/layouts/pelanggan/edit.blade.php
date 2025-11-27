@extends('layouts.master')
@section('title', 'Edit Pelanggan')
@section('content')

<!-- Main content -->
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <h1 class="m-0 text-dark">Edit Pelanggan</h1>
    </div>
  </div>

  <!-- Main content -->
  <div class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Form Edit Pelanggan</h3>
        </div>
        <div class="card-body">
          <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
              <label for="namapelanggan">Nama Pelanggan</label>
              <input type="text" class="form-control" id="namapelanggan" name="namapelanggan" value="{{ $pelanggan->namapelanggan }}" required>
            </div>
            <div class="form-group">
              <label for="alamat">Alamat</label>
              <textarea class="form-control" id="alamat" name="alamat" rows="3" required>{{ $pelanggan->alamat }}</textarea>
            </div>
            <div class="form-group">
              <label for="nomortelepon">No. Telepon</label>
              <input type="text" class="form-control" id="nomortelepon" name="nomortelepon" value="{{ $pelanggan->nomortelepon }}" required>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">Batal</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
