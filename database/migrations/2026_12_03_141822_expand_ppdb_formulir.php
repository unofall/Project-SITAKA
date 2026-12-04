<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       foreach (['ppdb','siswas'] as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->string('kewarganegaraan', 10)->nullable();
                $table->string('no_kitas', 40)->nullable()->unique();
                $table->string('no_kk', 16)->nullable();
                $table->string('no_registrasi_akta', 100)->nullable();
                $table->string('berkebutuhan_khusus', 150)->nullable();
                $table->string('kode_pos', 5)->nullable();
                $table->decimal('lintang', 9,6)->nullable();
                $table->decimal('bujur', 9,6)->nullable();
                $table->string('tempat_tinggal', 100)->nullable();
                $table->string('moda_transportasi', 100)->nullable();
                $table->string('pekerjaan_anak', 100)->nullable();
                $table->string('punya_kip', 5)->nullable();
                $table->string('akan_menerima_kip', 5)->nullable();
                $table->string('alasan_menolak_kip', 200)->nullable();
                $table->string('nik_ayah', 16)->nullable();
                $table->unsignedSmallInteger('tahun_lahir_ayah')->nullable();
                $table->string('pendidikan_ayah', 100)->nullable();
                $table->string('berkebutuhan_khusus_ayah', 150)->nullable();
                $table->string('nik_ibu', 16)->nullable();
                $table->unsignedSmallInteger('tahun_lahir_ibu')->nullable();
                $table->string('pendidikan_ibu', 100)->nullable();
                $table->string('berkebutuhan_khusus_ibu', 150)->nullable();
                $table->string('nik_wali', 16)->nullable();
                $table->unsignedSmallInteger('tahun_lahir_wali')->nullable();
                $table->string('pendidikan_wali', 100)->nullable();
                $table->string('pekerjaan_wali', 100)->nullable();
                $table->unsignedBigInteger('penghasilan_wali')->nullable();
                $table->string('berkebutuhan_khusus_wali', 150)->nullable();
                $table->string('no_telp_rumah', 20)->nullable();
                $table->decimal('lingkar_kepala', 5,2)->nullable();
                $table->decimal('jarak_sekolah_km', 6,2)->nullable();
                $table->unsignedSmallInteger('waktu_tempuh_menit')->nullable();
                $table->string('jenis_prestasi', 100)->nullable();
                $table->string('tingkat_prestasi', 100)->nullable();
                $table->string('nama_prestasi', 150)->nullable();
                $table->unsignedSmallInteger('tahun_prestasi')->nullable();
                $table->string('penyelenggara_prestasi', 150)->nullable();
                $table->string('jenis_beasiswa', 100)->nullable();
                $table->string('keterangan_beasiswa', 200)->nullable();
                $table->unsignedSmallInteger('tahun_mulai_beasiswa')->nullable();
                $table->unsignedSmallInteger('tahun_selesai_beasiswa')->nullable();
                $table->string('jenis_pendaftaran', 20)->nullable();
                $table->date('tanggal_masuk_sekolah_asal')->nullable();
                $table->string('sekolah_asal', 150)->nullable();
            });
            if (!Schema::hasColumn($name, 'nama_wali')) {
                Schema::table($name, fn (Blueprint $table) => $table->string('nama_wali', 150)->nullable());
            }
        }
        Schema::table('ppdb', fn (Blueprint $table) => $table->string('format_berkas', 20)->nullable());
        // WNA dapat menggunakan KITAS. Pertahankan indeks unik NIK yang sudah ada.
        Schema::table('siswas', fn (Blueprint $table) => $table->string('nik_anak', 30)->nullable()->change());
        foreach (['nis','nisn'] as $field) {
            $length = $field === 'nisn' ? 10 : 30;
            if (!Schema::hasColumn('siswas', $field)) {
                Schema::table('siswas', fn (Blueprint $table) => $table->string($field, $length)->nullable()->unique());
            } else {
                // NIS/NISN yang sudah tersedia tetap dipertahankan sebagai string nullable.
                Schema::table('siswas', fn (Blueprint $table) => $table->string($field, $length)->nullable()->change());
                // Ubah string kosong menjadi NULL; angka 0 tidak diubah otomatis.
                DB::table('siswas')->where($field, '')->update([$field=>null]);
                // Indeks tambahan ini menjaga keunikan jika sebelumnya belum ada indeks unik.
                Schema::table('siswas', fn (Blueprint $table) => $table->unique($field, 'siswas_ppdb_' . $field . '_unique'));
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (['ppdb', 'siswas'] as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->dropColumn('tanggal_masuk_sekolah_asal');
            });
        }
    }
};
