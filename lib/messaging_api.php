<?php
/**
 * SIMFONI - messaging_api.php
 * 
 * API endpoint untuk sistem pesan internal.
 * Handles AJAX requests untuk messaging dan notifications.
 * 
 * @filename    messaging_api.php
 * @description API endpoint untuk sistem pesan SIMFONI
 * @author      Syams
 * @created     August 18, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     1.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

require_once __DIR__ . '/../lib/config.php';
require_once __DIR__ . '/../lib/role_auth.php';

// Initialize auth
$auth = new RoleBasedAuth($db);
if (!$auth->isAuthenticated()) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$user_context = $auth->getCurrentUserContext();
$current_user_id = $_SESSION['user_id'];

// Handle AJAX requests
$action = $_GET['action'] ?? $_POST['action'] ?? '';

header('Content-Type: application/json');

switch ($action) {
    case 'get_notifications':
        getNotifications($db, $current_user_id);
        break;
        
    case 'get_messages':
        getMessages($db, $current_user_id);
        break;
        
    case 'send_message':
        sendMessage($db, $current_user_id);
        break;
        
    case 'mark_notification_read':
        markNotificationRead($db, $current_user_id);
        break;
        
    case 'mark_message_read':
        markMessageRead($db, $current_user_id);
        break;
        
    case 'get_notification_count':
        getNotificationCount($db, $current_user_id);
        break;
        
    case 'get_message_count':
        getMessageCount($db, $current_user_id);
        break;
        
    case 'get_users':
        getUsers($db, $current_user_id);
        break;
        
    case 'mark_all_notifications_read':
        markAllNotificationsRead($db, $current_user_id);
        break;
        
    case 'get_message_details':
        getMessageDetails($db, $current_user_id);
        break;
        
    default:
        http_response_code(400);
        echo json_encode(['error' => 'Invalid action']);
}

/**
 * Get user notifications
 */
function getNotifications($db, $user_id) {
    try {
        $stmt = $db->prepare("
            SELECT id, type, title, content, is_read, created_at, read_at
            FROM notifications 
            WHERE user_id = ? 
            ORDER BY created_at DESC 
            LIMIT 20
        ");
        $stmt->execute([$user_id]);
        $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(['success' => true, 'data' => $notifications]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
}

/**
 * Get user messages
 */
function getMessages($db, $user_id) {
    try {
        $stmt = $db->prepare("
            SELECT 
                m.id, m.subject, m.content, m.is_read, m.created_at, m.read_at,
                u.nama_lengkap as sender_name, u.photo_profile as sender_photo
            FROM messages m
            JOIN users u ON m.sender_id = u.id
            WHERE m.recipient_id = ? 
            ORDER BY m.created_at DESC 
            LIMIT 20
        ");
        $stmt->execute([$user_id]);
        $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(['success' => true, 'data' => $messages]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
}

/**
 * Send new message with role-based validation
 */
function sendMessage($db, $sender_id) {
    $recipient_id = $_POST['recipient_id'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $content = $_POST['content'] ?? '';
    
    if (!$recipient_id || !$subject || !$content) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required fields']);
        return;
    }
    
    // Validate if sender can send message to recipient
    if (!canSendMessageTo($db, $sender_id, $recipient_id)) {
        error_log("SIMFONI Message Blocked: User $sender_id cannot send to User $recipient_id");
        http_response_code(403);
        echo json_encode(['error' => 'You are not authorized to send message to this recipient']);
        return;
    }
    
    // Log validation success
    error_log("SIMFONI Message Authorized: User $sender_id can send to User $recipient_id");
    
    try {
        $stmt = $db->prepare("
            INSERT INTO messages (sender_id, recipient_id, subject, content) 
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$sender_id, $recipient_id, $subject, $content]);
        
        $message_id = $db->lastInsertId();
        
        // Create notification for recipient
        $stmt = $db->prepare("
            INSERT INTO notifications (user_id, type, title, content) 
            VALUES (?, 'message', ?, ?)
        ");
        $notification_content = "Pesan baru dari " . getSenderName($db, $sender_id);
        $stmt->execute([$recipient_id, $subject, $notification_content]);
        
        echo json_encode(['success' => true, 'message_id' => $message_id]);
        
        // Log successful message sending
        error_log("SIMFONI Message: User $sender_id sent message to User $recipient_id - Subject: $subject");
        
    } catch (Exception $e) {
        error_log("SIMFONI Message Error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
}

/**
 * Validate if sender can send message to recipient based on role rules
 */
function canSendMessageTo($db, $sender_id, $recipient_id) {
    try {
        // Get sender and recipient levels
        $stmt = $db->prepare("
            SELECT 
                (SELECT level_id FROM users WHERE id = ?) as sender_level,
                (SELECT level_id FROM users WHERE id = ?) as recipient_level,
                (SELECT status FROM users WHERE id = ?) as recipient_status
        ");
        $stmt->execute([$sender_id, $recipient_id, $recipient_id]);
        $levels = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$levels || $levels['recipient_status'] !== 'aktif') {
            return false;
        }
        
        $sender_level = $levels['sender_level'];
        $recipient_level = $levels['recipient_level'];
        
        // IMPORTANT: Personal messages - everyone can send to everyone (basic rule)
        // As per requirement: "semua user bisa kirim personal ke semua user"
        // This is the PRIMARY rule and should always be allowed
        
        // Additional validation for role-based restrictions can be added here if needed
        // For now, we allow all personal messaging between active users
        
        // Special case: Ensure at least basic communication is always possible
        if ($sender_level >= 1 && $sender_level <= 5 && 
            $recipient_level >= 1 && $recipient_level <= 5) {
            return true; // Allow all valid users to communicate
        }
        
        // Legacy role-based validation (optional - can be enabled if stricter rules needed)
        /*
        switch ($sender_level) {
            case 1: // ADMIN - can send to anyone
                return true;
                
            case 2: // AUDITOR
                // Can send to: auditors, admin, PJ UK/UP in assigned OPD
                if (in_array($recipient_level, [1, 2])) return true; // to admin and other auditors
                if (in_array($recipient_level, [3, 4])) {
                    return isInSameOPDAssignment($db, $sender_id, $recipient_id, 'auditor');
                }
                return false;
                
            case 3: // PJ UK
                // Can send to: admin, other PJ UK, PJ UP in same OPD, auditors
                if (in_array($recipient_level, [1, 2, 3])) return true; // to admin, auditor, other PJ UK
                if ($recipient_level == 4) {
                    return isInSameOPDAssignment($db, $sender_id, $recipient_id, 'penanggungjawab_uk');
                }
                return false;
                
            case 4: // PJ UP
                // Can send to: admin, other PJ UP, PJ UK in same OPD, auditors
                if (in_array($recipient_level, [1, 2, 4])) return true; // to admin, auditor, other PJ UP
                if ($recipient_level == 3) {
                    return isInSameOPDAssignment($db, $sender_id, $recipient_id, 'penanggungjawab_up');
                }
                return false;
                
            case 5: // PUBLIK
                // Can send to admin and reply to anyone who messaged them first
                if ($recipient_level == 1) return true; // to admin
                // Allow reply to anyone who sent message to this user
                return hasReceivedMessageFrom($db, $sender_id, $recipient_id);
        }
        */
        
        return false;
        
    } catch (Exception $e) {
        error_log("SIMFONI canSendMessageTo Error: " . $e->getMessage());
        return true; // Fallback: allow on error to prevent blocking communication
    }
}

/**
 * Check if user has received a message from recipient (for reply validation)
 */
function hasReceivedMessageFrom($db, $user_id, $sender_id) {
    try {
        $stmt = $db->prepare("
            SELECT COUNT(*) FROM messages 
            WHERE sender_id = ? AND recipient_id = ?
        ");
        $stmt->execute([$sender_id, $user_id]);
        return $stmt->fetchColumn() > 0;
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Check if two users are in the same OPD assignment
 */
function isInSameOPDAssignment($db, $sender_id, $recipient_id, $sender_role) {
    try {
        // Get sender's OPD assignments
        $stmt = $db->prepare("
            SELECT opd_id FROM user_opd_assignments 
            WHERE user_id = ? AND role_in_opd = ?
        ");
        $stmt->execute([$sender_id, $sender_role]);
        $sender_opds = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        if (empty($sender_opds)) {
            return false;
        }
        
        // Check if recipient is in any of sender's OPDs
        $placeholders = str_repeat('?,', count($sender_opds) - 1) . '?';
        $stmt = $db->prepare("
            SELECT COUNT(*) FROM user_opd_assignments 
            WHERE user_id = ? AND opd_id IN ($placeholders)
        ");
        $params = array_merge([$recipient_id], $sender_opds);
        $stmt->execute($params);
        
        return $stmt->fetchColumn() > 0;
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Get sender name for notification
 */
function getSenderName($db, $sender_id) {
    try {
        $stmt = $db->prepare("SELECT nama_lengkap FROM users WHERE id = ?");
        $stmt->execute([$sender_id]);
        return $stmt->fetchColumn() ?: 'Unknown User';
    } catch (Exception $e) {
        return 'Unknown User';
    }
}

/**
 * Mark notification as read
 */
function markNotificationRead($db, $user_id) {
    $notification_id = $_POST['notification_id'] ?? '';
    
    if (!$notification_id) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing notification_id']);
        return;
    }
    
    try {
        $stmt = $db->prepare("
            UPDATE notifications 
            SET is_read = TRUE, read_at = NOW() 
            WHERE id = ? AND user_id = ?
        ");
        $stmt->execute([$notification_id, $user_id]);
        
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
}

/**
 * Mark message as read
 */
function markMessageRead($db, $user_id) {
    $message_id = $_POST['message_id'] ?? '';
    
    if (!$message_id) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing message_id']);
        return;
    }
    
    try {
        $stmt = $db->prepare("
            UPDATE messages 
            SET is_read = TRUE, read_at = NOW() 
            WHERE id = ? AND recipient_id = ?
        ");
        $stmt->execute([$message_id, $user_id]);
        
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
}

/**
 * Get notification count (unread)
 */
function getNotificationCount($db, $user_id) {
    try {
        $stmt = $db->prepare("
            SELECT COUNT(*) as count 
            FROM notifications 
            WHERE user_id = ? AND is_read = FALSE
        ");
        $stmt->execute([$user_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo json_encode(['success' => true, 'count' => (int)$result['count']]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
}

/**
 * Get message count (unread)
 */
function getMessageCount($db, $user_id) {
    try {
        $stmt = $db->prepare("
            SELECT COUNT(*) as count 
            FROM messages 
            WHERE recipient_id = ? AND is_read = FALSE
        ");
        $stmt->execute([$user_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo json_encode(['success' => true, 'count' => (int)$result['count']]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
}

/**
 * Get users for recipient dropdown
 */
function getUsers($db, $current_user_id) {
    try {
        // Get current user's level to determine access rights
        $stmt = $db->prepare("SELECT level_id FROM users WHERE id = ?");
        $stmt->execute([$current_user_id]);
        $user_level = $stmt->fetchColumn();
        
        if (!$user_level) {
            throw new Exception("User level not found");
        }
        
        $users = [];
        
        switch($user_level) {
            case 1: // ADMIN - dapat mengirim ke semua user
                $users = getAdminRecipients($db, $current_user_id);
                break;
                
            case 2: // AUDITOR - dapat mengirim ke auditor lain dan PJ UK/UP dalam OPD tugas
                $users = getAuditorRecipients($db, $current_user_id);
                break;
                
            case 3: // PENANGGUNGJAWAB UK - dapat mengirim ke PJ UK lain dan PJ UP di OPD sendiri
                $users = getPJUKRecipients($db, $current_user_id);
                break;
                
            case 4: // PENANGGUNGJAWAB UP - dapat mengirim ke PJ UP lain dan PJ UK di OPD sendiri
                $users = getPJUPRecipients($db, $current_user_id);
                break;
                
            case 5: // PUBLIK - hanya dapat mengirim ke admin
                $users = getPublicRecipients($db, $current_user_id);
                break;
                
            default:
                $users = [];
        }
        
        // Tambahkan kategori "Personal" - semua user bisa kirim personal ke semua user
        $personal_users = getAllActiveUsers($db, $current_user_id);
        
        // Gabungkan hasil dengan menandai kategori
        $result = [
            'personal' => $personal_users,
            'role_based' => $users
        ];
        
        echo json_encode(['success' => true, 'data' => $result]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
}

/**
 * Get recipients for Admin users
 */
function getAdminRecipients($db, $current_user_id) {
    $recipients = [];
    
    // 1. Semua Admin
    $stmt = $db->prepare("
        SELECT id, nama_lengkap, username, 'Admin' as role_category
        FROM users 
        WHERE id != ? AND level_id = 1 AND status = 'aktif'
        ORDER BY nama_lengkap ASC
    ");
    $stmt->execute([$current_user_id]);
    $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // 2. Semua Auditor
    $stmt = $db->prepare("
        SELECT id, nama_lengkap, username, 'Auditor' as role_category
        FROM users 
        WHERE id != ? AND level_id = 2 AND status = 'aktif'
        ORDER BY nama_lengkap ASC
    ");
    $stmt->execute([$current_user_id]);
    $auditors = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // 3. Semua PJ UK
    $stmt = $db->prepare("
        SELECT id, nama_lengkap, username, 'Penanggungjawab UK' as role_category
        FROM users 
        WHERE id != ? AND level_id = 3 AND status = 'aktif'
        ORDER BY nama_lengkap ASC
    ");
    $stmt->execute([$current_user_id]);
    $pj_uk = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // 4. Semua PJ UP
    $stmt = $db->prepare("
        SELECT id, nama_lengkap, username, 'Penanggungjawab UP' as role_category
        FROM users 
        WHERE id != ? AND level_id = 4 AND status = 'aktif'
        ORDER BY nama_lengkap ASC
    ");
    $stmt->execute([$current_user_id]);
    $pj_up = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    return [
        'admins' => $admins,
        'auditors' => $auditors,
        'pj_uk' => $pj_uk,
        'pj_up' => $pj_up
    ];
}

/**
 * Get recipients for Auditor users
 */
function getAuditorRecipients($db, $current_user_id) {
    $recipients = [];
    
    // 1. Semua Auditor lain
    $stmt = $db->prepare("
        SELECT id, nama_lengkap, username, 'Auditor' as role_category
        FROM users 
        WHERE id != ? AND level_id = 2 AND status = 'aktif'
        ORDER BY nama_lengkap ASC
    ");
    $stmt->execute([$current_user_id]);
    $auditors = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // 2. PJ UK dan PJ UP dalam OPD yang ditugaskan
    $stmt = $db->prepare("
        SELECT DISTINCT u.id, u.nama_lengkap, u.username, 
               CASE WHEN u.level_id = 3 THEN 'PJ UK' ELSE 'PJ UP' END as role_category,
               o.nama_opd
        FROM users u
        JOIN user_opd_assignments uoa ON u.id = uoa.user_id
        JOIN opd o ON uoa.opd_id = o.id
        WHERE u.id != ? AND u.status = 'aktif' 
        AND u.level_id IN (3, 4)
        AND uoa.opd_id IN (
            SELECT opd_id FROM user_opd_assignments 
            WHERE user_id = ? AND role_in_opd = 'auditor'
        )
        ORDER BY o.nama_opd, u.nama_lengkap ASC
    ");
    $stmt->execute([$current_user_id, $current_user_id]);
    $opd_staff = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    return [
        'auditors' => $auditors,
        'opd_staff' => $opd_staff
    ];
}

/**
 * Get recipients for PJ UK users
 */
function getPJUKRecipients($db, $current_user_id) {
    $recipients = [];
    
    // 1. Semua PJ UK lain
    $stmt = $db->prepare("
        SELECT id, nama_lengkap, username, 'PJ UK' as role_category
        FROM users 
        WHERE id != ? AND level_id = 3 AND status = 'aktif'
        ORDER BY nama_lengkap ASC
    ");
    $stmt->execute([$current_user_id]);
    $pj_uk = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // 2. PJ UP dalam OPD yang sama
    $stmt = $db->prepare("
        SELECT DISTINCT u.id, u.nama_lengkap, u.username, 'PJ UP' as role_category, o.nama_opd
        FROM users u
        JOIN user_opd_assignments uoa ON u.id = uoa.user_id
        JOIN opd o ON uoa.opd_id = o.id
        WHERE u.id != ? AND u.status = 'aktif' 
        AND u.level_id = 4
        AND uoa.opd_id IN (
            SELECT opd_id FROM user_opd_assignments 
            WHERE user_id = ? AND role_in_opd = 'penanggungjawab_uk'
        )
        ORDER BY o.nama_opd, u.nama_lengkap ASC
    ");
    $stmt->execute([$current_user_id, $current_user_id]);
    $pj_up_same_opd = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    return [
        'pj_uk' => $pj_uk,
        'pj_up_same_opd' => $pj_up_same_opd
    ];
}

/**
 * Get recipients for PJ UP users
 */
function getPJUPRecipients($db, $current_user_id) {
    $recipients = [];
    
    // 1. Semua PJ UP lain
    $stmt = $db->prepare("
        SELECT id, nama_lengkap, username, 'PJ UP' as role_category
        FROM users 
        WHERE id != ? AND level_id = 4 AND status = 'aktif'
        ORDER BY nama_lengkap ASC
    ");
    $stmt->execute([$current_user_id]);
    $pj_up = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // 2. PJ UK dalam OPD yang sama
    $stmt = $db->prepare("
        SELECT DISTINCT u.id, u.nama_lengkap, u.username, 'PJ UK' as role_category, o.nama_opd
        FROM users u
        JOIN user_opd_assignments uoa ON u.id = uoa.user_id
        JOIN opd o ON uoa.opd_id = o.id
        WHERE u.id != ? AND u.status = 'aktif' 
        AND u.level_id = 3
        AND uoa.opd_id IN (
            SELECT opd_id FROM user_opd_assignments 
            WHERE user_id = ? AND role_in_opd = 'penanggungjawab_up'
        )
        ORDER BY o.nama_opd, u.nama_lengkap ASC
    ");
    $stmt->execute([$current_user_id, $current_user_id]);
    $pj_uk_same_opd = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    return [
        'pj_up' => $pj_up,
        'pj_uk_same_opd' => $pj_uk_same_opd
    ];
}

/**
 * Get recipients for Public users
 */
function getPublicRecipients($db, $current_user_id) {
    // Publik hanya bisa mengirim ke Admin
    $stmt = $db->prepare("
        SELECT id, nama_lengkap, username, 'Admin' as role_category
        FROM users 
        WHERE id != ? AND level_id = 1 AND status = 'aktif'
        ORDER BY nama_lengkap ASC
    ");
    $stmt->execute([$current_user_id]);
    $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    return ['admins' => $admins];
}

/**
 * Get all active users for personal messaging
 */
function getAllActiveUsers($db, $current_user_id) {
    $stmt = $db->prepare("
        SELECT id, nama_lengkap, username, 
               CASE level_id 
                   WHEN 1 THEN 'Admin'
                   WHEN 2 THEN 'Auditor' 
                   WHEN 3 THEN 'PJ UK'
                   WHEN 4 THEN 'PJ UP'
                   ELSE 'Publik'
               END as role_name
        FROM users 
        WHERE id != ? AND status = 'aktif'
        ORDER BY nama_lengkap ASC
        LIMIT 100
    ");
    $stmt->execute([$current_user_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Mark all notifications as read
 */
function markAllNotificationsRead($db, $user_id) {
    try {
        $stmt = $db->prepare("
            UPDATE notifications 
            SET is_read = TRUE, read_at = NOW() 
            WHERE user_id = ? AND is_read = FALSE
        ");
        $stmt->execute([$user_id]);
        
        $affected = $stmt->rowCount();
        echo json_encode(['success' => true, 'affected' => $affected]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
}

/**
 * Get message details for reply
 */
function getMessageDetails($db, $user_id) {
    $message_id = $_GET['message_id'] ?? '';
    
    if (!$message_id) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing message_id']);
        return;
    }
    
    try {
        $stmt = $db->prepare("
            SELECT 
                m.id, m.sender_id, m.recipient_id, m.subject, m.content, 
                m.created_at, u.nama_lengkap as sender_name
            FROM messages m
            JOIN users u ON m.sender_id = u.id
            WHERE m.id = ? AND m.recipient_id = ?
        ");
        $stmt->execute([$message_id, $user_id]);
        $message = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($message) {
            echo json_encode(['success' => true, 'data' => $message]);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Message not found or access denied']);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
}
?>
