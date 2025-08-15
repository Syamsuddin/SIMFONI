<?php
/**
 * SIMFONI - ajax_crud_organisasi.php
 * 
 * Master data management - ajax_crud_organisasi.
 * 
 * @filename    ajax_crud_organisasi.php
 * @description Master data management - ajax_crud_organisasi
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

// Debug mode untuk troubleshooting
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../../lib/config.php';
require_once __DIR__ . '/../../lib/role_auth.php';

// Set header untuk JSON response
header('Content-Type: application/json');

// Debug mode untuk troubleshooting
if (isset($_GET['debug'])) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

// Check authentication - untuk development, bisa di-bypass
if (!isset($is_authenticated) || !$is_authenticated) {
    // Jika tidak authenticated, coba check session manual
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['user_id']) && !isset($_SESSION['username'])) {
        echo json_encode(['success' => false, 'message' => 'Tidak terautentikasi']);
        exit;
    }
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
        // === UNIT KEARSIPAN OPERATIONS ===
        case 'get_uk':
            $opdId = $_POST['opd_id'] ?? '';
            if (empty($opdId)) {
                throw new Exception('OPD ID tidak ditemukan');
            }
            
            // Check if table exists first
            $checkTable = "SHOW TABLES LIKE 'unit_kearsipan'";
            $tableResult = $db->query($checkTable);
            if (!$tableResult || $tableResult->rowCount() == 0) {
                // Table doesn't exist, create it
                $createTable = "CREATE TABLE IF NOT EXISTS `unit_kearsipan` (
                    `id` int(11) NOT NULL AUTO_INCREMENT,
                    `opd_id` int(11) NOT NULL,
                    `nama_unit` varchar(255) NOT NULL,
                    `aktif` tinyint(1) DEFAULT 1,
                    `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
                    `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    KEY `opd_id` (`opd_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
                $db->exec($createTable);
            }
            
            // Check column existence first
            $columns = [];
            $columnCheck = $db->query("SHOW COLUMNS FROM unit_kearsipan");
            while ($col = $columnCheck->fetch()) {
                $columns[] = $col['Field'];
            }
            
            // Build SELECT query based on available columns
            $selectCols = ['id', 'nama_unit', 'aktif'];
            if (in_array('created_at', $columns)) $selectCols[] = 'created_at';
            if (in_array('updated_at', $columns)) $selectCols[] = 'updated_at';
            
            $sql = "SELECT " . implode(', ', $selectCols) . " 
                    FROM unit_kearsipan 
                    WHERE opd_id = ? 
                    ORDER BY nama_unit";
            $stmt = $db->prepare($sql);
            $stmt->execute([$opdId]);
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode([
                'success' => true,
                'data' => $data,
                'message' => 'Data berhasil dimuat'
            ]);
            break;
            
            echo json_encode([
                'success' => true,
                'data' => $data,
                'message' => 'Data berhasil dimuat'
            ]);
            break;
            
        case 'create_uk':
            $opdId = $_POST['opd_id'] ?? '';
            $namaUnit = trim($_POST['nama_unit'] ?? '');
            $aktif = $_POST['aktif'] ?? 1;
            
            if (empty($opdId) || empty($namaUnit)) {
                throw new Exception('Data tidak lengkap');
            }
            
            // Check if UK already exists for this OPD
            $checkSql = "SELECT COUNT(*) FROM unit_kearsipan WHERE opd_id = ? AND nama_unit = ?";
            $checkStmt = $db->prepare($checkSql);
            $checkStmt->execute([$opdId, $namaUnit]);
            if ($checkStmt->fetchColumn() > 0) {
                throw new Exception('Unit Kearsipan dengan nama tersebut sudah ada');
            }
            
            $sql = "INSERT INTO unit_kearsipan (opd_id, nama_unit, aktif) 
                    VALUES (?, ?, ?)";
            $stmt = $db->prepare($sql);
            $result = $stmt->execute([$opdId, $namaUnit, $aktif]);
            
            if ($result) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Unit Kearsipan berhasil ditambahkan'
                ]);
            } else {
                throw new Exception('Gagal menambahkan Unit Kearsipan');
            }
            break;
            
        case 'update_uk':
            $ukId = $_POST['uk_id'] ?? '';
            $namaUnit = trim($_POST['nama_unit'] ?? '');
            $aktif = $_POST['aktif'] ?? 1;
            
            if (empty($ukId) || empty($namaUnit)) {
                throw new Exception('Data tidak lengkap');
            }
            
            // Check if UK name already exists for other records in the same OPD
            $checkSql = "SELECT COUNT(*) FROM unit_kearsipan uk1 
                        WHERE uk1.nama_unit = ? 
                        AND uk1.id != ? 
                        AND uk1.opd_id = (SELECT uk2.opd_id FROM unit_kearsipan uk2 WHERE uk2.id = ?)";
            $checkStmt = $db->prepare($checkSql);
            $checkStmt->execute([$namaUnit, $ukId, $ukId]);
            if ($checkStmt->fetchColumn() > 0) {
                throw new Exception('Unit Kearsipan dengan nama tersebut sudah ada');
            }
            
            $sql = "UPDATE unit_kearsipan 
                    SET nama_unit = ?, aktif = ? 
                    WHERE id = ?";
            $stmt = $db->prepare($sql);
            $result = $stmt->execute([$namaUnit, $aktif, $ukId]);
            
            if ($result) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Unit Kearsipan berhasil diperbarui'
                ]);
            } else {
                throw new Exception('Gagal memperbarui Unit Kearsipan');
            }
            break;
            
        case 'delete_uk':
            $ukId = $_POST['uk_id'] ?? '';
            
            if (empty($ukId)) {
                throw new Exception('ID Unit Kearsipan tidak ditemukan');
            }
            
            // Check if UK is being used in other tables (optional)
            // You can add checks here if needed
            
            $sql = "DELETE FROM unit_kearsipan WHERE id = ?";
            $stmt = $db->prepare($sql);
            $result = $stmt->execute([$ukId]);
            
            if ($result) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Unit Kearsipan berhasil dihapus'
                ]);
            } else {
                throw new Exception('Gagal menghapus Unit Kearsipan');
            }
            break;
            
        // === UNIT PENGOLAH OPERATIONS ===
        case 'get_up':
            $opdId = $_POST['opd_id'] ?? '';
            if (empty($opdId)) {
                throw new Exception('OPD ID tidak ditemukan');
            }
            
            // Check if table exists first
            $checkTable = "SHOW TABLES LIKE 'unit_pengolah'";
            $tableResult = $db->query($checkTable);
            if (!$tableResult || $tableResult->rowCount() == 0) {
                // Table doesn't exist, create it
                $createTable = "CREATE TABLE IF NOT EXISTS `unit_pengolah` (
                    `id` int(11) NOT NULL AUTO_INCREMENT,
                    `opd_id` int(11) NOT NULL,
                    `nama_unit` varchar(255) NOT NULL,
                    `aktif` tinyint(1) DEFAULT 1,
                    `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
                    `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    KEY `opd_id` (`opd_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
                $db->exec($createTable);
            }
            
            // Check column existence first
            $columns = [];
            $columnCheck = $db->query("SHOW COLUMNS FROM unit_pengolah");
            while ($col = $columnCheck->fetch()) {
                $columns[] = $col['Field'];
            }
            
            // Build SELECT query based on available columns
            $selectCols = ['id', 'nama_unit', 'aktif'];
            if (in_array('created_at', $columns)) $selectCols[] = 'created_at';
            if (in_array('updated_at', $columns)) $selectCols[] = 'updated_at';
            
            $sql = "SELECT " . implode(', ', $selectCols) . " 
                    FROM unit_pengolah 
                    WHERE opd_id = ? 
                    ORDER BY nama_unit";
            $stmt = $db->prepare($sql);
            $stmt->execute([$opdId]);
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode([
                'success' => true,
                'data' => $data,
                'message' => 'Data berhasil dimuat'
            ]);
            break;
            
        case 'create_up':
            $opdId = $_POST['opd_id'] ?? '';
            $namaUnit = trim($_POST['nama_unit'] ?? '');
            $aktif = $_POST['aktif'] ?? 1;
            
            if (empty($opdId) || empty($namaUnit)) {
                throw new Exception('Data tidak lengkap');
            }
            
            // Check if UP already exists for this OPD
            $checkSql = "SELECT COUNT(*) FROM unit_pengolah WHERE opd_id = ? AND nama_unit = ?";
            $checkStmt = $db->prepare($checkSql);
            $checkStmt->execute([$opdId, $namaUnit]);
            if ($checkStmt->fetchColumn() > 0) {
                throw new Exception('Unit Pengolah dengan nama tersebut sudah ada');
            }
            
            $sql = "INSERT INTO unit_pengolah (opd_id, nama_unit, aktif) 
                    VALUES (?, ?, ?)";
            $stmt = $db->prepare($sql);
            $result = $stmt->execute([$opdId, $namaUnit, $aktif]);
            
            if ($result) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Unit Pengolah berhasil ditambahkan'
                ]);
            } else {
                throw new Exception('Gagal menambahkan Unit Pengolah');
            }
            break;
            
        case 'update_up':
            $upId = $_POST['up_id'] ?? '';
            $namaUnit = trim($_POST['nama_unit'] ?? '');
            $aktif = $_POST['aktif'] ?? 1;
            
            if (empty($upId) || empty($namaUnit)) {
                throw new Exception('Data tidak lengkap');
            }
            
            // Check if UP name already exists for other records in the same OPD
            $checkSql = "SELECT COUNT(*) FROM unit_pengolah up1 
                        WHERE up1.nama_unit = ? 
                        AND up1.id != ? 
                        AND up1.opd_id = (SELECT up2.opd_id FROM unit_pengolah up2 WHERE up2.id = ?)";
            $checkStmt = $db->prepare($checkSql);
            $checkStmt->execute([$namaUnit, $upId, $upId]);
            if ($checkStmt->fetchColumn() > 0) {
                throw new Exception('Unit Pengolah dengan nama tersebut sudah ada');
            }
            
            $sql = "UPDATE unit_pengolah 
                    SET nama_unit = ?, aktif = ? 
                    WHERE id = ?";
            $stmt = $db->prepare($sql);
            $result = $stmt->execute([$namaUnit, $aktif, $upId]);
            
            if ($result) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Unit Pengolah berhasil diperbarui'
                ]);
            } else {
                throw new Exception('Gagal memperbarui Unit Pengolah');
            }
            break;
            
        case 'delete_up':
            $upId = $_POST['up_id'] ?? '';
            
            if (empty($upId)) {
                throw new Exception('ID Unit Pengolah tidak ditemukan');
            }
            
            // Check if UP is being used in other tables (optional)
            // You can add checks here if needed
            
            $sql = "DELETE FROM unit_pengolah WHERE id = ?";
            $stmt = $db->prepare($sql);
            $result = $stmt->execute([$upId]);
            
            if ($result) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Unit Pengolah berhasil dihapus'
                ]);
            } else {
                throw new Exception('Gagal menghapus Unit Pengolah');
            }
            break;
            
        default:
            throw new Exception('Action tidak dikenal');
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
