<?php
/**
 * SIMFONI - dataUmum.php (Auditor Version)
 * 
 * Auditor module - dataUmum.
 * 
 * @filename    dataUmum.php
 * @description Auditor module - dataUmum (Read-only view)
 * @author      Syams
 * @created     August 16, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

// DEBUG SESSION INFO (shown only if no data found)
function showDebugSessionInfo() {
    echo '<div class="alert alert-info mt-3" id="debug-session-info" style="display:none;">';
    echo '<h6><i class="fas fa-bug"></i> Debug Session Information:</h6>';
    echo '<small>';
    echo '<strong>Session Status:</strong> ' . (session_status() === PHP_SESSION_ACTIVE ? 'Active' : 'Inactive') . '<br>';
    echo '<strong>Session ID:</strong> ' . session_id() . '<br>';
    echo '<strong>Login Status:</strong> ' . (isset($_SESSION['login_success']) && $_SESSION['login_success'] ? 'Logged In' : 'Not Logged In') . '<br>';
    echo '<strong>User ID:</strong> ' . (isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'Not Set') . '<br>';
    echo '<strong>Tahun ID:</strong> ' . (isset($_SESSION['tahun_id']) ? $_SESSION['tahun_id'] : 'Not Set') . '<br>';
    echo '<strong>User Role:</strong> ' . (isset($_SESSION['role']) ? $_SESSION['role'] : 'Not Set') . '<br>';
    echo '<strong>User Context:</strong> ' . (isset($_SESSION['user_context']) ? json_encode($_SESSION['user_context']) : 'Not Set') . '<br>';
    echo '</small>';
    echo '</div>';
    
    echo '<script>';
    echo 'function toggleDebugInfo() {';
    echo '  var debugDiv = document.getElementById("debug-session-info");';
    echo '  debugDiv.style.display = debugDiv.style.display === "none" ? "block" : "none";';
    echo '}';
    echo '</script>';
}

require_once __DIR__ . '/../../lib/config.php';
require_once __DIR__ . '/../../lib/role_auth.php';
require_once __DIR__ . '/../../lib/system_context.php';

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

// Initialize system context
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

// Get user_id from context
$user_id = $userContext['user_id'] ?? $_SESSION['user_id'] ?? 309; // Default to test user with auditor assignments

// Validate user_id
if (!$user_id) {
    $errorMsg = 'User ID tidak ditemukan dalam session. Silakan login ulang.';
    error_log("AUDITOR DEBUG - Missing user_id in session context");
}

// DEBUG: Add logging untuk troubleshooting
error_log("AUDITOR DEBUG - User ID: $user_id, Tahun ID: $tahun_id");

// ===== AUDITOR LOGIC =====
// Auditor bisa pilih OPD mana saja via dropdown (READONLY)

if (isset($_GET['opd_id']) && $_GET['opd_id'] !== '') {
    $opd_id = $_GET['opd_id'];
} else {
    // Default ke OPD pertama yang ditugaskan ke auditor ini
    $stmt = $pdo->prepare("
        SELECT DISTINCT o.id 
        FROM opd o 
        INNER JOIN user_opd_assignments uoa ON o.id = uoa.opd_id 
        WHERE uoa.user_id = ? 
        AND uoa.role_in_opd = 'auditor' 
        AND uoa.tahun_id = ?
        ORDER BY o.id 
        LIMIT 1
    ");
    $stmt->execute([$user_id, $tahun_id]);
    $firstOpd = $stmt->fetch(PDO::FETCH_ASSOC);
    $opd_id = $firstOpd ? $firstOpd['id'] : null;
    
    // DEBUG: Log OPD assignment result
    error_log("AUDITOR DEBUG - First OPD query result: " . ($opd_id ? "Found OPD ID: $opd_id" : "No OPD found"));
}

// Cari unit_kearsipan untuk OPD yang dipilih auditor
$unit_kearsipan_id = null;
if ($opd_id) {
    $stmt = $pdo->prepare("SELECT id FROM unit_kearsipan WHERE opd_id = ? LIMIT 1");
    $stmt->execute([$opd_id]);
    $uk = $stmt->fetch(PDO::FETCH_ASSOC);
    $unit_kearsipan_id = $uk ? $uk['id'] : null;
}

// Ambil data UK yang sudah ada (jika ada)
$dataUK = null;
try {
    $stmt = $pdo->prepare("SELECT * FROM data_umum_uk WHERE tahun_id = ? AND opd_id = ?");
    $stmt->execute([$tahun_id, $opd_id]);
    $dataUK = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // DEBUG: Log data UK query result
    error_log("AUDITOR DEBUG - Data UK query (tahun_id: $tahun_id, opd_id: $opd_id): " . ($dataUK ? "Data found" : "No data found"));
    
} catch (Exception $e) {
    $errorMsg = 'Error mengambil data: ' . $e->getMessage();
    error_log("AUDITOR DEBUG - Database error: " . $e->getMessage());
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

// Build OPD structure for TreeView - Simple approach dengan data_id langsung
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
    
    // For each OPD, get data langsung dari data_umum_uk dan data_umum_up
    foreach ($assignedOPDs as $opd) {
        $opd_id = $opd['opd_id'];
        
        // Get UK data yang sudah ada di database
        $sql_uk = "SELECT id as data_id, nama_unit FROM data_umum_uk 
                   WHERE opd_id = ? AND tahun_id = ?
                   ORDER BY nama_unit ASC";
        $stmt_uk = $pdo->prepare($sql_uk);
        $stmt_uk->execute([$opd_id, $tahun_id]);
        $uk_data = $stmt_uk->fetchAll(PDO::FETCH_ASSOC);
        
        // Get UP data yang sudah ada di database
        $sql_up = "SELECT id as data_id, nama_unit FROM data_umum_up 
                   WHERE opd_id = ? AND tahun_id = ?
                   ORDER BY nama_unit ASC";
        $stmt_up = $pdo->prepare($sql_up);
        $stmt_up->execute([$opd_id, $tahun_id]);
        $up_data = $stmt_up->fetchAll(PDO::FETCH_ASSOC);
        
        // Build structure
        $opdStructure[] = [
            'opd_id' => $opd_id,
            'nama_opd' => $opd['nama_opd'],
            'singkatan' => $opd['singkatan'],
            'unit_kearsipan' => $uk_data,
            'unit_pengolah' => $up_data
        ];
    }
    
} catch (Exception $e) {
    error_log("Error loading TreeView data: " . $e->getMessage());
    // Keep empty structure if error occurs
}

// Handle AJAX requests for loading existing data
if (isset($_GET['action']) && $_GET['action'] === 'load_uk_data') {
    header('Content-Type: application/json');
    
    try {
        $data_id = $_GET['data_id'] ?? null;
        
        if (!$data_id) {
            echo json_encode(['success' => false, 'message' => 'Parameter data_id diperlukan']);
            exit;
        }
        
        // Simple query berdasarkan ID langsung
        $stmt = $pdo->prepare("SELECT * FROM data_umum_uk WHERE id = ?");
        $stmt->execute([$data_id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($data) {
            echo json_encode(['success' => true, 'data' => $data]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Data UK tidak ditemukan']);
        }
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'load_up_data') {
    header('Content-Type: application/json');
    
    try {
        $data_id = $_GET['data_id'] ?? null;
        
        if (!$data_id) {
            echo json_encode(['success' => false, 'message' => 'Parameter data_id diperlukan']);
            exit;
        }
        
        // Simple query berdasarkan ID langsung
        $stmt = $pdo->prepare("SELECT * FROM data_umum_up WHERE id = ?");
        $stmt->execute([$data_id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($data) {
            echo json_encode(['success' => true, 'data' => $data]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Data UP tidak ditemukan']);
        }
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

// Page title
$page_title = "Data Umum Unit Kearsipan - View Auditor";
?>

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

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Readonly styling */
.form-control-readonly {
    background-color: #f8f9fa !important;
    border: 2px solid #e9ecef !important;
    color: #6c757d !important;
    cursor: not-allowed !important;
    border-radius: 6px !important;
    padding: 10px 12px !important;
    font-size: 14px !important;
}

.form-control-readonly:focus {
    background-color: #f8f9fa !important;
    border-color: #e9ecef !important;
    box-shadow: none !important;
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

.readonly-badge {
    background: linear-gradient(135deg, #ffc107, #ffb300) !important;
    color: #000 !important;
    font-size: 0.875rem !important;
    padding: 0.5rem 1rem !important;
    border-radius: 20px !important;
    font-weight: 600 !important;
}

.data-card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075) !important;
    border: 1px solid #dee2e6 !important;
}

.section-title {
    color: #495057 !important;
    border-bottom: 2px solid #e9ecef !important;
    padding-bottom: 0.5rem !important;
    margin-bottom: 1rem !important;
}

.no-data-message {
    background: #fff3cd;
    border: 1px solid #ffeaa7;
    color: #856404;
    padding: 2rem;
    border-radius: 10px;
    text-align: center;
}

/* Mobile responsive */
@media (max-width: 768px) {
    .explorer-container {
        flex-direction: column;
        height: auto;
        min-height: 400px;
    }
    .explorer-left {
        width: 100%;
        border-right: none;
        border-bottom: 1px solid #dee2e6;
        max-height: 300px;
    }
    .explorer-right {
        min-height: 400px;
    }
}
</style>

<div class="container-fluid mt-4 mb-4">
    <?php if ($errorMsg): ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong>⚠️ Perhatian!</strong> <?= htmlspecialchars($errorMsg) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Header Info -->
    <div class="row mb-3">
        <div class="col-12">
            <h2 class="mb-2">
                <i class="material-icons align-middle me-2" style="font-size: 2rem;">fact_check</i>
                Data Umum Unit Kearsipan - Mode Auditor
                <span class="readonly-badge ms-3">READ-ONLY</span>
            </h2>
            <p class="text-muted">
                Tampilan data umum unit kearsipan dan unit pengolah dari OPD yang ditugaskan untuk audit.
                Tahun aktif: <strong><?= htmlspecialchars($namaTahun) ?></strong>
            </p>
        </div>
    </div>
    
    <!-- Layout 2 Kolom - Explorer Style -->
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="explorer-container">
                <!-- Kolom Kiri - TreeView -->
                <div class="explorer-left">
                    <div class="explorer-header">
                        <i class="material-icons align-middle me-2">folder_special</i>
                        OPD yang Ditugaskan
                    </div>
                    <div class="tree-panel">
                        <div id="treeview-controls" class="mb-3"></div>
                        
                        <?php if (empty($opdStructure)): ?>
                            <div class="text-center py-4">
                                <i class="material-icons mb-3" style="font-size: 3rem; opacity: 0.5;">folder_off</i>
                                <h6>Tidak ada OPD</h6>
                                <p class="text-muted small mb-0">
                                    Anda belum ditugaskan ke OPD manapun. Hubungi administrator.
                                </p>
                            </div>
                        <?php else: ?>
                            <ul id="myUL">
                                <?php foreach ($opdStructure as $opd): ?>
                                    <li>
                                        <span class="caret">
                                            <i class="material-icons align-middle me-1" style="font-size: 1.2rem;">business</i>
                                            <strong><?= htmlspecialchars($opd['nama_opd']) ?></strong>
                                        </span>
                                        <ul class="nested">
                                            <!-- Unit Kearsipan -->
                                            <?php if (!empty($opd['unit_kearsipan'])): ?>
                                                <li>
                                                    <span class="caret">
                                                        <i class="material-icons align-middle me-1" style="font-size: 1rem;">folder_special</i>
                                                        Unit Kearsipan (<?= count($opd['unit_kearsipan']) ?>)
                                                    </span>
                                                    <ul class="nested">
                                                        <?php foreach ($opd['unit_kearsipan'] as $uk): ?>
                                                            <li>
                                                                <div class="unit-item-row" 
                                                                     data-data-id="<?= $uk['data_id'] ?>"
                                                                     data-unit-type="uk"
                                                                     data-unit-name="<?= htmlspecialchars($uk['nama_unit']) ?>"
                                                                     data-opd-id="<?= $opd['opd_id'] ?>"
                                                                     onclick="selectUnit(this)">
                                                                    <span class="unit-name">
                                                                        <i class="material-icons align-middle me-1" style="font-size: 0.9rem;">description</i>
                                                                        <?= htmlspecialchars($uk['nama_unit']) ?>
                                                                    </span>
                                                                    <span class="unit-type">UK</span>
                                                                </div>
                                                            </li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                </li>
                                            <?php endif; ?>
                                            
                                            <!-- Unit Pengolah -->
                                            <?php if (!empty($opd['unit_pengolah'])): ?>
                                                <li>
                                                    <span class="caret">
                                                        <i class="material-icons align-middle me-1" style="font-size: 1rem;">assignment</i>
                                                        Unit Pengolah (<?= count($opd['unit_pengolah']) ?>)
                                                    </span>
                                                    <ul class="nested">
                                                        <?php foreach ($opd['unit_pengolah'] as $up): ?>
                                                            <li>
                                                                <div class="unit-item-row" 
                                                                     data-data-id="<?= $up['data_id'] ?>"
                                                                     data-unit-type="up"
                                                                     data-unit-name="<?= htmlspecialchars($up['nama_unit']) ?>"
                                                                     data-opd-id="<?= $opd['opd_id'] ?>"
                                                                     onclick="selectUnit(this)">
                                                                    <span class="unit-name">
                                                                        <i class="material-icons align-middle me-1" style="font-size: 0.9rem;">description</i>
                                                                        <?= htmlspecialchars($up['nama_unit']) ?>
                                                                    </span>
                                                                    <span class="unit-type">UP</span>
                                                                </div>
                                                            </li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                </li>
                                            <?php endif; ?>
                                        </ul>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Kolom Kanan - Form Area -->
                <div class="explorer-right">
                    <!-- Welcome Panel (Default) -->
                    <div id="welcome-panel" class="form-panel active">
                        <div class="text-center py-5">
                            <i class="material-icons mb-4" style="font-size: 4rem; color: #6c757d;">folder_open</i>
                            <h4 class="text-muted">Pilih Unit untuk Melihat Data</h4>
                            <p class="text-muted">
                                Klik pada nama Unit Kearsipan (UK) atau Unit Pengolah (UP) di panel sebelah kiri 
                                untuk melihat data umumnya.
                            </p>
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <div class="card border-primary">
                                        <div class="card-body text-center">
                                            <i class="material-icons text-primary mb-2" style="font-size: 2rem;">folder_special</i>
                                            <h6>Unit Kearsipan</h6>
                                            <small class="text-muted">Data arsip dan kearsipan</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card border-info">
                                        <div class="card-body text-center">
                                            <i class="material-icons text-info mb-2" style="font-size: 2rem;">assignment</i>
                                            <h6>Unit Pengolah</h6>
                                            <small class="text-muted">Data pengolahan dokumen</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Dynamic Form Header -->
                    <div id="dynamic-form-header" class="form-header" style="display: none;">
                        <h4>
                            <i class="material-icons align-middle" id="dynamic-form-icon">description</i>
                            <span id="dynamic-form-name">Form Data</span>
                        </h4>
                        <div class="breadcrumb-nav" id="dynamic-form-breadcrumb">Loading...</div>
                    </div>

                    <!-- Loading State -->
                    <div id="dynamic-loading-state" style="display: none;">
                        <div class="text-center py-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2 text-muted">Memuat data...</p>
                        </div>
                    </div>

                    <!-- Dynamic Form Container -->
                    <div id="dynamic-form-container" style="display: none;">
                        <!-- Form UK Content akan diisi dinamis -->
                        <div id="form-uk-content" style="display: none;">
                            <!-- UK Form will be loaded here -->
                        </div>
                        
                        <!-- Form UP Content akan diisi dinamis -->
                        <div id="form-up-content" style="display: none;">
                            <!-- UP Form will be loaded here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Disable all form elements to ensure readonly
    const readonlyElements = document.querySelectorAll('.form-control-readonly');
    readonlyElements.forEach(function(element) {
        element.setAttribute('readonly', true);
        element.setAttribute('tabindex', '-1');
        
        // Prevent keyboard interaction
        element.addEventListener('keydown', function(e) {
            e.preventDefault();
            return false;
        });
        
        // Prevent mouse selection
        element.addEventListener('selectstart', function(e) {
            e.preventDefault();
            return false;
        });
    });
    
    // Add visual feedback for readonly state
    readonlyElements.forEach(function(element) {
        element.addEventListener('focus', function() {
            this.blur(); // Remove focus immediately
        });
    });
    
    console.log('Auditor Data Umum page loaded - Read-only mode active');
});

/**
 * SIMFONI Data Umum TreeView - JavaScript
 */

console.log('🌲 SIMFONI Data Umum TreeView initializing...');

// Global variables untuk unit yang dipilih
let selectedUnit = {
    dataId: null,
    type: null, // 'uk' atau 'up'
    name: null,
    opdId: null
};

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        initSimpleTreeView();
        addTreeViewControls();
        console.log('✅ Data Umum TreeView ready');
    }, 150);
});

/**
 * Initialize simple TreeView functionality
 */
function initSimpleTreeView() {
    var toggler = document.getElementsByClassName("caret");
    
    for (var i = 0; i < toggler.length; i++) {
        toggler[i].addEventListener("click", function(e) {
            this.classList.toggle("caret-down");
            var parent = this.parentElement;
            var nested = parent.querySelector(".nested");
            if (nested) {
                nested.classList.toggle("active");
            }
        });
    }
    
    console.log('🌲 Data Umum TreeView initialized with ' + toggler.length + ' nodes');
}

/**
 * Add TreeView control buttons
 */
function addTreeViewControls() {
    const controlsContainer = document.getElementById('treeview-controls');
    if (!controlsContainer) return;
    
    const nodeCount = document.querySelectorAll('.caret').length;
    if (nodeCount === 0) return;
    
    controlsContainer.innerHTML = `
        <div class="btn-group btn-group-sm" role="group">
            <button type="button" class="btn btn-outline-primary" onclick="expandAll()" title="Expand All">
                <i class="material-icons" style="font-size: 1rem;">expand_more</i>
            </button>
            <button type="button" class="btn btn-outline-secondary" onclick="collapseAll()" title="Collapse All">
                <i class="material-icons" style="font-size: 1rem;">expand_less</i>
            </button>
        </div>
    `;
    
    console.log(`🎛️ TreeView controls added for ${nodeCount} nodes`);
}

/**
 * Expand all TreeView nodes
 */
function expandAll() {
    const carets = document.querySelectorAll('.caret');
    const nesteds = document.querySelectorAll('.nested');
    
    carets.forEach(caret => {
        caret.classList.add('caret-down');
    });
    
    nesteds.forEach(nested => {
        nested.classList.add('active');
    });
    
    showNotification(`Expanded ${carets.length} items`, 'success');
    console.log(`📂 Expanded ${carets.length} nodes`);
}

/**
 * Collapse all TreeView nodes
 */
function collapseAll() {
    const carets = document.querySelectorAll('.caret');
    const nesteds = document.querySelectorAll('.nested');
    
    carets.forEach(caret => {
        caret.classList.remove('caret-down');
    });
    
    nesteds.forEach(nested => {
        nested.classList.remove('active');
    });
    
    showNotification(`Collapsed ${carets.length} items`, 'warning');
    console.log(`📁 Collapsed ${carets.length} nodes`);
}

/**
 * Select unit dan load data yang sesuai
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
        dataId: element.getAttribute('data-data-id'),
        type: element.getAttribute('data-unit-type'),
        name: element.getAttribute('data-unit-name'),
        opdId: element.getAttribute('data-opd-id')
    };
    
    // Hide welcome panel
    document.getElementById('welcome-panel').classList.remove('active');
    
    // Show loading
    showDynamicLoading();
    
    // Load data untuk unit yang dipilih
    if (selectedUnit.type === 'uk') {
        loadUKData(selectedUnit.dataId);
    } else if (selectedUnit.type === 'up') {
        loadUPData(selectedUnit.dataId);
    }
    
    console.log('Unit selected:', selectedUnit);
}

/**
 * Show welcome panel
 */
function showWelcomePanel() {
    // Hide dynamic form
    hideDynamicLoading();
    
    // Show welcome panel
    document.getElementById('welcome-panel').classList.add('active');
    
    // Clear selection
    document.querySelectorAll('.unit-item-row').forEach(row => {
        row.classList.remove('selected');
    });
    
    selectedUnit = { dataId: null, type: null, name: null, opdId: null };
}

/**
 * Show dynamic loading state
 */
function showDynamicLoading() {
    // Show loading state
    document.getElementById('dynamic-loading-state').style.display = 'block';
    document.getElementById('dynamic-form-header').style.display = 'none';
    document.getElementById('dynamic-form-container').style.display = 'none';
}

/**
 * Hide dynamic loading and show form
 */
function hideDynamicLoading() {
    document.getElementById('dynamic-loading-state').style.display = 'none';
    document.getElementById('dynamic-form-header').style.display = 'block';
    document.getElementById('dynamic-form-container').style.display = 'block';
}

/**
 * Load UK data from database via AJAX
 */
function loadUKData(dataId) {
    const url = `index.php?page=a1p9sd8e&action=load_uk_data&data_id=${dataId}`;
    
    console.log(`🔄 Loading UK data for data_id ${dataId}`);
    console.log(`📡 AJAX URL: ${url}`);
    
    fetch(url)
    .then(response => {
        console.log(`📡 Response status: ${response.status}`);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.text();
    })
    .then(text => {
        console.log(`📡 Raw response: ${text}`);
        try {
            const result = JSON.parse(text);
            hideDynamicLoading();
            
            // Update form header
            document.getElementById('dynamic-form-icon').textContent = 'folder_special';
            document.getElementById('dynamic-form-name').textContent = 'Data Umum Unit Kearsipan';
            document.getElementById('dynamic-form-breadcrumb').textContent = `${selectedUnit.name} - Data Umum UK`;
            
            if (result.success && result.data) {
                populateUKForm(result.data);
                showNotification('Data UK berhasil dimuat', 'success');
                console.log('✅ UK data loaded successfully');
            } else {
                showUKEmptyForm();
                showNotification(result.message || 'Data UK tidak ditemukan', 'warning');
                console.log('⚠️ UK data not found:', result.message);
            }
            
            // Show UK form
            document.querySelectorAll('#dynamic-form-container > div').forEach(div => {
                div.style.display = 'none';
            });
            document.getElementById('form-uk-content').style.display = 'block';
            
        } catch (parseError) {
            console.error('❌ JSON parse error:', parseError);
            console.error('❌ Response text:', text);
            hideDynamicLoading();
            showNotification('Error parsing server response', 'danger');
        }
    })
    .catch(error => {
        console.error('❌ Network error:', error);
        hideDynamicLoading();
        showNotification('Gagal memuat data UK: ' + error.message, 'danger');
    });
}

/**
 * Load UP data from database via AJAX
 */
function loadUPData(dataId) {
    const url = `index.php?page=a1p9sd8e&action=load_up_data&data_id=${dataId}`;
    
    console.log(`🔄 Loading UP data for data_id ${dataId}`);
    console.log(`📡 AJAX URL: ${url}`);
    
    fetch(url)
    .then(response => {
        console.log(`📡 Response status: ${response.status}`);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.text();
    })
    .then(text => {
        console.log(`📡 Raw response: ${text}`);
        try {
            const result = JSON.parse(text);
            hideDynamicLoading();
            
            // Update form header
            document.getElementById('dynamic-form-icon').textContent = 'assignment';
            document.getElementById('dynamic-form-name').textContent = 'Data Umum Unit Pengolah';
            document.getElementById('dynamic-form-breadcrumb').textContent = `${selectedUnit.name} - Data Umum UP`;
            
            if (result.success && result.data) {
                populateUPForm(result.data);
                showNotification('Data UP berhasil dimuat', 'success');
                console.log('✅ UP data loaded successfully');
            } else {
                showUPEmptyForm();
                showNotification(result.message || 'Data UP tidak ditemukan', 'warning');
                console.log('⚠️ UP data not found:', result.message);
            }
            
            // Show UP form
            document.querySelectorAll('#dynamic-form-container > div').forEach(div => {
                div.style.display = 'none';
            });
            document.getElementById('form-up-content').style.display = 'block';
            
        } catch (parseError) {
            console.error('❌ JSON parse error:', parseError);
            console.error('❌ Response text:', text);
            hideDynamicLoading();
            showNotification('Error parsing server response', 'danger');
        }
    })
    .catch(error => {
        console.error('❌ Network error:', error);
        hideDynamicLoading();
        showNotification('Gagal memuat data UP: ' + error.message, 'danger');
    });
}

/**
 * Populate UK form with data
 */
function populateUKForm(data) {
    const ukFormHTML = `
        <div class="card data-card">
            <div class="card-body">
                <!-- Informasi Unit -->
                <div class="mb-4">
                    <h5 class="section-title">
                        <i class="material-icons align-middle me-2" style="font-size: 1.2rem;">business</i>
                        Informasi Unit
                    </h5>
                    <table class="table">
                        <tbody>
                            <tr>
                                <td>Nama Unit Kearsipan</td>
                                <td>
                                    <input type="text" class="form-control form-control-readonly" 
                                           value="${data.nama_unit || '-'}" readonly tabindex="-1">
                                </td>
                            </tr>
                            <tr>
                                <td>Alamat Unit</td>
                                <td>
                                    <textarea class="form-control form-control-readonly" rows="2" 
                                              readonly tabindex="-1">${data.alamat_unit || '-'}</textarea>
                                </td>
                            </tr>
                            <tr>
                                <td>Penanggung Jawab</td>
                                <td>
                                    <input type="text" class="form-control form-control-readonly" 
                                           value="${data.nama_penanggung_jawab || '-'}" readonly tabindex="-1">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Data SDM -->
                <div class="mb-4">
                    <h5 class="section-title">
                        <i class="material-icons align-middle me-2" style="font-size: 1.2rem;">groups</i>
                        Data Sumber Daya Manusia
                    </h5>
                    <table class="table">
                        <tbody>
                            <tr>
                                <td>Jumlah Arsiparis</td>
                                <td>
                                    <input type="text" class="form-control form-control-readonly" 
                                           value="${data.jumlah_arsiparis || 0} orang" readonly tabindex="-1">
                                </td>
                            </tr>
                            <tr>
                                <td>Jumlah Pengelola Arsip</td>
                                <td>
                                    <input type="text" class="form-control form-control-readonly" 
                                           value="${data.jumlah_pengelola_arsip || 0} orang" readonly tabindex="-1">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Data Arsip -->
                <div class="mb-4">
                    <h5 class="section-title">
                        <i class="material-icons align-middle me-2" style="font-size: 1.2rem;">archive</i>
                        Data Arsip
                    </h5>
                    <table class="table">
                        <tbody>
                            <tr>
                                <td>Volume Arsip Inaktif</td>
                                <td>
                                    <input type="text" class="form-control form-control-readonly" 
                                           value="${data.volume_arsip_inaktif || 0} berkas" readonly tabindex="-1">
                                </td>
                            </tr>
                            <tr>
                                <td>Jumlah Arsip Inaktif Terdaftar</td>
                                <td>
                                    <input type="text" class="form-control form-control-readonly" 
                                           value="${data.jumlah_arsip_inaktif_terdaftar || 0} berkas" readonly tabindex="-1">
                                </td>
                            </tr>
                            <tr>
                                <td>Jumlah Pengguna Arsip</td>
                                <td>
                                    <input type="text" class="form-control form-control-readonly" 
                                           value="${data.jumlah_pengguna_arsip || 0} orang" readonly tabindex="-1">
                                </td>
                            </tr>
                            <tr>
                                <td>Tahun Arsip Inaktif Tertua</td>
                                <td>
                                    <input type="text" class="form-control form-control-readonly" 
                                           value="${data.tahun_arsip_inaktif_tertua || '-'}" readonly tabindex="-1">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Kontak -->
                <div class="mb-4">
                    <h5 class="section-title">
                        <i class="material-icons align-middle me-2" style="font-size: 1.2rem;">contact_phone</i>
                        Kontak
                    </h5>
                    <table class="table">
                        <tbody>
                            <tr>
                                <td>Nama Narahubung</td>
                                <td>
                                    <input type="text" class="form-control form-control-readonly" 
                                           value="${data.nama_narahubung || '-'}" readonly tabindex="-1">
                                </td>
                            </tr>
                            <tr>
                                <td>Nomor HP</td>
                                <td>
                                    <input type="text" class="form-control form-control-readonly" 
                                           value="${data.nomor_hp || '-'}" readonly tabindex="-1">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Informasi Tambahan -->
                <div class="mb-4">
                    <h5 class="section-title">
                        <i class="material-icons align-middle me-2" style="font-size: 1.2rem;">info</i>
                        Informasi Tambahan
                    </h5>
                    <table class="table">
                        <tbody>
                            <tr>
                                <td>Arsip Permanen</td>
                                <td>
                                    <textarea class="form-control form-control-readonly" rows="3" 
                                              readonly tabindex="-1">${data.arsip_permanen || '-'}</textarea>
                                </td>
                            </tr>
                            <tr>
                                <td>Arsip Non Teks</td>
                                <td>
                                    <textarea class="form-control form-control-readonly" rows="3" 
                                              readonly tabindex="-1">${data.arsip_non_teks || '-'}</textarea>
                                </td>
                            </tr>
                            <tr>
                                <td>Kebijakan Pemda</td>
                                <td>
                                    <textarea class="form-control form-control-readonly" rows="3" 
                                              readonly tabindex="-1">${data.kebijakan_pemda || '-'}</textarea>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Info Footer -->
                <div class="alert alert-light border">
                    <div class="d-flex align-items-center">
                        <i class="material-icons text-info me-2">info_outline</i>
                        <div>
                            <strong>Informasi:</strong> Data ini dalam mode read-only untuk auditor. 
                            Untuk melakukan perubahan, hubungi PJ UK atau Administrator.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('form-uk-content').innerHTML = ukFormHTML;
    
    // Apply readonly protection to new elements
    applyReadonlyProtection();
}

/**
 * Show empty UK form
 */
function showUKEmptyForm() {
    const emptyFormHTML = `
        <div class="no-data-message">
            <i class="material-icons mb-3" style="font-size: 3rem; opacity: 0.5;">folder_open</i>
            <h4>Belum Ada Data</h4>
            <p class="mb-0">
                Data umum unit kearsipan untuk <strong>${selectedUnit.name}</strong> 
                tahun <strong><?= htmlspecialchars($namaTahun) ?></strong> belum tersedia.
            </p>
            <small class="text-muted mt-2 d-block">
                Data akan muncul setelah PJ UK atau Admin menginput informasi unit kearsipan.
            </small>
        </div>
    `;
    
    document.getElementById('form-uk-content').innerHTML = emptyFormHTML;
}

/**
 * Populate UP form with data
 */
function populateUPForm(data) {
    const upFormHTML = `
        <div class="card data-card">
            <div class="card-body">
                <!-- Informasi Unit -->
                <div class="mb-4">
                    <h5 class="section-title">
                        <i class="material-icons align-middle me-2" style="font-size: 1.2rem;">business</i>
                        Informasi Unit
                    </h5>
                    <table class="table">
                        <tbody>
                            <tr>
                                <td>Nama Unit Pengolah</td>
                                <td>
                                    <input type="text" class="form-control form-control-readonly" 
                                           value="${data.nama_unit || '-'}" readonly tabindex="-1">
                                </td>
                            </tr>
                            <tr>
                                <td>Alamat Unit</td>
                                <td>
                                    <textarea class="form-control form-control-readonly" rows="2" 
                                              readonly tabindex="-1">${data.alamat_unit || '-'}</textarea>
                                </td>
                            </tr>
                            <tr>
                                <td>Penanggung Jawab</td>
                                <td>
                                    <input type="text" class="form-control form-control-readonly" 
                                           value="${data.nama_penanggung_jawab || '-'}" readonly tabindex="-1">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Info Footer -->
                <div class="alert alert-light border">
                    <div class="d-flex align-items-center">
                        <i class="material-icons text-info me-2">info_outline</i>
                        <div>
                            <strong>Informasi:</strong> Data ini dalam mode read-only untuk auditor. 
                            Untuk melakukan perubahan, hubungi PJ UP atau Administrator.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('form-up-content').innerHTML = upFormHTML;
    
    // Apply readonly protection to new elements
    applyReadonlyProtection();
}

/**
 * Show empty UP form
 */
function showUPEmptyForm() {
    const emptyFormHTML = `
        <div class="no-data-message">
            <i class="material-icons mb-3" style="font-size: 3rem; opacity: 0.5;">assignment_late</i>
            <h4>Belum Ada Data</h4>
            <p class="mb-0">
                Data umum unit pengolah untuk <strong>${selectedUnit.name}</strong> 
                tahun <strong><?= htmlspecialchars($namaTahun) ?></strong> belum tersedia.
            </p>
            <small class="text-muted mt-2 d-block">
                Data akan muncul setelah PJ UP atau Admin menginput informasi unit pengolah.
            </small>
        </div>
    `;
    
    document.getElementById('form-up-content').innerHTML = emptyFormHTML;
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
        'success': 'check_circle',
        'danger': 'warning',
        'warning': 'warning',
        'info': 'info'
    };
    
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                <i class="material-icons align-middle me-2" style="font-size: 1rem;">${iconMap[type]}</i>
                ${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;
    
    toastContainer.appendChild(toast);
    
    // Auto remove after duration
    setTimeout(() => {
        if (toast.parentNode) {
            toast.remove();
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
 * Apply readonly protection to dynamically loaded form elements
 */
function applyReadonlyProtection() {
    const readonlyElements = document.querySelectorAll('.form-control-readonly');
    readonlyElements.forEach(function(element) {
        element.setAttribute('readonly', true);
        element.setAttribute('tabindex', '-1');
        
        // Prevent keyboard interaction
        element.removeEventListener('keydown', preventKeydown); // Remove existing listener
        element.addEventListener('keydown', preventKeydown);
        
        // Prevent mouse selection
        element.removeEventListener('selectstart', preventSelect); // Remove existing listener
        element.addEventListener('selectstart', preventSelect);
        
        // Remove focus immediately
        element.removeEventListener('focus', removeFocus); // Remove existing listener
        element.addEventListener('focus', removeFocus);
    });
}

function preventKeydown(e) {
    e.preventDefault();
    return false;
}

function preventSelect(e) {
    e.preventDefault();
    return false;
}

function removeFocus() {
    this.blur();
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

// Legacy compatibility functions
function toggleDebugInfo() {
    var debugDiv = document.getElementById("debug-session-info");
    if (debugDiv) {
        debugDiv.style.display = debugDiv.style.display === "none" ? "block" : "none";
    }
}

console.log('🚀 SIMFONI Data Umum TreeView JavaScript loaded');
</script>
