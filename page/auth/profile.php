<?php
/**
 * SIMFONI - profile.php
 * 
 * Authentication module - profile.
 * 
 * @filename    profile.php
 * @description Authentication module - profile
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

// Variables $db, $auth, $is_authenticated sudah tersedia dari header.php jika melalui routing
// Jika akses langsung, perlu include manual
require_once __DIR__ . '/../../lib/user_photo_helper.php';

if (!isset($db)) {
    require_once __DIR__ . '/../../lib/config.php';
    require_once __DIR__ . '/../../lib/role_auth.php';
    
    // Initialize auth instance if database is available
    $auth = null;
    if (isset($db) && $db !== null) {
        try {
            $auth = new RoleBasedAuth($db);
        } catch (Exception $e) {
            error_log("Auth initialization error: " . $e->getMessage());
        }
    }
}

// Function to resize image for profile photo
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

// Require authentication
$user_context = null;
$user_id = null;

if ($auth) {
    $auth->requireAuth();
    $user_context = $auth->getCurrentUserContext();
    $user_id = $_SESSION['user_id'] ?? null;
} else {
    // If no auth available, redirect to login
    header('Location: ?page=login&error=database_unavailable');
    exit;
}

// Get detailed user information
$user_details = null;
$error_message = '';
if ($db && $user_id) {
    try {
        $stmt = $db->prepare("
            SELECT u.*, 
                   DATE_FORMAT(u.created_at, '%d/%m/%Y %H:%i') as created_formatted,
                   DATE_FORMAT(u.updated_at, '%d/%m/%Y %H:%i') as updated_formatted
            FROM users u 
            WHERE u.id = ?
        ");
        $stmt->execute([$user_id]);
        $user_details = $stmt->fetch();
    } catch (Exception $e) {
        $error_message = "Error loading user details: " . $e->getMessage();
    }
}

// Handle profile update form submission
$update_success = '';
$update_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_profile') {
    $new_username = trim($_POST['username'] ?? '');
    $new_nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
    $new_photo_path = null;
    
    // Handle photo upload
    if (isset($_FILES['photo_profile']) && $_FILES['photo_profile']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = __DIR__ . '/../../uploads/profile_photos/';
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $max_size = 2 * 1024 * 1024; // 2MB
        
        $file_info = $_FILES['photo_profile'];
        $file_type = $file_info['type'];
        $file_size = $file_info['size'];
        $file_tmp = $file_info['tmp_name'];
        
        // Validation
        if (!in_array($file_type, $allowed_types)) {
            $update_error = "Format file tidak didukung. Gunakan JPEG, PNG, atau GIF.";
        } elseif ($file_size > $max_size) {
            $update_error = "Ukuran file terlalu besar. Maksimal 2MB.";
        } else {
            // Generate unique filename
            $file_extension = pathinfo($file_info['name'], PATHINFO_EXTENSION);
            $new_filename = 'profile_' . $user_id . '_' . time() . '.' . $file_extension;
            $target_path = $upload_dir . $new_filename;
            
            // Create directory if not exists
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            // Move uploaded file to temporary location first
            $temp_path = $upload_dir . 'temp_' . $new_filename;
            if (move_uploaded_file($file_tmp, $temp_path)) {
                // Resize image and save to final location
                if (resizeProfileImage($temp_path, $target_path, 300, 300, 85)) {
                    // Remove temporary file
                    unlink($temp_path);
                    
                    $new_photo_path = $new_filename; // Store only filename in database
                    
                    // Remove old photo if exists
                    if (!empty($user_details['photo_profile'])) {
                        $old_photo_path = __DIR__ . '/../../uploads/profile_photos/' . $user_details['photo_profile'];
                        if (file_exists($old_photo_path)) {
                            unlink($old_photo_path);
                        }
                    }
                } else {
                    // Remove temporary file if resize failed
                    unlink($temp_path);
                    $update_error = "Gagal memproses foto profil.";
                }
            } else {
                $update_error = "Gagal mengupload foto profil.";
            }
        }
    }
    
    // Validation for other fields
    if (empty($update_error)) {
        if (empty($new_username)) {
            $update_error = "Username tidak boleh kosong";
        } elseif (empty($new_nama_lengkap)) {
            $update_error = "Nama lengkap tidak boleh kosong";
        } elseif (strlen($new_username) < 3) {
            $update_error = "Username minimal 3 karakter";
        } elseif (strlen($new_nama_lengkap) < 3) {
            $update_error = "Nama lengkap minimal 3 karakter";
        } else {
            // Check if username already exists (excluding current user)
            try {
                $stmt = $db->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
                $stmt->execute([$new_username, $user_id]);
                if ($stmt->fetch()) {
                    $update_error = "Username sudah digunakan oleh user lain";
                } else {
                    // Update user profile
                    if ($new_photo_path) {
                        $stmt = $db->prepare("UPDATE users SET username = ?, nama_lengkap = ?, photo_profile = ?, updated_at = NOW() WHERE id = ?");
                        $success = $stmt->execute([$new_username, $new_nama_lengkap, $new_photo_path, $user_id]);
                    } else {
                        $stmt = $db->prepare("UPDATE users SET username = ?, nama_lengkap = ?, updated_at = NOW() WHERE id = ?");
                        $success = $stmt->execute([$new_username, $new_nama_lengkap, $user_id]);
                    }
                    
                    if ($success) {
                        $update_success = "Profil berhasil diperbarui";
                        
                        // Update session data
                        $_SESSION['username'] = $new_username;
                        $_SESSION['nama_lengkap'] = $new_nama_lengkap;
                        
                        // Refresh user details
                        $stmt = $db->prepare("
                            SELECT u.*, 
                                   DATE_FORMAT(u.created_at, '%d/%m/%Y %H:%i') as created_formatted,
                                   DATE_FORMAT(u.updated_at, '%d/%m/%Y %H:%i') as updated_formatted
                            FROM users u 
                            WHERE u.id = ?
                        ");
                        $stmt->execute([$user_id]);
                        $user_details = $stmt->fetch();
                        
                        // Refresh user context
                        if ($auth) {
                            $user_context = $auth->getCurrentUserContext();
                        }
                    } else {
                        $update_error = "Gagal memperbarui profil";
                    }
                }
            } catch (Exception $e) {
                $update_error = "Error: " . $e->getMessage();
            }
        }
    }
}

// Get user roles detail using the new view system
$user_roles = [];
$roles_error = '';
if ($db && $user_id) {
    try {
        // Use the new v_user_context_resolution view instead of deprecated tables
        $stmt = $db->prepare("
            SELECT 
                primary_role as role_code,
                uk_nama_opd, nama_unit_kearsipan, unit_kearsipan_id,
                up_nama_opd, nama_unit_pengolah, unit_pengolah_id,
                auditor_opd_names, auditor_opd_ids,
                username, nama_lengkap
            FROM v_user_context_resolution 
            WHERE user_id = ?
        ");
        $stmt->execute([$user_id]);
        $context = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($context) {
            // Create role description based on role_code
            $role_descriptions = [
                'ADMIN' => 'Administrator',
                'PJ_UK' => 'Penanggung Jawab Unit Kearsipan',
                'PJ_UP' => 'Penanggung Jawab Unit Pengolah',
                'AUDITOR' => 'Auditor'
            ];
            
            // Create a single role entry based on the user's primary role
            $role_entry = [
                'source_table' => 'v_user_context_resolution',
                'role_code' => $context['role_code'] ?? '',
                'role_description' => $role_descriptions[$context['role_code']] ?? ($context['role_code'] ?? 'Unknown'),
                'entity_type' => 'opd',
                'is_active' => 1,
                'assigned_at' => date('Y-m-d H:i:s'),
                'uk_count' => null,
                'up_count' => null
            ];
            
            // Add role-specific information
            switch ($context['role_code'] ?? '') {
                case 'PJ_UK':
                    $role_entry['nama_opd'] = $context['uk_nama_opd'] ?? '';
                    $role_entry['nama_unit_kearsipan'] = $context['nama_unit_kearsipan'] ?? '';
                    $role_entry['entity_id'] = $context['unit_kearsipan_id'] ?? null;
                    break;
                    
                case 'PJ_UP':
                    $role_entry['nama_opd'] = $context['up_nama_opd'] ?? '';
                    $role_entry['nama_unit_pengolah'] = $context['nama_unit_pengolah'] ?? '';
                    $role_entry['entity_id'] = $context['unit_pengolah_id'] ?? null;
                    break;
                    
                case 'AUDITOR':
                    $role_entry['assigned_opd_names'] = $context['auditor_opd_names'] ?? '';
                    $role_entry['assigned_opd_ids'] = $context['auditor_opd_ids'] ?? '';
                    $role_entry['assignment_summary'] = 'Multiple OPD assignments';
                    // For display purposes, use the assigned OPD names as nama_opd
                    $role_entry['nama_opd'] = $context['auditor_opd_names'] ?? 'No OPD assigned';
                    
                    // Get additional auditor assignment details
                    if ($db && $user_id) {
                        try {
                            $tahun_aktif_stmt = $db->prepare("SELECT id FROM tahun WHERE aktif = 1 LIMIT 1");
                            $tahun_aktif_stmt->execute();
                            $tahun_aktif = $tahun_aktif_stmt->fetch(PDO::FETCH_ASSOC);
                            $tahun_id = $tahun_aktif ? $tahun_aktif['id'] : null;
                            
                            if ($tahun_id) {
                                $audit_stmt = $db->prepare("
                                    SELECT COUNT(DISTINCT opd_id) as opd_count,
                                           GROUP_CONCAT(DISTINCT o.nama_opd ORDER BY o.id SEPARATOR ', ') as opd_names
                                    FROM user_opd_assignments uoa
                                    JOIN opd o ON o.id = uoa.opd_id
                                    WHERE uoa.user_id = ? AND uoa.role_in_opd = 'auditor' AND uoa.tahun_id = ?
                                ");
                                $audit_stmt->execute([$user_id, $tahun_id]);
                                $audit_data = $audit_stmt->fetch(PDO::FETCH_ASSOC);
                                
                                if ($audit_data && $audit_data['opd_count'] > 0) {
                                    $role_entry['assigned_opd_names'] = $audit_data['opd_names'];
                                    $role_entry['nama_opd'] = $audit_data['opd_names'];
                                    $role_entry['opd_count'] = $audit_data['opd_count'];
                                }
                            }
                        } catch (Exception $e) {
                            error_log("Error getting auditor assignments: " . $e->getMessage());
                        }
                    }
                    break;
                    
                default:
                    // Admin or other roles
                    $role_entry['nama_opd'] = 'System Wide Access';
                    break;
            }
            
            $user_roles[] = $role_entry;
        }
        
    } catch (Exception $e) {
        $roles_error = $e->getMessage();
    }
}

// Get recent login history
$login_history = [];
$history_error = '';
if ($db && $user_id) {
    try {
        $stmt = $db->prepare("
            SELECT event_type, event_details, ip_address, user_agent, created_at,
                   DATE_FORMAT(created_at, '%d/%m/%Y %H:%i:%s') as formatted_time
            FROM security_logs 
            WHERE user_id = ? AND event_type IN ('login_success', 'logout', 'context_switch')
            ORDER BY created_at DESC 
            LIMIT 10
        ");
        $stmt->execute([$user_id]);
        $login_history = $stmt->fetchAll();
    } catch (Exception $e) {
        $history_error = $e->getMessage();
    }
}

// Page title
$page_title = "Profil Pengguna";
?>

<!-- Profile Page Styling -->
<style>
/* Container Background */
.container-fluid.profile-page {
    background: #f8f9fa;
    min-height: calc(100vh - 120px);
    padding-top: 2rem;
    padding-bottom: 2rem;
}

/* Profile Header */
.profile-header {
    background: linear-gradient(135deg, #4285f4 0%, #34a853 50%, #1e88e5 100%);
    color: white;
    padding: 2rem 0;
    border-radius: 15px;
    margin-bottom: 2rem;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(66, 133, 244, 0.3);
}

.profile-header::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -10%;
    width: 100px;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    transform: rotate(15deg);
    animation: shimmer 3s ease-in-out infinite alternate;
}

@keyframes shimmer {
    0% { opacity: 0.5; transform: rotate(15deg) translateX(-20px); }
    100% { opacity: 0.8; transform: rotate(15deg) translateX(20px); }
}

/* Card Styling */
.card {
    border: none;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    background: linear-gradient(145deg, #ffffff 0%, #f8f9ff 100%);
    position: relative;
}

.card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #4285f4, #34a853, #ea4335, #fbbc04);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}

.card:hover::before {
    opacity: 1;
}

/* Profile Card Special Styling */
.profile-card .card-body {
    background: linear-gradient(145deg, #ffffff 0%, #e3f2fd 30%, #f3e5f5 100%);
    text-align: center;
    position: relative;
    overflow: hidden;
    padding: 2rem 1.5rem;
}

.profile-card .card-body::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(66,133,244,0.05) 0%, transparent 70%);
    animation: rotate 20s linear infinite;
}

@keyframes rotate {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

/* Profile Photo & Avatar */
.profile-avatar {
    width: 120px;
    height: 120px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    color: white;
    font-size: 3rem;
    font-weight: bold;
    margin: 0 auto;
    border: 4px solid rgba(255,255,255,0.9);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
    transition: all 0.3s ease;
    position: relative;
    z-index: 2;
    overflow: hidden;
}

.profile-avatar::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
    transform: rotate(0deg);
    transition: transform 0.6s;
}

.profile-avatar:hover::before {
    transform: rotate(180deg);
}

.profile-avatar:hover {
    transform: scale(1.05);
    box-shadow: 0 12px 35px rgba(102, 126, 234, 0.4);
    background: linear-gradient(135deg, #5a6fd8 0%, #6a4c93 100%);
}

.profile-photo-container {
    position: relative;
    display: inline-block;
    z-index: 2;
}

.profile-photo {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid rgba(255,255,255,0.9);
    box-shadow: 0 8px 25px rgba(66, 133, 244, 0.3);
    transition: all 0.3s ease;
}

.profile-photo:hover {
    transform: scale(1.05);
    box-shadow: 0 12px 35px rgba(66, 133, 244, 0.4);
    border-color: #4285f4;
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

/* Role Badge */
.role-badge {
    background: linear-gradient(135deg, #4285f4 0%, #34a853 100%) !important;
    border: none !important;
    font-size: 0.9rem;
    padding: 0.6rem 1.2rem;
    border-radius: 25px;
    font-weight: 600;
    box-shadow: 0 4px 15px rgba(66, 133, 244, 0.3);
    transition: all 0.3s ease;
    color: white !important;
    position: relative;
    z-index: 2;
}

.role-badge:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(66, 133, 244, 0.4);
}

/* Info Card Header */
.info-card .card-header {
    background: linear-gradient(135deg, #d1ecf1 0%, #b8daff 100%);
    color: #2c3e50;
    font-weight: 600;
    border: none;
    position: relative;
    overflow: hidden;
}

.info-card .card-header::before {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 2px;
    background: linear-gradient(90deg, #4285f4, #34a853);
}

/* List Items */
.info-card .list-group-item {
    border: none;
    background: rgba(255, 255, 255, 0.7);
    margin-bottom: 0.5rem;
    border-radius: 8px;
    transition: all 0.3s ease;
    border-left: 3px solid #e9ecef;
    padding: 0.75rem 1rem;
}

.info-card .list-group-item:hover {
    background: rgba(66, 133, 244, 0.05);
    border-left-color: #4285f4;
    transform: translateX(5px);
}

.role-badge:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(66, 133, 244, 0.4);
}

/* Buttons */
.btn {
    border-radius: 10px;
    font-weight: 500;
    transition: all 0.3s ease;
    border: none;
    position: relative;
    overflow: hidden;
}

.btn::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    transition: width 0.6s, height 0.6s;
    transform: translate(-50%, -50%);
}

.btn:active::before {
    width: 300px;
    height: 300px;
}

/* Remove custom button styling - use Bootstrap defaults */

.btn-outline-secondary {
    background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
    color: white;
    border: none;
    box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
}

.btn-outline-secondary:hover {
    background: linear-gradient(135deg, #5a6268 0%, #3d4043 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(108, 117, 125, 0.4);
    color: white;
}

.btn-outline-primary {
    background: linear-gradient(135deg, #4285f4 0%, #1e88e5 100%);
    color: white;
    border: none;
    box-shadow: 0 4px 15px rgba(66, 133, 244, 0.3);
}

.btn-outline-primary:hover {
    background: linear-gradient(135deg, #3367d6 0%, #1976d2 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(66, 133, 244, 0.4);
    color: white;
}

.btn-primary {
    background: linear-gradient(135deg, #4285f4 0%, #34a853 100%);
    border: none;
    box-shadow: 0 4px 15px rgba(66, 133, 244, 0.3);
}

.btn-primary:hover {
    background: linear-gradient(135deg, #3367d6 0%, #2d8a47 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(66, 133, 244, 0.4);
}

/* List Items */
.info-card .list-group-item {
    border: none;
    background: rgba(255, 255, 255, 0.7);
    margin-bottom: 0.5rem;
    border-radius: 8px;
    transition: all 0.3s ease;
    border-left: 3px solid #e9ecef;
    padding: 0.75rem 1rem;
}

.info-card .list-group-item:hover {
    background: rgba(66, 133, 244, 0.05);
    border-left-color: #4285f4;
    transform: translateX(5px);
}

.info-card .list-group-item:last-child {
    border-bottom: none;
    margin-bottom: 0;
}

/* Activity Items */
.activity-item {
    border-left: 3px solid #4285f4;
    padding-left: 1rem;
    margin-bottom: 1rem;
    background: linear-gradient(90deg, rgba(66, 133, 244, 0.05) 0%, transparent 100%);
    border-radius: 0 8px 8px 0;
    transition: all 0.3s ease;
    padding: 0.75rem 0 0.75rem 1rem;
}

.activity-item:hover {
    border-left-color: #34a853;
    background: linear-gradient(90deg, rgba(52, 168, 83, 0.1) 0%, transparent 100%);
    transform: translateX(5px);
}

.activity-item.logout {
    border-left-color: #ea4335;
    background: linear-gradient(90deg, rgba(234, 67, 53, 0.05) 0%, transparent 100%);
}

.activity-item.context_switch {
    border-left-color: #fbbc04;
    background: linear-gradient(90deg, rgba(251, 188, 4, 0.05) 0%, transparent 100%);
}

/* Text Styling */
.card-title {
    color: #2c3e50;
    font-weight: 600;
    position: relative;
    z-index: 2;
}

.text-muted {
    color: #6c757d !important;
    position: relative;
    z-index: 2;
}

/* Alert Styling */
.alert {
    border: none;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    border-left: 4px solid;
}

.alert-success {
    background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
    border-left-color: #28a745;
}

.alert-danger {
    background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
    border-left-color: #dc3545;
}

.alert-info {
    background: linear-gradient(135deg, #d1ecf1 0%, #b8daff 100%);
    border-left-color: #17a2b8;
}

/* Modal Enhancements */
.modal-content {
    border: none;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
}

.modal-header {
    background: linear-gradient(135deg, #4285f4 0%, #34a853 100%);
    color: white;
    border: none;
    position: relative;
}

.modal-header::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 2px;
    background: linear-gradient(90deg, #ea4335, #fbbc04, #34a853, #4285f4);
}

.modal-body {
    background: linear-gradient(145deg, #ffffff 0%, #f8f9ff 100%);
}

/* Responsive Design */
@media (max-width: 768px) {
    .container-fluid.profile-page {
        padding-top: 1rem;
        padding-bottom: 1rem;
    }
    
    .card {
        margin-bottom: 1rem;
    }
    
    .profile-photo, .profile-avatar {
        width: 100px;
        height: 100px;
    }
    
    .profile-avatar {
        font-size: 2.5rem;
    }
    
    .profile-header {
        padding: 1.5rem 0;
        margin-bottom: 1rem;
    }
}
</style>

<?php
// Get current user's profile photo for use in both Profile Card and Modal
$current_photo = null;
try {
    if (isset($db) && $db !== null && isset($user_id) && $user_id !== null) {
        $stmt = $db->prepare("SELECT photo_profile FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $current_photo = $result['photo_profile'] ?? null;
    }
} catch (Exception $e) {
    // Continue without photo
    error_log("Error fetching profile photo: " . $e->getMessage());
}
?>

<div class="container-fluid profile-page px-4 pt-4">
    <!-- Profile Header -->
    <div class="profile-header text-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <h2 class="mb-2">
                        <i class="material-icons align-middle me-2" style="font-size: 2rem;">account_circle</i>
                        Profil Pengguna
                    </h2>
                    <p class="mb-0">
                        Kelola informasi akun dan pengaturan profil Anda di SIMFONI
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Error/Success Messages -->
    <?php if ($error_message): ?>
        <div class="alert alert-danger" role="alert">
            <i class="material-icons align-middle">error</i>
            <?= htmlspecialchars($error_message) ?>
        </div>
    <?php endif; ?>
    
    <?php if ($update_success): ?>
        <div class="alert alert-success" role="alert">
            <i class="material-icons align-middle">check_circle</i>
            <?= htmlspecialchars($update_success) ?>
        </div>
    <?php endif; ?>
    
    <?php if ($update_error): ?>
        <div class="alert alert-danger" role="alert">
            <i class="material-icons align-middle">error</i>
            <?= htmlspecialchars($update_error) ?>
        </div>
    <?php endif; ?>

        <div class="row">
            <!-- Profile Card -->
            <div class="col-lg-4 mb-4">
                <div class="card profile-card">
                    <div class="card-body text-center">
                        <?php if ($user_context): ?>
                            <div class="profile-photo-container mb-3">
                                <?php if ($current_photo && file_exists(__DIR__ . '/../../uploads/profile_photos/' . $current_photo)): ?>
                                    <img src="/simfoni/uploads/profile_photos/<?= htmlspecialchars($current_photo) ?>" 
                                         class="profile-photo" 
                                         alt="Profile Photo">
                                <?php else: ?>
                                    <div class="profile-avatar">
                                        <?= strtoupper(substr($user_context['nama_lengkap'], 0, 2)) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <h4 class="card-title"><?= htmlspecialchars($user_context['nama_lengkap']) ?></h4>
                            <p class="text-muted">@<?= htmlspecialchars($user_context['username']) ?></p>
                            
                            <div class="mb-3">
                                <span class="badge bg-primary role-badge">
                                    <i class="material-icons" style="font-size: 1rem; vertical-align: middle;">
                                        <?php
                                        switch($user_context['role']) {
                                            case 'ADMIN': echo 'admin_panel_settings'; break;
                                            case 'PJ_UK': echo 'folder_special'; break;
                                            case 'PJ_UP': echo 'assignment'; break;
                                            case 'AUDITOR': echo 'fact_check'; break;
                                            default: echo 'person'; break;
                                        }
                                        ?>
                                    </i>
                                    <?= htmlspecialchars($user_context['role']) ?>
                                </span>
                            </div>

                            <?php if (isset($user_context['scoped_data']['nama_opd'])): ?>
                                <p class="text-muted">
                                    <i class="material-icons align-middle">business</i>
                                    <?= htmlspecialchars($user_context['scoped_data']['nama_opd']) ?>
                                </p>
                            <?php endif; ?>

                            <div class="d-grid gap-2">
                                <button type="button" class="btn btn-outline-secondary mb-2" data-bs-toggle="modal" data-bs-target="#photoUploadModal">
                                    <i class="material-icons">photo_camera</i>
                                    Ganti Foto Profil
                                </button>
                                <a href="?page=chpwdmnu" class="btn btn-outline-primary">
                                    <i class="material-icons">lock</i>
                                    Ubah Password
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <i class="material-icons align-middle">warning</i>
                                Data user tidak tersedia.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- User Information -->
            <div class="col-lg-8 mb-4">
                <div class="card info-card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="material-icons align-middle">info</i>
                            Informasi Akun
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if ($user_details): ?>
                            <!-- Edit Profile Form -->
                            <form method="POST" action="" enctype="multipart/form-data" class="mb-4">
                                <input type="hidden" name="action" value="update_profile">
                                
                                <!-- Profile Photo Section -->
                                <div class="row mb-4">
                                    <div class="col-12">
                                        <label class="form-label">
                                            <strong><i class="material-icons align-middle" style="font-size: 1rem;">photo_camera</i> Foto Profil</strong>
                                        </label>
                                        <div class="d-flex align-items-center">
                                            <div class="profile-photo-container me-3">
                                                <?php if (!empty($user_details['photo_profile']) && file_exists(__DIR__ . '/../../uploads/profile_photos/' . $user_details['photo_profile'])): ?>
                                                    <img src="uploads/profile_photos/<?= htmlspecialchars($user_details['photo_profile']) ?>?v=<?= time() ?>" 
                                                         alt="Profile Photo" 
                                                         class="profile-photo"
                                                         id="current-photo">
                                                <?php else: ?>
                                                    <div class="profile-photo-placeholder" id="current-photo">
                                                        <i class="material-icons">person</i>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="flex-grow-1">
                                                <input type="file" 
                                                       class="form-control" 
                                                       id="photo_profile" 
                                                       name="photo_profile" 
                                                       accept="image/jpeg,image/png,image/gif"
                                                       onchange="previewPhoto(this)">
                                                <div class="form-text">Format: JPEG, PNG, GIF. Maksimal 2MB.</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="username" class="form-label">
                                            <strong><i class="material-icons align-middle" style="font-size: 1rem;">person</i> Username</strong>
                                        </label>
                                        <input type="text" 
                                               class="form-control" 
                                               id="username" 
                                               name="username" 
                                               value="<?= htmlspecialchars($user_details['username']) ?>"
                                               required
                                               minlength="3"
                                               maxlength="50"
                                               pattern="[a-zA-Z0-9_]+"
                                               title="Username hanya boleh mengandung huruf, angka, dan underscore">
                                        <div class="form-text">Minimal 3 karakter, hanya huruf, angka, dan underscore</div>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="nama_lengkap" class="form-label">
                                            <strong><i class="material-icons align-middle" style="font-size: 1rem;">badge</i> Nama Lengkap</strong>
                                        </label>
                                        <input type="text" 
                                               class="form-control" 
                                               id="nama_lengkap" 
                                               name="nama_lengkap" 
                                               value="<?= htmlspecialchars($user_details['nama_lengkap']) ?>"
                                               required
                                               minlength="3"
                                               maxlength="100">
                                        <div class="form-text">Minimal 3 karakter</div>
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-center">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="material-icons align-middle">save</i>
                                        Simpan Perubahan
                                    </button>
                                    
                                    <button type="button" class="btn btn-outline-secondary" onclick="resetForm()">
                                        <i class="material-icons align-middle">refresh</i>
                                        Reset
                                    </button>
                                </div>
                            </form>
                            
                            <hr>
                            
                            <!-- Read-only Information -->
                            <h6 class="mb-3">Informasi Sistem</h6>
                            <div class="list-group list-group-flush">
                                <div class="list-group-item d-flex justify-content-between">
                                    <strong>Status:</strong>
                                    <span class="badge bg-<?= $user_details['status'] === 'aktif' ? 'success' : 'secondary' ?>">
                                        <?= htmlspecialchars($user_details['status']) ?>
                                    </span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between">
                                    <strong>Dibuat:</strong>
                                    <span><?= htmlspecialchars($user_details['created_formatted'] ?: 'N/A') ?></span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between">
                                    <strong>Terakhir Update:</strong>
                                    <span><?= htmlspecialchars($user_details['updated_formatted'] ?: 'N/A') ?></span>
                                </div>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">Data user tidak dapat dimuat.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- User Roles -->
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="material-icons align-middle">assignment_ind</i>
                            Role & Assignment
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($user_roles)): ?>
                            <?php foreach ($user_roles as $role): ?>
                                <div class="border rounded p-3 mb-3">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div class="flex-grow-1">
                                            <!-- Baris 1: Role -->
                                            <div class="mb-2">
                                                <i class="material-icons" style="font-size: 1.2rem; vertical-align: middle; color: #007bff;">
                                                    <?php
                                                    switch($role['role_code']) {
                                                        case 'ADMIN': echo 'admin_panel_settings'; break;
                                                        case 'PJ_UK': echo 'folder_special'; break;
                                                        case 'PJ_UP': echo 'assignment'; break;
                                                        case 'AUDITOR': echo 'fact_check'; break;
                                                        default: echo 'person'; break;
                                                    }
                                                    ?>
                                                </i>
                                                <strong style="font-size: 1.1rem;"><?= htmlspecialchars($role['role_description']) ?></strong>
                                            </div>
                                            
                            <!-- Baris 2: OPD -->
                            <div class="mb-2">
                                <i class="material-icons" style="font-size: 1rem; vertical-align: middle; color: #6c757d;">business</i>
                                <strong>OPD:</strong>
                                <?php
                                if ($role['role_code'] === 'ADMIN') {
                                    echo '<span class="text-success">Semua OPD</span>';
                                } elseif ($role['role_code'] === 'AUDITOR') {
                                    if (isset($role['assigned_opd_names']) && !empty($role['assigned_opd_names'])) {
                                        if (isset($role['opd_count']) && $role['opd_count'] > 1) {
                                            echo '<span class="text-info">' . $role['opd_count'] . ' OPD ditugaskan</span>';
                                            echo '<br><small class="text-muted">' . htmlspecialchars($role['assigned_opd_names']) . '</small>';
                                        } else {
                                            echo '<span class="text-info">' . htmlspecialchars($role['assigned_opd_names']) . '</span>';
                                        }
                                    } else {
                                        echo '<span class="text-warning">Belum ada penugasan</span>';
                                    }
                                } else {
                                    echo htmlspecialchars((isset($role['nama_opd']) ? $role['nama_opd'] : '') ?: 'Tidak ditentukan');
                                }
                                ?>
                            </div>                                            <!-- Baris 3: UK -->
                                            <div class="mb-2">
                                                <i class="material-icons" style="font-size: 1rem; vertical-align: middle; color: #6c757d;">folder_special</i>
                                                <strong>UK:</strong>
                                                <?php
                                                if ($role['role_code'] === 'ADMIN') {
                                                    echo '<span class="text-success">Semua UK</span>';
                                                } elseif ($role['role_code'] === 'AUDITOR' && isset($role['uk_count'])) {
                                                    echo '<span class="text-info">' . $role['uk_count'] . ' UK</span>';
                                                } elseif ($role['role_code'] === 'PJ_UK') {
                                                    echo htmlspecialchars((isset($role['nama_unit_kearsipan']) ? $role['nama_unit_kearsipan'] : '') ?: 'UK yang ditanggungjawabi');
                                                } elseif ($role['role_code'] === 'PJ_UP') {
                                                    echo '<span class="text-muted">-</span>';
                                                } else {
                                                    echo htmlspecialchars((isset($role['nama_unit_kearsipan']) ? $role['nama_unit_kearsipan'] : '') ?: 'Tidak ditentukan');
                                                }
                                                ?>
                                            </div>
                                            
                                            <!-- Baris 4: UP -->
                                            <div class="mb-2">
                                                <i class="material-icons" style="font-size: 1rem; vertical-align: middle; color: #6c757d;">assignment</i>
                                                <strong>UP:</strong>
                                                <?php
                                                if ($role['role_code'] === 'ADMIN') {
                                                    echo '<span class="text-success">Semua UP</span>';
                                                } elseif ($role['role_code'] === 'AUDITOR' && isset($role['up_count'])) {
                                                    echo '<span class="text-info">' . $role['up_count'] . ' UP</span>';
                                                } elseif ($role['role_code'] === 'PJ_UP') {
                                                    echo htmlspecialchars((isset($role['nama_unit_pengolah']) ? $role['nama_unit_pengolah'] : '') ?: 'UP yang ditanggungjawabi');
                                                } elseif ($role['role_code'] === 'PJ_UK') {
                                                    echo '<span class="text-muted">-</span>';
                                                } else {
                                                    echo htmlspecialchars((isset($role['nama_unit_pengolah']) ? $role['nama_unit_pengolah'] : '') ?: 'Tidak ditentukan');
                                                }
                                                ?>
                                            </div>
                                            
                                            <!-- Assignment info -->
                                            <?php if (isset($role['assigned_at']) && $role['assigned_at']): ?>
                                                <div>
                                                    <small class="text-muted">
                                                        <i class="material-icons" style="font-size: 0.875rem;">schedule</i>
                                                        Ditugaskan: <?= date('d/m/Y H:i', strtotime($role['assigned_at'])) ?>
                                                    </small>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <div class="text-end">
                                            <span class="badge bg-success">Aktif</span>
                                            <?php if (isset($role['source_table'])): ?>
                                                <br><small class="text-muted"><?= ucfirst(str_replace('_', ' ', $role['source_table'])) ?></small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <i class="material-icons align-middle">warning</i>
                                Tidak ada role yang aktif.
                                <?php if (isset($roles_error) && !empty($roles_error)): ?>
                                    <br><small>Error: <?= htmlspecialchars($roles_error) ?></small>
                                <?php endif; ?>
                                <br><small class="text-muted">Role auditor harus ditugaskan melalui menu "Pembagian OPD Auditor" atau role lain melalui menu "Master User".</small>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="material-icons align-middle">history</i>
                            Aktivitas Terakhir
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($login_history)): ?>
                            <div style="max-height: 400px; overflow-y: auto;">
                                <?php foreach ($login_history as $activity): ?>
                                    <div class="activity-item <?= $activity['event_type'] ?>">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="mb-1">
                                                    <?php
                                                    switch($activity['event_type']) {
                                                        case 'login_success':
                                                            echo '<i class="material-icons" style="font-size: 1rem; color: #007bff;">login</i> Login Berhasil';
                                                            break;
                                                        case 'logout':
                                                            echo '<i class="material-icons" style="font-size: 1rem; color: #dc3545;">logout</i> Logout';
                                                            break;
                                                        case 'context_switch':
                                                            echo '<i class="material-icons" style="font-size: 1rem; color: #28a745;">swap_horiz</i> Switch Context';
                                                            break;
                                                        default:
                                                            echo htmlspecialchars($activity['event_type']);
                                                            break;
                                                    }
                                                    ?>
                                                </h6>
                                                <small class="text-muted">
                                                    <?= htmlspecialchars($activity['formatted_time']) ?> • 
                                                    IP: <?= htmlspecialchars($activity['ip_address']) ?>
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">
                                <i class="material-icons align-middle">info</i>
                                Tidak ada riwayat aktivitas.
                                <?php if (isset($history_error)): ?>
                                    <br><small>Error: <?= htmlspecialchars($history_error) ?></small>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
</div>

<script>
function resetForm() {
    // Reset form to original values
    const form = document.querySelector('form[action=""]');
    if (form) {
        form.reset();
        // Alternatively, you can reload the page to get fresh data
        // window.location.reload();
    }
}

// Form validation
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form[action=""]');
    const usernameInput = document.getElementById('username');
    const namaLengkapInput = document.getElementById('nama_lengkap');
    
    if (form && usernameInput && namaLengkapInput) {
        form.addEventListener('submit', function(e) {
            let isValid = true;
            let errorMessage = '';
            
            // Validate username
            const username = usernameInput.value.trim();
            if (username.length < 3) {
                isValid = false;
                errorMessage += 'Username minimal 3 karakter.\n';
            }
            
            if (!/^[a-zA-Z0-9_]+$/.test(username)) {
                isValid = false;
                errorMessage += 'Username hanya boleh mengandung huruf, angka, dan underscore.\n';
            }
            
            // Validate nama lengkap
            const namaLengkap = namaLengkapInput.value.trim();
            if (namaLengkap.length < 3) {
                isValid = false;
                errorMessage += 'Nama lengkap minimal 3 karakter.\n';
            }
            
            if (!isValid) {
                e.preventDefault();
                alert(errorMessage);
                return false;
            }
        });
        
        // Real-time validation feedback
        usernameInput.addEventListener('input', function() {
            const value = this.value.trim();
            const feedback = this.nextElementSibling;
            
            if (value.length > 0 && value.length < 3) {
                this.classList.add('is-invalid');
                this.classList.remove('is-valid');
                feedback.textContent = 'Username minimal 3 karakter';
                feedback.classList.add('text-danger');
            } else if (value.length > 0 && !/^[a-zA-Z0-9_]+$/.test(value)) {
                this.classList.add('is-invalid');
                this.classList.remove('is-valid');
                feedback.textContent = 'Hanya boleh huruf, angka, dan underscore';
                feedback.classList.add('text-danger');
            } else if (value.length >= 3) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
                feedback.textContent = 'Minimal 3 karakter, hanya huruf, angka, dan underscore';
                feedback.classList.remove('text-danger');
            } else {
                this.classList.remove('is-invalid', 'is-valid');
                feedback.textContent = 'Minimal 3 karakter, hanya huruf, angka, dan underscore';
                feedback.classList.remove('text-danger');
            }
        });
        
        namaLengkapInput.addEventListener('input', function() {
            const value = this.value.trim();
            const feedback = this.nextElementSibling;
            
            if (value.length > 0 && value.length < 3) {
                this.classList.add('is-invalid');
                this.classList.remove('is-valid');
                feedback.textContent = 'Nama lengkap minimal 3 karakter';
                feedback.classList.add('text-danger');
            } else if (value.length >= 3) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
                feedback.textContent = 'Minimal 3 karakter';
                feedback.classList.remove('text-danger');
            } else {
                this.classList.remove('is-invalid', 'is-valid');
                feedback.textContent = 'Minimal 3 karakter';
                feedback.classList.remove('text-danger');
            }
        });
    }
    
    // Preview foto sebelum upload
    const photoInput = document.getElementById('photo_profile');
    if (photoInput) {
        photoInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.querySelector('.profile-photo');
            const placeholder = document.querySelector('.profile-photo-placeholder');
            
            if (file) {
                // Validasi ukuran file (2MB)
                if (file.size > 2 * 1024 * 1024) {
                    Swal.fire({
                        icon: 'error',
                        title: 'File Terlalu Besar',
                        text: 'Ukuran file maksimal 2MB'
                    });
                    this.value = '';
                    return;
                }
                
                // Validasi tipe file
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                if (!allowedTypes.includes(file.type)) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Format File Tidak Didukung',
                        text: 'Format file harus JPEG, PNG, atau GIF'
                    });
                    this.value = '';
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    if (preview) {
                        preview.src = e.target.result;
                    } else if (placeholder) {
                        // Replace placeholder dengan img element
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'profile-photo';
                        img.alt = 'Preview Foto Profil';
                        placeholder.parentNode.replaceChild(img, placeholder);
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    }
});
</script>

<!-- Modal Upload Foto Profil -->
<div class="modal fade" id="photoUploadModal" tabindex="-1" aria-labelledby="photoUploadModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="photoUploadModalLabel">
                    <i class="material-icons align-middle">photo_camera</i>
                    Ganti Foto Profil
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" enctype="multipart/form-data" id="photoUploadForm">
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <div class="current-photo-preview">
                            <?php if ($current_photo && file_exists(__DIR__ . '/../../uploads/profile_photos/' . $current_photo)): ?>
                                <img src="/simfoni/uploads/profile_photos/<?= htmlspecialchars($current_photo) ?>?v=<?= time() ?>" 
                                     class="img-thumbnail mb-2" 
                                     style="width: 150px; height: 150px; object-fit: cover; border-radius: 50%;"
                                     alt="Current Photo" id="currentPhotoPreview">
                            <?php else: ?>
                                <div class="placeholder-preview mb-2" id="currentPhotoPreview"
                                     style="width: 150px; height: 150px; background: linear-gradient(135deg, #007bff, #0056b3); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem; font-weight: bold; margin: 0 auto;">
                                    <?= strtoupper(substr($user_context['nama_lengkap'], 0, 2)) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <small class="text-muted">Foto saat ini</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="photo_profile" class="form-label">
                            <i class="material-icons align-middle">upload</i>
                            Pilih Foto Baru
                        </label>
                        <input type="file" 
                               class="form-control" 
                               id="photo_profile" 
                               name="photo_profile" 
                               accept="image/jpeg,image/jpg,image/png,image/gif"
                               onchange="previewNewPhoto(this)">
                        <div class="form-text">
                            <i class="material-icons align-middle" style="font-size: 1rem;">info</i>
                            Format: JPG, PNG, GIF. Maksimal 2MB. Foto akan diubah ukurannya secara otomatis.
                        </div>
                    </div>
                    
                    <div class="text-center">
                        <div id="newPhotoPreview" class="d-none">
                            <img id="newPhotoImg" 
                                 class="img-thumbnail mb-2" 
                                 style="width: 150px; height: 150px; object-fit: cover; border-radius: 50%;"
                                 alt="Preview Foto Baru">
                            <div><small class="text-muted">Preview foto baru</small></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="material-icons">close</i>
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary" id="uploadPhotoBtn">
                        <i class="material-icons">save</i>
                        Simpan Foto
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function previewNewPhoto(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        
        // Validate file size (2MB)
        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran file terlalu besar! Maksimal 2MB.');
            input.value = '';
            return;
        }
        
        // Validate file type
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!allowedTypes.includes(file.type)) {
            alert('Format file tidak didukung! Gunakan JPG, PNG, atau GIF.');
            input.value = '';
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('newPhotoPreview');
            const img = document.getElementById('newPhotoImg');
            img.src = e.target.result;
            preview.classList.remove('d-none');
        };
        reader.readAsDataURL(file);
    }
}
</script>