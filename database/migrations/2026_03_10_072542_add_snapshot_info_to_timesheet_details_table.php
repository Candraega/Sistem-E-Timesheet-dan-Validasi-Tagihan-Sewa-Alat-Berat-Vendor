<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('timesheet_details', function (Blueprint $table) {
            // Tambah 3 kolom snapshot baru
            $table->string('unit_code')->nullable()->after('heavy_equipment_id');
            $table->string('category')->nullable()->after('unit_code');
            $table->string('operator_name')->nullable()->after('operator_id');
        });
    }

    public function down()
    {
        Schema::table('timesheet_details', function (Blueprint $table) {
            $table->dropColumn(['unit_code', 'category', 'operator_name']);
        });
    }
};