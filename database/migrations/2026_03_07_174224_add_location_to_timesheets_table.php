<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('timesheets', function (Blueprint $table) {
            // Tambahkan kolom location bertipe string (misal maksimal 255 karakter)
            // after('shift') biar posisinya rapi bersebelahan sama data shift
            $table->string('location')->nullable();
        });
    }

    public function down()
    {
        Schema::table('timesheets', function (Blueprint $table) {
            $table->dropColumn('location');
        });
    }
};