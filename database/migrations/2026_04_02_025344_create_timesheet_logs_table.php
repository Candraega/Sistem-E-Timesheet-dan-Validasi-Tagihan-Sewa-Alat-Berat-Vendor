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
    Schema::create('timesheet_logs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('timesheet_id')->constrained('timesheets')->cascadeOnDelete();
        $table->foreignId('user_id')->constrained('users'); // Yang ngelakuin aksi
        $table->string('action'); // Contoh: 'created', 'approved_spv', 'rejected', 'revised'
        $table->text('notes')->nullable(); // Buat nyimpen alasan penolakan / catatan revisi
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timesheet_logs');
    }
};
