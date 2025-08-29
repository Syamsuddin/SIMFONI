<?php
// Debug script untuk TreeView data
session_start();
require_once('../../lib/config.php');
require_once('../../lib/auth.php');

// Authentication
$auth = new AuthSystem($pdo);
if (!isset($_SESSION['user_id']) || !$auth->isLoggedIn($_SESSION['user_id'])) {
    die("Not authenticated");
}

// Get user context
if (!isset($_SESSION['user_context'])) {
    $userContext = $auth->getUserContext($_SESSION['user_id']);
    $_SESSION['user_context'] = $userContext;
}
$userContext = $_SESSION['user_context'];

echo "<h2>Debug TreeView Data</h2>";
echo "<p><strong>User:</strong> " . htmlspecialchars($userContext['nama_lengkap']) . " (ID: {$userContext['user_id']})</p>";

// Get current tahun_id
$tahun_id = 2;
try {
    $stmt = $pdo->prepare("SELECT id, nama_tahun, is_active FROM tahun WHERE is_active = 1 ORDER BY id DESC LIMIT 1");
    $stmt->execute();
    $tahun_aktif = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($tahun_aktif) {
        $tahun_id = $tahun_aktif['id'];
        echo "<p><strong>Tahun Aktif:</strong> {$tahun_aktif['nama_tahun']} (ID: {$tahun_id})</p>";
    }
} catch (Exception $e) {
    echo "<p><strong>Error getting tahun:</strong> " . $e->getMessage() . "</p>";
}

$user_id = $userContext['user_id'];

echo "<h3>1. User OPD Assignments</h3>";
try {
    $sql = "SELECT uoa.*, o.nama_opd, o.singkatan 
            FROM user_opd_assignments uoa 
            JOIN opd o ON uoa.opd_id = o.id 
            WHERE uoa.user_id = ? 
            ORDER BY uoa.tahun_id DESC, o.nama_opd ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id]);
    $all_assignments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($all_assignments)) {
        echo "<p style='color: red;'>❌ No assignments found for this user</p>";
    } else {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>OPD ID</th><th>Nama OPD</th><th>Role</th><th>Tahun ID</th><th>Created</th></tr>";
        foreach ($all_assignments as $assign) {
            echo "<tr>";
            echo "<td>{$assign['opd_id']}</td>";
            echo "<td>{$assign['nama_opd']} ({$assign['singkatan']})</td>";
            echo "<td>{$assign['role_in_opd']}</td>";
            echo "<td>{$assign['tahun_id']}</td>";
            echo "<td>{$assign['created_at']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}

echo "<h3>2. Auditor Assignments for Current Year</h3>";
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
    
    if (empty($assignedOPDs)) {
        echo "<p style='color: red;'>❌ No auditor assignments found for current year ({$tahun_id})</p>";
    } else {
        echo "<p style='color: green;'>✅ Found " . count($assignedOPDs) . " OPD assignments</p>";
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>OPD ID</th><th>Nama OPD</th><th>Singkatan</th><th>UK Count</th><th>UP Count</th></tr>";
        
        foreach ($assignedOPDs as $opd) {
            $opd_id = $opd['opd_id'];
            
            // Get UK count
            $stmt_uk = $pdo->prepare("SELECT COUNT(*) as count FROM unit_kearsipan WHERE opd_id = ? AND aktif = 1");
            $stmt_uk->execute([$opd_id]);
            $uk_count = $stmt_uk->fetch(PDO::FETCH_ASSOC)['count'];
            
            // Get UP count
            $stmt_up = $pdo->prepare("SELECT COUNT(*) as count FROM unit_pengolah WHERE opd_id = ? AND aktif = 1");
            $stmt_up->execute([$opd_id]);
            $up_count = $stmt_up->fetch(PDO::FETCH_ASSOC)['count'];
            
            echo "<tr>";
            echo "<td>{$opd_id}</td>";
            echo "<td>{$opd['nama_opd']}</td>";
            echo "<td>{$opd['singkatan']}</td>";
            echo "<td>{$uk_count}</td>";
            echo "<td>{$up_count}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}

echo "<h3>3. All Available Years</h3>";
try {
    $stmt = $pdo->prepare("SELECT * FROM tahun ORDER BY id DESC");
    $stmt->execute();
    $years = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>ID</th><th>Nama Tahun</th><th>Active</th><th>Created</th></tr>";
    foreach ($years as $year) {
        $active = $year['is_active'] ? 'YES' : 'NO';
        echo "<tr>";
        echo "<td>{$year['id']}</td>";
        echo "<td>{$year['nama_tahun']}</td>";
        echo "<td>{$active}</td>";
        echo "<td>{$year['created_at']}</td>";
        echo "</tr>";
    }
    echo "</table>";
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>
