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

// Ambil parameter dan sanitasi
$page = filter_input(INPUT_GET, 'page', FILTER_SANITIZE_SPECIAL_CHARS);

// Default token untuk beranda jika tidak ada parameter page
$token = empty($page) ? 'w3z8rpqd' : $page;
$modurl = './page/' . show($token);

// Log user activity if authenticated
if (isset($auth) && $auth->isAuthenticated()) {
    $auth->logMenuActivity($token, $modurl);
}

// Validasi agar hanya file di folder ./page/ yang bisa di-include
if ($modurl && is_string($modurl) && strpos($modurl, './page/') === 0 && file_exists($modurl)) {
    include $modurl; // Include the requested page
} else {
    // Fallback: 404 (mapping juga lewat show())
    include './page/404.php';
}

if (!$is_ajax_req) {
    include_once './page/footer.php'; // Include footer for normal page requests
}
// Flush output buffer at the very end
if (ob_get_level()) {
    ob_end_flush();
}
