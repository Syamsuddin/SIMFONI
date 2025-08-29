<?php
// Simple debug script for AJAX endpoint
require_once 'lib/config.php';

// Simulate AJAX request
$_GET['action'] = 'load_uk_data';
$_GET['unit_id'] = '23';
$_GET['opd_id'] = '15';
$_GET['tahun_id'] = '2';

echo "=== AJAX ENDPOINT DEBUG ===\n";
echo "Parameters: " . print_r($_GET, true) . "\n";

try {
    $unit_id = $_GET['unit_id'];
    $opd_id = $_GET['opd_id'];
    $tahun_req = $_GET['tahun_id'];
    
    $sql = "SELECT * FROM data_umum_uk WHERE tahun_id = ? AND opd_id = ? AND unit_kearsipan_id = ?";
    echo "SQL: $sql\n";
    echo "Params: [$tahun_req, $opd_id, $unit_id]\n";
    
    $stmt = $db->prepare($sql);
    $stmt->execute([$tahun_req, $opd_id, $unit_id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo "Raw Data:\n";
    print_r($data);
    
    $result = ['success' => true, 'data' => $data ?: null];
    echo "\nJSON Response:\n";
    echo json_encode($result, JSON_PRETTY_PRINT);
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
?>
