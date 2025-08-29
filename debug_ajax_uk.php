<?php
// Debug AJAX response

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start output buffering to catch any unwanted output
ob_start();

try {
    require_once 'lib/config.php';
    require_once 'lib/role_auth.php';
    require_once 'lib/system_context.php';
    
    // Use correct PDO variable from config.php
    $pdo = $db;
    
    // Test parameters
    $user_id = 309;
    $tahun_id = 2;
    $unit_id = 9; // UK ID for SETDA
    $opd_id = 1;  // SETDA OPD ID
    
    echo "=== UK AJAX Response Debug ===\n";
    echo "Parameters: user_id=$user_id, opd_id=$opd_id, unit_id=$unit_id, tahun_id=$tahun_id\n\n";
    
    // Check for any output before JSON
    $initial_output = ob_get_contents();
    if (!empty($initial_output)) {
        echo "WARNING: Unexpected output detected:\n";
        echo $initial_output . "\n";
    }
    
    // Clear buffer
    ob_clean();
    
    // Set JSON header
    header('Content-Type: application/json');
    
    // Verify user has access to this OPD
    $access_check = $pdo->prepare("
        SELECT COUNT(*) as count FROM user_opd_assignments 
        WHERE user_id = ? AND opd_id = ? AND role_in_opd = 'auditor'
    ");
    $access_check->execute([$user_id, $opd_id]);
    $has_access = $access_check->fetch(PDO::FETCH_ASSOC);
    
    if (!$has_access || $has_access['count'] == 0) {
        $response = [
            'success' => false, 
            'message' => 'Akses tidak diizinkan untuk OPD ini',
            'debug' => ['user_id' => $user_id, 'opd_id' => $opd_id, 'access_count' => $has_access['count']]
        ];
        echo json_encode($response, JSON_PRETTY_PRINT);
        exit;
    }
    
    // Get UK data
    $stmt = $pdo->prepare("SELECT * FROM data_umum_uk WHERE tahun_id = ? AND opd_id = ? AND unit_kearsipan_id = ?");
    $stmt->execute([$tahun_id, $opd_id, $unit_id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($data) {
        $response = ['success' => true, 'data' => $data];
        echo json_encode($response, JSON_PRETTY_PRINT);
    } else {
        // Debug: Check what data exists
        $debug_stmt = $pdo->prepare("SELECT id, tahun_id, opd_id, unit_kearsipan_id, nama_unit FROM data_umum_uk WHERE opd_id = ?");
        $debug_stmt->execute([$opd_id]);
        $debug_data = $debug_stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $response = [
            'success' => false, 
            'message' => 'Data tidak ditemukan',
            'debug' => [
                'search_params' => ['tahun_id' => $tahun_id, 'opd_id' => $opd_id, 'unit_kearsipan_id' => $unit_id],
                'available_data' => $debug_data
            ]
        ];
        echo json_encode($response, JSON_PRETTY_PRINT);
    }
    
} catch (Exception $e) {
    $response = [
        'success' => false, 
        'error' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
        'trace' => $e->getTraceAsString()
    ];
    echo json_encode($response, JSON_PRETTY_PRINT);
} finally {
    // End output buffering
    ob_end_flush();
}
?>
