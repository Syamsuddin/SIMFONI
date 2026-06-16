<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilEvaluasi extends Model
{
    protected $table = 'hasil_evaluasi';

    protected $fillable = [
        'evaluasi_unit_id',
        'nilai_total',
        'predikat_kode',
        'predikat_label',
        'rincian',
        'dibekukan_at',
    ];

    protected function casts(): array
    {
        return [
            'nilai_total' => 'decimal:2',
            'rincian' => 'array',
            'dibekukan_at' => 'datetime',
        ];
    }

    public function evaluasiUnit(): BelongsTo
    {
        return $this->belongsTo(EvaluasiUnit::class);
    }
}
