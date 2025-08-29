<?php
/**
 * Test script untuk memverifikasi AJAX routing SIMFONI
 */

echo "<h1>Test AJAX Routing SIMFONI</h1>";

// Simulate AJAX URLs like they would be called from JavaScript
$test_urls = [
    "Test URL 1: index.php?page=a1p9sd8e&action=load_uk_data&opd_id=1&unit_id=1&tahun_id=1",
    "Test URL 2: index.php?page=a1p9sd8e&action=load_up_data&opd_id=1&unit_id=1&tahun_id=1"
];

echo "<h2>URLs yang akan ditest:</h2>";
echo "<ul>";
foreach ($test_urls as $url) {
    echo "<li><code>$url</code></li>";
}
echo "</ul>";

// Test token resolution
require_once 'lib/config.php';

if (isset($db) && $db instanceof PDO) {
    echo "<h2>Test Token Resolution:</h2>";
    try {
        $stmt = $db->prepare("SELECT token, label, url FROM menus WHERE token = ? LIMIT 1");
        $stmt->execute(['a1p9sd8e']);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result) {
            echo "<p><strong>Token 'a1p9sd8e' resolves to:</strong></p>";
            echo "<ul>";
            echo "<li><strong>Label:</strong> " . htmlspecialchars($result['label']) . "</li>";
            echo "<li><strong>URL:</strong> " . htmlspecialchars($result['url']) . "</li>";
            echo "<li><strong>Full path:</strong> ./page/" . htmlspecialchars($result['url']) . "</li>";
            echo "</ul>";
            
            // Check if file exists
            $full_path = "./page/" . $result['url'];
            if (file_exists($full_path)) {
                echo "<p class='text-success'>✅ File exists and can be included</p>";
                
                // Test if the file handles AJAX correctly
                $_GET['page'] = 'a1p9sd8e';
                $_GET['action'] = 'load_uk_data';
                $_GET['opd_id'] = '1';
                $_GET['unit_id'] = '1';
                $_GET['tahun_id'] = '1';
                
                echo "<h3>Test AJAX Handler:</h3>";
                echo "<p>Simulating AJAX request with parameters:</p>";
                echo "<pre>";
                print_r($_GET);
                echo "</pre>";
                
                echo "<p>Now including the file to test AJAX handling...</p>";
                echo "<div style='border: 1px solid #ccc; padding: 10px; background: #f9f9f9;'>";
                echo "<strong>Output from " . htmlspecialchars($full_path) . ":</strong><br>";
                
                // Capture output
                ob_start();
                try {
                    include $full_path;
                    $output = ob_get_contents();
                    ob_end_clean();
                    
                    if (trim($output)) {
                        echo "<pre>" . htmlspecialchars($output) . "</pre>";
                    } else {
                        echo "<em>No output (normal for AJAX - check error logs)</em>";
                    }
                } catch (Exception $e) {
                    ob_end_clean();
                    echo "<p class='text-danger'>❌ Error including file: " . htmlspecialchars($e->getMessage()) . "</p>";
                }
                echo "</div>";
                
            } else {
                echo "<p class='text-danger'>❌ File does not exist: $full_path</p>";
            }
        } else {
            echo "<p class='text-danger'>❌ Token 'a1p9sd8e' not found in database</p>";
        }
        
    } catch (Exception $e) {
        echo "<p class='text-danger'>❌ Database error: " . htmlspecialchars($e->getMessage()) . "</p>";
    }
} else {
    echo "<p class='text-danger'>❌ Database connection not available</p>";
}

echo "<hr>";
echo "<h2>JavaScript Test</h2>";
echo "<p>Buka halaman ini di browser dan check console untuk melihat apakah AJAX bekerja:</p>";

?>

<script>
console.log('🧪 Testing AJAX routing...');

// Test function like the one in dataUmum.php
function testAjaxRouting() {
    const testUrl = 'index.php?page=a1p9sd8e&action=load_uk_data&opd_id=1&unit_id=1&tahun_id=1';
    
    console.log('📡 Testing URL:', testUrl);
    
    fetch(testUrl)
    .then(response => {
        console.log('📡 Response status:', response.status);
        console.log('📡 Response headers:', response.headers);
        return response.text();
    })
    .then(text => {
        console.log('📡 Raw response:', text);
        
        // Try to parse as JSON
        try {
            const json = JSON.parse(text);
            console.log('✅ Valid JSON response:', json);
        } catch (e) {
            console.log('⚠️ Response is not JSON (might be HTML)');
            console.log('First 500 chars:', text.substring(0, 500));
        }
    })
    .catch(error => {
        console.error('❌ AJAX Error:', error);
    });
}

// Auto-test if in browser
if (typeof window !== 'undefined') {
    console.log('🚀 Running automatic AJAX test...');
    setTimeout(testAjaxRouting, 1000);
}
</script>

<button onclick="testAjaxRouting()">🧪 Test AJAX Routing</button>

<style>
.text-success { color: green; }
.text-danger { color: red; }
pre { background: #f5f5f5; padding: 10px; border-radius: 4px; }
</style>
