<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Opd extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'opd';

    protected $fillable = [
        'kode',
        'nama',
    ];

    public function units(): HasMany
    {
        return $this->hasMany(Unit::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function penugasanAuditor(): HasMany
    {
        return $this->hasMany(PenugasanAuditor::class);
    }

    public function dataUmum(): HasMany
    {
        return $this->hasMany(DataUmumOpd::class);
    }
}
