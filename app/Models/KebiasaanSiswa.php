<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KebiasaanSiswa extends Model
{
    use HasFactory;

    protected $table = 'kebiasaan_siswas';

    public $timestamps = true;

    protected $fillable = [
        'siswa_id',
        'tanggal',
        'bangun_pagi',
        'makan_sehat',
        'berolahraga',
        'beribadah',
        'gemar_belajar',
        'bermasyarakat',
        'tidur_cepat',
        'foto_kolase',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }
}
