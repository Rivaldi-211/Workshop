<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mst_mahasiswa', function (Blueprint $table) {
            $table->unique('stambuk');
        });

        Schema::table('mst_dosen', function (Blueprint $table) {
            $table->unique('nip');
        });

        Schema::table('mst_matakuliah', function (Blueprint $table) {
            $table->unique('kode');
        });
    }

    public function down(): void
    {
        Schema::table('mst_mahasiswa', function (Blueprint $table) {
            $table->dropUnique(['stambuk']);
        });

        Schema::table('mst_dosen', function (Blueprint $table) {
            $table->dropUnique(['nip']);
        });

        Schema::table('mst_matakuliah', function (Blueprint $table) {
            $table->dropUnique(['kode']);
        });
    }
};
