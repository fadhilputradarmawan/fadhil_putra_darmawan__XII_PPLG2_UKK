<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Detailpenjualan;
use App\Models\penjualan;
use App\Models\produk;

class DetailPenjualanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil penjualan dan produk yang sudah dibuat
        $pen1 = penjualan::first();
        $pen2 = penjualan::skip(1)->first();

        $prod1 = produk::where('namaproduk', 'action figure spiderman')->first();
        $prod2 = produk::where('namaproduk', 'action figure kurumi')->first();

        if ($pen1 && $prod1) {
            $qty = 5;
            $diskon = 15; // persen
            $harga_satuan = $prod1->harga;
            $harga_setelah = $harga_satuan - ($harga_satuan * ($diskon/100));
            $subtotal = $harga_setelah * $qty;

            Detailpenjualan::firstOrCreate([
                'idpenjualan' => $pen1->id,
                'idproduk' => $prod1->id,
            ], [
                'jumlahproduk' => $qty,
                'diskon' => $diskon,
                'subtotal' => $subtotal,
            ]);

            // kurangi stok
            $prod1->decrement('stok', $qty);

            // update total penjualan
            $pen1->totalharga = ($pen1->totalharga ?? 0) + $subtotal;
            $pen1->save();
        }

        if ($pen2 && $prod2) {
            $qty = 2;
            $diskon = 0;
            $harga_satuan = $prod2->harga;
            $subtotal = $harga_satuan * $qty;

            Detailpenjualan::firstOrCreate([
                'idpenjualan' => $pen2->id,
                'idproduk' => $prod2->id,
            ], [
                'jumlahproduk' => $qty,
                'diskon' => $diskon,
                'subtotal' => $subtotal,
            ]);

            // kurangi stok
            $prod2->decrement('stok', $qty);

            // update total penjualan
            $pen2->totalharga = ($pen2->totalharga ?? 0) + $subtotal;
            $pen2->save();
        }
    }
}
