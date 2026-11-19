<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ujian', function (Blueprint $table) {
            $table->string('token', 6)->nullable()->unique()->after('tampilkan_nilai');
        });

        Schema::table('sesi_ujian', function (Blueprint $table) {
            $table->boolean('perlu_token')->default(false)->after('urutan_soal');
        });

        // Beri token ke semua ujian yang sudah ada
        $huruf = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $dipakai = [];

        foreach (DB::table('ujian')->pluck('id') as $id) {
            do {
                $token = '';
                for ($i = 0; $i < 6; $i++) {
                    $token .= $huruf[random_int(0, strlen($huruf) - 1)];
                }
            } while (isset($dipakai[$token]));

            $dipakai[$token] = true;
            DB::table('ujian')->where('id', $id)->update(['token' => $token]);
        }
    }

    public function down(): void
    {
        Schema::table('sesi_ujian', function (Blueprint $table) {
            $table->dropColumn('perlu_token');
        });

        Schema::table('ujian', function (Blueprint $table) {
            $table->dropColumn('token');
        });
    }
};