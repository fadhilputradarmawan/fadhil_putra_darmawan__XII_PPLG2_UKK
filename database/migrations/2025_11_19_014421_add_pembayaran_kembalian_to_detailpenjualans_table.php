<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPembayaranKembalianToDetailpenjualansTable extends Migration
{
    public function up()
    {
        Schema::table('detailpenjualans', function (Blueprint $table) {
            if (! Schema::hasColumn('detailpenjualans', 'pembayaran')) {
                $table->string('pembayaran')->nullable(); // varchar
            }
            if (! Schema::hasColumn('detailpenjualans', 'kembalian')) {
                $table->decimal('kembalian', 15, 2)->nullable(); // decimal tetap
            }
        });
    }

    public function down()
    {
        Schema::table('detailpenjualans', function (Blueprint $table) {
            $cols = [];
            if (Schema::hasColumn('detailpenjualans', 'pembayaran')) {
                $cols[] = 'pembayaran';
            }
            if (Schema::hasColumn('detailpenjualans', 'kembalian')) {
                $cols[] = 'kembalian';
            }
            if (! empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
}
