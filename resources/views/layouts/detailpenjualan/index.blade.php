@extends('layouts.master')
@section('title', 'Detail Penjualan')
@section('content')

<!-- Main content -->
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark">Data Detail Penjualan</h1>
        </div>
        <div class="col-sm-6">
          <a href="{{ route('detailpenjualan.create') }}" class="btn btn-primary float-right">Tambah Detail Penjualan</a>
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
          <h3 class="card-title">Daftar Detail Penjualan</h3>
        </div>
        <div class="card-body">
          <table id="example" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>#</th>
                <th>Penjualan ID</th>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Diskon (%)</th>
                <th>Subtotal</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @php
                $details = $detailPenjualans ?? $detailpenjualans ?? collect();
              @endphp
              @foreach($details as $detail)
                <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $detail->penjualan->id ?? 'N/A' }}</td>
                  <td>{{ $detail->produk->namaproduk ?? 'N/A' }}</td> <!-- Tampilkan nama produk -->
                  <td>{{ $detail->jumlahproduk }}</td>
                  <td>{{ $detail->diskon }}</td>
                  <td>Rp {{ number_format($detail->subtotal, 2) }}</td>

                  <td>
                    <a href="{{ route('detailpenjualan.struk', $detail->penjualan->id ?? $detail->idpenjualan ?? 0) }}" target="_blank" class="btn btn-info btn-sm">Struk</a>
                    <form action="{{ route('detailpenjualan.destroy', $detail->id) }}" method="POST" style="display:inline;">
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
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/js/adminlte.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net@1.10.23/js/jquery.dataTables.min.js"></script>
<script>
  $(document).ready(function() {
    $('#example').DataTable();
  });
</script>
@endsection
