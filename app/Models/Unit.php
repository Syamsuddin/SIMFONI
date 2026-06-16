<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Unit extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'unit';

    protected $fillable = [
        'opd_id',
        'jenis',
        'nama',
        'nama_kepala',
        'jabatan_kepala',
    ];

    public function opd(): BelongsTo
    {
        return $this->belongsTo(Opd::class);
    }

    public function isUK(): bool
    {
        return $this->jenis === 'UK';
    }

    public function isUP(): bool
    {
        return $this->jenis === 'UP';
    }
}
