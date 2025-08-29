<?php
session_start();
require_once 'lib/config.php';

// Simple test to verify data can be loaded
echo "<h1>Data Loading Test</h1>";

// Check session
echo "<h2>Session Check:</h2>";
echo "Logged in: " . (isset($_SESSION['user_id']) ? "Yes" : "No") . "<br>";
if (isset($_SESSION['user_id'])) {
    echo "User ID: " . $_SESSION['user_id'] . "<br>";
}

// Test direct database query
echo "<h2>Database Test:</h2>";
try {
    $sql = "SELECT * FROM data_umum_uk WHERE tahun_id = ? AND opd_id = ? AND unit_kearsipan_id = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([2, 15, 23]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($data) {
        echo "<div style='color:green'>✅ Data found!</div>";
        echo "<pre>";
        print_r($data);
        echo "</pre>";
    } else {
        echo "<div style='color:orange'>⚠️ No data found for unit_id=23, opd_id=15, tahun_id=2</div>";
    }
    
    // Check all data for this OPD
    echo "<h3>All data for OPD 15:</h3>";
    $stmt2 = $db->prepare("SELECT * FROM data_umum_uk WHERE opd_id = 15");
    $stmt2->execute();
    $allData = $stmt2->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<pre>";
    print_r($allData);
    echo "</pre>";
    
} catch (Exception $e) {
    echo "<div style='color:red'>❌ Error: " . $e->getMessage() . "</div>";
}

// Test JSON response
echo "<h2>JSON Response Test:</h2>";
$result = ['success' => true, 'data' => $data ?: null];
echo "<pre>";
echo json_encode($result, JSON_PRETTY_PRINT);
echo "</pre>";
?>
