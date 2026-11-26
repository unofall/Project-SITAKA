<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ppdb extends Model
{
    use HasFactory;

    protected $table = 'ppdb';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'no_pendaftaran',
        'nama_calon_siswa',
        'pilihan_program',
        'status_daftar',
        'tgl_daftar',
    ];

    protected $casts = [
        'tgl_daftar' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function dokumen(): HasMany
    {
        return $this->hasMany(DokumenPpdb::class, 'ppdb_id');
    }
}
