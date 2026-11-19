<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom tipe soal (string, bukan ENUM, supaya nambah tipe baru nanti tidak perlu ubah struktur)
        Schema::table('soal', function (Blueprint $table) {
            $table->string('tipe', 20)->default('pilihan_ganda')->after('ujian_id');
        });

        // kunci_jawaban jadi VARCHAR nullable: bisa menampung A-E, dan nanti kosong untuk essay
        DB::statement('ALTER TABLE soal MODIFY kunci_jawaban VARCHAR(255) NULL');
    }

    public function down(): void
    {
        Schema::table('soal', function (Blueprint $table) {
            $table->dropColumn('tipe');
        });
    }
};