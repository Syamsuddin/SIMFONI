<?php
/**
 * SIMFONI - masterAuditor.php
 * 
 * Master data management - masterAuditor.
 * 
 * @filename    masterAuditor.php
 * @description Master data management - masterAuditor
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

require_once __DIR__ . '/../../lib/config.php';
require_once __DIR__ . '/../../lib/role_auth.php';

// Check authentication and permissions
$is_authenticated = false;
$user_context = null;
$auditors = [];
$opd_list = [];

if ($db !== null) {
    $auth = new RoleBasedAuth($db);
    if ($auth->isAuthenticated()) {
        $is_authenticated = true;
        $user_context = $auth->getCurrentUserContext();
        
        // Get all users with Auditor level ONLY (exclude admin and other levels)
        try {
            $sql = "SELECT u.id, u.username, u.nama_lengkap, u.status, 
                           u.created_at, u.updated_at, l.nama_level,
                           COUNT(DISTINCT uoa.opd_id) as jumlah_tugas_opd
                    FROM users u 
                    JOIN levels l ON u.level_id = l.id 
                    LEFT JOIN user_opd_assignments uoa ON u.id = uoa.user_id 
                                                       AND uoa.role_in_opd = 'auditor'
                    WHERE l.nama_level = 'auditor' 
                          AND u.status = 'aktif'
                          AND l.nama_level NOT IN ('admin', 'super_admin')
                    GROUP BY u.id, u.username, u.nama_lengkap, u.status, u.created_at, u.updated_at, l.nama_level
                    ORDER BY u.nama_lengkap ASC";
            
            $stmt = $db->prepare($sql);
            $stmt->execute();
            $auditors = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            $error_message = "Error mengambil data auditor: " . $e->getMessage();
        }
        
        // Get all OPD with assigned auditor information
        try {
            $sql_opd = "SELECT o.id, o.nama_opd, o.singkatan,
                               GROUP_CONCAT(DISTINCT u.nama_lengkap SEPARATOR ', ') as auditor_names,
                               COUNT(DISTINCT uoa.user_id) as total_auditors,
                               CASE 
                                 WHEN COUNT(DISTINCT uoa.user_id) > 1 THEN 'multiple_auditors'
                                 WHEN COUNT(DISTINCT uoa.user_id) = 1 THEN 'single_auditor'
                                 ELSE 'no_auditor'
                               END as assignment_status
                        FROM opd o 
                        LEFT JOIN user_opd_assignments uoa ON o.id = uoa.opd_id 
                                                          AND uoa.role_in_opd = 'auditor'
                        LEFT JOIN users u ON uoa.user_id = u.id 
                                           AND u.status = 'aktif'
                        GROUP BY o.id, o.nama_opd, o.singkatan
                        ORDER BY o.id ASC";
            
            $stmt_opd = $db->prepare($sql_opd);
            $stmt_opd->execute();
            $opd_list = $stmt_opd->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            $error_message_opd = "Error mengambil data OPD: " . $e->getMessage();
        }
    }
}

// Redirect to login if not authenticated
if (!$is_authenticated) {
    header('Location: ?page=amavcyil');
    exit;
}
?>

<style>
.content-container {
    margin: 20px;
    padding: 15px;
    min-height: calc(100vh - 200px);
}

@media (max-width: 768px) {
    .content-container {
        margin: 10px;
        padding: 10px;
    }
}

.master-auditor-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 25px;
}

.auditor-card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    margin-bottom: 15px;
    transition: transform 0.2s ease;
}

.auditor-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.status-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 500;
}

.status-active {
    background-color: #d4edda;
    color: #155724;
}

.status-inactive {
    background-color: #f8d7da;
    color: #721c24;
}

.table-responsive {
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.table th {
    background: linear-gradient(135deg, #3491fa 0%, #30b99a 100%);
    color: white;
    font-weight: 600;
    border: none;
}

.table td {
    vertical-align: middle;
    border-color: #e9ecef;
}

.opd-auditor-badges {
    max-height: 80px;
    overflow-y: auto;
}

.opd-auditor-badges::-webkit-scrollbar {
    width: 4px;
}

.opd-auditor-badges::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.opd-auditor-badges::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 10px;
}

.opd-auditor-badges::-webkit-scrollbar-thumb:hover {
    background: #555;
}

.btn-group .btn {
    border-radius: 6px !important;
    margin-right: 2px;
}

.btn-group .btn:last-child {
    margin-right: 0;
}

.modal .table th {
    background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
    color: white;
    font-weight: 600;
    border: none;
}

.nav-tabs .nav-link {
    border-radius: 8px 8px 0 0;
    border: 1px solid transparent;
    color: #6c757d;
}

.nav-tabs .nav-link.active {
    background: linear-gradient(135deg, #3491fa 0%, #30b99a 100%);
    color: white;
    border-color: transparent;
}

.nav-tabs .nav-link:hover {
    border-color: transparent;
    background-color: #f8f9fa;
}

.nav-tabs .nav-link.active:hover {
    background: linear-gradient(135deg, #3491fa 0%, #30b99a 100%);
    color: white;
}

.opd-checklist-table {
    font-size: 0.9rem;
}

.opd-checklist-table td {
    padding: 0.75rem 0.5rem;
}

.form-check-input:checked {
    background-color: #28a745;
    border-color: #28a745;
}

.sticky-top {
    position: sticky;
    top: 0;
    z-index: 10;
}

.modal-body {
    max-height: 70vh;
    overflow-y: auto;
}
</style>

<div class="content-container">
    <div class="row">
        <div class="col-12">
            <!-- Header Section -->
            <div class="master-auditor-header">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h3 class="mb-2">
                            <i class="bi bi-people-fill me-2"></i>
                            Master Data Auditor
                        </h3>
                        <p class="mb-0">Kelola dan pantau semua user dengan role Auditor dalam sistem SIMFONI</p>
                    </div>
                    <div class="text-end">
                        <div class="badge bg-light text-dark fs-6 px-3 py-2">
                            Total: <?= count($auditors) ?> Auditor
                        </div>
                    </div>
                </div>
            </div>

            <?php if (isset($error_message)): ?>
            <div class="alert alert-danger" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?= htmlspecialchars($error_message) ?>
            </div>
            <?php endif; ?>

            <!-- Business Rules Alert -->
            <div class="alert alert-info border-0" role="alert">
                <div class="d-flex align-items-start">
                    <i class="bi bi-info-circle-fill me-3 mt-1 fs-5"></i>
                    <div>
                        <h6 class="mb-2"><strong>Aturan Penugasan Auditor:</strong></h6>
                        <ul class="mb-2">
                            <li><strong>Satu OPD = Satu Auditor:</strong> Setiap OPD hanya boleh ditugaskan kepada satu auditor saja</li>
                            <li><strong>Hanya Level Auditor:</strong> User dengan level Admin/Super Admin tidak boleh ditugaskan sebagai auditor</li>
                            <li><strong>Auto Cleanup:</strong> Penugasan user yang dihapus atau dinonaktifkan akan dibersihkan otomatis</li>
                        </ul>
                        <div class="d-flex gap-2 flex-wrap">
                            <button type="button" class="btn btn-sm btn-outline-warning" onclick="checkViolations()">
                                <i class="bi bi-exclamation-triangle me-1"></i>Cek Pelanggaran
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="cleanupOrphanedAssignments()">
                                <i class="bi bi-trash me-1"></i>Bersihkan Data Orphan
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Violations Alert (Hidden by default) -->
            <div id="violations-alert" class="alert alert-danger d-none" role="alert">
                <div class="d-flex align-items-start">
                    <i class="bi bi-exclamation-triangle-fill me-3 mt-1 fs-5"></i>
                    <div>
                        <h6 class="mb-2"><strong>Pelanggaran Aturan Ditemukan!</strong></h6>
                        <div id="violations-list"></div>
                        <button type="button" class="btn btn-sm btn-danger mt-2" onclick="fixViolations()">
                            <i class="bi bi-tools me-1"></i>Perbaiki Otomatis
                        </button>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-md-2">
                    <div class="card border-0 bg-primary text-white">
                        <div class="card-body text-center">
                            <i class="bi bi-people-fill" style="font-size: 2rem;"></i>
                            <h4 class="mt-2"><?= count($auditors) ?></h4>
                            <p class="mb-0">Total Auditor</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card border-0 bg-success text-white">
                        <div class="card-body text-center">
                            <i class="bi bi-check-circle-fill" style="font-size: 2rem;"></i>
                            <h4 class="mt-2"><?= count(array_filter($auditors, function($a) { return $a['status'] == 'aktif'; })) ?></h4>
                            <p class="mb-0">Aktif</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card border-0 bg-warning text-white">
                        <div class="card-body text-center">
                            <i class="bi bi-pause-circle-fill" style="font-size: 2rem;"></i>
                            <h4 class="mt-2"><?= count(array_filter($auditors, function($a) { return $a['status'] == 'nonaktif'; })) ?></h4>
                            <p class="mb-0">Tidak Aktif</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card border-0 bg-info text-white">
                        <div class="card-body text-center">
                            <i class="bi bi-calendar-check-fill" style="font-size: 2rem;"></i>
                            <h4 class="mt-2"><?= count(array_filter($auditors, function($a) { return $a['created_at'] !== null && strtotime($a['created_at']) > strtotime('-30 days'); })) ?></h4>
                            <p class="mb-0">Baru (30 Hari)</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card border-0 bg-secondary text-white">
                        <div class="card-body text-center">
                            <i class="bi bi-building-fill" style="font-size: 2rem;"></i>
                            <h4 class="mt-2"><?= count($opd_list) ?></h4>
                            <p class="mb-0">Total OPD</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card border-0 bg-dark text-white">
                        <div class="card-body text-center">
                            <i class="bi bi-person-check-fill" style="font-size: 2rem;"></i>
                            <h4 class="mt-2"><?= count(array_filter($opd_list, function($o) { return $o['total_auditors'] > 0; })) ?></h4>
                            <p class="mb-0">OPD Tertugas</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Auditor Table -->
            <div class="card border-0">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-table me-2"></i>
                        Daftar Auditor
                    </h5>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($auditors)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-inbox" style="font-size: 3rem; color: #6c757d;"></i>
                        <h5 class="mt-3 text-muted">Belum ada data auditor</h5>
                        <p class="text-muted">Data auditor akan muncul di sini ketika sudah ada user dengan role Auditor</p>
                    </div>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="15%">Username</th>
                                    <th width="20%">Nama Lengkap</th>
                                    <th width="12%">Level</th>
                                    <th width="12%">Status</th>
                                    <th width="12%">Penugasan</th>
                                    <th width="24%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($auditors as $index => $auditor): ?>
                                <tr>
                                    <td class="fw-bold"><?= $index + 1 ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-person-circle me-2 text-primary"></i>
                                            <strong><?= htmlspecialchars($auditor['username']) ?></strong>
                                        </div>
                                    </td>
                                    <td><?= htmlspecialchars($auditor['nama_lengkap']) ?></td>
                                    <td>
                                        <span class="badge bg-info text-white">
                                            <i class="bi bi-shield-check me-1"></i>
                                            <?= ucfirst(htmlspecialchars($auditor['nama_level'])) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($auditor['status'] == 'aktif'): ?>
                                            <span class="status-badge status-active">
                                                <i class="bi bi-check-circle me-1"></i>Aktif
                                            </span>
                                        <?php else: ?>
                                            <span class="status-badge status-inactive">
                                                <i class="bi bi-x-circle me-1"></i>Tidak Aktif
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php 
                                        $jumlah_tugas = intval($auditor['jumlah_tugas_opd']);
                                        if ($jumlah_tugas > 0): 
                                        ?>
                                            <button type="button" class="btn btn-success btn-sm" 
                                                    onclick="showAuditorAssignments(<?= $auditor['id'] ?>, '<?= htmlspecialchars($auditor['nama_lengkap']) ?>')"
                                                    title="Lihat Penugasan OPD">
                                                <i class="bi bi-building me-1"></i>
                                                <?= $jumlah_tugas ?> OPD
                                            </button>
                                        <?php else: ?>
                                            <button type="button" class="btn btn-secondary btn-sm" 
                                                    onclick="showAuditorAssignments(<?= $auditor['id'] ?>, '<?= htmlspecialchars($auditor['nama_lengkap']) ?>')"
                                                    title="Belum ada penugasan OPD">
                                                <i class="bi bi-dash me-1"></i>
                                                0 OPD
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1 flex-wrap">
                                            <button type="button" class="btn btn-outline-primary btn-sm" title="Lihat Detail">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-success btn-sm" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-info btn-sm" title="Tugas OPD" onclick="showAuditorAssignments(<?= $auditor['id'] ?>, '<?= htmlspecialchars($auditor['nama_lengkap']) ?>')">
                                                <i class="bi bi-building"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- OPD Table -->
            <div class="card border-0 mt-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-building me-2"></i>
                        Daftar OPD dan Penugasan Auditor
                    </h5>
                </div>
                <div class="card-body p-0">
                    <?php if (isset($error_message_opd)): ?>
                    <div class="alert alert-danger m-3" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <?= htmlspecialchars($error_message_opd) ?>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (empty($opd_list)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-building" style="font-size: 3rem; color: #6c757d;"></i>
                        <h5 class="mt-3 text-muted">Belum ada data OPD</h5>
                        <p class="text-muted">Data OPD akan muncul di sini ketika sudah ada data Organisasi Perangkat Daerah</p>
                    </div>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="40%">Nama OPD</th>
                                    <th width="15%">Singkatan</th>
                                    <th width="40%">Auditor yang Ditugaskan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($opd_list as $index => $opd): ?>
                                <tr>
                                    <td class="fw-bold"><?= $index + 1 ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-building me-2 text-primary"></i>
                                            <div>
                                                <strong><?= htmlspecialchars($opd['nama_opd']) ?></strong>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            <?= htmlspecialchars($opd['singkatan'] ?: '-') ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($opd['auditor_names']): ?>
                                            <div class="opd-auditor-badges d-flex flex-wrap gap-1">
                                                <?php 
                                                $auditor_names = explode(', ', $opd['auditor_names']);
                                                $total_auditors = intval($opd['total_auditors']);
                                                
                                                // Show status based on assignment rules
                                                if ($total_auditors > 1): ?>
                                                    <span class="badge bg-danger">
                                                        <i class="bi bi-exclamation-triangle me-1"></i>PELANGGARAN: <?= $total_auditors ?> Auditor
                                                    </span>
                                                    <div class="mt-1">
                                                        <?php foreach ($auditor_names as $name): ?>
                                                        <span class="badge bg-warning text-dark me-1">
                                                            <i class="bi bi-person me-1"></i><?= htmlspecialchars(trim($name)) ?>
                                                        </span>
                                                        <?php endforeach; ?>
                                                    </div>
                                                <?php elseif ($total_auditors == 1): ?>
                                                    <span class="badge bg-success">
                                                        <i class="bi bi-person-check me-1"></i><?= htmlspecialchars(trim($auditor_names[0])) ?>
                                                    </span>
                                                    <small class="text-success d-block mt-1">✓ Sesuai aturan</small>
                                                <?php endif; ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">
                                                <i class="bi bi-person-x me-1"></i>Belum Ditugaskan
                                            </span>
                                            <small class="text-muted d-block mt-1">Perlu penugasan auditor</small>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Information Card -->
            <div class="mt-4">
                <div class="card border-0 bg-light">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h6 class="mb-2">
                                    <i class="bi bi-info-circle-fill me-2 text-info"></i>
                                    Informasi Master Auditor
                                </h6>
                                <p class="mb-0 text-muted">
                                    Halaman ini menampilkan semua user yang memiliki role Auditor dalam sistem SIMFONI. 
                                    Auditor bertanggung jawab untuk melakukan audit dan evaluasi kearsipan di berbagai unit kerja.
                                </p>
                            </div>
                            <div class="col-md-4 text-end">
                                <a href="?page=b0w3cpvm&default_level=auditor" class="btn btn-primary">
                                    <i class="bi bi-plus-circle me-2"></i>
                                    Tambah Auditor
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal for Auditor Assignments -->
<div class="modal fade" id="auditorAssignmentModal" tabindex="-1" aria-labelledby="auditorAssignmentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="auditorAssignmentModalLabel">
                    <i class="bi bi-building me-2"></i>
                    Penugasan OPD - <span id="auditorName"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Info Alert -->
                <div class="alert alert-info mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Tahun Penugasan: <span id="activeYear">Loading...</span></strong>
                        </div>
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="toggleSelectAll()">
                            <i class="bi bi-check-all me-1"></i>Select All
                        </button>
                    </div>
                </div>
                
                <!-- OPD Table -->
                <div id="opdChecklistContent">
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-hourglass-half" style="font-size: 2rem;"></i>
                        <p class="mt-2">Memuat daftar OPD...</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i>Tutup
                </button>
                <button type="button" class="btn btn-success" onclick="saveAssignments()">
                    <i class="bi bi-save me-1"></i>Simpan
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let currentAuditorId = null;
let currentAuditorName = '';
let allOPDData = [];
let activeYear = null;

function showAuditorAssignments(auditorId, auditorName) {
    currentAuditorId = auditorId;
    currentAuditorName = auditorName;
    document.getElementById('auditorName').textContent = auditorName;
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('auditorAssignmentModal'));
    modal.show();
    
    // Load initial data
    loadActiveYear();
}

function loadActiveYear() {
    fetch('./page/master/ajax_auditor_assignments.php?action=get_active_year')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.active_year) {
                activeYear = data.active_year;
                document.getElementById('activeYear').textContent = data.active_year.tahun;
                // Automatically load OPD checklist after getting active year
                loadOPDChecklist();
            } else {
                document.getElementById('activeYear').textContent = 'Tidak ditemukan';
                document.getElementById('opdChecklistContent').innerHTML = `
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        Tahun aktif tidak ditemukan. Hubungi administrator untuk mengatur tahun aktif.
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error loading active year:', error);
            document.getElementById('activeYear').textContent = 'Error';
        });
}

function loadOPDChecklist() {
    if (!activeYear) {
        document.getElementById('opdChecklistContent').innerHTML = `
            <div class="text-center py-4 text-muted">
                <i class="bi bi-calendar-x" style="font-size: 2rem;"></i>
                <p class="mt-2">Tahun aktif belum tersedia</p>
            </div>
        `;
        return;
    }

    document.getElementById('opdChecklistContent').innerHTML = `
        <div class="text-center py-3">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2">Memuat daftar OPD untuk tahun ${activeYear.tahun}...</p>
        </div>
    `;

    fetch(`./page/master/ajax_auditor_assignments.php?action=get_opd_checklist&auditor_id=${currentAuditorId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                allOPDData = data.opd_list;
                displayOPDChecklist(data.opd_list, data.tahun);
            } else {
                document.getElementById('opdChecklistContent').innerHTML = `
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        Error: ${data.message}
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error loading OPD checklist:', error);
            document.getElementById('opdChecklistContent').innerHTML = `
                <div class="alert alert-warning">
                    <i class="bi bi-wifi-off me-2"></i>
                    Gagal memuat data. Periksa koneksi internet.
                </div>
            `;
        });
}

function displayOPDChecklist(opdList, tahun) {
    if (!opdList || opdList.length === 0) {
        document.getElementById('opdChecklistContent').innerHTML = `
            <div class="text-center py-4 text-muted">
                <i class="bi bi-building-slash" style="font-size: 2rem;"></i>
                <p class="mt-2">Tidak ada data OPD</p>
            </div>
        `;
        return;
    }

    const displayYear = tahun || (activeYear ? activeYear.tahun : 'Unknown');

    let html = `
        <div class="table-responsive" style="max-height: 60vh; overflow-y: auto;">
            <table class="table table-sm table-hover">
                <thead class="sticky-top bg-light">
                    <tr>
                        <th width="8%">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="selectAllOPD" onchange="toggleSelectAll()">
                            </div>
                        </th>
                        <th width="8%">No</th>
                        <th width="50%">Nama OPD</th>
                        <th width="34%">Penugasan</th>
                    </tr>
                </thead>
                <tbody>
    `;

    opdList.forEach((opd, index) => {
        const isAssigned = opd.is_assigned === true || opd.is_assigned === 1;
        const isDisabled = opd.is_disabled === true || opd.is_disabled === 1;
        
        let assignmentText = 'Belum ada penugasan';
        let assignmentClass = 'text-muted';
        
        if (isAssigned) {
            assignmentText = currentAuditorName;
            assignmentClass = 'text-success fw-bold';
        } else if (isDisabled) {
            assignmentText = opd.assigned_to_auditor || 'Auditor Lain';
            assignmentClass = 'text-warning';
        }

        html += `
            <tr ${isDisabled ? 'class="bg-light"' : ''}>
                <td>
                    <div class="form-check">
                        <input class="form-check-input opd-checkbox" type="checkbox" 
                               id="opd_${opd.id}" value="${opd.id}" 
                               ${isAssigned ? 'checked' : ''} 
                               ${isDisabled ? 'disabled' : ''}
                               onchange="updateOPDSelection(${opd.id}, this.checked)">
                    </div>
                </td>
                <td class="fw-bold ${isDisabled ? 'text-muted' : ''}">${index + 1}</td>
                <td class="${isDisabled ? 'text-muted' : ''}">
                    <div>
                        <strong>${opd.nama_opd}</strong>
                        ${opd.singkatan ? `<br><small class="text-muted">${opd.singkatan}</small>` : ''}
                    </div>
                </td>
                <td>
                    <span class="${assignmentClass}">
                        ${isDisabled ? '<i class="bi bi-lock-fill me-1"></i>' : ''}
                        ${assignmentText}
                    </span>
                </td>
            </tr>
        `;
    });

    html += `
                </tbody>
            </table>
        </div>
    `;

    document.getElementById('opdChecklistContent').innerHTML = html;
    updateSelectedCount();
}

function updateOPDSelection(opdId, isSelected) {
    // Don't update if checkbox is disabled
    const checkbox = document.getElementById(`opd_${opdId}`);
    if (checkbox && checkbox.disabled) {
        return;
    }
    
    // Update the data array
    const opdIndex = allOPDData.findIndex(opd => opd.id == opdId);
    if (opdIndex !== -1) {
        allOPDData[opdIndex].is_assigned = isSelected;
    }
    
    updateSelectedCount();
    updateSelectAllCheckbox();
}

function updateSelectedCount() {
    const selectedCheckboxes = document.querySelectorAll('.opd-checkbox:checked:not(:disabled)');
    const countElement = document.getElementById('selectedCount');
    if (countElement) {
        countElement.textContent = selectedCheckboxes.length;
    }
}

function updateSelectAllCheckbox() {
    const selectAllCheckbox = document.getElementById('selectAllOPD');
    const opdCheckboxes = document.querySelectorAll('.opd-checkbox:not(:disabled)');
    const checkedCheckboxes = document.querySelectorAll('.opd-checkbox:checked:not(:disabled)');
    
    if (selectAllCheckbox) {
        if (checkedCheckboxes.length === 0) {
            selectAllCheckbox.indeterminate = false;
            selectAllCheckbox.checked = false;
        } else if (checkedCheckboxes.length === opdCheckboxes.length) {
            selectAllCheckbox.indeterminate = false;
            selectAllCheckbox.checked = true;
        } else {
            selectAllCheckbox.indeterminate = true;
        }
    }
}

function toggleSelectAll() {
    const selectAllCheckbox = document.getElementById('selectAllOPD');
    const opdCheckboxes = document.querySelectorAll('.opd-checkbox:not(:disabled)');
    
    const shouldCheck = selectAllCheckbox.checked;
    
    opdCheckboxes.forEach(checkbox => {
        checkbox.checked = shouldCheck;
        updateOPDSelection(parseInt(checkbox.value), shouldCheck);
    });
    
    selectAllCheckbox.indeterminate = false;
}

function saveAssignments() {
    if (!activeYear || !currentAuditorId) {
        alert('Data tidak lengkap. Tahun aktif atau auditor tidak tersedia.');
        return;
    }

    const selectedOPD = allOPDData.filter(opd => 
        document.getElementById(`opd_${opd.id}`) && 
        document.getElementById(`opd_${opd.id}`).checked &&
        !document.getElementById(`opd_${opd.id}`).disabled
    ).map(opd => opd.id);

    if (selectedOPD.length === 0) {
        alert('Pilih minimal satu OPD untuk ditugaskan.');
        return;
    }

    // Show loading
    const saveButton = document.querySelector('button[onclick="saveAssignments()"]');
    const originalText = saveButton.innerHTML;
    saveButton.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Menyimpan...';
    saveButton.disabled = true;

    const formData = new FormData();
    formData.append('action', 'save_assignments');
    formData.append('auditor_id', currentAuditorId);
    formData.append('tahun_id', activeYear.id);
    formData.append('opd_ids', JSON.stringify(selectedOPD));

    fetch('./page/master/ajax_auditor_assignments.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        saveButton.innerHTML = originalText;
        saveButton.disabled = false;

        if (data.success) {
            alert(`Penugasan berhasil disimpan untuk tahun ${activeYear.tahun}!\nTotal OPD: ${data.affected_opd}`);
            // Reload the OPD checklist to reflect changes
            loadOPDChecklist();
            // Refresh main page data
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error saving assignments:', error);
        saveButton.innerHTML = originalText;
        saveButton.disabled = false;
        alert('Terjadi kesalahan saat menyimpan data.');
    });
}

function exportAssignments() {
    if (currentAuditorId) {
        window.open(`./page/master/ajax_auditor_assignments.php?action=export&auditor_id=${currentAuditorId}`, '_blank');
    }
}

/**
 * Check for business rule violations
 */
function checkViolations() {
    const violationsAlert = document.getElementById('violations-alert');
    const violationsList = document.getElementById('violations-list');
    
    // Show loading
    violationsList.innerHTML = '<div class="spinner-border spinner-border-sm me-2" role="status"></div>Memeriksa pelanggaran...';
    violationsAlert.classList.remove('d-none');
    
    const formData = new FormData();
    formData.append('action', 'get_violations');
    
    fetch('./page/master/ajax_auditor_assignments.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (data.total_violations > 0) {
                let violationsHtml = `<p><strong>Ditemukan ${data.total_violations} pelanggaran aturan "Satu OPD = Satu Auditor":</strong></p><ul>`;
                data.violations.forEach(violation => {
                    violationsHtml += `<li><strong>${violation.nama_opd}</strong> ditugaskan ke <strong>${violation.auditor_count} auditor</strong>: ${violation.auditor_names}</li>`;
                });
                violationsHtml += '</ul>';
                violationsList.innerHTML = violationsHtml;
            } else {
                violationsAlert.classList.add('alert-danger');
                violationsAlert.classList.remove('alert-danger');
                violationsAlert.classList.add('alert-success');
                violationsList.innerHTML = '<p><strong>✓ Tidak ada pelanggaran ditemukan!</strong><br>Semua penugasan auditor sudah sesuai dengan aturan bisnis.</p>';
                // Hide fix button if no violations
                const fixButton = violationsAlert.querySelector('button[onclick="fixViolations()"]');
                if (fixButton) fixButton.style.display = 'none';
            }
        } else {
            violationsList.innerHTML = '<p class="text-danger">Error: ' + data.message + '</p>';
        }
    })
    .catch(error => {
        console.error('Error checking violations:', error);
        violationsList.innerHTML = '<p class="text-danger">Terjadi kesalahan saat memeriksa pelanggaran.</p>';
    });
}

/**
 * Clean up orphaned assignments
 */
function cleanupOrphanedAssignments() {
    if (!confirm('Apakah Anda yakin ingin membersihkan semua penugasan yang tidak valid?\n\nIni akan menghapus:\n- Penugasan untuk user yang sudah dihapus\n- Penugasan untuk user yang dinonaktifkan\n- Penugasan untuk user yang bukan auditor\n- Penugasan untuk admin yang salah ditugaskan')) {
        return;
    }
    
    const formData = new FormData();
    formData.append('action', 'cleanup_orphaned');
    
    fetch('./page/master/ajax_auditor_assignments.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(`Cleanup berhasil!\n${data.message}\n\nSilakan refresh halaman untuk melihat perubahan.`);
            location.reload();
        } else {
            alert('Error cleanup: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error cleanup:', error);
        alert('Terjadi kesalahan saat melakukan cleanup.');
    });
}

/**
 * Fix violations automatically (placeholder - would need specific business logic)
 */
function fixViolations() {
    alert('Fitur perbaikan otomatis sedang dalam pengembangan.\n\nUntuk saat ini, silakan perbaiki manual melalui interface penugasan auditor dengan:\n1. Pilih auditor yang akan dibatalkan penugasannya\n2. Uncheck OPD yang konflik\n3. Simpan perubahan');
}
</script>
