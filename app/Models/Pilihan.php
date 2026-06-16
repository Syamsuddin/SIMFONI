<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pilihan extends Model
{
    protected $table = 'pilihan';

    protected $fillable = [
        'pernyataan_id',
        'level',
        'skor',
        'keterangan',
        'kriteria',
        'urutan',
    ];

    public function pernyataan(): BelongsTo
    {
        return $this->belongsTo(Pernyataan::class);
    }
}
