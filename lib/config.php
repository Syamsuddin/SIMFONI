<?php
/**
 * SIMFONI - config.php
 * 
 * Configuration file untuk aplikasi SIMFONI ARSIP.
 * Berisi pengaturan database, session, dan konfigurasi aplikasi.
 * Support untuk multiple environments: MAMP, Built-in Server, Production.
 * 
 * @filename    config.php
 * @description Database connection dan session configuration untuk SIMFONI
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.2
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

// Check if development configuration should be used
$useDevConfig = file_exists(__DIR__ . '/config.dev.php') && 
                (php_sapi_name() === 'cli-server' || 
                 isset($_GET['dev']) || 
                 getenv('SIMFONI_ENV') === 'development');

if ($useDevConfig) {
    // Load development configuration
    require_once __DIR__ . '/config.dev.php';
} else {
    // Load production configuration (existing MAMP setup)
    
    // Session Configuration
    if (session_status() === PHP_SESSION_NONE) {
        // Configure session settings before starting
        ini_set('session.cookie_httponly', 1);
        ini_set('session.use_only_cookies', 1);
        ini_set('session.cookie_secure', 0); // Set to 1 for HTTPS
        ini_set('session.cookie_samesite', 'Lax');
        session_start();
    }

    // Base URL Configuration (existing MAMP setup)
    define('BASE_URL', 'http://localhost:8080');
    define('ENVIRONMENT', 'mamp');

    // Database Configuration (existing MAMP setup)
    $host   = "127.0.0.1";
    $port   = 3306;
    $user   = "root";
    $pass   = "Admin@123";
    $db_name= "simfoni_db";

    $db = null;
    $conn = null;
    $db_error = null;

    try {
        $dsn = "mysql:host=$host;port=$port;dbname=$db_name;charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        $db = new PDO($dsn, $user, $pass, $options);    // variabel utama modern
        $conn = $db;                                    // alias kompatibilitas lama
    } catch (PDOException $e) {
        $db_error = "Koneksi database gagal: " . $e->getMessage();
        // Don't die(), let the application handle the error gracefully
    }
}
?>