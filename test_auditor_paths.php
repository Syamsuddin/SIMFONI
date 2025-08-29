<?php
/**
 * Test Auditor dataUmum.php Loading
 */

echo "Testing auditor dataUmum.php include paths...\n";

// Simulate the same path structure as the auditor page
$current_dir = __DIR__ . '/page/auditor';

$config_path = $current_dir . '/../../lib/config.php';
$role_auth_path = $current_dir . '/../../lib/role_auth.php';
$system_context_path = $current_dir . '/../../lib/system_context.php';

echo "Config path: $config_path\n";
echo "Role auth path: $role_auth_path\n";
echo "System context path: $system_context_path\n";

$all_exist = true;
$files = [
    'config.php' => $config_path,
    'role_auth.php' => $role_auth_path,
    'system_context.php' => $system_context_path
];

foreach ($files as $name => $path) {
    if (file_exists($path)) {
        echo "✅ $name exists\n";
    } else {
        echo "❌ $name missing at: $path\n";
        $all_exist = false;
    }
}

if ($all_exist) {
    echo "✅ All required files exist - page should load correctly!\n";
    
    // Test the actual PHP syntax one more time
    $dataUmum_path = __DIR__ . '/page/auditor/dataUmum.php';
    if (file_exists($dataUmum_path)) {
        $output = shell_exec("php -l '$dataUmum_path' 2>&1");
        if (strpos($output, 'No syntax errors') !== false) {
            echo "✅ dataUmum.php syntax is correct\n";
        } else {
            echo "❌ Syntax error in dataUmum.php:\n$output\n";
        }
    }
} else {
    echo "❌ Some files are missing\n";
}

echo "\nTest complete.\n";
?>
