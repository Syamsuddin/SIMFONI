<?php
/**
 * SIMFONI - evaluasiMandiriUK.php
 * 
 * Unit Kearsipan module - evaluasiMandiriUK.
 * 
 * @filename    evaluasiMandiriUK.php
 * @description Unit Kearsipan module - evaluasiMandiriUK (PJ_UK Implementation)
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

// File ini di-include dari evaluasiMandiri.php
// Variables yang tersedia: $pdo, $auth, $userContext, $isAdmin = false

// Start output buffering to prevent headers already sent errors
ob_start();

require_once __DIR__ . '/../../lib/config.php';
require_once __DIR__ . '/../../lib/system_context.php';

// Helper function untuk konversi size string ke bytes
function return_bytes($val) {
    $val = trim($val);
    $last = strtolower($val[strlen($val)-1]);
    $val = (int) $val;
    switch($last) {
        case 'g':
            $val *= 1024;
        case 'm':
            $val *= 1024;
        case 'k':
            $val *= 1024;
    }
    return $val;
}

// AJAX Handler - Harus diproses sebelum session checks dan output apapun
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    // Handler untuk AJAX requests yang membutuhkan JSON response
    if (in_array($action, ['upload_file', 'delete_file'])) {
        // Suppress ALL error output to prevent JSON corruption
        error_reporting(0);
        ini_set('display_errors', 0);
        ini_set('log_errors', 1);
        
        // Clear any previous output and buffers aggressively
        while (ob_get_level()) {
            ob_end_clean();
        }
        
        // Start fresh output buffering with callback to clean any stray output
        ob_start(function($buffer) {
            // Remove any PHP errors, warnings, or notices from buffer
            $buffer = preg_replace('/^.*?(PHP|Notice|Warning|Error).*?\n/m', '', $buffer);
            // Remove breadcrumb errors specifically
            $buffer = preg_replace('/^.*?Breadcrumb.*?\n/m', '', $buffer);
            return $buffer;
        });
        
        // Set JSON headers early
        header('Content-Type: application/json; charset=utf-8');
        
        // Pastikan koneksi database ada
        if (!$conn) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Koneksi database tidak tersedia']);
            if (function_exists('fastcgi_finish_request')) {
                fastcgi_finish_request();
            }
            exit;
        }
        
        // Ambil data dari POST
        $user_id = intval($_POST['user_id'] ?? 0);
        $tahun_id = intval($_POST['tahun_id'] ?? 0);
        
        if (!$user_id || !$tahun_id) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Parameter user_id atau tahun_id tidak valid']);
            if (function_exists('fastcgi_finish_request')) {
                fastcgi_finish_request();
            }
            exit;
        }
        
        // Validasi jadwal evaluasi mandiri untuk AJAX operations
        try {
            $stmt = $conn->prepare("
                SELECT id, tahapan as nama_tahapan, mulai, selesai, aktif
                FROM jadwal_evaluasi 
                WHERE tahun_id = ? 
                AND LOWER(tahapan) LIKE '%evaluasi mandiri%'
                AND aktif = 1
                ORDER BY mulai ASC
                LIMIT 1
            ");
            $stmt->execute([$tahun_id]);
            $schedule = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($schedule) {
                $today = date('Y-m-d');
                $startDate = $schedule['mulai'];
                $endDate = $schedule['selesai'];
                
                if ($today < $startDate) {
                    throw new Exception('Evaluasi mandiri belum dibuka. Periode: ' . date('d/m/Y', strtotime($startDate)) . ' - ' . date('d/m/Y', strtotime($endDate)));
                } elseif ($today > $endDate) {
                    throw new Exception('Periode evaluasi mandiri telah berakhir. Periode: ' . date('d/m/Y', strtotime($startDate)) . ' - ' . date('d/m/Y', strtotime($endDate)));
                }
            } else {
                throw new Exception('Jadwal evaluasi mandiri belum ditetapkan untuk tahun ini.');
            }
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
            if (function_exists('fastcgi_finish_request')) {
                fastcgi_finish_request();
            }
            exit;
        }
        
        // Handler upload file
        if ($action === 'upload_file') {
            try {
                // Debug: Log received data
                error_log("Upload File Debug - POST data: " . print_r($_POST, true));
                error_log("Upload File Debug - FILES data: " . print_r($_FILES, true));
                
                // Cek ukuran POST data
                $postSize = $_SERVER['CONTENT_LENGTH'] ?? 0;
                $maxPostSize = ini_get('post_max_size');
                $maxPostSizeBytes = return_bytes($maxPostSize);
                
                if ($postSize > $maxPostSizeBytes) {
                    throw new Exception("Data yang dikirim terlalu besar ($postSize bytes). Maksimal yang diizinkan: $maxPostSize");
                }
                
                if (!isset($_FILES['files']) || empty($_FILES['files']['name'][0])) {
                    throw new Exception('Tidak ada file yang diupload');
                }
                
                $instrumen_id = intval($_POST['instrumen_id']);
                
                // Debug: Log IDs
                error_log("Upload File Debug - instrumen_id: $instrumen_id, user_id: $user_id, tahun_id: $tahun_id");
                
                // Pastikan atau buat workflow_evaluasi untuk OPD ini
                $stmt = $conn->prepare("
                    SELECT we.id, we.unit_id, v.uk_opd_id, o.singkatan as opd_singkatan, t.nama_tahun
                    FROM workflow_evaluasi we
                    JOIN v_user_context_resolution v ON we.unit_id = v.unit_kearsipan_id
                    JOIN opd o ON v.uk_opd_id = o.id
                    JOIN tahun t ON we.tahun_id = t.id
                    WHERE we.tahun_id = ? AND v.user_id = ? AND we.unit_type = 'unit_kearsipan'
                ");
                $stmt->execute([$tahun_id, $user_id]);
                $workflow = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if (!$workflow) {
                    // Ambil data user, OPD dan tahun
                    $stmt = $conn->prepare("
                        SELECT v.unit_kearsipan_id, v.uk_opd_id, o.singkatan as opd_singkatan, t.nama_tahun
                        FROM v_user_context_resolution v
                        JOIN opd o ON v.uk_opd_id = o.id
                        JOIN tahun t ON t.id = ?
                        WHERE v.user_id = ?
                    ");
                    $stmt->execute([$tahun_id, $user_id]);
                    $user_data = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if (!$user_data || !$user_data['unit_kearsipan_id'] || !$user_data['uk_opd_id']) {
                        throw new Exception('User tidak memiliki unit_kearsipan_id atau uk_opd_id yang valid');
                    }
                    
                    // Buat workflow baru
                    $stmt = $conn->prepare("
                        INSERT INTO workflow_evaluasi (tahun_id, unit_id, unit_type, current_stage_id, started_at)
                        VALUES (?, ?, 'unit_kearsipan', 2, NOW())
                    ");
                    $stmt->execute([$tahun_id, $user_data['unit_kearsipan_id']]);
                    $workflow_id = $conn->lastInsertId();
                    $opd_singkatan = $user_data['opd_singkatan'];
                    $nama_tahun = $user_data['nama_tahun'];
                    
                    error_log("Upload File Debug - Created new workflow_id: $workflow_id for OPD: $opd_singkatan");
                } else {
                    $workflow_id = $workflow['id'];
                    $opd_singkatan = $workflow['opd_singkatan'];
                    $nama_tahun = $workflow['nama_tahun'];
                    error_log("Upload File Debug - Using existing workflow_id: $workflow_id for OPD: $opd_singkatan");
                }
                
                // Buat direktori berdasarkan nama tahun dan singkatan OPD
                $uploadDir = __DIR__ . '/../../uploads/evaluasi/' . $nama_tahun . '/' . $opd_singkatan . '/';
                if (!is_dir($uploadDir)) {
                    if (!mkdir($uploadDir, 0755, true)) {
                        throw new Exception('Gagal membuat direktori upload: ' . $uploadDir);
                    }
                    error_log("Upload File Debug - Created directory: $uploadDir");
                }
                
                $uploadedFiles = [];
                $files = $_FILES['files'];
                
                for ($i = 0; $i < count($files['name']); $i++) {
                    // Cek error upload per file
                    $uploadError = $files['error'][$i];
                    
                    if ($uploadError !== UPLOAD_ERR_OK) {
                        $errorMessages = [
                            UPLOAD_ERR_INI_SIZE => 'File terlalu besar (melebihi upload_max_filesize)',
                            UPLOAD_ERR_FORM_SIZE => 'File terlalu besar (melebihi MAX_FILE_SIZE)',
                            UPLOAD_ERR_PARTIAL => 'File hanya terupload sebagian',
                            UPLOAD_ERR_NO_FILE => 'Tidak ada file yang diupload',
                            UPLOAD_ERR_NO_TMP_DIR => 'Direktori temporary tidak ditemukan',
                            UPLOAD_ERR_CANT_WRITE => 'Gagal menulis file ke disk',
                            UPLOAD_ERR_EXTENSION => 'Upload dihentikan oleh ekstensi PHP'
                        ];
                        
                        $errorMsg = $errorMessages[$uploadError] ?? "Error upload tidak dikenal: $uploadError";
                        throw new Exception("Error upload file '{$files['name'][$i]}': $errorMsg");
                    }
                    
                    $fileName = $files['name'][$i];
                    $tmpName = $files['tmp_name'][$i];
                    $fileSize = $files['size'][$i];
                    $fileType = $files['type'][$i];
                    
                    error_log("Upload File Debug - Processing file: $fileName, size: $fileSize, type: $fileType");
                    
                    // Validasi file size menggunakan konfigurasi server
                    $maxFileSize = return_bytes(ini_get('upload_max_filesize'));
                    if ($fileSize > $maxFileSize) {
                        $maxSizeMB = round($maxFileSize / (1024 * 1024));
                        $fileSizeMB = round($fileSize / (1024 * 1024), 1);
                        throw new Exception('File ' . $fileName . " terlalu besar ({$fileSizeMB}MB). Maksimal {$maxSizeMB}MB per file.");
                    }
                    
                    // Validasi file type (PDF only)
                    if ($fileType !== 'application/pdf') {
                        throw new Exception('Format file ' . $fileName . ' tidak diizinkan. Hanya file PDF yang diperbolehkan.');
                    }
                    
                    // Validasi ekstensi file
                    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                    if ($fileExt !== 'pdf') {
                        throw new Exception('File ' . $fileName . ' harus berekstensi .pdf');
                    }
                    
                    // Generate unique filename dengan format yang lebih baik
                    // Format: {nama_tahun}_{unit_type}_{kode_instrumen}_{opd_singkatan}_{timestamp}_{counter}.pdf
                    // Contoh: 2025_UK_UKA001_BAPPELITBANGDA_20250807143052_001.pdf
                    
                    // Ambil kode instrumen dari database
                    $stmt_instrumen = $conn->prepare("SELECT kode FROM instrumen WHERE id = ?");
                    $stmt_instrumen->execute([$instrumen_id]);
                    $kode_instrumen = $stmt_instrumen->fetchColumn() ?: "INS{$instrumen_id}";
                    
                    // Clean kode instrumen (hapus karakter yang tidak diinginkan)
                    $kode_instrumen = preg_replace('/[^A-Za-z0-9]/', '', $kode_instrumen);
                    
                    // Clean nama tahun dan singkatan OPD untuk filename
                    $clean_tahun = preg_replace('/[^A-Za-z0-9]/', '', $nama_tahun);
                    $clean_opd = preg_replace('/[^A-Za-z0-9]/', '', $opd_singkatan);
                    
                    // Tentukan unit type
                    $unit_type = 'UK'; // Default untuk evaluasi mandiri unit kearsipan
                    
                    // Generate timestamp
                    $timestamp = date('YmdHis');
                    
                    // Cek apakah sudah ada file dengan nama serupa untuk counter
                    $baseFileName = "{$clean_tahun}_{$unit_type}_{$kode_instrumen}_{$clean_opd}_{$timestamp}";
                    $counter = 1;
                    
                    // Cek existing files di database untuk counter
                    $stmt_count = $conn->prepare("
                        SELECT COUNT(*) FROM evaluation_files 
                        WHERE file_path LIKE ? AND is_active = 1
                    ");
                    $searchPattern = "%{$baseFileName}_%";
                    $stmt_count->execute([$searchPattern]);
                    $existingCount = $stmt_count->fetchColumn();
                    $counter = $existingCount + 1;
                    
                    $uniqueFileName = "{$baseFileName}_" . str_pad($counter, 3, '0', STR_PAD_LEFT) . '.pdf';
                    $filePath = $uploadDir . $uniqueFileName;
                    $relativePath = 'evaluasi/' . $nama_tahun . '/' . $opd_singkatan . '/' . $uniqueFileName;
                    
                    error_log("Upload File Debug - Generated filename: $uniqueFileName");
                    
                    if (move_uploaded_file($tmpName, $filePath)) {
                        // Simpan ke database dengan metadata tambahan
                        $stmt = $conn->prepare("
                            INSERT INTO evaluation_files 
                            (workflow_id, stage_id, instrumen_id, file_name, file_path, file_size, file_type, uploaded_by, upload_notes, is_active)
                            VALUES (?, 2, ?, ?, ?, ?, ?, ?, ?, 1)
                        ");
                        
                        // Buat catatan upload yang informatif
                        $upload_notes = json_encode([
                            'original_filename' => $fileName,
                            'kode_instrumen' => $kode_instrumen,
                            'unit_type' => $unit_type,
                            'upload_timestamp' => $timestamp,
                            'counter' => $counter,
                            'tahun_evaluasi' => $nama_tahun,
                            'opd_singkatan' => $opd_singkatan,
                            'folder_structure' => "{$nama_tahun}/{$opd_singkatan}"
                        ]);
                        
                        if ($stmt->execute([$workflow_id, $instrumen_id, $fileName, $relativePath, $fileSize, $fileType, $user_id, $upload_notes])) {
                            $uploadedFiles[] = $fileName;
                            error_log("Upload File Debug - File saved to database: $fileName -> $uniqueFileName (Folder: {$nama_tahun}/{$opd_singkatan})");
                        } else {
                            error_log("Upload File Debug - Database insert failed: " . print_r($stmt->errorInfo(), true));
                            throw new Exception('Gagal menyimpan file ke database');
                        }
                    } else {
                        throw new Exception('Gagal memindahkan file: ' . $fileName . ' ke ' . $filePath);
                    }
                }
                
                $response = [
                    'success' => true,
                    'message' => 'File berhasil diupload: ' . implode(', ', $uploadedFiles)
                ];
                
                error_log("Upload File Debug - About to send response: " . json_encode($response));
                
                // Ensure clean JSON output with aggressive buffer cleaning
                ob_clean(); // Clear any buffered output
                
                // Final response preparation
                $cleanResponse = json_encode($response);
                
                // Send headers again to be sure
                header('Content-Type: application/json; charset=utf-8');
                header('Cache-Control: no-cache');
                http_response_code(200);
                
                // Output only the JSON
                echo $cleanResponse;
                
                error_log("Upload File Debug - Response sent successfully");
                
                // Force immediate exit and flush output
                if (function_exists('fastcgi_finish_request')) {
                    fastcgi_finish_request();
                }
                ob_end_flush();
                exit;
                
            } catch (Exception $e) {
                error_log("Upload File Debug - Exception caught: " . $e->getMessage());
                error_log("Upload File Debug - Exception trace: " . $e->getTraceAsString());
                
                // Ensure clean JSON error output
                ob_clean(); // Clear any buffered output
                header('Content-Type: application/json; charset=utf-8');
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => $e->getMessage()
                ]);
                
                // Force immediate exit to prevent any additional output
                if (function_exists('fastcgi_finish_request')) {
                    fastcgi_finish_request();
                }
                exit;
            }
        }
        
        // Handler delete file
        if ($action === 'delete_file') {
            try {
                $file_id = intval($_POST['file_id'] ?? 0);
                
                if (!$file_id) {
                    throw new Exception('File ID tidak valid');
                }
                
                error_log("Delete File Debug - file_id: $file_id, user_id: $user_id, tahun_id: $tahun_id");
                
                // Ambil info file dengan validasi ownership dan workflow
                $stmt = $conn->prepare("
                    SELECT ef.*, we.tahun_id, we.unit_id
                    FROM evaluation_files ef 
                    JOIN workflow_evaluasi we ON ef.workflow_id = we.id
                    WHERE ef.id = ? AND ef.uploaded_by = ? AND ef.is_active = 1
                ");
                $stmt->execute([$file_id, $user_id]);
                $file = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if (!$file) {
                    error_log("Delete File Debug - File not found or no access for file_id: $file_id, user_id: $user_id");
                    
                    // Check if file exists but already deleted (is_active = 0)
                    $stmt_deleted = $conn->prepare("
                        SELECT ef.*, we.tahun_id, we.unit_id
                        FROM evaluation_files ef 
                        JOIN workflow_evaluasi we ON ef.workflow_id = we.id
                        WHERE ef.id = ? AND ef.uploaded_by = ? AND ef.is_active = 0
                    ");
                    $stmt_deleted->execute([$file_id, $user_id]);
                    $deleted_file = $stmt_deleted->fetch(PDO::FETCH_ASSOC);
                    
                    if ($deleted_file) {
                        throw new Exception('File sudah dihapus sebelumnya');
                    } else {
                        throw new Exception('File tidak ditemukan atau tidak memiliki akses');
                    }
                }
                
                error_log("Delete File Debug - File found: " . print_r($file, true));
                
                // Validasi bahwa file belongs to current tahun/workflow
                if ($file['tahun_id'] != $tahun_id) {
                    error_log("Delete File Debug - Tahun mismatch: file_tahun={$file['tahun_id']}, current_tahun=$tahun_id");
                    throw new Exception('File tidak dapat dihapus - tahun tidak sesuai');
                }
                
                // Hapus file fisik
                $fullPath = __DIR__ . '/../../uploads/' . $file['file_path'];
                if (file_exists($fullPath)) {
                    if (unlink($fullPath)) {
                        error_log("Delete File Debug - Physical file deleted: $fullPath");
                    } else {
                        error_log("Delete File Debug - Failed to delete physical file: $fullPath");
                        // Continue with database deletion even if physical file deletion fails
                    }
                } else {
                    error_log("Delete File Debug - Physical file not found: $fullPath");
                }
                
                // Update database (soft delete)
                $stmt = $conn->prepare("UPDATE evaluation_files SET is_active = 0 WHERE id = ?");
                if ($stmt->execute([$file_id])) {
                    error_log("Delete File Debug - Database updated successfully for file_id: $file_id");
                } else {
                    error_log("Delete File Debug - Database update failed: " . print_r($stmt->errorInfo(), true));
                    throw new Exception('Gagal menghapus file dari database');
                }
                
                // Ensure clean JSON output
                ob_clean(); // Clear any buffered output
                
                // Final check - capture and clean any remaining output
                $cleanResponse = json_encode([
                    'success' => true,
                    'message' => 'File berhasil dihapus',
                    'file_id' => $file_id,
                    'file_name' => $file['file_name']
                ]);
                
                // Send headers again to be sure
                header('Content-Type: application/json; charset=utf-8');
                header('Cache-Control: no-cache');
                http_response_code(200);
                
                // Output only the JSON
                echo $cleanResponse;
                
                error_log("Delete File Debug - Success response sent for file_id: $file_id");
                
                // Force immediate exit and flush output
                if (function_exists('fastcgi_finish_request')) {
                    fastcgi_finish_request();
                }
                ob_end_flush();
                exit;
                
            } catch (Exception $e) {
                error_log("Delete File Debug - Exception: " . $e->getMessage());
                error_log("Delete File Debug - Exception trace: " . $e->getTraceAsString());
                
                // Ensure clean JSON error output
                ob_clean(); // Clear any buffered output
                
                // Prepare clean error response
                $errorResponse = json_encode([
                    'success' => false,
                    'message' => $e->getMessage()
                ]);
                
                // Send headers again to be sure
                header('Content-Type: application/json; charset=utf-8');
                header('Cache-Control: no-cache');
                http_response_code(400);
                
                // Output only the JSON
                echo $errorResponse;
                
                // Force immediate exit and flush output
                if (function_exists('fastcgi_finish_request')) {
                    fastcgi_finish_request();
                }
                ob_end_flush();
                exit;
            }
        }
    }
}

// Inisialisasi variabel
$errorMsg = '';
$isSuccess = false;

// Ambil tahun_id dari system context
$systemContext = getSystemContext();
$tahun_aktif = $systemContext['tahun_aktif'] ?? null;
$tahapan_aktif = $systemContext['tahapan_aktif'] ?? null;

if (!$tahun_aktif) {
    $errorMsg = 'Tidak ada tahun evaluasi yang aktif. Hubungi administrator.';
    $tahun_id = null;
} else {
    $tahun_id = $tahun_aktif['id'];
}

// Pengecekan jadwal evaluasi mandiri
$isEvaluationPeriodActive = false;
$isEvaluationPeriodEnded = false;
$scheduleMessage = '';
$currentSchedule = null;

if ($conn && $tahun_id) {
    try {
        // Cek jadwal evaluasi mandiri yang aktif
        $stmt = $conn->prepare("
            SELECT id, tahapan as nama_tahapan, mulai, selesai, aktif
            FROM jadwal_evaluasi 
            WHERE tahun_id = ? 
            AND LOWER(tahapan) LIKE '%evaluasi mandiri%'
            AND aktif = 1
            ORDER BY mulai ASC
            LIMIT 1
        ");
        $stmt->execute([$tahun_id]);
        $currentSchedule = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($currentSchedule) {
            $today = date('Y-m-d');
            $startDate = $currentSchedule['mulai'];
            $endDate = $currentSchedule['selesai'];
            
            if ($today >= $startDate && $today <= $endDate) {
                $isEvaluationPeriodActive = true;
                $scheduleMessage = "Periode evaluasi mandiri: " . date('d/m/Y', strtotime($startDate)) . " - " . date('d/m/Y', strtotime($endDate));
            } elseif ($today < $startDate) {
                $scheduleMessage = "Evaluasi mandiri belum dibuka. Periode: " . date('d/m/Y', strtotime($startDate)) . " - " . date('d/m/Y', strtotime($endDate));
            } else {
                $isEvaluationPeriodEnded = true;
                $scheduleMessage = "Periode evaluasi mandiri telah berakhir. Periode: " . date('d/m/Y', strtotime($startDate)) . " - " . date('d/m/Y', strtotime($endDate)) . ". Form ditampilkan dalam mode baca saja.";
            }
        } else {
            $scheduleMessage = "Jadwal evaluasi mandiri belum ditetapkan untuk tahun ini.";
        }
    } catch (Exception $e) {
        error_log("Error checking evaluation schedule: " . $e->getMessage());
        $scheduleMessage = "Error mengecek jadwal evaluasi.";
    }
}

// Ambil user_id dari session
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_context'])) {
    // Clear output buffer before redirect
    if (ob_get_level()) {
        ob_end_clean();
    }
    header('Location: /simfoni/page/auth/login.php?error=session_expired');
    exit;
}

$user_id = $_SESSION['user_id'];

// Validasi koneksi database dan tahun aktif
if (!$conn) {
    $errorMsg = 'Koneksi database tidak tersedia.';
}

if (!$tahun_id) {
    $errorMsg = 'Tidak ada tahun evaluasi yang aktif. Hubungi administrator.';
}

// Cek apakah ada parameter success dari redirect
if (isset($_GET['success']) && $_GET['success'] == '1') {
    $isSuccess = true;
}

// Handler POST untuk simpan jawaban evaluasi (non-AJAX)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $conn && $tahun_id) {
    $action = $_POST['action'];
    
    if ($action === 'save') {
        // Debug logging
        error_log("=== SAVE EVALUATION DEBUG ===");
        error_log("POST data: " . print_r($_POST, true));
        error_log("user_id: $user_id, tahun_id: $tahun_id");
        error_log("isEvaluationPeriodActive: " . ($isEvaluationPeriodActive ? 'true' : 'false'));
        error_log("scheduleMessage: $scheduleMessage");
        
        try {
            // Validasi jadwal evaluasi mandiri
            if (!$isEvaluationPeriodActive) {
                error_log("Schedule validation failed");
                throw new Exception('Tidak dapat menyimpan evaluasi. ' . $scheduleMessage);
            }
            
            $jawaban = $_POST['jawaban'] ?? [];
            
            error_log("Jawaban received: " . print_r($jawaban, true));
            
            if (empty($jawaban)) {
                error_log("No answers provided");
                throw new Exception('Belum ada jawaban yang dipilih!');
            }
            
            error_log("Starting transaction");
            $conn->beginTransaction();
            
            $successCount = 0;
            foreach ($jawaban as $instrumen_id => $pilihan_id) {
                if (empty($pilihan_id)) {
                    error_log("Skipping empty pilihan_id for instrumen_id: $instrumen_id");
                    continue;
                }
                
                $pilihan_id = intval($pilihan_id);
                $instrumen_id = intval($instrumen_id);
                
                error_log("Processing instrumen_id: $instrumen_id, pilihan_id: $pilihan_id");
                
                // Ambil nilai skor dari pilihan jawaban
                $stmt = $conn->prepare("SELECT nilai FROM pilihan_jawaban WHERE id = ?");
                $stmt->execute([$pilihan_id]);
                $skor = $stmt->fetchColumn();
                
                error_log("Score for pilihan_id $pilihan_id: " . ($skor ? $skor : 'NOT FOUND'));
                
                if (!$skor) {
                    error_log("No score found for pilihan_id: $pilihan_id");
                    continue;
                }
                
                // Cek apakah sudah ada jawaban sebelumnya
                $stmt = $conn->prepare("SELECT id FROM jawaban_evaluasi WHERE tahun_id = ? AND user_id = ? AND instrumen_id = ?");
                $stmt->execute([$tahun_id, $user_id, $instrumen_id]);
                $existing = $stmt->fetch(PDO::FETCH_ASSOC);
                
                error_log("Existing answer check for instrumen $instrumen_id: " . ($existing ? "ID {$existing['id']}" : "NOT FOUND"));
                
                if ($existing) {
                    // Update jawaban yang sudah ada
                    error_log("Updating existing answer for instrumen $instrumen_id");
                    $stmt = $conn->prepare("
                        UPDATE jawaban_evaluasi SET 
                            skor_mandiri = ?
                        WHERE tahun_id = ? AND user_id = ? AND instrumen_id = ?
                    ");
                    $result = $stmt->execute([$skor, $tahun_id, $user_id, $instrumen_id]);
                    error_log("Update result: " . ($result ? 'SUCCESS' : 'FAILED'));
                    if (!$result) {
                        error_log("Update error: " . print_r($stmt->errorInfo(), true));
                    } else {
                        $successCount++;
                    }
                } else {
                    // Insert jawaban baru
                    error_log("Inserting new answer for instrumen $instrumen_id");
                    $stmt = $conn->prepare("
                        INSERT INTO jawaban_evaluasi (tahun_id, user_id, instrumen_id, skor_mandiri) 
                        VALUES (?, ?, ?, ?)
                    ");
                    $result = $stmt->execute([$tahun_id, $user_id, $instrumen_id, $skor]);
                    error_log("Insert result: " . ($result ? 'SUCCESS' : 'FAILED'));
                    if (!$result) {
                        error_log("Insert error: " . print_r($stmt->errorInfo(), true));
                    } else {
                        error_log("Insert ID: " . $conn->lastInsertId());
                        $successCount++;
                    }
                }
            }
            
            error_log("Processing complete. Success count: $successCount");
            
            if ($successCount > 0) {
                error_log("Committing transaction");
                $conn->commit();
                error_log("Transaction committed successfully");
            } else {
                error_log("No successful operations, rolling back");
                $conn->rollback();
                throw new Exception('Tidak ada jawaban yang berhasil disimpan');
            }
            
            // Clear output buffer before redirect to prevent headers already sent error
            if (ob_get_level()) {
                ob_end_clean();
            }

            // Build redirect URL preserving existing query (keep current page param)
            $query = $_GET;
            $query['success'] = 1;
            $redirectUrl = $_SERVER['PHP_SELF'] . '?' . http_build_query($query);

            // Redirect setelah berhasil simpan untuk menghindari resubmission (PRG)
            header('Location: ' . $redirectUrl, true, 303);
            exit;
            
        } catch (Exception $e) {
            error_log("Exception caught: " . $e->getMessage());
            error_log("Exception trace: " . $e->getTraceAsString());
            if ($conn->inTransaction()) {
                error_log("Rolling back transaction");
                $conn->rollback();
            }
            $errorMsg = 'Error: ' . $e->getMessage();
            error_log("Final error message: $errorMsg");
        }
    }
}

// Ambil data instrumen untuk UK dengan tahun aktif
$instrumenList = [];
if ($conn && $tahun_id) {
    try {
        $stmt = $conn->prepare("
            SELECT i.*, 
                   GROUP_CONCAT(
                       CONCAT(pj.id, '|', pj.label, '|', pj.deskripsi, '|', pj.nilai) 
                       ORDER BY pj.nilai ASC SEPARATOR '~'
                   ) as pilihan_jawaban
            FROM instrumen i 
            LEFT JOIN pilihan_jawaban pj ON i.id = pj.instrumen_id
            WHERE i.tahun_id = ? AND i.tipe = 'uk' AND i.aktif = 1
            GROUP BY i.id
            ORDER BY i.urutan ASC, i.kode ASC
        ");
        $stmt->execute([$tahun_id]);
        $instrumenList = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        $errorMsg = 'Error mengambil data instrumen: ' . $e->getMessage();
    }
}

// Ambil jawaban yang sudah ada dengan metadata lengkap
$jawabanTersimpan = [];
$evaluationProgress = [
    'total_questions' => 0,
    'answered_questions' => 0,
    'last_saved' => null,
    'completion_percentage' => 0,
    'is_completed' => false
];

if ($conn && $tahun_id) {
    try {
        // Debug info untuk loading jawaban
        if (isset($_SESSION['user_context']['is_admin_mode'])) {
            // error_log("Loading answers in admin mode - tahun_id: $tahun_id, user_id: $user_id");
        }
        
        // Load existing answers with timestamps
        $stmt = $conn->prepare("
            SELECT instrumen_id, skor_mandiri, created_at, updated_at 
            FROM jawaban_evaluasi 
            WHERE tahun_id = ? AND user_id = ? 
            ORDER BY updated_at DESC
        ");
        $stmt->execute([$tahun_id, $user_id]);
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $jawabanTersimpan[$row['instrumen_id']] = [
                'skor' => $row['skor_mandiri'],
                'created_at' => $row['created_at'],
                'updated_at' => $row['updated_at']
            ];
        }
        
        // Calculate progress
        $evaluationProgress['answered_questions'] = count($jawabanTersimpan);
        if (!empty($jawabanTersimpan)) {
            $lastAnswers = array_values($jawabanTersimpan);
            $evaluationProgress['last_saved'] = $lastAnswers[0]['updated_at'];
        }
        
        // Debug info untuk hasil loading jawaban
        if (isset($_SESSION['user_context']['is_admin_mode'])) {
            // error_log("Loaded " . count($jawabanTersimpan) . " answers for user_id: $user_id, tahun_id: $tahun_id");
        }
        
    } catch (Exception $e) {
        error_log("Error loading evaluation progress: " . $e->getMessage());
    }
}

// Ambil nama tahun dan user untuk display
$namaTahun = '';
$namaUser = '';

if ($conn) {
    try {
        if ($tahun_id && $tahun_aktif) {
            // Gunakan data dari system context jika tersedia
            $namaTahun = $tahun_aktif['nama_tahun'] ?? 'Tahun Aktif';
        } elseif ($tahun_id) {
            $stmt = $conn->prepare("SELECT nama_tahun FROM tahun WHERE id = ?");
            $stmt->execute([$tahun_id]);
            $tahun = $stmt->fetch(PDO::FETCH_ASSOC);
            $namaTahun = $tahun ? $tahun['nama_tahun'] : 'Tahun Tidak Ditemukan';
        } else {
            $namaTahun = 'Tidak ada tahun aktif';
        }
        
        // Gunakan nama dari session jika tersedia, jika tidak query database
        $namaUser = $_SESSION['nama_lengkap'] ?? '';
        if (!$namaUser) {
            $stmt = $conn->prepare("SELECT nama_lengkap FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            $namaUser = $user ? $user['nama_lengkap'] : 'User Tidak Ditemukan';
        }
    } catch (Exception $e) {
        $namaTahun = $tahun_aktif['nama_tahun'] ?? 'Error';
        $namaUser = $_SESSION['nama_lengkap'] ?? 'Error';
    }
} else {
    $namaTahun = $tahun_aktif['nama_tahun'] ?? 'Database Error';
    $namaUser = $_SESSION['nama_lengkap'] ?? 'Session Error';
}

// Group instrumen berdasarkan aspek
$grupInstrumen = [];
foreach ($instrumenList as $instrumen) {
    $aspek = $instrumen['aspek'] ?: 'Lainnya';
    $grupInstrumen[$aspek][] = $instrumen;
}
?>

<style>
/* Form styling untuk evaluasi */
.form-control, .form-select {
    border: 2px solid #d1d5db !important;
    border-radius: 6px !important;
    padding: 10px 12px !important;
    font-size: 14px !important;
    transition: all 0.3s ease !important;
}

.form-control:focus, .form-select:focus {
    border-color: #3b82f6 !important;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
    outline: none !important;
}

/* Instrumen card styling */
.instrumen-card {
    border-left: 4px solid #3b82f6;
    margin-bottom: 20px;
    background: #f8fafc;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
}

.instrumen-header {
    background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
    color: white;
    font-weight: 600;
    padding: 15px 20px !important;
}

.instrumen-card .card-body {
    padding: 20px !important;
}

/* Radio button styling yang lebih menarik */
.form-check-input[type=radio] {
    width: 20px;
    height: 20px;
    margin-top: 0.25em;
    border: 2px solid #d1d5db !important;
    background-color: #fff !important;
}

.form-check-input[type=radio]:checked {
    background-color: #3b82f6 !important;
    border-color: #3b82f6 !important;
}

.form-check-input[type=radio]:focus {
    border-color: #3b82f6 !important;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
}

.form-check-label {
    margin-left: 8px;
    font-size: 14px;
    line-height: 1.4;
}

.form-check {
    margin-bottom: 12px;
    padding: 12px 16px;
    border-radius: 6px;
    transition: background-color 0.2s ease;
    border: 1px solid transparent;
}

/* Read-only mode styling */
.readonly-mode .instrumen-card {
    background: #f1f5f9;
    border-left-color: #64748b;
    opacity: 0.8;
}

.readonly-mode .instrumen-header {
    background: linear-gradient(135deg, #64748b 0%, #475569 100%);
}

.readonly-mode .form-check-input:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.readonly-mode .form-check-label {
    color: #64748b;
}

.readonly-mode .file-input:disabled {
    background-color: #f8fafc;
    border-color: #e2e8f0;
    cursor: not-allowed;
}

.readonly-mode .btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.form-check:hover {
    background-color: #f1f5f9;
    border-color: #e2e8f0;
}

.form-check-input:checked + .form-check-label {
    font-weight: 500;
    color: #1e40af;
}

/* Progress indicator */
.progress-info {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    border-radius: 10px;
    padding: 15px 20px;
    margin-bottom: 20px;
}

/* Definisi toggle */
.definisi-content {
    display: none;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 6px;
    padding: 20px;
    margin: 15px 0;
    max-height: 300px;
    overflow-y: auto;
}

.definisi-content.show {
    display: block;
}

.btn-definisi {
    font-size: 12px;
    padding: 6px 12px;
    margin-left: auto;
    flex-shrink: 0;
}

/* Aspek section */
.aspek-section {
    margin-bottom: 40px;
}

.aspek-header {
    background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
    color: white;
    padding: 15px 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 18px;
    font-weight: 600;
}

/* File Upload Styling */
.file-upload-section {
    background: #f8faff;
    border-radius: 8px;
    padding: 15px;
}

.upload-area {
    position: relative;
}

.file-input {
    border: 2px dashed #d1d5db !important;
    border-radius: 8px !important;
    padding: 15px !important;
    background: #fff;
    transition: all 0.3s ease;
}

.file-input:hover {
    border-color: #3b82f6 !important;
    background: #f8fafc;
}

.file-input:focus {
    border-color: #3b82f6 !important;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
}

.file-item {
    border: 1px solid #e5e7eb;
    transition: all 0.2s ease;
}

.file-item:hover {
    border-color: #d1d5db;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.existing-files {
    max-height: 200px;
    overflow-y: auto;
}

.upload-progress {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255,255,255,0.9);
    display: none;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
}

/* Enhanced Edit Mode Styles */
.instrumen-card.answered {
    border-left: 4px solid #28a745;
    background: linear-gradient(to right, #f8fff9, #ffffff);
}

.instrumen-card.answered .card-header {
    background: linear-gradient(135deg, #e8f5e9, #f4f4f4);
}

.progress-card {
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
}

.progress-card:hover {
    border-color: #007bff;
    box-shadow: 0 2px 8px rgba(0,123,255,0.15);
}

    border-left: 4px solid #28a745;
    background: linear-gradient(135deg, #d4edda, #f8f9fa);
    animation: slideDown 0.5s ease-out;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.btn-warning {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

.text-warning {
    animation: fadeInOut 1.5s ease-in-out infinite;
}

@keyframes fadeInOut {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.7; }
}
</style>

<?php if ($errorMsg): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <?= htmlspecialchars($errorMsg) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if ($scheduleMessage): ?>
<div class="alert <?= $isEvaluationPeriodActive ? 'alert-info' : 'alert-warning' ?> alert-dismissible fade show" role="alert">
    <i class="material-icons align-middle me-2"><?= $isEvaluationPeriodActive ? 'schedule' : 'warning' ?></i>
    <strong>Jadwal Evaluasi Mandiri:</strong> <?= htmlspecialchars($scheduleMessage) ?>
    <?php if (!$isEvaluationPeriodActive): ?>
        <br><small>Form evaluasi tidak dapat diisi di luar periode yang telah ditentukan.</small>
    <?php endif; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<main class="py-2 px-4<?= $isEvaluationPeriodEnded ? ' readonly-mode' : '' ?>">
    <section class="w-100" style="max-width: 1050px; margin: 0 auto;">
        <div class="bg-white p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="mb-1"><i class="material-icons align-middle text-primary">assignment</i> Evaluasi Mandiri Unit Kearsipan</h3>
                    <p class="text-muted mb-0">Tahun Evaluasi: <?= htmlspecialchars($namaTahun) ?> | Evaluator: <?= htmlspecialchars($namaUser) ?></p>
                </div>
                <div class="progress-info text-center">
                    <div class="h5 mb-1" id="progressText">0 / <?= count($instrumenList) ?> Pertanyaan</div>
                    <small>Jawaban Tersimpan</small>
                </div>
            </div>

            <?php if (empty($instrumenList)): ?>
                <div class="alert alert-warning">
                    <i class="material-icons align-middle">warning</i>
                    Belum ada instrumen evaluasi yang tersedia untuk tahun ini.
                </div>
            <?php elseif ($isEvaluationPeriodEnded): ?>
                <div class="alert alert-info mb-4">
                    <div class="d-flex align-items-center">
                        <i class="material-icons me-2" style="font-size: 24px;">visibility</i>
                        <div>
                            <h5 class="mb-1">Mode Baca Saja</h5>
                            <p class="mb-0"><?= htmlspecialchars($scheduleMessage) ?></p>
                        </div>
                    </div>
                </div>
            <?php elseif (!$isEvaluationPeriodActive && !$isEvaluationPeriodEnded): ?>
                <div class="alert alert-secondary text-center">
                    <i class="material-icons align-middle" style="font-size: 48px; color: #6c757d;">lock</i>
                    <h5 class="mt-3">Formulir Evaluasi Mandiri Belum Dibuka</h5>
                    <p class="text-muted">
                        <?= htmlspecialchars($scheduleMessage) ?><br>
                        Silakan hubungi administrator jika ada pertanyaan terkait jadwal evaluasi.
                    </p>
                </div>
            <?php else: ?>

            <!-- Evaluation Status dan Progress Enhanced -->
            <div class="row mb-4">
                <div class="col-md-8">
                    <div class="alert alert-info d-flex align-items-center">
                        <i class="material-icons me-2">info</i>
                        <div>
                            <strong>Status Evaluasi:</strong>
                            <?php if ($evaluationProgress['answered_questions'] > 0): ?>
                                <span class="text-success">Ada jawaban tersimpan</span>
                                - Terakhir disimpan: <?= $evaluationProgress['last_saved'] ? date('d/m/Y H:i', strtotime($evaluationProgress['last_saved'])) : 'Belum ada' ?>
                            <?php else: ?>
                                <span class="text-warning">Belum ada jawaban tersimpan</span>
                            <?php endif; ?>
                            <br><small class="text-muted">
                                <?php if ($isEvaluationPeriodEnded): ?>
                                    Form ditampilkan dalam mode baca saja karena periode evaluasi telah berakhir.
                                <?php elseif ($isEvaluationPeriodActive): ?>
                                    Anda dapat mengubah jawaban selama periode evaluasi berlangsung.
                                    Data akan otomatis tersimpan dan dapat Anda edit kembali.
                                <?php else: ?>
                                    Periode evaluasi belum dimulai. Form tidak dapat diisi saat ini.
                                <?php endif; ?>
                            </small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="progress-card bg-light p-3 rounded">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <small class="text-muted">Progress Evaluasi</small>
                            <span class="badge bg-primary" id="progressBadge">
                                <?= $evaluationProgress['answered_questions'] ?> / <?= count($instrumenList) ?>
                            </span>
                        </div>
                        <div class="progress mb-2" style="height: 6px;">
                            <div class="progress-bar bg-success" 
                                 id="progressBar"
                                 style="width: <?= count($instrumenList) > 0 ? round(($evaluationProgress['answered_questions'] / count($instrumenList)) * 100) : 0 ?>%">
                            </div>
                        </div>
                        <small class="text-success" id="progressText">
                            <?= count($instrumenList) > 0 ? round(($evaluationProgress['answered_questions'] / count($instrumenList)) * 100) : 0 ?>% Selesai
                        </small>
                    </div>
                </div>
            </div>

            <!-- Auto-Save Status Indicator -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <small class="text-muted">
                        <i class="material-icons align-middle" style="font-size: 16px;">save</i>
                        <span id="autoSaveStatus">Siap untuk menyimpan</span>
                    </small>
                </div>
                <div>
                    <small class="text-muted">
                        <i class="material-icons align-middle" style="font-size: 16px;">schedule</i>
                        Periode: <?php 
                            if ($isEvaluationPeriodActive) {
                                echo date('d/m/Y', strtotime($startDate)) . ' - ' . date('d/m/Y', strtotime($endDate)) . ' (Aktif)';
                            } elseif ($isEvaluationPeriodEnded) {
                                echo date('d/m/Y', strtotime($startDate)) . ' - ' . date('d/m/Y', strtotime($endDate)) . ' (Berakhir)';
                            } else {
                                echo 'Belum dimulai';
                            }
                        ?>
                    </small>
                </div>
            </div>

            <form method="post" id="formEvaluasi" enctype="multipart/form-data">
                <input type="hidden" name="action" value="save">
                
                <?php 
                $nomorInstrumen = 1; // Inisialisasi nomor instrumen
                foreach ($grupInstrumen as $namaAspek => $instrumenAspek): 
                ?>
                <div class="aspek-section">
                    <div class="aspek-header">
                        <i class="material-icons align-middle me-2">folder</i>
                        <?= htmlspecialchars($namaAspek) ?>
                    </div>
                    
                    <?php foreach ($instrumenAspek as $instrumen): ?>
                    <div class="card instrumen-card">
                        <div class="card-header instrumen-header">
                            <div class="d-flex justify-content-between align-items-center w-100">
                                <div class="flex-grow-1">
                                    <span class="badge bg-warning me-2"><h5><?= $nomorInstrumen ?></h5></span>
                                    <strong><?= htmlspecialchars($instrumen['kode']) ?></strong>
                                    <?php if ($instrumen['sub_aspek']): ?>
                                        <span class="ms-2 opacity-75"><?= htmlspecialchars($instrumen['sub_aspek']) ?></span>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($instrumen['definisi'])): ?>
                                <div class="ms-auto">
                                    <button type="button" class="btn btn-light btn-definisi" onclick="toggleDefinisi(<?= $instrumen['id'] ?>)">
                                        <i class="material-icons" style="font-size: 16px;">info</i> Definisi
                                    </button>
                                </div>
                                <?php endif; ?>
                                <?php $nomorInstrumen++; // Increment nomor instrumen ?>
                            </div>
                        </div>
                        <div class="card-body">
                            <h6 class="mb-3"><?= htmlspecialchars($instrumen['pernyataan']) ?></h6>
                            
                            <div class="row py-1">
                                <div class="col-12 py-0">
                                    <?php 
                                    $pilihanList = explode('~', $instrumen['pilihan_jawaban']);
                                    $jawabanTerpilih = null;
                                    
                                    // Cari jawaban yang sudah tersimpan berdasarkan skor
                                    if (isset($jawabanTersimpan[$instrumen['id']])) {
                                        $skorTersimpan = $jawabanTersimpan[$instrumen['id']]['skor'] ?? $jawabanTersimpan[$instrumen['id']];
                                        foreach ($pilihanList as $pilihan) {
                                            $parts = explode('|', $pilihan);
                                            if (count($parts) >= 4 && intval($parts[3]) == $skorTersimpan) {
                                                $jawabanTerpilih = intval($parts[0]);
                                                break;
                                            }
                                        }
                                    }
                                    
                                    foreach ($pilihanList as $pilihan): 
                                        $parts = explode('|', $pilihan);
                                        if (count($parts) >= 4):
                                            $pilihanId = $parts[0];
                                            $label = $parts[1];
                                            $deskripsi = $parts[2];
                                            $nilai = $parts[3];
                                            $checked = ($jawabanTerpilih == $pilihanId) ? 'checked' : '';
                                    ?>
                                    <div class="form-check py-0">
                                        <input class="form-check-input jawaban-radio" type="radio" 
                                               name="jawaban[<?= $instrumen['id'] ?>]" 
                                               value="<?= $pilihanId ?>" 
                                               id="pilihan_<?= $instrumen['id'] ?>_<?= $pilihanId ?>"
                                               data-score="<?= $nilai ?>"
                                               data-instrumen="<?= $instrumen['id'] ?>"
                                               <?= $checked ?>
                                               <?= (!$isEvaluationPeriodActive) ? 'disabled' : '' ?>>
                                        <label class="form-check-label" for="pilihan_<?= $instrumen['id'] ?>_<?= $pilihanId ?>">
                                            <strong><?= $label ?>.</strong> <?= htmlspecialchars($deskripsi) ?>
                                            <span class="badge bg-primary ms-2">Skor: <?= $nilai ?></span>
                                        </label>
                                    </div>
                                    <?php 
                                        endif;
                                    endforeach; 
                                    ?>
                                </div>
                            </div>
                            
                            <?php if (!empty($instrumen['definisi'])): ?>
                            <div id="definisi-<?= $instrumen['id'] ?>" class="definisi-content">
                                <?= $instrumen['definisi'] ?>
                            </div>
                            <?php endif; ?>
                            
                            <!-- File Upload Section untuk Bukti Dukung -->
                            <div class="file-upload-section mt-3 pt-3 border-top">
                                <h6 class="mb-2">
                                    <i class="material-icons align-middle me-1" style="font-size: 18px;">attach_file</i>
                                    Dokumen Bukti Dukung
                                </h6>
                                
                                <!-- Upload Area -->
                                <div class="upload-area mb-3" id="upload-area-<?= $instrumen['id'] ?>">
                                    <input type="file" 
                                           class="form-control file-input" 
                                           id="file-<?= $instrumen['id'] ?>" 
                                           name="files[<?= $instrumen['id'] ?>][]" 
                                           multiple 
                                           accept=".pdf"
                                           <?= !$isEvaluationPeriodActive ? 'disabled' : '' ?>
                                           data-instrumen="<?= $instrumen['id'] ?>">
                                    <small class="form-text text-muted">
                                        Format yang diizinkan: PDF saja. Maksimal <?= ini_get('upload_max_filesize') ?> per file, total <?= ini_get('post_max_size') ?> untuk semua file.
                                        <?php if (!$isEvaluationPeriodActive): ?>
                                            <?php if ($isEvaluationPeriodEnded): ?>
                                                <br><strong class="text-info">Upload file dinonaktifkan karena periode evaluasi telah berakhir.</strong>
                                            <?php else: ?>
                                                <br><strong class="text-warning">Upload file dinonaktifkan karena periode evaluasi belum dimulai.</strong>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </small>
                                </div>
                                
                                <!-- File List yang sudah diupload -->
                                <div class="uploaded-files" id="files-list-<?= $instrumen['id'] ?>">
                                    <?php
                                    // Debug check
                                    if (!$conn) {
                                        echo '<div class="alert alert-warning"><small>Database connection not available</small></div>';
                                    } elseif (!$tahun_id) {
                                        echo '<div class="alert alert-warning"><small>Tahun evaluasi tidak tersedia</small></div>';
                                    }
                                    
                                    // Query untuk mengambil file yang sudah diupload untuk instrumen ini
                                    if ($conn && $tahun_id) {
                                        try {
                                            // Debug: Log the query parameters
                                            error_log("File query params - tahun_id: $tahun_id, user_id: $user_id, instrumen_id: " . $instrumen['id']);
                                            
                                            // Start with the simplest query first for better compatibility
                                            $existingFiles = [];
                                            
                                            // Query 1: Simple direct query by uploaded_by
                                            $stmt_simple = $conn->prepare("
                                                SELECT ef.* 
                                                FROM evaluation_files ef 
                                                WHERE ef.instrumen_id = ? 
                                                AND ef.uploaded_by = ?
                                                AND ef.is_active = 1 
                                                ORDER BY ef.created_at DESC
                                            ");
                                            $stmt_simple->execute([$instrumen['id'], $user_id]);
                                            $existingFiles = $stmt_simple->fetchAll(PDO::FETCH_ASSOC);
                                            error_log("Direct query found " . count($existingFiles) . " files for user_id: $user_id");
                                            
                                            // Query 2: If no files found and in admin mode, try OPD-based query
                                            if (empty($existingFiles) && isset($_SESSION['user_context']['is_admin_mode'])) {
                                                $opd_id = $_SESSION['user_context']['opd_id'] ?? null;
                                                if ($opd_id) {
                                                    // error_log("Trying admin mode OPD query for opd_id: $opd_id");
                                                    $stmt_admin = $conn->prepare("
                                                        SELECT DISTINCT ef.* 
                                                        FROM evaluation_files ef 
                                                        JOIN users u ON ef.uploaded_by = u.id
                                                        JOIN user_opd_assignments uoa ON u.id = uoa.user_id
                                                        WHERE ef.instrumen_id = ? 
                                                        AND uoa.opd_id = ?
                                                        AND uoa.tahun_id = ?
                                                        AND ef.is_active = 1 
                                                        ORDER BY ef.created_at DESC
                                                    ");
                                                    $stmt_admin->execute([$instrumen['id'], $opd_id, $tahun_id]);
                                                    $existingFiles = $stmt_admin->fetchAll(PDO::FETCH_ASSOC);
                                                    // error_log("Admin OPD query found " . count($existingFiles) . " files");
                                                }
                                            }
                                            
                                            // Query 3: If still no files, try with any user from the same OPD (for admin mode)
                                            if (empty($existingFiles) && isset($_SESSION['user_context']['is_admin_mode'])) {
                                                $opd_id = $_SESSION['user_context']['opd_id'] ?? null;
                                                if ($opd_id) {
                                                    // error_log("Trying broad OPD query for opd_id: $opd_id");
                                                    $stmt_broad = $conn->prepare("
                                                        SELECT ef.*, u.nama_lengkap as uploader_name
                                                        FROM evaluation_files ef 
                                                        JOIN users u ON ef.uploaded_by = u.id
                                                        WHERE ef.instrumen_id = ? 
                                                        AND u.id IN (
                                                            SELECT DISTINCT uoa.user_id 
                                                            FROM user_opd_assignments uoa 
                                                            WHERE uoa.opd_id = ? 
                                                            AND uoa.tahun_id = ?
                                                        )
                                                        AND ef.is_active = 1 
                                                        ORDER BY ef.created_at DESC
                                                    ");
                                                    $stmt_broad->execute([$instrumen['id'], $opd_id, $tahun_id]);
                                                    $existingFiles = $stmt_broad->fetchAll(PDO::FETCH_ASSOC);
                                                    // error_log("Broad OPD query found " . count($existingFiles) . " files");
                                                }
                                            }
                                            
                                            // Final debug summary
                                            // error_log("Final result for instrumen " . $instrumen['id'] . ": " . count($existingFiles) . " files found");
                                            
                                            if (!empty($existingFiles)): ?>
                                                <div class="existing-files">
                                                    <small class="text-muted mb-2 d-block">
                                                        File yang sudah diupload:
                                                    </small>
                                                    <?php foreach ($existingFiles as $file): ?>
                                                    <div class="file-item d-flex align-items-center justify-content-between p-2 mb-1 bg-light rounded">
                                                        <div class="file-info d-flex align-items-center">
                                                            <i class="material-icons me-2 text-primary">description</i>
                                                            <div>
                                                                <div class="file-name"><?= htmlspecialchars($file['file_name']) ?></div>
                                                                <small class="text-muted">
                                                                    <?= date('d/m/Y H:i', strtotime($file['created_at'])) ?> - 
                                                                    <?php 
                                                                    $size = $file['file_size'];
                                                                    if ($size < 1024) {
                                                                        echo $size . ' B';
                                                                    } elseif ($size < 1024 * 1024) {
                                                                        echo number_format($size / 1024, 1) . ' KB';
                                                                    } else {
                                                                        echo number_format($size / (1024 * 1024), 1) . ' MB';
                                                                    }
                                                                    ?>
                                                                </small>
                                                            </div>
                                                        </div>
                                                        <div class="file-actions">
                                                            <a href="/simfoni/uploads/<?= htmlspecialchars($file['file_path']) ?>" 
                                                               target="_blank" 
                                                               class="btn btn-sm btn-outline-primary me-1" 
                                                               title="Lihat File">
                                                                <i class="material-icons" style="font-size: 16px;">visibility</i>
                                                            </a>
                                                            <button type="button" 
                                                                    class="btn btn-sm btn-outline-danger delete-file-btn" 
                                                                    data-file-id="<?= $file['id'] ?>"
                                                                    data-instrumen-id="<?= $instrumen['id'] ?>"
                                                                    <?= !$isEvaluationPeriodActive ? 'disabled' : '' ?>
                                                                    title="<?= $isEvaluationPeriodActive ? 'Hapus File' : 'Hapus file dinonaktifkan di luar periode evaluasi' ?>">
                                                                <i class="material-icons" style="font-size: 16px;">delete</i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php else: ?>
                                                <div class="no-files">
                                                    <small class="text-muted">
                                                        Belum ada file yang diupload.
                                                    </small>
                                                    <!-- Debug info -->
                                                    <?php if (isset($_GET['debug'])): ?>
                                                        <br><small class="text-info">Debug: tahun_id=<?= $tahun_id ?>, user_id=<?= $user_id ?>, instrumen_id=<?= $instrumen['id'] ?></small>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endif;
                                        } catch (Exception $e) {
                                            // Error tidak fatal - tampilkan pesan debug
                                            echo '<div class="alert alert-warning"><small>Error loading files: ' . htmlspecialchars($e->getMessage()) . '</small></div>';
                                            error_log("Error loading files for instrumen " . $instrumen['id'] . ": " . $e->getMessage());
                                        }
                                    } else {
                                        // Jika tidak ada koneksi database atau tahun_id
                                        echo '<div class="no-files"><small class="text-muted">File list tidak dapat dimuat.</small></div>';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endforeach; ?>
                
                <div class="text-center mt-4">
                    <button type="submit" 
                            class="btn btn-success btn-lg px-5" 
                            id="btnSimpan"
                            <?= !$isEvaluationPeriodActive ? 'disabled' : '' ?>>
                        <i class="material-icons align-middle me-2">save</i> 
                        <?php if ($isEvaluationPeriodActive): ?>
                            Simpan Evaluasi Mandiri
                        <?php elseif ($isEvaluationPeriodEnded): ?>
                            Form dalam Mode Baca Saja
                        <?php else: ?>
                            Periode Evaluasi Belum Dimulai
                        <?php endif; ?>
                    </button>
                    <?php if (!$isEvaluationPeriodActive): ?>
                        <br><small class="text-muted mt-2 d-block">
                            <?php if ($isEvaluationPeriodEnded): ?>
                                Form ditampilkan dalam mode baca saja karena periode evaluasi telah berakhir
                            <?php else: ?>
                                Tombol simpan dinonaktifkan di luar periode evaluasi
                            <?php endif; ?>
                        </small>
                    <?php endif; ?>
                </div>
            </form>

            <?php endif; ?>
        </div>
    </section>
</main>

<!-- Modal Sukses -->
<div class="modal fade" id="modalSukses" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center p-3">
            <div class="my-3">
                <div style="display:inline-block; background:#e8f5e9; border-radius:50%; width:64px; height:64px;">
                    <span style="color:#43a047;font-size:40px;line-height:64px;display:inline-block;">&#10003;</span>
                </div>
            </div>
            <h4 class="fw-bold mt-3 mb-2">Berhasil!</h4>
            <div class="mb-3 text-muted">Evaluasi mandiri telah disimpan dengan sukses.</div>
            <div class="d-flex justify-content-center gap-2 mb-2">
                <button type="button" class="btn btn-success px-4" id="btnOkeSukses">OK</button>
            </div>
        </div>
    </div>
</div>

<script>
// Konfigurasi upload dari server
const uploadConfig = {
    maxFileSize: <?= return_bytes(ini_get('upload_max_filesize')) ?>, // bytes
    maxPostSize: <?= return_bytes(ini_get('post_max_size')) ?>, // bytes
    maxFiles: <?= ini_get('max_file_uploads') ?>,
    allowedTypes: ['application/pdf'],
    allowedExtensions: ['pdf']
};

// Konfigurasi evaluasi dan auto-load
const evaluationConfig = {
    savedAnswers: <?= json_encode($jawabanTersimpan) ?>,
    progress: {
        total: <?= count($instrumenList) ?>,
        answered: <?= $evaluationProgress['answered_questions'] ?>,
        percentage: <?= count($instrumenList) > 0 ? round(($evaluationProgress['answered_questions'] / count($instrumenList)) * 100) : 0 ?>
    },
    lastSaved: <?= $evaluationProgress['last_saved'] ? '"' . $evaluationProgress['last_saved'] . '"' : 'null' ?>,
    isEditMode: <?= $evaluationProgress['answered_questions'] > 0 ? 'true' : 'false' ?>
};

// Schedule configuration (existing)
const scheduleConfig = {
    isActive: <?= $isEvaluationPeriodActive ? 'true' : 'false' ?>,
    isEnded: <?= $isEvaluationPeriodEnded ? 'true' : 'false' ?>,
    message: '<?= addslashes($scheduleMessage) ?>'
};

console.log('Upload Configuration:', uploadConfig);
console.log('Schedule Configuration:', scheduleConfig);
console.log('Evaluation Configuration:', evaluationConfig);

// Auto-load functionality untuk jawaban tersimpan
function loadSavedAnswers() {
    console.log('Loading saved answers...', evaluationConfig.savedAnswers);
    
    let loadedCount = 0;
    
    // Load jawaban radio buttons
    Object.keys(evaluationConfig.savedAnswers).forEach(instrumenId => {
        const answerData = evaluationConfig.savedAnswers[instrumenId];
        const skor = typeof answerData === 'object' ? answerData.skor : answerData;
        
        // Find radio button by score - look for badge with "Skor: X" format
        const radioInputs = document.querySelectorAll(`input[name="jawaban[${instrumenId}]"]`);
        let answerFound = false;
        
        radioInputs.forEach(radio => {
            const label = radio.nextElementSibling;
            if (label && !answerFound) {
                // Method 1: Look for badge with score
                const scoreBadge = label.querySelector('.badge');
                if (scoreBadge && scoreBadge.textContent.includes('Skor: ' + skor)) {
                    radio.checked = true;
                    radio.closest('.instrumen-card').classList.add('answered');
                    loadedCount++;
                    answerFound = true;
                    console.log(`Loaded answer for instrumen ${instrumenId}: score ${skor} (via badge)`);
                    return;
                }
                
                // Method 2: Fallback - check data attributes if available
                const radioValue = radio.value;
                // This would require additional data attribute in the HTML
                if (radio.dataset.score && radio.dataset.score == skor) {
                    radio.checked = true;
                    radio.closest('.instrumen-card').classList.add('answered');
                    loadedCount++;
                    answerFound = true;
                    console.log(`Loaded answer for instrumen ${instrumenId}: score ${skor} (via data attribute)`);
                    return;
                }
                
                // Method 3: Ultimate fallback - check all possible patterns in text
                if (label.textContent.includes(skor.toString())) {
                    // Additional validation to ensure it's actually the score we want
                    const labelText = label.textContent;
                    if (labelText.match(new RegExp(`\\b${skor}\\b`))) {
                        radio.checked = true;
                        radio.closest('.instrumen-card').classList.add('answered');
                        loadedCount++;
                        answerFound = true;
                        console.log(`Loaded answer for instrumen ${instrumenId}: score ${skor} (via text pattern)`);
                        return;
                    }
                }
            }
        });
        
        if (!answerFound) {
            console.warn(`Could not find matching radio button for instrumen ${instrumenId} with score ${skor}`);
        }
    });
    
    // Update auto-save status
    updateAutoSaveStatus(`${loadedCount} jawaban dimuat dari database`);
    
    // Update progress with enhanced info
    updateProgressWithDetails();
    
    // Show edit mode indicator if has saved answers
    if (evaluationConfig.isEditMode) {
        showEditModeIndicator();
    }
    
    console.log(`Successfully loaded ${loadedCount} saved answers`);
}

// Enhanced progress update dengan detail
function updateProgressWithDetails() {
    const totalPertanyaan = evaluationConfig.progress.total;
    const jawabanTerpilih = document.querySelectorAll('input[type="radio"]:checked').length;
    const percentage = totalPertanyaan > 0 ? Math.round((jawabanTerpilih / totalPertanyaan) * 100) : 0;
    
    // Update main progress text
    document.getElementById('progressText').textContent = `${percentage}% Selesai`;
    
    // Update progress badge
    const progressBadge = document.getElementById('progressBadge');
    if (progressBadge) {
        progressBadge.textContent = `${jawabanTerpilih} / ${totalPertanyaan}`;
    }
    
    // Update progress bar
    const progressBar = document.getElementById('progressBar');
    if (progressBar) {
        progressBar.style.width = `${percentage}%`;
        
        // Change color based on progress
        progressBar.className = 'progress-bar';
        if (percentage >= 100) {
            progressBar.classList.add('bg-success');
        } else if (percentage >= 50) {
            progressBar.classList.add('bg-primary');
        } else {
            progressBar.classList.add('bg-warning');
        }
    }
}

// Auto-save status indicator
function updateAutoSaveStatus(message, type = 'info') {
    const statusElement = document.getElementById('autoSaveStatus');
    if (statusElement) {
        statusElement.textContent = message;
        statusElement.className = `text-${type === 'success' ? 'success' : type === 'error' ? 'danger' : 'muted'}`;
        
        // Auto-clear after 3 seconds for success/error messages
        if (type !== 'info') {
            setTimeout(() => {
                statusElement.textContent = 'Siap untuk menyimpan';
                statusElement.className = 'text-muted';
            }, 3000);
        }
    }
}

// Show edit mode indicator
function showEditModeIndicator() {
    const header = document.querySelector('.d-flex.justify-content-between.align-items-center.mb-4');
    if (header && !document.getElementById('editModeIndicator')) {
        const editIndicator = document.createElement('div');
        editIndicator.id = 'editModeIndicator';
        editIndicator.className = 'alert alert-success px-3 py-2 mb-0';
        editIndicator.innerHTML = `
            <i class="material-icons align-middle me-1" style="font-size: 16px;">edit</i>
            <strong>Mode Edit:</strong> Anda sedang mengedit evaluasi yang sudah tersimpan
        `;
        header.appendChild(editIndicator);
    }
}

// Real-time change tracking
let unsavedChanges = false;

function trackChanges() {
    unsavedChanges = true;
    updateAutoSaveStatus('Ada perubahan yang belum disimpan', 'warning');
    
    // Show save reminder
    const submitBtn = document.getElementById('btnSimpan');
    if (submitBtn && !submitBtn.classList.contains('btn-warning')) {
        submitBtn.classList.remove('btn-success');
        submitBtn.classList.add('btn-warning');
        submitBtn.innerHTML = '<i class="material-icons align-middle me-2">save</i> Ada Perubahan - Klik untuk Simpan';
    }
}

function resetChangeTracking() {
    unsavedChanges = false;
    updateAutoSaveStatus('Semua perubahan telah disimpan', 'success');
    
    const submitBtn = document.getElementById('btnSimpan');
    if (submitBtn) {
        submitBtn.classList.remove('btn-warning');
        submitBtn.classList.add('btn-success');
        submitBtn.innerHTML = '<i class="material-icons align-middle me-2">save</i> Simpan Evaluasi Mandiri';
    }
}

// Function to safely navigate without browser warning
function safeNavigate(callback) {
    unsavedChanges = false; // Disable beforeunload warning
    
    // Clear any status messages before navigation to prevent them from persisting
    const statusElement = document.getElementById('autoSaveStatus');
    if (statusElement) {
        statusElement.textContent = 'Siap untuk menyimpan';
        statusElement.className = 'text-muted';
    }
    
    if (typeof callback === 'function') {
        callback();
    }
}

// Function to safely reload page without browser warning
function safeReload() {
    safeNavigate(() => location.reload());
}

// Function to safely redirect without browser warning
function safeRedirect(url) {
    safeNavigate(() => window.location.href = url);
}

// Toggle definisi
function toggleDefinisi(instrumenId) {
    const definisiDiv = document.getElementById('definisi-' + instrumenId);
    definisiDiv.classList.toggle('show');
}

// Update progress counter
function updateProgress() {
    const totalPertanyaan = <?= count($instrumenList) ?>;
    const jawabanTerpilih = document.querySelectorAll('input[type="radio"]:checked').length;
    document.getElementById('progressText').textContent = jawabanTerpilih + ' / ' + totalPertanyaan + ' Pertanyaan';
}

// File upload handler
function handleFileUpload(instrumenId) {
    // Check schedule first
    if (!scheduleConfig.isActive) {
        alert('Upload file tidak dapat dilakukan. ' + scheduleConfig.message);
        return;
    }
    
    const fileInput = document.getElementById('file-' + instrumenId);
    const files = fileInput.files;
    
    if (files.length === 0) return;
    
    // Cek jumlah file maksimal
    if (files.length > uploadConfig.maxFiles) {
        alert(`Maksimal ${uploadConfig.maxFiles} file yang dapat diupload sekaligus.`);
        fileInput.value = '';
        return;
    }
    
    // Validasi setiap file
    let totalSize = 0;
    for (let i = 0; i < files.length; i++) {
        const file = files[i];
        
        // Check file size individual
        if (file.size > uploadConfig.maxFileSize) {
            const maxSizeMB = Math.round(uploadConfig.maxFileSize / (1024 * 1024));
            const fileSizeMB = Math.round(file.size / (1024 * 1024) * 10) / 10;
            alert(`File "${file.name}" terlalu besar (${fileSizeMB}MB). Maksimal ${maxSizeMB}MB per file.`);
            fileInput.value = '';
            return;
        }
        
        // Check file type
        if (!uploadConfig.allowedTypes.includes(file.type)) {
            alert(`Format file "${file.name}" tidak diizinkan. Hanya file PDF yang diperbolehkan.`);
            fileInput.value = '';
            return;
        }
        
        // Check file extension
        const fileExt = file.name.split('.').pop().toLowerCase();
        if (!uploadConfig.allowedExtensions.includes(fileExt)) {
            alert(`File "${file.name}" harus berekstensi .pdf`);
            fileInput.value = '';
            return;
        }
        
        totalSize += file.size;
    }
    
    // Check total size tidak melebihi post_max_size
    if (totalSize > uploadConfig.maxPostSize) {
        const maxPostMB = Math.round(uploadConfig.maxPostSize / (1024 * 1024));
        const totalSizeMB = Math.round(totalSize / (1024 * 1024) * 10) / 10;
        alert(`Total ukuran file terlalu besar (${totalSizeMB}MB). Maksimal ${maxPostMB}MB untuk semua file sekaligus.`);
        fileInput.value = '';
        return;
    }
    
    // Upload files via AJAX
    uploadFiles(instrumenId, files);
}

// Upload files function
function uploadFiles(instrumenId, files) {
    const formData = new FormData();
    
    for (let i = 0; i < files.length; i++) {
        formData.append('files[]', files[i]);
    }
    
    formData.append('action', 'upload_file');
    formData.append('instrumen_id', instrumenId);
    formData.append('tahun_id', <?= $tahun_id ?>);
    formData.append('user_id', <?= $user_id ?>);
    
    // Show progress
    const uploadArea = document.getElementById('upload-area-' + instrumenId);
    const progressDiv = document.createElement('div');
    progressDiv.className = 'upload-progress';
    
    const fileList = Array.from(files).map(f => f.name).join(', ');
    const totalSizeMB = Math.round(Array.from(files).reduce((sum, f) => sum + f.size, 0) / (1024 * 1024) * 10) / 10;
    
    progressDiv.innerHTML = `
        <div class="text-center">
            <div class="spinner-border text-primary mb-2" role="status">
                <span class="visually-hidden">Uploading...</span>
            </div>
            <div class="small">Mengupload ${files.length} file (${totalSizeMB}MB)...</div>
            <div class="small text-muted">${fileList}</div>
        </div>
    `;
    progressDiv.style.display = 'flex';
    uploadArea.appendChild(progressDiv);
    
    console.log('Starting upload:', {
        files: files.length,
        totalSize: totalSizeMB + 'MB',
        instrumenId: instrumenId
    });
    
    fetch(window.location.href, {
        method: 'POST',
        body: formData
    })
    .then(response => {
        console.log('Response status:', response.status);
        console.log('Response headers:', Object.fromEntries(response.headers.entries()));
        
        // Check if response is ok
        if (!response.ok) {
            if (response.status === 413) {
                throw new Error('File terlalu besar untuk server. Coba kurangi ukuran atau jumlah file.');
            } else if (response.status === 500) {
                throw new Error('Error server internal. Periksa log server untuk detail.');
            } else if (response.status === 404) {
                throw new Error('Endpoint upload tidak ditemukan.');
            } else {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
        }
        
        // Get response as text first to debug
        return response.text().then(text => {
            console.log('Raw response text:', text);
            
            // Try to parse as JSON
            try {
                return JSON.parse(text);
            } catch (e) {
                console.error('JSON parse error:', e);
                console.error('Response text length:', text.length);
                console.error('First 500 chars:', text.substring(0, 500));
                console.error('Last 500 chars:', text.substring(Math.max(0, text.length - 500)));
                
                // Check if response contains our expected JSON somewhere
                const jsonMatch = text.match(/\{[^}]*"success"[^}]*\}/);
                if (jsonMatch) {
                    console.log('Found JSON in response:', jsonMatch[0]);
                    try {
                        return JSON.parse(jsonMatch[0]);
                    } catch (e2) {
                        console.error('Failed to parse extracted JSON:', e2);
                    }
                }
                
                throw new Error('Server mengembalikan response yang tidak valid (bukan JSON).');
            }
        });
    })
    .then(data => {
        console.log('Upload response:', data);
        if (data.success) {
            // Show success message briefly before reload
            progressDiv.innerHTML = `
                <div class="text-center text-success">
                    <i class="material-icons mb-1" style="font-size: 32px;">check_circle</i>
                    <div class="small">Upload berhasil!</div>
                </div>
            `;
            
            setTimeout(() => {
                safeReload(); // Use safe reload to prevent browser warning
            }, 1000);
        } else {
            throw new Error(data.message || 'Upload gagal tanpa pesan error');
        }
    })
    .catch(error => {
        console.error('Upload error:', error);
        
        // Show detailed error message
        progressDiv.innerHTML = `
            <div class="text-center text-danger">
                <i class="material-icons mb-1" style="font-size: 32px;">error</i>
                <div class="small fw-bold">Upload Gagal</div>
                <div class="small">${error.message}</div>
            </div>
        `;
        
        // Remove error message after 5 seconds
        setTimeout(() => {
            if (uploadArea.contains(progressDiv)) {
                uploadArea.removeChild(progressDiv);
            }
        }, 5000);
        
        // Show user-friendly alert
        alert('Upload gagal: ' + error.message);
    })
    .finally(() => {
        // Clear file input
        document.getElementById('file-' + instrumenId).value = '';
    });
}

// Delete file function
function deleteFile(fileId, instrumenId, event = null) {
    // Check schedule first
    if (!scheduleConfig.isActive) {
        alert('Hapus file tidak dapat dilakukan. ' + scheduleConfig.message);
        return;
    }
    
    if (!confirm('Yakin ingin menghapus file ini?')) return;
    
    console.log('Deleting file:', { fileId, instrumenId });
    
    const formData = new FormData();
    formData.append('action', 'delete_file');
    formData.append('file_id', fileId);
    formData.append('user_id', <?= $user_id ?>);
    formData.append('tahun_id', <?= $tahun_id ?>);
    
    // Show loading indicator
    const deleteButton = event ? event.target.closest('button') : document.querySelector(`button[onclick*="deleteFile(${fileId}"]`);
    const fileItem = deleteButton ? deleteButton.closest('.file-item') : null;
    
    if (!fileItem) {
        console.error('Could not find file item for fileId:', fileId);
        alert('Error: Tidak dapat menemukan item file');
        return;
    }
    
    const originalContent = fileItem.innerHTML;
    fileItem.innerHTML = `
        <div class="d-flex align-items-center justify-content-center p-2">
            <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
            <span class="text-muted">Menghapus file...</span>
        </div>
    `;
    
    fetch(window.location.href, {
        method: 'POST',
        body: formData
    })
    .then(response => {
        console.log('Delete response status:', response.status);
        console.log('Delete response headers:', Object.fromEntries(response.headers.entries()));
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        return response.text().then(text => {
            console.log('Delete raw response:', text);
            
            // Clean the response text from any stray output
            let cleanText = text.trim();
            
            // Look for JSON in the response (might be mixed with other output)
            const jsonMatch = cleanText.match(/\{.*"success".*\}/);
            if (jsonMatch) {
                cleanText = jsonMatch[0];
                console.log('Extracted JSON from response:', cleanText);
            }
            
            try {
                return JSON.parse(cleanText);
            } catch (e) {
                console.error('Delete JSON parse error:', e);
                console.error('Failed to parse text:', cleanText);
                console.error('Original response length:', text.length);
                console.error('First 200 chars:', text.substring(0, 200));
                console.error('Last 200 chars:', text.substring(Math.max(0, text.length - 200)));
                
                throw new Error('Server mengembalikan response yang tidak valid untuk delete. Response: ' + text.substring(0, 100));
            }
        });
    })
    .then(data => {
        console.log('Delete response data:', data);
        if (data.success) {
            // Remove file item with animation
            fileItem.style.transition = 'all 0.3s ease';
            fileItem.style.opacity = '0';
            fileItem.style.transform = 'translateX(-100%)';
            
            setTimeout(() => {
                safeReload(); // Use safe reload to prevent browser warning
            }, 300);
        } else {
            throw new Error(data.message || 'Hapus file gagal tanpa pesan error');
        }
    })
    .catch(error => {
        console.error('Delete error:', error);
        
        // Restore original content
        fileItem.innerHTML = originalContent;
        
        alert('Error hapus file: ' + error.message);
    });
}

document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM Content Loaded - Starting initialization');
    
    // Check if we have saved answers to load
    console.log('Evaluation config:', evaluationConfig);
    
    // Auto-load saved answers first
    loadSavedAnswers();
    
    // Initial progress update
    updateProgressWithDetails();
    
    console.log('Initialization complete');
    
    // Update progress and track changes saat radio button berubah
    document.querySelectorAll('.jawaban-radio').forEach(function(radio) {
        radio.addEventListener('change', function() {
            updateProgressWithDetails();
            trackChanges();
            
            // Add visual feedback for answered questions
            this.closest('.instrumen-card').classList.add('answered');
            
            console.log(`Answer changed for instrumen ${this.dataset.instrumen}: value ${this.value}`);
        });
    });
    
    // File input change handlers
    document.querySelectorAll('.file-input').forEach(function(input) {
        input.addEventListener('change', function() {
            const instrumenId = this.getAttribute('data-instrumen');
            handleFileUpload(instrumenId);
        });
    });
    
    // Disable beforeunload warning on page load if there's a success parameter
    window.addEventListener('load', function() {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('success')) {
            unsavedChanges = false;
            resetChangeTracking();
        }
    });
    
    // Warning before leaving page with unsaved changes
    window.addEventListener('beforeunload', function(e) {
        if (unsavedChanges && scheduleConfig.isActive) {
            e.preventDefault();
            e.returnValue = 'Anda memiliki perubahan yang belum disimpan. Yakin ingin meninggalkan halaman?';
            return e.returnValue;
        }
    });
    
    // Delete file button handlers
    document.addEventListener('click', function(e) {
        if (e.target.closest('.delete-file-btn')) {
            const button = e.target.closest('.delete-file-btn');
            const fileId = button.getAttribute('data-file-id');
            const instrumenId = button.getAttribute('data-instrumen-id');
            
            console.log('Delete button clicked:', { fileId, instrumenId });
            deleteFile(fileId, instrumenId, e);
        }
    });
    
    // Form submit handler
    document.getElementById('formEvaluasi').addEventListener('submit', function(e) {
        // Disable beforeunload warning before submit to prevent leave confirmation
        unsavedChanges = false;
        
        // Check schedule first
        if (!scheduleConfig.isActive) {
            e.preventDefault();
            alert('Simpan evaluasi tidak dapat dilakukan. ' + scheduleConfig.message);
            return false;
        }
        
        let btnSimpan = document.getElementById('btnSimpan');
        let originalText = btnSimpan.innerHTML;
        btnSimpan.disabled = true;
        btnSimpan.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
        
        // Update auto-save status
        updateAutoSaveStatus('Menyimpan evaluasi...', 'info');
        
        // Reset change tracking setelah submit
        setTimeout(() => {
            resetChangeTracking();
        }, 100);
        
        // Form akan submit secara normal
    });
    
    // Modal sukses jika berhasil
    <?php if ($isSuccess): ?>
        // Ensure unsaved changes are fully disabled after successful save
        unsavedChanges = false;
        resetChangeTracking();
        
        var modalSukses = new bootstrap.Modal(document.getElementById('modalSukses'));
        modalSukses.show();

        document.getElementById('btnOkeSukses').onclick = function() {
            modalSukses.hide();
            // Ensure unsaved changes stay disabled during redirect
            unsavedChanges = false;
            // Use safe redirect to prevent browser warning
            const url = new URL(window.location.href);
            url.searchParams.delete('success');
            safeRedirect(url.pathname + (url.search ? url.search : ''));
        }
    <?php endif; ?>
    
    // Auto scroll to first unanswered question
    const firstUnanswered = document.querySelector('.instrumen-card:not(:has(.form-check-input:checked))');
    if (firstUnanswered) {
        setTimeout(() => {
            firstUnanswered.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }, 500);
    }
});
</script>

<?php
// Flush output buffer at the end
if (ob_get_level()) {
    ob_end_flush();
}
?>
