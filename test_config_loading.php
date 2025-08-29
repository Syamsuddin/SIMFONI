<?php
/**
 * Test Config Loading for Auditor dataUmum.php
 */

echo "Testing config loading...\n";

// Test the path that auditor/dataUmum.php will use
$config_path = __DIR__ . '/lib/config.php';
echo "Config path: $config_path\n";

if (file_exists($config_path)) {
    echo "✅ Config file exists\n";
    
    // Try to include it
    try {
        require_once $config_path;
        echo "✅ Config file loaded successfully\n";
        
        // Check if database connection works
        if (isset($pdo)) {
            echo "✅ PDO connection available\n";
            
            // Test a simple query
            $stmt = $pdo->query("SELECT 1 as test");
            $result = $stmt->fetch();
            if ($result && $result['test'] == 1) {
                echo "✅ Database connection working\n";
            }
        } else if (class_exists('Database')) {
            echo "✅ Database class available\n";
        } else {
            echo "ℹ️  No PDO or Database class found in config\n";
        }
        
    } catch (Exception $e) {
        echo "❌ Error loading config: " . $e->getMessage() . "\n";
    }
} else {
    echo "❌ Config file not found at: $config_path\n";
}

echo "\nTest complete.\n";
?>
