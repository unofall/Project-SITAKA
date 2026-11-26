<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ppdb', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('no_pendaftaran')->unique();
            $table->string('nama_calon_siswa');
            $table->string('pilihan_program');
            $table->enum('status_daftar', ['pending', 'diproses', 'diterima', 'ditolak'])->default('pending');
            $table->dateTime('tgl_daftar');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppdb');
    }
};
