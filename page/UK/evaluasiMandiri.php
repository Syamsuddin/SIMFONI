<?php
/**
 * SIMFONI - evaluasiMandiri.php
 * 
 * Unit Kearsipan module - evaluasiMandiri.
 * 
 * @filename    evaluasiMandiri.php
 * @description Unit Kearsipan module - evaluasiMandiri (Multi-Role Router)
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

require_once __DIR__ . '/../../lib/config.php';
require_once __DIR__ . '/../../lib/role_auth.php';

// Use correct PDO variable from config.php
$pdo = $db;

/** @var PDO $pdo */
// Pastikan koneksi database terinisialisasi sebagai PDO
if (!($pdo instanceof PDO)) {
    if (isset($db) && $db instanceof PDO) {
        $pdo = $db;
    } else {
        throw new Exception('Database connection not initialized');
    }
}

// Inisialisasi sistem authentication
$auth = new RoleBasedAuth($pdo);

// Validasi authentication
if (!$auth->isAuthenticated()) {
    header('Location: /page/auth/login.php');
    exit;
}

// Ambil context user dari session dengan error handling
if (!isset($_SESSION['user_context'])) {
    // Coba refresh user context
    try {
        if (isset($_SESSION['user_id'])) {
            $userContext = $auth->getUserContext($_SESSION['user_id']);
            if ($userContext) {
                $_SESSION['user_context'] = $userContext;
            } else {
                throw new Exception('Gagal memuat context user.');
            }
        } else {
            throw new Exception('Session tidak valid.');
        }
    } catch (Exception $e) {
        // Jika ada error dengan database/view, gunakan fallback
        error_log("Error getting user context: " . $e->getMessage());
        
        // Fallback: buat minimal context dari session
        if (isset($_SESSION['user_id'])) {
            $userContext = [
                'user_id' => $_SESSION['user_id'],
                'username' => $_SESSION['username'] ?? '',
                'nama_lengkap' => $_SESSION['nama_lengkap'] ?? '',
                'level_id' => $_SESSION['level_id'] ?? 3,
                'tahun_id' => null,
                'primary_role' => 'PJ_UK'
            ];
            $_SESSION['user_context'] = $userContext;
        } else {
            // Redirect ke login jika tidak bisa recovery
            header('Location: /page/auth/login.php');
            exit;
        }
    }
}

$userContext = $_SESSION['user_context'];

// Access control: Allow admin (level_id = 1) or Penanggungjawab_UK (level_id = 3) to access this module
$userLevelId = $userContext['level_id'] ?? 0;
if (!in_array($userLevelId, [1, 3])) {
    header('Location: /page/no_access.php');
    exit;
}

// ====================================================================
// ROUTER LOGIC - INCLUDE FILE BERDASARKAN LEVEL
// ====================================================================

if ($userLevelId === 1) {
    // Admin - tampilkan interface admin
    include __DIR__ . '/evaluasiMandiriAdmin.php';
} else {
    // Penanggungjawab_UK - tampilkan interface UK
    include __DIR__ . '/evaluasiMandiriUK.php';
}
