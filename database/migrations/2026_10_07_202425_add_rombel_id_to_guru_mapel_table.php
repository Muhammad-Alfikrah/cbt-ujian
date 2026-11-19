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
        // 1. Tambah kolom rombel_id (kosong untuk mapel umum/agama) dan index pengganti
        Schema::table('guru_mapel', function (Blueprint $table) {
            $table->foreignId('rombel_id')
                ->nullable()
                ->after('mapel_id')
                ->constrained('rombel')
                ->cascadeOnDelete();

            $table->index('mapel_id', 'guru_mapel_mapel_id_index');
        });

        // 2. Baru lepas unique lama (sekarang aman karena foreign key sudah punya index lain)
        Schema::table('guru_mapel', function (Blueprint $table) {
            $table->dropUnique('guru_mapel_mapel_id_unique');
        });
    }

    public function down(): void
    {
        Schema::table('guru_mapel', function (Blueprint $table) {
            $table->unique('mapel_id', 'guru_mapel_mapel_id_unique');
        });

        Schema::table('guru_mapel', function (Blueprint $table) {
            $table->dropIndex('guru_mapel_mapel_id_index');
            $table->dropForeign(['rombel_id']);
            $table->dropColumn('rombel_id');
        });
    }
};
