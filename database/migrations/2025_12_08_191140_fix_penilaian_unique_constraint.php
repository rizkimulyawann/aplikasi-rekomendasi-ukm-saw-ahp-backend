<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Drop constraint lama jika ada (yang tidak include user_id)
        try {
            DB::statement('ALTER TABLE `penilaian` DROP INDEX `penilaian_ukm_id_kriteria_id_unique`');
        } catch (\Exception $e) {
            // Constraint tidak ada, skip
        }
        
        // Pastikan constraint baru dengan user_id sudah ada
        if (!Schema::hasIndex('penilaian', 'penilaian_user_unique')) {
            Schema::table('penilaian', function (Blueprint $table) {
                // Unique constraint: satu user hanya bisa input sekali per UKM+kriteria
                // Admin (user_id = null) dan user (user_id = X) bisa punya penilaian berbeda untuk UKM+kriteria yang sama
                $table->unique(['ukm_id', 'kriteria_id', 'user_id'], 'penilaian_user_unique');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop constraint baru
        if (Schema::hasIndex('penilaian', 'penilaian_user_unique')) {
            Schema::table('penilaian', function (Blueprint $table) {
                $table->dropUnique('penilaian_user_unique');
            });
        }
        
        // Kembalikan constraint lama (hanya untuk admin)
        Schema::table('penilaian', function (Blueprint $table) {
            $table->unique(['ukm_id', 'kriteria_id'], 'penilaian_ukm_id_kriteria_id_unique');
        });
    }
};
