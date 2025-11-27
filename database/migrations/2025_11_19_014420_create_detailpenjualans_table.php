<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('detailpenjualans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('idpenjualan');
            $table->unsignedBigInteger('idproduk');
            $table->integer('jumlahproduk');
            $table->integer('diskon');
            $table->decimal('subtotal',18,2);
            $table->string('metode_pembayaran');
            $table->decimal('kembalian', 15, 2);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detailpenjualans');
    }
};
