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
        Schema::create('penjualans', function (Blueprint $table) {
            $table->id();
            $table->date('tanggalpenjualan');
            $table->decimal('totalharga', 18, 2);

            // Mengubah kolom idpelanggan menjadi unsignedBigInteger
            $table->unsignedBigInteger('pelanggan_id'); // kolom foreign key

            // Menambahkan foreign key constraint untuk hubungan dengan tabel pelanggans
            $table->foreign('pelanggan_id')->references('id')->on('pelanggans')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penjualans');
    }
};
