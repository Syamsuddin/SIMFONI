<?php
/**
 * SIMFONI - save_data_umum_up.php (Handler Module)
 * 
 * Handler untuk menyimpan Data Umum Unit Pengolah
 * Dipanggil oleh form data_umum_up.php via AJAX
 */

header('Content-Type: application/json');

// Validasi method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Include database connection
require_once __DIR__ . '/../../../lib/config.php';
require_once __DIR__ . '/../../../lib/role_auth.php';

$pdo = $db;

// Validasi database connection
if (!($pdo instanceof PDO)) {
    echo json_encode(['success' => false, 'message' => 'Database connection error']);
    exit;
}

// Initialize authentication
$auth = new RoleBasedAuth($pdo);

// Validasi authentication
if (!$auth->isAuthenticated()) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

// Get user context
$userContext = $auth->getCurrentUserContext();

// Role-based access control
$allowedRoles = ['auditor', 'admin', 'super_admin'];
if (!in_array($userContext['role'], $allowedRoles)) {
    echo json_encode(['success' => false, 'message' => 'Insufficient permissions']);
    exit;
}

try {
    // Validasi required fields
    $requiredFields = ['kode_opd', 'tahun', 'nama_unit', 'nama_penanggung_jawab'];
    foreach ($requiredFields as $field) {
        if (!isset($_POST[$field]) || trim($_POST[$field]) === '') {
            echo json_encode(['success' => false, 'message' => "Field $field harus diisi"]);
            exit;
        }
    }
    
    // Sanitize input data
    $data = [
        'opd_id' => (int)$_POST['kode_opd'],
        'tahun_id' => (int)$_POST['tahun'], // Menggunakan tahun sebagai ID sementara
        'nama_unit' => trim($_POST['nama_unit']),
        'alamat_unit' => trim($_POST['alamat_unit'] ?? ''),
        'nama_penanggung_jawab' => trim($_POST['nama_penanggung_jawab']),
        'jumlah_arsiparis' => (int)($_POST['jumlah_arsiparis'] ?? 0),
        'jumlah_pengelola_arsip' => (int)($_POST['jumlah_pengelola_arsip'] ?? 0),
        'jumlah_pengguna_arsip' => (int)($_POST['jumlah_pengguna_arsip'] ?? 0),
        'volume_arsip_aktif' => (int)($_POST['volume_arsip_aktif'] ?? 0),
        'jumlah_arsip_aktif_terdaftar' => (int)($_POST['jumlah_arsip_aktif_terdaftar'] ?? 0),
        'tahun_arsip_aktif_tertua' => trim($_POST['tahun_arsip_aktif_tertua'] ?? ''),
        'nama_narahubung' => trim($_POST['nama_narahubung'] ?? ''),
        'nomor_hp' => trim($_POST['nomor_hp'] ?? ''),
        'arsip_vital' => trim($_POST['arsip_vital'] ?? ''),
        'arsip_terjaga' => trim($_POST['arsip_terjaga'] ?? ''),
        'arsip_non_teks' => trim($_POST['arsip_non_teks'] ?? ''),
        'naskah_dinas_khas' => trim($_POST['naskah_dinas_khas'] ?? '')
    ];
    
    // Check if record exists
    $checkStmt = $pdo->prepare("
        SELECT id FROM data_umum_up 
        WHERE opd_id = ?
    ");
    $checkStmt->execute([$data['opd_id']]);
    $existingRecord = $checkStmt->fetch();
    
    if ($existingRecord) {
        // Update existing record
        $updateStmt = $pdo->prepare("
            UPDATE data_umum_up SET
                nama_unit = ?,
                alamat_unit = ?,
                nama_penanggung_jawab = ?,
                jumlah_arsiparis = ?,
                jumlah_pengelola_arsip = ?,
                jumlah_pengguna_arsip = ?,
                volume_arsip_aktif = ?,
                jumlah_arsip_aktif_terdaftar = ?,
                tahun_arsip_aktif_tertua = ?,
                nama_narahubung = ?,
                nomor_hp = ?,
                arsip_vital = ?,
                arsip_terjaga = ?,
                arsip_non_teks = ?,
                naskah_dinas_khas = ?
            WHERE opd_id = ?
        ");
        
        $result = $updateStmt->execute([
            $data['nama_unit'],
            $data['alamat_unit'],
            $data['nama_penanggung_jawab'],
            $data['jumlah_arsiparis'],
            $data['jumlah_pengelola_arsip'],
            $data['jumlah_pengguna_arsip'],
            $data['volume_arsip_aktif'],
            $data['jumlah_arsip_aktif_terdaftar'],
            $data['tahun_arsip_aktif_tertua'],
            $data['nama_narahubung'],
            $data['nomor_hp'],
            $data['arsip_vital'],
            $data['arsip_terjaga'],
            $data['arsip_non_teks'],
            $data['naskah_dinas_khas'],
            $data['opd_id']
        ]);
        
        if ($result) {
            echo json_encode([
                'success' => true, 
                'message' => 'Data berhasil diperbarui',
                'action' => 'updated',
                'id' => $existingRecord['id']
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal memperbarui data']);
        }
        
    } else {
        // Insert new record
        $insertStmt = $pdo->prepare("
            INSERT INTO data_umum_up (
                tahun_id, opd_id, nama_unit, alamat_unit, nama_penanggung_jawab, 
                jumlah_arsiparis, jumlah_pengelola_arsip, jumlah_pengguna_arsip, 
                volume_arsip_aktif, jumlah_arsip_aktif_terdaftar, 
                tahun_arsip_aktif_tertua, nama_narahubung, nomor_hp, 
                arsip_vital, arsip_terjaga, arsip_non_teks, naskah_dinas_khas
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $result = $insertStmt->execute([
            $data['tahun_id'],
            $data['opd_id'],
            $data['nama_unit'],
            $data['alamat_unit'],
            $data['nama_penanggung_jawab'],
            $data['jumlah_arsiparis'],
            $data['jumlah_pengelola_arsip'],
            $data['jumlah_pengguna_arsip'],
            $data['volume_arsip_aktif'],
            $data['jumlah_arsip_aktif_terdaftar'],
            $data['tahun_arsip_aktif_tertua'],
            $data['nama_narahubung'],
            $data['nomor_hp'],
            $data['arsip_vital'],
            $data['arsip_terjaga'],
            $data['arsip_non_teks'],
            $data['naskah_dinas_khas']
        ]);
        
        if ($result) {
            echo json_encode([
                'success' => true, 
                'message' => 'Data berhasil disimpan',
                'action' => 'inserted',
                'id' => $pdo->lastInsertId()
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menyimpan data']);
        }
    }
    
} catch (PDOException $e) {
    error_log("Database error in save_data_umum_up.php: " . $e->getMessage());
    echo json_encode([
        'success' => false, 
        'message' => 'Database error: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log("General error in save_data_umum_up.php: " . $e->getMessage());
    echo json_encode([
        'success' => false, 
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>
