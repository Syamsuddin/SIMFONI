<?php
/**
 * SIMFONI - evaluasiMandiriAdmin.php
 * 
 * Unit Kearsipan module - evaluasiMandiriAdmin.
 * 
 * @filename    evaluasiMandiriAdmin.php
 * @description Unit Kearsipan module - evaluasiMandiriAdmin (Admin Implementation)
 * @author      Syams
 * @created     August 12, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

// File ini di-include dari evaluasiMandiri.php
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
$needRedirect = false;

// Cek apakah ada parameter success dari redirect
if (isset($_GET['success']) && $_GET['success'] == '1') {
    $isSuccess = true;
}

// Ambil nama OPD untuk display
$namaOPD = '';
try {
    if ($opd_id) {
        $stmt = $pdo->prepare("SELECT nama_opd FROM opd WHERE id = ?");
        $stmt->execute([$opd_id]);
        $opd = $stmt->fetch(PDO::FETCH_ASSOC);
        $namaOPD = $opd ? $opd['nama_opd'] : 'OPD Tidak Ditemukan';
    }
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

// Set up context variables untuk compatibility dengan original evaluasiMandiri
$conn = $pdo; // Compatibility dengan original code

// Create admin user context yang compatible dengan original implementation
$admin_user_context = [
    'user_id' => $userContext['user_id'],
    'username' => $userContext['username'] ?? '',
    'nama_lengkap' => $userContext['nama_lengkap'] ?? '',
    'level_id' => 1, // Admin level
    'tahun_id' => $tahun_id,
    'uk_opd_id' => $opd_id,
    'unit_kearsipan_id' => $unit_kearsipan_id,
    'opd_id' => $opd_id,
    'opd_nama' => $namaOPD,
    'primary_role' => 'ADMIN'
];

// Store original context and temporarily replace for compatibility
$backup_user_context = $userContext ?? null;
$backup_session_context = $_SESSION['user_context'] ?? null;

// Set admin context for original code compatibility
$userContext = $admin_user_context;
$_SESSION['user_context'] = $admin_user_context;
?>

<style>
.admin-selector {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 20px;
}

.form-control {
    border: 2px solid #d1d5db !important;
    border-radius: 6px !important;
    padding: 10px 12px !important;
}
</style>

<?php if ($errorMsg): ?>
<div class="alert alert-warning alert-dismissible fade show" role="alert">
    <strong>⚠️ Perhatian!</strong> <?= htmlspecialchars($errorMsg) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if ($isSuccess): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <strong>✅ Berhasil!</strong> Data evaluasi mandiri berhasil disimpan.
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- ========== ADMIN VIEW ========== -->
<!-- Admin OPD Selector -->
<div class="admin-selector">
    <h5>🔧 Mode Administrator - Evaluasi Mandiri</h5>
    <p class="mb-3">Pilih OPD untuk melihat/mengelola evaluasi mandiri:</p>
    <form method="get" class="row g-3 align-items-end">
        <input type="hidden" name="page" value="y1v9mtcz">
        <div class="col-md-6">
            <label for="opd_id" class="form-label text-white">Pilih OPD:</label>
            <select name="opd_id" id="opd_id" class="form-select" onchange="this.form.submit()">
                <option value="">-- Pilih OPD --</option>
                <?php
                try {
                    $stmt = $pdo->prepare("SELECT id, nama_opd FROM opd ORDER BY nama_opd");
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
            <button type="submit" class="btn btn-light">
                <i class="bi bi-arrow-right me-2"></i>Pilih OPD
            </button>
        </div>
    </form>
</div>

<!-- Periksa apakah OPD dipilih -->
<?php if (!$opd_id): ?>
    <div class="alert alert-warning">
        <h4>⚠️ Pilih OPD</h4>
        <p>Silakan pilih OPD terlebih dahulu untuk melanjutkan evaluasi mandiri.</p>
    </div>
<?php else: ?>
    <!-- Show selected OPD info -->
    <!-- Admin dapat menggunakan evaluasi mandiri dengan OPD yang dipilih -->
    <div class="alert alert-info">
        <h5>📋 Evaluasi Mandiri untuk OPD Terpilih</h5>
        <p class="mb-2">
            <strong>OPD:</strong> <?= htmlspecialchars($namaOPD) ?> - Tahun <?= htmlspecialchars($namaTahun) ?><br>
            <strong>Admin:</strong> <?= htmlspecialchars($backup_user_context['nama_lengkap'] ?? 'Administrator') ?>
        </p>
        <small class="text-muted">
            <i class="bi bi-info-circle me-1"></i>
            Form evaluasi mandiri untuk OPD terpilih akan ditampilkan di bawah. 
            Untuk beralih ke OPD lain, gunakan dropdown di atas.
        </small>
    </div>

    <!-- Status Progress -->
    <?php
    try {
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as total_elemen,
                   COUNT(CASE WHEN j.nilai IS NOT NULL THEN 1 END) as sudah_diisi
            FROM elemen_evaluasi_mandiri e
            LEFT JOIN evaluasi_mandiri_jawaban j ON e.id = j.elemen_id 
                AND j.tahun_id = ? AND j.opd_id = ?
            WHERE e.aktif = 1
        ");
        $stmt->execute([$tahun_id, $opd_id]);
        $status = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $progress = $status['total_elemen'] > 0 ? 
            ($status['sudah_diisi'] / $status['total_elemen']) * 100 : 0;
    ?>
    
    <div class="card mb-4">
        <div class="card-header">
            <h6 class="mb-0">
                <i class="bi bi-bar-chart me-2"></i>
                Status Progress Evaluasi
            </h6>
        </div>
        <div class="card-body">
            <div class="row text-center">
                <div class="col-md-4">
                    <h4 class="text-primary"><?= $status['total_elemen'] ?></h4>
                    <small class="text-muted">Total Elemen</small>
                </div>
                <div class="col-md-4">
                    <h4 class="text-success"><?= $status['sudah_diisi'] ?></h4>
                    <small class="text-muted">Sudah Diisi</small>
                </div>
                <div class="col-md-4">
                    <h4 class="<?= $progress >= 100 ? 'text-success' : ($progress >= 50 ? 'text-warning' : 'text-danger') ?>">
                        <?= number_format($progress, 1) ?>%
                    </h4>
                    <small class="text-muted">Progress</small>
                </div>
            </div>
            
            <!-- Progress bar -->
            <div class="progress mt-3" style="height: 8px;">
                <div class="progress-bar <?= $progress >= 100 ? 'bg-success' : ($progress >= 50 ? 'bg-warning' : 'bg-danger') ?>" 
                     style="width: <?= $progress ?>%"></div>
            </div>
        </div>
    </div>

    <?php
    } catch (Exception $e) {
        echo '<div class="alert alert-warning">Error mengambil status evaluasi: ' . htmlspecialchars($e->getMessage()) . '</div>';
    }
    ?>

    <!-- Form Evaluasi Mandiri -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="bi bi-clipboard-check me-2"></i>
                Form Evaluasi Mandiri - <?= htmlspecialchars($namaOPD) ?>
            </h5>
        </div>
        <div class="card-body">
            <div class="alert alert-info">
                <h6><i class="bi bi-info-circle me-2"></i>Form Evaluasi Mandiri</h6>
                <p class="mb-2">
                    Admin dapat menggunakan form evaluasi mandiri untuk OPD: <strong><?= htmlspecialchars($namaOPD) ?></strong>
                </p>
                <p class="mb-0">
                    <a href="?page=y1v9mtcz&as_opd=<?= $opd_id ?>" class="btn btn-primary">
                        <i class="bi bi-box-arrow-up-right me-2"></i>
                        Buka Form Evaluasi Mandiri
                    </a>
                </p>
                <small class="text-muted mt-2 d-block">
                    <i class="bi bi-lightbulb me-1"></i>
                    Form akan terbuka dengan konteks OPD terpilih. Anda akan masuk sebagai admin untuk OPD ini.
                </small>
            </div>
        </div>
    </div>
    
<?php endif; ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
