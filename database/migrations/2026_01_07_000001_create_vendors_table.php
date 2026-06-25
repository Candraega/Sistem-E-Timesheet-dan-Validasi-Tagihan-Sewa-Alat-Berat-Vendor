<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // PT. Maju Jaya
            $table->string('address')->nullable();
            $table->string('phone')->nullable(); // Kontak Darurat
            $table->string('pic_name')->nullable(); // Nama Penanggung Jawab
            $table->string('bank_name')->nullable(); // Buat data tagihan
            $table->string('bank_account')->nullable();
            $table->enum('status', ['active', 'inactive', 'blacklist'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendors');
    }
};