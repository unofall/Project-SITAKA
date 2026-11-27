<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswas';

    protected $fillable = [
        'user_id',

        // Data siswa
        'nik_anak',
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
        'ukuran_baju',
        'anak_ke',
        'jumlah_saudara',

        // Data orang tua
        'nama_ayah',
        'nama_ibu',
        'nama_wali',
        'pekerjaan_ayah',
        'pekerjaan_ibu',
        'no_hp_orang_tua',
        'email_orang_tua',
        'alamat',

        // Data akademik
        'kelas_id',
        'tahun_ajaran_id',
        'tanggal_masuk',
        'foto',
        'status',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_masuk' => 'date',
        'anak_ke' => 'integer',
        'jumlah_saudara' => 'integer',
    ];

    // Relasi dengan akun user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi dengan kelas
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    // Relasi dengan tahun ajaran
    public function tahunAjaran()
    {
        return $this->belongsTo(
            TahunAjaran::class,
            'tahun_ajaran_id'
        );
    }

    // Relasi dengan riwayat pendaftaran PPDB
    public function ppdb()
    {
        return $this->hasMany(Ppdb::class, 'user_id', 'user_id');
    }

    // Relasi dengan absensi siswa
    public function absensiSiswa()
    {
        return $this->hasMany(AbsensiSiswa::class, 'siswa_id');
    }

    // Relasi dengan rapor
    public function rapor()
    {
        return $this->hasMany(Rapor::class, 'siswa_id');
    }

    // Relasi dengan 7 Kebiasaan Anak Indonesia Hebat
    public function kebiasaanSiswa()
    {
        return $this->hasMany(KebiasaanSiswa::class, 'siswa_id');
    }
}
