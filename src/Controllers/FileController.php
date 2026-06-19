<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Kernel;
use App\Core\Request;
use App\Core\Response;

/**
 * Penyaji file terkontrol untuk aset yang disimpan di luar document root
 * (storage/uploads). Foto profil disimpan oleh UploadService di
 * storage/uploads/profile_photos dan TIDAK dapat diakses langsung oleh web
 * server — hanya melalui endpoint ini (auth-gated, nama tervalidasi, anti
 * path-traversal). Lihat ARCH_CONTRACTS §10/§11.
 */
final class FileController
{
    /** Ekstensi gambar yang diizinkan => Content-Type. */
    private const ALLOWED = [
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'gif'  => 'image/gif',
    ];

    public function __construct(private readonly Kernel $k)
    {
    }

    /**
     * GET /uploads/profile_photos/{name}
     *
     * @param array<string,string> $params
     */
    public function profilePhoto(Request $req, array $params = []): Response
    {
        $name = (string) ($params['name'] ?? '');

        // Hanya basename yang aman: tanpa pemisah path, tanpa '..'.
        if ($name === '' || $name !== basename($name) || preg_match('/^[A-Za-z0-9._-]+$/', $name) !== 1) {
            return $this->notFound();
        }

        $ext = strtolower((string) pathinfo($name, PATHINFO_EXTENSION));
        if (!isset(self::ALLOWED[$ext])) {
            return $this->notFound();
        }

        $dir = rtrim((string) config('app.uploads.base', ''), '/') . '/profile_photos';
        $realDir = realpath($dir);
        $real = realpath($dir . '/' . $name);

        // Pastikan file benar-benar berada di dalam direktori foto profil.
        if ($realDir === false || $real === false
            || !str_starts_with($real, $realDir . DIRECTORY_SEPARATOR)
            || !is_file($real)) {
            return $this->notFound();
        }

        $body = @file_get_contents($real);
        if ($body === false) {
            return $this->notFound();
        }

        return new Response($body, 200, [
            'Content-Type'           => self::ALLOWED[$ext],
            'Content-Length'         => (string) strlen($body),
            'Cache-Control'          => 'private, max-age=300',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function notFound(): Response
    {
        return new Response('', 404, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
