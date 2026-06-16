<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PeriodeEvaluasi extends Model
{
    use HasFactory;

    protected $table = 'periode_evaluasi';

    protected $fillable = [
        'tahun',
        'status',
        'tanggal_buka',
        'tanggal_exit_meeting',
        'locked_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_buka' => 'date',
            'tanggal_exit_meeting' => 'date',
            'locked_at' => 'datetime',
        ];
    }

    public function penugasanAuditor(): HasMany
    {
        return $this->hasMany(PenugasanAuditor::class, 'periode_id');
    }

    public function isLocked(): bool
    {
        return $this->locked_at !== null;
    }
}
