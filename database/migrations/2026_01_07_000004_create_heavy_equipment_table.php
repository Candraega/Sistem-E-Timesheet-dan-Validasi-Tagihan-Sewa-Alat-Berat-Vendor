<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('heavy_equipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->constrained('vendors')->onDelete('cascade'); // Punya siapa?
            $table->foreignId('project_id')->nullable()->constrained('projects'); // Lagi di proyek mana?
            $table->string('unit_code')->unique(); // EX-01
            $table->string('brand')->nullable(); // Komatsu/CAT
            $table->string('model')->nullable(); // PC-200
            $table->string('category'); // Excavator, Dozer, Dump Truck
            $table->decimal('price_per_hour', 12, 2)->default(0); // Tarif Sewa
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('heavy_equipments');
    }
};