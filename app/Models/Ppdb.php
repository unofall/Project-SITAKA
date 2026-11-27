<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ppdb extends Model
{
    use HasFactory;

    protected $table = 'ppdb';

    public $timestamps = false;

    protected $fillable = [
        // Data pendaftaran
        'user_id',
        'no_pendaftaran',

        // Data calon siswa
        'nik_anak',
        'nama_calon_siswa',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
        'ukuran_baju',
        'anak_ke',
        'jumlah_saudara',

        // Data orang tua
        'nama_ayah',
        'pekerjaan_ayah',
        'nama_ibu',
        'pekerjaan_ibu',
        'no_whatsapp',
        'email_ortu',
        'alamat_domisili',

        // Informasi pendaftaran
        'pilihan_program',
        'pernyataan_ortu',
        'status_daftar',
        'tgl_daftar',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tgl_daftar' => 'datetime',
        'pernyataan_ortu' => 'boolean',
        'anak_ke' => 'integer',
        'jumlah_saudara' => 'integer',
    ];

    // Relasi dengan akun pengguna
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi dengan dokumen PPDB
    public function dokumen()
    {
        return $this->hasMany(DokumenPpdb::class, 'ppdb_id');
    }

    // Relasi dengan siswa yang sudah diterima
    public function siswa()
    {
        return $this->hasOne(Siswa::class, 'user_id', 'user_id');
    }
}
