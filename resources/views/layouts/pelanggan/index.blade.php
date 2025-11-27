@extends('layouts.master')
@section('title', 'Pelanggan')
@section('content')

<!-- Main content -->
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark">Data Pelanggan</h1>
        </div>
        <div class="col-sm-6">
          <a href="/pelanggan/create" class="btn btn-primary float-right">Tambah Pelanggan</a>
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
          <h3 class="card-title">Daftar Pelanggan</h3>
        </div>
        <div class="card-body">
          <table id="example" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>#</th>
                <th>Nama Pelanggan</th>
                <th>Alamat</th>
                <th>No. Telepon</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach($pelanggans as $pelanggan)
                <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $pelanggan->namapelanggan }}</td>
                  <td>{{ $pelanggan->alamat }}</td>
                  <td>{{ $pelanggan->nomortelepon }}</td>
                  <td>
                      <a href="/pelanggan/{{ $pelanggan->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
                      <form action="/pelanggan/{{ $pelanggan->id }}" method="POST" style="display: inline;">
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
