<?php
require_once 'lib/config.php';
$pdo = $db;

echo "=== TABLE STRUCTURES ===\n";

// Check data_umum_up structure
try {
    $stmt = $pdo->query('DESCRIBE data_umum_up');
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "\ndata_umum_up columns:\n";
    foreach ($columns as $col) {
        echo "- " . $col['Field'] . " (" . $col['Type'] . ")\n";
    }
} catch (Exception $e) {
    echo "Error describing data_umum_up: " . $e->getMessage() . "\n";
}

// Check data_umum_uk structure  
try {
    $stmt = $pdo->query('DESCRIBE data_umum_uk');
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "\ndata_umum_uk columns:\n";
    foreach ($columns as $col) {
        echo "- " . $col['Field'] . " (" . $col['Type'] . ")\n";
    }
} catch (Exception $e) {
    echo "Error describing data_umum_uk: " . $e->getMessage() . "\n";
}

// Check for auditor assignments
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM user_opd_assignments WHERE role_in_opd = 'auditor'");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "\nAuditor assignments: " . $result['count'] . "\n";
    
    if ($result['count'] == 0) {
        echo "Creating test auditor assignment...\n";
        $pdo->query("INSERT INTO user_opd_assignments (user_id, opd_id, role_in_opd, tahun_id) VALUES (1, 1, 'auditor', 2)");
        echo "Test auditor assignment created.\n";
    }
} catch (Exception $e) {
    echo "Error checking auditor assignments: " . $e->getMessage() . "\n";
}

?>
