<?php
/**
 * SIMFONI - dataUmum_new.php
 * 
 * Unit Kearsipan module - dataUmum_new.
 * 
 * @filename    dataUmum_new.php
 * @description Unit Kearsipan module - dataUmum_new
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

// DEBUG: Force admin access untuk testing
$forceAdmin = isset($_GET['force_admin']) && $_GET['force_admin'] == '1';
$testAdminMode = isset($_GET['test_admin']) && $_GET['test_admin'] == '1';

// Tentukan role user
$isAdmin = (isset($userContext['level_id']) && $userContext['level_id'] == 1) || 
           (isset($_SESSION['level_id']) && $_SESSION['level_id'] == 1) ||
           $forceAdmin || $testAdminMode;

// ====================================================================
// ROUTER LOGIC - INCLUDE FILE BERDASARKAN ROLE
// ====================================================================

if ($isAdmin) {
    // Admin: Route ke dataUmumAdmin.php
    include __DIR__ . '/dataUmumAdmin.php';
} else {
    // PJ_UK: Route ke dataUmumUK.php  
    include __DIR__ . '/dataUmumUK.php';
}
