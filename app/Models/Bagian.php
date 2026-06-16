<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bagian extends Model
{
    protected $table = 'bagian';

    protected $fillable = [
        'sub_aspek_id',
        'kode',
        'nama',
        'urutan',
    ];

    public function subAspek(): BelongsTo
    {
        return $this->belongsTo(SubAspek::class);
    }

    public function pernyataans(): HasMany
    {
        return $this->hasMany(Pernyataan::class)->orderBy('urutan');
    }
}
