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
            $cols = [];
            if (Schema::hasColumn('detailpenjualans', 'metode_pembayaran')) {
                $cols[] = 'metode_pembayaran';
            }
            if (Schema::hasColumn('detailpenjualans', 'kembalian')) {
                $cols[] = 'kembalian';
            }
            if (!empty($cols)) {
                Schema::table('detailpenjualans', function (Blueprint $table) use ($cols) {
                    $table->dropColumn($cols);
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
            Schema::table('detailpenjualans', function (Blueprint $table) {
                if (!Schema::hasColumn('detailpenjualans', 'metode_pembayaran')) {
                    $table->string('metode_pembayaran');
                }
                if (!Schema::hasColumn('detailpenjualans', 'kembalian')) {
                    $table->decimal('kembalian', 15, 2);
                }
            });
        }
    }
};
