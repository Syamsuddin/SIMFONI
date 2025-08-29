<?php
// Quick test untuk memastikan tabel structure
require_once 'lib/config.php';
$pdo = $db;

echo "<h1>Quick Database Structure Test</h1>";

// Test basic queries
echo "<h2>1. Test user_opd_assignments table</h2>";
try {
    $stmt = $pdo->query("SELECT * FROM user_opd_assignments LIMIT 5");
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<p>Found " . count($results) . " records</p>";
    if (!empty($results)) {
        echo "<pre>" . print_r($results, true) . "</pre>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}

echo "<h2>2. Test unit_kearsipan table</h2>";
try {
    $stmt = $pdo->query("SELECT id, nama_unit, opd_id, aktif FROM unit_kearsipan LIMIT 5");
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<p>Found " . count($results) . " records</p>";
    if (!empty($results)) {
        echo "<pre>" . print_r($results, true) . "</pre>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}

echo "<h2>3. Test unit_pengolah table</h2>";
try {
    $stmt = $pdo->query("SELECT id, nama_unit, opd_id, aktif FROM unit_pengolah LIMIT 5");
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<p>Found " . count($results) . " records</p>";
    if (!empty($results)) {
        echo "<pre>" . print_r($results, true) . "</pre>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}

echo "<h2>4. Test data_umum_uk table</h2>";
try {
    $stmt = $pdo->query("SELECT tahun_id, opd_id, unit_kearsipan_id FROM data_umum_uk LIMIT 5");
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<p>Found " . count($results) . " records</p>";
    if (!empty($results)) {
        echo "<pre>" . print_r($results, true) . "</pre>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}

echo "<h2>5. Test data_umum_up table</h2>";
try {
    $stmt = $pdo->query("SELECT tahun_id, opd_id, unit_pengolah_id FROM data_umum_up LIMIT 5");
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<p>Found " . count($results) . " records</p>";
    if (!empty($results)) {
        echo "<pre>" . print_r($results, true) . "</pre>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}

// Test specific query dari TreeView
echo "<h2>6. Test TreeView Query</h2>";
try {
    $user_id = 1; // Test user
    $tahun_id = 2; // Test tahun
    
    $sql = "SELECT DISTINCT o.id as opd_id, o.nama_opd, o.singkatan
            FROM opd o 
            INNER JOIN user_opd_assignments uoa ON o.id = uoa.opd_id 
            WHERE uoa.user_id = ? 
            AND uoa.role_in_opd = 'auditor' 
            AND uoa.tahun_id = ?
            ORDER BY o.nama_opd ASC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id, $tahun_id]);
    $opds = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<p>Found " . count($opds) . " OPDs for user $user_id</p>";
    if (!empty($opds)) {
        echo "<pre>" . print_r($opds, true) . "</pre>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}

?>
