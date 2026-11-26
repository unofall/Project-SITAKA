<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kebiasaan_siswas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswas')->restrictOnDelete();
            $table->date('tanggal');
            $table->time('bangun_pagi');
            $table->time('makan_sehat');
            $table->time('berolahraga');
            $table->time('beribadah');
            $table->time('gemar_belajar');
            $table->time('bermasyarakat');
            $table->time('tidur_cepat');
            $table->string('foto_kolase', 255);
            $table->timestamps();
            $table->unique(['siswa_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kebiasaan_siswas');
    }
};
