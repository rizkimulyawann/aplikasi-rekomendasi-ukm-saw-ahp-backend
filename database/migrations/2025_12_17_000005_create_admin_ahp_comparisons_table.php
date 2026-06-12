<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_ahp_comparisons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kriteria_id_1')->constrained('kriteria')->onDelete('cascade');
            $table->foreignId('kriteria_id_2')->constrained('kriteria')->onDelete('cascade');
            $table->decimal('value', 12, 6);
            $table->timestamps();

            $table->unique(['kriteria_id_1', 'kriteria_id_2'], 'admin_ahp_comparisons_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_ahp_comparisons');
    }
};
