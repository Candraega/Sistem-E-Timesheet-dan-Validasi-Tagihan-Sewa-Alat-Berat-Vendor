<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('p2h_checks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('heavy_equipment_id')->constrained('heavy_equipments');
            $table->foreignId('checked_by')->constrained('users'); // Foreman ID
            $table->date('check_date');
            
            // Checklist Item (Contoh Sederhana)
            $table->enum('condition_engine', ['good', 'bad']);
            $table->enum('condition_brake', ['good', 'bad']);
            $table->enum('condition_tire', ['good', 'bad']);
            
            $table->string('proof_image')->nullable(); // Foto Dashboard/Unit
            $table->text('notes')->nullable();
            
            // --- PENGGANTI IOT (GEOFENCING) ---
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            
            $table->enum('status', ['approved', 'rejected'])->default('approved'); // Kalau Bad semua -> Rejected
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('p2h_checks');
    }
};