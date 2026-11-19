<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bank_soal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guru_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('mapel_id')->constrained('mapel')->cascadeOnDelete();
            $table->string('tipe', 20)->default('pilihan_ganda');
            $table->text('pertanyaan');
            $table->string('gambar_soal')->nullable();
            $table->json('opsi_jawaban')->nullable();
            $table->string('kunci_jawaban')->nullable();
            $table->timestamps();

            // Mempercepat pencarian "bank soal milik guru X untuk mapel Y"
            $table->index(['guru_id', 'mapel_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bank_soal');
    }
};