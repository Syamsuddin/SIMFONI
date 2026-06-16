<?php

namespace App\Services;

use App\Models\BuktiDukung;
use App\Models\JawabanPernyataan;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class BuktiDukungStorage
{
    private const ALLOWED_MIMES = ['application/pdf', 'image/jpeg', 'image/png'];
    private const MAX_SIZE_BYTES = 5 * 1024 * 1024;

    public function store(UploadedFile $file, JawabanPernyataan $jawaban, int $uploaderId): BuktiDukung
    {
        $this->validate($file);

        $path = $file->store("bukti/{$jawaban->evaluasi_unit_id}", 'local');

        return BuktiDukung::create([
            'jawaban_pernyataan_id' => $jawaban->id,
            'original_name' => $file->getClientOriginalName(),
            'path' => $path,
            'mime' => $file->getMimeType(),
            'size_bytes' => $file->getSize(),
            'uploaded_by' => $uploaderId,
        ]);
    }

    public function delete(BuktiDukung $bukti): void
    {
        Storage::disk('local')->delete($bukti->path);
        $bukti->delete();
    }

    public function path(BuktiDukung $bukti): string
    {
        return Storage::disk('local')->path($bukti->path);
    }

    private function validate(UploadedFile $file): void
    {
        if (! in_array($file->getMimeType(), self::ALLOWED_MIMES)) {
            abort(422, 'Format file tidak diizinkan. Hanya PDF, JPG, PNG.');
        }

        if ($file->getSize() > self::MAX_SIZE_BYTES) {
            abort(422, 'Ukuran file melebihi 5 MB.');
        }
    }
}
