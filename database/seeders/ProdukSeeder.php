<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\produk;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        produk::firstOrCreate([
            'namaproduk' => 'action figure spiderman'
        ], [
            'gambar' => '',
            'harga' => 10000,
            'stok' => 50,
        ]);

        produk::firstOrCreate([
            'namaproduk' => 'action figure kurumi'
        ], [
            'gambar' => '',
            'harga' => 20000,
            'stok' => 30,
        ]);
    }
}
