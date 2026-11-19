<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guru_mapel', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guru_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('mapel_id')->constrained('mapel')->cascadeOnDelete();
            $table->enum('status', ['menunggu', 'dikonfirmasi'])->default('menunggu');
            $table->timestamps();

            $table->unique('mapel_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guru_mapel');
    }
};