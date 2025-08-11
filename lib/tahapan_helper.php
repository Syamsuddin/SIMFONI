<?php
/**
 * Filename   : tahapan_helper.php
 * Description: Helper functions untuk mengelola tahapan evaluasi
 * Author     : Sistem Simfoni
 * Version    : 1.0.0
 * Created    : 2025-08-06
 * Path       : /lib/tahapan_helper.php
 * 
 * Features:
 * - Ambil tahapan berdasarkan berbagai kriteria
 * - Validasi akses tahapan berdasarkan role
 * - Generate workflow breadcrumb
 * - Check permission untuk setiap tahapan
 */

require_once __DIR__ . '/config.php';

/**
 * Ambil semua tahapan yang aktif, diurutkan berdasarkan urutan
 */
function getAllActiveTahapan() {
    global $conn;
    
    if (!$conn) {
        error_log("Database connection not available in getAllActiveTahapan");
        return [];
    }
    
    try {
        $stmt = $conn->prepare("
            SELECT * FROM tahapan 
            WHERE is_active = 1 
            ORDER BY urutan ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("Error in getAllActiveTahapan: " . $e->getMessage());
        return [];
    }
}

/**
 * Ambil tahapan berdasarkan ID
 */
function getTahapanById($tahapan_id) {
    global $conn;
    
    if (!$conn) {
        error_log("Database connection not available in getTahapanById");
        return false;
    }
    
    try {
        $stmt = $conn->prepare("SELECT * FROM tahapan WHERE id = ? AND is_active = 1");
        $stmt->execute([$tahapan_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("Error in getTahapanById: " . $e->getMessage());
        return false;
    }
}

/**
 * Ambil tahapan berdasarkan kode tahapan
 */
function getTahapanByKode($kode_tahapan) {
    global $conn;
    
    if (!$conn) {
        error_log("Database connection not available in getTahapanByKode");
        return false;
    }
    
    try {
        $stmt = $conn->prepare("SELECT * FROM tahapan WHERE kode_tahapan = ? AND is_active = 1");
        $stmt->execute([$kode_tahapan]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("Error in getTahapanByKode: " . $e->getMessage());
        return false;
    }
}

/**
 * Ambil tahapan yang dapat diakses oleh role tertentu
 */
function getTahapanByRole($user_role) {
    global $conn;
    
    if (!$conn) {
        error_log("Database connection not available in getTahapanByRole");
        return [];
    }
    
    try {
        $stmt = $conn->prepare("
            SELECT * FROM tahapan 
            WHERE is_active = 1 
            AND (
                access_roles IS NULL 
                OR access_roles = '' 
                OR FIND_IN_SET(?, access_roles) > 0
            )
            ORDER BY urutan ASC
        ");
        $stmt->execute([$user_role]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("Error in getTahapanByRole: " . $e->getMessage());
        return [];
    }
}

/**
 * Cek apakah user memiliki akses ke tahapan tertentu
 */
function hasAccessToTahapan($tahapan_id, $user_role) {
    $tahapan = getTahapanById($tahapan_id);
    
    if (!$tahapan) {
        return false;
    }
    
    // Jika access_roles kosong, berarti semua role bisa akses
    if (empty($tahapan['access_roles'])) {
        return true;
    }
    
    $allowed_roles = explode(',', $tahapan['access_roles']);
    $allowed_roles = array_map('trim', $allowed_roles);
    
    return in_array($user_role, $allowed_roles);
}

/**
 * Ambil tahapan selanjutnya berdasarkan urutan
 */
function getNextTahapan($current_tahapan_id) {
    global $conn;
    
    if (!$conn) {
        error_log("Database connection not available in getNextTahapan");
        return false;
    }
    
    try {
        $current = getTahapanById($current_tahapan_id);
        if (!$current) return false;
        
        $stmt = $conn->prepare("
            SELECT * FROM tahapan 
            WHERE urutan > ? AND is_active = 1 
            ORDER BY urutan ASC 
            LIMIT 1
        ");
        $stmt->execute([$current['urutan']]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("Error in getNextTahapan: " . $e->getMessage());
        return false;
    }
}

/**
 * Ambil tahapan sebelumnya berdasarkan urutan
 */
function getPreviousTahapan($current_tahapan_id) {
    global $conn;
    
    if (!$conn) {
        error_log("Database connection not available in getPreviousTahapan");
        return false;
    }
    
    try {
        $current = getTahapanById($current_tahapan_id);
        if (!$current) return false;
        
        $stmt = $conn->prepare("
            SELECT * FROM tahapan 
            WHERE urutan < ? AND is_active = 1 
            ORDER BY urutan DESC 
            LIMIT 1
        ");
        $stmt->execute([$current['urutan']]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("Error in getPreviousTahapan: " . $e->getMessage());
        return false;
    }
}

/**
 * Generate breadcrumb untuk workflow tahapan
 */
function generateWorkflowBreadcrumb($current_tahapan_id) {
    $all_tahapan = getAllActiveTahapan();
    $current = getTahapanById($current_tahapan_id);
    
    if (!$current) {
        return '';
    }
    
    $breadcrumb = '<nav aria-label="Workflow Breadcrumb">';
    $breadcrumb .= '<ol class="breadcrumb">';
    
    foreach ($all_tahapan as $index => $tahapan) {
        $is_current = ($tahapan['id'] == $current_tahapan_id);
        $is_completed = ($tahapan['urutan'] < $current['urutan']);
        
        $class = 'breadcrumb-item';
        if ($is_current) {
            $class .= ' active';
        }
        
        $breadcrumb .= '<li class="' . $class . '">';
        
        if ($is_completed) {
            $breadcrumb .= '<i class="material-icons text-success me-1" style="font-size: 16px;">check_circle</i>';
        } elseif ($is_current) {
            $breadcrumb .= '<i class="material-icons text-' . $tahapan['color_theme'] . ' me-1" style="font-size: 16px;">' . $tahapan['icon'] . '</i>';
        } else {
            $breadcrumb .= '<i class="material-icons text-muted me-1" style="font-size: 16px;">radio_button_unchecked</i>';
        }
        
        $breadcrumb .= htmlspecialchars($tahapan['nama_tahapan']);
        $breadcrumb .= '</li>';
    }
    
    $breadcrumb .= '</ol>';
    $breadcrumb .= '</nav>';
    
    return $breadcrumb;
}

/**
 * Cek permission untuk tahapan tertentu
 */
function checkTahapanPermissions($tahapan_id, $permission_type) {
    $tahapan = getTahapanById($tahapan_id);
    
    if (!$tahapan) {
        return false;
    }
    
    switch ($permission_type) {
        case 'edit_answers':
            return (bool) $tahapan['can_edit_answers'];
        case 'upload_files':
            return (bool) $tahapan['can_upload_files'];
        case 'add_notes':
            return (bool) $tahapan['can_add_notes'];
        default:
            return false;
    }
}

/**
 * Generate card header dengan styling sesuai tahapan
 */
function generateTahapanCardHeader($tahapan, $title = null) {
    if (!$tahapan) return '';
    
    $display_title = $title ?: $tahapan['nama_tahapan'];
    $color = $tahapan['color_theme'] ?: 'primary';
    $icon = $tahapan['icon'] ?: 'assignment';
    
    return '<div class="card-header bg-' . $color . ' text-white">
                <div class="d-flex align-items-center">
                    <i class="material-icons me-2">' . $icon . '</i>
                    <h5 class="mb-0">' . htmlspecialchars($display_title) . '</h5>
                </div>
                ' . ($tahapan['deskripsi'] ? '<small class="mt-1 d-block opacity-75">' . htmlspecialchars($tahapan['deskripsi']) . '</small>' : '') . '
            </div>';
}

/**
 * Generate status badge untuk tahapan
 */
function generateTahapanStatusBadge($tahapan, $is_current = false, $is_completed = false) {
    if (!$tahapan) return '';
    
    if ($is_completed) {
        return '<span class="badge bg-success"><i class="material-icons" style="font-size: 14px;">check_circle</i> Selesai</span>';
    } elseif ($is_current) {
        return '<span class="badge bg-' . $tahapan['color_theme'] . '"><i class="material-icons" style="font-size: 14px;">' . $tahapan['icon'] . '</i> Sedang Berlangsung</span>';
    } else {
        return '<span class="badge bg-secondary"><i class="material-icons" style="font-size: 14px;">schedule</i> Menunggu</span>';
    }
}

/**
 * Ambil informasi workflow untuk tahapan tertentu
 */
function getWorkflowInfo($tahapan_id) {
    $tahapan = getTahapanById($tahapan_id);
    
    if (!$tahapan) {
        return false;
    }
    
    return [
        'tahapan' => $tahapan,
        'can_edit_answers' => (bool) $tahapan['can_edit_answers'],
        'can_upload_files' => (bool) $tahapan['can_upload_files'],
        'can_add_notes' => (bool) $tahapan['can_add_notes'],
        'workflow_type' => $tahapan['workflow_type'],
        'color_theme' => $tahapan['color_theme'],
        'icon' => $tahapan['icon'],
        'next_tahapan' => getNextTahapan($tahapan_id),
        'previous_tahapan' => getPreviousTahapan($tahapan_id)
    ];
}

/**
 * Validate tahapan workflow sequence
 */
function validateWorkflowSequence($from_tahapan_id, $to_tahapan_id) {
    $from_tahapan = getTahapanById($from_tahapan_id);
    $to_tahapan = getTahapanById($to_tahapan_id);
    
    if (!$from_tahapan || !$to_tahapan) {
        return false;
    }
    
    // Cek apakah transisi valid (hanya bisa maju ke tahapan berikutnya)
    return ($to_tahapan['urutan'] == $from_tahapan['urutan'] + 1);
}
