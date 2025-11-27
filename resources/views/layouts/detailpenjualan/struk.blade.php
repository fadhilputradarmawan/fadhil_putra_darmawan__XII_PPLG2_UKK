@extends('layouts.master')
@section('title', 'Struk Penjualan')
@section('content')

<div class="content-wrapper">
  <div class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Struk Penjualan</h3>
          <a href="javascript:window.print();" class="btn btn-primary float-right">Cetak</a>
        </div>
        <div class="card-body">
          <div class="invoice p-3">
            <div class="row">
              <div class="col-12">
                <h4>
                  Toko - Struk Penjualan
                  <small class="float-right">Tanggal: {{ $penjualan->tanggalpenjualan ?? now()->toDateString() }}</small>
                </h4>
              </div>
            </div>

            <div class="row mt-3">
              <div class="col-6">
                <strong>ID Penjualan:</strong> {{ $penjualan->id }}<br>
                <strong>Pelanggan:</strong> {{ $penjualan->pelanggan->namapelanggan ?? 'Umum' }}
              </div>
            </div>

            <div class="row mt-3">
              <div class="col-12 table-responsive">
                <table class="table table-striped">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Produk</th>
                      <th>Harga Satuan</th>
                      <th>Diskon (%)</th>
                      <th>Harga Setelah Diskon</th>
                      <th>Jumlah</th>
                      <th>Subtotal</th>
                    </tr>
                  </thead>
                  <tbody>
                    @php $total = 0; @endphp
                    @foreach($penjualan->detailpenjualans as $i => $item)
                      @php
                        $harga = $item->produk->harga ?? 0;
                        $diskon = $item->diskon ?? 0;
                        $harga_setelah = $harga - ($harga * ($diskon / 100));
                        $subtotal_item = $harga_setelah * $item->jumlahproduk;
                        $total += $item->subtotal ?? $subtotal_item;
                      @endphp
                      <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $item->produk->namaproduk ?? 'N/A' }}</td>
                        <td>Rp {{ number_format($harga, 2) }}</td>
                        <td>{{ $diskon }}</td>
                        <td>Rp {{ number_format($harga_setelah, 2) }}</td>
                        <td>{{ $item->jumlahproduk }}</td>
                        <td>Rp {{ number_format($item->subtotal ?? $subtotal_item, 2) }}</td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>

            <div class="row mt-3">
              <div class="col-6">&nbsp;</div>
              <div class="col-6">
                @php
                  $totalSebelum = 0;
                  $totalDiskon = 0;
                  $totalSetelah = 0;
                  $totalJumlah = 0;

                  foreach ($penjualan->detailpenjualans as $d) {
                      $h = $d->produk->harga ?? 0;
                      $q = $d->jumlahproduk ?? 0;
                      $p = $d->diskon ?? 0;

                      $lineBefore = $h * $q;
                      $lineDiskon = ($lineBefore * $p) / 100;
                      $lineAfter = $lineBefore - $lineDiskon;

                      $totalSebelum += $lineBefore;
                      $totalDiskon += $lineDiskon;
                      $totalSetelah += $lineAfter;
                      $totalJumlah += $q;
                  }
                  $uangDibayar = $penjualan->totalharga ?? 0;
                  $kembalian = $uangDibayar - $totalSetelah;

                  function rp_local($angka) {
                      return 'Rp ' . number_format($angka, 2, ',', '.');
                  }
                @endphp

                <p class="lead">Ringkasan Pembayaran</p>
                <div class="table-responsive">
                  <table class="table">
                    <tr>
                      <th>Jumlah total barang:</th>
                      <td>{{ $totalJumlah }}</td>
                    </tr>
                    <tr>
                      <th>Total harga sebelum diskon:</th>
                      <td>{{ rp_local($totalSebelum) }}</td>
                    </tr>
                    <tr>
                      <th>Total diskon:</th>
                      <td>{{ rp_local($totalDiskon) }}</td>
                    </tr>
                    <tr>
                      <th>Total harga setelah diskon:</th>
                      <td>{{ rp_local($totalSetelah) }}</td>
                    </tr>
                    <tr>
                      <th>Uang dibayar:</th>
                      <td>{{ rp_local($uangDibayar) }}</td>
                    </tr>
                    <tr>
                      <th>Kembalian:</th>
                      <td>{{ rp_local($kembalian) }}</td>
                    </tr>
                  </table>
                </div>

                @if($kembalian < 0)
                  <div class="alert alert-warning">Uang dibayar kurang {{ rp_local(abs($kembalian)) }}.</div>
                @endif
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection
