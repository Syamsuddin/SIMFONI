<?php
/**
 * SIMFONI - index.php
 * 
 * Main entry point untuk aplikasi SIMFONI dengan routing berbasis database.
 * Menangani autentikasi, session management, dan routing ke halaman yang sesuai.
 * 
 * @filename    index.php
 * @description Entry point utama aplikasi SIMFONI dengan routing berbasis database
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.2
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

// Start output buffering so header() redirects from included pages work safely

if (!headers_sent()) {
    ob_start();
}

include_once './lib/lib.php';
$is_ajax_req = (isset($_REQUEST['action'])) || (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest');
if (!$is_ajax_req) {
    include_once './page/header.php'; // Include header for normal page requests
}

// Ambil parameter route modular (baru) atau fallback ke token (lama)
$route = filter_input(INPUT_GET, 'route', FILTER_SANITIZE_SPECIAL_CHARS);
if (!$route) { $route = filter_input(INPUT_GET, 'r', FILTER_SANITIZE_SPECIAL_CHARS); }
if (!$route) { $route = filter_input(INPUT_GET, 'path', FILTER_SANITIZE_SPECIAL_CHARS); }

// Helper untuk resolve route menjadi file PHP di folder ./page
if (!function_exists('resolveRoute')) {
    function resolveRoute($route) {
        $route = trim($route ?? '');
        $route = str_replace('..', '', $route);
        $route = trim($route, "/\\");
        $route = preg_replace('/[^A-Za-z0-9_\/\.-]/', '', $route);
        if ($route === '') { $route = 'beranda'; }
        $base = __DIR__ . '/page/';
        $candidates = [];
        $candidates[] = $base . $route . (substr($route, -4) === '.php' ? '' : '.php');
        $candidates[] = $base . $route . '/index.php';
        foreach ($candidates as $file) {
            if (file_exists($file)) {
                $real = realpath($file);
                if ($real !== false && strpos($real, realpath($base)) === 0) {
                    return $real;
                }
            }
        }
        return null;
    }
}

$modurl = null;
if (!empty($route)) {
    $modurl = resolveRoute($route);
}

if ($modurl === null) {
    // Fallback: routing lama berbasis token menu (DB)
    $page = filter_input(INPUT_GET, 'page', FILTER_SANITIZE_SPECIAL_CHARS);
    $token = empty($page) ? 'w3z8rpqd' : $page;
    $resolved = show($token);
    $modurl = ($resolved) ? (__DIR__ . '/page/' . $resolved) : null;
}

// Log user activity if authenticated
if (isset($auth) && $auth->isAuthenticated()) {
    $auth->logMenuActivity($token, $modurl);
}

// Validasi agar hanya file di folder ./page/ yang bisa di-include
if ($modurl && is_string($modurl) && file_exists($modurl)) {
    include $modurl; // Include the requested page
} else {
    // Fallback: 404
    include __DIR__ . '/page/404.php';
}

if (!$is_ajax_req) {
    include_once './page/footer.php'; // Include footer for normal page requests
}
// Flush output buffer at the very end
if (ob_get_level()) {
    ob_end_flush();
}
