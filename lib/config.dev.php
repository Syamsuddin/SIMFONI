<?php
/**
 * SIMFONI - config.dev.php
 * 
 * Development configuration untuk PHP built-in server.
 * Auto-detects environment dan sets appropriate configuration.
 * 
 * @filename    config.dev.php
 * @description Development configuration untuk PHP built-in server support
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.2
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

// Environment Detection
$isBuiltinServer = php_sapi_name() === 'cli-server';
$isMAMP = !$isBuiltinServer && (strpos($_SERVER['SERVER_NAME'] ?? '', 'localhost') !== false && ($_SERVER['SERVER_PORT'] ?? '') == '8888');

// Dynamic Base URL Configuration
if ($isBuiltinServer) {
    // PHP Built-in Server Configuration
    $protocol = 'http'; // Built-in server biasanya HTTP
    $host = $_SERVER['SERVER_NAME'] ?? 'localhost';
    $port = $_SERVER['SERVER_PORT'] ?? '8000';
    define('BASE_URL', "{$protocol}://{$host}:{$port}");
    define('ENVIRONMENT', 'development');
    
    // Database Configuration for Development
    $db_host = "127.0.0.1";
    $db_port = 3306; // Standard MySQL port
    $db_user = "root";
    $db_pass = ""; // Empty password untuk development
    $db_name = "simfoni";
    
} elseif ($isMAMP) {
    // MAMP Configuration (existing)
    define('BASE_URL', 'http://localhost:8888/simfoni');
    define('ENVIRONMENT', 'mamp');
    
    // Database Configuration for MAMP
    $db_host = "127.0.0.1";
    $db_port = 8889; // MAMP MySQL port
    $db_user = "root";
    $db_pass = "root"; // MAMP default password
    $db_name = "simfoni";
    
} else {
    // Production/Other Server Configuration
    define('BASE_URL', 'http://localhost/simfoni');
    define('ENVIRONMENT', 'production');
    
    // Database Configuration for Production
    $db_host = "127.0.0.1";
    $db_port = 3306;
    $db_user = "root";
    $db_pass = ""; // Set appropriate password
    $db_name = "simfoni";
}

// Session Configuration (Universal)
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_secure', 0); // Set to 1 for HTTPS
    ini_set('session.cookie_samesite', 'Lax');
    session_start();
}

// Database Connection with Environment-specific Configuration
$db = null;
$conn = null;
$db_error = null;

try {
    $dsn = "mysql:host={$db_host};port={$db_port};dbname={$db_name};charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    
    $conn = new PDO($dsn, $db_user, $db_pass, $options);
    $db = $conn; // Alias untuk backward compatibility
    
    // Set timezone
    $conn->exec("SET time_zone = '+07:00'");
    
} catch (PDOException $e) {
    $db_error = "Database connection failed: " . $e->getMessage();
    
    // Environment-specific error handling
    if (ENVIRONMENT === 'development') {
        error_log("SIMFONI DB Error: " . $e->getMessage());
        // Don't show detailed errors in production
    }
}

// Debug Information (only in development)
if (ENVIRONMENT === 'development' && isset($_GET['debug'])) {
    echo "<pre>";
    echo "Environment: " . ENVIRONMENT . "\n";
    echo "Base URL: " . BASE_URL . "\n";
    echo "Database Host: {$db_host}:{$db_port}\n";
    echo "Database Name: {$db_name}\n";
    echo "Server API: " . php_sapi_name() . "\n";
    echo "Connection Status: " . ($conn ? 'Connected' : 'Failed') . "\n";
    if ($db_error) echo "Error: {$db_error}\n";
    echo "</pre>";
}
?>
