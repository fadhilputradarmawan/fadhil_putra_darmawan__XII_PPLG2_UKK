<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\penjualan;
use App\Models\pelanggan;
use Carbon\Carbon;

class PenjualanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $p1 = pelanggan::where('namapelanggan', 'Budi')->first();
        $p2 = pelanggan::where('namapelanggan', 'Siti')->first();

        penjualan::firstOrCreate([
            'tanggalpenjualan' => Carbon::now()->toDateString(),
            'pelanggan_id' => $p1->id ?? null,
        ], [
            'totalharga' => 0,
            'uang_dibawa' => 50000,
        ]);

        penjualan::firstOrCreate([
            'tanggalpenjualan' => Carbon::now()->toDateString(),
            'pelanggan_id' => $p2->id ?? null,
        ], [
            'totalharga' => 0,
            'uang_dibawa' => 100000,
        ]);
    }
}
