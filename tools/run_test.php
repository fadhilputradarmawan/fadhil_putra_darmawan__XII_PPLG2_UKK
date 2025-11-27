<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\produk;
use App\Models\Penjualan;
use App\Models\Detailpenjualan;
use App\Models\pelanggan;

try {
    $pel = pelanggan::create(['namapelanggan'=>'Uji','alamat'=>'Jalan','nomortelepon'=>'081234']);
    $prod = produk::create(['namaproduk'=>'Bakso','harga'=>10000,'stok'=>100]);
    $total = 42500;
    $uang = 1000000000;
    $pen = Penjualan::create(['tanggalpenjualan'=>date('Y-m-d'),'totalharga'=>$total,'pelanggan_id'=>$pel->id,'uang_dibawa'=>$uang,'kembalian'=>$uang-$total]);
    $det = Detailpenjualan::create(['idpenjualan'=>$pen->id,'idproduk'=>$prod->id,'jumlahproduk'=>5,'diskon'=>15,'subtotal'=>$total]);
    echo "done: penID={$pen->id} detID={$det->id}\n";
    echo "Struk URL: http://127.0.0.1:8000/detailpenjualan/{$pen->id}/struk\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
}
