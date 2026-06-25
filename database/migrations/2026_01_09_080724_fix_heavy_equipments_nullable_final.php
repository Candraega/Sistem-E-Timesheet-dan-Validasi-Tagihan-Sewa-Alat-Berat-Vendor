<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // LANGKAH 1: Lepas Kunci Foreign Key Dulu
        // Kita pakai try-catch biar kalau kuncinya udah hilang duluan (karena error sebelumnya), migrasi gak berhenti.
        try {
            Schema::table('heavy_equipments', function (Blueprint $table) {
                // Hapus Index & Foreign Key berdasarkan nama kolom
                $table->dropForeign(['vendor_id']); 
                $table->dropForeign(['project_id']);
                // Hapus index biasa jika ada (kadang index bikin error saat modify)
                $table->dropIndex(['vendor_id']);
                $table->dropIndex(['project_id']);
            });
        } catch (\Exception $e) {
            // Lanjut aja kalau foreign key gak ketemu (berarti udah kehapus duluan)
        }

        // LANGKAH 2: Ubah Kolom Jadi Boleh Kosong (NULL) pakai SQL Murni
        // Kita ubah satu per satu biar aman
        DB::statement("ALTER TABLE heavy_equipments MODIFY vendor_id BIGINT UNSIGNED NULL DEFAULT NULL");
        DB::statement("ALTER TABLE heavy_equipments MODIFY project_id BIGINT UNSIGNED NULL DEFAULT NULL");

        // LANGKAH 3: Pasang Lagi Kuncinya
        Schema::table('heavy_equipments', function (Blueprint $table) {
            // Pasang lagi FK-nya (bisa disesuaikan referensinya)
            // Pastikan tabel 'vendors' dan 'projects' memang ada.
            
            // Tambah index dulu biar performa oke
            $table->index('vendor_id');
            $table->index('project_id');

            // Tambah constraint
            $table->foreign('vendor_id')->references('id')->on('vendors')->nullOnDelete();
            $table->foreign('project_id')->references('id')->on('projects')->nullOnDelete();
        });
    }

    public function down()
    {
        // Rollback logic (Opsional, kembalikan ke NOT NULL)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::statement("ALTER TABLE heavy_equipments MODIFY vendor_id BIGINT UNSIGNED NOT NULL");
        DB::statement("ALTER TABLE heavy_equipments MODIFY project_id BIGINT UNSIGNED NOT NULL");
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
};