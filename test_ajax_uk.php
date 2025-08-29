<?php
// Test UK AJAX loading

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

header('Content-Type: application/json');

echo "Testing UK data loading...\n";

try {
    // Verify user has access to this OPD
    $access_check = $pdo->prepare("
        SELECT COUNT(*) as count FROM user_opd_assignments 
        WHERE user_id = ? AND opd_id = ? AND role_in_opd = 'auditor'
    ");
    $access_check->execute([$user_id, $opd_id]);
    $has_access = $access_check->fetch(PDO::FETCH_ASSOC);
    
    echo "Access check: " . ($has_access['count'] > 0 ? "PASSED" : "FAILED") . "\n";
    
    if (!$has_access || $has_access['count'] == 0) {
        echo json_encode([
            'success' => false, 
            'message' => 'Access denied',
            'debug' => ['user_id' => $user_id, 'opd_id' => $opd_id, 'count' => $has_access['count']]
        ]);
        exit;
    }
    
    // Get UK data - data_umum_uk has unit_kearsipan_id field
    $stmt = $pdo->prepare("SELECT * FROM data_umum_uk WHERE tahun_id = ? AND opd_id = ? AND unit_kearsipan_id = ?");
    $stmt->execute([$tahun_id, $opd_id, $unit_id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($data) {
        echo "UK data found!\n";
        echo json_encode(['success' => true, 'data' => $data]);
    } else {
        echo "UK data NOT found.\n";
        
        // Debug: Check what data exists
        $debug_stmt = $pdo->prepare("SELECT id, tahun_id, opd_id, unit_kearsipan_id, nama_unit FROM data_umum_uk WHERE opd_id = ?");
        $debug_stmt->execute([$opd_id]);
        $debug_data = $debug_stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "Debug - Available data for OPD $opd_id:\n";
        foreach ($debug_data as $d) {
            echo "  ID {$d['id']}: tahun_id={$d['tahun_id']}, unit_kearsipan_id={$d['unit_kearsipan_id']}, nama_unit={$d['nama_unit']}\n";
        }
        
        echo json_encode(['success' => false, 'message' => 'Data tidak ditemukan', 'debug' => $debug_data]);
    }
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
