<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DataUmumOpd extends Model
{
    protected $table = 'data_umum_opd';

    protected $fillable = [
        'periode_id',
        'opd_id',
        'payload',
    ];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
        ];
    }

    public function periode(): BelongsTo
    {
        return $this->belongsTo(PeriodeEvaluasi::class, 'periode_id');
    }

    public function opd(): BelongsTo
    {
        return $this->belongsTo(Opd::class);
    }
}
