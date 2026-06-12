<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_ahp_profiles', function (Blueprint $table) {
            $table->id();
            $table->decimal('lambda_max', 12, 6)->nullable();
            $table->decimal('ci', 12, 6)->nullable();
            $table->decimal('cr', 12, 6)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_ahp_profiles');
    }
};
