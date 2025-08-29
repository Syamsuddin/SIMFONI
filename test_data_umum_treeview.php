<?php
// Test file untuk debugging Data Umum TreeView implementation
session_start();
require_once '../config/database.php';

echo "<h1>Data Umum TreeView Test Debug</h1>";

// Test query untuk OPD assignments
$sql_opd_assignments = "
    SELECT DISTINCT 
        uoa.opd_id,
        o.nama_opd
    FROM user_opd_assignments uoa
    JOIN opd o ON o.opd_id = uoa.opd_id
    WHERE uoa.user_id = 1
    ORDER BY o.nama_opd ASC
";

try {
    $stmt = $pdo->prepare($sql_opd_assignments);
    $stmt->execute();
    $opds = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h2>OPD Assignments:</h2>";
    echo "<pre>";
    print_r($opds);
    echo "</pre>";
    
} catch (Exception $e) {
    echo "<p>Error OPD assignments: " . $e->getMessage() . "</p>";
}

// Test query untuk UK data
$sql_uk = "
    SELECT DISTINCT 
        uk.unit_kearsipan_id,
        uk.nama_unit,
        uk.opd_id
    FROM unit_kearsipan uk
    WHERE uk.opd_id IN (
        SELECT DISTINCT opd_id 
        FROM user_opd_assignments 
        WHERE user_id = 1
    )
    ORDER BY uk.nama_unit ASC
";

try {
    $stmt = $pdo->prepare($sql_uk);
    $stmt->execute();
    $uks = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h2>Unit Kearsipan:</h2>";
    echo "<pre>";
    print_r($uks);
    echo "</pre>";
    
} catch (Exception $e) {
    echo "<p>Error Unit Kearsipan: " . $e->getMessage() . "</p>";
}

// Test query untuk UP data
$sql_up = "
    SELECT DISTINCT 
        up.unit_pengolah_id,
        up.nama_unit,
        up.opd_id
    FROM unit_pengolah up
    WHERE up.opd_id IN (
        SELECT DISTINCT opd_id 
        FROM user_opd_assignments 
        WHERE user_id = 1
    )
    ORDER BY up.nama_unit ASC
";

try {
    $stmt = $pdo->prepare($sql_up);
    $stmt->execute();
    $ups = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h2>Unit Pengolah:</h2>";
    echo "<pre>";
    print_r($ups);
    echo "</pre>";
    
} catch (Exception $e) {
    echo "<p>Error Unit Pengolah: " . $e->getMessage() . "</p>";
}

echo "<h2>Database Connection Test:</h2>";
try {
    $stmt = $pdo->query("SELECT VERSION() as version");
    $version = $stmt->fetch();
    echo "<p>MySQL Version: " . $version['version'] . "</p>";
    echo "<p>Connection Status: OK</p>";
} catch (Exception $e) {
    echo "<p>Database Error: " . $e->getMessage() . "</p>";
}

?>
