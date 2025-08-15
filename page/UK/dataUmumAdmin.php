<?php
/**
 * SIMFONI - dataUmumAdmin.php
 * 
 * Unit Kearsipan module - dataUmumAdmin.
 * 
 * @filename    dataUmumAdmin.php
 * @description Unit Kearsipan module - dataUmumAdmin
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

// File ini di-include dari dataUmum.php
// Variables yang tersedia: $pdo, $auth, $userContext, $isAdmin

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

// ===== ADMIN LOGIC =====
// Admin bisa pilih OPD mana saja via dropdown

if (isset($_GET['opd_id']) && $_GET['opd_id'] !== '') {
    $opd_id = $_GET['opd_id'];
} else {
    // Default ke OPD pertama jika tidak ada pilihan
    $stmt = $pdo->prepare("SELECT id FROM opd ORDER BY id LIMIT 1");
    $stmt->execute();
    $firstOpd = $stmt->fetch(PDO::FETCH_ASSOC);
    $opd_id = $firstOpd ? $firstOpd['id'] : null;
}

// Cari unit_kearsipan untuk OPD yang dipilih admin
$unit_kearsipan_id = null;
if ($opd_id) {
    $stmt = $pdo->prepare("SELECT id FROM unit_kearsipan WHERE opd_id = ? LIMIT 1");
    $stmt->execute([$opd_id]);
    $uk = $stmt->fetch(PDO::FETCH_ASSOC);
    $unit_kearsipan_id = $uk ? $uk['id'] : null;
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
            
            $pdo->beginTransaction();
            
            // Admin: buat unit_kearsipan otomatis jika belum ada
            if (!$unit_kearsipan_id) {
                $stmt = $pdo->prepare("SELECT id FROM unit_kearsipan WHERE opd_id = ? LIMIT 1");
                $stmt->execute([$opd_id]);
                $existingUK = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if (!$existingUK) {
                    // Buat unit_kearsipan baru untuk OPD ini
                    $stmt = $pdo->prepare("INSERT INTO unit_kearsipan (opd_id, nama_unit, aktif) VALUES (?, ?, 1)");
                    $stmt->execute([$opd_id, $nama_unit]);
                    $unit_kearsipan_id = $pdo->lastInsertId();
                } else {
                    $unit_kearsipan_id = $existingUK['id'];
                }
            }
            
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
try {
    $stmt = $pdo->prepare("SELECT * FROM data_umum_uk WHERE tahun_id = ? AND opd_id = ?");
    $stmt->execute([$tahun_id, $opd_id]);
    $dataUK = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $errorMsg = 'Error mengambil data: ' . $e->getMessage();
}

// Ambil nama OPD untuk display
$namaOPD = '';
try {
    $stmt = $pdo->prepare("SELECT nama_opd FROM opd WHERE id = ?");
    $stmt->execute([$opd_id]);
    $opd = $stmt->fetch(PDO::FETCH_ASSOC);
    $namaOPD = $opd ? $opd['nama_opd'] : 'OPD Tidak Ditemukan';
} catch (Exception $e) {
    $namaOPD = 'Error';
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

// Ambil testing flags dari router
$forceAdmin = isset($_GET['force_admin']) && $_GET['force_admin'] == '1';
$testAdminMode = isset($_GET['test_admin']) && $_GET['test_admin'] == '1';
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

<!-- ========== ADMIN VIEW ========== -->
<!-- Admin OPD Selector -->
<div class="alert alert-info mb-4">
    <h5>🔧 Mode Administrator</h5>
    <p class="mb-3">Pilih OPD untuk melihat/mengelola data umum unit kearsipan:</p>
    <form method="get" class="row g-3 align-items-end">
        <input type="hidden" name="page" value="q4c8a1vn">
        <?php if ($forceAdmin): ?>
            <input type="hidden" name="force_admin" value="1">
        <?php endif; ?>
        <?php if ($testAdminMode): ?>
            <input type="hidden" name="test_admin" value="1">
        <?php endif; ?>
        <div class="col-md-6">
            <label for="opd_id" class="form-label">Pilih OPD:</label>
            <select name="opd_id" id="opd_id" class="form-select" onchange="this.form.submit()">
                <?php
                try {
                    $stmt = $pdo->prepare("SELECT id, nama_opd FROM opd ORDER BY id");
                    $stmt->execute();
                    $opdList = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    foreach ($opdList as $opd) {
                        $selected = ($opd['id'] == $opd_id) ? 'selected' : '';
                        echo "<option value='{$opd['id']}' {$selected}>" . htmlspecialchars($opd['nama_opd']) . "</option>";
                    }
                } catch (Exception $e) {
                    echo "<option value=''>Error loading OPD list</option>";
                }
                ?>
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary">Pilih OPD</button>
        </div>
    </form>
</div>

<!-- Periksa apakah OPD memiliki data yang dapat diakses -->
<?php if (!$opd_id): ?>
    <div class="alert alert-danger">
        <h4>🚫 Tidak Ada OPD Tersedia</h4>
        <p>Tidak ada OPD yang dapat dipilih.</p>
    </div>
<?php else: ?>
    <!-- Form untuk Admin -->
    <?php include __DIR__ . '/partials/form_data_umum.php'; ?>
<?php endif; ?>
