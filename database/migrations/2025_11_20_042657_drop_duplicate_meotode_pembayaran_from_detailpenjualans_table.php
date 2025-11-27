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
        if (Schema::hasTable('detailpenjualans') && Schema::hasColumn('detailpenjualans', 'meotode_pembayaran')) {
            Schema::table('detailpenjualans', function (Blueprint $table) {
                $table->dropColumn('meotode_pembayaran');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('detailpenjualans', function (Blueprint $table) {
            //
        });
    }
};
