@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Detail Penjualan</h2>

    <!-- Tampilkan Pesan Error Validasi Jika Ada -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Flash messages (sukses / error) -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <!-- Form untuk Mengedit Detail Penjualan -->
    <form action="{{ route('detailpenjualan.update', $detailpenjualan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- ID Penjualan -->
        <div class="form-group">
            <label for="idpenjualan">Penjualan</label>
            <select name="idpenjualan" id="idpenjualan" class="form-control" required>
                <option value="">Pilih Penjualan</option>
                @foreach ($penjualans as $penjualan)
                    <option value="{{ $penjualan->id }}"
                        {{ $penjualan->id == $detailpenjualan->idpenjualan ? 'selected' : '' }}>
                        {{ $penjualan->kode_penjualan }} - {{ number_format($penjualan->total_harga, 2) }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- ID Produk -->
        <div class="form-group">
            <label for="idproduk">Produk</label>
            <select name="idproduk" id="idproduk" class="form-control" required>
                <option value="">Pilih Produk</option>
                @foreach ($produks as $produk)
                    <option value="{{ $produk->id }}"
                        {{ $produk->id == $detailpenjualan->idproduk ? 'selected' : '' }}>
                        {{ $produk->nama }} - Rp. {{ number_format($produk->harga, 2) }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Jumlah Produk -->
        <div class="form-group">
            <label for="jumlahproduk">Jumlah Produk</label>
            <input type="number" name="jumlahproduk" id="jumlahproduk" class="form-control" value="{{ old('jumlahproduk', $detailpenjualan->jumlahproduk) }}" required min="1">
        </div>

        <!-- Diskon -->
        <div class="form-group">
            <label for="diskon">Diskon (%)</label>
            <input type="number" name="diskon" id="diskon" class="form-control" value="{{ old('diskon', $detailpenjualan->diskon) }}" min="0" max="99" step="0.01">
        </div>

        <!-- Subtotal (dihitung secara otomatis) -->
        <div class="form-group">
            <label for="subtotal">Subtotal</label>
            <input type="number" name="subtotal" id="subtotal" class="form-control" value="{{ old('subtotal', $detailpenjualan->subtotal) }}" required readonly>
        </div>

        <!-- Pembayaran -->
        <div class="form-group">
            <label for="pembayaran">Pembayaran</label>
            <input type="number" name="pembayaran" id="pembayaran" class="form-control" value="{{ old('pembayaran', $detailpenjualan->pembayaran) }}" required min="0">
        </div>

        <!-- Button Submit -->
        <button type="submit" class="btn btn-primary">Update Detail Penjualan</button>
    </form>
</div>

@endsection

@section('scripts')
<script>
// Menghitung subtotal otomatis berdasarkan harga produk dan diskon
document.addEventListener('DOMContentLoaded', function() {
    const diskonInput = document.getElementById('diskon');
    const jumlahInput = document.getElementById('jumlahproduk');
    const subtotalInput = document.getElementById('subtotal');
    const produkSelect = document.getElementById('idproduk');

    // Fungsi untuk menghitung subtotal
    function calculateSubtotal() {
        const produkId = produkSelect.value;
        const jumlah = parseInt(jumlahInput.value) || 1;
        const diskon = parseFloat(diskonInput.value) || 0;

        // Ambil harga produk berdasarkan ID produk yang dipilih
        const produk = @json($produks); // Menyertakan semua produk yang ada di blade
        const selectedProduk = produk.find(p => p.id == produkId);
        const hargaProduk = selectedProduk ? selectedProduk.harga : 0;

        // Hitung subtotal
        let subtotal = hargaProduk * jumlah;
        if (diskon > 0) {
            subtotal -= (diskon / 100) * subtotal;
        }

        // Set nilai subtotal
        subtotalInput.value = subtotal.toFixed(2);
    }

    // Event listeners untuk setiap perubahan input
    diskonInput.addEventListener('input', calculateSubtotal);
    jumlahInput.addEventListener('input', calculateSubtotal);
    produkSelect.addEventListener('change', calculateSubtotal);

    // Hitung subtotal saat pertama kali halaman dimuat
    calculateSubtotal();
});
</script>
@endsection
