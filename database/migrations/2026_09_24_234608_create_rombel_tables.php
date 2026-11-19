<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rombel', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mapel_id')->constrained('mapel')->cascadeOnDelete();
            $table->string('nama_rombel', 100);
            $table->timestamps();

            $table->unique(['mapel_id', 'nama_rombel']);
        });

        Schema::create('rombel_siswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rombel_id')->constrained('rombel')->cascadeOnDelete();
            $table->foreignId('siswa_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['rombel_id', 'siswa_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rombel_siswa');
        Schema::dropIfExists('rombel');
    }
};