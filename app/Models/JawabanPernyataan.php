<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JawabanPernyataan extends Model
{
    protected $table = 'jawaban_pernyataan';

    protected $fillable = [
        'evaluasi_unit_id',
        'pernyataan_id',
        'is_na',
        'pilihan_mandiri_id',
        'kondisi_faktual',
        'pilihan_nilai_mandiri_id',
        'catatan_mandiri',
        'pilihan_final_id',
        'pilihan_nilai_final_id',
        'catatan_final',
        'rekomendasi',
    ];

    protected function casts(): array
    {
        return [
            'is_na' => 'boolean',
        ];
    }

    public function evaluasiUnit(): BelongsTo
    {
        return $this->belongsTo(EvaluasiUnit::class);
    }

    public function pernyataan(): BelongsTo
    {
        return $this->belongsTo(Pernyataan::class);
    }

    public function pilihanMandiri(): BelongsTo
    {
        return $this->belongsTo(Pilihan::class, 'pilihan_mandiri_id');
    }

    public function buktiDukungs(): HasMany
    {
        return $this->hasMany(BuktiDukung::class, 'jawaban_pernyataan_id');
    }
}
