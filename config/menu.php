<?php

declare(strict_types=1);

/**
 * SINGLE SOURCE OF TRUTH for the SIMFONI navbar.
 *
 * Mapped 1:1 from MENU.md (same label + same Bootstrap icon) to clean routes,
 * with allowed roles per ROLES.md. Parent menus use nested 'children'.
 *
 * Roles use Role enum values: ADMIN, AUDITOR, PJ_UK, PJ_UP, PUBLIC.
 * Rbac::menuFor(Role) filters this tree by the 'roles' membership.
 *
 * @return array<int,array<string,mixed>>
 */
return [
    // 1. Beranda
    [
        'label' => 'Beranda',
        'icon'  => 'house-fill',
        'route' => '/',
        'roles' => ['ADMIN', 'AUDITOR', 'PJ_UK', 'PJ_UP', 'PUBLIC'],
    ],

    // 2. Admin (parent) — ADMIN only
    [
        'label'    => 'Admin',
        'icon'     => 'gear-fill',
        'roles'    => ['ADMIN'],
        'children' => [
            [
                'label' => 'Pengaturan',
                'icon'  => 'sliders',
                'route' => '/master/pengaturan',
                'roles' => ['ADMIN'],
            ],
            [
                'label' => 'Master Tahun',
                'icon'  => 'calendar3',
                'route' => '/master/tahun',
                'roles' => ['ADMIN'],
            ],
            [
                'label' => 'Master OPD',
                'icon'  => 'building',
                'route' => '/master/opd',
                'roles' => ['ADMIN'],
            ],
            [
                'label' => 'Organisasi Kearsipan',
                'icon'  => 'diagram-3-fill',
                'route' => '/master/organisasi',
                'roles' => ['ADMIN'],
            ],
            [
                'label' => 'Master User',
                'icon'  => 'people-fill',
                'route' => '/master/user',
                'roles' => ['ADMIN'],
            ],
            [
                'label' => 'Master Auditor',
                'icon'  => 'person-check-fill',
                'route' => '/master/auditor',
                'roles' => ['ADMIN'],
            ],
            [
                'label' => 'Master Form UK',
                'icon'  => 'archive',
                'route' => '/master/instrumen-uk',
                'roles' => ['ADMIN'],
            ],
            [
                'label' => 'Master Form UP',
                'icon'  => 'folder',
                'route' => '/master/instrumen-up',
                'roles' => ['ADMIN'],
            ],
            [
                'label' => 'Master Jadwal',
                'icon'  => 'calendar-event',
                'route' => '/master/jadwal',
                'roles' => ['ADMIN'],
            ],
            [
                'label' => 'Log System',
                'icon'  => 'activity',
                'route' => '/master/log',
                'roles' => ['ADMIN'],
            ],
        ],
    ],

    // 3. UK (parent) — ADMIN, AUDITOR, PJ_UK
    [
        'label'    => 'UK',
        'icon'     => 'archive-fill',
        'roles'    => ['ADMIN', 'AUDITOR', 'PJ_UK'],
        'children' => [
            [
                'label' => 'Data Umum',
                'icon'  => 'info-circle',
                'route' => '/uk/data-umum',
                'roles' => ['ADMIN', 'AUDITOR', 'PJ_UK'],
            ],
            [
                'label' => 'Evaluasi Mandiri',
                'icon'  => 'clipboard-data',
                'route' => '/uk/evaluasi-mandiri',
                'roles' => ['ADMIN', 'AUDITOR', 'PJ_UK'],
            ],
            [
                'label' => 'RHAS',
                'icon'  => 'file-earmark-text',
                'route' => '/uk/rhas',
                'roles' => ['ADMIN', 'AUDITOR', 'PJ_UK'],
            ],
            [
                'label' => 'Evaluasi Final',
                'icon'  => 'check-circle',
                'route' => '/uk/evaluasi-final',
                'roles' => ['ADMIN', 'AUDITOR'],
            ],
            [
                'label' => 'LAKI',
                'icon'  => 'award',
                'route' => '/uk/laki',
                'roles' => ['ADMIN', 'AUDITOR'],
            ],
        ],
    ],

    // 4. UP (parent) — ADMIN, AUDITOR, PJ_UP
    [
        'label'    => 'UP',
        'icon'     => 'folder2-open',
        'roles'    => ['ADMIN', 'AUDITOR', 'PJ_UP'],
        'children' => [
            [
                'label' => 'Data Umum',
                'icon'  => 'info-circle',
                'route' => '/up/data-umum',
                'roles' => ['ADMIN', 'AUDITOR', 'PJ_UP'],
            ],
            [
                'label' => 'Evaluasi Mandiri',
                'icon'  => 'clipboard-data',
                'route' => '/up/evaluasi-mandiri',
                'roles' => ['ADMIN', 'AUDITOR', 'PJ_UP'],
            ],
            [
                'label' => 'RHAS',
                'icon'  => 'file-earmark-text',
                'route' => '/up/rhas',
                'roles' => ['ADMIN', 'AUDITOR', 'PJ_UP'],
            ],
            [
                'label' => 'Evaluasi Final',
                'icon'  => 'check-circle',
                'route' => '/up/evaluasi-final',
                'roles' => ['ADMIN', 'AUDITOR'],
            ],
            [
                'label' => 'LAKI',
                'icon'  => 'award',
                'route' => '/up/laki',
                'roles' => ['ADMIN', 'AUDITOR'],
            ],
        ],
    ],

    // 5. Auditor (parent) — ADMIN, AUDITOR
    [
        'label'    => 'Auditor',
        'icon'     => 'clipboard-check-fill',
        'roles'    => ['ADMIN', 'AUDITOR'],
        'children' => [
            [
                'label' => 'Data Umum',
                'icon'  => 'info-circle',
                'route' => '/auditor/data-umum',
                'roles' => ['ADMIN', 'AUDITOR'],
            ],
            [
                'label' => 'Evaluasi Mandiri',
                'icon'  => 'clipboard-data',
                'route' => '/auditor/evaluasi-mandiri',
                'roles' => ['ADMIN', 'AUDITOR'],
            ],
            [
                'label' => 'RHAS',
                'icon'  => 'file-earmark-text',
                'route' => '/auditor/rhas',
                'roles' => ['ADMIN', 'AUDITOR'],
            ],
            [
                'label' => 'Evaluasi Final',
                'icon'  => 'check-circle',
                'route' => '/auditor/evaluasi-final',
                'roles' => ['ADMIN', 'AUDITOR'],
            ],
            [
                'label' => 'LAKI',
                'icon'  => 'award',
                'route' => '/auditor/laki',
                'roles' => ['ADMIN', 'AUDITOR'],
            ],
            [
                'label' => 'Rangkuman',
                'icon'  => 'graph-up',
                'route' => '/auditor/rangkuman',
                'roles' => ['ADMIN', 'AUDITOR'],
            ],
        ],
    ],

    // 6. Laporan (parent) — all authenticated users
    [
        'label'    => 'Laporan',
        'icon'     => 'file-text-fill',
        'roles'    => ['ADMIN', 'AUDITOR', 'PJ_UK', 'PJ_UP'],
        'children' => [
            [
                'label' => 'RHAS',
                'icon'  => 'file-earmark-text',
                'route' => '/laporan/rhas',
                'roles' => ['ADMIN', 'AUDITOR', 'PJ_UK', 'PJ_UP'],
            ],
            [
                'label' => 'LAKI',
                'icon'  => 'award',
                'route' => '/laporan/laki',
                'roles' => ['ADMIN', 'AUDITOR', 'PJ_UK', 'PJ_UP'],
            ],
            [
                'label' => 'Rangkuman',
                'icon'  => 'graph-up',
                'route' => '/laporan/rangkuman',
                'roles' => ['ADMIN', 'AUDITOR', 'PJ_UK', 'PJ_UP'],
            ],
            [
                'label' => 'BAB II',
                'icon'  => 'book',
                'route' => '/laporan/bab2',
                'roles' => ['ADMIN', 'AUDITOR', 'PJ_UK', 'PJ_UP'],
            ],
            [
                'label' => 'Rekapitulasi',
                'icon'  => 'table',
                'route' => '/laporan/rekapitulasi',
                'roles' => ['ADMIN', 'AUDITOR', 'PJ_UK', 'PJ_UP'],
            ],
        ],
    ],

    // 7. Bantuan (parent) — all users including PUBLIC
    [
        'label'    => 'Bantuan',
        'icon'     => 'question-circle-fill',
        'roles'    => ['ADMIN', 'AUDITOR', 'PJ_UK', 'PJ_UP', 'PUBLIC'],
        'children' => [
            [
                'label' => 'Manual Book',
                'icon'  => 'book-half',
                'route' => '/bantuan/manual',
                'roles' => ['ADMIN', 'AUDITOR', 'PJ_UK', 'PJ_UP', 'PUBLIC'],
            ],
            [
                'label' => 'Peraturan/Perundangan Kearsipan',
                'icon'  => 'journal-text',
                'route' => '/bantuan/peraturan',
                'roles' => ['ADMIN', 'AUDITOR', 'PJ_UK', 'PJ_UP', 'PUBLIC'],
            ],
        ],
    ],

    // 8. User (parent) — all users (Login is PUBLIC-only; the rest authenticated)
    [
        'label'    => 'User',
        'icon'     => 'person-circle',
        'roles'    => ['ADMIN', 'AUDITOR', 'PJ_UK', 'PJ_UP', 'PUBLIC'],
        'children' => [
            [
                'label' => 'Login',
                'icon'  => 'box-arrow-in-right',
                'route' => '/login',
                'roles' => ['PUBLIC'],
            ],
            [
                'label' => 'Logout',
                'icon'  => 'box-arrow-right',
                'route' => '/logout',
                'roles' => ['ADMIN', 'AUDITOR', 'PJ_UK', 'PJ_UP'],
            ],
            [
                'label' => 'Profil',
                'icon'  => 'person-vcard-fill',
                'route' => '/profil',
                'roles' => ['ADMIN', 'AUDITOR', 'PJ_UK', 'PJ_UP'],
            ],
            [
                'label' => 'Ubah Password',
                'icon'  => 'key',
                'route' => '/ubah-password',
                'roles' => ['ADMIN', 'AUDITOR', 'PJ_UK', 'PJ_UP'],
            ],
        ],
    ],
];
