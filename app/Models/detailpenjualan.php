<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Detailpenjualan extends Model
{
    use HasFactory;

    protected $fillable = [
        'idpenjualan',
        'idproduk',
        'jumlahproduk',
        'diskon',
        'subtotal',
    ];

    // Relasi ke model Penjualan
    public function penjualan()
    {
        return $this->belongsTo(penjualan::class, 'idpenjualan');
    }

    // Relasi ke model Produk
    public function produk()
    {
        return $this->belongsTo(produk::class, 'idproduk');
    }
    
}
