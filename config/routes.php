<?php

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\BantuanController;
use App\Controllers\BerandaController;
use App\Controllers\FileController;
use App\Controllers\Master\AuditorController;
use App\Controllers\Master\InstrumenUkController;
use App\Controllers\Master\InstrumenUpController;
use App\Controllers\Master\JadwalController;
use App\Controllers\Master\LogController;
use App\Controllers\Master\OpdController;
use App\Controllers\Master\OrganisasiController;
use App\Controllers\Master\PengaturanController;
use App\Controllers\Master\TahunController;
use App\Controllers\Master\UserController;
use App\Controllers\MessagingController;
use App\Controllers\PlaceholderController;
use App\Controllers\ProfileController;

/**
 * Route table (consumed by App\Core\Router).
 *
 * Each entry: ['method'=>..., 'path'=>..., 'handler'=>[Class::class,'method'], ...meta].
 * Meta keys honored by Router middleware chain (Csrf -> Auth -> Role -> controller):
 *   - 'csrf'  => true            : CsrfMiddleware (state-changing methods)
 *   - 'auth'  => true            : AuthMiddleware
 *   - 'roles' => [...Role values]: RoleMiddleware (implies auth)
 *   - 'name'  => string          : route name (optional)
 *
 * Real F2 routes are wired to their concrete controllers. Every module menu route
 * from config/menu.php that has no concrete F2 controller is registered to
 * PlaceholderController::comingSoon with the SAME 'roles' meta as the menu entry,
 * so RBAC stays enforced and the navbar remains fully functional.
 *
 * @return array<int,array<string,mixed>>
 */
return [
    // ---------------------------------------------------------------------
    // Beranda (public)
    // ---------------------------------------------------------------------
    ['method' => 'GET', 'path' => '/', 'handler' => [BerandaController::class, 'index'], 'name' => 'beranda'],

    // ---------------------------------------------------------------------
    // Auth
    // ---------------------------------------------------------------------
    ['method' => 'GET', 'path' => '/login', 'handler' => [AuthController::class, 'showLogin'], 'name' => 'login.show'],
    ['method' => 'POST', 'path' => '/login', 'handler' => [AuthController::class, 'login'], 'csrf' => true, 'name' => 'login'],
    ['method' => 'POST', 'path' => '/logout', 'handler' => [AuthController::class, 'logout'], 'auth' => true, 'csrf' => true, 'name' => 'logout'],

    // ---------------------------------------------------------------------
    // Profile + password
    // ---------------------------------------------------------------------
    ['method' => 'GET', 'path' => '/profil', 'handler' => [ProfileController::class, 'show'], 'auth' => true, 'name' => 'profil.show'],
    ['method' => 'POST', 'path' => '/profil', 'handler' => [ProfileController::class, 'update'], 'auth' => true, 'csrf' => true, 'name' => 'profil.update'],
    ['method' => 'GET', 'path' => '/ubah-password', 'handler' => [ProfileController::class, 'showChangePassword'], 'auth' => true, 'name' => 'password.show'],
    ['method' => 'POST', 'path' => '/ubah-password', 'handler' => [ProfileController::class, 'changePassword'], 'auth' => true, 'csrf' => true, 'name' => 'password.change'],

    // ---------------------------------------------------------------------
    // Messaging API (JSON, auth-only)
    // ---------------------------------------------------------------------
    ['method' => 'GET', 'path' => '/api/messaging/notifications', 'handler' => [MessagingController::class, 'notifications'], 'auth' => true, 'name' => 'messaging.notifications'],
    ['method' => 'GET', 'path' => '/api/messaging/messages', 'handler' => [MessagingController::class, 'messages'], 'auth' => true, 'name' => 'messaging.messages'],
    ['method' => 'GET', 'path' => '/api/messaging/counts', 'handler' => [MessagingController::class, 'counts'], 'auth' => true, 'name' => 'messaging.counts'],
    ['method' => 'GET', 'path' => '/api/messaging/users', 'handler' => [MessagingController::class, 'users'], 'auth' => true, 'name' => 'messaging.users'],
    ['method' => 'POST', 'path' => '/api/messaging/send', 'handler' => [MessagingController::class, 'send'], 'auth' => true, 'csrf' => true, 'name' => 'messaging.send'],
    ['method' => 'POST', 'path' => '/api/messaging/mark-message', 'handler' => [MessagingController::class, 'markMessage'], 'auth' => true, 'csrf' => true, 'name' => 'messaging.mark-message'],
    ['method' => 'POST', 'path' => '/api/messaging/mark-notification', 'handler' => [MessagingController::class, 'markNotification'], 'auth' => true, 'csrf' => true, 'name' => 'messaging.mark-notification'],
    ['method' => 'POST', 'path' => '/api/messaging/mark-all-notifications', 'handler' => [MessagingController::class, 'markAllNotifications'], 'auth' => true, 'csrf' => true, 'name' => 'messaging.mark-all-notifications'],

    // ---------------------------------------------------------------------
    // File terkontrol (foto profil di storage/, di luar docroot) — auth-only
    // ---------------------------------------------------------------------
    ['method' => 'GET', 'path' => '/uploads/profile_photos/{name}', 'handler' => [FileController::class, 'profilePhoto'], 'auth' => true, 'name' => 'file.profile-photo'],

    // ---------------------------------------------------------------------
    // Bantuan (public)
    // ---------------------------------------------------------------------
    ['method' => 'GET', 'path' => '/bantuan/manual', 'handler' => [BantuanController::class, 'manual'], 'name' => 'bantuan.manual'],
    ['method' => 'GET', 'path' => '/bantuan/peraturan', 'handler' => [BantuanController::class, 'peraturan'], 'name' => 'bantuan.peraturan'],

    // =====================================================================
    // Placeholder module routes (RBAC-enforced). Roles mirror config/menu.php.
    // PlaceholderController::comingSoon renders the "Modul dalam pengembangan" page.
    // =====================================================================

    // --- Admin / Master (ADMIN only) ---
    ['method' => 'GET',  'path' => '/master/pengaturan', 'handler' => [PengaturanController::class, 'index'],  'roles' => ['ADMIN'], 'name' => 'master.pengaturan'],
    ['method' => 'POST', 'path' => '/master/pengaturan', 'handler' => [PengaturanController::class, 'update'], 'roles' => ['ADMIN'], 'csrf' => true, 'name' => 'master.pengaturan.update'],
    ['method' => 'GET',  'path' => '/master/tahun',               'handler' => [TahunController::class, 'index'],    'roles' => ['ADMIN'], 'name' => 'master.tahun'],
    ['method' => 'POST', 'path' => '/master/tahun',               'handler' => [TahunController::class, 'store'],    'roles' => ['ADMIN'], 'csrf' => true, 'name' => 'master.tahun.store'],
    ['method' => 'POST', 'path' => '/master/tahun/{id}',          'handler' => [TahunController::class, 'update'],   'roles' => ['ADMIN'], 'csrf' => true, 'name' => 'master.tahun.update'],
    ['method' => 'POST', 'path' => '/master/tahun/{id}/hapus',    'handler' => [TahunController::class, 'destroy'],  'roles' => ['ADMIN'], 'csrf' => true, 'name' => 'master.tahun.destroy'],
    ['method' => 'POST', 'path' => '/master/tahun/{id}/aktifkan', 'handler' => [TahunController::class, 'activate'], 'roles' => ['ADMIN'], 'csrf' => true, 'name' => 'master.tahun.activate'],
    ['method' => 'GET',  'path' => '/master/opd',              'handler' => [OpdController::class, 'index'],   'roles' => ['ADMIN'], 'name' => 'master.opd'],
    ['method' => 'POST', 'path' => '/master/opd',              'handler' => [OpdController::class, 'store'],   'roles' => ['ADMIN'], 'csrf' => true, 'name' => 'master.opd.store'],
    ['method' => 'POST', 'path' => '/master/opd/{id}',         'handler' => [OpdController::class, 'update'],  'roles' => ['ADMIN'], 'csrf' => true, 'name' => 'master.opd.update'],
    ['method' => 'POST', 'path' => '/master/opd/{id}/hapus',   'handler' => [OpdController::class, 'destroy'], 'roles' => ['ADMIN'], 'csrf' => true, 'name' => 'master.opd.destroy'],
    ['method' => 'GET',  'path' => '/master/organisasi',             'handler' => [OrganisasiController::class, 'index'],     'roles' => ['ADMIN'], 'name' => 'master.organisasi'],
    ['method' => 'POST', 'path' => '/master/organisasi/uk',          'handler' => [OrganisasiController::class, 'storeUk'],   'roles' => ['ADMIN'], 'csrf' => true, 'name' => 'master.organisasi.uk.store'],
    ['method' => 'POST', 'path' => '/master/organisasi/uk/{id}',     'handler' => [OrganisasiController::class, 'updateUk'],  'roles' => ['ADMIN'], 'csrf' => true, 'name' => 'master.organisasi.uk.update'],
    ['method' => 'POST', 'path' => '/master/organisasi/uk/{id}/hapus','handler' => [OrganisasiController::class, 'destroyUk'], 'roles' => ['ADMIN'], 'csrf' => true, 'name' => 'master.organisasi.uk.destroy'],
    ['method' => 'POST', 'path' => '/master/organisasi/up',          'handler' => [OrganisasiController::class, 'storeUp'],   'roles' => ['ADMIN'], 'csrf' => true, 'name' => 'master.organisasi.up.store'],
    ['method' => 'POST', 'path' => '/master/organisasi/up/{id}',     'handler' => [OrganisasiController::class, 'updateUp'],  'roles' => ['ADMIN'], 'csrf' => true, 'name' => 'master.organisasi.up.update'],
    ['method' => 'POST', 'path' => '/master/organisasi/up/{id}/hapus','handler' => [OrganisasiController::class, 'destroyUp'], 'roles' => ['ADMIN'], 'csrf' => true, 'name' => 'master.organisasi.up.destroy'],
    ['method' => 'GET',  'path' => '/master/user',                     'handler' => [UserController::class, 'index'],         'roles' => ['ADMIN'], 'name' => 'master.user'],
    ['method' => 'POST', 'path' => '/master/user',                     'handler' => [UserController::class, 'store'],         'roles' => ['ADMIN'], 'csrf' => true, 'name' => 'master.user.store'],
    ['method' => 'POST', 'path' => '/master/user/{id}',                'handler' => [UserController::class, 'update'],        'roles' => ['ADMIN'], 'csrf' => true, 'name' => 'master.user.update'],
    ['method' => 'POST', 'path' => '/master/user/{id}/hapus',          'handler' => [UserController::class, 'destroy'],       'roles' => ['ADMIN'], 'csrf' => true, 'name' => 'master.user.destroy'],
    ['method' => 'POST', 'path' => '/master/user/{id}/reset-password', 'handler' => [UserController::class, 'resetPassword'], 'roles' => ['ADMIN'], 'csrf' => true, 'name' => 'master.user.reset'],
    ['method' => 'GET',  'path' => '/master/auditor',             'handler' => [AuditorController::class, 'index'],   'roles' => ['ADMIN'], 'name' => 'master.auditor'],
    ['method' => 'POST', 'path' => '/master/auditor',             'handler' => [AuditorController::class, 'store'],   'roles' => ['ADMIN'], 'csrf' => true, 'name' => 'master.auditor.store'],
    ['method' => 'POST', 'path' => '/master/auditor/{id}/hapus',  'handler' => [AuditorController::class, 'destroy'], 'roles' => ['ADMIN'], 'csrf' => true, 'name' => 'master.auditor.destroy'],
    ['method' => 'GET',  'path' => '/master/instrumen-uk',                  'handler' => [InstrumenUkController::class, 'index'],         'roles' => ['ADMIN'], 'name' => 'master.instrumen-uk'],
    ['method' => 'POST', 'path' => '/master/instrumen-uk',                  'handler' => [InstrumenUkController::class, 'store'],         'roles' => ['ADMIN'], 'csrf' => true, 'name' => 'master.instrumen-uk.store'],
    ['method' => 'POST', 'path' => '/master/instrumen-uk/pilihan/{pid}/hapus', 'handler' => [InstrumenUkController::class, 'destroyOption'], 'roles' => ['ADMIN'], 'csrf' => true, 'name' => 'master.instrumen-uk.option.destroy'],
    ['method' => 'POST', 'path' => '/master/instrumen-uk/{id}/pilihan',     'handler' => [InstrumenUkController::class, 'storeOption'],   'roles' => ['ADMIN'], 'csrf' => true, 'name' => 'master.instrumen-uk.option.store'],
    ['method' => 'POST', 'path' => '/master/instrumen-uk/{id}/hapus',       'handler' => [InstrumenUkController::class, 'destroy'],       'roles' => ['ADMIN'], 'csrf' => true, 'name' => 'master.instrumen-uk.destroy'],
    ['method' => 'POST', 'path' => '/master/instrumen-uk/{id}',             'handler' => [InstrumenUkController::class, 'update'],        'roles' => ['ADMIN'], 'csrf' => true, 'name' => 'master.instrumen-uk.update'],
    ['method' => 'GET',  'path' => '/master/instrumen-up',                  'handler' => [InstrumenUpController::class, 'index'],         'roles' => ['ADMIN'], 'name' => 'master.instrumen-up'],
    ['method' => 'POST', 'path' => '/master/instrumen-up',                  'handler' => [InstrumenUpController::class, 'store'],         'roles' => ['ADMIN'], 'csrf' => true, 'name' => 'master.instrumen-up.store'],
    ['method' => 'POST', 'path' => '/master/instrumen-up/pilihan/{pid}/hapus', 'handler' => [InstrumenUpController::class, 'destroyOption'], 'roles' => ['ADMIN'], 'csrf' => true, 'name' => 'master.instrumen-up.option.destroy'],
    ['method' => 'POST', 'path' => '/master/instrumen-up/{id}/pilihan',     'handler' => [InstrumenUpController::class, 'storeOption'],   'roles' => ['ADMIN'], 'csrf' => true, 'name' => 'master.instrumen-up.option.store'],
    ['method' => 'POST', 'path' => '/master/instrumen-up/{id}/hapus',       'handler' => [InstrumenUpController::class, 'destroy'],       'roles' => ['ADMIN'], 'csrf' => true, 'name' => 'master.instrumen-up.destroy'],
    ['method' => 'POST', 'path' => '/master/instrumen-up/{id}',             'handler' => [InstrumenUpController::class, 'update'],        'roles' => ['ADMIN'], 'csrf' => true, 'name' => 'master.instrumen-up.update'],
    ['method' => 'GET',  'path' => '/master/jadwal',             'handler' => [JadwalController::class, 'index'],   'roles' => ['ADMIN'], 'name' => 'master.jadwal'],
    ['method' => 'POST', 'path' => '/master/jadwal',             'handler' => [JadwalController::class, 'store'],   'roles' => ['ADMIN'], 'csrf' => true, 'name' => 'master.jadwal.store'],
    ['method' => 'POST', 'path' => '/master/jadwal/{id}',        'handler' => [JadwalController::class, 'update'],  'roles' => ['ADMIN'], 'csrf' => true, 'name' => 'master.jadwal.update'],
    ['method' => 'POST', 'path' => '/master/jadwal/{id}/hapus',  'handler' => [JadwalController::class, 'destroy'], 'roles' => ['ADMIN'], 'csrf' => true, 'name' => 'master.jadwal.destroy'],
    ['method' => 'GET',  'path' => '/master/log', 'handler' => [LogController::class, 'index'], 'roles' => ['ADMIN'], 'name' => 'master.log'],

    // --- UK (ADMIN, AUDITOR, PJ_UK; final + laki: ADMIN, AUDITOR) ---
    ['method' => 'GET', 'path' => '/uk/data-umum', 'handler' => [PlaceholderController::class, 'comingSoon'], 'roles' => ['ADMIN', 'AUDITOR', 'PJ_UK'], 'name' => 'uk.data-umum'],
    ['method' => 'GET', 'path' => '/uk/evaluasi-mandiri', 'handler' => [PlaceholderController::class, 'comingSoon'], 'roles' => ['ADMIN', 'AUDITOR', 'PJ_UK'], 'name' => 'uk.evaluasi-mandiri'],
    ['method' => 'GET', 'path' => '/uk/rhas', 'handler' => [PlaceholderController::class, 'comingSoon'], 'roles' => ['ADMIN', 'AUDITOR', 'PJ_UK'], 'name' => 'uk.rhas'],
    ['method' => 'GET', 'path' => '/uk/evaluasi-final', 'handler' => [PlaceholderController::class, 'comingSoon'], 'roles' => ['ADMIN', 'AUDITOR'], 'name' => 'uk.evaluasi-final'],
    ['method' => 'GET', 'path' => '/uk/laki', 'handler' => [PlaceholderController::class, 'comingSoon'], 'roles' => ['ADMIN', 'AUDITOR'], 'name' => 'uk.laki'],

    // --- UP (ADMIN, AUDITOR, PJ_UP; final + laki: ADMIN, AUDITOR) ---
    ['method' => 'GET', 'path' => '/up/data-umum', 'handler' => [PlaceholderController::class, 'comingSoon'], 'roles' => ['ADMIN', 'AUDITOR', 'PJ_UP'], 'name' => 'up.data-umum'],
    ['method' => 'GET', 'path' => '/up/evaluasi-mandiri', 'handler' => [PlaceholderController::class, 'comingSoon'], 'roles' => ['ADMIN', 'AUDITOR', 'PJ_UP'], 'name' => 'up.evaluasi-mandiri'],
    ['method' => 'GET', 'path' => '/up/rhas', 'handler' => [PlaceholderController::class, 'comingSoon'], 'roles' => ['ADMIN', 'AUDITOR', 'PJ_UP'], 'name' => 'up.rhas'],
    ['method' => 'GET', 'path' => '/up/evaluasi-final', 'handler' => [PlaceholderController::class, 'comingSoon'], 'roles' => ['ADMIN', 'AUDITOR'], 'name' => 'up.evaluasi-final'],
    ['method' => 'GET', 'path' => '/up/laki', 'handler' => [PlaceholderController::class, 'comingSoon'], 'roles' => ['ADMIN', 'AUDITOR'], 'name' => 'up.laki'],

    // --- Auditor (ADMIN, AUDITOR) ---
    ['method' => 'GET', 'path' => '/auditor/data-umum', 'handler' => [PlaceholderController::class, 'comingSoon'], 'roles' => ['ADMIN', 'AUDITOR'], 'name' => 'auditor.data-umum'],
    ['method' => 'GET', 'path' => '/auditor/evaluasi-mandiri', 'handler' => [PlaceholderController::class, 'comingSoon'], 'roles' => ['ADMIN', 'AUDITOR'], 'name' => 'auditor.evaluasi-mandiri'],
    ['method' => 'GET', 'path' => '/auditor/rhas', 'handler' => [PlaceholderController::class, 'comingSoon'], 'roles' => ['ADMIN', 'AUDITOR'], 'name' => 'auditor.rhas'],
    ['method' => 'GET', 'path' => '/auditor/evaluasi-final', 'handler' => [PlaceholderController::class, 'comingSoon'], 'roles' => ['ADMIN', 'AUDITOR'], 'name' => 'auditor.evaluasi-final'],
    ['method' => 'GET', 'path' => '/auditor/laki', 'handler' => [PlaceholderController::class, 'comingSoon'], 'roles' => ['ADMIN', 'AUDITOR'], 'name' => 'auditor.laki'],
    ['method' => 'GET', 'path' => '/auditor/rangkuman', 'handler' => [PlaceholderController::class, 'comingSoon'], 'roles' => ['ADMIN', 'AUDITOR'], 'name' => 'auditor.rangkuman'],

    // --- Laporan (all authenticated users) ---
    ['method' => 'GET', 'path' => '/laporan/rhas', 'handler' => [PlaceholderController::class, 'comingSoon'], 'roles' => ['ADMIN', 'AUDITOR', 'PJ_UK', 'PJ_UP'], 'name' => 'laporan.rhas'],
    ['method' => 'GET', 'path' => '/laporan/laki', 'handler' => [PlaceholderController::class, 'comingSoon'], 'roles' => ['ADMIN', 'AUDITOR', 'PJ_UK', 'PJ_UP'], 'name' => 'laporan.laki'],
    ['method' => 'GET', 'path' => '/laporan/rangkuman', 'handler' => [PlaceholderController::class, 'comingSoon'], 'roles' => ['ADMIN', 'AUDITOR', 'PJ_UK', 'PJ_UP'], 'name' => 'laporan.rangkuman'],
    ['method' => 'GET', 'path' => '/laporan/bab2', 'handler' => [PlaceholderController::class, 'comingSoon'], 'roles' => ['ADMIN', 'AUDITOR', 'PJ_UK', 'PJ_UP'], 'name' => 'laporan.bab2'],
    ['method' => 'GET', 'path' => '/laporan/rekapitulasi', 'handler' => [PlaceholderController::class, 'comingSoon'], 'roles' => ['ADMIN', 'AUDITOR', 'PJ_UK', 'PJ_UP'], 'name' => 'laporan.rekapitulasi'],
];
