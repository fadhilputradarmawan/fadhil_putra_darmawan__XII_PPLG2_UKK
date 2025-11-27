<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        // Create a test user (only if not exists)
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
            ]
        );

        // Run project seeders (pelanggan, produk, penjualan, detail)
        $this->call([
            \Database\Seeders\PelangganSeeder::class,
            \Database\Seeders\ProdukSeeder::class,
            \Database\Seeders\PenjualanSeeder::class,
            \Database\Seeders\DetailPenjualanSeeder::class,
            \Database\Seeders\UserSeeder::class,
        ]);
    }
}
