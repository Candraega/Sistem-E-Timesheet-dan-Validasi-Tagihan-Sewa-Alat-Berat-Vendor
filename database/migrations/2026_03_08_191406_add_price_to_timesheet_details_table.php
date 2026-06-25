<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('timesheet_details', function (Blueprint $table) {
            // Kita siapkan kolom untuk menyimpan snapshot harga saat transaksi terjadi
            $table->decimal('price_per_hour', 15, 2)->default(0)->after('remarks');
            $table->decimal('total_harga', 15, 2)->default(0)->after('price_per_hour');
        });
    }

    public function down()
    {
        Schema::table('timesheet_details', function (Blueprint $table) {
            $table->dropColumn(['price_per_hour', 'total_harga']);
        });
    }
};