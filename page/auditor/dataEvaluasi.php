<?php
/**
 * SIMFONI - dataEvaluasi.php (Auditor Module)
 * 
 * Auditor module - Data Evaluasi dengan Modular Architecture
 * Layout 2 kolom: Kiri TreeView, Kanan Form Dinamis
 * 
 * @filename    dataEvaluasi.php
 * @description Auditor module - Modular Data Evaluasi Interface
 * @author      Syams
 * @created     August 21, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     3.0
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
    $userContext = $auth->getCurrentUserContext();
    if (!$userContext) {
        header('Location: ../auth/login.php');
        exit;
    }
} else {
    $userContext = $_SESSION['user_context'];
}

// Ambil tahun aktif yang dipilih
$selected_year = isset($_SESSION['selected_year']) ? $_SESSION['selected_year'] : date('Y');

// Role-based access control
$allowedRoles = ['auditor', 'admin', 'super_admin'];
if (!in_array($userContext['role'], $allowedRoles)) {
    http_response_code(403);
    die("Access Denied: Insufficient permissions for role '{$userContext['role']}'");
}

// Get unit data for TreeView
try {
    $stmt = $pdo->prepare("
        SELECT DISTINCT 
            o.id as kode_opd,
            o.nama_opd,
            (SELECT COUNT(*) FROM data_umum_uk WHERE opd_id = o.id) as unit_count
        FROM opd o 
        ORDER BY o.nama_opd ASC
    ");
    $stmt->execute();
    $organizational_units = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Database error in dataEvaluasi.php: " . $e->getMessage());
    $organizational_units = [];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Evaluasi - SIMFONI</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Font Awesome (jika diperlukan) -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        /* Layout 2 Kolom */
        .data-evaluasi-container {
            height: calc(100vh - 200px);
            min-height: 600px;
        }
        
        .left-panel {
            background: #f8f9fa;
            border-right: 2px solid #dee2e6;
            overflow-y: auto;
            height: 100%;
        }
        
        .right-panel {
            background: #ffffff;
            overflow-y: auto;
            height: 100%;
        }
        
        /* TreeView Styling */
        .treeview {
            padding: 15px;
        }
        
        .treeview-item {
            cursor: pointer;
            padding: 8px 12px;
            margin: 2px 0;
            border-radius: 6px;
            transition: all 0.3s ease;
        }
        
        .treeview-item:hover {
            background-color: #e9ecef;
        }
        
        .treeview-item.selected {
            background-color: #0d6efd;
            color: white;
        }
        
        .treeview-item.selected:hover {
            background-color: #0b5ed7;
        }
        
        .treeview-item .bi {
            margin-right: 8px;
            width: 16px;
        }
        
        /* Form Dynamic Area */
        .form-area {
            padding: 20px;
        }
        
        .form-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .form-content {
            min-height: 400px;
        }
        
        .welcome-message {
            text-align: center;
            color: #6c757d;
            margin-top: 100px;
        }
        
        /* Loading States */
        .loading {
            text-align: center;
            padding: 40px;
            color: #6c757d;
        }
        
        .spinner-border-sm {
            width: 1rem;
            height: 1rem;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .data-evaluasi-container {
                height: auto;
                min-height: 500px;
            }
            
            .left-panel, .right-panel {
                height: auto;
                min-height: 300px;
            }
        }
    </style>
</head>

<body>
    <div class="container-fluid mt-3">
        <!-- Header -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="mb-0">
                            <i class="bi bi-clipboard-data me-2"></i>
                            Data Evaluasi
                        </h2>
                        <small class="text-muted">Tahun: <?= htmlspecialchars($selected_year) ?> | Role: <?= ucfirst(htmlspecialchars($userContext['role'])) ?></small>
                    </div>
                    <div>
                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="refreshData()">
                            <i class="bi bi-arrow-clockwise"></i> Refresh
                        </button>
                        <button type="button" class="btn btn-primary btn-sm" onclick="showHelp()">
                            <i class="bi bi-question-circle"></i> Bantuan
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Main Content - 2 Column Layout -->
        <div class="row data-evaluasi-container">
            <!-- Left Panel - TreeView -->
            <div class="col-md-4 col-lg-3 p-0">
                <div class="left-panel">
                    <div class="treeview">
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-building"></i> 
                            Daftar OPD
                            <small class="text-muted">(<?= count($organizational_units) ?> unit)</small>
                        </h6>
                        
                        <?php if (empty($organizational_units)): ?>
                            <div class="alert alert-warning alert-sm">
                                <i class="bi bi-exclamation-triangle"></i>
                                Tidak ada data OPD untuk tahun <?= htmlspecialchars($selected_year) ?>
                            </div>
                        <?php else: ?>
                            <div id="treeview-container">
                                <?php foreach ($organizational_units as $unit): ?>
                                    <div class="treeview-item" 
                                         data-kode-opd="<?= htmlspecialchars($unit['kode_opd']) ?>"
                                         data-nama-opd="<?= htmlspecialchars($unit['nama_opd']) ?>"
                                         onclick="selectOPD(this)">
                                        <i class="bi bi-building-fill"></i>
                                        <span class="opd-name"><?= htmlspecialchars($unit['nama_opd']) ?></span>
                                        <small class="badge bg-secondary ms-2"><?= $unit['unit_count'] ?> UK</small>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Sub-menu untuk form types -->
                        <div id="submenu-container" style="display: none;">
                            <hr>
                            <h6 class="fw-bold mb-2">
                                <i class="bi bi-list-check"></i> 
                                Jenis Evaluasi
                            </h6>
                            <div class="submenu-items">
                                <div class="treeview-item ms-3" onclick="loadForm('data_umum_uk')">
                                    <i class="bi bi-file-earmark-text"></i>
                                    Data Umum UK
                                </div>
                                <div class="treeview-item ms-3" onclick="loadForm('data_umum_up')">
                                    <i class="bi bi-file-earmark-text-fill"></i>
                                    Data Umum UP
                                </div>
                                <div class="treeview-item ms-3" onclick="loadForm('evaluasi_uk')">
                                    <i class="bi bi-clipboard-check"></i>
                                    Evaluasi UK
                                </div>
                                <div class="treeview-item ms-3" onclick="loadForm('evaluasi_up')">
                                    <i class="bi bi-clipboard-check-fill"></i>
                                    Evaluasi UP
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Panel - Dynamic Form -->
            <div class="col-md-8 col-lg-9 p-0">
                <div class="right-panel">
                    <div class="form-area">
                        <!-- Dynamic Form Header -->
                        <div id="form-header" class="form-header" style="display: none;">
                            <h5 class="mb-1" id="form-title">Form Title</h5>
                            <small id="form-subtitle">Form Subtitle</small>
                        </div>
                        
                        <!-- Dynamic Form Content -->
                        <div id="form-content" class="form-content">
                            <!-- Welcome Message -->
                            <div id="welcome-message" class="welcome-message">
                                <i class="bi bi-clipboard-data display-4 text-muted mb-3"></i>
                                <h4>Pilih OPD dan Jenis Evaluasi</h4>
                                <p class="text-muted">
                                    Silakan pilih Organisasi Perangkat Daerah (OPD) dari menu sebelah kiri,<br>
                                    kemudian pilih jenis evaluasi yang ingin dikelola.
                                </p>
                                <hr class="my-4">
                                <div class="row text-center">
                                    <div class="col-6 col-md-3">
                                        <div class="mb-3">
                                            <i class="bi bi-building display-6 text-primary"></i>
                                            <h6>OPD</h6>
                                            <small class="text-muted">Pilih Organisasi</small>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <div class="mb-3">
                                            <i class="bi bi-file-earmark-text display-6 text-info"></i>
                                            <h6>Data Umum</h6>
                                            <small class="text-muted">UK & UP</small>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <div class="mb-3">
                                            <i class="bi bi-clipboard-check display-6 text-success"></i>
                                            <h6>Evaluasi</h6>
                                            <small class="text-muted">UK & UP</small>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <div class="mb-3">
                                            <i class="bi bi-graph-up display-6 text-warning"></i>
                                            <h6>Laporan</h6>
                                            <small class="text-muted">Hasil Evaluasi</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Loading State -->
                            <div id="loading-state" class="loading" style="display: none;">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <p class="mt-3">Memuat form...</p>
                            </div>
                            
                            <!-- Dynamic Form Container -->
                            <div id="dynamic-form-container" style="display: none;">
                                <!-- Form akan dimuat secara dinamis di sini -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Global variables
        let selectedOPD = null;
        let selectedFormType = null;
        let currentYear = <?= json_encode($selected_year) ?>;
        
        // OPD Selection Handler
        function selectOPD(element) {
            // Remove previous selection
            document.querySelectorAll('.treeview-item').forEach(item => {
                item.classList.remove('selected');
            });
            
            // Add selection to clicked item
            element.classList.add('selected');
            
            // Store selected OPD data
            selectedOPD = {
                kode_opd: element.dataset.kodeOpd,
                nama_opd: element.dataset.namaOpd
            };
            
            // Show submenu
            document.getElementById('submenu-container').style.display = 'block';
            
            // Clear form content and hide welcome message
            document.getElementById('welcome-message').style.display = 'none';
            document.getElementById('form-header').style.display = 'none';
            document.getElementById('dynamic-form-container').style.display = 'none';
            
            console.log('Selected OPD:', selectedOPD);
        }
        
        // Form Type Selection Handler
        function loadForm(formType) {
            if (!selectedOPD) {
                alert('Silakan pilih OPD terlebih dahulu!');
                return;
            }
            
            // Remove previous submenu selection
            document.querySelectorAll('.submenu-items .treeview-item').forEach(item => {
                item.classList.remove('selected');
            });
            
            // Add selection to clicked submenu item
            event.target.classList.add('selected');
            
            selectedFormType = formType;
            
            // Show loading state
            showLoading();
            
            // Load form based on type
            console.log('Loading form:', formType, 'for OPD:', selectedOPD);
            
            // Simulate loading delay
            setTimeout(() => {
                loadDynamicForm(formType);
            }, 500);
        }
        
        // Show Loading State
        function showLoading() {
            document.getElementById('welcome-message').style.display = 'none';
            document.getElementById('form-header').style.display = 'none';
            document.getElementById('dynamic-form-container').style.display = 'none';
            document.getElementById('loading-state').style.display = 'block';
        }
        
        // Hide Loading State
        function hideLoading() {
            document.getElementById('loading-state').style.display = 'none';
        }
        
        // Load Dynamic Form
        function loadDynamicForm(formType) {
            const formTitles = {
                'data_umum_uk': 'Data Umum Unit Kearsipan',
                'data_umum_up': 'Data Umum Unit Pengolah',
                'evaluasi_uk': 'Evaluasi Unit Kearsipan',
                'evaluasi_up': 'Evaluasi Unit Pengolah'
            };
            
            // Update form header
            document.getElementById('form-title').textContent = formTitles[formType] || 'Form Evaluasi';
            document.getElementById('form-subtitle').textContent = `${selectedOPD.nama_opd} - Tahun ${currentYear}`;
            
            // Load form content via AJAX
            fetch(`forms/${formType}.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `kode_opd=${encodeURIComponent(selectedOPD.kode_opd)}&tahun=${encodeURIComponent(currentYear)}`
            })
            .then(response => response.text())
            .then(data => {
                hideLoading();
                
                // Show form header and container
                document.getElementById('form-header').style.display = 'block';
                document.getElementById('dynamic-form-container').style.display = 'block';
                
                // Load form content
                document.getElementById('dynamic-form-container').innerHTML = data;
                
                // Execute any inline scripts in the loaded content
                const scripts = document.getElementById('dynamic-form-container').querySelectorAll('script');
                scripts.forEach(script => {
                    const newScript = document.createElement('script');
                    if (script.src) {
                        newScript.src = script.src;
                    } else {
                        newScript.textContent = script.textContent;
                    }
                    document.body.appendChild(newScript);
                    script.remove();
                });
                
                console.log('Form loaded successfully:', formType);
            })
            .catch(error => {
                hideLoading();
                console.error('Error loading form:', error);
                
                document.getElementById('dynamic-form-container').innerHTML = `
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle"></i>
                        <strong>Error:</strong> Gagal memuat form ${formType}.
                        <br><small>Detail: ${error.message}</small>
                    </div>
                `;
                
                document.getElementById('form-header').style.display = 'block';
                document.getElementById('dynamic-form-container').style.display = 'block';
            });
        }
        
        // Utility Functions
        function refreshData() {
            location.reload();
        }
        
        function showHelp() {
            alert('Bantuan:\n\n1. Pilih OPD dari menu sebelah kiri\n2. Pilih jenis evaluasi yang ingin dikelola\n3. Isi form yang muncul\n4. Klik Simpan untuk menyimpan data');
        }
        
        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Data Evaluasi page loaded');
            console.log('Current year:', currentYear);
            console.log('Available OPDs:', <?= count($organizational_units) ?>);
        });
    </script>
</body>
</html>
