<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use Throwable;

/**
 * Data access for the `app_settings` key-value table.
 *
 * Authoritative columns (database/migrations/0007_app_settings.sql):
 *   setting_key (PK), setting_value, updated_at.
 *
 * Semua query prepared. Repository ini TOLERAN bila tabel belum ada (mis.
 * migrasi 0007 belum dijalankan): pembacaan mengembalikan nilai default dan
 * penulisan dilewati secara senyap, sehingga aplikasi tidak rusak.
 */
final class SettingRepository
{
    public function __construct(private readonly Database $db)
    {
    }

    /**
     * Ambil satu nilai pengaturan; kembalikan $default bila tidak ada / tabel
     * belum ada.
     */
    public function get(string $key, ?string $default = null): ?string
    {
        try {
            $row = $this->db->selectOne(
                'SELECT setting_value FROM app_settings WHERE setting_key = ? LIMIT 1',
                [$key]
            );
        } catch (Throwable) {
            return $default;
        }

        if ($row === null || !array_key_exists('setting_value', $row) || $row['setting_value'] === null) {
            return $default;
        }

        return (string) $row['setting_value'];
    }

    /**
     * Seluruh pengaturan sebagai peta key => value.
     *
     * @return array<string,string|null>
     */
    public function all(): array
    {
        try {
            $rows = $this->db->select('SELECT setting_key, setting_value FROM app_settings');
        } catch (Throwable) {
            return [];
        }

        $out = [];
        foreach ($rows as $row) {
            $key = (string) ($row['setting_key'] ?? '');
            if ($key === '') {
                continue;
            }
            $value = $row['setting_value'];
            $out[$key] = $value === null ? null : (string) $value;
        }

        return $out;
    }

    /**
     * Simpan satu pengaturan (upsert). Mengembalikan true bila tersimpan.
     */
    public function set(string $key, ?string $value): bool
    {
        try {
            $this->db->execute(
                'INSERT INTO app_settings (setting_key, setting_value) VALUES (?, ?)
                 ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)',
                [$key, $value]
            );

            return true;
        } catch (Throwable) {
            return false;
        }
    }

    /**
     * Simpan banyak pengaturan dalam satu transaksi (upsert). Mengembalikan
     * true bila seluruhnya tersimpan; false bila tabel belum ada / gagal.
     *
     * @param array<string,string|null> $pairs
     */
    public function setMany(array $pairs): bool
    {
        if ($pairs === []) {
            return true;
        }

        try {
            $this->db->transaction(function (Database $db) use ($pairs): void {
                foreach ($pairs as $key => $value) {
                    $db->execute(
                        'INSERT INTO app_settings (setting_key, setting_value) VALUES (?, ?)
                         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)',
                        [(string) $key, $value === null ? null : (string) $value]
                    );
                }
            });

            return true;
        } catch (Throwable) {
            return false;
        }
    }
}
