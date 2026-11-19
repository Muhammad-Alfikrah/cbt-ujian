<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sesi_ujian', function (Blueprint $table) {
            // Simpan urutan ID soal hasil acak, generate 1x saat siswa mulai ujian
            $table->json('urutan_soal')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('sesi_ujian', function (Blueprint $table) {
            $table->dropColumn('urutan_soal');
        });
    }
};