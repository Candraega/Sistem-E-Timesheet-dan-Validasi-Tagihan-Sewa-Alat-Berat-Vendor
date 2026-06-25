<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('timesheets', function (Blueprint $table) {
            $table->id();
            $table->string('timesheet_no')->unique(); // TS-20231001-001
            $table->foreignId('project_id')->constrained('projects');
            $table->foreignId('foreman_id')->constrained('users'); // Siapa yang input
            $table->date('doc_date');
            
            // Status Workflow Approval
            $table->enum('status', ['draft', 'pending_spv', 'pending_manager', 'approved', 'rejected'])->default('draft');
            $table->text('reject_reason')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('timesheets');
    }
};