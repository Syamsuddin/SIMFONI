<?php
/**
 * SIMFONI - ajax_update_organisasi.php
 * 
 * Master data management - ajax_update_organisasi.
 * 
 * @filename    ajax_update_organisasi.php
 * @description Master data management - ajax_update_organisasi
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

require_once __DIR__ . '/../../lib/config.php';
require_once __DIR__ . '/../../lib/role_auth.php';

// Set header untuk JSON response
header('Content-Type: application/json');

// Check authentication
if (!$is_authenticated) {
    echo json_encode(['success' => false, 'message' => 'Tidak terautentikasi']);
    exit;
}

// Check database connection
if (!$db) {
    echo json_encode(['success' => false, 'message' => 'Database tidak terhubung']);
    exit;
}

// Check POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Method tidak diizinkan']);
    exit;
}

// Get action parameter
$action = $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'update_uk':
            $ukId = $_POST['uk_id'] ?? '';
            $namaUnit = trim($_POST['nama_unit'] ?? '');
            
            if (empty($ukId) || empty($namaUnit)) {
                throw new Exception('Data tidak lengkap');
            }
            
            $sql = "UPDATE unit_kearsipan SET nama_unit = ?, updated_at = NOW() WHERE id = ?";
            $stmt = $db->prepare($sql);
            $result = $stmt->execute([$namaUnit, $ukId]);
            
            if ($result) {
                echo json_encode([
                    'success' => true, 
                    'message' => 'Unit Kearsipan berhasil diupdate',
                    'data' => ['uk_id' => $ukId, 'nama_unit' => $namaUnit]
                ]);
            } else {
                throw new Exception('Gagal mengupdate Unit Kearsipan');
            }
            break;
            
        case 'update_up':
            $upId = $_POST['up_id'] ?? '';
            $namaUnit = trim($_POST['nama_unit'] ?? '');
            
            if (empty($upId) || empty($namaUnit)) {
                throw new Exception('Data tidak lengkap');
            }
            
            $sql = "UPDATE unit_pengolah SET nama_unit = ?, updated_at = NOW() WHERE id = ?";
            $stmt = $db->prepare($sql);
            $result = $stmt->execute([$namaUnit, $upId]);
            
            if ($result) {
                echo json_encode([
                    'success' => true, 
                    'message' => 'Unit Pengolah berhasil diupdate',
                    'data' => ['up_id' => $upId, 'nama_unit' => $namaUnit]
                ]);
            } else {
                throw new Exception('Gagal mengupdate Unit Pengolah');
            }
            break;
            
        default:
            throw new Exception('Action tidak valid');
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false, 
        'message' => $e->getMessage()
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'success' => false, 
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>
