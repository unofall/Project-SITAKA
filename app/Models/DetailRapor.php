<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailRapor extends Model
{
    use HasFactory;

    protected $table = 'detail_rapors';

    public $timestamps = true;

    protected $fillable = [
        'rapor_id',
        'aspek_penilaian',
        'indikator',
        'nilai',
        'deskripsi',
    ];

    public function rapor(): BelongsTo
    {
        return $this->belongsTo(Rapor::class, 'rapor_id');
    }
}
