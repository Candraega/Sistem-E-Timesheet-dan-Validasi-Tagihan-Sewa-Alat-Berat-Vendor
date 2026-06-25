<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('storings', function (Blueprint $table) {
            $table->id();
            $table->string('storing_no')->unique();
            $table->foreignId('heavy_equipment_id')->constrained('heavy_equipments');
            $table->foreignId('reporter_id')->constrained('users'); // Foreman
            $table->dateTime('breakdown_time');
            
            $table->text('problem_description');
            $table->enum('category', ['light', 'medium', 'heavy']);
            
            // Untuk Vendor update progres
            $table->dateTime('completion_time')->nullable();
            $table->text('mechanic_action')->nullable();
            $table->string('sparepart_used')->nullable();
            
            $table->enum('status', ['open', 'in_progress', 'completed'])->default('open');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('storings');
    }
};