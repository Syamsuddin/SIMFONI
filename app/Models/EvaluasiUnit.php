<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EvaluasiUnit extends Model
{
    protected $table = 'evaluasi_unit';

    protected $fillable = [
        'periode_id',
        'unit_id',
        'instrumen_id',
        'status_pengisian',
    ];

    public function periode(): BelongsTo
    {
        return $this->belongsTo(PeriodeEvaluasi::class, 'periode_id');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function instrumen(): BelongsTo
    {
        return $this->belongsTo(Instrumen::class);
    }

    public function jawabans(): HasMany
    {
        return $this->hasMany(JawabanPernyataan::class);
    }
}
