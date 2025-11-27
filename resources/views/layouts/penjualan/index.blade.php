@extends('layouts.master')
@section('title', 'Penjualan')
@section('content')

<!-- Main content -->
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark">Data Pembayaran</h1>
        </div>
        <div class="col-sm-6">
          <a href="/penjualan/create" class="btn btn-primary float-right">Tambah Pembayaran</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Main content -->
  <div class="content">
    <div class="container-fluid">
      @if(session('success'))
        <div class="alert alert-success">
          {{ session('success') }}
        </div>
      @endif

      <!-- Tabel -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Daftar Pembayaran</h3>
        </div>
        <div class="card-body">
          <table id="example" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>#</th>
                <th>Tanggal Penjualan</th>
                <th>Total Pembayaran</th>
                <th>Pelanggan</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach($penjualans as $penjualan)
                <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $penjualan->tanggalpenjualan }}</td>
                  <td>Rp {{ number_format($penjualan->totalharga, 2) }}</td>
                  <td>{{ $penjualan->pelanggan->namapelanggan ?? 'N/A' }}</td>
                  <td>
                      <a href="/penjualan/{{ $penjualan->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
                      <form action="/penjualan/{{ $penjualan->id }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus?')">Hapus</button>
                      </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- AdminLTE JS -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/js/adminlte.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net@1.10.23/js/jquery.dataTables.min.js"></script>
<script>
  $(document).ready(function() {
    $('#example').DataTable();
  });
</script>
@endsection
