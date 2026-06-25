<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // 1. Matikan pengecekan Foreign Key sementara
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // 2. Ubah kolom jadi NULLABLE menggunakan SQL Murni
        // Kita gunakan MODIFY untuk memastikan tipe data tetap sama tapi statusnya jadi NULL
        DB::statement("ALTER TABLE heavy_equipments MODIFY vendor_id BIGINT UNSIGNED NULL");
        DB::statement("ALTER TABLE heavy_equipments MODIFY project_id BIGINT UNSIGNED NULL");

        // 3. Nyalakan kembali pengecekan Foreign Key
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    public function down()
    {
        // Kembalikan ke kondisi semula (NOT NULL) jika di-rollback
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Hati-hati: Rollback akan gagal jika kolom sudah terisi NULL. 
        // Biasanya dibiarkan saja, tapi ini kodenya jika ingin strict revert:
        // DB::statement("ALTER TABLE heavy_equipments MODIFY vendor_id BIGINT UNSIGNED NOT NULL");
        // DB::statement("ALTER TABLE heavy_equipments MODIFY project_id BIGINT UNSIGNED NOT NULL");

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
};