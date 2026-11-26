<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('thn_ajaran_id')
                ->constrained('tahun_ajaran')
                ->restrictOnDelete();

            $table->foreignId('wali_guru_id')
                ->constrained('guru')
                ->restrictOnDelete();

            $table->string('nama_kelas');
            $table->enum('tingkat', ['A', 'B']);
            $table->unsignedInteger('kapasitas');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};
