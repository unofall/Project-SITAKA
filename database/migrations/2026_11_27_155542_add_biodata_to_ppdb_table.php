<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Berdasarkan migration PPDB SITAKA sebelumnya.
        Schema::table('ppdb', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        Schema::table('ppdb', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->change();
            $table->string('nik_anak', 16)->nullable()->unique();
            $table->string('tempat_lahir', 100)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan'])->nullable();
            $table->string('agama', 30)->nullable();
            $table->enum('ukuran_baju', ['S', 'M', 'L', 'XL', 'Jumbo'])->nullable();
            $table->unsignedTinyInteger('anak_ke')->nullable();
            $table->unsignedTinyInteger('jumlah_saudara')->nullable();
            $table->string('nama_ayah', 150)->nullable();
            $table->string('pekerjaan_ayah', 100)->nullable();
            $table->string('nama_ibu', 150)->nullable();
            $table->string('pekerjaan_ibu', 100)->nullable();
            $table->string('no_whatsapp', 20)->nullable();
            $table->string('email_ortu', 150)->nullable();
            $table->text('alamat_domisili')->nullable();
            $table->boolean('pernyataan_ortu')->default(false);
        });

        Schema::table('ppdb', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        if (DB::table('ppdb')->whereNull('user_id')->exists()) {
            throw new \RuntimeException('Rollback ditolak: masih ada pendaftaran tanpa akun.');
        }

        Schema::table('ppdb', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropUnique(['nik_anak']);
        });

        Schema::table('ppdb', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
            $table->dropColumn([
                'nik_anak', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin',
                'agama', 'ukuran_baju', 'anak_ke', 'jumlah_saudara',
                'nama_ayah', 'pekerjaan_ayah', 'nama_ibu', 'pekerjaan_ibu',
                'no_whatsapp', 'email_ortu', 'alamat_domisili', 'pernyataan_ortu',
            ]);
        });

        Schema::table('ppdb', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->restrictOnDelete();
        });
    }
};
