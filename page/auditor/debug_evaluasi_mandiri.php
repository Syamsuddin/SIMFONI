<?php
/**
 * Debug script untuk evaluasiMandiri.php
 */

require_once __DIR__ . '/../../lib/config.php';
require_once __DIR__ . '/../../lib/role_auth.php';
require_once __DIR__ . '/../../lib/system_context.php';

echo "<h2>🔧 Debug evaluasiMandiri.php</h2>";

// Check session
echo "<h3>1. Session Check</h3>";
echo "<p>Session ID: " . session_id() . "</p>";
echo "<p>Session Status: " . (session_status() === PHP_SESSION_ACTIVE ? '✅ Active' : '❌ Not Active') . "</p>";
echo "<p>User ID in Session: " . ($_SESSION['user_id'] ?? 'Not Set') . "</p>";

// Check database connection
echo "<h3>2. Database Connection</h3>";
$pdo = $db;
if ($pdo instanceof PDO) {
    echo "<p>✅ PDO Connection: Working</p>";
} else {
    echo "<p>❌ PDO Connection: Failed</p>";
}

// Check auth system
echo "<h3>3. Authentication System</h3>";
try {
    $auth = new RoleBasedAuth($pdo);
    echo "<p>✅ RoleBasedAuth: Initialized</p>";
    
    if ($auth->isAuthenticated()) {
        echo "<p>✅ Authentication: User is authenticated</p>";
        
        // Check user context
        $userContext = $_SESSION['user_context'] ?? null;
        if ($userContext) {
            echo "<p>✅ User Context: Available</p>";
            echo "<ul>";
            echo "<li>ID: " . ($userContext['id'] ?? 'N/A') . "</li>";
            echo "<li>Name: " . ($userContext['nama_lengkap'] ?? 'N/A') . "</li>";
            echo "<li>Level: " . ($userContext['level'] ?? 'N/A') . "</li>";
            echo "</ul>";
        } else {
            echo "<p>❌ User Context: Not Available</p>";
        }
        
    } else {
        echo "<p>❌ Authentication: User is not authenticated</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Auth System Error: " . $e->getMessage() . "</p>";
}

// Check file paths
echo "<h3>4. File Path Check</h3>";
echo "<p>Current directory: " . __DIR__ . "</p>";
echo "<p>Config file exists: " . (file_exists(__DIR__ . '/../../lib/config.php') ? '✅ Yes' : '❌ No') . "</p>";
echo "<p>Auth file exists: " . (file_exists(__DIR__ . '/../../lib/role_auth.php') ? '✅ Yes' : '❌ No') . "</p>";
echo "<p>System context exists: " . (file_exists(__DIR__ . '/../../lib/system_context.php') ? '✅ Yes' : '❌ No') . "</p>";

// Test OPD assignment query
echo "<h3>5. OPD Assignment Test</h3>";
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $tahun_id = 2;
    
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
        
        echo "<p>✅ Query executed successfully</p>";
        echo "<p>Found " . count($assignedOPDs) . " OPD assignments</p>";
        
        if (!empty($assignedOPDs)) {
            echo "<ul>";
            foreach ($assignedOPDs as $opd) {
                echo "<li>{$opd['nama_opd']} ({$opd['singkatan']})</li>";
            }
            echo "</ul>";
        }
        
    } catch (Exception $e) {
        echo "<p>❌ Query Error: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p>❌ No user_id in session</p>";
}

echo "<hr>";
echo "<p><strong>✅ Debug Complete</strong></p>";
echo "<p><a href='evaluasiMandiri.php'>→ Go to evaluasiMandiri.php</a></p>";
?>
