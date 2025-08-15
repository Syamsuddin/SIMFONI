<?php
/**
 * SIMFONI - RHASAdmin.php
 * 
 * Unit Kearsipan module - RHASAdmin.
 * 
 * @filename    RHASAdmin.php
 * @description Unit Kearsipan module - RHASAdmin (Admin Implementation)
 * @author      Syams
 * @created     August 12, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

// File ini di-include dari RHAS.php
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

// Backup original contexts before switching to OPD context
$backup_user_context = $userContext;
$backup_session_context = $_SESSION['user_context'] ?? null;
$backup_session_user_id = $_SESSION['user_id'] ?? null;

// Get OPD info
try {
    if ($opd_id) {
        $stmt = $pdo->prepare("SELECT nama_opd FROM opd WHERE id = ?");
        $stmt->execute([$opd_id]);
        $opdInfo = $stmt->fetch(PDO::FETCH_ASSOC);
        $namaOPD = $opdInfo ? $opdInfo['nama_opd'] : 'OPD tidak ditemukan';
    } else {
        $namaOPD = 'Pilih OPD';
    }
    
    $stmt = $pdo->prepare("SELECT nama_tahun FROM tahun WHERE id = ?");
    $stmt->execute([$tahun_id]);
    $tahunInfo = $stmt->fetch(PDO::FETCH_ASSOC);
    $namaTahun = $tahunInfo ? $tahunInfo['nama_tahun'] : 'Tahun tidak ditemukan';
} catch (Exception $e) {
    $namaOPD = 'Error';
    $namaTahun = 'Error';
}

// Get status for selected OPD
$status = ['total_instrumen' => 0, 'sudah_diisi' => 0];
$progress = 0;

if ($opd_id) {
    try {
        // Get count dari instrumen dan jawaban untuk OPD yang dipilih
        $stmt = $pdo->prepare("
            SELECT 
                COUNT(i.id) as total_instrumen,
                COUNT(je.id) as sudah_diisi
            FROM instrumen i
            LEFT JOIN jawaban_evaluasi je ON i.id = je.instrumen_id 
                AND je.tahun_id = ? 
                AND je.user_id IN (
                    SELECT uoa.user_id 
                    FROM user_opd_assignments uoa 
                    WHERE uoa.opd_id = ? 
                    AND uoa.tahun_id = ?
                    AND uoa.role_in_opd = 'penanggungjawab_uk'
                )
            WHERE i.tahun_id = ? AND i.tipe = 'uk' AND i.aktif = 1
        ");
        $stmt->execute([$tahun_id, $opd_id, $tahun_id, $tahun_id]);
        $status = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $progress = $status['total_instrumen'] > 0 ? 
            ($status['sudah_diisi'] / $status['total_instrumen']) * 100 : 0;
    } catch (Exception $e) {
        $errorMsg = 'Error getting status: ' . $e->getMessage();
    }
}

?>

<style>
.card {
    border: none !important;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1) !important;
}
.form-control, .form-select {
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

<div class="container-fluid">
    <!-- Admin OPD Selector -->
    <div class="alert alert-info mb-4">
        <h5>🔧 Mode Administrator - RHAS</h5>
        <p class="mb-3">Pilih OPD untuk melihat/mengelola RHAS:</p>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <input type="hidden" name="page" value="f7xw2mzn">
                <input type="hidden" name="tahun_id" value="<?= $tahun_id ?>">
                
                <div class="col-md-6">
                    <label for="opd_id" class="form-label">Organisasi Perangkat Daerah (OPD)</label>
                    <select name="opd_id" id="opd_id" class="form-select" onchange="this.form.submit()">
                        <?php
                        try {
                            $stmt = $pdo->prepare("SELECT id, nama_opd FROM opd ORDER BY id");
                            $stmt->execute();
                            $opdList = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            
                            $no = 1; // Counter untuk nomor urut
                            foreach ($opdList as $opd) {
                                $selected = ($opd['id'] == $opd_id) ? 'selected' : '';
                                echo "<option value='{$opd['id']}' {$selected}>{$no}. " . htmlspecialchars($opd['nama_opd']) . "</option>";
                                $no++;
                            }
                        } catch (Exception $e) {
                            echo "<option value=''>Error loading OPD list</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary d-block">Pilih OPD</button>
                </div>
            </form>
        </div>
    </div>

    <?php if ($opd_id): ?>
    
    <!-- Status Card -->
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            <h6 class="mb-0">
                <i class="bi bi-graph-up me-2"></i>
                Status Evaluasi Mandiri - <?= htmlspecialchars($namaOPD) ?> (<?= htmlspecialchars($namaTahun) ?>)
            </h6>
        </div>
        <div class="card-body">
            <div class="row text-center">
                <div class="col-md-4">
                    <h4 class="text-primary"><?= $status['total_instrumen'] ?></h4>
                    <small class="text-muted">Total Instrumen</small>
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

    <!-- RHAS Content -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="bi bi-file-text me-2"></i>
                RHAS - <?= htmlspecialchars($namaOPD) ?>
            </h5>
        </div>
        <div class="card-body">
            <?php
            try {
                // Set context untuk OPD yang dipilih admin
                // Cari user yang bertanggung jawab untuk OPD ini
                $stmt = $pdo->prepare("
                    SELECT u.* 
                    FROM users u 
                    JOIN user_opd_assignments uoa ON u.id = uoa.user_id 
                    WHERE uoa.opd_id = ? 
                    AND uoa.tahun_id = ? 
                    AND uoa.role_in_opd = 'penanggungjawab_uk'
                    LIMIT 1
                ");
                $stmt->execute([$opd_id, $tahun_id]);
                $ukUser = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($ukUser) {
                    // Use the actual UK user context
                    $tempUserContext = [
                        'user_id' => $ukUser['id'],
                        'username' => $ukUser['username'], 
                        'nama_lengkap' => $ukUser['nama_lengkap'] . ' (Admin Mode)',
                        'level_id' => $ukUser['level_id'],
                        'tahun_id' => $tahun_id,
                        'opd_id' => $opd_id,
                        'opd_nama' => $namaOPD,
                        'is_admin_mode' => true,
                        'original_admin_context' => $backup_user_context
                    ];
                } else {
                    // Fallback jika tidak ada user UK untuk OPD ini
                    $tempUserContext = [
                        'user_id' => $userContext['user_id'],
                        'username' => $userContext['username'], 
                        'nama_lengkap' => $userContext['nama_lengkap'] . ' (Admin untuk ' . $namaOPD . ')',
                        'level_id' => 3, // Level UK
                        'tahun_id' => $tahun_id,
                        'opd_id' => $opd_id,
                        'opd_nama' => $namaOPD,
                        'is_admin_mode' => true,
                        'original_admin_context' => $backup_user_context
                    ];
                }
                
                // Set temporary session context
                $_SESSION['user_context'] = $tempUserContext;
                $_SESSION['user_id'] = $tempUserContext['user_id'];
                $userContext = $tempUserContext;
                
                // Include RHAS original
                include __DIR__ . '/RHASUK.php';
                
            } catch (Exception $e) {
                echo '<div class="alert alert-danger">';
                echo '<h6>Error Loading RHAS</h6>';
                echo '<p>Tidak dapat memuat RHAS: ' . htmlspecialchars($e->getMessage()) . '</p>';
                echo '</div>';
            } finally {
                // Restore original contexts
                if ($backup_user_context) {
                    $userContext = $backup_user_context;
                }
                if ($backup_session_context) {
                    $_SESSION['user_context'] = $backup_session_context;
                }
                if ($backup_session_user_id) {
                    $_SESSION['user_id'] = $backup_session_user_id;
                }
            }
            ?>
        </div>
    </div>

    <?php else: ?>
    <div class="alert alert-warning">
        <h4>⚠️ Pilih OPD</h4>
        <p>Silakan pilih OPD terlebih dahulu untuk melanjutkan RHAS.</p>
    </div>
    <?php endif; ?>

</div>
