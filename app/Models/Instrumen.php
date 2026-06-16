<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Instrumen extends Model
{
    protected $table = 'instrumen';

    protected $fillable = [
        'jenis',
        'tahun',
        'versi',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function aspeks(): HasMany
    {
        return $this->hasMany(Aspek::class, 'instrumen_id')->orderBy('urutan');
    }

    public function isUK(): bool
    {
        return $this->jenis === 'ASKI-UK';
    }

    public function isUP(): bool
    {
        return $this->jenis === 'ASKI-UP';
    }

    public function totalPernyataan(): int
    {
        return Pernyataan::whereIn(
            'sub_aspek_id',
            SubAspek::whereIn('aspek_id', $this->aspeks()->pluck('id'))->pluck('id')
        )->count();
    }
}
