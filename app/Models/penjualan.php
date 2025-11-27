<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    protected $fillable = [
        'tanggalpenjualan', 'totalharga', 'pelanggan_id', 'uang_dibawa',
    ];

    // Relasi ke model Pelanggan
    public function pelanggan()
    {
        return $this->belongsTo(pelanggan::class);
    }

   public function detailpenjualans()
   {
       return $this->hasMany(Detailpenjualan::class, 'idpenjualan');
   }
}
