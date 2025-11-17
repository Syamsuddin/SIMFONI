<?php
// SIMFONI TreeView - Clean Implementation with Real Data
session_start();
require_once('../../lib/config.php');
require_once('../../lib/auth.php');

// Simple authentication
$auth = new AuthSystem($pdo);
if (!isset($_SESSION['user_id']) || !$auth->isLoggedIn($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Get user context
if (!isset($_SESSION['user_context'])) {
    $userContext = $auth->getUserContext($_SESSION['user_id']);
    $_SESSION['user_context'] = $userContext;
}
$userContext = $_SESSION['user_context'];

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

$user_id = $userContext['user_id'];

// Load actual OPD structure based on auditor assignments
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
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMFONI - Evaluasi Mandiri</title>
    
    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        /* ========== CSS VARIABLES ========== */
        :root {
            /* Color Palette */
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --blue-gradient: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            --purple-gradient: linear-gradient(135deg, #6f42c1 0%, #5a32a3 100%);
            
            /* Colors */
            --white: #ffffff;
            --light-gray: #f8f9fa;
            --border-gray: #dee2e6;
            --shadow: rgba(0, 0, 0, 0.1);
            
            /* Spacing */
            --border-radius: 12px;
            --border-radius-sm: 8px;
            --spacing-xs: 8px;
            --spacing-sm: 10px;
            --spacing-md: 15px;
            --spacing-lg: 20px;
            --spacing-xl: 24px;
            
            /* Transitions */
            --transition: all 0.3s ease;
            --transition-fast: all 0.15s ease;
        }

        /* ========== LAYOUT COMPONENTS ========== */
        .treeview-container {
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: 0 4px 20px var(--shadow);
            overflow: hidden;
            transition: var(--transition);
        }

        .treeview-container:hover {
            box-shadow: 0 6px 30px var(--shadow);
        }

        /* ========== HEADER SECTION ========== */
        .treeview-header {
            background: var(--primary-gradient);
            color: var(--white);
            padding: var(--spacing-xl);
            position: relative;
            overflow: hidden;
        }

        .treeview-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            pointer-events: none;
        }

        .treeview-header h4 {
            margin-bottom: var(--spacing-sm);
            font-weight: 600;
            position: relative;
            z-index: 2;
        }

        .treeview-header p {
            position: relative;
            z-index: 2;
            opacity: 0.9;
        }

        /* Stats Cards */
        .stats-card {
            background: rgba(255, 255, 255, 0.15);
            border-radius: var(--border-radius-sm);
            padding: var(--spacing-md);
            transition: var(--transition-fast);
            backdrop-filter: blur(10px);
        }

        .stats-card:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px);
        }

        /* ========== CONTROLS SECTION ========== */
        .treeview-controls {
            background: var(--light-gray);
            border-bottom: 1px solid var(--border-gray);
            padding: var(--spacing-sm) var(--spacing-md);
        }

        .control-btn {
            border-radius: var(--border-radius-sm);
            font-size: 0.875rem;
            font-weight: 500;
            transition: var(--transition-fast);
        }

        .control-btn:hover {
            transform: translateY(-1px);
        }

        /* ========== TREE STRUCTURE ========== */
        .opd-card {
            border: none;
            margin-bottom: var(--spacing-xs);
            border-radius: var(--border-radius-sm);
            overflow: hidden;
            transition: var(--transition);
        }

        .opd-card:hover {
            transform: translateX(2px);
            box-shadow: 0 2px 10px var(--shadow);
        }

        /* OPD Headers */
        .opd-header {
            background: var(--blue-gradient);
            border: none;
            position: relative;
            overflow: hidden;
        }

        .opd-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }

        .opd-header:hover::before {
            left: 100%;
        }

        .opd-header .btn {
            position: relative;
            z-index: 2;
            font-weight: 600;
        }

        /* Unit Categories */
        .unit-category {
            background: var(--purple-gradient);
            color: var(--white);
            position: relative;
            transition: var(--transition-fast);
        }

        .unit-category:hover {
            background: linear-gradient(135deg, #8B5CF6 0%, #7C3AED 100%);
        }

        .unit-category .btn {
            font-weight: 500;
            font-size: 0.9rem;
        }

        /* Unit Items */
        .unit-item {
            background: var(--light-gray);
            border-bottom: 1px solid var(--border-gray);
            margin-left: var(--spacing-lg);
            padding: var(--spacing-sm) var(--spacing-md);
            transition: var(--transition-fast);
            position: relative;
        }

        .unit-item:hover {
            background: #e9ecef;
            padding-left: calc(var(--spacing-md) + 4px);
        }

        .unit-item:last-child {
            border-bottom: none;
        }

        .unit-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            width: 3px;
            height: 100%;
            background: var(--blue-gradient);
            transform: scaleY(0);
            transition: var(--transition-fast);
            transform-origin: bottom;
        }

        .unit-item:hover::before {
            transform: scaleY(1);
        }

        /* ========== ICONS & ANIMATIONS ========== */
        .chevron-icon {
            transition: var(--transition);
        }

        .collapsed .chevron-icon {
            transform: rotate(-90deg);
        }

        /* Collapse animations */
        .collapse {
            transition: height 0.35s ease;
        }

        /* ========== RESPONSIVE DESIGN ========== */
        @media (max-width: 768px) {
            .treeview-header {
                padding: var(--spacing-md);
            }
            
            .unit-item {
                margin-left: var(--spacing-sm);
                font-size: 0.9rem;
            }
            
            .stats-card {
                margin-bottom: var(--spacing-sm);
            }
        }

        /* ========== UTILITY CLASSES ========== */
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.7; }
            100% { opacity: 1; }
        }
    </style>
</head>
<body class="bg-light">
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-12 col-xl-10">
                <div class="treeview-container fade-in">
                    <!-- Header -->
                    <div class="treeview-header">
                        <h4><i class="bi bi-diagram-3 me-2"></i>Struktur OPD Penugasan Audit</h4>
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <p class="mb-1">Auditor: <strong><?= htmlspecialchars($userContext['nama_lengkap'] ?? 'Unknown') ?></strong></p>
                                <p class="mb-0 opacity-75">
                                    <i class="bi bi-calendar me-1"></i>
                                    Tahun Audit: 
                                    <?php
                                    try {
                                        $stmt = $pdo->prepare("SELECT nama_tahun FROM tahun WHERE id = ?");
                                        $stmt->execute([$tahun_id]);
                                        $tahun = $stmt->fetch(PDO::FETCH_ASSOC);
                                        echo htmlspecialchars($tahun ? $tahun['nama_tahun'] : 'Tidak Diketahui');
                                    } catch (Exception $e) {
                                        echo 'Error';
                                    }
                                    ?>
                                </p>
                            </div>
                            <div class="col-md-4 text-end">
                                <?php if (empty($opdStructure)): ?>
                                    <span class="badge bg-warning fs-6 px-3 py-2">
                                        <i class="bi bi-exclamation-triangle me-1"></i>
                                        Belum Ada Penugasan
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-success fs-6 px-3 py-2">
                                        <i class="bi bi-check-circle me-1"></i>
                                        <?= count($opdStructure) ?> OPD Ditugaskan
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Stats -->
                        <div class="row text-center mt-3">
                            <div class="col-4">
                                <div class="stats-card">
                                    <div class="h3 mb-0"><?= count($opdStructure) ?></div>
                                    <small>OPD Ditugaskan</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="stats-card">
                                    <div class="h3 mb-0"><?= array_sum(array_column($opdStructure, 'total_uk')) ?></div>
                                    <small>Total Unit Kearsipan</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="stats-card">
                                    <div class="h3 mb-0"><?= array_sum(array_column($opdStructure, 'total_up')) ?></div>
                                    <small>Total Unit Pengolah</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Controls -->
                    <?php if (!empty($opdStructure)): ?>
                    <div class="treeview-controls" id="treeview-controls">
                        <!-- Controls will be added by JavaScript -->
                    </div>
                    <?php endif; ?>
                    
                    <!-- TreeView Content -->
                    <div class="p-3">
                        <div id="opdTreeview">
                            <?php if (empty($opdStructure)): ?>
                                <div class="text-center py-5">
                                    <i class="bi bi-clipboard-x" style="font-size: 4rem; color: #6c757d;"></i>
                                    <h4 class="mt-3 text-muted">Belum Ada Penugasan OPD</h4>
                                    <p class="text-muted mb-4">
                                        Anda belum ditugaskan untuk melakukan audit pada OPD manapun.<br>
                                        Silakan hubungi administrator untuk mendapatkan penugasan audit.
                                    </p>
                                    <div class="alert alert-info border-0 d-inline-block">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-info-circle me-2"></i>
                                            <div>
                                                <strong>Catatan:</strong> Penugasan audit dilakukan berdasarkan tahun anggaran yang sedang aktif.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <?php foreach ($opdStructure as $index => $opd): ?>
                                    <div class="card opd-card">
                                        <div class="card-header opd-header text-white">
                                            <h6 class="mb-0">
                                                <button class="btn btn-link text-white text-decoration-none p-0 w-100 text-start" 
                                                        type="button" data-bs-toggle="collapse" data-bs-target="#opd-<?= $opd['opd_id'] ?>">
                                                    <i class="bi bi-building me-2"></i><?= ($index + 1) ?>. <?= htmlspecialchars($opd['nama_opd']) ?>
                                                    <?php if (!empty($opd['singkatan'])): ?>
                                                        <span class="badge bg-light text-dark ms-2"><?= htmlspecialchars($opd['singkatan']) ?></span>
                                                    <?php endif; ?>
                                                    <i class="bi bi-chevron-down chevron-icon float-end"></i>
                                                </button>
                                            </h6>
                                        </div>
                                        <div id="opd-<?= $opd['opd_id'] ?>" class="collapse">
                                            <div class="card-body p-0">
                                                <!-- Unit Kearsipan -->
                                                <?php if (!empty($opd['unit_kearsipan'])): ?>
                                                    <div class="unit-category p-2">
                                                        <button class="btn btn-link text-white text-decoration-none p-0 w-100 text-start" 
                                                                type="button" data-bs-toggle="collapse" data-bs-target="#uk-<?= $opd['opd_id'] ?>">
                                                            <i class="bi bi-folder me-2"></i>Unit Kearsipan (<?= $opd['total_uk'] ?> unit)
                                                            <i class="bi bi-chevron-down chevron-icon float-end"></i>
                                                        </button>
                                                    </div>
                                                    <div id="uk-<?= $opd['opd_id'] ?>" class="collapse">
                                                        <?php foreach ($opd['unit_kearsipan'] as $uk): ?>
                                                            <div class="unit-item">
                                                                <i class="bi bi-file-earmark me-2"></i><?= htmlspecialchars($uk['nama_unit']) ?>
                                                            </div>
                                                        <?php endforeach; ?>
                                                    </div>
                                                <?php else: ?>
                                                    <div class="unit-category p-2 opacity-50">
                                                        <div class="d-flex align-items-center">
                                                            <i class="bi bi-folder me-2"></i>
                                                            <span>Unit Kearsipan (0 unit)</span>
                                                            <small class="text-light ms-2">- Belum ada data</small>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>
                                                
                                                <!-- Unit Pengolah -->
                                                <?php if (!empty($opd['unit_pengolah'])): ?>
                                                    <div class="unit-category p-2">
                                                        <button class="btn btn-link text-white text-decoration-none p-0 w-100 text-start" 
                                                                type="button" data-bs-toggle="collapse" data-bs-target="#up-<?= $opd['opd_id'] ?>">
                                                            <i class="bi bi-bar-chart me-2"></i>Unit Pengolah (<?= $opd['total_up'] ?> unit)
                                                            <i class="bi bi-chevron-down chevron-icon float-end"></i>
                                                        </button>
                                                    </div>
                                                    <div id="up-<?= $opd['opd_id'] ?>" class="collapse">
                                                        <?php foreach ($opd['unit_pengolah'] as $up): ?>
                                                            <div class="unit-item">
                                                                <i class="bi bi-clipboard-data me-2"></i><?= htmlspecialchars($up['nama_unit']) ?>
                                                            </div>
                                                        <?php endforeach; ?>
                                                    </div>
                                                <?php else: ?>
                                                    <div class="unit-category p-2 opacity-50">
                                                        <div class="d-flex align-items-center">
                                                            <i class="bi bi-bar-chart me-2"></i>
                                                            <span>Unit Pengolah (0 unit)</span>
                                                            <small class="text-light ms-2">- Belum ada data</small>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    /**
     * SIMFONI TreeView - Simple & Clean JavaScript
     * Focused on core functionality only
     */
    
    console.log('🌲 SIMFONI TreeView initializing...');
    
    // Initialize when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        initTreeView();
        addTreeViewControls();
        addAnimations();
        
        console.log('✅ TreeView ready');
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
    </script>
</body>
</html>
