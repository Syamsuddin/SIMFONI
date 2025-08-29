<?php
/**
 * SIMFONI - evaluasiMandiri.php (Auditor Module)
 * 
 * Auditor module - Review dan edit hasil evaluasi mandiri Unit Kearsipan
 * 
 * @filename    evaluasiMandiri.php
 * @description Auditor module - evaluasiMandiri (Multi-Role Router for Auditor)
 * @author      Syams
 * @created     August 16, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

require_once __DIR__ . '/../../lib/config.php';
require_once __DIR__ . '/../../lib/role_auth.php';
require_once __DIR__ . '/../../lib/system_context.php';
require_once __DIR__ . '/../../lib/user_photo_helper.php';

// Use correct PDO variable from config.php
$pdo = $db;

/** @var PDO $pdo */
// Pastikan koneksi database terinisialisasi sebagai PDO
if (!($pdo instanceof PDO)) {
    if (isset($db) && $db instanceof PDO) {
        $pdo = $db;
    } else {
        throw new Exception('Database connection not initialized');
    }
}

// Inisialisasi sistem authentication
$auth = new RoleBasedAuth($pdo);

// Validasi authentication
if (!$auth->isAuthenticated()) {
    header('Location: /page/auth/login.php');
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
            } else {
                throw new Exception('Gagal memuat context user.');
            }
        } else {
            throw new Exception('Session tidak valid.');
        }
    } catch (Exception $e) {
        // Jika ada error dengan database/view, gunakan fallback
        error_log("Error getting user context: " . $e->getMessage());
        
        // Fallback: buat minimal context dari session
        if (isset($_SESSION['user_id'])) {
            $userContext = [
                'user_id' => $_SESSION['user_id'],
                'username' => $_SESSION['username'] ?? '',
                'nama_lengkap' => $_SESSION['nama_lengkap'] ?? '',
                'level_id' => $_SESSION['level_id'] ?? 2, // Auditor level is 2
                'tahun_id' => null,
                'primary_role' => 'AUDITOR'
            ];
            $_SESSION['user_context'] = $userContext;
        } else {
            // Redirect ke login jika tidak bisa recovery
            header('Location: /page/auth/login.php');
            exit;
        }
    }
}

$userContext = $_SESSION['user_context'];

// Validasi bahwa user adalah AUDITOR
$isAuditor = false;

// Check multiple ways to identify auditor
if (isset($userContext['primary_role']) && $userContext['primary_role'] === 'AUDITOR') {
    $isAuditor = true;
} elseif (isset($userContext['role']) && $userContext['role'] === 'AUDITOR') {
    $isAuditor = true;
} elseif (isset($_SESSION['level_id']) && $_SESSION['level_id'] == 2) {
    $isAuditor = true;
} elseif (isset($userContext['level_id']) && $userContext['level_id'] == 2) {
    $isAuditor = true;
}

if (!$isAuditor) {
    // Redirect jika bukan auditor
    header('Location: ?page=w3z8rpqd&error=access_denied');
    exit;
}

// ====================================================================
// AMBIL DATA OPD, UNIT KEARSIPAN DAN UNIT PENGOLAH
// ====================================================================

// Ambil daftar OPD yang ditugaskan pada auditor
$assignedOPD = $userContext['available_opd'] ?? [];
$opdStructure = [];

// Debug: Log assigned OPD data
error_log("Assigned OPD Data: " . json_encode($assignedOPD));

// Jika auditor memiliki penugasan OPD, ambil detail unit-unitnya
if (!empty($assignedOPD)) {
    foreach ($assignedOPD as $opd) {
        $opd_id = $opd['opd_id'];
        
        // Ambil nama OPD langsung dari database untuk memastikan akurasi
        $stmtOPD = $pdo->prepare("SELECT nama_opd FROM opd WHERE id = ?");
        $stmtOPD->execute([$opd_id]);
        $opdData = $stmtOPD->fetch(PDO::FETCH_ASSOC);
        $nama_opd = $opdData ? $opdData['nama_opd'] : ($opd['nama_opd'] ?? 'OPD Tidak Ditemukan');
        
        // Ambil unit kearsipan untuk OPD ini
        $stmtUK = $pdo->prepare("
            SELECT id, nama_unit, penanggung_jawab, kontak, alamat 
            FROM unit_kearsipan 
            WHERE opd_id = ? AND aktif = 1 
            ORDER BY nama_unit
        ");
        $stmtUK->execute([$opd_id]);
        $unitKearsipan = $stmtUK->fetchAll(PDO::FETCH_ASSOC);
        
        // Ambil unit pengolah untuk OPD ini
        $stmtUP = $pdo->prepare("
            SELECT id, nama_unit, penanggung_jawab, kontak, alamat 
            FROM unit_pengolah 
            WHERE opd_id = ? AND aktif = 1 
            ORDER BY nama_unit
        ");
        $stmtUP->execute([$opd_id]);
        $unitPengolah = $stmtUP->fetchAll(PDO::FETCH_ASSOC);
        
        // Simpan struktur data
        $opdStructure[] = [
            'opd_id' => $opd_id,
            'nama_opd' => $nama_opd,
            'unit_kearsipan' => $unitKearsipan,
            'unit_pengolah' => $unitPengolah,
            'total_uk' => count($unitKearsipan),
            'total_up' => count($unitPengolah)
        ];
        
        // Debug log untuk memverifikasi data
        error_log("OPD ID: $opd_id, Nama OPD: $nama_opd");
    }
}

// ====================================================================
// TAMPILKAN SIMPLE LIST VIEW
// ====================================================================
?>
<style>
/* Simple List Styling */
.evaluasi-container { 
    margin: 0; 
    padding: 20px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    border: 1px solid #e9ecef;
}

.list-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 1.5rem;
    margin: -20px -20px 20px -20px;
    border-radius: 12px 12px 0 0;
    border-bottom: 3px solid #495057;
}

.opd-card {
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 12px;
    margin-bottom: 20px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.opd-card:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

.opd-header {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    color: white;
    padding: 15px 20px;
    font-weight: 700;
    font-size: 16px;
}

.opd-content {
    padding: 20px;
}

.unit-section {
    margin-bottom: 25px;
}

.unit-title {
    background: linear-gradient(135deg, #6f42c1 0%, #5a32a3 100%);
    color: white;
    padding: 10px 15px;
    border-radius: 8px;
    font-weight: 600;
    margin-bottom: 15px;
    font-size: 14px;
}

.unit-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.unit-item {
    background: white;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
}

.unit-info {
    flex: 1;
}

.unit-name {
    font-weight: 500;
    color: #495057;
    margin-bottom: 5px;
}

.unit-details {
    font-size: 12px;
    color: #6c757d;
}

.action-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}

.action-btn {
    background: linear-gradient(135deg, #007bff 0%, #6f42c1 100%);
    color: white;
    border: none;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 500;
    font-family: 'Roboto', sans-serif;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    min-width: 90px;
    justify-content: center;
}

.action-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    color: white;
    text-decoration: none;
}

.action-btn:active {
    transform: translateY(0);
}

.action-btn i {
    font-size: 12px;
}

.action-btn.data-umum { background: linear-gradient(135deg, #17a2b8 0%, #138496 100%); }
.action-btn.review-eval { background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%); color: #212529; }
.action-btn.rhas { background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); }
.action-btn.review-perbaikan { background: linear-gradient(135deg, #fd7e14 0%, #e55100 100%); }
.action-btn.laki { background: linear-gradient(135deg, #6f42c1 0%, #5a32a3 100%); }

.summary-stats { 
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 24px;
    display: flex;
    justify-content: space-around;
    font-family: 'Roboto', sans-serif;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.stat-item { 
    text-align: center; 
    flex: 1;
}

.stat-number { 
    font-size: 28px; 
    font-weight: 700;
    font-family: 'Roboto', sans-serif;
    margin-bottom: 4px;
}

.stat-label { 
    font-size: 13px; 
    opacity: 0.9;
    font-family: 'Roboto', sans-serif;
    font-weight: 400;
}

.no-data { 
    text-align: center; 
    color: #666; 
    padding: 60px 40px; 
    font-style: italic;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 12px;
    margin: 20px 0;
    border: 2px dashed #dee2e6;
}

.no-data h3 {
    color: #495057;
    margin-bottom: 16px;
    font-weight: 600;
}

.section-divider {
    height: 2px;
    background: linear-gradient(90deg, transparent 0%, #dee2e6 20%, #dee2e6 80%, transparent 100%);
    margin: 20px 0;
    border-radius: 1px;
}
</style>

<div class="container-fluid px-4 py-4">
    <div class="evaluasi-container">
        <?php if (empty($opdStructure)): ?>
        <div class="no-data">
            <h3>📁 Tidak Ada Penugasan OPD</h3>
            <p>Anda belum mendapat penugasan OPD untuk audit. Hubungi administrator untuk mendapat penugasan.</p>
        </div>
        <?php else: ?>
            <!-- List Header -->
            <div class="list-header">
                <div class="d-flex align-items-center mb-3">
                    <?php 
                    // Get auditor's profile photo
                    $auditor_photo = null;
                    try {
                        $stmt = $pdo->prepare("SELECT photo_profile FROM users WHERE id = ?");
                        $stmt->execute([$_SESSION['user_id']]);
                        $result = $stmt->fetch(PDO::FETCH_ASSOC);
                        $auditor_photo = $result['photo_profile'] ?? null;
                    } catch (Exception $e) {
                        // Error silently
                    }
                    echo getAssignmentAvatar($auditor_photo, $userContext['nama_lengkap'] ?? 'Auditor');
                    ?>
                    <div class="ms-3">
                        <h4 class="mb-1">
                            <i class="material-icons align-middle me-2">account_tree</i>
                            Struktur OPD Penugasan Audit
                        </h4>
                        <div class="d-flex align-items-center">
                            <span class="me-3">Auditor: <strong><?= htmlspecialchars($userContext['nama_lengkap'] ?? 'Unknown') ?></strong></span>
                            <span class="badge bg-light text-dark px-2 py-1">ID: <?= $_SESSION['user_id'] ?></span>
                        </div>
                    </div>
                </div>
                <p class="mb-2 opacity-75">Daftar OPD yang ditugaskan untuk audit kearsipan</p>
                
                <!-- Summary Statistics -->
                <div class="summary-stats">
                    <div class="stat-item">
                        <div class="stat-number"><?= count($opdStructure) ?></div>
                        <div class="stat-label">OPD Ditugaskan</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number"><?= array_sum(array_column($opdStructure, 'total_uk')) ?></div>
                        <div class="stat-label">Total Unit Kearsipan</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number"><?= array_sum(array_column($opdStructure, 'total_up')) ?></div>
                        <div class="stat-label">Total Unit Pengolah</div>
                    </div>
                </div>
            </div>

            <!-- Simple List Structure -->
            <div class="opd-list">
                <?php foreach ($opdStructure as $index => $opd): ?>
                    <div class="opd-card">
                        <div class="opd-header">
                            <i class="bi bi-building me-2"></i>
                            <?= ($index + 1) . '. ' . htmlspecialchars($opd['nama_opd']) ?>
                            <span class="badge bg-light text-dark ms-2">
                                <?= $opd['total_uk'] ?> UK | <?= $opd['total_up'] ?> UP
                            </span>
                        </div>
                        <div class="opd-content">
                            
                            <!-- Unit Kearsipan Section -->
                            <div class="unit-section">
                                <div class="unit-title">
                                    <i class="bi bi-folder me-2"></i>
                                    Unit Kearsipan (<?= $opd['total_uk'] ?> unit)
                                </div>
                                
                                <?php if (!empty($opd['unit_kearsipan'])): ?>
                                    <ul class="unit-list">
                                        <?php foreach ($opd['unit_kearsipan'] as $ukIndex => $uk): ?>
                                            <li class="unit-item">
                                                <div class="unit-info">
                                                    <div class="unit-name">
                                                        <i class="bi bi-file-earmark me-2"></i>
                                                        <?= ($index + 1) . '.' . ($ukIndex + 1) . ' ' . htmlspecialchars($uk['nama_unit']) ?>
                                                    </div>
                                                    <?php if ($uk['penanggung_jawab'] || $uk['kontak'] || $uk['alamat']): ?>
                                                        <div class="unit-details">
                                                            <?php if ($uk['penanggung_jawab']): ?>
                                                                <i class="bi bi-person me-1"></i> PJ: <?= htmlspecialchars($uk['penanggung_jawab']) ?>
                                                            <?php endif; ?>
                                                            <?php if ($uk['kontak']): ?>
                                                                <?= $uk['penanggung_jawab'] ? ' | ' : '' ?>
                                                                <i class="bi bi-telephone me-1"></i> <?= htmlspecialchars($uk['kontak']) ?>
                                                            <?php endif; ?>
                                                            <?php if ($uk['alamat']): ?>
                                                                <br><i class="bi bi-geo-alt me-1"></i> <?= htmlspecialchars($uk['alamat']) ?>
                                                            <?php endif; ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="action-buttons">
                                                    <a href="?page=data_umum_uk&opd_id=<?= $opd['opd_id'] ?>&uk_id=<?= $uk['id'] ?>" class="action-btn data-umum">
                                                        <i class="bi bi-file-earmark-text"></i> Data Umum
                                                    </a>
                                                    <a href="?page=review_evaluasi_uk&opd_id=<?= $opd['opd_id'] ?>&uk_id=<?= $uk['id'] ?>" class="action-btn review-eval">
                                                        <i class="bi bi-clipboard-check"></i> Review Evaluasi
                                                    </a>
                                                    <a href="?page=rhas_uk&opd_id=<?= $opd['opd_id'] ?>&uk_id=<?= $uk['id'] ?>" class="action-btn rhas">
                                                        <i class="bi bi-file-earmark-pdf"></i> RHAS
                                                    </a>
                                                    <a href="?page=review_perbaikan_uk&opd_id=<?= $opd['opd_id'] ?>&uk_id=<?= $uk['id'] ?>" class="action-btn review-perbaikan">
                                                        <i class="bi bi-arrow-clockwise"></i> Review Perbaikan
                                                    </a>
                                                    <a href="?page=laki_uk&opd_id=<?= $opd['opd_id'] ?>&uk_id=<?= $uk['id'] ?>" class="action-btn laki">
                                                        <i class="bi bi-award"></i> LAKI
                                                    </a>
                                                </div>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php else: ?>
                                    <div class="no-data">
                                        <i class="bi bi-x-circle me-2"></i>
                                        Belum ada unit kearsipan terdaftar
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Unit Pengolah Section -->
                            <div class="unit-section">
                                <div class="unit-title">
                                    <i class="bi bi-bar-chart me-2"></i>
                                    Unit Pengolah (<?= $opd['total_up'] ?> unit)
                                </div>
                                                
                                <?php if (!empty($opd['unit_pengolah'])): ?>
                                    <ul class="unit-list">
                                        <?php foreach ($opd['unit_pengolah'] as $upIndex => $up): ?>
                                            <li class="unit-item">
                                                <div class="unit-info">
                                                    <div class="unit-name">
                                                        <i class="bi bi-clipboard-data me-2"></i>
                                                        <?= ($index + 1) . '.' . ($upIndex + 1) . ' ' . htmlspecialchars($up['nama_unit']) ?>
                                                    </div>
                                                    <?php if ($up['penanggung_jawab'] || $up['kontak'] || $up['alamat']): ?>
                                                        <div class="unit-details">
                                                            <?php if ($up['penanggung_jawab']): ?>
                                                                <i class="bi bi-person me-1"></i> PJ: <?= htmlspecialchars($up['penanggung_jawab']) ?>
                                                            <?php endif; ?>
                                                            <?php if ($up['kontak']): ?>
                                                                <?= $up['penanggung_jawab'] ? ' | ' : '' ?>
                                                                <i class="bi bi-telephone me-1"></i> <?= htmlspecialchars($up['kontak']) ?>
                                                            <?php endif; ?>
                                                            <?php if ($up['alamat']): ?>
                                                                <br><i class="bi bi-geo-alt me-1"></i> <?= htmlspecialchars($up['alamat']) ?>
                                                            <?php endif; ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="action-buttons">
                                                    <a href="?page=data_umum_up&opd_id=<?= $opd['opd_id'] ?>&up_id=<?= $up['id'] ?>" class="action-btn data-umum">
                                                        <i class="bi bi-file-earmark-text"></i> Data Umum
                                                    </a>
                                                    <a href="?page=review_evaluasi_up&opd_id=<?= $opd['opd_id'] ?>&up_id=<?= $up['id'] ?>" class="action-btn review-eval">
                                                        <i class="bi bi-clipboard-check"></i> Review Evaluasi
                                                    </a>
                                                    <a href="?page=rhas_up&opd_id=<?= $opd['opd_id'] ?>&up_id=<?= $up['id'] ?>" class="action-btn rhas">
                                                        <i class="bi bi-file-earmark-pdf"></i> RHAS
                                                    </a>
                                                    <a href="?page=review_perbaikan_up&opd_id=<?= $opd['opd_id'] ?>&up_id=<?= $up['id'] ?>" class="action-btn review-perbaikan">
                                                        <i class="bi bi-arrow-clockwise"></i> Review Perbaikan
                                                    </a>
                                                    <a href="?page=laki_up&opd_id=<?= $opd['opd_id'] ?>&up_id=<?= $up['id'] ?>" class="action-btn laki">
                                                        <i class="bi bi-award"></i> LAKI
                                                    </a>
                                                </div>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php else: ?>
                                    <div class="no-data">
                                        <i class="bi bi-x-circle me-2"></i>
                                        Belum ada unit pengolah terdaftar
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
</div>

<script>
// Simple List View - No complex JavaScript needed
document.addEventListener('DOMContentLoaded', function() {
    console.log('Simple OPD List View loaded');
    
    // Add hover effects to action buttons
    const actionButtons = document.querySelectorAll('.action-btn');
    actionButtons.forEach(button => {
        button.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });
        
        button.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
        
        button.addEventListener('mousedown', function() {
            this.style.transform = 'translateY(0) scale(0.95)';
        });
        
        button.addEventListener('mouseup', function() {
            this.style.transform = 'translateY(-2px) scale(1)';
        });
    });
    
    // Add smooth hover effects to OPD cards
    const opdCards = document.querySelectorAll('.opd-card');
    opdCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-3px)';
            this.style.boxShadow = '0 6px 20px rgba(0,0,0,0.15)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '0 4px 12px rgba(0,0,0,0.1)';
        });
    });
    
    // Debug: log structure data
    console.log('OPD Structure loaded:', <?= json_encode($opdStructure) ?>);
    console.log('User Context:', <?= json_encode($userContext) ?>);
});
</script>
    </div>
</div>

<?php
// ====================================================================
// ROUTER LOGIC - INCLUDE FILE BERDASARKAN LEVEL (untuk future development)
// ====================================================================
?>
