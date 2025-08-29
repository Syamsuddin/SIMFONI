<?php
require_once 'lib/config.php';

echo "<h1>AJAX Endpoint Test - Load UK Data</h1>";

// Simulate the AJAX request
$_GET['action'] = 'load_uk_data';
$_GET['unit_id'] = '23';
$_GET['opd_id'] = '15';
$_GET['tahun_id'] = '2';

echo "<h2>Request Parameters:</h2>";
echo "<pre>";
print_r($_GET);
echo "</pre>";

// Test the query
try {
    $unit_id = $_GET['unit_id'] ?? null;
    $opd_id = $_GET['opd_id'] ?? null;
    $tahun_req = $_GET['tahun_id'] ?? 2;
    
    echo "<h2>Query Parameters:</h2>";
    echo "unit_id: $unit_id<br>";
    echo "opd_id: $opd_id<br>";
    echo "tahun_id: $tahun_req<br>";
    
    if ($unit_id && $opd_id) {
        $sql = "SELECT * FROM data_umum_uk WHERE tahun_id = ? AND opd_id = ? AND unit_kearsipan_id = ?";
        echo "<h2>SQL Query:</h2>";
        echo "<code>$sql</code><br>";
        echo "Parameters: [$tahun_req, $opd_id, $unit_id]<br>";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([$tahun_req, $opd_id, $unit_id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo "<h2>Query Result:</h2>";
        echo "<pre>";
        print_r($data);
        echo "</pre>";
        
        $result = ['success' => true, 'data' => $data ?: null];
        echo "<h2>JSON Response:</h2>";
        echo "<pre>";
        echo json_encode($result, JSON_PRETTY_PRINT);
        echo "</pre>";
        
    } else {
        echo "<div style='color:red'>Missing parameters</div>";
    }
} catch (Exception $e) {
    echo "<div style='color:red'>Error: " . $e->getMessage() . "</div>";
}
?>
