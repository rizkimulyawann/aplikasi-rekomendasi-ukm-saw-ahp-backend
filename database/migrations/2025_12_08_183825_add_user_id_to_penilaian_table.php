<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Cek apakah kolom user_id sudah ada
        if (!Schema::hasColumn('penilaian', 'user_id')) {
            Schema::table('penilaian', function (Blueprint $table) {
                // Tambah kolom user_id dulu
                $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->onDelete('cascade');
            });
        }
        
        // Buat unique constraint baru dengan user_id jika belum ada
        // Note: Kita tidak drop constraint lama karena digunakan oleh foreign key
        // Unique constraint baru akan memungkinkan multiple penilaian dengan user_id berbeda
        if (!Schema::hasIndex('penilaian', 'penilaian_user_unique')) {
            Schema::table('penilaian', function (Blueprint $table) {
                // Unique constraint untuk user penilaian: satu user hanya bisa input sekali per UKM+kriteria
                // Admin penilaian (user_id = null) tetap menggunakan constraint lama
                $table->unique(['ukm_id', 'kriteria_id', 'user_id'], 'penilaian_user_unique');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penilaian', function (Blueprint $table) {
            $table->dropUnique('penilaian_unique');
        });
        
        Schema::table('penilaian', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
            $table->unique(['ukm_id', 'kriteria_id']);
        });
    }
};
