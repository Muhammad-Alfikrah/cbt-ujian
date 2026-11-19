<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('kelas', ['X', 'XI', 'XII'])->nullable()->after('role');
        });

        Schema::table('ujian', function (Blueprint $table) {
            $table->enum('kelas', ['X', 'XI', 'XII'])->nullable()->after('rombel_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('kelas');
        });

        Schema::table('ujian', function (Blueprint $table) {
            $table->dropColumn('kelas');
        });
    }
};