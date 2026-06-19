<?php

declare(strict_types=1);

namespace App\Auth;

/**
 * Immutable, serializable representation of the authenticated user and the
 * server-resolved scope used for authorization (ARCH_CONTRACTS §5).
 *
 * The scope fields (currentOpdId / unitKearsipanId / unitPengolahId /
 * availableOpd) are ALWAYS resolved on the server from level_id +
 * user_opd_assignments for the active tahun — never trusted from the request.
 */
final class UserContext
{
    /**
     * @param array<int,array{opd_id:int,nama_opd:string}> $availableOpd
     * @param array<int,string>                            $permissions
     */
    public function __construct(
        public readonly int $userId,
        public readonly string $username,
        public readonly string $namaLengkap,
        public readonly Role $role,
        public readonly int $levelId,
        public readonly array $availableOpd = [],
        public readonly ?int $currentOpdId = null,
        public readonly ?int $unitKearsipanId = null,
        public readonly ?int $unitPengolahId = null,
        public readonly array $permissions = [],
        public readonly ?string $photoProfile = null,
    ) {
    }

    public function isAdmin(): bool
    {
        return $this->role === Role::ADMIN;
    }

    /**
     * Whether the user holds a named permission. Admins implicitly hold all.
     */
    public function can(string $perm): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        return in_array($perm, $this->permissions, true);
    }

    /**
     * The OPD ids this user may operate on (extracted from availableOpd).
     *
     * @return array<int,int>
     */
    public function availableOpdIds(): array
    {
        $ids = [];
        foreach ($this->availableOpd as $opd) {
            if (isset($opd['opd_id'])) {
                $ids[] = (int) $opd['opd_id'];
            }
        }

        return array_values(array_unique($ids));
    }

    /**
     * Serialize for storage in the session under 'user_context'.
     *
     * @return array<string,mixed>
     */
    public function toArray(): array
    {
        return [
            'user_id' => $this->userId,
            'username' => $this->username,
            'nama_lengkap' => $this->namaLengkap,
            'role' => $this->role->value,
            'level_id' => $this->levelId,
            'available_opd' => $this->availableOpd,
            'current_opd_id' => $this->currentOpdId,
            'unit_kearsipan_id' => $this->unitKearsipanId,
            'unit_pengolah_id' => $this->unitPengolahId,
            'permissions' => $this->permissions,
            'photo_profile' => $this->photoProfile,
        ];
    }

    /**
     * Rebuild from the session payload produced by toArray().
     *
     * @param array<string,mixed> $a
     */
    public static function fromArray(array $a): self
    {
        $roleValue = (string) ($a['role'] ?? Role::PUBLIC->value);
        $role = Role::tryFrom($roleValue) ?? Role::PUBLIC;

        /** @var array<int,array{opd_id:int,nama_opd:string}> $availableOpd */
        $availableOpd = is_array($a['available_opd'] ?? null) ? $a['available_opd'] : [];

        /** @var array<int,string> $permissions */
        $permissions = is_array($a['permissions'] ?? null) ? $a['permissions'] : [];

        return new self(
            userId: (int) ($a['user_id'] ?? 0),
            username: (string) ($a['username'] ?? ''),
            namaLengkap: (string) ($a['nama_lengkap'] ?? ''),
            role: $role,
            levelId: (int) ($a['level_id'] ?? $role->levelId()),
            availableOpd: $availableOpd,
            currentOpdId: isset($a['current_opd_id']) ? (int) $a['current_opd_id'] : null,
            unitKearsipanId: isset($a['unit_kearsipan_id']) ? (int) $a['unit_kearsipan_id'] : null,
            unitPengolahId: isset($a['unit_pengolah_id']) ? (int) $a['unit_pengolah_id'] : null,
            permissions: $permissions,
            photoProfile: isset($a['photo_profile']) && $a['photo_profile'] !== null
                ? (string) $a['photo_profile']
                : null,
        );
    }
}
