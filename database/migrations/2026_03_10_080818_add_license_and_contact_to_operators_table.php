<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('operators', function (Blueprint $table) {
            // Tambah kolom SIM, No HP, dan Masa Berlaku
            $table->date('sim_expiry_date')->nullable()->after('phone');
        });
    }

    public function down()
    {
        Schema::table('operators', function (Blueprint $table) {
            $table->dropColumn(['sim_number', 'phone', 'sim_expiry_date']);
        });
    }
};