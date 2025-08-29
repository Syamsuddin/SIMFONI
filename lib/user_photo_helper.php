<?php
/**
 * User Profile Photo Helper Functions
 * 
 * @filename    user_photo_helper.php
 * @description Helper functions untuk menampilkan foto profil user
 * @author      Syams
 * @created     August 18, 2025
 * @version     1.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

/**
 * Get user profile photo HTML
 * 
 * @param string $username Username user
 * @param string $size Size variant (small, medium, large, xlarge)
 * @param string $nama_lengkap Full name for initial fallback
 * @param array $options Additional options (class, style, etc)
 * @return string HTML img tag or placeholder div
 */
function getUserProfilePhoto($username, $size = 'medium', $nama_lengkap = null, $options = []) {
    global $db;
    
    $sizes = [
        'tiny' => 24,     // navbar, activity logs
        'small' => 32,    // messages, comments
        'medium' => 48,   // user tables, assignments  
        'large' => 64,    // cards, welcome section
        'xlarge' => 80    // profile page
    ];
    
    $pixel_size = $sizes[$size] ?? 48;
    
    // Get photo from database
    $photo = null;
    try {
        if ($db !== null) {
            $stmt = $db->prepare("SELECT photo_profile, nama_lengkap FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($user) {
                $photo = $user['photo_profile'];
                if (!$nama_lengkap) {
                    $nama_lengkap = $user['nama_lengkap'];
                }
            }
        }
    } catch (Exception $e) {
        // Continue with placeholder
    }
    
    // Build CSS classes
    $classes = ['user-avatar', 'user-avatar-' . $size];
    if (isset($options['class'])) {
        $classes[] = $options['class'];
    }
    $class_str = implode(' ', $classes);
    
    // Build inline styles
    $base_style = "width: {$pixel_size}px; height: {$pixel_size}px; border-radius: 50%; object-fit: cover;";
    if (isset($options['style'])) {
        $base_style .= ' ' . $options['style'];
    }
    
    // Additional attributes
    $attrs = '';
    if (isset($options['title'])) {
        $attrs .= ' title="' . htmlspecialchars($options['title']) . '"';
    }
    if (isset($options['onclick'])) {
        $attrs .= ' onclick="' . htmlspecialchars($options['onclick']) . '"';
    }
    
    if ($photo && file_exists(__DIR__ . '/../uploads/profile_photos/' . $photo)) {
        return '<img src="uploads/profile_photos/' . htmlspecialchars($photo) . '" 
                     class="' . $class_str . '" 
                     style="' . $base_style . '" 
                     alt="' . htmlspecialchars($nama_lengkap ?: $username) . '"' . $attrs . '>';
    } else {
        // Create placeholder with user initial
        $initial = strtoupper(substr($nama_lengkap ?: $username, 0, 1));
        $font_size = (int) ($pixel_size * 0.4);
        $placeholder_style = "width: {$pixel_size}px; height: {$pixel_size}px; border-radius: 50%; background: linear-gradient(135deg, #6c757d, #495057); display: flex; align-items: center; justify-content: center; color: white; font-size: {$font_size}px; font-weight: bold;";
        if (isset($options['style'])) {
            $placeholder_style .= ' ' . $options['style'];
        }
        
        return '<div class="' . $class_str . ' user-avatar-placeholder" 
                     style="' . $placeholder_style . '"' . $attrs . '>
                     ' . htmlspecialchars($initial) . '
                </div>';
    }
}

/**
 * Get photo avatar directly from filename
 * 
 * @param string $photo_filename Photo filename
 * @param string $nama_lengkap Full name for fallback
 * @param string $size Size variant
 * @param array $options Additional options
 * @return string HTML img tag or placeholder
 */
function getDirectPhotoAvatar($photo_filename, $nama_lengkap, $size = 'medium', $options = []) {
    $sizes = [
        'tiny' => 24,
        'small' => 32,
        'medium' => 48,
        'large' => 64,
        'xlarge' => 80
    ];
    
    $pixel_size = $sizes[$size] ?? 48;
    
    // Build classes
    $classes = ['user-avatar', 'user-avatar-' . $size];
    if (isset($options['class'])) {
        $classes[] = $options['class'];
    }
    $class_str = implode(' ', $classes);
    
    // Build attributes
    $attrs = '';
    if (isset($options['title'])) {
        $attrs .= ' title="' . htmlspecialchars($options['title']) . '"';
    }
    if (isset($options['alt'])) {
        $attrs .= ' alt="' . htmlspecialchars($options['alt']) . '"';
    }
    
    // Check if photo file exists
    if ($photo_filename && file_exists(__DIR__ . '/../uploads/profile_photos/' . $photo_filename)) {
        $photo_url = 'uploads/profile_photos/' . htmlspecialchars($photo_filename);
        $img_style = "width: {$pixel_size}px; height: {$pixel_size}px; border-radius: 50%; object-fit: cover;";
        if (isset($options['style'])) {
            $img_style .= ' ' . $options['style'];
        }
        
        return '<img src="' . $photo_url . '" 
                     class="' . $class_str . '"
                     style="' . $img_style . '"
                     alt="' . htmlspecialchars($nama_lengkap ?: 'User') . '"' . $attrs . '>';
    } else {
        // Create placeholder with user initial
        $initial = strtoupper(substr($nama_lengkap ?: 'U', 0, 1));
        $font_size = (int) ($pixel_size * 0.4);
        $placeholder_style = "width: {$pixel_size}px; height: {$pixel_size}px; border-radius: 50%; background: linear-gradient(135deg, #6c757d, #495057); display: flex; align-items: center; justify-content: center; color: white; font-size: {$font_size}px; font-weight: bold;";
        if (isset($options['style'])) {
            $placeholder_style .= ' ' . $options['style'];
        }
        
        return '<div class="' . $class_str . ' user-avatar-placeholder" 
                     style="' . $placeholder_style . '"' . $attrs . '>
                     ' . htmlspecialchars($initial) . '
                </div>';
    }
}

/**
 * Get user profile photo for messages
 * 
 * @param string $photo_profile Photo filename or username
 * @param string $nama_lengkap Full name
 * @return string HTML for message avatar
 */
function getMessageAvatar($photo_profile, $nama_lengkap = null) {
    if ($photo_profile && (strpos($photo_profile, '.') !== false)) {
        return getDirectPhotoAvatar($photo_profile, $nama_lengkap, 'small', [
            'class' => 'message-sender-avatar',
            'title' => $nama_lengkap ?: 'User'
        ]);
    } else {
        return getUserProfilePhoto($photo_profile, 'small', $nama_lengkap, [
            'class' => 'message-sender-avatar',
            'title' => $nama_lengkap ?: $photo_profile
        ]);
    }
}

/**
 * Get user profile photo for tables
 * 
 * @param string $photo_profile Photo filename or username
 * @param string $nama_lengkap Full name  
 * @return string HTML for table avatar
 */
function getTableAvatar($photo_profile, $nama_lengkap = null) {
    // If photo_profile looks like a filename, use it directly
    if ($photo_profile && (strpos($photo_profile, '.') !== false)) {
        return getDirectPhotoAvatar($photo_profile, $nama_lengkap, 'medium', [
            'class' => 'user-table-avatar'
        ]);
    } else {
        // Otherwise treat as username
        return getUserProfilePhoto($photo_profile, 'medium', $nama_lengkap, [
            'class' => 'user-table-avatar'
        ]);
    }
}

/**
 * Get user profile photo for assignments
 * 
 * @param string $photo_profile Photo filename or username
 * @param string $nama_lengkap Full name
 * @return string HTML for assignment avatar
 */
function getAssignmentAvatar($photo_profile, $nama_lengkap = null) {
    if ($photo_profile && (strpos($photo_profile, '.') !== false)) {
        return getDirectPhotoAvatar($photo_profile, $nama_lengkap, 'medium', [
            'class' => 'assignment-avatar',
            'title' => 'Assigned to: ' . ($nama_lengkap ?: 'User')
        ]);
    } else {
        return getUserProfilePhoto($photo_profile, 'medium', $nama_lengkap, [
            'class' => 'assignment-avatar',
            'title' => 'Assigned to: ' . ($nama_lengkap ?: $photo_profile)
        ]);
    }
}

/**
 * Get user profile photo for activity logs
 * 
 * @param string $photo_profile Photo filename or username
 * @param string $nama_lengkap Full name
 * @return string HTML for activity avatar
 */
function getActivityAvatar($photo_profile, $nama_lengkap = null) {
    if ($photo_profile && (strpos($photo_profile, '.') !== false)) {
        return getDirectPhotoAvatar($photo_profile, $nama_lengkap, 'tiny', [
            'class' => 'activity-user-avatar',
            'title' => $nama_lengkap ?: 'User'
        ]);
    } else {
        return getUserProfilePhoto($photo_profile, 'tiny', $nama_lengkap, [
            'class' => 'activity-user-avatar',
            'title' => $nama_lengkap ?: $photo_profile
        ]);
    }
}

/**
 * Get multiple user avatars for group display
 * 
 * @param array $users Array of users [['username' => '', 'nama_lengkap' => ''], ...]
 * @param string $size Size variant
 * @param int $max_display Maximum avatars to display
 * @return string HTML for group avatars
 */
function getGroupAvatars($users, $size = 'small', $max_display = 3) {
    $html = '<div class="user-group-avatars">';
    $count = 0;
    
    foreach ($users as $user) {
        if ($count >= $max_display) break;
        
        $html .= getUserProfilePhoto(
            $user['username'], 
            $size, 
            $user['nama_lengkap'] ?? null,
            ['style' => 'margin-left: -8px; border: 2px solid #fff; z-index: ' . (10 - $count) . ';']
        );
        $count++;
    }
    
    if (count($users) > $max_display) {
        $remaining = count($users) - $max_display;
        $sizes = ['tiny' => 24, 'small' => 32, 'medium' => 48, 'large' => 64, 'xlarge' => 80];
        $pixel_size = $sizes[$size] ?? 32;
        $font_size = (int) ($pixel_size * 0.3);
        
        $html .= '<div class="user-avatar user-avatar-' . $size . ' user-avatar-more" 
                       style="width: ' . $pixel_size . 'px; height: ' . $pixel_size . 'px; border-radius: 50%; background: #6c757d; display: flex; align-items: center; justify-content: center; color: white; font-size: ' . $font_size . 'px; font-weight: bold; margin-left: -8px; border: 2px solid #fff;">
                       +' . $remaining . '
                  </div>';
    }
    
    $html .= '</div>';
    return $html;
}
?>
