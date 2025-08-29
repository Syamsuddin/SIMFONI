<?php
/**
 * SIMFONI - masterOrganisasi.php
 * 
 * Master data management - masterOrganisasi.
 * 
 * @filename    masterOrganisasi.php
 * @description Master data management - masterOrganisasi
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

require_once __DIR__ . '/../../lib/config.php';
require_once __DIR__ . '/../../lib/role_auth.php';

// Redirect to login if not authenticated
if (!$is_authenticated) {
    header('Location: ?page=amavcyil');
    exit;
}
?>

<style>
/* Master Header Styling */
.master-auditor-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 25px;
}

.content-container {
    margin: 20px;
    padding: 15px;
    min-height: calc(100vh - 200px);
}

.opd-card {
    margin-bottom: 20px;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.opd-card:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.opd-header {
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: white;
    padding: 15px 20px;
    border-radius: 8px 8px 0 0;
    cursor: pointer;
}

.opd-content {
    padding: 20px;
    background: white;
}

.unit-section {
    margin-bottom: 25px;
    border: 1px solid #e9ecef;
    border-radius: 6px;
    overflow: hidden;
}

.unit-header {
    background: #f8f9fa;
    padding: 12px 15px;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    justify-content: between;
    align-items: center;
}

.unit-body {
    padding: 15px;
}

.unit-item {
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 4px;
    padding: 10px 15px;
    margin-bottom: 8px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.unit-item:last-child {
    margin-bottom: 0;
}

.user-tag {
    background: #e3f2fd;
    color: #1976d2;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 0.75em;
    margin-left: 8px;
}

.btn-manage {
    padding: 4px 8px;
    font-size: 0.8em;
}

.empty-state {
    text-align: center;
    color: #6c757d;
    font-style: italic;
    padding: 20px;
}

.accordion-button:not(.collapsed) {
    background-color: #e7f3ff;
    color: #0056b3;
}

.accordion-item {
    margin-bottom: 8px !important;
}

.accordion-button {
    padding: 12px 16px !important;
    line-height: 1.2 !important;
}

.accordion-body {
    padding: 15px !important;
}

@media (max-width: 768px) {
    .content-container {
        margin: 10px;
        padding: 10px;
    }
    
    .opd-header {
        padding: 12px 15px;
    }
    
    .unit-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }
}
</style>

<div class="content-container">
    <!-- Header Section -->
    <div class="master-auditor-header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h3 class="mb-2">
                    <i class="bi bi-diagram-3-fill me-2"></i>
                    Master Organisasi Kearsipan
                </h3>
                <p class="mb-0">Kelola struktur OPD, Unit Kearsipan, Unit Pengolah, dan User dalam sistem SIMFONI</p>
            </div>
            <div class="text-end">
                <div class="badge bg-light text-dark fs-6 px-3 py-2">
                    Total: <?php
                        // Hitung total OPD
                        $total_opd = 0;
                        if ($db) {
                            try {
                                $count_sql = "SELECT COUNT(*) as total FROM opd";
                                $count_result = $db->query($count_sql);
                                if ($count_result) {
                                    $count_row = $count_result->fetch();
                                    $total_opd = $count_row['total'];
                                }
                            } catch (PDOException $e) {
                                $total_opd = 0;
                            }
                        }
                        echo $total_opd;
                    ?> OPD
                </div>
            </div>
        </div>
    </div>

    <!-- Search Box -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="input-group">
                <span class="input-group-text">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" id="searchBox" class="form-control" placeholder="Cari OPD, Unit Kearsipan, Unit Pengolah, atau User...">
            </div>
        </div>
        <div class="col-md-4">
            <div class="d-flex gap-2">
                <button class="btn btn-outline-secondary" onclick="resetFilter()">
                    <i class="bi bi-arrow-clockwise me-1"></i>Reset
                </button>
                <button class="btn btn-outline-primary" onclick="toggleAllAccordion()">
                    <i class="bi bi-arrows-expand me-1"></i>Expand All
                </button>
            </div>
        </div>
    </div>

    <!-- OPD Accordion -->
    <div class="accordion" id="accordionOPD">
        <?php
        // Cek koneksi database
        if (!$db) {
            echo '<div class="alert alert-danger">Error: Database tidak terhubung</div>';
        } else {
            // Query untuk mengambil semua OPD
            $sql_opd = "SELECT id, nama_opd, singkatan FROM opd ORDER BY id";
            $result_opd = $db->query($sql_opd);
            
            if ($result_opd && $result_opd->rowCount() > 0) {
                $opd_index = 0;
                while ($opd = $result_opd->fetch()) {
                    $opd_index++; // Increment nomor urut
                    $opd_id = $opd['id'];
                    $nama_opd = htmlspecialchars($opd['nama_opd']);
                    $singkatan = htmlspecialchars($opd['singkatan']);
                    $accordion_id = "collapse" . $opd_id;
                    
                    // Get Unit Kearsipan untuk OPD ini
                    $sql_uk = "SELECT id, nama_unit FROM unit_kearsipan WHERE opd_id = ? AND aktif = 1 ORDER BY nama_unit";
                    $stmt_uk = $db->prepare($sql_uk);
                    $stmt_uk->execute([$opd_id]);
                    $uk_list = $stmt_uk->fetchAll();
                    
                    // Get Unit Pengolah untuk OPD ini
                    $sql_up = "SELECT id, nama_unit FROM unit_pengolah WHERE opd_id = ? AND aktif = 1 ORDER BY nama_unit";
                    $stmt_up = $db->prepare($sql_up);
                    $stmt_up->execute([$opd_id]);
                    $up_list = $stmt_up->fetchAll();
                    
                    // Get Users untuk OPD ini
                    $sql_users = "SELECT DISTINCT u.id, u.username, u.nama_lengkap, l.nama_level,
                                         GROUP_CONCAT(DISTINCT uk.nama_unit) as uk_names,
                                         GROUP_CONCAT(DISTINCT up.nama_unit) as up_names
                                  FROM users u 
                                  LEFT JOIN levels l ON u.level_id = l.id
                                  LEFT JOIN user_opd_assignments uoa ON u.id = uoa.user_id
                                  LEFT JOIN unit_kearsipan uk ON uoa.opd_id = uk.opd_id AND uk.opd_id = ? AND uoa.role_in_opd = 'penanggungjawab_uk'
                                  LEFT JOIN unit_pengolah up ON uoa.opd_id = up.opd_id AND up.opd_id = ? AND uoa.role_in_opd = 'penanggungjawab_up'
                                  WHERE (uoa.opd_id = ? OR l.nama_level LIKE '%admin%')
                                  AND u.status = 'aktif'
                                  GROUP BY u.id
                                  ORDER BY l.nama_level, u.nama_lengkap";
                    $stmt_users = $db->prepare($sql_users);
                    $stmt_users->execute([$opd_id, $opd_id, $opd_id]);
                    $users_list = $stmt_users->fetchAll();
        ?>
        <div class="accordion-item mb-2">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#<?= $accordion_id ?>" aria-expanded="false">
                    <div class="w-100">
                        <div class="d-flex justify-content-between align-items-center w-100 me-3">
                            <div>
                                <span class="badge bg-secondary me-2"><?= $opd_index ?></span>
                                <strong><?= $nama_opd ?></strong>
                                <?php if ($singkatan): ?>
                                    <small class="text-muted ms-2">(<?= $singkatan ?>)</small>
                                <?php endif; ?>
                            </div>
                            <div class="d-flex gap-2">
                                <span class="badge bg-primary"><?= count($uk_list) ?> UK</span>
                                <span class="badge bg-success"><?= count($up_list) ?> UP</span>
                                <span class="badge bg-info"><?= count($users_list) ?> User</span>
                            </div>
                        </div>
                    </div>
                </button>
            </h2>
            <div id="<?= $accordion_id ?>" class="accordion-collapse collapse" data-bs-parent="#accordionOPD">
                <div class="accordion-body">
                    <div class="row">
                        <!-- Unit Kearsipan Section -->
                        <div class="col-md-6 mb-4">
                            <div class="unit-section">
                                <div class="unit-header">
                                    <div class="d-flex justify-content-between align-items-center w-100">
                                        <h6 class="mb-0">
                                            <i class="bi bi-archive me-2"></i>Unit Kearsipan
                                        </h6>
                                        <button class="btn btn-outline-primary btn-sm" onclick="manageUK(<?= $opd_id ?>, '<?= htmlspecialchars($nama_opd, ENT_QUOTES) ?>')">
                                            <i class="bi bi-gear me-1"></i>Kelola
                                        </button>
                                    </div>
                                </div>
                                <div class="unit-body">
                                    <?php if (empty($uk_list)): ?>
                                        <div class="empty-state">
                                            <i class="bi bi-inbox text-muted"></i>
                                            <p class="mb-2">Belum ada Unit Kearsipan</p>
                                            <button class="btn btn-sm btn-outline-primary" onclick="manageUK(<?= $opd_id ?>, '<?= htmlspecialchars($nama_opd, ENT_QUOTES) ?>')">
                                                <i class="bi bi-plus-circle me-1"></i>Tambah UK
                                            </button>
                                        </div>
                                    <?php else: ?>
                                        <?php foreach ($uk_list as $uk): ?>
                                            <div class="unit-item">
                                                <div>
                                                    <strong><?= htmlspecialchars($uk['nama_unit']) ?></strong>
                                                    <?php
                                                    // Get user yang menangani UK ini
                                                    $uk_users_sql = "SELECT u.username, u.nama_lengkap FROM users u 
                                                                     JOIN user_opd_assignments uoa ON u.id = uoa.user_id 
                                                                     JOIN unit_kearsipan uk_inner ON uoa.opd_id = uk_inner.opd_id
                                                                     WHERE uk_inner.id = ? AND u.status = 'aktif' AND uoa.role_in_opd = 'penanggungjawab_uk'";
                                                    $uk_users_stmt = $db->prepare($uk_users_sql);
                                                    $uk_users_stmt->execute([$uk['id']]);
                                                    $uk_users = $uk_users_stmt->fetchAll();
                                                    
                                                    foreach ($uk_users as $user):
                                                    ?>
                                                        <span class="user-tag"><?= htmlspecialchars($user['username']) ?></span>
                                                    <?php endforeach; ?>
                                                </div>
                                                <button class="btn btn-outline-secondary btn-manage" onclick="editUK(<?= $uk['id'] ?>, '<?= htmlspecialchars($uk['nama_unit'], ENT_QUOTES) ?>')">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Unit Pengolah Section -->
                        <div class="col-md-6 mb-4">
                            <div class="unit-section">
                                <div class="unit-header">
                                    <div class="d-flex justify-content-between align-items-center w-100">
                                        <h6 class="mb-0">
                                            <i class="bi bi-layers me-2"></i>Unit Pengolah
                                        </h6>
                                        <button class="btn btn-outline-success btn-sm" onclick="manageUP(<?= $opd_id ?>, '<?= htmlspecialchars($nama_opd, ENT_QUOTES) ?>')">
                                            <i class="bi bi-gear me-1"></i>Kelola
                                        </button>
                                    </div>
                                </div>
                                <div class="unit-body">
                                    <?php if (empty($up_list)): ?>
                                        <div class="empty-state">
                                            <i class="bi bi-inbox text-muted"></i>
                                            <p class="mb-2">Belum ada Unit Pengolah</p>
                                            <button class="btn btn-sm btn-outline-success" onclick="manageUP(<?= $opd_id ?>, '<?= htmlspecialchars($nama_opd, ENT_QUOTES) ?>')">
                                                <i class="bi bi-plus-circle me-1"></i>Tambah UP
                                            </button>
                                        </div>
                                    <?php else: ?>
                                        <div style="max-height: 300px; overflow-y: auto;">
                                            <?php foreach ($up_list as $up): ?>
                                                <div class="unit-item">
                                                    <div>
                                                        <strong><?= htmlspecialchars($up['nama_unit']) ?></strong>
                                                        <?php
                                                        // Get user yang menangani UP ini
                                                        $up_users_sql = "SELECT u.username, u.nama_lengkap FROM users u 
                                                                         JOIN user_opd_assignments uoa ON u.id = uoa.user_id 
                                                                         JOIN unit_pengolah up_inner ON uoa.opd_id = up_inner.opd_id
                                                                         WHERE up_inner.id = ? AND u.status = 'aktif' AND uoa.role_in_opd = 'penanggungjawab_up'";
                                                        $up_users_stmt = $db->prepare($up_users_sql);
                                                        $up_users_stmt->execute([$up['id']]);
                                                        $up_users = $up_users_stmt->fetchAll();
                                                        
                                                        foreach ($up_users as $user):
                                                        ?>
                                                            <span class="user-tag"><?= htmlspecialchars($user['username']) ?></span>
                                                        <?php endforeach; ?>
                                                    </div>
                                                    <button class="btn btn-outline-secondary btn-manage" onclick="editUP(<?= $up['id'] ?>, '<?= htmlspecialchars($up['nama_unit'], ENT_QUOTES) ?>')">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Users Section -->
                    <div class="unit-section">
                        <div class="unit-header">
                            <div class="d-flex justify-content-between align-items-center w-100">
                                <h6 class="mb-0">
                                    <i class="bi bi-people me-2"></i>User OPD
                                </h6>
                                <button class="btn btn-outline-info btn-sm" onclick="manageUsers(<?= $opd_id ?>, '<?= htmlspecialchars($nama_opd, ENT_QUOTES) ?>')">
                                    <i class="bi bi-person-plus me-1"></i>Kelola User
                                </button>
                            </div>
                        </div>
                        <div class="unit-body">
                            <?php if (empty($users_list)): ?>
                                <div class="empty-state">
                                    <i class="bi bi-people text-muted"></i>
                                    <p class="mb-2">Belum ada user untuk OPD ini</p>
                                    <button class="btn btn-sm btn-outline-info" onclick="manageUsers(<?= $opd_id ?>, '<?= htmlspecialchars($nama_opd, ENT_QUOTES) ?>')">
                                        <i class="bi bi-person-plus me-1"></i>Tambah User
                                    </button>
                                </div>
                            <?php else: ?>
                                <div class="row">
                                    <?php foreach ($users_list as $user): ?>
                                        <div class="col-md-6 mb-2">
                                            <div class="unit-item">
                                                <div>
                                                    <strong><?= htmlspecialchars($user['username']) ?></strong>
                                                    <br><small class="text-muted"><?= htmlspecialchars($user['nama_lengkap']) ?></small>
                                                    <br><span class="badge bg-secondary"><?= htmlspecialchars($user['nama_level']) ?></span>
                                                    <?php if ($user['uk_names']): ?>
                                                        <br><small class="text-primary">UK: <?= htmlspecialchars($user['uk_names']) ?></small>
                                                    <?php endif; ?>
                                                    <?php if ($user['up_names']): ?>
                                                        <br><small class="text-success">UP: <?= htmlspecialchars($user['up_names']) ?></small>
                                                    <?php endif; ?>
                                                </div>
                                                <button class="btn btn-outline-secondary btn-manage" onclick="editUserAccess(<?= $user['id'] ?>, '<?= htmlspecialchars($user['username'], ENT_QUOTES) ?>', <?= $opd_id ?>)">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
                }
            } else {
        ?>
        <div class="alert alert-info text-center">
            <i class="bi bi-info-circle me-2"></i>
            Tidak ada data OPD yang tersedia
        </div>
        <?php
            }
        }
        ?>
    </div>
</div>

<!-- Modal Universal untuk Kelola UK/UP/User -->
<div class="modal fade" id="modalKelola" tabindex="-1" aria-labelledby="modalKelolaLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalKelolaLabel">
                    <i class="bi bi-gear me-2"></i><span id="modalTitle">Kelola Data</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Konten akan dimuat dinamis berdasarkan jenis data -->
                <div id="modalContent">
                    <div class="text-center py-4">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Memuat data...</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal untuk Edit Item -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalEditLabel">
                    <i class="bi bi-pencil me-2"></i><span id="editTitle">Edit Data</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formEdit">
                    <div id="editFormContent">
                        <!-- Form content akan dimuat dinamis -->
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="btnSimpanEdit">
                    <i class="bi bi-check-circle me-1"></i>Simpan
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Global variables
let currentOpdId = null;
let currentDataType = null;
let isExpanded = false;

// Search functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchBox = document.getElementById('searchBox');
    
    if (searchBox) {
        searchBox.addEventListener('input', performSearch);
    }
    
    // Auto-refresh on modal close
    document.getElementById('modalKelola').addEventListener('hidden.bs.modal', function () {
        setTimeout(() => location.reload(), 500);
    });
    
    document.getElementById('modalEdit').addEventListener('hidden.bs.modal', function () {
        setTimeout(() => location.reload(), 500);
    });
});

function performSearch() {
    const searchTerm = document.getElementById('searchBox').value.toLowerCase();
    const accordionItems = document.querySelectorAll('.accordion-item');
    
    accordionItems.forEach(item => {
        const text = item.textContent.toLowerCase();
        if (searchTerm === '' || text.includes(searchTerm)) {
            item.style.display = '';
        } else {
            item.style.display = 'none';
        }
    });
}

function resetFilter() {
    document.getElementById('searchBox').value = '';
    performSearch();
}

function toggleAllAccordion() {
    const collapseElements = document.querySelectorAll('.accordion-collapse');
    const button = event.target.closest('button');
    
    if (!isExpanded) {
        collapseElements.forEach(collapse => {
            const bsCollapse = new bootstrap.Collapse(collapse, { show: true });
        });
        button.innerHTML = '<i class="bi bi-arrows-collapse me-1"></i>Collapse All';
        isExpanded = true;
    } else {
        collapseElements.forEach(collapse => {
            const bsCollapse = new bootstrap.Collapse(collapse, { hide: true });
        });
        button.innerHTML = '<i class="bi bi-arrows-expand me-1"></i>Expand All';
        isExpanded = false;
    }
}

// === MAIN MANAGEMENT FUNCTIONS ===

function manageUK(opdId, namaOPD) {
    currentOpdId = opdId;
    currentDataType = 'uk';
    
    document.getElementById('modalTitle').textContent = `Kelola Unit Kearsipan - ${namaOPD}`;
    loadModalContent('uk', opdId);
    
    const modal = new bootstrap.Modal(document.getElementById('modalKelola'));
    modal.show();
}

function manageUP(opdId, namaOPD) {
    currentOpdId = opdId;
    currentDataType = 'up';
    
    document.getElementById('modalTitle').textContent = `Kelola Unit Pengolah - ${namaOPD}`;
    loadModalContent('up', opdId);
    
    const modal = new bootstrap.Modal(document.getElementById('modalKelola'));
    modal.show();
}

function manageUsers(opdId, namaOPD) {
    currentOpdId = opdId;
    currentDataType = 'users';
    
    document.getElementById('modalTitle').textContent = `Kelola User - ${namaOPD}`;
    loadModalContent('users', opdId);
    
    const modal = new bootstrap.Modal(document.getElementById('modalKelola'));
    modal.show();
}

function loadModalContent(type, opdId) {
    const content = document.getElementById('modalContent');
    content.innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border" role="status"></div>
            <p class="mt-2">Memuat data...</p>
        </div>
    `;
    
    fetch('./page/master/ajax_master_organisasi.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=load_modal&type=${type}&opd_id=${opdId}`
    })
    .then(response => response.text())
    .then(html => {
        content.innerHTML = html;
    })
    .catch(error => {
        console.error('Error:', error);
        content.innerHTML = `
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Terjadi kesalahan saat memuat data: ${error.message}
            </div>
        `;
    });
}

// === EDIT FUNCTIONS ===

function editUK(ukId, namaUnit) {
    showEditModal('uk', ukId, namaUnit);
}

function editUP(upId, namaUnit) {
    showEditModal('up', upId, namaUnit);
}

function editUserAccess(userId, username, opdId) {
    showEditModal('user_access', userId, username, opdId);
}

function showEditModal(type, id, name, opdId = null) {
    const modal = new bootstrap.Modal(document.getElementById('modalEdit'));
    const title = document.getElementById('editTitle');
    const formContent = document.getElementById('editFormContent');
    
    // Set title
    switch (type) {
        case 'uk':
            title.textContent = `Edit Unit Kearsipan: ${name}`;
            break;
        case 'up':
            title.textContent = `Edit Unit Pengolah: ${name}`;
            break;
        case 'user_access':
            title.textContent = `Edit Akses User: ${name}`;
            break;
    }
    
    // Load form content
    formContent.innerHTML = `
        <div class="text-center py-3">
            <div class="spinner-border spinner-border-sm" role="status"></div>
            <span class="ms-2">Memuat form...</span>
        </div>
    `;
    
    fetch('./page/master/ajax_master_organisasi.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=load_edit_form&type=${type}&id=${id}&opd_id=${opdId || currentOpdId}`
    })
    .then(response => response.text())
    .then(html => {
        formContent.innerHTML = html;
        
        // Set up save button
        document.getElementById('btnSimpanEdit').onclick = function() {
            saveEdit(type, id);
        };
    })
    .catch(error => {
        console.error('Error:', error);
        formContent.innerHTML = `
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Gagal memuat form: ${error.message}
            </div>
        `;
    });
    
    modal.show();
}

function saveEdit(type, id) {
    const form = document.getElementById('formEdit');
    const formData = new FormData(form);
    const btn = document.getElementById('btnSimpanEdit');
    
    formData.append('action', 'save_edit');
    formData.append('type', type);
    formData.append('id', id);
    formData.append('opd_id', currentOpdId);
    
    // Show loading
    const originalText = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
    btn.disabled = true;
    
    fetch('./page/master/ajax_master_organisasi.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('success', data.message);
            bootstrap.Modal.getInstance(document.getElementById('modalEdit')).hide();
            // Refresh modal content if still open
            if (currentDataType && currentOpdId) {
                loadModalContent(currentDataType, currentOpdId);
            }
        } else {
            showNotification('error', data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('error', 'Terjadi kesalahan saat menyimpan data');
    })
    .finally(() => {
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
}

// === UTILITY FUNCTIONS ===

function showNotification(type, message) {
    let toastContainer = document.getElementById('toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'toast-container';
        toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
        toastContainer.style.zIndex = '9999';
        document.body.appendChild(toastContainer);
    }
    
    const toastId = 'toast-' + Date.now();
    const toastHtml = `
        <div id="${toastId}" class="toast align-items-center text-white border-0 ${type === 'success' ? 'bg-success' : 'bg-danger'}" role="alert">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="bi ${type === 'success' ? 'bi-check-circle' : 'bi-exclamation-triangle'} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;
    
    toastContainer.insertAdjacentHTML('beforeend', toastHtml);
    
    const toastElement = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastElement, {
        autohide: true,
        delay: type === 'success' ? 3000 : 5000
    });
    toast.show();
    
    toastElement.addEventListener('hidden.bs.toast', function () {
        toastElement.remove();
    });
}

// Legacy function calls untuk compatibility
function addNew(type) {
    const modal = new bootstrap.Modal(document.getElementById('modalEdit'));
    const title = document.getElementById('editTitle');
    const formContent = document.getElementById('editFormContent');
    
    title.textContent = `Tambah ${type === 'uk' ? 'Unit Kearsipan' : type === 'up' ? 'Unit Pengolah' : 'User'} Baru`;
    
    formContent.innerHTML = `
        <div class="text-center py-3">
            <div class="spinner-border spinner-border-sm" role="status"></div>
            <span class="ms-2">Memuat form...</span>
        </div>
    `;
    
    fetch('./page/master/ajax_master_organisasi.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=load_add_form&type=${type}&opd_id=${currentOpdId}`
    })
    .then(response => response.text())
    .then(html => {
        formContent.innerHTML = html;
        
        document.getElementById('btnSimpanEdit').onclick = function() {
            saveAdd(type);
        };
    })
    .catch(error => {
        console.error('Error:', error);
        formContent.innerHTML = `
            <div class="alert alert-danger">
                Gagal memuat form: ${error.message}
            </div>
        `;
    });
    
    modal.show();
}

function saveAdd(type) {
    const form = document.getElementById('formEdit');
    const formData = new FormData(form);
    const btn = document.getElementById('btnSimpanEdit');
    
    formData.append('action', 'save_add');
    formData.append('type', type);
    formData.append('opd_id', currentOpdId);
    
    const originalText = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
    btn.disabled = true;
    
    fetch('./page/master/ajax_master_organisasi.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('success', data.message);
            bootstrap.Modal.getInstance(document.getElementById('modalEdit')).hide();
            if (currentDataType && currentOpdId) {
                loadModalContent(currentDataType, currentOpdId);
            }
        } else {
            showNotification('error', data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('error', 'Terjadi kesalahan saat menyimpan data');
    })
    .finally(() => {
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
}

function deleteItem(type, id, name) {
    if (!confirm(`Apakah Anda yakin ingin menghapus ${name}?`)) {
        return;
    }
    
    const formData = new FormData();
    formData.append('action', 'delete');
    formData.append('type', type);
    formData.append('id', id);
    
    fetch('./page/master/ajax_master_organisasi.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('success', data.message);
            if (currentDataType && currentOpdId) {
                loadModalContent(currentDataType, currentOpdId);
            }
        } else {
            showNotification('error', data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('error', 'Terjadi kesalahan saat menghapus data');
    });
}
</script>
