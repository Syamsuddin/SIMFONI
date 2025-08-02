<?php
/**
 * Logout Handler for SIMFONI
 */

require_once __DIR__ . '/../../lib/config.php';
require_once __DIR__ . '/../../lib/role_auth.php';

$auth = new RoleBasedAuth($conn);

// Perform logout
$result = $auth->logout();

// Redirect to login page with success message
header('Location: /simfoni/page/auth/login.php?logout=success');
exit;
?>
