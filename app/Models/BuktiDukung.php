<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BuktiDukung extends Model
{
    protected $table = 'bukti_dukung';

    protected $fillable = [
        'jawaban_pernyataan_id',
        'original_name',
        'path',
        'mime',
        'size_bytes',
        'uploaded_by',
    ];

    public function jawabanPernyataan(): BelongsTo
    {
        return $this->belongsTo(JawabanPernyataan::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
