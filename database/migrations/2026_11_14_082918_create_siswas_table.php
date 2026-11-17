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
        Schema::create('siswas', function (Blueprint $table) {
            $table->id();

            // Identitas siswa
            $table->string('nik_anak', 30)->nullable()->unique();
            $table->string('nis', 30)->nullable()->unique();
            $table->string('nama', 150);
            $table->string('tempat_lahir', 100)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->string('agama', 30)->nullable();

            // Informasi orang tua/wali
            $table->string('nama_ayah', 150)->nullable();
            $table->string('nama_ibu', 150)->nullable();
            $table->string('nama_wali', 150)->nullable();
            $table->string('pekerjaan_ayah', 100)->nullable();
            $table->string('pekerjaan_ibu', 100)->nullable();
            $table->string('no_hp_orang_tua', 20)->nullable();
            $table->string('email_orang_tua', 150)->nullable();

            // Alamat
            $table->text('alamat')->nullable();

            // Data akademik
            // $table->unsignedBigInteger('kelas_id')->nullable();
            // $table->unsignedBigInteger('tahun_ajaran_id')->nullable();
            $table->date('tanggal_masuk')->nullable();

            // Data tambahan
            $table->string('foto')->nullable();
            $table->enum('status', [
                'aktif',
                'lulus',
                'pindah',
                'nonaktif'
            ])->default('aktif');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswas_');
    }
};
