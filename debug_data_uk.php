<?php
/**
 * Debug script untuk data_umum_uk loading issue
 */

require_once __DIR__ . '/lib/config.php';

echo "<h2>Debug Data Umum UK Loading Issue</h2>";
echo "<hr>";

try {
    // Test database connection
    echo "<h3>1. Database Connection Test</h3>";
    echo "PDO Connection: " . (($db instanceof PDO) ? "✅ SUCCESS" : "❌ FAILED") . "<br>";
    
    if (!($db instanceof PDO)) {
        echo "Database connection failed!";
        exit;
    }
    
    // Check data_umum_uk table
    echo "<h3>2. Data Umum UK Table Check</h3>";
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM data_umum_uk");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Total records in data_umum_uk: " . $result['total'] . "<br>";
    
    // Show sample data
    if ($result['total'] > 0) {
        echo "<h4>Sample Data:</h4>";
        $stmt = $db->prepare("
            SELECT duk.*, o.nama_opd, t.nama_tahun 
            FROM data_umum_uk duk 
            LEFT JOIN opd o ON duk.opd_id = o.id 
            LEFT JOIN tahun t ON duk.tahun_id = t.id 
            ORDER BY duk.id DESC 
            LIMIT 3
        ");
        $stmt->execute();
        $sampleData = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>ID</th><th>Tahun</th><th>OPD</th><th>Nama Unit</th><th>Penanggung Jawab</th><th>Updated</th></tr>";
        foreach ($sampleData as $row) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['nama_tahun'] . "</td>";
            echo "<td>" . htmlspecialchars($row['nama_opd']) . "</td>";
            echo "<td>" . htmlspecialchars($row['nama_unit']) . "</td>";
            echo "<td>" . htmlspecialchars($row['nama_penanggung_jawab']) . "</td>";
            echo "<td>" . $row['updated_at'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // Check user assignments
    echo "<h3>3. User Assignments Check</h3>";
    $stmt = $db->prepare("
        SELECT uoa.*, u.username, u.nama_lengkap, o.nama_opd
        FROM user_opd_assignments uoa
        LEFT JOIN users u ON uoa.user_id = u.id
        LEFT JOIN opd o ON uoa.opd_id = o.id
        WHERE uoa.role_in_opd = 'auditor'
        ORDER BY uoa.user_id, uoa.opd_id
    ");
    $stmt->execute();
    $assignments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Auditor assignments found: " . count($assignments) . "<br>";
    
    if (count($assignments) > 0) {
        echo "<h4>Auditor Assignments:</h4>";
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>User ID</th><th>Username</th><th>Nama</th><th>OPD ID</th><th>OPD Name</th><th>Tahun ID</th></tr>";
        foreach ($assignments as $assignment) {
            echo "<tr>";
            echo "<td>" . $assignment['user_id'] . "</td>";
            echo "<td>" . htmlspecialchars($assignment['username']) . "</td>";
            echo "<td>" . htmlspecialchars($assignment['nama_lengkap']) . "</td>";
            echo "<td>" . $assignment['opd_id'] . "</td>";
            echo "<td>" . htmlspecialchars($assignment['nama_opd']) . "</td>";
            echo "<td>" . $assignment['tahun_id'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // Test specific query logic dari auditor dataUmum.php
    echo "<h3>4. Simulate Auditor Query Logic</h3>";
    
    // Simulate user context - gunakan user yang ada di assignments
    $test_user_id = 309; // User 'bayu' yang ada assignments
    $test_tahun_id = 2; // Default tahun_id
    
    echo "Testing with user_id: $test_user_id (bayu), tahun_id: $test_tahun_id<br>";
    
    // Query seperti di auditor/dataUmum.php line 120-135
    echo "<h4>Step 1: Get first assigned OPD</h4>";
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
    $stmt->execute([$test_user_id, $test_tahun_id]);
    $firstOpd = $stmt->fetch(PDO::FETCH_ASSOC);
    $test_opd_id = $firstOpd ? $firstOpd['id'] : null;
    
    echo "First OPD found: " . ($test_opd_id ? "ID=$test_opd_id (" . htmlspecialchars($firstOpd['nama_opd']) . ")" : "None") . "<br>";
    
    if ($test_opd_id) {
        // Query seperti di auditor/dataUmum.php line 147-152  
        echo "<h4>Step 2: Query data_umum_uk</h4>";
        $stmt = $db->prepare("SELECT * FROM data_umum_uk WHERE tahun_id = ? AND opd_id = ?");
        $stmt->execute([$test_tahun_id, $test_opd_id]);
        $testDataUK = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo "Data UK found: " . ($testDataUK ? "✅ YES" : "❌ NO") . "<br>";
        
        if ($testDataUK) {
            echo "<h5>Data UK Details:</h5>";
            echo "<pre>";
            print_r(array_slice($testDataUK, 0, 10)); // Show first 10 fields
            echo "</pre>";
        } else {
            echo "<div style='color: red; font-weight: bold;'>❌ NO DATA FOUND!</div>";
            echo "This explains why the form shows 'Belum Ada Data'<br>";
            
            // Check if there's data for this OPD with different tahun_id
            echo "<h5>Check data with any tahun_id for this OPD:</h5>";
            $stmt = $db->prepare("SELECT * FROM data_umum_uk WHERE opd_id = ?");
            $stmt->execute([$test_opd_id]);
            $anyData = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (count($anyData) > 0) {
                echo "Found data with different tahun_id:<br>";
                foreach ($anyData as $data) {
                    echo "- Tahun ID: " . $data['tahun_id'] . ", Unit: " . htmlspecialchars($data['nama_unit']) . "<br>";
                }
            } else {
                echo "No data found for this OPD at all.<br>";
            }
        }
    }
    
    // Check tahun aktif
    echo "<h3>5. Active Year Check</h3>";
    $stmt = $db->prepare("SELECT * FROM tahun WHERE aktif = 1");
    $stmt->execute();
    $activeTahun = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Active years: " . count($activeTahun) . "<br>";
    foreach ($activeTahun as $tahun) {
        echo "- ID: " . $tahun['id'] . ", Year: " . $tahun['nama_tahun'] . "<br>";
    }
    
    // Check data_umum_uk dengan mapping tahun yang benar
    echo "<h3>6. Check Data Mapping Issues</h3>";
    
    // Mapping data_umum_uk dengan tahun
    echo "<h4>Data umum UK dengan mapping tahun:</h4>";
    $stmt = $db->prepare("
        SELECT duk.id, duk.tahun_id, t.nama_tahun, duk.opd_id, o.nama_opd, duk.nama_unit
        FROM data_umum_uk duk
        LEFT JOIN tahun t ON duk.tahun_id = t.id
        LEFT JOIN opd o ON duk.opd_id = o.id
        ORDER BY duk.tahun_id, duk.opd_id
    ");
    $stmt->execute();
    $allDataUK = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>ID</th><th>Tahun ID</th><th>Nama Tahun</th><th>OPD ID</th><th>OPD Name</th><th>Unit Name</th></tr>";
    foreach ($allDataUK as $data) {
        $highlight = ($data['tahun_id'] == 2) ? 'style="background-color: #d4edda;"' : '';
        echo "<tr $highlight>";
        echo "<td>" . $data['id'] . "</td>";
        echo "<td>" . $data['tahun_id'] . "</td>";
        echo "<td>" . $data['nama_tahun'] . "</td>";
        echo "<td>" . $data['opd_id'] . "</td>";
        echo "<td>" . htmlspecialchars($data['nama_opd']) . "</td>";
        echo "<td>" . htmlspecialchars($data['nama_unit']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<p><strong>Green rows:</strong> Data dengan tahun_id = 2 (tahun aktif)</p>";
    
} catch (Exception $e) {
    echo "<div style='color: red;'>ERROR: " . $e->getMessage() . "</div>";
}
?>
