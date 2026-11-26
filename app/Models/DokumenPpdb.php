<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DokumenPpdb extends Model
{
    use HasFactory;

    protected $table = 'dokumen_ppdb';

    public $timestamps = false;

    protected $fillable = [
        'ppdb_id',
        'jenis_dokumen',
        'file_path',
        'status_verifikasi',
        'catatan_revisi',
    ];

    public function ppdb(): BelongsTo
    {
        return $this->belongsTo(Ppdb::class, 'ppdb_id');
    }
}
