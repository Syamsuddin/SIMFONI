<?php
/**
 * SIMFONI - evaluasiMandiri.php (Auditor Module)
 * 
 * Auditor module - Review dan edit hasil evaluasi mandiri Unit Kearsipan
 * 
 * @filename    evaluasiMandiri.php
 * @description Auditor module - evaluasiMandiri with Real Data Integration
 * @author      Syams
 * @created     August 16, 2025
 * @updated     August 19, 2025 - Clean Implementation
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.1
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

require_once __DIR__ . '/../../lib/config.php';
require_once __DIR__ . '/../../lib/role_auth.php';
require_once __DIR__ . '/../../lib/system_context.php';

// Database connection - use global $db variable from config.php
$pdo = $db;

/** @var PDO $pdo */
// Pastikan koneksi database terinisialisasi sebagai PDO
if (!($pdo instanceof PDO)) {
    if (isset($db) && $db instanceof PDO) {
        $pdo = $db;
    } else {
        error_log("Database connection is not available or not PDO instance");
        die("Database connection error");
    }
}

// ========== FORM HANDLERS ==========
// Handle form submissions for UK and UP data

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'save_uk':
            handleSaveUK($pdo);
            break;
        case 'save_up':
            handleSaveUP($pdo);
            break;
        default:
            $error_message = 'Invalid action';
            break;
    }
}

/**
 * Handle save UK data
 */
function handleSaveUK($pdo) {
    global $success_message, $error_message;
    
    try {
        // Validasi required fields
        $requiredFields = ['opd_id', 'tahun', 'nama_unit', 'nama_penanggung_jawab'];
        foreach ($requiredFields as $field) {
            if (empty($_POST[$field])) {
                throw new Exception("Field $field harus diisi");
            }
        }
        
        // Get data from POST
        $data = [
            'opd_id' => (int)$_POST['opd_id'],
            'unit_kearsipan_id' => (int)$_POST['unit_id'],
            'tahun_id' => (int)$_POST['tahun'],
            'nama_unit' => trim($_POST['nama_unit']),
            'alamat_unit' => trim($_POST['alamat_unit'] ?? ''),
            'nama_penanggung_jawab' => trim($_POST['nama_penanggung_jawab']),
            'jumlah_arsiparis' => (int)($_POST['jumlah_arsiparis'] ?? 0),
            'jumlah_pengelola_arsip' => (int)($_POST['jumlah_pengelola_arsip'] ?? 0),
            'jumlah_pengguna_arsip' => (int)($_POST['jumlah_pengguna_arsip'] ?? 0),
            'volume_arsip_inaktif' => (int)($_POST['volume_arsip_inaktif'] ?? 0),
            'jumlah_arsip_inaktif_terdaftar' => (int)($_POST['jumlah_arsip_inaktif_terdaftar'] ?? 0),
            'tahun_arsip_inaktif_tertua' => trim($_POST['tahun_arsip_inaktif_tertua'] ?? ''),
            'nama_narahubung' => trim($_POST['nama_narahubung'] ?? ''),
            'nomor_hp' => trim($_POST['nomor_hp'] ?? ''),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        // Check if data exists
        $stmt = $pdo->prepare("SELECT id FROM data_umum_uk WHERE tahun_id = ? AND opd_id = ? AND unit_kearsipan_id = ?");
        $stmt->execute([$data['tahun_id'], $data['opd_id'], $data['unit_kearsipan_id']]);
        $existing = $stmt->fetch();
        
        if ($existing) {
            // Update existing data
            $set_clauses = [];
            $values = [];
            foreach ($data as $key => $value) {
                if ($key !== 'tahun_id' && $key !== 'opd_id' && $key !== 'unit_kearsipan_id') {
                    $set_clauses[] = "$key = ?";
                    $values[] = $value;
                }
            }
            $values[] = $data['tahun_id'];
            $values[] = $data['opd_id'];
            $values[] = $data['unit_kearsipan_id'];
            
            $sql = "UPDATE data_umum_uk SET " . implode(', ', $set_clauses) . 
                   " WHERE tahun_id = ? AND opd_id = ? AND unit_kearsipan_id = ?";
                   
            $stmt = $pdo->prepare($sql);
            $stmt->execute($values);
            
            $success_message = 'Data Unit Kearsipan berhasil diperbarui.';
        } else {
            // Insert new data
            $columns = implode(', ', array_keys($data));
            $placeholders = str_repeat('?,', count($data) - 1) . '?';
            $sql = "INSERT INTO data_umum_uk ($columns) VALUES ($placeholders)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute(array_values($data));
            
            $success_message = 'Data Unit Kearsipan berhasil disimpan.';
        }
        
    } catch (PDOException $e) {
        $error_message = 'Database error: ' . $e->getMessage();
        error_log("PDO Error in UK form submission: " . $e->getMessage());
    } catch (Exception $e) {
        $error_message = $e->getMessage();
        error_log("UK form submission error: " . $e->getMessage());
    }
}

/**
 * Handle save UP data
 */
function handleSaveUP($pdo) {
    global $success_message, $error_message;
    
    try {
        // Validasi required fields
        $requiredFields = ['opd_id', 'tahun', 'nama_unit', 'nama_penanggung_jawab'];
        foreach ($requiredFields as $field) {
            if (empty($_POST[$field])) {
                throw new Exception("Field $field harus diisi");
            }
        }
        
        // Get data from POST
        $data = [
            'opd_id' => (int)$_POST['opd_id'],
            'unit_pengolah_id' => (int)$_POST['unit_id'],
            'tahun_id' => (int)$_POST['tahun'],
            'nama_unit' => trim($_POST['nama_unit']),
            'alamat_unit' => trim($_POST['alamat_unit'] ?? ''),
            'nama_penanggung_jawab' => trim($_POST['nama_penanggung_jawab']),
            'jumlah_pegawai' => (int)($_POST['jumlah_pegawai'] ?? 0),
            'telepon' => trim($_POST['telepon'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'website' => trim($_POST['website'] ?? ''),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        // Check if data exists
        $stmt = $pdo->prepare("SELECT id FROM data_umum_up WHERE tahun_id = ? AND opd_id = ? AND unit_pengolah_id = ?");
        $stmt->execute([$data['tahun_id'], $data['opd_id'], $data['unit_pengolah_id']]);
        $existing = $stmt->fetch();
        
        if ($existing) {
            // Update existing data
            $set_clauses = [];
            $values = [];
            foreach ($data as $key => $value) {
                if ($key !== 'tahun_id' && $key !== 'opd_id' && $key !== 'unit_pengolah_id') {
                    $set_clauses[] = "$key = ?";
                    $values[] = $value;
                }
            }
            $values[] = $data['tahun_id'];
            $values[] = $data['opd_id'];
            $values[] = $data['unit_pengolah_id'];
            
            $sql = "UPDATE data_umum_up SET " . implode(', ', $set_clauses) . 
                   " WHERE tahun_id = ? AND opd_id = ? AND unit_pengolah_id = ?";
                   
            $stmt = $pdo->prepare($sql);
            $stmt->execute($values);
            
            $success_message = 'Data Unit Pengolah berhasil diperbarui.';
        } else {
            // Insert new data
            $columns = implode(', ', array_keys($data));
            $placeholders = str_repeat('?,', count($data) - 1) . '?';
            $sql = "INSERT INTO data_umum_up ($columns) VALUES ($placeholders)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute(array_values($data));
            
            $success_message = 'Data Unit Pengolah berhasil disimpan.';
        }
        
    } catch (PDOException $e) {
        $error_message = 'Database error: ' . $e->getMessage();
        error_log("PDO Error in UP form submission: " . $e->getMessage());
    } catch (Exception $e) {
        $error_message = $e->getMessage();
        error_log("UP form submission error: " . $e->getMessage());
    }
}

// Initialize authentication
$auth = new RoleBasedAuth($pdo);
$systemContext = new SystemContext($pdo);

// Get current user context
$userContext = $auth->getCurrentUserContext();

// Validasi authentication
if (!$auth->isAuthenticated()) {
    header('Location: ../auth/login.php');
    exit;
}

// Ambil context user dari session dengan error handling
if (!isset($_SESSION['user_context'])) {
    // Coba refresh user context
    try {
        if (isset($_SESSION['user_id'])) {
            $userContext = $auth->getUserContext($_SESSION['user_id']);
            if ($userContext) {
                $_SESSION['user_context'] = $userContext;
            }
        }
    } catch (Exception $e) {
        error_log("Error refreshing user context: " . $e->getMessage());
    }
}

// Get user context
$userContext = $_SESSION['user_context'] ?? null;
if (!$userContext) {
    header('Location: ../auth/login.php');
    exit;
}

// Get current tahun_id
$tahun_id = 2; // Default fallback
try {
    $stmt = $pdo->prepare("SELECT id FROM tahun WHERE is_active = 1 ORDER BY id DESC LIMIT 1");
    $stmt->execute();
    $tahun_aktif = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($tahun_aktif) {
        $tahun_id = $tahun_aktif['id'];
    }
} catch (Exception $e) {
    // Use default
}

$user_id = $userContext['id'] ?? $_SESSION['user_id'];

$success_message = '';
$error_message = '';

// Handle AJAX requests for loading existing data
if (isset($_GET['action']) && $_GET['action'] === 'load_uk_data') {
    header('Content-Type: application/json');
    error_log("AJAX load_uk_data called with params: " . print_r($_GET, true));
    
    try {
        $unit_id = $_GET['unit_id'] ?? null;
        $opd_id = $_GET['opd_id'] ?? null;
        $tahun_req = $_GET['tahun_id'] ?? $tahun_id;
        
        error_log("AJAX load_uk_data: unit_id=$unit_id, opd_id=$opd_id, tahun_req=$tahun_req");
        
        if ($unit_id && $opd_id) {
            // First get unit_kearsipan info for basic data
            $stmt_unit = $pdo->prepare("SELECT * FROM unit_kearsipan WHERE id = ? AND opd_id = ?");
            $stmt_unit->execute([$unit_id, $opd_id]);
            $unit_data = $stmt_unit->fetch(PDO::FETCH_ASSOC);
            
            // Then get data_umum_uk for detailed evaluation data
            $stmt = $pdo->prepare("SELECT * FROM data_umum_uk WHERE tahun_id = ? AND opd_id = ? AND unit_kearsipan_id = ?");
            $stmt->execute([$tahun_req, $opd_id, $unit_id]);
            $evaluasi_data = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Merge data - prioritize evaluasi_data, fallback to unit_data
            $merged_data = null;
            if ($evaluasi_data || $unit_data) {
                $merged_data = [
                    'nama_unit' => $evaluasi_data['nama_unit'] ?? $unit_data['nama_unit'] ?? '',
                    'alamat_unit' => $evaluasi_data['alamat_unit'] ?? $unit_data['alamat'] ?? '',
                    'nama_penanggung_jawab' => $evaluasi_data['nama_penanggung_jawab'] ?? $unit_data['penanggung_jawab'] ?? '',
                    'jumlah_arsiparis' => $evaluasi_data['jumlah_arsiparis'] ?? 0,
                    'jumlah_pengelola_arsip' => $evaluasi_data['jumlah_pengelola_arsip'] ?? 0,
                    'jumlah_pengguna_arsip' => $evaluasi_data['jumlah_pengguna_arsip'] ?? 0,
                    'volume_arsip_inaktif' => $evaluasi_data['volume_arsip_inaktif'] ?? 0,
                    'jumlah_arsip_inaktif_terdaftar' => $evaluasi_data['jumlah_arsip_inaktif_terdaftar'] ?? 0,
                    'tahun_arsip_inaktif_tertua' => $evaluasi_data['tahun_arsip_inaktif_tertua'] ?? '',
                    'nama_narahubung' => $evaluasi_data['nama_narahubung'] ?? $unit_data['kontak'] ?? '',
                    'nomor_hp' => $evaluasi_data['nomor_hp'] ?? ''
                ];
            }
            
            error_log("AJAX load_uk_data query result: " . ($merged_data ? "Data found" : "No data found"));
            if ($merged_data) {
                error_log("Merged data details: " . print_r($merged_data, true));
            }
            
            echo json_encode(['success' => true, 'data' => $merged_data]);
        } else {
            error_log("AJAX load_uk_data: Missing parameters");
            echo json_encode(['success' => false, 'error' => 'Missing parameters']);
        }
    } catch (Exception $e) {
        error_log("AJAX load_uk_data error: " . $e->getMessage());
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'load_up_data') {
    header('Content-Type: application/json');
    error_log("AJAX load_up_data called with params: " . print_r($_GET, true));
    
    try {
        $unit_id = $_GET['unit_id'] ?? null;
        $opd_id = $_GET['opd_id'] ?? null;
        $tahun_req = $_GET['tahun_id'] ?? $tahun_id;
        
        error_log("AJAX load_up_data: unit_id=$unit_id, opd_id=$opd_id, tahun_req=$tahun_req");
        
        if ($unit_id && $opd_id) {
            // First get unit_pengolah info for basic data
            $stmt_unit = $pdo->prepare("SELECT * FROM unit_pengolah WHERE id = ? AND opd_id = ?");
            $stmt_unit->execute([$unit_id, $opd_id]);
            $unit_data = $stmt_unit->fetch(PDO::FETCH_ASSOC);
            
            // Then get data_umum_up for detailed evaluation data
            $stmt = $pdo->prepare("SELECT * FROM data_umum_up WHERE tahun_id = ? AND opd_id = ? AND unit_pengolah_id = ?");
            $stmt->execute([$tahun_req, $opd_id, $unit_id]);
            $evaluasi_data = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Merge data - prioritize evaluasi_data, fallback to unit_data
            $merged_data = null;
            if ($evaluasi_data || $unit_data) {
                $merged_data = [
                    'nama_unit' => $evaluasi_data['nama_unit'] ?? $unit_data['nama_unit'] ?? '',
                    'alamat_unit' => $evaluasi_data['alamat_unit'] ?? $unit_data['alamat'] ?? '',
                    'nama_penanggung_jawab' => $evaluasi_data['nama_penanggung_jawab'] ?? $unit_data['penanggung_jawab'] ?? '',
                    'jumlah_pegawai' => $evaluasi_data['jumlah_pegawai'] ?? 0,
                    'telepon' => $evaluasi_data['telepon'] ?? $unit_data['kontak'] ?? '',
                    'email' => $evaluasi_data['email'] ?? '',
                    'website' => $evaluasi_data['website'] ?? ''
                ];
            }
            
            error_log("AJAX load_up_data query result: " . ($merged_data ? "Data found" : "No data found"));
            if ($merged_data) {
                error_log("Merged UP data details: " . print_r($merged_data, true));
            }
            
            echo json_encode(['success' => true, 'data' => $merged_data]);
        } else {
            error_log("AJAX load_up_data: Missing parameters");
            echo json_encode(['success' => false, 'error' => 'Missing parameters']);
        }
    } catch (Exception $e) {
        error_log("AJAX load_up_data error: " . $e->getMessage());
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    // Debug logging
    error_log("Form submission received: " . $_POST['action']);
    error_log("POST data: " . print_r($_POST, true));
    
    try {
        if ($_POST['action'] === 'save_uk') {
            // Handle UK form submission
            $unit_id = $_POST['unit_id'] ?? null;
            $opd_id = $_POST['opd_id'] ?? null;
            $tahun_submit = $_POST['tahun_id'] ?? $tahun_id;
            
            error_log("UK Save attempt: unit_id=$unit_id, opd_id=$opd_id, tahun_id=$tahun_submit");
            
            // Validasi input required
            if (!$unit_id || !$opd_id || !$tahun_submit) {
                throw new Exception('Data unit, OPD, atau tahun tidak lengkap.');
            }
            
            $data = [
                'nama_unit' => trim($_POST['nama_unit'] ?? ''),
                'alamat_unit' => trim($_POST['alamat_unit'] ?? ''),
                'nama_penanggung_jawab' => trim($_POST['nama_penanggung_jawab'] ?? ''),
                'jumlah_arsiparis' => (int)($_POST['jumlah_arsiparis'] ?? 0),
                'jumlah_pengelola_arsip' => (int)($_POST['jumlah_pengelola_arsip'] ?? 0),
                'volume_arsip_inaktif' => (int)($_POST['volume_arsip_inaktif'] ?? 0),
                'jumlah_arsip_inaktif_terdaftar' => (int)($_POST['jumlah_arsip_inaktif_terdaftar'] ?? 0),
                'jumlah_pengguna_arsip' => (int)($_POST['jumlah_pengguna_arsip'] ?? 0),
                'tahun_arsip_inaktif_tertua' => trim($_POST['tahun_arsip_inaktif_tertua'] ?? ''),
                'nama_narahubung' => trim($_POST['nama_narahubung'] ?? ''),
                'nomor_hp' => trim($_POST['nomor_hp'] ?? '')
            ];
            
            // Validasi data wajib
            if (empty($data['nama_unit'])) {
                throw new Exception('Nama Unit Kearsipan wajib diisi.');
            }
            
            // Check if data exists
            $stmt = $pdo->prepare("SELECT id FROM data_umum_uk WHERE tahun_id = ? AND opd_id = ? AND unit_kearsipan_id = ?");
            $stmt->execute([$tahun_submit, $opd_id, $unit_id]);
            $existing = $stmt->fetch();
            
            if ($existing) {
                // Update existing data
                $set_clauses = [];
                $values = [];
                foreach ($data as $key => $value) {
                    $set_clauses[] = "$key = ?";
                    $values[] = $value;
                }
                $values[] = $tahun_submit;
                $values[] = $opd_id;
                $values[] = $unit_id;
                
                $sql = "UPDATE data_umum_uk SET " . implode(', ', $set_clauses) . 
                       " WHERE tahun_id = ? AND opd_id = ? AND unit_kearsipan_id = ?";
                       
                $stmt = $pdo->prepare($sql);
                $stmt->execute($values);
                
                $success_message = 'Data Unit Kearsipan berhasil diperbarui.';
            } else {
                // Insert new data
                $data['tahun_id'] = $tahun_submit;
                $data['opd_id'] = $opd_id;
                $data['unit_kearsipan_id'] = $unit_id;
                
                $columns = implode(', ', array_keys($data));
                $placeholders = str_repeat('?,', count($data) - 1) . '?';
                $sql = "INSERT INTO data_umum_uk ($columns) VALUES ($placeholders)";
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute(array_values($data));
                
                $success_message = 'Data Unit Kearsipan berhasil disimpan.';
            }
            
        } elseif ($_POST['action'] === 'save_up') {
            // Handle UP form submission
            $unit_id = $_POST['unit_id'] ?? null;
            $opd_id = $_POST['opd_id'] ?? null;
            $tahun_submit = $_POST['tahun_id'] ?? $tahun_id;
            
            error_log("UP Save attempt: unit_id=$unit_id, opd_id=$opd_id, tahun_id=$tahun_submit");
            
            // Validasi input required
            if (!$unit_id || !$opd_id || !$tahun_submit) {
                throw new Exception('Data unit, OPD, atau tahun tidak lengkap.');
            }
            
            // First, check if unit_pengolah exists and get the current nama_unit
            $stmt = $pdo->prepare("SELECT nama_unit FROM unit_pengolah WHERE id = ? AND opd_id = ?");
            $stmt->execute([$unit_id, $opd_id]);
            $unit_info = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$unit_info) {
                throw new Exception('Unit Pengolah tidak ditemukan.');
            }
            
            // Check if data_umum_up record exists
            $stmt = $pdo->prepare("SELECT id FROM data_umum_up WHERE tahun_id = ? AND opd_id = ?");
            $stmt->execute([$tahun_submit, $opd_id]);
            $existing = $stmt->fetch();
            
            $data = [
                'nama_unit' => trim($_POST['nama_up'] ?? $unit_info['nama_unit']),
                'alamat_unit' => trim($_POST['alamat'] ?? ''),
                'nama_penanggung_jawab' => trim($_POST['kepala_up'] ?? ''),
                'jumlah_pengelola_arsip' => (int)($_POST['jumlah_pegawai'] ?? 0),
                'nama_narahubung' => trim($_POST['kepala_up'] ?? ''),
                'nomor_hp' => trim($_POST['telepon'] ?? '')
            ];
            
            // Validasi data wajib
            if (empty($data['nama_unit'])) {
                throw new Exception('Nama Unit Pengolah wajib diisi.');
            }
            
            if ($existing) {
                // Update existing data_umum_up
                $set_clauses = [];
                $values = [];
                foreach ($data as $key => $value) {
                    $set_clauses[] = "$key = ?";
                    $values[] = $value;
                }
                $values[] = $tahun_submit;
                $values[] = $opd_id;
                
                $sql = "UPDATE data_umum_up SET " . implode(', ', $set_clauses) . 
                       " WHERE tahun_id = ? AND opd_id = ?";
                       
                $stmt = $pdo->prepare($sql);
                $stmt->execute($values);
                
                $success_message = 'Data Unit Pengolah berhasil diperbarui.';
            } else {
                // Insert new data_umum_up
                $data['tahun_id'] = $tahun_submit;
                $data['opd_id'] = $opd_id;
                
                $columns = implode(', ', array_keys($data));
                $placeholders = str_repeat('?,', count($data) - 1) . '?';
                $sql = "INSERT INTO data_umum_up ($columns) VALUES ($placeholders)";
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute(array_values($data));
                
                $success_message = 'Data Unit Pengolah berhasil disimpan.';
            }
        }
        
    } catch (PDOException $e) {
        $error_message = 'Database error: ' . $e->getMessage();
        error_log("PDO Error in form submission: " . $e->getMessage());
    } catch (Exception $e) {
        $error_message = $e->getMessage();
        error_log("Form submission error: " . $e->getMessage());
    }
}

// Pre-load UK data for forms if needed
$preloadUKData = [];
$preloadUPData = [];

// Jika ada request untuk load data specific unit, pre-load sekarang
if (isset($_GET['preload_uk']) && isset($_GET['unit_id']) && isset($_GET['opd_id'])) {
    try {
        $unit_id = $_GET['unit_id'];
        $opd_id = $_GET['opd_id'];
        $stmt = $pdo->prepare("SELECT * FROM data_umum_uk WHERE tahun_id = ? AND opd_id = ? AND unit_kearsipan_id = ?");
        $stmt->execute([$tahun_id, $opd_id, $unit_id]);
        $preloadUKData = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    } catch (Exception $e) {
        error_log("Preload UK data error: " . $e->getMessage());
    }
}

if (isset($_GET['preload_up']) && isset($_GET['unit_id']) && isset($_GET['opd_id'])) {
    try {
        $unit_id = $_GET['unit_id'];
        $opd_id = $_GET['opd_id'];
        $stmt = $pdo->prepare("SELECT * FROM data_umum_up WHERE tahun_id = ? AND opd_id = ?");
        $stmt->execute([$tahun_id, $opd_id]);
        $preloadUPData = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    } catch (Exception $e) {
        error_log("Preload UP data error: " . $e->getMessage());
    }
}
$opdStructure = [];
try {
    // Get OPDs assigned to this auditor
    $sql = "SELECT DISTINCT o.id as opd_id, o.nama_opd, o.singkatan
            FROM opd o 
            INNER JOIN user_opd_assignments uoa ON o.id = uoa.opd_id 
            WHERE uoa.user_id = ? 
            AND uoa.role_in_opd = 'auditor' 
            AND uoa.tahun_id = ?
            ORDER BY o.nama_opd ASC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id, $tahun_id]);
    $assignedOPDs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // For each OPD, get Unit Kearsipan and Unit Pengolah
    foreach ($assignedOPDs as $opd) {
        $opd_id = $opd['opd_id'];
        
        // Get Unit Kearsipan for this OPD
        $sql_uk = "SELECT id, nama_unit FROM unit_kearsipan 
                   WHERE opd_id = ? AND aktif = 1 
                   ORDER BY nama_unit ASC";
        $stmt_uk = $pdo->prepare($sql_uk);
        $stmt_uk->execute([$opd_id]);
        $unit_kearsipan = $stmt_uk->fetchAll(PDO::FETCH_ASSOC);
        
        // Get Unit Pengolah for this OPD
        $sql_up = "SELECT id, nama_unit FROM unit_pengolah 
                   WHERE opd_id = ? AND aktif = 1 
                   ORDER BY nama_unit ASC";
        $stmt_up = $pdo->prepare($sql_up);
        $stmt_up->execute([$opd_id]);
        $unit_pengolah = $stmt_up->fetchAll(PDO::FETCH_ASSOC);
        
        // Build structure
        $opdStructure[] = [
            'opd_id' => $opd_id,
            'nama_opd' => $opd['nama_opd'],
            'singkatan' => $opd['singkatan'],
            'unit_kearsipan' => $unit_kearsipan,
            'unit_pengolah' => $unit_pengolah,
            'total_uk' => count($unit_kearsipan),
            'total_up' => count($unit_pengolah)
        ];
    }
    
} catch (Exception $e) {
    error_log("Error loading TreeView data: " . $e->getMessage());
    // Keep empty structure if error occurs
}
?>

<!-- CSS -->
<!-- Note: Bootstrap CSS sudah dimuat di header.php, tidak perlu dimuat ulang -->
<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> -->
<!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"> -->

<style>
        /* Navbar protection */
        .navbar, .navbar * { pointer-events: auto !important; }
        .navbar .dropdown-menu { z-index: 1050 !important; }

        /* Layout 2 Kolom seperti My Computer */
        .explorer-container { 
            display: flex; 
            height: 70vh; 
            min-height: 600px;
            border: 1px solid #dee2e6; 
            border-radius: 8px; 
            overflow: hidden; 
            background: white;
        }

        .explorer-left { 
            width: 350px; 
            min-width: 300px;
            border-right: 1px solid #dee2e6; 
            background: #f8f9fa;
            overflow-y: auto;
            resize: horizontal;
        }

        .explorer-right { 
            flex: 1; 
            padding: 20px;
            overflow-y: auto;
            background: white;
        }

        .explorer-header {
            background: linear-gradient(135deg, #4285f4 0%, #34a853 100%);
            color: white;
            padding: 15px 20px;
            font-weight: 600;
            border-bottom: 1px solid #dee2e6;
        }

        /* TreeView dalam explorer */
        .tree-panel {
            padding: 15px;
        }

        #myUL, #myUL ul { list-style: none; margin: 0; padding: 0; }
        #myUL ul { padding-left: 20px; }
        #myUL li { padding: 3px 0; }

        .caret { 
            cursor: pointer; 
            user-select: none; 
            padding: 4px 8px;
            border-radius: 4px;
            margin: 2px 0;
        }
        .caret:hover { background: #e9ecef; }
        .caret::before { content: "📁"; margin-right: 8px; }
        .caret-down::before { content: "📂"; }

        .nested { display: none; }
        .active { display: block; }

        /* Unit items dalam tree */
        .unit-item-row { 
            padding: 6px 12px; 
            margin: 1px 0;
            border-radius: 4px;
            cursor: pointer;
            display: flex;
            align-items: center;
            font-size: 0.9em;
        }
        .unit-item-row:hover { background: #e3f2fd; }
        .unit-item-row.selected { background: #1976d2; color: white; }

        .unit-name { flex: 1; }
        .unit-type { font-size: 0.8em; color: #666; margin-left: 8px; }

        /* Panel kanan - Form area */
        .form-panel {
            display: none;
        }
        .form-panel.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        .form-header {
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .form-header h4 {
            color: #1976d2;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .breadcrumb-nav {
            font-size: 0.85em;
            color: #666;
            margin-top: 5px;
        }
        
        /* Action buttons dalam form */
        .action-buttons {
            display: flex;
            gap: 10px;
            margin: 20px 0;
        }

        .btn-action {
            padding: 8px 16px;
            border-radius: 6px;
            border: 1px solid #ddd;
            background: white;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 0.9em;
        }

        .btn-action:hover {
            background: #f8f9fa;
            border-color: #1976d2;
        }

        .btn-action.primary {
            background: #1976d2;
            color: white;
            border-color: #1976d2;
        }

        .btn-action.primary:hover {
            background: #1565c0;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Mobile responsive */
        @media (max-width: 768px) {
            .explorer-container { 
                flex-direction: column; 
                height: auto;
                min-height: auto;
            }
            .explorer-left { 
                width: 100%; 
                height: 300px;
                border-right: none;
                border-bottom: 1px solid #dee2e6;
                resize: none;
            }
            .explorer-right { 
                height: auto;
                min-height: 400px;
            }
        }
    </style>



    <!-- Layout 2 Kolom - Explorer Style -->
    <div class="container-fluid mt-4 mb-4">
        <!-- Messages -->
        <?php if ($success_message): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($success_message) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($error_message) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="explorer-container">
                    <!-- Panel Kiri - TreeView -->
                    <div class="explorer-left">
                        <div class="explorer-header">
                            <i class="bi bi-diagram-3 me-2"></i>Struktur Organisasi
                        </div>
                        <div class="tree-panel">
                            <!-- TreeView Structure -->
                            <ul id="myUL">
                                <?php foreach ($opdStructure as $opd): ?>
                                    <li>
                                        <span class="caret" data-opd-id="<?= $opd['opd_id'] ?>" 
                                              title="<?= htmlspecialchars($opd['nama_opd']) ?>">
                                            <?php 
                                            $displayName = $opd['nama_opd'];
                                            // Jika nama OPD lebih dari 32 karakter dan ada singkatan, gunakan singkatan
                                            if (strlen($displayName) > 32 && !empty($opd['singkatan'])) {
                                                $displayName = $opd['singkatan'];
                                            }
                                            echo htmlspecialchars($displayName);
                                            ?>
                                        </span>
                                        <ul class="nested">
                                            <!-- Unit Kearsipan -->
                                            <?php if (!empty($opd['unit_kearsipan'])): ?>
                                                <li>
                                                    <span class="caret">📋 Unit Kearsipan</span>
                                                    <ul class="nested">
                                                        <?php foreach ($opd['unit_kearsipan'] as $uk): ?>
                                                            <li class="unit-item-row" 
                                                                data-unit-id="<?= $uk['id'] ?>" 
                                                                data-unit-type="uk" 
                                                                data-unit-name="<?= htmlspecialchars($uk['nama_unit']) ?>"
                                                                data-opd-id="<?= $opd['opd_id'] ?>"
                                                                onclick="selectUnit(this)">
                                                                <span class="unit-name">📄 <?= htmlspecialchars($uk['nama_unit']) ?></span>
                                                                <span class="unit-type">UK</span>
                                                            </li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                </li>
                                            <?php endif; ?>
                                            
                                            <!-- Unit Pengolah -->
                                            <?php if (!empty($opd['unit_pengolah'])): ?>
                                                <li>
                                                    <span class="caret">📊 Unit Pengolah</span>
                                                    <ul class="nested">
                                                        <?php foreach ($opd['unit_pengolah'] as $up): ?>
                                                            <li class="unit-item-row" 
                                                                data-unit-id="<?= $up['id'] ?>" 
                                                                data-unit-type="up" 
                                                                data-unit-name="<?= htmlspecialchars($up['nama_unit']) ?>"
                                                                data-opd-id="<?= $opd['opd_id'] ?>"
                                                                onclick="selectUnit(this)">
                                                                <span class="unit-name">📈 <?= htmlspecialchars($up['nama_unit']) ?></span>
                                                                <span class="unit-type">UP</span>
                                                            </li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                </li>
                                            <?php endif; ?>
                                        </ul>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>

                    <!-- Panel Kanan - Dynamic Form Area -->
                    <div class="explorer-right">
                        <!-- Welcome Panel -->
                        <div class="form-panel active" id="welcome-panel">
                            <div class="text-center" style="padding: 60px 20px;">
                                <i class="bi bi-person-check-fill" style="font-size: 4rem; color: #4285f4;"></i>
                                <h3 style="color: #1976d2; margin-top: 20px;">Selamat Datang Administrator</h3>
                                <p style="color: #666; margin: 15px 0;">Sistem Informasi Monitoring dan Evaluasi Kearsipan</p>
                                <div class="alert alert-info text-start mt-4">
                                    <h6><i class="bi bi-info-circle me-2"></i>Panduan Penggunaan:</h6>
                                    <ul class="mb-0">
                                        <li>Pilih Unit Kearsipan (UK) atau Unit Pengolah (UP) di panel kiri</li>
                                        <li>Form data umum akan muncul otomatis di panel ini</li>
                                        <li>Isi dan simpan data untuk memulai proses evaluasi</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Dynamic Form Header -->
                        <div id="dynamic-form-header" class="form-header" style="display: none;">
                            <h4 id="dynamic-form-title">
                                <i class="bi bi-clipboard-data"></i>
                                <span id="dynamic-form-name">Form Evaluasi</span>
                            </h4>
                            <div class="breadcrumb-nav">
                                <span id="dynamic-form-breadcrumb">-</span>
                            </div>
                            <div class="form-actions mt-2">
                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="showWelcomePanel()">
                                    <i class="bi bi-house me-1"></i>
                                    Beranda
                                </button>
                            </div>
                        </div>

                        <!-- Loading State -->
                        <div id="dynamic-loading-state" class="text-center" style="display: none; padding: 60px 20px;">
                            <div class="spinner-border text-primary mb-3" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <h5>Memuat Form...</h5>
                            <p class="text-muted">Sedang memproses permintaan Anda</p>
                        </div>

                        <!-- Dynamic Form Container -->
                        <div id="dynamic-form-container" style="display: none;">
                            <!-- Form Data Umum UK -->
                            <div id="form-uk-content" style="display: none;">
                                <form method="post" action="" id="formUKDynamic" class="needs-validation" novalidate>
                                    <input type="hidden" name="action" value="save_uk">
                                    <input type="hidden" name="opd_id" id="uk-opd-id">
                                    <input type="hidden" name="unit_id" id="uk-unit-id">
                                    <input type="hidden" name="tahun" value="<?= $tahun_id ?>">
                                    
                                    <!-- Informasi Unit -->
                                    <div class="card mb-4">
                                        <div class="card-header bg-primary text-white">
                                            <h6 class="mb-0">
                                                <i class="bi bi-building"></i>
                                                Informasi Unit Kearsipan
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label for="uk-nama-unit" class="form-label">Nama Unit Kearsipan <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" id="uk-nama-unit" name="nama_unit" required>
                                                    <div class="invalid-feedback">Nama Unit Kearsipan harus diisi!</div>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label for="uk-alamat-unit" class="form-label">Alamat Unit</label>
                                                    <input type="text" class="form-control" id="uk-alamat-unit" name="alamat_unit">
                                                </div>
                                                <div class="col-md-12 mb-3">
                                                    <label for="uk-penanggung-jawab" class="form-label">Nama Penanggung Jawab <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" id="uk-penanggung-jawab" name="nama_penanggung_jawab" required>
                                                    <div class="invalid-feedback">Nama Penanggung Jawab harus diisi!</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Sumber Daya Manusia -->
                                    <div class="card mb-4">
                                        <div class="card-header bg-success text-white">
                                            <h6 class="mb-0">
                                                <i class="bi bi-people-fill"></i>
                                                Sumber Daya Manusia
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-4 mb-3">
                                                    <label for="uk-arsiparis" class="form-label">Jumlah Arsiparis</label>
                                                    <input type="number" class="form-control" id="uk-arsiparis" name="jumlah_arsiparis" min="0" value="0">
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label for="uk-pengelola-arsip" class="form-label">Jumlah Pengelola Arsip</label>
                                                    <input type="number" class="form-control" id="uk-pengelola-arsip" name="jumlah_pengelola_arsip" min="0" value="0">
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label for="uk-pengguna-arsip" class="form-label">Jumlah Pengguna Arsip</label>
                                                    <input type="number" class="form-control" id="uk-pengguna-arsip" name="jumlah_pengguna_arsip" min="0" value="0">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Data Arsip -->
                                    <div class="card mb-4">
                                        <div class="card-header bg-warning text-dark">
                                            <h6 class="mb-0">
                                                <i class="bi bi-archive"></i>
                                                Data Arsip
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label for="uk-volume-arsip" class="form-label">Volume Arsip Inaktif</label>
                                                    <input type="number" class="form-control" id="uk-volume-arsip" name="volume_arsip_inaktif" min="0" value="0">
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label for="uk-arsip-terdaftar" class="form-label">Jumlah Arsip Inaktif Terdaftar</label>
                                                    <input type="number" class="form-control" id="uk-arsip-terdaftar" name="jumlah_arsip_inaktif_terdaftar" min="0" value="0">
                                                </div>
                                                <div class="col-md-12 mb-3">
                                                    <label for="uk-tahun-tertua" class="form-label">Tahun Arsip Inaktif Tertua</label>
                                                    <input type="text" class="form-control" id="uk-tahun-tertua" name="tahun_arsip_inaktif_tertua" maxlength="4" placeholder="YYYY">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Kontak -->
                                    <div class="card mb-4">
                                        <div class="card-header bg-info text-white">
                                            <h6 class="mb-0">
                                                <i class="bi bi-telephone"></i>
                                                Informasi Kontak
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label for="uk-narahubung" class="form-label">Nama Narahubung</label>
                                                    <input type="text" class="form-control" id="uk-narahubung" name="nama_narahubung">
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label for="uk-nomor-hp" class="form-label">Nomor HP</label>
                                                    <input type="text" class="form-control" id="uk-nomor-hp" name="nomor_hp">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Submit Button -->
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-save me-2"></i>Simpan Data UK
                                        </button>
                                        <button type="button" class="btn btn-secondary" onclick="showWelcomePanel()">
                                            <i class="bi bi-arrow-left me-2"></i>Kembali
                                        </button>
                                    </div>
                                </form>
                            </div>
                            
                            <!-- Form Data Umum UP -->
                            <div id="form-up-content" style="display: none;">
                                <form method="post" action="" id="formUPDynamic" class="needs-validation" novalidate>
                                    <input type="hidden" name="action" value="save_up">
                                    <input type="hidden" name="opd_id" id="up-opd-id">
                                    <input type="hidden" name="unit_id" id="up-unit-id">
                                    <input type="hidden" name="tahun" value="<?= $tahun_id ?>">
                                    
                                    <!-- Informasi Unit -->
                                    <div class="card mb-4">
                                        <div class="card-header bg-primary text-white">
                                            <h6 class="mb-0">
                                                <i class="bi bi-building"></i>
                                                Informasi Unit Pengolah
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label for="up-nama-unit" class="form-label">Nama Unit Pengolah <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" id="up-nama-unit" name="nama_unit" required>
                                                    <div class="invalid-feedback">Nama Unit Pengolah harus diisi!</div>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label for="up-alamat-unit" class="form-label">Alamat Unit</label>
                                                    <input type="text" class="form-control" id="up-alamat-unit" name="alamat_unit">
                                                </div>
                                                <div class="col-md-12 mb-3">
                                                    <label for="up-penanggung-jawab" class="form-label">Nama Penanggung Jawab <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" id="up-penanggung-jawab" name="nama_penanggung_jawab" required>
                                                    <div class="invalid-feedback">Nama Penanggung Jawab harus diisi!</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Sumber Daya Manusia -->
                                    <div class="card mb-4">
                                        <div class="card-header bg-success text-white">
                                            <h6 class="mb-0">
                                                <i class="bi bi-people-fill"></i>
                                                Sumber Daya Manusia
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-12 mb-3">
                                                    <label for="up-jumlah-pegawai" class="form-label">Jumlah Pegawai</label>
                                                    <input type="number" class="form-control" id="up-jumlah-pegawai" name="jumlah_pegawai" min="0" value="0">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Kontak -->
                                    <div class="card mb-4">
                                        <div class="card-header bg-info text-white">
                                            <h6 class="mb-0">
                                                <i class="bi bi-telephone"></i>
                                                Informasi Kontak
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-4 mb-3">
                                                    <label for="up-telepon" class="form-label">Telepon</label>
                                                    <input type="tel" class="form-control" id="up-telepon" name="telepon">
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label for="up-email" class="form-label">Email</label>
                                                    <input type="email" class="form-control" id="up-email" name="email">
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label for="up-website" class="form-label">Website</label>
                                                    <input type="url" class="form-control" id="up-website" name="website">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Submit Button -->
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-save me-2"></i>Simpan Data UP
                                        </button>
                                        <button type="button" class="btn btn-secondary" onclick="showWelcomePanel()">
                                            <i class="bi bi-arrow-left me-2"></i>Kembali
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Catatan: Form embedded dihapus - semua form dimuat secara dinamis -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <!-- Note: Bootstrap JS sudah dimuat di header.php, tidak perlu dimuat ulang -->
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> -->
    
    <script>
    /**
     * SIMFONI TreeView - Simple & Clean JavaScript
     * Focused on core functionality only
     * Note: Avoid conflicts with navbar dropdown functionality
     */
    
    console.log('🌲 SIMFONI TreeView initializing...');
    
    // Initialize when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        // Wait a bit to ensure navbar is fully initialized
        setTimeout(function() {
            initTreeView();
            addTreeViewControls();
            addAnimations();
            
            console.log('✅ TreeView ready');
        }, 100);
    });
    
    /**
     * Initialize TreeView core functionality
     */
    function initTreeView() {
        const container = document.getElementById('opdTreeview');
        if (!container) {
            console.warn('TreeView container not found');
            return;
        }
        
        const nodeCount = container.querySelectorAll('.collapse').length;
        console.log(`📂 TreeView loaded with ${nodeCount} expandable nodes`);
    }
    
    /**
     * Add TreeView control buttons
     */
    function addTreeViewControls() {
        const controlsContainer = document.getElementById('treeview-controls');
        if (!controlsContainer) return;
        
        // Only add controls if there are expandable nodes
        const nodeCount = document.querySelectorAll('#opdTreeview .collapse').length;
        if (nodeCount === 0) {
            console.log('📝 No expandable nodes found, skipping controls');
            return;
        }
        
        controlsContainer.innerHTML = `
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <button type="button" class="control-btn btn btn-sm btn-outline-primary me-2" onclick="expandAll()">
                        <i class="bi bi-plus-circle me-1"></i>Expand All
                    </button>
                    <button type="button" class="control-btn btn btn-sm btn-outline-secondary" onclick="collapseAll()">
                        <i class="bi bi-dash-circle me-1"></i>Collapse All
                    </button>
                </div>
                <div>
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Click items to expand/collapse
                    </small>
                </div>
            </div>
        `;
        
        console.log(`🎛️ TreeView controls added for ${nodeCount} nodes`);
    }
    
    /**
     * Add smooth animations to TreeView
     */
    function addAnimations() {
        const buttons = document.querySelectorAll('[data-bs-toggle="collapse"]');
        
        buttons.forEach(button => {
            const targetId = button.getAttribute('data-bs-target');
            const target = document.querySelector(targetId);
            const icon = button.querySelector('.float-end');
            
            if (target && icon) {
                target.addEventListener('show.bs.collapse', () => {
                    icon.style.transform = 'rotate(180deg)';
                    icon.style.transition = 'transform 0.3s ease';
                });
                
                target.addEventListener('hide.bs.collapse', () => {
                    icon.style.transform = 'rotate(0deg)';
                    icon.style.transition = 'transform 0.3s ease';
                });
            }
        });
    }
    
    /**
     * Expand all TreeView nodes
     */
    function expandAll() {
        const collapses = document.querySelectorAll('#opdTreeview .collapse');
        let count = 0;
        
        collapses.forEach(element => {
            if (!element.classList.contains('show')) {
                new bootstrap.Collapse(element, { toggle: false }).show();
                count++;
            }
        });
        
        showNotification(`Expanded ${count} items`, 'success');
        console.log(`📂 Expanded ${count} nodes`);
    }
    
    /**
     * Collapse all TreeView nodes
     */
    function collapseAll() {
        const collapses = document.querySelectorAll('#opdTreeview .collapse');
        let count = 0;
        
        collapses.forEach(element => {
            if (element.classList.contains('show')) {
                new bootstrap.Collapse(element, { toggle: false }).hide();
                count++;
            }
        });
        
        showNotification(`Collapsed ${count} items`, 'warning');
        console.log(`📁 Collapsed ${count} nodes`);
    }
    
    /**
     * Show notification toast
     */
    function showNotification(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 200px;';
        toast.innerHTML = `
            <i class="bi bi-check-circle me-2"></i>${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.body.appendChild(toast);
        
        setTimeout(() => {
        if (toast.parentNode) toast.remove();
    }, 3000);
}

// Global variables untuk unit yang dipilih
let selectedUnit = {
    id: null,
    type: null, // 'uk' atau 'up'
    name: null,
    opdId: null
};

/**
 * Select unit dan load form dinamis yang sesuai
 */
function selectUnit(element) {
    // Remove selection dari semua unit
    document.querySelectorAll('.unit-item-row').forEach(row => {
        row.classList.remove('selected');
    });
    
    // Add selection ke unit yang diklik
    element.classList.add('selected');
    
    // Get unit data
    selectedUnit = {
        id: element.getAttribute('data-unit-id'),
        type: element.getAttribute('data-unit-type'),
        name: element.getAttribute('data-unit-name'),
        opdId: element.getAttribute('data-opd-id')
    };
    
    // Load form dinamis yang sesuai
    if (selectedUnit.type === 'uk') {
        loadDynamicForm('data_umum_uk');
    } else if (selectedUnit.type === 'up') {
        loadDynamicForm('data_umum_up');
    }
    
    console.log('Unit selected:', selectedUnit);
}

// Function showUKForm dan showUPForm dihapus - tidak diperlukan lagi karena menggunakan loadDynamicForm

/**
 * Show welcome panel
 */
function showWelcomePanel() {
    // Hide dynamic form
    document.getElementById('dynamic-form-header').style.display = 'none';
    document.getElementById('dynamic-form-container').style.display = 'none';
    document.getElementById('dynamic-loading-state').style.display = 'none';
    
    // Show welcome panel
    document.getElementById('welcome-panel').classList.add('active');
    
    // Clear selection
    document.querySelectorAll('.unit-item-row').forEach(row => {
        row.classList.remove('selected');
    });
    
    selectedUnit = { id: null, type: null, name: null, opdId: null };
}

// Function hideAllPanels dihapus - tidak diperlukan lagi untuk dynamic forms

// Function-function form embedded (testLoadData, loadUKData, loadUPData, populateUKForm, populateUPForm, evaluasiUK, evaluasiUP) dihapus karena menggunakan dynamic forms

/**
 * ========== SIMPLE TREEVIEW FUNCTIONALITY ==========
 * TreeView untuk layout 2 kolom
 */
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        initSimpleTreeView();
        autoHideAlerts();
    }, 150);
});

function initSimpleTreeView() {
    var toggler = document.getElementsByClassName("caret");
    
    for (var i = 0; i < toggler.length; i++) {
        toggler[i].addEventListener("click", function(e) {
            e.stopPropagation();
            
            // Skip if this is a unit item click
            if (e.target.closest('.unit-item-row')) {
                return;
            }
            
            this.parentElement.querySelector(".nested").classList.toggle("active");
            this.classList.toggle("caret-down");
        });
    }
    
    console.log('🌲 Explorer TreeView initialized with ' + toggler.length + ' nodes');
}

// Function initFormHandlers dihapus - tidak diperlukan lagi karena menggunakan dynamic forms

/**
 * Auto hide alert messages after 5 seconds
 */
function autoHideAlerts() {
    const alerts = document.querySelectorAll('.alert:not(.alert-info):not([data-no-auto-hide])');
    alerts.forEach(alert => {
        if (alert.classList.contains('show') || !alert.classList.contains('fade')) {
            setTimeout(() => {
                if (alert.parentNode) {
                    alert.classList.remove('show');
                    setTimeout(() => {
                        if (alert.parentNode) alert.remove();
                    }, 300);
                }
            }, 5000);
        }
    });
    
    if (alerts.length > 0) {
        console.log(`⏰ Auto-hide set for ${alerts.length} alert(s)`);
    }
}

/**
 * Scroll to top of content area when switching forms
 */
function scrollToTop() {
    const contentArea = document.querySelector('.explorer-right');
    if (contentArea) {
        contentArea.scrollTop = 0;
    }
}

/**
 * Validate form before submission
 */
function validateForm(formElement) {
    const requiredFields = formElement.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.classList.add('is-invalid');
            isValid = false;
        } else {
            field.classList.remove('is-invalid');
        }
    });
    
    return isValid;
}

/**
 * Show notification toast
 */
function showNotification(message, type = 'info', duration = 4000) {
    const toastContainer = document.getElementById('toast-container') || createToastContainer();
    
    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-white bg-${type} border-0 show`;
    toast.role = 'alert';
    toast.style.minWidth = '250px';
    
    const iconMap = {
        'success': 'check-circle-fill',
        'danger': 'exclamation-triangle-fill',
        'warning': 'exclamation-triangle-fill',
        'info': 'info-circle-fill'
    };
    
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                <i class="bi bi-${iconMap[type]} me-2"></i>${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" onclick="this.closest('.toast').remove()"></button>
        </div>
    `;
    
    toastContainer.appendChild(toast);
    
    // Auto remove after duration
    setTimeout(() => {
        if (toast.parentNode) {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 300);
        }
    }, duration);
}

/**
 * Create toast container if not exists
 */
function createToastContainer() {
    const container = document.createElement('div');
    container.id = 'toast-container';
    container.className = 'toast-container position-fixed top-0 end-0 p-3';
    container.style.zIndex = '9999';
    document.body.appendChild(container);
    return container;
}

/**
 * Show loading overlay for AJAX operations
 */
function showLoadingOverlay(target = document.body) {
    const overlay = document.createElement('div');
    overlay.className = 'loading-overlay';
    overlay.innerHTML = `
        <div class="text-center text-primary">
            <div class="spinner-border" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <div class="mt-2">Memuat data...</div>
        </div>
    `;
    
    // Add overlay styles
    overlay.style.cssText = `
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255,255,255,0.8);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
    `;
    
    target.style.position = 'relative';
    target.appendChild(overlay);
    return overlay;
}

/**
 * Hide loading overlay
 */
function hideLoadingOverlay(target = document.body) {
    const overlay = target.querySelector('.loading-overlay');
    if (overlay) {
        overlay.remove();
    }
}

/**
 * Legacy functions untuk compatibility (jika masih ada referensi)
 */
function evaluasiUK(opdId, namaOpd) {
    console.log('Legacy function - redirecting to new interface');
}

function evaluasiUP(opdId, namaOpd) {
    console.log('Legacy function - redirecting to new interface');
}

/**
 * Load checkbox states from localStorage
 */
function loadCheckboxStates() {
    const checkboxes = document.querySelectorAll('.action-checkbox');
    
    checkboxes.forEach(checkbox => {
        const unitId = checkbox.getAttribute('data-unit');
        const unitType = checkbox.getAttribute('data-type');
        const action = checkbox.getAttribute('data-action');
        const storageKey = `process_${unitType}_${unitId}_${action}`;
        
        // Check if this process was completed
        if (localStorage.getItem(storageKey) === 'completed') {
            checkbox.checked = true;
        }
    });
    
    console.log('📋 Checkbox states loaded from localStorage');
}

/**
 * Update unit progress indicator (optional - for future enhancement)
 */
function updateUnitProgress(unitId, unitType) {
    // Count completed processes for this unit
    const unitCheckboxes = document.querySelectorAll(`[data-unit="${unitId}"][data-type="${unitType}"]`);
    const completedCount = Array.from(unitCheckboxes).filter(cb => cb.checked).length;
    const totalCount = unitCheckboxes.length;
    
    console.log(`📊 Unit ${unitType.toUpperCase()} ${unitId}: ${completedCount}/${totalCount} processes completed`);
    
    // Could add visual progress indicator here if needed
    if (completedCount === totalCount) {
        console.log(`🎉 All processes completed for ${unitType.toUpperCase()} ${unitId}!`);
    }
}

/**
 * Clear all process status (utility function)
 */
function clearAllProcessStatus() {
    if (confirm('Apakah Anda yakin ingin menghapus semua status proses yang telah disimpan?')) {
        // Clear all process-related localStorage items
        Object.keys(localStorage).forEach(key => {
            if (key.startsWith('process_')) {
                localStorage.removeItem(key);
            }
        });
        
        // Uncheck all checkboxes
        document.querySelectorAll('.action-checkbox').forEach(checkbox => {
            checkbox.checked = false;
        });
        
        showNotification('Semua status proses telah dihapus', 'info');
        console.log('🧹 All process statuses cleared');
    }
}

/**
 * Load dynamic form in current panel (for selected unit)
 * Now shows pre-included forms instead of AJAX loading
 */
function loadDynamicForm(formType) {
    if (!selectedUnit || !selectedUnit.id) {
        showNotification('Pilih unit terlebih dahulu', 'warning');
        return;
    }
    
    console.log('🔄 Loading dynamic form:', formType);
    
    // Hide all form contents first
    document.querySelectorAll('#dynamic-form-container > div').forEach(div => {
        div.style.display = 'none';
    });
    
    // Form titles mapping
    const formTitles = {
        'data_umum_uk': 'Data Umum Unit Kearsipan',
        'data_umum_up': 'Data Umum Unit Pengolah',
        'evaluasi_uk': 'Evaluasi Unit Kearsipan',
        'evaluasi_up': 'Evaluasi Unit Pengolah'
    };
    
    // Update form header
    document.getElementById('dynamic-form-name').textContent = formTitles[formType] || 'Form Evaluasi';
    document.getElementById('dynamic-form-breadcrumb').textContent = `${selectedUnit.name} - ${formTitles[formType]}`;
    
    // Show appropriate form content
    const contentId = formType === 'data_umum_uk' ? 'form-uk-content' : 'form-up-content';
    const contentDiv = document.getElementById(contentId);
    
    if (contentDiv) {
        contentDiv.style.display = 'block';
        
        // Update form fields with selected unit data
        updateFormWithSelectedUnit(formType);
        
        // Show dynamic form containers
        document.getElementById('dynamic-form-header').style.display = 'block';
        document.getElementById('dynamic-form-container').style.display = 'block';
        
        // Hide welcome panel
        document.getElementById('welcome-panel').classList.remove('active');
        
        console.log('✅ Dynamic form displayed:', formType);
    } else {
        console.error('❌ Form content not found:', contentId);
        showNotification('Form tidak tersedia: ' + formType, 'danger');
    }
}

/**
 * Update form fields dengan data unit yang dipilih
 */
function updateFormWithSelectedUnit(formType) {
    if (formType === 'data_umum_uk') {
        // Update UK form fields
        document.getElementById('uk-opd-id').value = selectedUnit.opdId;
        document.getElementById('uk-unit-id').value = selectedUnit.id;
        document.getElementById('uk-nama-unit').value = selectedUnit.name;
        
        // Load existing data for UK form
        loadExistingUKData(selectedUnit.opdId, selectedUnit.id);
        
    } else if (formType === 'data_umum_up') {
        // Update UP form fields
        document.getElementById('up-opd-id').value = selectedUnit.opdId;
        document.getElementById('up-unit-id').value = selectedUnit.id;
        document.getElementById('up-nama-unit').value = selectedUnit.name;
        
        // Load existing data for UP form
        loadExistingUPData(selectedUnit.opdId, selectedUnit.id);
    }
    
    console.log('📝 Form fields updated with selected unit data:', selectedUnit);
}

/**
 * Load existing UK data from database via AJAX
 */
function loadExistingUKData(opdId, unitId) {
    const url = `?action=load_uk_data&opd_id=${opdId}&unit_id=${unitId}&tahun_id=<?= $tahun_id ?>`;
    
    // Show loading indicator
    showNotification('Memuat data existing...', 'info', 2000);
    
    fetch(url, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(result => {
        if (result.success && result.data) {
            populateUKForm(result.data);
            showNotification('Data existing berhasil dimuat', 'success', 3000);
            console.log('✅ UK data loaded and populated');
        } else {
            console.log('ℹ️ No existing UK data found');
        }
    })
    .catch(error => {
        console.error('❌ Error loading UK data:', error);
        showNotification('Gagal memuat data existing', 'warning', 3000);
    });
}

/**
 * Load existing UP data from database via AJAX
 */
function loadExistingUPData(opdId, unitId) {
    const url = `?action=load_up_data&opd_id=${opdId}&unit_id=${unitId}&tahun_id=<?= $tahun_id ?>`;
    
    // Show loading indicator
    showNotification('Memuat data existing...', 'info', 2000);
    
    fetch(url, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(result => {
        if (result.success && result.data) {
            populateUPForm(result.data);
            showNotification('Data existing berhasil dimuat', 'success', 3000);
            console.log('✅ UP data loaded and populated');
        } else {
            console.log('ℹ️ No existing UP data found');
        }
    })
    .catch(error => {
        console.error('❌ Error loading UP data:', error);
        showNotification('Gagal memuat data existing', 'warning', 3000);
    });
}

/**
 * Populate UK form with existing data
 */
function populateUKForm(data) {
    console.log('🔍 Raw data received for UK form:', data);
    
    // Map database fields to form fields
    const fieldMapping = {
        'uk-nama-unit': data.nama_unit,
        'uk-alamat-unit': data.alamat_unit, 
        'uk-penanggung-jawab': data.nama_penanggung_jawab,
        'uk-arsiparis': data.jumlah_arsiparis,
        'uk-pengelola-arsip': data.jumlah_pengelola_arsip,
        'uk-pengguna-arsip': data.jumlah_pengguna_arsip,
        'uk-volume-arsip': data.volume_arsip_inaktif,
        'uk-arsip-terdaftar': data.jumlah_arsip_inaktif_terdaftar,
        'uk-tahun-tertua': data.tahun_arsip_inaktif_tertua,
        'uk-narahubung': data.nama_narahubung,
        'uk-nomor-hp': data.nomor_hp
    };
    
    console.log('🗂️ Field mapping for UK form:', fieldMapping);
    
    // Populate form fields
    Object.keys(fieldMapping).forEach(fieldId => {
        const field = document.getElementById(fieldId);
        if (field) {
            const value = fieldMapping[fieldId];
            if (value !== null && value !== undefined) {
                field.value = String(value);
                console.log(`✅ Set ${fieldId} = "${value}"`);
            } else {
                field.value = '';
                console.log(`⚠️ Field ${fieldId} set to empty (value was: ${value})`);
            }
        } else {
            console.error(`❌ Field not found: ${fieldId}`);
        }
    });
    
    console.log('📝 UK form populated with existing data');
}

/**
 * Populate UP form with existing data
 */
function populateUPForm(data) {
    // Map database fields to form fields
    const fieldMapping = {
        'up-nama-unit': data.nama_unit,
        'up-alamat-unit': data.alamat_unit,
        'up-penanggung-jawab': data.nama_penanggung_jawab,
        'up-jumlah-pegawai': data.jumlah_pegawai,
        'up-telepon': data.telepon,
        'up-email': data.email,
        'up-website': data.website
    };
    
    // Populate form fields
    Object.keys(fieldMapping).forEach(fieldId => {
        const field = document.getElementById(fieldId);
        if (field && fieldMapping[fieldId] !== null && fieldMapping[fieldId] !== undefined) {
            field.value = fieldMapping[fieldId] || '';
        }
    });
    
    console.log('📝 UP form populated with existing data');
}

/**
 * Initialize form validation on page load
 */
document.addEventListener('DOMContentLoaded', function() {
    // Enable Bootstrap form validation
    const forms = document.querySelectorAll('.needs-validation');
    
    forms.forEach(function(form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
                showNotification('Mohon isi semua field yang wajib diisi!', 'warning');
            }
            
            form.classList.add('was-validated');
        });
    });
    
    console.log('📋 Form validation initialized');
});

// Function showDynamicLoading dan hideDynamicLoading dihapus karena tidak menggunakan AJAX loading lagi

// Function selectUnitEnhanced dihapus - tidak diperlukan lagi karena selectUnit sudah langsung memanggil loadDynamicForm
</script>