<?php
/**
 * SIMFONI - dataUmumUK.php
 * 
 * Unit Kearsipan module - dataUmumUK.
 * 
 * @filename    dataUmumUK.php
 * @description Unit Kearsipan module - dataUmumUK
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

// File ini di-include dari dataUmum.php
// Variables yang tersedia: $pdo, $auth, $userContext, $isAdmin = false

require_once __DIR__ . '/../../lib/system_context.php';
$systemContext = new SystemContext($pdo);

// Initialize variables
$errorMsg = '';

// Ambil tahun_id dari user context
$tahun_id = $userContext['tahun_id'] ?? null;
if (!$tahun_id) {
    // Fallback: ambil tahun aktif dari database
    $stmt = $pdo->prepare("SELECT id FROM tahun WHERE aktif = 1 LIMIT 1");
    $stmt->execute();
    $tahun_aktif = $stmt->fetch(PDO::FETCH_ASSOC);
    $tahun_id = $tahun_aktif ? $tahun_aktif['id'] : 2; // Default fallback
}

$user_id = $userContext['user_id'];

// ===== PJ_UK LOGIC =====
// PJ_UK hanya bisa akses UK yang ditugaskan ke mereka

$opd_id = null;
$unit_kearsipan_id = null;

// Cek dari user context dulu
if (isset($userContext['uk_opd_id']) && $userContext['uk_opd_id']) {
    $opd_id = $userContext['uk_opd_id'];
    $unit_kearsipan_id = $userContext['unit_kearsipan_id'] ?? null;
} else {
    // Query database untuk assignment user
    try {
        $stmt = $pdo->prepare("
            SELECT DISTINCT 
                uoa.opd_id, 
                uk.id as unit_kearsipan_id
            FROM user_opd_assignments uoa
            LEFT JOIN unit_kearsipan uk ON uk.opd_id = uoa.opd_id
            WHERE uoa.user_id = ? AND uoa.tahun_id = ? AND uoa.role_in_opd = 'penanggungjawab_uk'
            LIMIT 1
        ");
        $stmt->execute([$user_id, $tahun_id]);
        $assignment = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($assignment) {
            $opd_id = $assignment['opd_id'];
            $unit_kearsipan_id = $assignment['unit_kearsipan_id'];
        } else {
            $errorMsg = "Akun Anda belum terdaftar pada unit kearsipan manapun. Silakan hubungi administrator untuk mengatur unit kearsipan Anda.";
        }
        
    } catch (Exception $e) {
        $errorMsg = 'Error sistem: ' . $e->getMessage();
    }
}

$isSuccess = false;
$needRedirect = false; // Flag untuk redirect via JavaScript

// Cek apakah ada parameter success dari redirect
if (isset($_GET['success']) && $_GET['success'] == '1') {
    $isSuccess = true;
}

// Handler POST untuk simpan data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action === 'save') {
        try {
            $nama_unit = trim($_POST['nama_unit'] ?? '');
            $alamat_unit = trim($_POST['alamat_unit'] ?? '');
            $nama_penanggung_jawab = trim($_POST['nama_penanggung_jawab'] ?? '');
            $jumlah_arsiparis = intval($_POST['jumlah_arsiparis'] ?? 0);
            $jumlah_pengelola_arsip = intval($_POST['jumlah_pengelola_arsip'] ?? 0);
            $volume_arsip_inaktif = intval($_POST['volume_arsip_inaktif'] ?? 0);
            $jumlah_arsip_inaktif_terdaftar = intval($_POST['jumlah_arsip_inaktif_terdaftar'] ?? 0);
            $jumlah_pengguna_arsip = intval($_POST['jumlah_pengguna_arsip'] ?? 0);
            $tahun_arsip_inaktif_tertua = trim($_POST['tahun_arsip_inaktif_tertua'] ?? '');
            $nama_narahubung = trim($_POST['nama_narahubung'] ?? '');
            $nomor_hp = trim($_POST['nomor_hp'] ?? '');
            $arsip_permanen = trim($_POST['arsip_permanen'] ?? '');
            $arsip_non_teks = trim($_POST['arsip_non_teks'] ?? '');
            $kebijakan_pemda = trim($_POST['kebijakan_pemda'] ?? '');
            
            // Validasi input wajib
            if (empty($nama_unit)) {
                throw new Exception('Nama unit wajib diisi!');
            }
            
            // Validasi akses PJ_UK
            if (!$opd_id || !$unit_kearsipan_id) {
                throw new Exception('Akses tidak valid untuk PJ_UK');
            }
            
            $pdo->beginTransaction();
            
            // Cek apakah data sudah ada (berdasarkan tahun_id dan opd_id)
            $stmt = $pdo->prepare("SELECT id FROM data_umum_uk WHERE tahun_id = ? AND opd_id = ?");
            $stmt->execute([$tahun_id, $opd_id]);
            $existing = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($existing) {
                // Update data yang sudah ada
                $stmt = $pdo->prepare("
                    UPDATE data_umum_uk SET 
                        nama_unit = ?, alamat_unit = ?, nama_penanggung_jawab = ?,
                        jumlah_arsiparis = ?, jumlah_pengelola_arsip = ?,
                        volume_arsip_inaktif = ?, jumlah_arsip_inaktif_terdaftar = ?,
                        jumlah_pengguna_arsip = ?, tahun_arsip_inaktif_tertua = ?,
                        nama_narahubung = ?, nomor_hp = ?, arsip_permanen = ?,
                        arsip_non_teks = ?, kebijakan_pemda = ?
                    WHERE tahun_id = ? AND opd_id = ?
                ");
                $stmt->execute([
                    $nama_unit, $alamat_unit, $nama_penanggung_jawab,
                    $jumlah_arsiparis, $jumlah_pengelola_arsip,
                    $volume_arsip_inaktif, $jumlah_arsip_inaktif_terdaftar,
                    $jumlah_pengguna_arsip, $tahun_arsip_inaktif_tertua,
                    $nama_narahubung, $nomor_hp, $arsip_permanen,
                    $arsip_non_teks, $kebijakan_pemda,
                    $tahun_id, $opd_id
                ]);
                $msg = 'Data UK berhasil diupdate';
            } else {
                // Insert data baru
                $stmt = $pdo->prepare("
                    INSERT INTO data_umum_uk (
                        tahun_id, opd_id, nama_unit, alamat_unit, 
                        nama_penanggung_jawab, jumlah_arsiparis, jumlah_pengelola_arsip,
                        volume_arsip_inaktif, jumlah_arsip_inaktif_terdaftar, 
                        jumlah_pengguna_arsip, tahun_arsip_inaktif_tertua,
                        nama_narahubung, nomor_hp, arsip_permanen, 
                        arsip_non_teks, kebijakan_pemda
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $tahun_id, $opd_id, $nama_unit, $alamat_unit,
                    $nama_penanggung_jawab, $jumlah_arsiparis, $jumlah_pengelola_arsip,
                    $volume_arsip_inaktif, $jumlah_arsip_inaktif_terdaftar,
                    $jumlah_pengguna_arsip, $tahun_arsip_inaktif_tertua,
                    $nama_narahubung, $nomor_hp, $arsip_permanen,
                    $arsip_non_teks, $kebijakan_pemda
                ]);
                $msg = 'Data UK berhasil disimpan';
            }
            
            $pdo->commit();
            $isSuccess = true;
            
            // Set flag untuk redirect via JavaScript karena headers sudah dikirim
            $needRedirect = true;
            
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollback();
            }
            $errorMsg = 'Error: ' . $e->getMessage();
        }
    }
}

// Ambil data UK yang sudah ada (jika ada)
$dataUK = null;
if ($opd_id) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM data_umum_uk WHERE tahun_id = ? AND opd_id = ?");
        $stmt->execute([$tahun_id, $opd_id]);
        $dataUK = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        $errorMsg = 'Error mengambil data: ' . $e->getMessage();
    }
}

// Ambil nama OPD untuk display
$namaOPD = '';
if ($opd_id) {
    try {
        $stmt = $pdo->prepare("SELECT nama_opd FROM opd WHERE id = ?");
        $stmt->execute([$opd_id]);
        $opd = $stmt->fetch(PDO::FETCH_ASSOC);
        $namaOPD = $opd ? $opd['nama_opd'] : 'OPD Tidak Ditemukan';
    } catch (Exception $e) {
        $namaOPD = 'Error';
    }
}

// Ambil nama tahun untuk display
$namaTahun = '';
try {
    $stmt = $pdo->prepare("SELECT nama_tahun FROM tahun WHERE id = ?");
    $stmt->execute([$tahun_id]);
    $tahun = $stmt->fetch(PDO::FETCH_ASSOC);
    $namaTahun = $tahun ? $tahun['nama_tahun'] : 'Tahun Tidak Ditemukan';
} catch (Exception $e) {
    $namaTahun = 'Error';
}
?>

<style>
/* Input styling yang lebih jelas */
.form-control {
    border: 2px solid #d1d5db !important;
    border-radius: 6px !important;
    padding: 10px 12px !important;
    font-size: 14px !important;
    transition: all 0.3s ease !important;
}

.form-control:focus {
    border-color: #3b82f6 !important;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
    outline: none !important;
}

.form-control:hover:not(:focus) {
    border-color: #9ca3af !important;
}

/* Label styling */
.table td {
    vertical-align: middle !important;
    padding: 12px 8px !important;
    border: none !important;
}

.table td:first-child {
    text-align: right !important;
    font-weight: 500 !important;
    color: #374151 !important;
    width: 30% !important;
    padding-right: 15px !important;
}

.table td:first-child::after {
    content: " :" !important;
}

.table {
    margin-bottom: 0 !important;
}
</style>

<?php if ($errorMsg): ?>
<div class="alert alert-warning alert-dismissible fade show" role="alert">
    <strong>⚠️ Perhatian!</strong> <?= htmlspecialchars($errorMsg) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- ========== PJ_UK VIEW ========== -->

<?php if (!$opd_id || !$unit_kearsipan_id): ?>
    <div class="alert alert-danger">
        <h4>🚫 Tidak Dapat Mengakses Form</h4>
        <p>Akun Anda belum terdaftar pada unit kearsipan manapun.</p>
        <p>Silakan hubungi administrator sistem.</p>
    </div>
<?php else: ?>
    <!-- Form untuk PJ_UK -->
    <?php include __DIR__ . '/partials/form_data_umum.php'; ?>
<?php endif; ?>
