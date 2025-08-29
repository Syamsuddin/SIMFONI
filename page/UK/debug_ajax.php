<?php
/**
 * Test file untuk debug AJAX modal detail
 */

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set JSON header
header('Content-Type: application/json');

try {
    // Include config
    require_once __DIR__ . '/../../lib/config.php';
    
    $debug = [
        'session_started' => session_status() === PHP_SESSION_ACTIVE,
        'user_context_exists' => isset($_SESSION['user_context']),
        'user_context' => $_SESSION['user_context'] ?? null,
        'db_connection' => isset($db) && $db ? 'available' : 'not available',
        'get_params' => $_GET,
        'server_uri' => $_SERVER['REQUEST_URI'] ?? 'not set',
        'script_name' => $_SERVER['SCRIPT_NAME'] ?? 'not set'
    ];
    
    echo json_encode([
        'success' => true,
        'debug' => $debug,
        'message' => 'Debug info successfully retrieved'
    ], JSON_PRETTY_PRINT);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
    ], JSON_PRETTY_PRINT);
}
?>
