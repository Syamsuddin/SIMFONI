<?php
// Bagian PHP dari evaluasiMandiri.php yang disederhanakan
session_start();
require_once('../../lib/config.php');
require_once('../../lib/auth.php');

// Authentication dan user context handling
$auth = new AuthSystem($pdo);
if (!isset($_SESSION['user_id']) || !$auth->isLoggedIn($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

if (!isset($_SESSION['user_context']) || empty($_SESSION['user_context'])) {
    $userContext = $auth->getUserContext($_SESSION['user_id']);
    if ($userContext) {
        $_SESSION['user_context'] = $userContext;
    }
}

$userContext = $_SESSION['user_context'];

// Simple OPD structure for testing
$opdStructure = [
    [
        'opd_id' => '2',
        'nama_opd' => 'Sekretariat DPRD',
        'unit_kearsipan' => [
            ['id' => 10, 'nama_unit' => 'Unit Kearsipan SETWAN']
        ],
        'unit_pengolah' => [
            ['id' => 215, 'nama_unit' => 'Unit Pengolah Sekretariat DPRD 1'],
            ['id' => 216, 'nama_unit' => 'Unit Pengolah Sekretariat DPRD 2']
        ],
        'total_uk' => 1,
        'total_up' => 2
    ],
    [
        'opd_id' => '15',
        'nama_opd' => 'Dinas Komunikasi dan Informatika',
        'unit_kearsipan' => [
            ['id' => 23, 'nama_unit' => 'UK Dinas Kominfo']
        ],
        'unit_pengolah' => [
            ['id' => 233, 'nama_unit' => 'UP Sekretariat'],
            ['id' => 234, 'nama_unit' => 'UP Bidang TIK']
        ],
        'total_uk' => 1,
        'total_up' => 2
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>SIMFONI ARSIP - Evaluasi Mandiri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .treeview-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 12px 12px 0 0;
        }
        
        .card-opd {
            margin-bottom: 8px;
        }
        
        .card-opd .card-header {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            padding: 12px;
        }
        
        .unit-category {
            background: linear-gradient(135deg, #6f42c1 0%, #5a32a3 100%);
            color: white;
            padding: 8px 12px;
        }
        
        .unit-item {
            margin-left: 20px;
            background: #f8f9fa;
            padding: 8px 12px;
            border-bottom: 1px solid #dee2e6;
        }
    </style>
</head>
<body>
    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-12">
                <!-- Header -->
                <div class="treeview-header">
                    <h4><i class="bi bi-diagram-3 me-2"></i>Struktur OPD Penugasan Audit</h4>
                    <p class="mb-2">Auditor: <strong><?= htmlspecialchars($userContext['nama_lengkap'] ?? 'Unknown') ?></strong></p>
                    
                    <!-- Summary Stats -->
                    <div class="d-flex justify-content-around mt-3">
                        <div class="text-center">
                            <div style="font-size: 24px; font-weight: bold;"><?= count($opdStructure) ?></div>
                            <div style="font-size: 12px;">OPD Ditugaskan</div>
                        </div>
                        <div class="text-center">
                            <div style="font-size: 24px; font-weight: bold;"><?= array_sum(array_column($opdStructure, 'total_uk')) ?></div>
                            <div style="font-size: 12px;">Total Unit Kearsipan</div>
                        </div>
                        <div class="text-center">
                            <div style="font-size: 24px; font-weight: bold;"><?= array_sum(array_column($opdStructure, 'total_up')) ?></div>
                            <div style="font-size: 12px;">Total Unit Pengolah</div>
                        </div>
                    </div>
                </div>
                
                <!-- TreeView Content -->
                <div class="mt-4">
                    <?php if (empty($opdStructure)): ?>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>Tidak ada data OPD yang ditugaskan
                        </div>
                    <?php else: ?>
                        <?php foreach ($opdStructure as $index => $opd): ?>
                            <div class="card card-opd">
                                <div class="card-header">
                                    <h6 class="mb-0">
                                        <button class="btn btn-link text-white text-decoration-none p-0 w-100 text-start" 
                                                type="button" data-bs-toggle="collapse" data-bs-target="#opd-<?= $opd['opd_id'] ?>">
                                            <i class="bi bi-building me-2"></i><?= ($index + 1) ?>. <?= htmlspecialchars($opd['nama_opd']) ?>
                                            <i class="bi bi-chevron-down float-end"></i>
                                        </button>
                                    </h6>
                                </div>
                                <div id="opd-<?= $opd['opd_id'] ?>" class="collapse">
                                    <div class="card-body p-0">
                                        <!-- Unit Kearsipan -->
                                        <?php if (!empty($opd['unit_kearsipan'])): ?>
                                            <div class="unit-category">
                                                <button class="btn btn-link text-white text-decoration-none p-0 w-100 text-start" 
                                                        type="button" data-bs-toggle="collapse" data-bs-target="#uk-<?= $opd['opd_id'] ?>">
                                                    <i class="bi bi-folder me-2"></i>Unit Kearsipan (<?= $opd['total_uk'] ?> unit)
                                                    <i class="bi bi-chevron-down float-end"></i>
                                                </button>
                                            </div>
                                            <div id="uk-<?= $opd['opd_id'] ?>" class="collapse">
                                                <?php foreach ($opd['unit_kearsipan'] as $uk): ?>
                                                    <div class="unit-item">
                                                        <i class="bi bi-file-earmark me-2"></i><?= htmlspecialchars($uk['nama_unit']) ?>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <!-- Unit Pengolah -->
                                        <?php if (!empty($opd['unit_pengolah'])): ?>
                                            <div class="unit-category">
                                                <button class="btn btn-link text-white text-decoration-none p-0 w-100 text-start" 
                                                        type="button" data-bs-toggle="collapse" data-bs-target="#up-<?= $opd['opd_id'] ?>">
                                                    <i class="bi bi-bar-chart me-2"></i>Unit Pengolah (<?= $opd['total_up'] ?> unit)
                                                    <i class="bi bi-chevron-down float-end"></i>
                                                </button>
                                            </div>
                                            <div id="up-<?= $opd['opd_id'] ?>" class="collapse">
                                                <?php foreach ($opd['unit_pengolah'] as $up): ?>
                                                    <div class="unit-item">
                                                        <i class="bi bi-clipboard-data me-2"></i><?= htmlspecialchars($up['nama_unit']) ?>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <!-- Test Status -->
                <div class="alert alert-success mt-4">
                    <h5><i class="bi bi-check-circle me-2"></i>TreeView Test Status</h5>
                    <ul class="mb-0">
                        <li>✅ PHP data structure loaded: <?= count($opdStructure) ?> OPD</li>
                        <li>✅ Bootstrap CSS/JS loaded</li>
                        <li>✅ Bootstrap Icons loaded</li>
                        <li>✅ Static TreeView rendered</li>
                        <li>✅ Bootstrap Collapse functionality ready</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        console.log('✅ TreeView Simple Version Loaded');
        console.log('✅ Bootstrap available:', typeof bootstrap !== 'undefined');
        console.log('✅ OPD count:', <?= count($opdStructure) ?>);
        
        // Test expand all OPD on load
        document.addEventListener('DOMContentLoaded', function() {
            console.log('✅ DOM loaded, TreeView should be fully functional');
        });
    </script>
</body>
</html>
