<?php
/**
 * SIMFONI - ajax_user_assignments.php
 * 
 * Master data management - ajax_user_assignments.
 * 
 * @filename    ajax_user_assignments.php
 * @description Master data management - ajax_user_assignments
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../lib/config.php';
require_once __DIR__ . '/../../lib/user_access_helper_new_assignment.php';

header('Content-Type: application/json');

// Check if user is admin
$user_level = getUserLevel($conn, $_SESSION['user_id']);
if ($user_level !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit();
}

$action = $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'load':
            $tahun_id = $_POST['tahun_id'] ?? getCurrentTahunId($conn);
            
            $stmt = $conn->prepare("
                SELECT uoa.id, uoa.user_id, uoa.opd_id, uoa.role_in_opd, uoa.up_id, uoa.tahun_id,
                       u.username, u.nama_lengkap, l.nama_level,
                       o.nama_opd, o.singkatan,
                       up.nama_unit as nama_up,
                       t.tahun
                FROM user_opd_assignments uoa
                JOIN users u ON uoa.user_id = u.id
                JOIN levels l ON u.level_id = l.id
                JOIN opd o ON uoa.opd_id = o.id
                LEFT JOIN unit_pengolah up ON uoa.up_id = up.id
                JOIN tahun t ON uoa.tahun_id = t.id
                WHERE uoa.tahun_id = ?
                ORDER BY u.nama_lengkap, o.nama_opd
            ");
            $stmt->execute([$tahun_id]);
            $assignments = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode(['data' => $assignments]);
            break;

        case 'save':
            $id = $_POST['id'] ?? null;
            $user_id = $_POST['user_id'];
            $opd_id = $_POST['opd_id'];
            $role_in_opd = $_POST['role_in_opd'];
            $up_id = $_POST['up_id'] ?: null;
            $tahun_id = $_POST['tahun_id'];
            
            // Validate required fields
            if (!$user_id || !$opd_id || !$role_in_opd || !$tahun_id) {
                throw new Exception('Data tidak lengkap');
            }
            
            // Validate business rules
            if ($role_in_opd === 'penanggungjawab_up' && !$up_id) {
                throw new Exception('Unit Pengolah wajib dipilih untuk role Penanggungjawab UP');
            }
            
            if ($role_in_opd !== 'penanggungjawab_up' && $up_id) {
                throw new Exception('Unit Pengolah hanya untuk role Penanggungjawab UP');
            }
            
            $conn->beginTransaction();
            
            if ($id) {
                // Update existing assignment
                $stmt = $conn->prepare("
                    UPDATE user_opd_assignments 
                    SET user_id = ?, opd_id = ?, role_in_opd = ?, up_id = ?, tahun_id = ?, updated_at = NOW()
                    WHERE id = ?
                ");
                $stmt->execute([$user_id, $opd_id, $role_in_opd, $up_id, $tahun_id, $id]);
            } else {
                // Check for existing assignment conflicts
                
                // 1. Check if user already has assignment for this year (except for auditor)
                if ($role_in_opd !== 'auditor') {
                    $check_stmt = $conn->prepare("
                        SELECT COUNT(*) FROM user_opd_assignments 
                        WHERE user_id = ? AND tahun_id = ?
                    ");
                    $check_stmt->execute([$user_id, $tahun_id]);
                    if ($check_stmt->fetchColumn() > 0) {
                        throw new Exception('User sudah memiliki assignment untuk tahun ini');
                    }
                }
                
                // 2. Check if UK already has penanggungjawab for this year
                if ($role_in_opd === 'penanggungjawab_uk') {
                    $check_stmt = $conn->prepare("
                        SELECT COUNT(*) FROM user_opd_assignments 
                        WHERE opd_id = ? AND role_in_opd = 'penanggungjawab_uk' AND tahun_id = ?
                    ");
                    $check_stmt->execute([$opd_id, $tahun_id]);
                    if ($check_stmt->fetchColumn() > 0) {
                        throw new Exception('OPD ini sudah memiliki Penanggungjawab UK untuk tahun ini');
                    }
                }
                
                // 3. Check if UP already has penanggungjawab for this year
                if ($role_in_opd === 'penanggungjawab_up' && $up_id) {
                    $check_stmt = $conn->prepare("
                        SELECT COUNT(*) FROM user_opd_assignments 
                        WHERE up_id = ? AND tahun_id = ?
                    ");
                    $check_stmt->execute([$up_id, $tahun_id]);
                    if ($check_stmt->fetchColumn() > 0) {
                        throw new Exception('Unit Pengolah ini sudah memiliki penanggungjawab untuk tahun ini');
                    }
                }
                
                // Insert new assignment
                $stmt = $conn->prepare("
                    INSERT INTO user_opd_assignments (user_id, opd_id, role_in_opd, up_id, tahun_id, created_at, updated_at)
                    VALUES (?, ?, ?, ?, ?, NOW(), NOW())
                ");
                $stmt->execute([$user_id, $opd_id, $role_in_opd, $up_id, $tahun_id]);
            }
            
            $conn->commit();
            echo json_encode(['success' => true, 'message' => 'Assignment berhasil disimpan']);
            break;

        case 'delete':
            $id = $_POST['id'];
            
            if (!$id) {
                throw new Exception('ID assignment tidak valid');
            }
            
            $stmt = $conn->prepare("DELETE FROM user_opd_assignments WHERE id = ?");
            $stmt->execute([$id]);
            
            echo json_encode(['success' => true, 'message' => 'Assignment berhasil dihapus']);
            break;

        case 'get_ups_by_opd':
            $opd_id = $_POST['opd_id'];
            
            if (!$opd_id) {
                throw new Exception('OPD ID tidak valid');
            }
            
            $stmt = $conn->prepare("
                SELECT id, nama_unit 
                FROM unit_pengolah 
                WHERE opd_id = ? AND aktif = 1 
                ORDER BY nama_unit
            ");
            $stmt->execute([$opd_id]);
            $ups = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode(['success' => true, 'data' => $ups]);
            break;

        case 'get_assignment':
            $id = $_POST['id'];
            
            $stmt = $conn->prepare("
                SELECT * FROM user_opd_assignments WHERE id = ?
            ");
            $stmt->execute([$id]);
            $assignment = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($assignment) {
                echo json_encode(['success' => true, 'data' => $assignment]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Assignment tidak ditemukan']);
            }
            break;

        default:
            throw new Exception('Action tidak valid');
    }

} catch (Exception $e) {
    if ($conn->inTransaction()) {
        $conn->rollback();
    }
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
