<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Aspek extends Model
{
    protected $table = 'aspek';

    protected $fillable = [
        'instrumen_id',
        'nomor',
        'nama',
        'bobot_aspek',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'bobot_aspek' => 'decimal:4',
        ];
    }

    public function instrumen(): BelongsTo
    {
        return $this->belongsTo(Instrumen::class);
    }

    public function subAspeks(): HasMany
    {
        return $this->hasMany(SubAspek::class)->orderBy('urutan');
    }
}
