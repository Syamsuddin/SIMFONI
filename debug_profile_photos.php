<?php
/**
 * Debug Profile Photo URLs
 */
require_once __DIR__ . '/lib/config.php';

echo "<h2>Debug Profile Photo System</h2>";

// Check database connection
if (!$db) {
    echo "<p style='color: red;'>❌ Database connection failed</p>";
    exit;
}

echo "<p style='color: green;'>✅ Database connected</p>";

// Check users with photos
try {
    $stmt = $db->prepare("SELECT id, username, nama_lengkap, photo_profile FROM users WHERE photo_profile IS NOT NULL AND photo_profile != ''");
    $stmt->execute();
    $users_with_photos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h3>Users with Profile Photos:</h3>";
    if (empty($users_with_photos)) {
        echo "<p>No users have profile photos in database</p>";
    } else {
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>ID</th><th>Username</th><th>Name</th><th>Photo File</th><th>File Exists</th><th>File Size</th><th>Image Preview</th></tr>";
        
        foreach ($users_with_photos as $user) {
            $file_path = __DIR__ . '/uploads/profile_photos/' . $user['photo_profile'];
            $file_exists = file_exists($file_path);
            $file_size = $file_exists ? filesize($file_path) : 0;
            
            echo "<tr>";
            echo "<td>{$user['id']}</td>";
            echo "<td>{$user['username']}</td>";
            echo "<td>{$user['nama_lengkap']}</td>";
            echo "<td>{$user['photo_profile']}</td>";
            echo "<td>" . ($file_exists ? '✅ Yes' : '❌ No') . "</td>";
            echo "<td>" . ($file_exists ? number_format($file_size) . ' bytes' : 'N/A') . "</td>";
            
            if ($file_exists) {
                $image_url = "/simfoni/uploads/profile_photos/" . $user['photo_profile'];
                echo "<td><img src='{$image_url}' style='width: 50px; height: 50px; object-fit: cover; border-radius: 50%;' alt='Preview'></td>";
            } else {
                echo "<td>No preview</td>";
            }
            
            echo "</tr>";
        }
        echo "</table>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Database query error: " . $e->getMessage() . "</p>";
}

// Check uploads directory
$uploads_dir = __DIR__ . '/uploads/profile_photos/';
echo "<h3>Profile Photos Directory:</h3>";
echo "<p><strong>Path:</strong> {$uploads_dir}</p>";

if (!is_dir($uploads_dir)) {
    echo "<p style='color: red;'>❌ Directory does not exist</p>";
} else {
    echo "<p style='color: green;'>✅ Directory exists</p>";
    
    $files = scandir($uploads_dir);
    $photo_files = array_filter($files, function($file) {
        return !in_array($file, ['.', '..']) && preg_match('/\.(jpg|jpeg|png|gif)$/i', $file);
    });
    
    echo "<p><strong>Photo files found:</strong> " . count($photo_files) . "</p>";
    
    if (!empty($photo_files)) {
        echo "<div style='display: flex; flex-wrap: wrap; gap: 10px;'>";
        foreach ($photo_files as $file) {
            $file_path = $uploads_dir . $file;
            $file_size = filesize($file_path);
            $image_url = "/simfoni/uploads/profile_photos/" . $file;
            
            echo "<div style='border: 1px solid #ccc; padding: 10px; text-align: center;'>";
            echo "<img src='{$image_url}' style='width: 100px; height: 100px; object-fit: cover; border-radius: 50%;' alt='{$file}'><br>";
            echo "<small><strong>{$file}</strong><br>";
            echo number_format($file_size) . " bytes</small>";
            echo "</div>";
        }
        echo "</div>";
    }
}

// Test URL paths
echo "<h3>URL Path Testing:</h3>";
echo "<p><strong>Root URL:</strong> http://localhost:8888/simfoni/</p>";
echo "<p><strong>Profile page URL:</strong> http://localhost:8888/simfoni/?page=profile</p>";
echo "<p><strong>Photo URL pattern:</strong> http://localhost:8888/simfoni/uploads/profile_photos/[filename]</p>";

// Show current session if available
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user_id'])) {
    echo "<h3>Current Session User:</h3>";
    echo "<p><strong>User ID:</strong> {$_SESSION['user_id']}</p>";
    echo "<p><strong>Username:</strong> " . ($_SESSION['username'] ?? 'Not set') . "</p>";
    
    // Get current user's photo
    try {
        $stmt = $db->prepare("SELECT photo_profile FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $current_user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($current_user && $current_user['photo_profile']) {
            $photo_url = "/simfoni/uploads/profile_photos/" . $current_user['photo_profile'];
            echo "<p><strong>Current user photo:</strong> {$current_user['photo_profile']}</p>";
            echo "<p><strong>Photo URL:</strong> <a href='{$photo_url}' target='_blank'>{$photo_url}</a></p>";
            echo "<img src='{$photo_url}' style='width: 100px; height: 100px; object-fit: cover; border-radius: 50%;' alt='Current user photo'>";
        } else {
            echo "<p>Current user has no profile photo</p>";
        }
    } catch (Exception $e) {
        echo "<p style='color: red;'>Error getting current user photo: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<h3>No user logged in</h3>";
    echo "<p>Please login to test profile photo for specific user</p>";
}
?>
