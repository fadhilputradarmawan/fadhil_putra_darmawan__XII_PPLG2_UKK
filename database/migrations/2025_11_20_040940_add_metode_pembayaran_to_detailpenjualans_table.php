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
        if (Schema::hasTable('detailpenjualans')) {
            if (Schema::hasColumn('detailpenjualans', 'meotode_pembayaran') && !Schema::hasColumn('detailpenjualans', 'metode_pembayaran')) {
                Schema::table('detailpenjualans', function (Blueprint $table) {
                    $table->renameColumn('meotode_pembayaran', 'metode_pembayaran'); // Mengubah nama kolom dari meotode_pembayaran ke metode_pembayaran
                });
            }

            if (Schema::hasColumn('detailpenjualans', 'metode_pembayaran')) {
                Schema::table('detailpenjualans', function (Blueprint $table) {
                    $table->string('metode_pembayaran')->nullable()->change(); // Membuat kolom nullable
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('detailpenjualans')) {
            if (Schema::hasColumn('detailpenjualans', 'metode_pembayaran')) {
                Schema::table('detailpenjualans', function (Blueprint $table) {
                    $table->string('metode_pembayaran')->nullable(false)->change(); // Membuat kolom tidak nullable
                });
            }

            if (Schema::hasColumn('detailpenjualans', 'metode_pembayaran') && !Schema::hasColumn('detailpenjualans', 'meotode_pembayaran')) {
                Schema::table('detailpenjualans', function (Blueprint $table) {
                    $table->renameColumn('metode_pembayaran', 'meotode_pembayaran'); // Mengembalikan nama kolom
                });
            }
        }
    }

};
