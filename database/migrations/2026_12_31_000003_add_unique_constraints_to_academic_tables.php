<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mahasiswas', function (Blueprint $table) {
            $table->unique('email');
        });

        Schema::table('mahasiswa_matkul', function (Blueprint $table) {
            $table->unique(['mahasiswa_id', 'mata_kuliah_id'], 'mahasiswa_matkul_unique');
        });
    }

    public function down(): void
    {
        Schema::table('mahasiswas', function (Blueprint $table) {
            $table->dropUnique(['email']);
        });

        Schema::table('mahasiswa_matkul', function (Blueprint $table) {
            $table->dropUnique('mahasiswa_matkul_unique');
        });
    }
};
