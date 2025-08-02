<?php
/* ------------------------------------------------------------------
 * Filename: index.php
 * Description: Main entry point for the SIMFONI ARSIP application (Routing Function, pakai show())
 * Author: Syams Ideris
 * Updated: 2025-07-13
 * Version: 1.0.3
 * ------------------------------------------------------------------ */

include_once './lib/lib.php';
include_once './page/header.php'; // Include header

    // Ambil parameter dan sanitasi
    $page = filter_input(INPUT_GET, 'page', FILTER_SANITIZE_SPECIAL_CHARS);

    $token   = empty($page) ? 'w3z8rpqd' : $page;
    $modurl  = './page/' . show($token);

    // Validasi agar hanya file di folder ./page/ yang bisa di-include
    if ($modurl && is_string($modurl) && strpos($modurl, './page/') === 0 && file_exists($modurl)) {
        include $modurl; // Include the requested page
    } else {
        // Fallback: 404 (mapping juga lewat show())
        include './page/404.php';
    }




include_once './page/footer.php'; // Include footer
