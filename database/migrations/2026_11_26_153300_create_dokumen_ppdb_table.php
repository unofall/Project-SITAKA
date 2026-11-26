<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_ppdb', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ppdb_id')->constrained('ppdb')->cascadeOnDelete();
            $table->string('jenis_dokumen');
            $table->string('file_path');
            $table->enum('status_verifikasi', ['pending', 'valid', 'revisi'])->default('pending');
            $table->text('catatan_revisi')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_ppdb');
    }
};
