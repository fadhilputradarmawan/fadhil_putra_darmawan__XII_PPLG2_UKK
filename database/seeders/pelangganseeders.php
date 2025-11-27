<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\pelanggan;

class PelangganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        pelanggan::firstOrCreate([
            'namapelanggan' => 'wale'
        ], [
            'alamat' => 'Jl. Mawar No.1',
            'nomortelepon' => '081234567890',
        ]);

        pelanggan::firstOrCreate([
            'namapelanggan' => 'wahid'
        ], [
            'alamat' => 'Jl. Melati No.2',
            'nomortelepon' => '082345678901',
        ]);
    }
}
