<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // Pastikan import ini ada

return new class extends Migration
{
public function up()
{
    Schema::table('heavy_equipments', function (Blueprint $table) {
        // PERHATIKAN: Harus ada ->nullable()
        $table->unsignedBigInteger('vendor_id')->nullable()->default(null)->change();
        $table->unsignedBigInteger('project_id')->nullable()->default(null)->change();
    });
}

    public function down()
    {
        // Kembalikan ke NOT NULL (Kalau rollback)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Hati-hati, ini akan error kalau ada data NULL saat rollback
        // Jadi kita biarkan saja nullable atau set default logic jika perlu
        DB::statement("ALTER TABLE heavy_equipments MODIFY vendor_id BIGINT UNSIGNED NOT NULL");
        DB::statement("ALTER TABLE heavy_equipments MODIFY project_id BIGINT UNSIGNED NOT NULL");

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
};