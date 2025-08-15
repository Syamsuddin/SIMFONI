<?php
/**
 * SIMFONI - user_access_helper_new.php
 * 
 * Helper functions untuk user_access_helper_new.
 * 
 * @filename    user_access_helper_new.php
 * @description Helper functions untuk user_access_helper_new
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.2
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

/**
 * Get user's level/role
 */
function getUserLevel($conn, $user_id) {
    try {
        // Check if level_user column exists, otherwise use level_id mapping
        $stmt = $conn->prepare("SHOW COLUMNS FROM users LIKE 'level_user'");
        $stmt->execute();
        $hasLevelUser = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($hasLevelUser) {
            $stmt = $conn->prepare("SELECT level_user FROM users WHERE id = ? LIMIT 1");
            $stmt->execute([$user_id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result ? $result['level_user'] : null;
        } else {
            // Fallback: determine level based on username or level_id
            $stmt = $conn->prepare("SELECT username, level_id FROM users WHERE id = ? LIMIT 1");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$user) return null;
            
            // Determine level based on username pattern
            if (strpos($user['username'], 'admin_') === 0) return 'admin';
            if (strpos($user['username'], 'auditor_') === 0) return 'auditor';
            if (strpos($user['username'], 'uk_') === 0) return 'pj_uk';
            if (strpos($user['username'], 'up_') === 0) return 'pj_up';
            
            // Default based on level_id if available
            return 'pj_uk'; // default
        }
    } catch (Exception $e) {
        return null;
    }
}

/**
 * Get user's accessible UK units based on level
 */
function getUserAccessibleUK($conn, $user_id) {
    try {
        $level = getUserLevel($conn, $user_id);
        
        switch ($level) {
            case 'admin':
                // Admin can access all UK units
                $stmt = $conn->prepare("
                    SELECT uk.id, uk.nama_unit, uk.alamat, uk.opd_id, uk.penanggung_jawab, uk.user_id,
                           u.nama_lengkap as penanggung_jawab_nama
                    FROM unit_kearsipan uk
                    LEFT JOIN users u ON uk.user_id = u.id
                    WHERE uk.aktif = 1
                    ORDER BY uk.nama_unit
                ");
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
                
            case 'auditor':
                // Auditor: get from user_unit_access table if exists, otherwise all UK
                $stmt = $conn->prepare("SHOW TABLES LIKE 'user_unit_access'");
                $stmt->execute();
                $hasAccessTable = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($hasAccessTable) {
                    $stmt = $conn->prepare("
                        SELECT uk.id, uk.nama_unit, uk.alamat, uk.opd_id, uk.penanggung_jawab, uk.user_id,
                               u.nama_lengkap as penanggung_jawab_nama
                        FROM unit_kearsipan uk
                        LEFT JOIN users u ON uk.user_id = u.id
                        INNER JOIN user_unit_access uua ON (uk.id = uua.uk_id OR uk.opd_id = uua.opd_id)
                        WHERE uk.aktif = 1 AND uua.user_id = ?
                        ORDER BY uk.nama_unit
                    ");
                    $stmt->execute([$user_id]);
                    return $stmt->fetchAll(PDO::FETCH_ASSOC);
                } else {
                    // Fallback: access all UK for auditor (same as admin)
                    $stmt = $conn->prepare("
                        SELECT uk.id, uk.nama_unit, uk.alamat, uk.opd_id, uk.penanggung_jawab, uk.user_id,
                               u.nama_lengkap as penanggung_jawab_nama
                        FROM unit_kearsipan uk
                        LEFT JOIN users u ON uk.user_id = u.id
                        WHERE uk.aktif = 1
                        ORDER BY uk.nama_unit
                    ");
                    $stmt->execute();
                    return $stmt->fetchAll(PDO::FETCH_ASSOC);
                }
                
            case 'pj_uk':
                // PJ UK: only their assigned UK unit
                $stmt = $conn->prepare("
                    SELECT uk.id, uk.nama_unit, uk.alamat, uk.opd_id, uk.penanggung_jawab, uk.user_id,
                           u.nama_lengkap as penanggung_jawab_nama
                    FROM unit_kearsipan uk
                    LEFT JOIN users u ON uk.user_id = u.id
                    WHERE uk.user_id = ? AND uk.aktif = 1
                    ORDER BY uk.nama_unit
                ");
                $stmt->execute([$user_id]);
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
                
            default:
                return [];
        }
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Get user's accessible UP units based on level
 */
function getUserAccessibleUP($conn, $user_id) {
    try {
        $level = getUserLevel($conn, $user_id);
        
        switch ($level) {
            case 'admin':
                // Admin can access all UP units
                $stmt = $conn->prepare("
                    SELECT up.id, up.nama_unit, up.alamat, up.opd_id, up.penanggung_jawab, up.user_id,
                           u.nama_lengkap as penanggung_jawab_nama
                    FROM unit_pengolah up
                    LEFT JOIN users u ON up.user_id = u.id
                    WHERE up.aktif = 1
                    ORDER BY up.nama_unit
                ");
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
                
            case 'auditor':
                // Auditor: get from user_unit_access table if exists, otherwise all UP
                $stmt = $conn->prepare("SHOW TABLES LIKE 'user_unit_access'");
                $stmt->execute();
                $hasAccessTable = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($hasAccessTable) {
                    $stmt = $conn->prepare("
                        SELECT up.id, up.nama_unit, up.alamat, up.opd_id, up.penanggung_jawab, up.user_id,
                               u.nama_lengkap as penanggung_jawab_nama
                        FROM unit_pengolah up
                        LEFT JOIN users u ON up.user_id = u.id
                        INNER JOIN user_unit_access uua ON (up.id = uua.up_id OR up.opd_id = uua.opd_id)
                        WHERE up.aktif = 1 AND uua.user_id = ?
                        ORDER BY up.nama_unit
                    ");
                    $stmt->execute([$user_id]);
                    return $stmt->fetchAll(PDO::FETCH_ASSOC);
                } else {
                    // Fallback: access all UP for auditor (same as admin)
                    $stmt = $conn->prepare("
                        SELECT up.id, up.nama_unit, up.alamat, up.opd_id, up.penanggung_jawab, up.user_id,
                               u.nama_lengkap as penanggung_jawab_nama
                        FROM unit_pengolah up
                        LEFT JOIN users u ON up.user_id = u.id
                        WHERE up.aktif = 1
                        ORDER BY up.nama_unit
                    ");
                    $stmt->execute();
                    return $stmt->fetchAll(PDO::FETCH_ASSOC);
                }
                
            case 'pj_up':
                // PJ UP: only their assigned UP unit
                $stmt = $conn->prepare("
                    SELECT up.id, up.nama_unit, up.alamat, up.opd_id, up.penanggung_jawab, up.user_id,
                           u.nama_lengkap as penanggung_jawab_nama
                    FROM unit_pengolah up
                    LEFT JOIN users u ON up.user_id = u.id
                    WHERE up.user_id = ? AND up.aktif = 1
                    ORDER BY up.nama_unit
                ");
                $stmt->execute([$user_id]);
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
                
            default:
                return [];
        }
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Get user's primary UK unit
 */
function getUserPrimaryUK($conn, $user_id) {
    $units = getUserAccessibleUK($conn, $user_id);
    return !empty($units) ? $units[0] : null;
}

/**
 * Get user's primary UP unit
 */
function getUserPrimaryUP($conn, $user_id) {
    $units = getUserAccessibleUP($conn, $user_id);  
    return !empty($units) ? $units[0] : null;
}

/**
 * Check if user has access to specific UK unit
 */
function userHasAccessToUK($conn, $user_id, $uk_id) {
    $accessibleUnits = getUserAccessibleUK($conn, $user_id);
    foreach ($accessibleUnits as $unit) {
        if ($unit['id'] == $uk_id) {
            return true;
        }
    }
    return false;
}

/**
 * Check if user has access to specific UP unit
 */
function userHasAccessToUP($conn, $user_id, $up_id) {
    $accessibleUnits = getUserAccessibleUP($conn, $user_id);
    foreach ($accessibleUnits as $unit) {
        if ($unit['id'] == $up_id) {
            return true;
        }
    }
    return false;
}

/**
 * Check if user is admin
 */
function userIsAdmin($conn, $user_id) {
    $level = getUserLevel($conn, $user_id);
    return $level === 'admin';
}

/**
 * Check if user is auditor
 */
function userIsAuditor($conn, $user_id) {
    $level = getUserLevel($conn, $user_id);
    return $level === 'auditor';
}
?>
