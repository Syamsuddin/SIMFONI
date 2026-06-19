<?php

declare(strict_types=1);

namespace App\Services;

use RuntimeException;

/**
 * Secure profile-photo upload (ARCH_CONTRACTS §10/§11).
 *
 * Security posture:
 *  - The image TYPE is established with getimagesize() (and the IMAGETYPE_*
 *    constant), NEVER the client-supplied MIME type or extension.
 *  - Only JPEG / PNG / GIF are accepted (server-determined whitelist).
 *  - The file is ALWAYS re-encoded through GD. This strips any embedded
 *    payload (polyglot/EXIF/script) so what lands on disk is a clean image
 *    produced by GD, not the bytes the client uploaded.
 *  - The stored filename is fully random (bin2hex(random_bytes(16))); the
 *    client basename is discarded entirely (no path traversal, no overwrite).
 *  - Failures throw a generic RuntimeException — internal detail never leaks.
 */
final class UploadService
{
    /** Hard cap on the accepted upload size (5 MiB). */
    private const MAX_BYTES = 5 * 1024 * 1024;

    /** Server-determined whitelist: IMAGETYPE_* => [extension, re-encoder]. */
    private const ALLOWED = [
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG  => 'png',
        IMAGETYPE_GIF  => 'gif',
    ];

    /**
     * Validate, re-encode, and store an uploaded profile photo.
     *
     * @param array<string,mixed> $file A single $_FILES[...] entry.
     * @return string The generated filename (e.g. "a1b2...c3.png"), relative to
     *                the profile_photos directory.
     *
     * @throws RuntimeException on any validation or storage failure (generic).
     */
    public function storeProfilePhoto(array $file, int $userId): string
    {
        $this->guardUploadOk($file);

        $tmpPath = (string) ($file['tmp_name'] ?? '');
        if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
            throw new RuntimeException('Berkas unggahan tidak valid.');
        }

        $size = (int) ($file['size'] ?? 0);
        if ($size <= 0 || $size > self::MAX_BYTES) {
            throw new RuntimeException('Ukuran berkas tidak valid.');
        }

        // Determine the real image type from the file contents (NOT the client).
        $info = @getimagesize($tmpPath);
        if ($info === false || !isset($info[2])) {
            throw new RuntimeException('Berkas bukan gambar yang valid.');
        }

        $imageType = (int) $info[2];
        if (!array_key_exists($imageType, self::ALLOWED)) {
            throw new RuntimeException('Tipe gambar tidak diizinkan.');
        }

        // Decode the source into a GD resource (only via the matched decoder).
        $image = $this->decode($tmpPath, $imageType);

        // Random, unguessable filename — client name is discarded entirely.
        $extension = self::ALLOWED[$imageType];
        $filename  = bin2hex(random_bytes(16)) . '.' . $extension;

        $directory = $this->profilePhotoDir();
        $this->ensureDirectory($directory);

        $destination = $directory . '/' . $filename;

        // ALWAYS re-encode through GD so the stored bytes are GD output, never
        // the original upload (defangs polyglot/embedded-payload attacks).
        $this->reEncode($image, $imageType, $destination);

        imagedestroy($image);

        if (!is_file($destination)) {
            throw new RuntimeException('Gagal menyimpan berkas.');
        }

        return $filename;
    }

    /**
     * @param array<string,mixed> $file
     */
    private function guardUploadOk(array $file): void
    {
        $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;
        if (!is_int($error)) {
            $error = (int) $error;
        }
        if ($error !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Unggahan gagal.');
        }
    }

    /**
     * Decode the uploaded image with the decoder matching its REAL type.
     *
     * @return \GdImage
     */
    private function decode(string $path, int $imageType): \GdImage
    {
        $image = match ($imageType) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
            IMAGETYPE_PNG  => @imagecreatefrompng($path),
            IMAGETYPE_GIF  => @imagecreatefromgif($path),
            default        => false,
        };

        if (!$image instanceof \GdImage) {
            throw new RuntimeException('Gagal memproses gambar.');
        }

        return $image;
    }

    /**
     * Re-encode the GD image to its destination in the matched format,
     * preserving alpha for PNG.
     */
    private function reEncode(\GdImage $image, int $imageType, string $destination): void
    {
        $ok = match ($imageType) {
            IMAGETYPE_JPEG => imagejpeg($image, $destination, 85),
            IMAGETYPE_PNG  => $this->encodePng($image, $destination),
            IMAGETYPE_GIF  => imagegif($image, $destination),
            default        => false,
        };

        if ($ok !== true) {
            // Clean up a partial write before failing.
            if (is_file($destination)) {
                @unlink($destination);
            }
            throw new RuntimeException('Gagal menyimpan gambar.');
        }
    }

    private function encodePng(\GdImage $image, string $destination): bool
    {
        // Preserve transparency on re-encode.
        imagealphablending($image, false);
        imagesavealpha($image, true);

        return imagepng($image, $destination, 6);
    }

    private function profilePhotoDir(): string
    {
        $base = (string) config('app.uploads.base', '');
        if ($base === '') {
            throw new RuntimeException('Lokasi penyimpanan tidak dikonfigurasi.');
        }

        return rtrim($base, '/\\') . '/profile_photos';
    }

    private function ensureDirectory(string $directory): void
    {
        if (is_dir($directory)) {
            return;
        }

        if (!@mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new RuntimeException('Gagal menyiapkan lokasi penyimpanan.');
        }
    }
}
