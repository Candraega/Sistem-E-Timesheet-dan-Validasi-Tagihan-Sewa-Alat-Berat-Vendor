<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('timesheets', function (Blueprint $table) {
            // Nambahin kolom qr_token setelah nomor dokumen, panjang 15 karakter & unik
            $table->string('qr_token', 15)->unique()->nullable()->after('timesheet_no');
        });
    }

    public function down()
    {
        Schema::table('timesheets', function (Blueprint $table) {
            $table->dropColumn('qr_token');
        });
    }
};