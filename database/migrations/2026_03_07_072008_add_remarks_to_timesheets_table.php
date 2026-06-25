<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('timesheets', function (Blueprint $table) {
            // Tambahkan kolom remarks bertipe text (boleh kosong/nullable)
            // after('status') opsional, biar posisinya rapi di database setelah kolom status
            $table->text('remarks')->nullable()->after('status'); 
        });
    }

    public function down()
    {
        Schema::table('timesheets', function (Blueprint $table) {
            $table->dropColumn('remarks');
        });
    }
};