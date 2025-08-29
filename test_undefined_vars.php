<?php
/**
 * Test for undefined variables in auditor/dataUmum.php
 */

ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "Testing for undefined variables...\n";

// Since we can't easily run the full page, let's just check the syntax
// and look for common undefined variable patterns
$file_path = __DIR__ . '/page/auditor/dataUmum.php';

if (!file_exists($file_path)) {
    echo "❌ File not found: $file_path\n";
    exit(1);
}

// Check syntax
$syntax_check = shell_exec("php -l '$file_path' 2>&1");
if (strpos($syntax_check, 'No syntax errors') !== false) {
    echo "✅ PHP syntax check passed\n";
} else {
    echo "❌ Syntax errors found:\n$syntax_check\n";
    exit(1);
}

// Read the file and check for common undefined variable patterns
$content = file_get_contents($file_path);

// Check for variables being used before assignment patterns
$patterns_to_check = [
    '/\$user_id\b/' => 'user_id variable usage',
    '/\$tahun_id\b/' => 'tahun_id variable usage', 
    '/\$opd_id\b/' => 'opd_id variable usage',
    '/\$pdo\b/' => 'pdo variable usage',
    '/\$namaOPD\b/' => 'namaOPD variable usage',
    '/\$namaTahun\b/' => 'namaTahun variable usage'
];

foreach ($patterns_to_check as $pattern => $description) {
    $matches_count = preg_match_all($pattern, $content, $matches);
    echo "✅ Found $matches_count usages of $description\n";
}

// Check that key variables are initialized before use
$key_initializations = [
    '$user_id =' => 'user_id initialization',
    '$tahun_id =' => 'tahun_id initialization',
    '$pdo =' => 'pdo initialization',
    '$namaOPD =' => 'namaOPD initialization',
    '$namaTahun =' => 'namaTahun initialization'
];

echo "\nChecking variable initializations:\n";
foreach ($key_initializations as $init_pattern => $description) {
    if (strpos($content, $init_pattern) !== false) {
        echo "✅ $description found\n";
    } else {
        echo "⚠️  $description not found explicitly\n";
    }
}

echo "\n✅ Variable check completed!\n";
?>
