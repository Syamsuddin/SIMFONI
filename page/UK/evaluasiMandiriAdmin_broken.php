<?php
/**
 * SIMFONI - evaluasiMandiriAdmin.php
 * 
 * Unit Kearsipan module - evaluasiMandiriAdmin.
 * 
 * @filename    evaluasiMandiriAdmin.php
 * @description Unit Kearsipan module - evaluasiMandiriAdmin (Admin Implementation)
 * @author      Syams
 * @created     August 11, 2025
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

// Include the original evaluasi mandiri content but with admin modifications
// Start output buffering to prevent headers already sent errors
ob_start();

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

<!-- ========== ADMIN VIEW ========== -->
<!-- Admin OPD Selector -->
<div class="admin-selector">
    <h5>🔧 Mode Administrator - Evaluasi Mandiri</h5>
    <p class="mb-3">Pilih OPD untuk melihat/mengelola evaluasi mandiri:</p>
    <form method="get" class="row g-3 align-items-end">
        <input type="hidden" name="page" value="evaluasiMandiri">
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
    <div class="alert alert-info">
        <strong>📋 OPD Terpilih:</strong> <?= htmlspecialchars($namaOPD) ?> | 
        <strong>Admin:</strong> <?= htmlspecialchars($userContext['nama_lengkap']) ?>
    </div>

    <?php
    // Set up context variables for the original implementation to work with selected OPD
    $conn = $pdo; // Compatibility with original code
    
    // Override context for admin to work with selected OPD  
    $admin_user_context = [
        'user_id' => $userContext['user_id'],
        'tahun_id' => $tahun_id,
        'uk_opd_id' => $opd_id,
        'unit_kearsipan_id' => $unit_kearsipan_id,
        'opd_id' => $opd_id,
        'nama_lengkap' => $userContext['nama_lengkap'],
        'level_id' => 1 // Admin level
    ];
    
    // Temporarily replace user context
    $backup_user_context = $userContext ?? null;
    $userContext = $admin_user_context;
    $_SESSION['temp_admin_context'] = $admin_user_context;
    
    // Include the original content with modified context
    $backup_conn = $conn ?? null;
    
    // Include the original evaluasiMandiri backup file but skip the header and auth parts
    $original_file = __DIR__ . '/evaluasiMandiriUK.php';
    if (file_exists($original_file)) {
        // Read and execute the original content but skip initial authentication
        $content = file_get_contents($original_file);
        
        // Remove PHP opening tag and the header comment section
        $content = preg_replace('/^<\?php.*?\/\*\*.*?\*\/\s*/s', '', $content);
        
        // Remove the config and auth includes since we already have them
        $content = preg_replace('/require_once.*?config\.php.*?;/s', '', $content);
        $content = preg_replace('/require_once.*?system_context\.php.*?;/s', '', $content);
        
        // Execute the modified content
        eval('?>' . $content);
    } else {
        echo '<div class="alert alert-danger">File evaluasiMandiriUK.php tidak ditemukan.</div>';
    }
    
    // Restore original context
    if ($backup_user_context) {
        $userContext = $backup_user_context;
    }
    ?>
    
<?php endif; ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">