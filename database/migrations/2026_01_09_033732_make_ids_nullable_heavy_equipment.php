<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('heavy_equipments', function (Blueprint $table) {
            $table->unsignedBigInteger('vendor_id')->nullable()->change();
            
            // Gabungkan nullable() dan default(null) dalam satu baris untuk project_id
            $table->unsignedBigInteger('project_id')->nullable()->default(null)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('heavy_equipments', function (Blueprint $table) {
            // Atur kembali ke tidak boleh null (NOT NULL) jika migration di-rollback
            $table->unsignedBigInteger('vendor_id')->nullable(false)->change();
            $table->unsignedBigInteger('project_id')->nullable(false)->change();
        });
    }
};