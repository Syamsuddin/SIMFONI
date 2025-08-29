<?php
/**
 * Simulate real session debug untuk auditor dataUmum.php
 */

require_once __DIR__ . '/lib/config.php';

echo "<h2>Simulate Real Session Debug</h2>";
echo "<hr>";

// Start session to match actual usage
session_start();

try {
    // Simulasi session yang mungkin bermasalah
    echo "<h3>1. Current Session State</h3>";
    echo "Session started: " . (session_status() === PHP_SESSION_ACTIVE ? "✅ YES" : "❌ NO") . "<br>";
    echo "Session ID: " . session_id() . "<br>";
    echo "User in session: " . (isset($_SESSION['user_id']) ? $_SESSION['user_id'] : "NOT SET") . "<br>";
    echo "User context in session: " . (isset($_SESSION['user_context']) ? "YES" : "NO") . "<br>";
    
    if (isset($_SESSION['user_context'])) {
        echo "<h4>Session User Context:</h4>";
        echo "<pre>";
        print_r(array_slice($_SESSION['user_context'], 0, 10));
        echo "</pre>";
    }
    
    // Test dengan berbagai kemungkinan user_context yang bermasalah
    echo "<h3>2. Test Different User Context Scenarios</h3>";
    
    // Scenario 1: Session context dengan tahun_id berbeda
    echo "<h4>Scenario 1: User context dengan tahun_id yang salah</h4>";
    $wrong_user_context = [
        'user_id' => 309,
        'username' => 'bayu',
        'nama_lengkap' => 'M. Bayu Saputra, S.IP',
        'level_id' => 2,
        'tahun_id' => 1, // WRONG! Ini tahun_id yang tidak aktif
        'primary_role' => 'AUDITOR'
    ];
    
    testAuditorQuery($db, $wrong_user_context, "Wrong tahun_id");
    
    // Scenario 2: Session context dengan tahun_id null
    echo "<h4>Scenario 2: User context dengan tahun_id null</h4>";
    $null_tahun_context = [
        'user_id' => 309,
        'username' => 'bayu',
        'nama_lengkap' => 'M. Bayu Saputra, S.IP',
        'level_id' => 2,
        'tahun_id' => null, // NULL tahun_id
        'primary_role' => 'AUDITOR'
    ];
    
    testAuditorQuery($db, $null_tahun_context, "Null tahun_id");
    
    // Scenario 3: Session context dengan user_id yang tidak punya assignment
    echo "<h4>Scenario 3: User context dengan user_id tanpa assignment</h4>";
    $no_assignment_context = [
        'user_id' => 999, // User ID yang tidak ada assignments
        'username' => 'test',
        'nama_lengkap' => 'Test User',
        'level_id' => 2,
        'tahun_id' => 2,
        'primary_role' => 'AUDITOR'
    ];
    
    testAuditorQuery($db, $no_assignment_context, "No assignments");
    
    // Scenario 4: Session context yang benar
    echo "<h4>Scenario 4: User context yang benar</h4>";
    $correct_context = [
        'user_id' => 309,
        'username' => 'bayu',
        'nama_lengkap' => 'M. Bayu Saputra, S.IP',
        'level_id' => 2,
        'tahun_id' => 2, // Correct tahun_id
        'primary_role' => 'AUDITOR'
    ];
    
    testAuditorQuery($db, $correct_context, "Correct context");
    
} catch (Exception $e) {
    echo "<div style='color: red;'>ERROR: " . $e->getMessage() . "</div>";
}

function testAuditorQuery($db, $userContext, $scenario) {
    echo "<h5>Testing: $scenario</h5>";
    
    $user_id = $userContext['user_id'];
    
    // Ambil tahun_id dari user context
    $tahun_id = $userContext['tahun_id'] ?? null;
    if (!$tahun_id) {
        // Fallback: ambil tahun aktif dari database
        $stmt = $db->prepare("SELECT id FROM tahun WHERE aktif = 1 LIMIT 1");
        $stmt->execute();
        $tahun_aktif = $stmt->fetch(PDO::FETCH_ASSOC);
        $tahun_id = $tahun_aktif ? $tahun_aktif['id'] : 2; // Default fallback
        echo "Using fallback tahun_id: $tahun_id<br>";
    } else {
        echo "Using user context tahun_id: $tahun_id<br>";
    }
    
    // Query OPD assignment seperti di auditor/dataUmum.php
    $stmt = $db->prepare("
        SELECT DISTINCT o.id, o.nama_opd
        FROM opd o 
        INNER JOIN user_opd_assignments uoa ON o.id = uoa.opd_id 
        WHERE uoa.user_id = ? 
        AND uoa.role_in_opd = 'auditor' 
        AND uoa.tahun_id = ?
        ORDER BY o.id 
        LIMIT 1
    ");
    $stmt->execute([$user_id, $tahun_id]);
    $firstOpd = $stmt->fetch(PDO::FETCH_ASSOC);
    $opd_id = $firstOpd ? $firstOpd['id'] : null;
    
    echo "First OPD found: " . ($opd_id ? "ID=$opd_id (" . htmlspecialchars($firstOpd['nama_opd']) . ")" : "❌ None") . "<br>";
    
    if ($opd_id) {
        // Query data_umum_uk
        $stmt = $db->prepare("SELECT * FROM data_umum_uk WHERE tahun_id = ? AND opd_id = ?");
        $stmt->execute([$tahun_id, $opd_id]);
        $dataUK = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($dataUK) {
            echo "✅ Data UK found: " . htmlspecialchars($dataUK['nama_unit']) . "<br>";
        } else {
            echo "❌ NO DATA UK found for tahun_id=$tahun_id, opd_id=$opd_id<br>";
            
            // Check kalau ada data dengan tahun_id lain
            $stmt = $db->prepare("SELECT tahun_id FROM data_umum_uk WHERE opd_id = ?");
            $stmt->execute([$opd_id]);
            $otherYears = $stmt->fetchAll(PDO::FETCH_COLUMN);
            if (count($otherYears) > 0) {
                echo "Data exists for other years: " . implode(', ', $otherYears) . "<br>";
            }
        }
    }
    
    echo "<hr>";
}
?>
