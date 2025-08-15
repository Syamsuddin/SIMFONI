<?php
/**
 * SIMFONI - ajax_auditor_assignments.php
 * 
 * Master data management - ajax_auditor_assignments.
 * 
 * @filename    ajax_auditor_assignments.php
 * @description Master data management - ajax_auditor_assignments
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

header('Content-Type: application/json');

require_once __DIR__ . '/../../lib/config.php';
require_once __DIR__ . '/../../lib/role_auth.php';

// Check authentication
$response = ['success' => false, 'message' => 'Unauthorized', 'assignments' => []];

if ($db !== null) {
    $auth = new RoleBasedAuth($db);
    if ($auth->isAuthenticated()) {
        
        $action = $_GET['action'] ?? $_POST['action'] ?? 'get_assignments';
        
        switch ($action) {
            case 'get_assignments':
                $response = getAuditorAssignments($db);
                break;
                
            case 'get_tahun':
                $response = getTahunList($db);
                break;
                
            case 'get_opd_checklist':
                $response = getOPDChecklist($db);
                break;
                
            case 'get_active_year':
                $response = getActiveYear($db);
                break;
                
            case 'save_assignments':
                $response = saveAssignments($db);
                break;
                
            case 'remove_assignment':
                $response = removeAssignment($db);
                break;
                
            case 'export':
                exportAssignments($db);
                exit;
                
            default:
                $response['message'] = 'Invalid action';
        }
    }
}

echo json_encode($response);
exit;

function getAuditorAssignments($db) {
    $auditor_id = isset($_GET['auditor_id']) ? intval($_GET['auditor_id']) : 0;
    
    if ($auditor_id <= 0) {
        return ['success' => false, 'message' => 'ID Auditor tidak valid', 'assignments' => []];
    }

    try {
        // Updated to use user_opd_assignments instead of auditor_assignments
        $sql = "SELECT uoa.id, uoa.user_id, uoa.opd_id, uoa.tahun_id, 
                       'active' as status,  -- user_opd_assignments doesn't have status field
                       uoa.created_at as start_date,
                       NULL as end_date,    -- user_opd_assignments doesn't have end_date
                       '' as notes,         -- user_opd_assignments doesn't have notes field
                       o.nama_opd, o.singkatan as opd_singkatan,
                       t.nama_tahun as tahun,
                       u.nama_lengkap as auditor_name
                FROM user_opd_assignments uoa
                JOIN opd o ON uoa.opd_id = o.id
                JOIN tahun t ON uoa.tahun_id = t.id
                JOIN users u ON uoa.user_id = u.id
                WHERE uoa.user_id = ? AND uoa.role_in_opd = 'auditor'
                ORDER BY t.nama_tahun DESC, o.nama_opd ASC";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([$auditor_id]);
        $assignments = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Format data for frontend
        $formatted_assignments = [];
        foreach ($assignments as $assignment) {
            $formatted_assignments[] = [
                'id' => $assignment['id'],
                'opd_name' => $assignment['nama_opd'],
                'opd_singkatan' => $assignment['opd_singkatan'],
                'tahun' => $assignment['tahun'],
                'status' => $assignment['status'],
                'start_date' => $assignment['start_date'] ? date('d/m/Y', strtotime($assignment['start_date'])) : null,
                'end_date' => $assignment['end_date'] ? date('d/m/Y', strtotime($assignment['end_date'])) : null,
                'notes' => '',          // notes field doesn't exist in user_opd_assignments
                'auditor_name' => $assignment['auditor_name']
            ];
        }
        
        return [
            'success' => true,
            'message' => 'Data berhasil diambil',
            'assignments' => $formatted_assignments
        ];
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => 'Error mengambil data: ' . $e->getMessage(),
            'assignments' => []
        ];
    }
}

function getTahunList($db) {
    try {
        $sql = "SELECT id, tahun FROM tahun ORDER BY tahun DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute();
        $tahun_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return [
            'success' => true,
            'message' => 'Data tahun berhasil diambil',
            'tahun' => $tahun_list
        ];
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => 'Error mengambil data tahun: ' . $e->getMessage(),
            'tahun' => []
        ];
    }
}

function getActiveYear($db) {
    try {
        // Get the current active year or the latest year
        $sql = "SELECT id, nama_tahun as tahun FROM tahun 
                WHERE aktif = 1 
                ORDER BY nama_tahun DESC 
                LIMIT 1";
        $stmt = $db->prepare($sql);
        $stmt->execute();
        $active_year = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // If no active year found, get the latest year
        if (!$active_year) {
            $sql_latest = "SELECT id, nama_tahun as tahun FROM tahun ORDER BY nama_tahun DESC LIMIT 1";
            $stmt_latest = $db->prepare($sql_latest);
            $stmt_latest->execute();
            $active_year = $stmt_latest->fetch(PDO::FETCH_ASSOC);
        }
        
        return [
            'success' => true,
            'message' => 'Data tahun aktif berhasil diambil',
            'active_year' => $active_year
        ];
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => 'Error mengambil data tahun aktif: ' . $e->getMessage(),
            'active_year' => null
        ];
    }
}

function getOPDChecklist($db) {
    $auditor_id = isset($_GET['auditor_id']) ? intval($_GET['auditor_id']) : 0;
    $tahun_id = isset($_GET['tahun_id']) ? intval($_GET['tahun_id']) : 0;
    
    if ($auditor_id <= 0) {
        return ['success' => false, 'message' => 'ID Auditor tidak valid', 'opd_list' => []];
    }

    // If no tahun_id provided, get active year
    if ($tahun_id <= 0) {
        $active_year_response = getActiveYear($db);
        if ($active_year_response['success'] && $active_year_response['active_year']) {
            $tahun_id = intval($active_year_response['active_year']['id']);
        } else {
            return ['success' => false, 'message' => 'Tidak dapat menemukan tahun aktif', 'opd_list' => []];
        }
    }

    try {
        // Updated to use user_opd_assignments instead of auditor_assignments
        $sql = "SELECT o.id, o.nama_opd, o.singkatan, o.alamat,
                       CASE WHEN uoa_current.id IS NOT NULL THEN 1 ELSE 0 END as is_assigned,
                       CASE WHEN uoa_any.id IS NOT NULL THEN 1 ELSE 0 END as is_assigned_to_any,
                       u_assigned.nama_lengkap as assigned_to_auditor
                FROM opd o
                LEFT JOIN user_opd_assignments uoa_current ON o.id = uoa_current.opd_id 
                                                          AND uoa_current.user_id = ? 
                                                          AND uoa_current.tahun_id = ?
                                                          AND uoa_current.role_in_opd = 'auditor'
                LEFT JOIN user_opd_assignments uoa_any ON o.id = uoa_any.opd_id 
                                                      AND uoa_any.tahun_id = ?
                                                      AND uoa_any.role_in_opd = 'auditor'
                LEFT JOIN users u_assigned ON uoa_any.user_id = u_assigned.id
                ORDER BY o.nama_opd ASC";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([$auditor_id, $tahun_id, $tahun_id]);
        $opd_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Convert is_assigned to boolean and check if disabled
        foreach ($opd_list as &$opd) {
            $opd['is_assigned'] = (bool)$opd['is_assigned'];
            $opd['is_assigned_to_any'] = (bool)$opd['is_assigned_to_any'];
            // OPD is disabled if it's assigned to any auditor but not to current auditor
            $opd['is_disabled'] = $opd['is_assigned_to_any'] && !$opd['is_assigned'];
        }
        
        // Get tahun info
        $sql_tahun = "SELECT nama_tahun as tahun FROM tahun WHERE id = ?";
        $stmt_tahun = $db->prepare($sql_tahun);
        $stmt_tahun->execute([$tahun_id]);
        $tahun_info = $stmt_tahun->fetch(PDO::FETCH_ASSOC);
        
        return [
            'success' => true,
            'message' => 'Data OPD berhasil diambil',
            'opd_list' => $opd_list,
            'tahun_id' => $tahun_id,
            'tahun' => $tahun_info ? $tahun_info['tahun'] : 'Unknown'
        ];
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => 'Error mengambil data OPD: ' . $e->getMessage(),
            'opd_list' => []
        ];
    }
}

function saveAssignments($db) {
    $auditor_id = isset($_POST['auditor_id']) ? intval($_POST['auditor_id']) : 0;
    $tahun_id = isset($_POST['tahun_id']) ? intval($_POST['tahun_id']) : 0;
    $opd_ids = isset($_POST['opd_ids']) ? json_decode($_POST['opd_ids'], true) : [];
    
    if ($auditor_id <= 0) {
        return ['success' => false, 'message' => 'ID Auditor tidak valid'];
    }

    try {
        // VALIDATION 1: Check if user is actually an auditor and not admin
        $sql_check_user = "SELECT u.id, u.nama_lengkap, l.nama_level 
                          FROM users u 
                          JOIN levels l ON u.level_id = l.id 
                          WHERE u.id = ? 
                          AND u.status = 'aktif' 
                          AND l.nama_level = 'auditor'
                          AND l.nama_level NOT IN ('admin', 'super_admin')";
        $stmt_check_user = $db->prepare($sql_check_user);
        $stmt_check_user->execute([$auditor_id]);
        $user_data = $stmt_check_user->fetch(PDO::FETCH_ASSOC);
        
        if (!$user_data) {
            return [
                'success' => false, 
                'message' => 'User yang dipilih bukan auditor yang valid atau tidak aktif. Hanya user dengan level "auditor" yang dapat ditugaskan.'
            ];
        }

        // If no tahun_id provided, get active year
        if ($tahun_id <= 0) {
            $active_year_response = getActiveYear($db);
            if ($active_year_response['success'] && $active_year_response['active_year']) {
                $tahun_id = intval($active_year_response['active_year']['id']);
            } else {
                return ['success' => false, 'message' => 'Tidak dapat menemukan tahun aktif'];
            }
        }

        // Get current user ID from session or auth
        $current_user = 1; // Default fallback
        if (isset($_SESSION['user_id'])) {
            $current_user = intval($_SESSION['user_id']);
        }
        
        $db->beginTransaction();
        
        // VALIDATION 2: Check for conflicting assignments (one auditor per OPD rule)
        if (!empty($opd_ids)) {
            $placeholders = str_repeat('?,', count($opd_ids) - 1) . '?';
            $sql_check = "SELECT uoa.opd_id, o.nama_opd, u.nama_lengkap as auditor_name, u.id as auditor_id
                         FROM user_opd_assignments uoa
                         JOIN users u ON uoa.user_id = u.id
                         JOIN opd o ON uoa.opd_id = o.id
                         WHERE uoa.opd_id IN ($placeholders) 
                         AND uoa.tahun_id = ? 
                         AND uoa.user_id != ? 
                         AND uoa.role_in_opd = 'auditor'
                         AND u.status = 'aktif'";
            
            $check_params = array_merge($opd_ids, [$tahun_id, $auditor_id]);
            $stmt_check = $db->prepare($sql_check);
            $stmt_check->execute($check_params);
            $conflicting_assignments = $stmt_check->fetchAll(PDO::FETCH_ASSOC);
            
            if (!empty($conflicting_assignments)) {
                $db->rollBack();
                $conflict_details = [];
                foreach ($conflicting_assignments as $conflict) {
                    $conflict_details[] = "{$conflict['nama_opd']} sudah ditugaskan ke auditor {$conflict['auditor_name']}";
                }
                return [
                    'success' => false,
                    'message' => 'PELANGGARAN ATURAN: Satu OPD hanya boleh ditugaskan ke satu auditor. Konflik ditemukan: ' . implode('; ', $conflict_details)
                ];
            }
        }
        
        // First, remove all existing assignments for this auditor and year
        $sql_delete = "DELETE FROM user_opd_assignments 
                       WHERE user_id = ? AND tahun_id = ? AND role_in_opd = 'auditor'";
        $stmt_delete = $db->prepare($sql_delete);
        $stmt_delete->execute([$auditor_id, $tahun_id]);
        
        // Then, insert new assignments
        if (!empty($opd_ids)) {
            $sql_insert = "INSERT INTO user_opd_assignments 
                          (user_id, opd_id, tahun_id, role_in_opd, created_at, updated_at) 
                          VALUES (?, ?, ?, 'auditor', NOW(), NOW())";
            $stmt_insert = $db->prepare($sql_insert);
            
            foreach ($opd_ids as $opd_id) {
                $stmt_insert->execute([$auditor_id, $opd_id, $tahun_id]);
            }
        }
        
        $db->commit();
        
        return [
            'success' => true,
            'message' => 'Penugasan berhasil disimpan',
            'affected_opd' => count($opd_ids),
            'tahun_id' => $tahun_id
        ];
        
    } catch (Exception $e) {
        $db->rollBack();
        return [
            'success' => false,
            'message' => 'Error menyimpan data: ' . $e->getMessage()
        ];
    }
}

function removeAssignment($db) {
    $assignment_id = isset($_POST['assignment_id']) ? intval($_POST['assignment_id']) : 0;
    
    if ($assignment_id <= 0) {
        return ['success' => false, 'message' => 'ID penugasan tidak valid'];
    }

    try {
        $sql = "DELETE FROM user_opd_assignments WHERE id = ? AND role_in_opd = 'auditor'";
        $stmt = $db->prepare($sql);
        $result = $stmt->execute([$assignment_id]);
        
        if ($result && $stmt->rowCount() > 0) {
            return [
                'success' => true,
                'message' => 'Penugasan berhasil dihapus'
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Penugasan tidak ditemukan atau sudah dihapus'
            ];
        }
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => 'Error menghapus data: ' . $e->getMessage()
        ];
    }
}

function exportAssignments($db) {
    $auditor_id = isset($_GET['auditor_id']) ? intval($_GET['auditor_id']) : 0;
    
    if ($auditor_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID Auditor tidak valid']);
        return;
    }

    try {
        // Updated to use user_opd_assignments instead of auditor_assignments
        $sql = "SELECT u.nama_lengkap as auditor_name, o.nama_opd, o.singkatan, 
                       t.nama_tahun as tahun, 'active' as status, 
                       uoa.created_at as start_date, NULL as end_date, '' as notes
                FROM user_opd_assignments uoa
                JOIN opd o ON uoa.opd_id = o.id
                JOIN tahun t ON uoa.tahun_id = t.id
                JOIN users u ON uoa.user_id = u.id
                WHERE uoa.user_id = ? AND uoa.role_in_opd = 'auditor'
                ORDER BY t.nama_tahun DESC, o.nama_opd ASC";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([$auditor_id]);
        $assignments = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (empty($assignments)) {
            echo json_encode(['success' => false, 'message' => 'Tidak ada data untuk diekspor']);
            return;
        }

        // Set headers for CSV download
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=penugasan_auditor_' . date('Y-m-d') . '.csv');
        
        // Output CSV
        $output = fopen('php://output', 'w');
        
        // Add BOM for UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // CSV headers
        fputcsv($output, [
            'Nama Auditor',
            'Nama OPD', 
            'Singkatan',
            'Tahun',
            'Status',
            'Tanggal Mulai',
            'Tanggal Selesai',
            'Catatan'
        ]);
        
        // CSV data
        foreach ($assignments as $assignment) {
            fputcsv($output, [
                $assignment['auditor_name'],
                $assignment['nama_opd'],
                $assignment['singkatan'],
                $assignment['tahun'],
                $assignment['status'],
                $assignment['start_date'],
                $assignment['end_date'],
                ''                      // notes field doesn't exist in user_opd_assignments
            ]);
        }
        
        fclose($output);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error eksport data: ' . $e->getMessage()]);
    }
}

/**
 * Clean up orphaned auditor assignments for deleted users
 */
function cleanupOrphanedAssignments($db) {
    try {
        $db->beginTransaction();
        
        // Step 1: Find and remove assignments for deleted users (all roles)
        $sql_cleanup_deleted = "DELETE uoa FROM user_opd_assignments uoa
                               LEFT JOIN users u ON uoa.user_id = u.id
                               WHERE u.id IS NULL";
        
        $stmt_cleanup_deleted = $db->prepare($sql_cleanup_deleted);
        $stmt_cleanup_deleted->execute();
        $deleted_users_count = $stmt_cleanup_deleted->rowCount();
        
        // Step 2: Find and remove assignments for inactive users (all roles)
        $sql_cleanup_inactive = "DELETE uoa FROM user_opd_assignments uoa
                                JOIN users u ON uoa.user_id = u.id
                                WHERE u.status = 'nonaktif'";
        
        $stmt_cleanup_inactive = $db->prepare($sql_cleanup_inactive);
        $stmt_cleanup_inactive->execute();
        $inactive_users_count = $stmt_cleanup_inactive->rowCount();
        
        // Step 3: Find and remove auditor assignments for non-auditor users
        $sql_cleanup_wrong_auditors = "DELETE uoa FROM user_opd_assignments uoa
                                      JOIN users u ON uoa.user_id = u.id
                                      JOIN levels l ON u.level_id = l.id
                                      WHERE uoa.role_in_opd = 'auditor'
                                      AND (
                                          l.nama_level != 'auditor'
                                          OR l.nama_level IN ('admin', 'super_admin')
                                      )";
        
        $stmt_cleanup_wrong_auditors = $db->prepare($sql_cleanup_wrong_auditors);
        $stmt_cleanup_wrong_auditors->execute();
        $wrong_auditors_count = $stmt_cleanup_wrong_auditors->rowCount();
        
        $total_deleted = $deleted_users_count + $inactive_users_count + $wrong_auditors_count;
        
        $db->commit();
        
        $cleanup_details = [];
        if ($deleted_users_count > 0) $cleanup_details[] = "{$deleted_users_count} penugasan user yang dihapus";
        if ($inactive_users_count > 0) $cleanup_details[] = "{$inactive_users_count} penugasan user nonaktif";
        if ($wrong_auditors_count > 0) $cleanup_details[] = "{$wrong_auditors_count} penugasan auditor yang salah";
        
        return [
            'success' => true,
            'message' => "Berhasil membersihkan {$total_deleted} penugasan yang tidak valid" . 
                        (!empty($cleanup_details) ? ': ' . implode(', ', $cleanup_details) : ''),
            'deleted_count' => $total_deleted,
            'details' => [
                'deleted_users' => $deleted_users_count,
                'inactive_users' => $inactive_users_count,
                'wrong_auditors' => $wrong_auditors_count
            ]
        ];
        
    } catch (Exception $e) {
        $db->rollBack();
        return [
            'success' => false,
            'message' => 'Error membersihkan data: ' . $e->getMessage()
        ];
    }
}

/**
 * Get auditor assignment violations (multiple auditors per OPD)
 */
function getAssignmentViolations($db) {
    try {
        $sql = "SELECT 
                    o.id as opd_id,
                    o.nama_opd,
                    o.singkatan,
                    COUNT(DISTINCT uoa.user_id) as auditor_count,
                    GROUP_CONCAT(DISTINCT u.nama_lengkap SEPARATOR ', ') as auditor_names,
                    GROUP_CONCAT(DISTINCT u.id SEPARATOR ',') as auditor_ids
                FROM opd o
                JOIN user_opd_assignments uoa ON o.id = uoa.opd_id
                JOIN users u ON uoa.user_id = u.id
                WHERE uoa.role_in_opd = 'auditor'
                  AND u.status = 'aktif'
                GROUP BY o.id, o.nama_opd, o.singkatan
                HAVING COUNT(DISTINCT uoa.user_id) > 1
                ORDER BY auditor_count DESC, o.nama_opd ASC";
                
        $stmt = $db->prepare($sql);
        $stmt->execute();
        $violations = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return [
            'success' => true,
            'violations' => $violations,
            'total_violations' => count($violations)
        ];
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => 'Error mendapatkan data pelanggaran: ' . $e->getMessage()
        ];
    }
}

// Handle cleanup request
if (isset($_POST['action']) && $_POST['action'] === 'cleanup_orphaned') {
    echo json_encode(cleanupOrphanedAssignments($db));
    exit;
}

// Handle get violations request
if (isset($_POST['action']) && $_POST['action'] === 'get_violations') {
    echo json_encode(getAssignmentViolations($db));
    exit;
}
?>
