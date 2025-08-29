<?php
/**
 * Debug AJAX Issues - Data Umum TreeView
 */
session_start();
require_once '../lib/config.php';

// Use correct PDO variable from config.php
$pdo = $db;

// Test basic AJAX endpoints
echo "<h1>Debug AJAX Endpoints - Data Umum TreeView</h1>";

// Simulate session for testing
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1; // Test user ID
    $_SESSION['login_success'] = true;
}

$user_id = $_SESSION['user_id'];
$tahun_id = 2; // Default tahun

echo "<h2>1. Testing OPD Assignments</h2>";
try {
    $sql = "SELECT DISTINCT o.id as opd_id, o.nama_opd, o.singkatan
            FROM opd o 
            INNER JOIN user_opd_assignments uoa ON o.id = uoa.opd_id 
            WHERE uoa.user_id = ? 
            AND uoa.role_in_opd = 'auditor' 
            AND uoa.tahun_id = ?
            ORDER BY o.nama_opd ASC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id, $tahun_id]);
    $assignedOPDs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<strong>Query:</strong> " . $sql . "<br>";
    echo "<strong>Parameters:</strong> user_id = $user_id, tahun_id = $tahun_id<br>";
    echo "<strong>Result count:</strong> " . count($assignedOPDs) . "<br>";
    echo "<pre>";
    print_r($assignedOPDs);
    echo "</pre>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}

if (!empty($assignedOPDs)) {
    $test_opd_id = $assignedOPDs[0]['opd_id'];
    
    echo "<h2>2. Testing Unit Kearsipan for OPD ID: $test_opd_id</h2>";
    try {
        $sql_uk = "SELECT id, nama_unit FROM unit_kearsipan 
                   WHERE opd_id = ? AND aktif = 1
                   ORDER BY nama_unit ASC";
        $stmt_uk = $pdo->prepare($sql_uk);
        $stmt_uk->execute([$test_opd_id]);
        $unit_kearsipan = $stmt_uk->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<strong>Query:</strong> " . $sql_uk . "<br>";
        echo "<strong>Parameter:</strong> opd_id = $test_opd_id<br>";
        echo "<strong>Result count:</strong> " . count($unit_kearsipan) . "<br>";
        echo "<pre>";
        print_r($unit_kearsipan);
        echo "</pre>";
        
    } catch (Exception $e) {
        echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
    }
    
    echo "<h2>3. Testing Unit Pengolah for OPD ID: $test_opd_id</h2>";
    try {
        $sql_up = "SELECT id, nama_unit FROM unit_pengolah 
                   WHERE opd_id = ? AND aktif = 1
                   ORDER BY nama_unit ASC";
        $stmt_up = $pdo->prepare($sql_up);
        $stmt_up->execute([$test_opd_id]);
        $unit_pengolah = $stmt_up->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<strong>Query:</strong> " . $sql_up . "<br>";
        echo "<strong>Parameter:</strong> opd_id = $test_opd_id<br>";
        echo "<strong>Result count:</strong> " . count($unit_pengolah) . "<br>";
        echo "<pre>";
        print_r($unit_pengolah);
        echo "</pre>";
        
    } catch (Exception $e) {
        echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
    }
    
    // Test AJAX endpoints jika ada unit
    if (!empty($unit_kearsipan)) {
        $test_uk_id = $unit_kearsipan[0]['id'];
        
        echo "<h2>4. Testing UK Data Load for Unit ID: $test_uk_id</h2>";
        try {
            $stmt = $pdo->prepare("SELECT * FROM data_umum_uk WHERE tahun_id = ? AND opd_id = ? AND unit_kearsipan_id = ?");
            $stmt->execute([$tahun_id, $test_opd_id, $test_uk_id]);
            $uk_data = $stmt->fetch(PDO::FETCH_ASSOC);
            
            echo "<strong>Query:</strong> SELECT * FROM data_umum_uk WHERE tahun_id = ? AND opd_id = ? AND unit_kearsipan_id = ?<br>";
            echo "<strong>Parameters:</strong> tahun_id = $tahun_id, opd_id = $test_opd_id, unit_kearsipan_id = $test_uk_id<br>";
            echo "<strong>Result:</strong> " . ($uk_data ? "Data found" : "No data found") . "<br>";
            
            if ($uk_data) {
                echo "<pre>";
                print_r($uk_data);
                echo "</pre>";
            }
            
        } catch (Exception $e) {
            echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
        }
    }
    
    if (!empty($unit_pengolah)) {
        $test_up_id = $unit_pengolah[0]['id'];
        
        echo "<h2>5. Testing UP Data Load for Unit ID: $test_up_id</h2>";
        try {
            $stmt = $pdo->prepare("SELECT * FROM data_umum_up WHERE tahun_id = ? AND opd_id = ? AND unit_pengolah_id = ?");
            $stmt->execute([$tahun_id, $test_opd_id, $test_up_id]);
            $up_data = $stmt->fetch(PDO::FETCH_ASSOC);
            
            echo "<strong>Query:</strong> SELECT * FROM data_umum_up WHERE tahun_id = ? AND opd_id = ? AND unit_pengolah_id = ?<br>";
            echo "<strong>Parameters:</strong> tahun_id = $tahun_id, opd_id = $test_opd_id, unit_pengolah_id = $test_up_id<br>";
            echo "<strong>Result:</strong> " . ($up_data ? "Data found" : "No data found") . "<br>";
            
            if ($up_data) {
                echo "<pre>";
                print_r($up_data);
                echo "</pre>";
            }
            
        } catch (Exception $e) {
            echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
        }
    }
}

echo "<h2>6. Test Direct AJAX Call</h2>";
echo "<p>Test URL for UK: <code>dataUmum.php?action=load_uk_data&opd_id=1&unit_id=1&tahun_id=2</code></p>";
echo "<p>Test URL for UP: <code>dataUmum.php?action=load_up_data&opd_id=1&unit_id=1&tahun_id=2</code></p>";

// Test actual AJAX endpoint
if (isset($_GET['test_ajax']) && $_GET['test_ajax'] === 'uk') {
    header('Content-Type: application/json');
    
    try {
        $unit_id = $_GET['unit_id'] ?? 1;
        $opd_id = $_GET['opd_id'] ?? 1;
        $tahun_req = $_GET['tahun_id'] ?? $tahun_id;
        
        $stmt = $pdo->prepare("SELECT * FROM data_umum_uk WHERE tahun_id = ? AND opd_id = ? AND unit_kearsipan_id = ?");
        $stmt->execute([$tahun_req, $opd_id, $unit_id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($data) {
            echo json_encode(['success' => true, 'data' => $data]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Data tidak ditemukan']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

echo "<h2>7. Database Table Structure</h2>";
try {
    // Check table existence
    $tables = ['user_opd_assignments', 'opd', 'unit_kearsipan', 'unit_pengolah', 'data_umum_uk', 'data_umum_up'];
    
    foreach ($tables as $table) {
        echo "<h3>Table: $table</h3>";
        
        // Check if table exists
        $stmt = $pdo->prepare("SHOW TABLES LIKE ?");
        $stmt->execute([$table]);
        $exists = $stmt->fetch();
        
        if ($exists) {
            echo "<p style='color: green;'>✓ Table exists</p>";
            
            // Show structure
            $stmt = $pdo->prepare("DESCRIBE $table");
            $stmt->execute();
            $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
            echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
            foreach ($columns as $col) {
                echo "<tr>";
                echo "<td>" . $col['Field'] . "</td>";
                echo "<td>" . $col['Type'] . "</td>";
                echo "<td>" . $col['Null'] . "</td>";
                echo "<td>" . $col['Key'] . "</td>";
                echo "<td>" . $col['Default'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
            
            // Show row count
            $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM $table");
            $stmt->execute();
            $count = $stmt->fetch();
            echo "<p>Row count: " . $count['count'] . "</p>";
            
        } else {
            echo "<p style='color: red;'>✗ Table does not exist</p>";
        }
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error checking tables: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<h2>AJAX Test Links</h2>";
echo "<p><a href='?test_ajax=uk&unit_id=1&opd_id=1&tahun_id=2' target='_blank'>Test UK AJAX Call</a></p>";

?>
