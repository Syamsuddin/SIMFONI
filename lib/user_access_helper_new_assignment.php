<?php
/**
 * SIMFONI - user_access_helper_new_assignment.php
 * 
 * Helper functions untuk user_access_helper_new_assignment.
 * 
 * @filename    user_access_helper_new_assignment.php
 * @description Helper functions untuk user_access_helper_new_assignment
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.2
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

/**
 * Get current active year ID
 */
function getCurrentTahunId($conn) {
    try {
        // Check if tahun table exists first
        $stmt = $conn->query("SHOW TABLES LIKE 'tahun'");
        if ($stmt->rowCount() == 0) {
            return null; // Table doesn't exist
        }
        
        $stmt = $conn->prepare("SELECT id FROM tahun WHERE aktif = 1 LIMIT 1");
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['id'] : null;
    } catch (Exception $e) {
        return null;
    }
}

/**
 * Get user's level/role from levels table
 */
function getUserLevel($conn, $user_id) {
    try {
        // Check if required tables exist
        $stmt = $conn->query("SHOW TABLES LIKE 'users'");
        if ($stmt->rowCount() == 0) return null;
        
        $stmt = $conn->query("SHOW TABLES LIKE 'levels'");
        if ($stmt->rowCount() == 0) return null;
        
        $stmt = $conn->prepare("
            SELECT l.nama_level 
            FROM users u 
            JOIN levels l ON u.level_id = l.id 
            WHERE u.id = ? AND u.status = 'aktif'
        ");
        $stmt->execute([$user_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['nama_level'] : null;
    } catch (Exception $e) {
        return null;
    }
}

/**
 * Get user's OPD assignments for current year
 */
function getUserOpdAssignments($conn, $user_id, $tahun_id = null) {
    try {
        if ($tahun_id === null) {
            $tahun_id = getCurrentTahunId($conn);
        }
        
        $stmt = $conn->prepare("
            SELECT uoa.*, o.nama_opd, o.singkatan,
                   CASE WHEN uoa.up_id IS NOT NULL THEN up.nama_unit ELSE NULL END as nama_up
            FROM user_opd_assignments uoa
            JOIN opd o ON uoa.opd_id = o.id
            LEFT JOIN unit_pengolah up ON uoa.up_id = up.id
            WHERE uoa.user_id = ? AND uoa.tahun_id = ?
            ORDER BY o.nama_opd
        ");
        $stmt->execute([$user_id, $tahun_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Get user's accessible UK units based on new assignment system
 */
function getUserAccessibleUK($conn, $user_id, $tahun_id = null) {
    try {
        $level = getUserLevel($conn, $user_id);
        if ($tahun_id === null) {
            $tahun_id = getCurrentTahunId($conn);
        }
        
        switch($level) {
            case 'admin':
                // Admin: Access to all UK
                $stmt = $conn->prepare("
                    SELECT uk.id, uk.nama_unit, uk.alamat, uk.opd_id, uk.penanggung_jawab,
                           o.nama_opd, o.singkatan
                    FROM unit_kearsipan uk
                    JOIN opd o ON uk.opd_id = o.id
                    WHERE uk.aktif = 1
                    ORDER BY o.nama_opd
                ");
                $stmt->execute();
                break;
                
            case 'auditor':
                // Auditor: Access to UK in assigned OPDs
                $stmt = $conn->prepare("
                    SELECT uk.id, uk.nama_unit, uk.alamat, uk.opd_id, uk.penanggung_jawab,
                           o.nama_opd, o.singkatan
                    FROM unit_kearsipan uk
                    JOIN opd o ON uk.opd_id = o.id
                    JOIN user_opd_assignments uoa ON uoa.opd_id = uk.opd_id
                    WHERE uoa.user_id = ? AND uoa.role_in_opd = 'auditor' 
                          AND uoa.tahun_id = ? AND uk.aktif = 1
                    ORDER BY o.nama_opd
                ");
                $stmt->execute([$user_id, $tahun_id]);
                break;
                
            case 'penanggungjawab_uk':
                // PJ UK: Access to assigned UK only
                $stmt = $conn->prepare("
                    SELECT uk.id, uk.nama_unit, uk.alamat, uk.opd_id, uk.penanggung_jawab,
                           o.nama_opd, o.singkatan
                    FROM unit_kearsipan uk
                    JOIN opd o ON uk.opd_id = o.id
                    JOIN user_opd_assignments uoa ON uoa.opd_id = uk.opd_id
                    WHERE uoa.user_id = ? AND uoa.role_in_opd = 'penanggungjawab_uk' 
                          AND uoa.tahun_id = ? AND uk.aktif = 1
                    ORDER BY o.nama_opd
                ");
                $stmt->execute([$user_id, $tahun_id]);
                break;
                
            case 'penanggungjawab_up':
                // PJ UP: No direct UK access, but might need for context
                return [];
                
            default:
                return [];
        }
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Get user's accessible UP units based on new assignment system
 */
function getUserAccessibleUP($conn, $user_id, $tahun_id = null) {
    try {
        $level = getUserLevel($conn, $user_id);
        if ($tahun_id === null) {
            $tahun_id = getCurrentTahunId($conn);
        }
        
        switch($level) {
            case 'admin':
                // Admin: Access to all UP
                $stmt = $conn->prepare("
                    SELECT up.id, up.nama_unit, up.alamat, up.opd_id, up.penanggung_jawab,
                           o.nama_opd, o.singkatan
                    FROM unit_pengolah up
                    JOIN opd o ON up.opd_id = o.id
                    WHERE up.aktif = 1
                    ORDER BY o.nama_opd, up.nama_unit
                ");
                $stmt->execute();
                break;
                
            case 'auditor':
                // Auditor: Access to UP in assigned OPDs
                $stmt = $conn->prepare("
                    SELECT up.id, up.nama_unit, up.alamat, up.opd_id, up.penanggung_jawab,
                           o.nama_opd, o.singkatan
                    FROM unit_pengolah up
                    JOIN opd o ON up.opd_id = o.id
                    JOIN user_opd_assignments uoa ON uoa.opd_id = up.opd_id
                    WHERE uoa.user_id = ? AND uoa.role_in_opd = 'auditor' 
                          AND uoa.tahun_id = ? AND up.aktif = 1
                    ORDER BY o.nama_opd, up.nama_unit
                ");
                $stmt->execute([$user_id, $tahun_id]);
                break;
                
            case 'penanggungjawab_uk':
                // PJ UK: No direct UP access, but might need for context
                return [];
                
            case 'penanggungjawab_up':
                // PJ UP: Access to assigned UP only
                $stmt = $conn->prepare("
                    SELECT up.id, up.nama_unit, up.alamat, up.opd_id, up.penanggung_jawab,
                           o.nama_opd, o.singkatan
                    FROM unit_pengolah up
                    JOIN opd o ON up.opd_id = o.id
                    JOIN user_opd_assignments uoa ON uoa.up_id = up.id
                    WHERE uoa.user_id = ? AND uoa.role_in_opd = 'penanggungjawab_up' 
                          AND uoa.tahun_id = ? AND up.aktif = 1
                    ORDER BY o.nama_opd, up.nama_unit
                ");
                $stmt->execute([$user_id, $tahun_id]);
                break;
                
            default:
                return [];
        }
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Get user's accessible OPDs (for auditors primarily)
 */
function getUserAccessibleOPD($conn, $user_id, $tahun_id = null) {
    try {
        $level = getUserLevel($conn, $user_id);
        if ($tahun_id === null) {
            $tahun_id = getCurrentTahunId($conn);
        }
        
        switch($level) {
            case 'admin':
                // Admin: Access to all OPD
                $stmt = $conn->prepare("
                    SELECT id, nama_opd, singkatan, alamat
                    FROM opd
                    ORDER BY nama_opd
                ");
                $stmt->execute();
                break;
                
            case 'auditor':
                // Auditor: Access to assigned OPDs
                $stmt = $conn->prepare("
                    SELECT o.id, o.nama_opd, o.singkatan, o.alamat
                    FROM opd o
                    JOIN user_opd_assignments uoa ON uoa.opd_id = o.id
                    WHERE uoa.user_id = ? AND uoa.role_in_opd = 'auditor' AND uoa.tahun_id = ?
                    ORDER BY o.nama_opd
                ");
                $stmt->execute([$user_id, $tahun_id]);
                break;
                
            case 'penanggungjawab_uk':
                // PJ UK: Access to OPD where UK is assigned
                $stmt = $conn->prepare("
                    SELECT o.id, o.nama_opd, o.singkatan, o.alamat
                    FROM opd o
                    JOIN user_opd_assignments uoa ON uoa.opd_id = o.id
                    WHERE uoa.user_id = ? AND uoa.role_in_opd = 'penanggungjawab_uk' AND uoa.tahun_id = ?
                    ORDER BY o.nama_opd
                ");
                $stmt->execute([$user_id, $tahun_id]);
                break;
                
            case 'penanggungjawab_up':
                // PJ UP: Access to OPD where UP is assigned
                $stmt = $conn->prepare("
                    SELECT o.id, o.nama_opd, o.singkatan, o.alamat
                    FROM opd o
                    JOIN user_opd_assignments uoa ON uoa.opd_id = o.id
                    WHERE uoa.user_id = ? AND uoa.role_in_opd = 'penanggungjawab_up' AND uoa.tahun_id = ?
                    ORDER BY o.nama_opd
                ");
                $stmt->execute([$user_id, $tahun_id]);
                break;
                
            default:
                return [];
        }
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Check if user has access to specific UK
 */
function userHasAccessToUK($conn, $user_id, $uk_id, $tahun_id = null) {
    $accessibleUKs = getUserAccessibleUK($conn, $user_id, $tahun_id);
    foreach ($accessibleUKs as $uk) {
        if ($uk['id'] == $uk_id) {
            return true;
        }
    }
    return false;
}

/**
 * Check if user has access to specific UP
 */
function userHasAccessToUP($conn, $user_id, $up_id, $tahun_id = null) {
    $accessibleUPs = getUserAccessibleUP($conn, $user_id, $tahun_id);
    foreach ($accessibleUPs as $up) {
        if ($up['id'] == $up_id) {
            return true;
        }
    }
    return false;
}

/**
 * Check if user has access to specific OPD
 */
function userHasAccessToOPD($conn, $user_id, $opd_id, $tahun_id = null) {
    $accessibleOPDs = getUserAccessibleOPD($conn, $user_id, $tahun_id);
    foreach ($accessibleOPDs as $opd) {
        if ($opd['id'] == $opd_id) {
            return true;
        }
    }
    return false;
}

/**
 * Get assignment summary for user (for admin/management purposes)
 */
function getUserAssignmentSummary($conn, $user_id, $tahun_id = null) {
    try {
        if ($tahun_id === null) {
            $tahun_id = getCurrentTahunId($conn);
        }
        
        $assignments = getUserOpdAssignments($conn, $user_id, $tahun_id);
        $level = getUserLevel($conn, $user_id);
        
        return [
            'user_id' => $user_id,
            'level' => $level,
            'tahun_id' => $tahun_id,
            'assignments' => $assignments,
            'accessible_opd_count' => count(getUserAccessibleOPD($conn, $user_id, $tahun_id)),
            'accessible_uk_count' => count(getUserAccessibleUK($conn, $user_id, $tahun_id)),
            'accessible_up_count' => count(getUserAccessibleUP($conn, $user_id, $tahun_id))
        ];
    } catch (Exception $e) {
        return null;
    }
}

/**
 * Helper function to create new assignment
 */
function createUserAssignment($conn, $user_id, $opd_id, $role_in_opd, $up_id = null, $tahun_id = null) {
    try {
        if ($tahun_id === null) {
            $tahun_id = getCurrentTahunId($conn);
        }
        
        // Validate role and up_id combination
        if ($role_in_opd === 'penanggungjawab_up' && $up_id === null) {
            throw new Exception("UP ID required for penanggungjawab_up role");
        }
        if ($role_in_opd !== 'penanggungjawab_up' && $up_id !== null) {
            throw new Exception("UP ID should be null for non-penanggungjawab_up roles");
        }
        
        $stmt = $conn->prepare("
            INSERT INTO user_opd_assignments (user_id, opd_id, role_in_opd, up_id, tahun_id)
            VALUES (?, ?, ?, ?, ?)
        ");
        
        return $stmt->execute([$user_id, $opd_id, $role_in_opd, $up_id, $tahun_id]);
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Helper function to remove assignment
 */
function removeUserAssignment($conn, $user_id, $tahun_id = null) {
    try {
        if ($tahun_id === null) {
            $tahun_id = getCurrentTahunId($conn);
        }
        
        $stmt = $conn->prepare("
            DELETE FROM user_opd_assignments 
            WHERE user_id = ? AND tahun_id = ?
        ");
        
        return $stmt->execute([$user_id, $tahun_id]);
    } catch (Exception $e) {
        return false;
    }
}

?>
