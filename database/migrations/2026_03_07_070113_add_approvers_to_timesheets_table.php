<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('timesheets', function (Blueprint $table) {
            // Tambahkan kolom spv_id dan manager_id (boleh kosong / nullable)
            $table->foreignId('spv_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('manager_id')->nullable()->constrained('users')->nullOnDelete();
            
            // (Opsional) Tambahkan waktu pasti kapan mereka klik approve
            $table->timestamp('spv_approved_at')->nullable();
            $table->timestamp('manager_approved_at')->nullable();
        });
    }

    public function down()
    {
        Schema::table('timesheets', function (Blueprint $table) {
            $table->dropForeign(['spv_id']);
            $table->dropForeign(['manager_id']);
            $table->dropColumn(['spv_id', 'manager_id', 'spv_approved_at', 'manager_approved_at']);
        });
    }
};