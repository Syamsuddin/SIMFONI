<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SubAspek extends Model
{
    protected $table = 'sub_aspek';

    protected $fillable = [
        'aspek_id',
        'nomor',
        'nama',
        'bobot_sub_aspek',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'bobot_sub_aspek' => 'decimal:4',
        ];
    }

    public function aspek(): BelongsTo
    {
        return $this->belongsTo(Aspek::class);
    }

    public function bagians(): HasMany
    {
        return $this->hasMany(Bagian::class)->orderBy('urutan');
    }

    public function pernyataans(): HasMany
    {
        return $this->hasMany(Pernyataan::class)->orderBy('urutan');
    }
}
