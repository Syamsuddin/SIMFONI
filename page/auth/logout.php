<?php
/**
 * SIMFONI - logout.php
 * 
 * Authentication module - logout.
 * 
 * @filename    logout.php
 * @description Authentication module - logout
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

// Start output buffering to catch any previous output
ob_start();

// Variables $db, $auth, $is_authenticated sudah tersedia dari header.php jika melalui routing
// Jika akses langsung, perlu include manual
if (!isset($db)) {
    require_once __DIR__ . '/../../lib/config.php';
    require_once __DIR__ . '/../../lib/role_auth.php';
    
    // Initialize auth instance if database is available
    if (isset($db) && $db !== null) {
        try {
            $auth = new RoleBasedAuth($db);
        } catch (Exception $e) {
            error_log("Auth initialization error: " . $e->getMessage());
        }
    }
}

// Perform logout if auth is available
if (isset($auth) && $auth !== null) {
    $result = $auth->logout();
}

// Clear remember me cookies if they exist and clear_cookies parameter is set
$clear_cookies = isset($_GET['clear_cookies']) && $_GET['clear_cookies'] === '1';

if ($clear_cookies && (isset($_COOKIE['simfoni_remember_username']) || isset($_COOKIE['simfoni_remember_password']))) {
    setcookie('simfoni_remember_username', '', [
        'expires' => time() - 3600,
        'path' => '/simfoni/',
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    
    setcookie('simfoni_remember_password', '', [
        'expires' => time() - 3600,
        'path' => '/simfoni/',
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    
    error_log("LOGOUT: Remember me cookies cleared");
}

// Clean any previous output and redirect
ob_clean();

// Use JavaScript redirect instead of header redirect to avoid "headers already sent" error
$base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'];
$redirect_url = $base_url . '/simfoni/?page=amavcyil&logout=success';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="refresh" content="0;url=<?= htmlspecialchars($redirect_url) ?>">
    <title>Logout - SIMFONI</title>
</head>
<body>
<script>
window.location.href = '<?= htmlspecialchars($redirect_url, ENT_QUOTES, 'UTF-8') ?>';
</script>

<noscript>
    <div style="text-align: center; margin-top: 50px; font-family: Arial, sans-serif;">
        <h3>Logout Berhasil</h3>
        <p>Anda telah berhasil logout dari sistem.</p>
        <p>Jika halaman tidak otomatis redirect, <a href="<?= htmlspecialchars($redirect_url) ?>">klik di sini</a>.</p>
    </div>
</noscript>
</body>
</html>
