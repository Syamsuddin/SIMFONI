<?php
/**
 * Test Profile Photo Upload Functionality
 * 
 * Test cases:
 * 1. Display current profile photo
 * 2. Upload new photo
 * 3. Validate file upload restrictions
 * 4. Test photo preview
 */

// Simulate user session for testing
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['username'] = 'admin';
$_SESSION['nama_lengkap'] = 'Administrator';
$_SESSION['role_code'] = 1;

// Include config
require_once __DIR__ . '/lib/config.php';

// Use $db for consistency with SIMFONI
$pdo = $db;

// Function to resize image for profile photo (same as in profile.php)
function resizeProfileImage($source_path, $destination_path, $max_width = 300, $max_height = 300, $quality = 85) {
    // Get image info
    $image_info = getimagesize($source_path);
    if (!$image_info) {
        return false;
    }
    
    $width = $image_info[0];
    $height = $image_info[1];
    $type = $image_info[2];
    
    // Skip resize if image is already small enough
    if ($width <= $max_width && $height <= $max_height) {
        return copy($source_path, $destination_path);
    }
    
    // Calculate new dimensions maintaining aspect ratio
    $aspect_ratio = $width / $height;
    if ($width > $height) {
        $new_width = min($max_width, $width);
        $new_height = (int) round($new_width / $aspect_ratio);
    } else {
        $new_height = min($max_height, $height);
        $new_width = (int) round($new_height * $aspect_ratio);
    }
    
    // Ensure dimensions are integers
    $new_width = (int) $new_width;
    $new_height = (int) $new_height;
    
    // Create source image
    switch ($type) {
        case IMAGETYPE_JPEG:
            $source = imagecreatefromjpeg($source_path);
            break;
        case IMAGETYPE_PNG:
            $source = imagecreatefrompng($source_path);
            break;
        case IMAGETYPE_GIF:
            $source = imagecreatefromgif($source_path);
            break;
        default:
            return false;
    }
    
    if (!$source) {
        return false;
    }
    
    // Create new image
    $new_image = imagecreatetruecolor($new_width, $new_height);
    
    // Handle transparency for PNG and GIF
    if ($type == IMAGETYPE_PNG || $type == IMAGETYPE_GIF) {
        imagealphablending($new_image, false);
        imagesavealpha($new_image, true);
        $transparent = imagecolorallocatealpha($new_image, 255, 255, 255, 127);
        imagefill($new_image, 0, 0, $transparent);
    }
    
    // Resize image
    imagecopyresampled($new_image, $source, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
    
    // Save resized image
    $result = false;
    switch ($type) {
        case IMAGETYPE_JPEG:
            $result = imagejpeg($new_image, $destination_path, $quality);
            break;
        case IMAGETYPE_PNG:
            $result = imagepng($new_image, $destination_path, 9);
            break;
        case IMAGETYPE_GIF:
            $result = imagegif($new_image, $destination_path);
            break;
    }
    
    // Clean up
    imagedestroy($source);
    imagedestroy($new_image);
    
    return $result;
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Profile Photo Upload</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .profile-photo-container {
            position: relative;
        }
        .profile-photo {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #e9ecef;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .profile-photo-placeholder {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6c757d, #495057);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            border: 3px solid #e9ecef;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .test-card {
            border-left: 4px solid #007bff;
        }
        .test-success {
            border-left-color: #28a745;
        }
        .test-error {
            border-left-color: #dc3545;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <h2 class="mb-4"><i class="bi bi-camera"></i> Test Profile Photo Upload</h2>
                
                <!-- Current Photo Display Test -->
                <div class="card test-card mb-4">
                    <div class="card-header">
                        <h5><i class="bi bi-image"></i> Test 1: Current Photo Display</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        try {
                            $stmt = $pdo->prepare("SELECT photo_profile FROM users WHERE user_id = ?");
                            $stmt->execute([$_SESSION['user_id']]);
                            $user = $stmt->fetch(PDO::FETCH_ASSOC);
                            
                            if ($user) {
                                echo '<div class="alert alert-success">✓ Database connection successful</div>';
                                echo '<p><strong>Current photo_profile value:</strong> ' . 
                                     ($user['photo_profile'] ? htmlspecialchars($user['photo_profile']) : 'NULL') . '</p>';
                                
                                echo '<div class="profile-photo-container d-inline-block">';
                                if ($user['photo_profile'] && file_exists(__DIR__ . '/uploads/profile_photos/' . $user['photo_profile'])) {
                                    echo '<img src="uploads/profile_photos/' . htmlspecialchars($user['photo_profile']) . '" 
                                            class="profile-photo" alt="Profile Photo">';
                                } else {
                                    echo '<div class="profile-photo-placeholder">' . strtoupper(substr($_SESSION['nama_lengkap'], 0, 1)) . '</div>';
                                }
                                echo '</div>';
                            }
                        } catch (Exception $e) {
                            echo '<div class="alert alert-danger">✗ Database error: ' . htmlspecialchars($e->getMessage()) . '</div>';
                        }
                        ?>
                    </div>
                </div>
                
                <!-- File Upload Test Form -->
                <div class="card test-card mb-4">
                    <div class="card-header">
                        <h5><i class="bi bi-upload"></i> Test 2: Photo Upload</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="photo_profile" class="form-label">Upload Photo Profile</label>
                                <input type="file" class="form-control" id="photo_profile" name="photo_profile" 
                                       accept="image/jpeg,image/jpg,image/png,image/gif">
                                <div class="form-text">Format: JPEG, PNG, GIF. Maksimal 2MB.</div>
                            </div>
                            <button type="submit" name="test_upload" class="btn btn-primary">
                                <i class="bi bi-upload"></i> Test Upload
                            </button>
                        </form>
                        
                        <?php
                        if (isset($_POST['test_upload'])) {
                            echo '<hr><h6>Upload Test Results:</h6>';
                            
                            if (isset($_FILES['photo_profile']) && $_FILES['photo_profile']['error'] === UPLOAD_ERR_OK) {
                                $file = $_FILES['photo_profile'];
                                
                                echo '<div class="alert alert-info">';
                                echo '<strong>File Info:</strong><br>';
                                echo 'Name: ' . htmlspecialchars($file['name']) . '<br>';
                                echo 'Size: ' . number_format($file['size'] / 1024, 2) . ' KB<br>';
                                echo 'Type: ' . htmlspecialchars($file['type']) . '<br>';
                                echo 'Temp file: ' . htmlspecialchars($file['tmp_name']);
                                echo '</div>';
                                
                                // Validation tests
                                $errors = [];
                                
                                // Size validation
                                if ($file['size'] > 2 * 1024 * 1024) {
                                    $errors[] = 'File size exceeds 2MB limit';
                                }
                                
                                // Type validation
                                $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                                if (!in_array($file['type'], $allowed_types)) {
                                    $errors[] = 'File type not allowed';
                                }
                                
                                // Extension validation
                                $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                                $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
                                if (!in_array($file_extension, $allowed_extensions)) {
                                    $errors[] = 'File extension not allowed';
                                }
                                
                                if (empty($errors)) {
                                    echo '<div class="alert alert-success">✓ All validations passed</div>';
                                    
                                    // Try to save file with resize
                                    $new_filename = 'profile_' . $_SESSION['user_id'] . '_' . time() . '.' . $file_extension;
                                    $upload_path = __DIR__ . '/uploads/profile_photos/' . $new_filename;
                                    $temp_path = __DIR__ . '/uploads/profile_photos/temp_' . $new_filename;
                                    
                                    if (move_uploaded_file($file['tmp_name'], $temp_path)) {
                                        // Resize image and save to final location
                                        if (resizeProfileImage($temp_path, $upload_path, 300, 300, 85)) {
                                            // Remove temporary file
                                            unlink($temp_path);
                                            
                                            echo '<div class="alert alert-success">✓ File uploaded and resized successfully: ' . htmlspecialchars($new_filename) . '</div>';
                                            
                                            // Show file size comparison
                                            $file_size_kb = round(filesize($upload_path) / 1024, 2);
                                            $original_size_kb = round($file['size'] / 1024, 2);
                                            echo '<div class="alert alert-info">📊 Size: ' . $original_size_kb . 'KB → ' . $file_size_kb . 'KB (optimized)</div>';
                                        
                                            // Update database
                                            try {
                                                $stmt = $pdo->prepare("UPDATE users SET photo_profile = ? WHERE user_id = ?");
                                                if ($stmt->execute([$new_filename, $_SESSION['user_id']])) {
                                                    echo '<div class="alert alert-success">✓ Database updated successfully</div>';
                                                    echo '<script>setTimeout(function(){ window.location.reload(); }, 2000);</script>';
                                                } else {
                                                    echo '<div class="alert alert-warning">⚠ File uploaded but database update failed</div>';
                                                }
                                            } catch (Exception $e) {
                                                echo '<div class="alert alert-danger">✗ Database error: ' . htmlspecialchars($e->getMessage()) . '</div>';
                                            }
                                        } else {
                                            // Remove temporary file if resize failed
                                            unlink($temp_path);
                                            echo '<div class="alert alert-danger">✗ Failed to process image</div>';
                                        }
                                    } else {
                                        echo '<div class="alert alert-danger">✗ Failed to upload file</div>';
                                    }
                                } else {
                                    echo '<div class="alert alert-danger">';
                                    echo '<strong>Validation Errors:</strong><br>';
                                    foreach ($errors as $error) {
                                        echo '✗ ' . htmlspecialchars($error) . '<br>';
                                    }
                                    echo '</div>';
                                }
                            } else {
                                $error_messages = [
                                    UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize',
                                    UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE',
                                    UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
                                    UPLOAD_ERR_NO_FILE => 'No file was uploaded',
                                    UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
                                    UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
                                    UPLOAD_ERR_EXTENSION => 'File upload stopped by extension'
                                ];
                                
                                $error_code = $_FILES['photo_profile']['error'] ?? UPLOAD_ERR_NO_FILE;
                                $error_message = $error_messages[$error_code] ?? 'Unknown upload error';
                                echo '<div class="alert alert-danger">✗ Upload Error: ' . $error_message . '</div>';
                            }
                        }
                        ?>
                    </div>
                </div>
                
                <!-- Directory Permissions Test -->
                <div class="card test-card mb-4">
                    <div class="card-header">
                        <h5><i class="bi bi-folder"></i> Test 3: Directory Permissions</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        $upload_dir = __DIR__ . '/uploads/profile_photos';
                        
                        if (is_dir($upload_dir)) {
                            echo '<div class="alert alert-success">✓ Upload directory exists</div>';
                            
                            if (is_writable($upload_dir)) {
                                echo '<div class="alert alert-success">✓ Directory is writable</div>';
                            } else {
                                echo '<div class="alert alert-danger">✗ Directory is not writable</div>';
                            }
                            
                            $perms = fileperms($upload_dir);
                            $perms_octal = sprintf('%o', $perms);
                            echo '<p><strong>Directory permissions:</strong> ' . $perms_octal . '</p>';
                            
                            // List files in directory
                            $files = scandir($upload_dir);
                            $files = array_filter($files, function($file) {
                                return $file !== '.' && $file !== '..';
                            });
                            
                            if (empty($files)) {
                                echo '<p><strong>Files in directory:</strong> None</p>';
                            } else {
                                echo '<p><strong>Files in directory:</strong></p>';
                                echo '<ul>';
                                foreach ($files as $file) {
                                    $file_path = $upload_dir . '/' . $file;
                                    $file_size = filesize($file_path);
                                    echo '<li>' . htmlspecialchars($file) . ' (' . number_format($file_size / 1024, 2) . ' KB)</li>';
                                }
                                echo '</ul>';
                            }
                        } else {
                            echo '<div class="alert alert-danger">✗ Upload directory does not exist</div>';
                        }
                        ?>
                    </div>
                </div>
                
                <!-- JavaScript Test -->
                <div class="card test-card mb-4">
                    <div class="card-header">
                        <h5><i class="bi bi-code"></i> Test 4: JavaScript Preview</h5>
                    </div>
                    <div class="card-body">
                        <p>Select an image file to test the preview functionality:</p>
                        <input type="file" id="preview_test" accept="image/*" class="form-control mb-3">
                        <div id="preview_container" class="text-center">
                            <div class="profile-photo-placeholder" id="preview_placeholder">P</div>
                        </div>
                        <div id="preview_log" class="mt-3"></div>
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <a href="page/auth/profile.php" class="btn btn-primary">
                        <i class="bi bi-person"></i> Go to Actual Profile Page
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        document.getElementById('preview_test').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const placeholder = document.getElementById('preview_placeholder');
            const log = document.getElementById('preview_log');
            
            // Clear previous log
            log.innerHTML = '';
            
            if (file) {
                log.innerHTML += '<div class="alert alert-info">File selected: ' + file.name + '</div>';
                
                // Validation
                if (file.size > 2 * 1024 * 1024) {
                    log.innerHTML += '<div class="alert alert-danger">✗ File size exceeds 2MB</div>';
                    return;
                }
                
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                if (!allowedTypes.includes(file.type)) {
                    log.innerHTML += '<div class="alert alert-danger">✗ File type not allowed: ' + file.type + '</div>';
                    return;
                }
                
                log.innerHTML += '<div class="alert alert-success">✓ File validation passed</div>';
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    log.innerHTML += '<div class="alert alert-success">✓ File read successfully</div>';
                    
                    // Replace placeholder with image
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'profile-photo';
                    img.alt = 'Preview';
                    placeholder.parentNode.replaceChild(img, placeholder);
                };
                reader.onerror = function(e) {
                    log.innerHTML += '<div class="alert alert-danger">✗ Error reading file</div>';
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>
