<?php
/**
 * SIMFONI - user_access_helper.php
 * 
 * User Access Control Helper Functions (Level-Based) - UPDATED FOR NEW ASSIGNMENT SYSTEM.
 * Provides utility functions untuk user access control dan permission management.
 * MIGRATION: Updated to use user_opd_assignments instead of user_unit_access.
 * 
 * @filename    user_access_helper.php
 * @description User Access Control Helper Functions untuk SIMFONI
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.2
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

/**
 * Get user's level from users table
 */
function getUserLevel($conn, $user_id) {
    try {
        $stmt = $conn->prepare("SELECT level_user FROM users WHERE id = ? AND status = 'aktif'");
        $stmt->execute([$user_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['level_user'] : null;
    } catch (Exception $e) {
        return null;
    }
}

/**
 * Get user's accessible units based on level (MAIN FUNCTION)
 */
function getUserAccessibleUnits($conn, $user_id, $unit_type = 'UK') {
    $level = getUserLevel($conn, $user_id);
    
    switch($level) {
        case 'admin':
            // Admin: Full access to all units
            return getAllUnits($conn, $unit_type);
            
        case 'auditor':
            // Auditor: OPD-based access
            return getUnitsByOPD($conn, $user_id, $unit_type);
            
        case 'pj_uk':
            // PJ UK: Single UK access only
            return $unit_type === 'UK' ? getSingleUK($conn, $user_id) : [];
            
        case 'pj_up':
            // PJ UP: Single UP access only
            return $unit_type === 'UP' ? getSingleUP($conn, $user_id) : [];
            
        default:
            return [];
    }
}

/**
 * Get all units (for admin level)
 */
function getAllUnits($conn, $unit_type) {
    try {
        $table = $unit_type === 'UK' ? 'unit_kearsipan' : 'unit_pengolah';
        $stmt = $conn->prepare("SELECT id, nama_unit, alamat, opd_id, penanggung_jawab FROM {$table} WHERE aktif = 1 ORDER BY nama_unit");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Get units by OPD (for auditor level)
 */
function getUnitsByOPD($conn, $user_id, $unit_type) {
    try {
        // Get user's OPD from user_opd_assignments (auditor role)
        $stmt = $conn->prepare("SELECT DISTINCT opd_id FROM user_opd_assignments WHERE user_id = ? AND role_in_opd = 'auditor'");
        $stmt->execute([$user_id]);
        $access = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$access || !$access['opd_id']) {
            return [];
        }
        
        $table = $unit_type === 'UK' ? 'unit_kearsipan' : 'unit_pengolah';
        $stmt = $conn->prepare("SELECT id, nama_unit, alamat, opd_id, penanggung_jawab FROM {$table} WHERE opd_id = ? AND aktif = 1 ORDER BY nama_unit");
        $stmt->execute([$access['opd_id']]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Get single UK (for PJ UK level)
 */
function getSingleUK($conn, $user_id) {
    try {
        $stmt = $conn->prepare("
            SELECT uk.id, uk.nama_unit, uk.alamat, uk.opd_id, uk.penanggung_jawab
            FROM user_opd_assignments uoa
            JOIN unit_kearsipan uk ON uoa.opd_id = uk.opd_id
            WHERE uoa.user_id = ? AND uoa.role_in_opd = 'penanggungjawab_uk' AND uk.aktif = 1
            LIMIT 1
        ");
        $stmt->execute([$user_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? [$result] : [];
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Get single UP (for PJ UP level)
 */
function getSingleUP($conn, $user_id) {
    try {
        $stmt = $conn->prepare("
            SELECT up.id, up.nama_unit, up.alamat, up.opd_id, up.penanggung_jawab
            FROM user_opd_assignments uoa
            JOIN unit_pengolah up ON uoa.opd_id = up.opd_id
            WHERE uoa.user_id = ? AND uoa.role_in_opd = 'penanggungjawab_up' AND up.aktif = 1
            LIMIT 1
        ");
        $stmt->execute([$user_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? [$result] : [];
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Get user's primary unit for specific type
 */
function getUserPrimaryUnit($conn, $user_id, $unit_type) {
    $units = getUserAccessibleUnits($conn, $user_id, $unit_type);
    return !empty($units) ? $units[0] : null;
}

/**
 * Check if user has access to specific unit
 */
function userHasAccessToUnit($conn, $user_id, $unit_type, $unit_id) {
    $units = getUserAccessibleUnits($conn, $user_id, $unit_type);
    foreach ($units as $unit) {
        if ($unit['id'] == $unit_id) {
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
 * Create user assignment record (UPDATED FOR NEW ASSIGNMENT SYSTEM)
 */
function createUserAssignment($conn, $user_id, $opd_id, $role_in_opd, $tahun_id = null) {
    try {
        // Get current active year if not provided
        if (!$tahun_id) {
            $stmt = $conn->prepare("SELECT id FROM tahun WHERE aktif = 1 LIMIT 1");
            $stmt->execute();
            $tahun = $stmt->fetch(PDO::FETCH_ASSOC);
            $tahun_id = $tahun ? $tahun['id'] : 1; // fallback to 1 if no active year
        }
        
        $stmt = $conn->prepare("
            INSERT INTO user_opd_assignments (user_id, opd_id, role_in_opd, tahun_id, created_at, updated_at)
            VALUES (?, ?, ?, ?, NOW(), NOW())
            ON DUPLICATE KEY UPDATE 
                role_in_opd = VALUES(role_in_opd),
                updated_at = NOW()
        ");
        return $stmt->execute([$user_id, $opd_id, $role_in_opd, $tahun_id]);
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Set user level
 */
function setUserLevel($conn, $user_id, $level) {
    try {
        $stmt = $conn->prepare("UPDATE users SET level_user = ? WHERE id = ?");
        return $stmt->execute([$level, $user_id]);
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Get user's comprehensive access information (UPDATED FOR NEW ASSIGNMENT SYSTEM)
 */
function getUserAccess($conn, $user_id) {
    try {
        $stmt = $conn->prepare("
            SELECT 
                uoa.opd_id,
                o.nama_opd,
                uk.id as uk_id, uk.nama_unit as uk_name, uk.alamat as uk_alamat, uk.penanggung_jawab as uk_penanggung_jawab,
                up.id as up_id, up.nama_unit as up_name, up.alamat as up_alamat, up.penanggung_jawab as up_penanggung_jawab,
                uoa.role_in_opd as role_name
            FROM user_opd_assignments uoa
            LEFT JOIN opd o ON uoa.opd_id = o.id
            LEFT JOIN unit_kearsipan uk ON uoa.opd_id = uk.opd_id AND uoa.role_in_opd = 'penanggungjawab_uk'
            LEFT JOIN unit_pengolah up ON uoa.opd_id = up.opd_id AND uoa.role_in_opd = 'penanggungjawab_up'
            WHERE uoa.user_id = ?
        ");
        $stmt->execute([$user_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        return null;
    }
}

/**
 * Get user's UK access
 */
function getUserUK($conn, $user_id) {
    $access = getUserAccess($conn, $user_id);
    if ($access && $access['uk_id']) {
        return [
            'id' => $access['uk_id'],
            'nama_unit' => $access['uk_name'],
            'alamat' => $access['uk_alamat'],
            'penanggung_jawab' => $access['uk_penanggung_jawab'],
            'opd_id' => $access['opd_id']
        ];
    }
    return null;
}

/**
 * Get user's UP access
 */
function getUserUP($conn, $user_id) {
    $access = getUserAccess($conn, $user_id);
    if ($access && $access['up_id']) {
        return [
            'id' => $access['up_id'],
            'nama_unit' => $access['up_name'],
            'alamat' => $access['up_alamat'],
            'penanggung_jawab' => $access['up_penanggung_jawab'],
            'opd_id' => $access['opd_id']
        ];
    }
    return null;
}

/**
 * Get user's primary role (prioritized by role hierarchy)
 */
function getUserRole($conn, $user_id) {
    try {
        // Get all roles for user with hierarchy priority
        $stmt = $conn->prepare("
            SELECT role_in_opd as role 
            FROM user_opd_assignments 
            WHERE user_id = ? 
            ORDER BY 
                CASE 
                    WHEN role_in_opd = 'admin' THEN 1
                    WHEN role_in_opd = 'auditor' THEN 2
                    WHEN role_in_opd = 'penanggungjawab_uk' THEN 3
                    WHEN role_in_opd = 'penanggungjawab_up' THEN 4
                    ELSE 5
                END
            LIMIT 1
        ");
        $stmt->execute([$user_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['role'] : null;
    } catch (Exception $e) {
        return null;
    }
}

/**
 * Check if user has access to specific UK
 */
function userHasAccessToUK($conn, $user_id, $uk_id) {
    try {
        $stmt = $conn->prepare("
            SELECT COUNT(*) as count 
            FROM user_opd_assignments uoa
            JOIN unit_kearsipan uk ON uoa.opd_id = uk.opd_id
            WHERE uoa.user_id = ? AND uk.id = ? AND uoa.role_in_opd = 'penanggungjawab_uk'
        ");
        $stmt->execute([$user_id, $uk_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] > 0;
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Check if user has access to specific UP
 */
function userHasAccessToUP($conn, $user_id, $up_id) {
    try {
        $stmt = $conn->prepare("
            SELECT COUNT(*) as count 
            FROM user_opd_assignments uoa
            JOIN unit_pengolah up ON uoa.opd_id = up.opd_id
            WHERE uoa.user_id = ? AND up.id = ? AND uoa.role_in_opd = 'penanggungjawab_up'
        ");
        $stmt->execute([$user_id, $up_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] > 0;
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Get UKs accessible to user (for admins/auditors) - UPDATED FOR NEW ASSIGNMENT SYSTEM
 */
function getAccessibleUKs($conn, $user_id) {
    // Use v_user_context_resolution to determine role and access
    $stmt = $conn->prepare("SELECT primary_role FROM v_user_context_resolution WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $context = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$context) {
        return [];
    }
    
    $role = $context['primary_role'];
    
    // Super admin can access all UKs
    if ($role === 'super_admin') {
        $stmt = $conn->prepare("SELECT id, nama_unit, alamat, opd_id, penanggung_jawab FROM unit_kearsipan WHERE aktif = 1 ORDER BY nama_unit");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Admin can access UKs in their OPD
    if ($role === 'admin') {
        $access = getUserAccess($conn, $user_id);
        if ($access && $access['opd_id']) {
            $stmt = $conn->prepare("SELECT id, nama_unit, alamat, opd_id, penanggung_jawab FROM unit_kearsipan WHERE opd_id = ? AND aktif = 1 ORDER BY nama_unit");
            $stmt->execute([$access['opd_id']]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }
    
    // Regular users get their assigned UK only
    $uk = getUserUK($conn, $user_id);
    return $uk ? [$uk] : [];
}

/**
 * Set user assignment record (UPDATED FOR NEW ASSIGNMENT SYSTEM)
 */
function setUserAssignment($conn, $user_id, $opd_id, $role_in_opd, $tahun_id = null) {
    try {
        // Get current active year if not provided
        if (!$tahun_id) {
            $stmt = $conn->prepare("SELECT id FROM tahun WHERE aktif = 1 LIMIT 1");
            $stmt->execute();
            $tahun = $stmt->fetch(PDO::FETCH_ASSOC);
            $tahun_id = $tahun ? $tahun['id'] : 1; // fallback to 1 if no active year
        }
        
        $stmt = $conn->prepare("
            INSERT INTO user_opd_assignments (user_id, opd_id, role_in_opd, tahun_id, created_at, updated_at)
            VALUES (?, ?, ?, ?, NOW(), NOW())
            ON DUPLICATE KEY UPDATE 
                role_in_opd = VALUES(role_in_opd),
                updated_at = NOW()
        ");
        return $stmt->execute([$user_id, $opd_id, $role_in_opd, $tahun_id]);
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Set user role (DEPRECATED - use createUserAssignment instead)
 * Kept for backward compatibility
 */
function setUserRole($conn, $user_id, $role_name) {
    // For backward compatibility, try to create assignment in first available OPD
    try {
        // Get first OPD
        $stmt = $conn->prepare("SELECT id FROM opd LIMIT 1");
        $stmt->execute();
        $opd = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($opd) {
            return createUserAssignment($conn, $user_id, $opd['id'], $role_name);
        }
        return false;
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Setup user with UK access
 */
function setupUserUKAccess($conn, $user_id, $uk_id) {
    try {
        // Get UK's OPD
        $stmt = $conn->prepare("SELECT opd_id FROM unit_kearsipan WHERE id = ?");
        $stmt->execute([$uk_id]);
        $uk = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$uk) return false;
        
        // Set assignment with new system
        return setUserAssignment($conn, $user_id, $uk['opd_id'], 'penanggungjawab_uk');
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Setup user with UP access
 */
function setupUserUPAccess($conn, $user_id, $up_id) {
    try {
        // Get UP's OPD
        $stmt = $conn->prepare("SELECT opd_id FROM unit_pengolah WHERE id = ?");
        $stmt->execute([$up_id]);
        $up = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$up) return false;
        
        // Set assignment with new system
        return setUserAssignment($conn, $user_id, $up['opd_id'], 'penanggungjawab_up');
    } catch (Exception $e) {
        return false;
    }
}
?>
