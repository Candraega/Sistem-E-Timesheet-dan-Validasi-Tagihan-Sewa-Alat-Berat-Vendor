<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('timesheet_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('timesheet_id')->constrained('timesheets')->onDelete('cascade');
            $table->foreignId('heavy_equipment_id')->constrained('heavy_equipments');
            $table->foreignId('operator_id')->constrained('operators');
            
            // Jam Kerja
            $table->time('start_time');
            $table->time('end_time');
            $table->float('total_hours'); // Hasil pengurangan jam
            $table->float('deduction_hours')->default(0); // Jam Istirahat
            
            $table->enum('work_type', ['working', 'standby', 'breakdown']);
            $table->text('remarks')->nullable(); // Galian Tanah, dll
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('timesheet_details');
    }
};