<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class produk extends Model
{
    protected $fillable = ['gambar','namaproduk', 'harga', 'stok'];
     public function detailpenjualans()
   {
       return $this->hasMany(Detailpenjualan::class, 'idpenjualan');
   }
}
