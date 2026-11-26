<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rapor extends Model
{
    use HasFactory;

    protected $table = 'rapors';

    public $timestamps = true;

    protected $fillable = [
        'siswa_id',
        'guru_id',
        'kelas_id',
        'tahun_ajaran_id',
        'catatan_guru',
        'saran_orang_tua',
        'tanggal_rapor',
        'status',
    ];

    protected $casts = [
        'tanggal_rapor' => 'date',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    public function detailRapor(): HasMany
    {
        return $this->hasMany(DetailRapor::class, 'rapor_id');
    }
}
