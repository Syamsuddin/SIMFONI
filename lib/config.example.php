<?php
/**
 * SIMFONI - config.example.php
 * 
 * Configuration file untuk database dan system settings.
 * 
 * @filename    config.example.php
 * @description Configuration file untuk database dan system settings
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.2
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'simfoni');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
define('DB_CHARSET', 'utf8mb4');

// Application Settings
define('APP_NAME', 'SIMFONI');
define('APP_FULL_NAME', 'Sistem Informasi Manajemen File Organisasi & Arsip Nasional Indonesia');
define('APP_VERSION', '2.0');
define('APP_URL', 'http://localhost/simfoni');
define('APP_TIMEZONE', 'Asia/Jakarta');

// Authentication Settings
define('AUTH_SESSION_LIFETIME', 3600); // 1 hour in seconds
define('AUTH_MAX_LOGIN_ATTEMPTS', 3);
define('AUTH_LOCKOUT_DURATION', 900); // 15 minutes in seconds
define('AUTH_PASSWORD_MIN_LENGTH', 8);
define('AUTH_REQUIRE_SPECIAL_CHARS', true);

// Security Settings
define('ENABLE_AUDIT_LOGGING', true);
define('ENABLE_SECURITY_HEADERS', true);
define('ENABLE_CSRF_PROTECTION', true);
define('SESSION_COOKIE_SECURE', false); // Set to true in production with HTTPS
define('SESSION_COOKIE_HTTPONLY', true);
define('SESSION_COOKIE_SAMESITE', 'Strict');

// File Upload Settings
define('UPLOAD_MAX_SIZE', 10485760); // 10MB in bytes
define('UPLOAD_ALLOWED_TYPES', ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png']);
define('UPLOAD_PATH', __DIR__ . '/../uploads/');

// Logging Settings
define('LOG_LEVEL', 'INFO'); // DEBUG, INFO, WARNING, ERROR
define('LOG_PATH', __DIR__ . '/../logs/');
define('LOG_MAX_SIZE', 5242880); // 5MB
define('LOG_ROTATION', true);

// Email Settings (for notifications)
define('MAIL_HOST', 'smtp.example.com');
define('MAIL_PORT', 587);
define('MAIL_USERNAME', 'your-email@example.com');
define('MAIL_PASSWORD', 'your-email-password');
define('MAIL_FROM_ADDRESS', 'noreply@simfoni.go.id');
define('MAIL_FROM_NAME', 'SIMFONI System');

// Organization Settings
define('ORG_NAME', 'Dinas Perpustakaan dan Kearsipan');
define('ORG_REGION', 'Kabupaten Hulu Sungai Selatan');
define('ORG_ADDRESS', 'Alamat Instansi');
define('ORG_PHONE', '+62-xxx-xxx-xxxx');
define('ORG_EMAIL', 'info@dinasarsip.hss.go.id');

// Development Settings
define('DEBUG_MODE', false); // Set to false in production
define('SHOW_PHP_ERRORS', false); // Set to false in production
define('ENABLE_QUERY_LOGGING', false); // Set to false in production

// Cache Settings
define('ENABLE_CACHING', false);
define('CACHE_DRIVER', 'file'); // file, redis, memcached
define('CACHE_TTL', 3600); // 1 hour

// API Settings
define('API_ENABLED', false);
define('API_KEY_LENGTH', 32);
define('API_RATE_LIMIT', 100); // requests per hour per key

// Backup Settings
define('BACKUP_ENABLED', true);
define('BACKUP_PATH', __DIR__ . '/../backups/');
define('BACKUP_RETENTION_DAYS', 30);
define('BACKUP_SCHEDULE', 'daily'); // daily, weekly, monthly

// Error Reporting
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
    ini_set('display_startup_errors', 0);
}

// Timezone Setting
date_default_timezone_set(APP_TIMEZONE);

// Security Headers (if enabled)
if (ENABLE_SECURITY_HEADERS) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('X-XSS-Protection: 1; mode=block');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    
    if (SESSION_COOKIE_SECURE) {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
}

// Session Configuration
ini_set('session.cookie_lifetime', AUTH_SESSION_LIFETIME);
ini_set('session.cookie_secure', SESSION_COOKIE_SECURE ? 1 : 0);
ini_set('session.cookie_httponly', SESSION_COOKIE_HTTPONLY ? 1 : 0);
ini_set('session.cookie_samesite', SESSION_COOKIE_SAMESITE);
ini_set('session.use_strict_mode', 1);
ini_set('session.gc_maxlifetime', AUTH_SESSION_LIFETIME);

/**
 * Database Connection Function
 */
function getDatabaseConnection() {
    static $pdo = null;
    
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . DB_CHARSET
            ];
            
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
            
            // Set timezone for MySQL connection
            $pdo->exec("SET time_zone = '+07:00'");
            
        } catch (PDOException $e) {
            if (DEBUG_MODE) {
                die("Database Connection Error: " . $e->getMessage());
            } else {
                die("Database connection failed. Please contact administrator.");
            }
        }
    }
    
    return $pdo;
}

/**
 * Utility Functions
 */

// Get application URL
function getAppUrl($path = '') {
    return APP_URL . ($path ? '/' . ltrim($path, '/') : '');
}

// Get current timestamp in app timezone
function getCurrentTimestamp() {
    return date('Y-m-d H:i:s');
}

// Check if running in development mode
function isDevelopmentMode() {
    return DEBUG_MODE;
}

// Log message to file
function logMessage($level, $message, $context = []) {
    if (!ENABLE_AUDIT_LOGGING) return;
    
    $logFile = LOG_PATH . 'app-' . date('Y-m-d') . '.log';
    $timestamp = getCurrentTimestamp();
    $contextStr = !empty($context) ? ' ' . json_encode($context) : '';
    $logEntry = "[$timestamp] [$level] $message$contextStr" . PHP_EOL;
    
    file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
}

/**
 * Environment Check
 */
$requiredPHPVersion = '8.3.0';
if (version_compare(PHP_VERSION, $requiredPHPVersion, '<')) {
    die("SIMFONI requires PHP $requiredPHPVersion or higher. Current version: " . PHP_VERSION);
}

$requiredExtensions = ['pdo', 'pdo_mysql', 'json', 'mbstring', 'openssl'];
foreach ($requiredExtensions as $ext) {
    if (!extension_loaded($ext)) {
        die("Required PHP extension '$ext' is not loaded.");
    }
}

// Create required directories if they don't exist
$requiredDirs = [
    dirname(UPLOAD_PATH),
    dirname(LOG_PATH),
];

if (defined('BACKUP_PATH')) {
    $requiredDirs[] = dirname(BACKUP_PATH);
}

foreach ($requiredDirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

// Initialize database connection test
try {
    getDatabaseConnection();
} catch (Exception $e) {
    if (DEBUG_MODE) {
        die("Configuration Error: " . $e->getMessage());
    } else {
        die("System configuration error. Please contact administrator.");
    }
}
?>
