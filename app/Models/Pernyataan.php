<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pernyataan extends Model
{
    protected $table = 'pernyataan';

    protected $fillable = [
        'sub_aspek_id',
        'bagian_id',
        'nomor',
        'teks',
        'urutan',
    ];

    public function subAspek(): BelongsTo
    {
        return $this->belongsTo(SubAspek::class);
    }

    public function bagian(): BelongsTo
    {
        return $this->belongsTo(Bagian::class);
    }

    public function pilihans(): HasMany
    {
        return $this->hasMany(Pilihan::class)->orderBy('level');
    }
}
