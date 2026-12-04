<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('siswas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->restrictOnDelete();

            // Data siswa
            $table->string('nik_anak', 30)->unique();
            $table->string('nama', 150);
            $table->string('tempat_lahir', 100);
            $table->date('tanggal_lahir');

            $table->enum('jenis_kelamin', [
                'Laki-laki',
                'Perempuan'
            ]);

            $table->string('agama', 30);

            $table->enum('ukuran_baju', [
                'S', 'M', 'L', 'XL', 'Jumbo'
            ])->nullable();

            $table->decimal('tinggi_badan', 5, 1)->nullable(); // cm
            $table->decimal('berat_badan', 5, 1)->nullable(); // kg
            $table->unsignedBigInteger('penghasilan_ayah')->nullable(); // Rp/bulan
            $table->unsignedBigInteger('penghasilan_ibu')->nullable(); // Rp/bulan

            // Data orang tua atau wali
            $table->string('nama_ayah', 150)->nullable();
            $table->string('nama_ibu', 150)->nullable();
            $table->string('nama_wali', 150)->nullable();
            $table->string('pekerjaan_ayah', 100)->nullable();
            $table->string('pekerjaan_ibu', 100)->nullable();
            $table->string('no_hp_orang_tua', 20);
            $table->string('email_orang_tua', 150)->nullable();
            $table->text('alamat');

            // Data akademik
            $table->foreignId('kelas_id')
                ->constrained('kelas')
                ->restrictOnDelete();

            $table->foreignId('tahun_ajaran_id')
                ->constrained('tahun_ajaran')
                ->restrictOnDelete();

            $table->date('tanggal_masuk');
            $table->string('foto', 255)->nullable();

            $table->enum('status', [
                'aktif',
                'lulus',
                'pindah',
                'nonaktif'
            ])->default('aktif');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('siswas');
    }
};
