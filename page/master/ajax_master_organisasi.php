<?php
/**
 * SIMFONI - ajax_master_organisasi.php
 * 
 * Master data management - ajax_master_organisasi.
 * 
 * @filename    ajax_master_organisasi.php
 * @description Master data management - ajax_master_organisasi
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

require_once __DIR__ . '/../../lib/config.php';
require_once __DIR__ . '/../../lib/role_auth.php';

// Set header untuk JSON response (default)
header('Content-Type: application/json');

// Check authentication
if (!isset($is_authenticated) || !$is_authenticated) {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['user_id']) && !isset($_SESSION['username'])) {
        echo json_encode(['success' => false, 'message' => 'Tidak terautentikasi']);
        exit;
    }
}

// Check database connection
if (!$db) {
    echo json_encode(['success' => false, 'message' => 'Database tidak terhubung']);
    exit;
}

// Check POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Method tidak diizinkan']);
    exit;
}

// Get action parameter
$action = $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'load_modal':
            loadModalContent();
            break;
            
        case 'load_edit_form':
            loadEditForm();
            break;
            
        case 'load_add_form':
            loadAddForm();
            break;
            
        case 'save_edit':
            saveEdit();
            break;
            
        case 'save_add':
            saveAdd();
            break;
            
        case 'delete':
            deleteItem();
            break;
            
        default:
            throw new Exception('Action tidak dikenal');
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}

function loadModalContent() {
    global $db;
    
    $type = $_POST['type'] ?? '';
    $opd_id = $_POST['opd_id'] ?? '';
    
    // Set content type to HTML for modal content
    header('Content-Type: text/html; charset=utf-8');
    
    switch ($type) {
        case 'uk':
            loadUKModal($opd_id);
            break;
        case 'up':
            loadUPModal($opd_id);
            break;
        case 'users':
            loadUsersModal($opd_id);
            break;
        default:
            echo '<div class="alert alert-danger">Tipe data tidak dikenal</div>';
    }
}

function loadUKModal($opd_id) {
    global $db;
    
    // Get UK data for this OPD
    $sql = "SELECT id, nama_unit, aktif FROM unit_kearsipan WHERE opd_id = ? ORDER BY nama_unit";
    $stmt = $db->prepare($sql);
    $stmt->execute([$opd_id]);
    $uk_list = $stmt->fetchAll();
    
    ?>
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="mb-0"><i class="bi bi-archive me-2"></i>Unit Kearsipan</h6>
            <button class="btn btn-primary btn-sm" onclick="addNew('uk')">
                <i class="bi bi-plus-circle me-1"></i>Tambah UK
            </button>
        </div>
        <div class="card-body">
            <?php if (empty($uk_list)): ?>
                <div class="text-center py-4">
                    <i class="bi bi-inbox text-muted fs-1"></i>
                    <p class="text-muted mt-2">Belum ada Unit Kearsipan</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Unit Kearsipan</th>
                                <th>Status</th>
                                <th>Penanggung Jawab</th>
                                <th width="120px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($uk_list as $index => $uk): ?>
                                <?php
                                // Get users untuk UK ini
                                $user_sql = "SELECT u.username, u.nama_lengkap FROM users u 
                                            JOIN user_opd_assignments uoa ON u.id = uoa.user_id 
                                            JOIN unit_kearsipan uk_inner ON uoa.opd_id = uk_inner.opd_id 
                                            WHERE uk_inner.id = ? AND u.status = 'aktif' AND uoa.role_in_opd = 'penanggungjawab_uk'";
                                $user_stmt = $db->prepare($user_sql);
                                $user_stmt->execute([$uk['id']]);
                                $users = $user_stmt->fetchAll();
                                ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><strong><?= htmlspecialchars($uk['nama_unit']) ?></strong></td>
                                    <td>
                                        <?php if ($uk['aktif'] == 1): ?>
                                            <span class="badge bg-success">Aktif</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Tidak Aktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (empty($users)): ?>
                                            <span class="text-muted">Belum ada PJ</span>
                                        <?php else: ?>
                                            <?php foreach ($users as $user): ?>
                                                <span class="badge bg-primary me-1"><?= htmlspecialchars($user['username']) ?></span>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-outline-primary" onclick="editUK(<?= $uk['id'] ?>, '<?= htmlspecialchars($uk['nama_unit'], ENT_QUOTES) ?>')" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-outline-danger" onclick="deleteItem('uk', <?= $uk['id'] ?>, '<?= htmlspecialchars($uk['nama_unit'], ENT_QUOTES) ?>')" title="Hapus">
                                                <i class="bi bi-trash"></i>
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
    <?php
}

function loadUPModal($opd_id) {
    global $db;
    
    // Get UP data for this OPD
    $sql = "SELECT id, nama_unit, aktif FROM unit_pengolah WHERE opd_id = ? ORDER BY nama_unit";
    $stmt = $db->prepare($sql);
    $stmt->execute([$opd_id]);
    $up_list = $stmt->fetchAll();
    
    ?>
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="mb-0"><i class="bi bi-layers me-2"></i>Unit Pengolah</h6>
            <button class="btn btn-success btn-sm" onclick="addNew('up')">
                <i class="bi bi-plus-circle me-1"></i>Tambah UP
            </button>
        </div>
        <div class="card-body">
            <?php if (empty($up_list)): ?>
                <div class="text-center py-4">
                    <i class="bi bi-inbox text-muted fs-1"></i>
                    <p class="text-muted mt-2">Belum ada Unit Pengolah</p>
                </div>
            <?php else: ?>
                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                    <table class="table table-hover">
                        <thead class="sticky-top">
                            <tr>
                                <th>No</th>
                                <th>Nama Unit Pengolah</th>
                                <th>Status</th>
                                <th>Penanggung Jawab</th>
                                <th width="120px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($up_list as $index => $up): ?>
                                <?php
                                // Get users untuk UP ini
                                $user_sql = "SELECT u.username, u.nama_lengkap FROM users u 
                                            JOIN user_opd_assignments uoa ON u.id = uoa.user_id 
                                            JOIN unit_pengolah up_inner ON uoa.opd_id = up_inner.opd_id 
                                            WHERE up_inner.id = ? AND u.status = 'aktif' AND uoa.role_in_opd = 'penanggungjawab_up'";
                                $user_stmt = $db->prepare($user_sql);
                                $user_stmt->execute([$up['id']]);
                                $users = $user_stmt->fetchAll();
                                ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><strong><?= htmlspecialchars($up['nama_unit']) ?></strong></td>
                                    <td>
                                        <?php if ($up['aktif'] == 1): ?>
                                            <span class="badge bg-success">Aktif</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Tidak Aktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (empty($users)): ?>
                                            <span class="text-muted">Belum ada PJ</span>
                                        <?php else: ?>
                                            <?php foreach ($users as $user): ?>
                                                <span class="badge bg-success me-1"><?= htmlspecialchars($user['username']) ?></span>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-outline-primary" onclick="editUP(<?= $up['id'] ?>, '<?= htmlspecialchars($up['nama_unit'], ENT_QUOTES) ?>')" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-outline-danger" onclick="deleteItem('up', <?= $up['id'] ?>, '<?= htmlspecialchars($up['nama_unit'], ENT_QUOTES) ?>')" title="Hapus">
                                                <i class="bi bi-trash"></i>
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
    <?php
}

function loadUsersModal($opd_id) {
    global $db;
    
    // Get users for this OPD
    $sql = "SELECT DISTINCT u.id, u.username, u.nama_lengkap, l.nama_level
            FROM users u 
            LEFT JOIN levels l ON u.level_id = l.id
            LEFT JOIN user_opd_assignments uoa ON u.id = uoa.user_id
            WHERE (uoa.opd_id = ? OR l.nama_level LIKE '%admin%')
            AND u.status = 'aktif'
            ORDER BY l.nama_level, u.nama_lengkap";
    $stmt = $db->prepare($sql);
    $stmt->execute([$opd_id]);
    $users_list = $stmt->fetchAll();
    
    ?>
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="mb-0"><i class="bi bi-people me-2"></i>User OPD</h6>
            <button class="btn btn-info btn-sm" onclick="addNew('user')">
                <i class="bi bi-person-plus me-1"></i>Tambah User
            </button>
        </div>
        <div class="card-body">
            <?php if (empty($users_list)): ?>
                <div class="text-center py-4">
                    <i class="bi bi-people text-muted fs-1"></i>
                    <p class="text-muted mt-2">Belum ada user untuk OPD ini</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Username</th>
                                <th>Nama Lengkap</th>
                                <th>Level</th>
                                <th>UK/UP yang Dipegang</th>
                                <th width="120px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users_list as $index => $user): ?>
                                <?php
                                // Get UK yang dipegang user ini di OPD ini
                                $uk_sql = "SELECT uk.nama_unit FROM user_opd_assignments uoa 
                                          JOIN unit_kearsipan uk ON uoa.opd_id = uk.opd_id 
                                          WHERE uoa.user_id = ? AND uk.opd_id = ? AND uoa.role_in_opd = 'penanggungjawab_uk'";
                                $uk_stmt = $db->prepare($uk_sql);
                                $uk_stmt->execute([$user['id'], $opd_id]);
                                $uk_names = $uk_stmt->fetchAll(PDO::FETCH_COLUMN);
                                
                                // Get UP yang dipegang user ini di OPD ini
                                $up_sql = "SELECT up.nama_unit FROM user_opd_assignments uoa 
                                          JOIN unit_pengolah up ON uoa.opd_id = up.opd_id 
                                          WHERE uoa.user_id = ? AND up.opd_id = ? AND uoa.role_in_opd = 'penanggungjawab_up'";
                                $up_stmt = $db->prepare($up_sql);
                                $up_stmt->execute([$user['id'], $opd_id]);
                                $up_names = $up_stmt->fetchAll(PDO::FETCH_COLUMN);
                                ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><strong><?= htmlspecialchars($user['username']) ?></strong></td>
                                    <td><?= htmlspecialchars($user['nama_lengkap']) ?></td>
                                    <td><span class="badge bg-secondary"><?= htmlspecialchars($user['nama_level']) ?></span></td>
                                    <td>
                                        <?php if (!empty($uk_names)): ?>
                                            <div><strong>UK:</strong> <?= implode(', ', array_map('htmlspecialchars', $uk_names)) ?></div>
                                        <?php endif; ?>
                                        <?php if (!empty($up_names)): ?>
                                            <div><strong>UP:</strong> <?= implode(', ', array_map('htmlspecialchars', $up_names)) ?></div>
                                        <?php endif; ?>
                                        <?php if (empty($uk_names) && empty($up_names)): ?>
                                            <span class="text-muted">Tidak ada tanggung jawab khusus</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button class="btn btn-outline-primary btn-sm" onclick="editUserAccess(<?= $user['id'] ?>, '<?= htmlspecialchars($user['username'], ENT_QUOTES) ?>', <?= $opd_id ?>)" title="Edit Akses">
                                            <i class="bi bi-key"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?php
}

function loadEditForm() {
    global $db;
    
    $type = $_POST['type'] ?? '';
    $id = $_POST['id'] ?? '';
    $opd_id = $_POST['opd_id'] ?? '';
    
    header('Content-Type: text/html; charset=utf-8');
    
    switch ($type) {
        case 'uk':
            loadUKEditForm($id);
            break;
        case 'up':
            loadUPEditForm($id);
            break;
        case 'user_access':
            loadUserAccessEditForm($id, $opd_id);
            break;
        default:
            echo '<div class="alert alert-danger">Tipe form tidak dikenal</div>';
    }
}

function loadUKEditForm($uk_id) {
    global $db;
    
    $stmt = $db->prepare("SELECT * FROM unit_kearsipan WHERE id = ?");
    $stmt->execute([$uk_id]);
    $uk = $stmt->fetch();
    
    if (!$uk) {
        echo '<div class="alert alert-danger">Data UK tidak ditemukan</div>';
        return;
    }
    ?>
    <div class="mb-3">
        <label for="nama_unit" class="form-label">Nama Unit Kearsipan <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="nama_unit" name="nama_unit" value="<?= htmlspecialchars($uk['nama_unit']) ?>" required>
    </div>
    <div class="mb-3">
        <label for="aktif" class="form-label">Status</label>
        <select class="form-select" id="aktif" name="aktif">
            <option value="1" <?= $uk['aktif'] == 1 ? 'selected' : '' ?>>Aktif</option>
            <option value="0" <?= $uk['aktif'] == 0 ? 'selected' : '' ?>>Tidak Aktif</option>
        </select>
    </div>
    <?php
}

function loadUPEditForm($up_id) {
    global $db;
    
    $stmt = $db->prepare("SELECT * FROM unit_pengolah WHERE id = ?");
    $stmt->execute([$up_id]);
    $up = $stmt->fetch();
    
    if (!$up) {
        echo '<div class="alert alert-danger">Data UP tidak ditemukan</div>';
        return;
    }
    ?>
    <div class="mb-3">
        <label for="nama_unit" class="form-label">Nama Unit Pengolah <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="nama_unit" name="nama_unit" value="<?= htmlspecialchars($up['nama_unit']) ?>" required>
    </div>
    <div class="mb-3">
        <label for="aktif" class="form-label">Status</label>
        <select class="form-select" id="aktif" name="aktif">
            <option value="1" <?= $up['aktif'] == 1 ? 'selected' : '' ?>>Aktif</option>
            <option value="0" <?= $up['aktif'] == 0 ? 'selected' : '' ?>>Tidak Aktif</option>
        </select>
    </div>
    <?php
}

function loadUserAccessEditForm($user_id, $opd_id) {
    global $db;
    
    // Get user info
    $user_stmt = $db->prepare("SELECT u.*, l.nama_level FROM users u LEFT JOIN levels l ON u.level_id = l.id WHERE u.id = ?");
    $user_stmt->execute([$user_id]);
    $user = $user_stmt->fetch();
    
    if (!$user) {
        echo '<div class="alert alert-danger">Data user tidak ditemukan</div>';
        return;
    }
    
    // Get UK options for this OPD
    $uk_stmt = $db->prepare("SELECT id, nama_unit FROM unit_kearsipan WHERE opd_id = ? AND aktif = 1 ORDER BY nama_unit");
    $uk_stmt->execute([$opd_id]);
    $uk_options = $uk_stmt->fetchAll();
    
    // Get UP options for this OPD
    $up_stmt = $db->prepare("SELECT id, nama_unit FROM unit_pengolah WHERE opd_id = ? AND aktif = 1 ORDER BY nama_unit");
    $up_stmt->execute([$opd_id]);
    $up_options = $up_stmt->fetchAll();
    
    // Get current user access
    $access_stmt = $db->prepare("
        SELECT 
            CASE WHEN uoa.role_in_opd = 'penanggungjawab_uk' THEN uk.id ELSE NULL END as uk_id,
            CASE WHEN uoa.role_in_opd = 'penanggungjawab_up' THEN up.id ELSE NULL END as up_id
        FROM user_opd_assignments uoa
        LEFT JOIN unit_kearsipan uk ON uoa.opd_id = uk.opd_id AND uoa.role_in_opd = 'penanggungjawab_uk'
        LEFT JOIN unit_pengolah up ON uoa.opd_id = up.opd_id AND uoa.role_in_opd = 'penanggungjawab_up'
        WHERE uoa.user_id = ? AND uoa.opd_id = ?
    ");
    $access_stmt->execute([$user_id, $opd_id]);
    $current_access = $access_stmt->fetchAll();
    
    $current_uk = array_column($current_access, 'uk_id');
    $current_up = array_column($current_access, 'up_id');
    ?>
    <div class="alert alert-info">
        <strong>User:</strong> <?= htmlspecialchars($user['username']) ?> (<?= htmlspecialchars($user['nama_lengkap']) ?>)<br>
        <strong>Level:</strong> <?= htmlspecialchars($user['nama_level']) ?>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Unit Kearsipan yang Ditangani</label>
        <?php if (empty($uk_options)): ?>
            <div class="alert alert-warning">Belum ada Unit Kearsipan untuk OPD ini</div>
        <?php else: ?>
            <?php foreach ($uk_options as $uk): ?>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="uk_ids[]" value="<?= $uk['id'] ?>" 
                           id="uk_<?= $uk['id'] ?>" <?= in_array($uk['id'], $current_uk) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="uk_<?= $uk['id'] ?>">
                        <?= htmlspecialchars($uk['nama_unit']) ?>
                    </label>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Unit Pengolah yang Ditangani</label>
        <?php if (empty($up_options)): ?>
            <div class="alert alert-warning">Belum ada Unit Pengolah untuk OPD ini</div>
        <?php else: ?>
            <div style="max-height: 200px; overflow-y: auto; border: 1px solid #dee2e6; border-radius: 0.375rem; padding: 0.5rem;">
                <?php foreach ($up_options as $up): ?>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="up_ids[]" value="<?= $up['id'] ?>" 
                               id="up_<?= $up['id'] ?>" <?= in_array($up['id'], $current_up) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="up_<?= $up['id'] ?>">
                            <?= htmlspecialchars($up['nama_unit']) ?>
                        </label>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <?php
}

function loadAddForm() {
    global $db;
    
    $type = $_POST['type'] ?? '';
    $opd_id = $_POST['opd_id'] ?? '';
    
    header('Content-Type: text/html; charset=utf-8');
    
    switch ($type) {
        case 'uk':
            ?>
            <div class="mb-3">
                <label for="nama_unit" class="form-label">Nama Unit Kearsipan <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="nama_unit" name="nama_unit" required placeholder="Masukkan nama unit kearsipan">
            </div>
            <div class="mb-3">
                <label for="aktif" class="form-label">Status</label>
                <select class="form-select" id="aktif" name="aktif">
                    <option value="1">Aktif</option>
                    <option value="0">Tidak Aktif</option>
                </select>
            </div>
            <?php
            break;
            
        case 'up':
            ?>
            <div class="mb-3">
                <label for="nama_unit" class="form-label">Nama Unit Pengolah <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="nama_unit" name="nama_unit" required placeholder="Masukkan nama unit pengolah">
            </div>
            <div class="mb-3">
                <label for="aktif" class="form-label">Status</label>
                <select class="form-select" id="aktif" name="aktif">
                    <option value="1">Aktif</option>
                    <option value="0">Tidak Aktif</option>
                </select>
            </div>
            <?php
            break;
            
        case 'user':
            // Get available users (not yet assigned to this OPD)
            $users_stmt = $db->prepare("
                SELECT u.id, u.username, u.nama_lengkap, l.nama_level 
                FROM users u 
                LEFT JOIN levels l ON u.level_id = l.id 
                WHERE u.status = 'aktif' 
                AND u.id NOT IN (
                    SELECT DISTINCT user_id FROM user_opd_assignments WHERE opd_id = ?
                )
                ORDER BY l.nama_level, u.nama_lengkap
            ");
            $users_stmt->execute([$opd_id]);
            $available_users = $users_stmt->fetchAll();
            
            if (empty($available_users)) {
                echo '<div class="alert alert-warning">Semua user sudah terdaftar di OPD ini atau tidak ada user yang tersedia</div>';
                return;
            }
            ?>
            <div class="mb-3">
                <label for="user_id" class="form-label">Pilih User <span class="text-danger">*</span></label>
                <select class="form-select" id="user_id" name="user_id" required>
                    <option value="">-- Pilih User --</option>
                    <?php foreach ($available_users as $user): ?>
                        <option value="<?= $user['id'] ?>">
                            <?= htmlspecialchars($user['username']) ?> - <?= htmlspecialchars($user['nama_lengkap']) ?> (<?= htmlspecialchars($user['nama_level']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php
            break;
            
        default:
            echo '<div class="alert alert-danger">Tipe form tidak dikenal</div>';
    }
}

function saveEdit() {
    global $db;
    
    $type = $_POST['type'] ?? '';
    $id = $_POST['id'] ?? '';
    $opd_id = $_POST['opd_id'] ?? '';
    
    switch ($type) {
        case 'uk':
            $nama_unit = trim($_POST['nama_unit'] ?? '');
            $aktif = $_POST['aktif'] ?? 1;
            
            if (empty($nama_unit)) {
                throw new Exception('Nama Unit Kearsipan harus diisi');
            }
            
            $stmt = $db->prepare("UPDATE unit_kearsipan SET nama_unit = ?, aktif = ? WHERE id = ?");
            $result = $stmt->execute([$nama_unit, $aktif, $id]);
            
            if ($result) {
                echo json_encode(['success' => true, 'message' => 'Unit Kearsipan berhasil diperbarui']);
            } else {
                throw new Exception('Gagal memperbarui Unit Kearsipan');
            }
            break;
            
        case 'up':
            $nama_unit = trim($_POST['nama_unit'] ?? '');
            $aktif = $_POST['aktif'] ?? 1;
            
            if (empty($nama_unit)) {
                throw new Exception('Nama Unit Pengolah harus diisi');
            }
            
            $stmt = $db->prepare("UPDATE unit_pengolah SET nama_unit = ?, aktif = ? WHERE id = ?");
            $result = $stmt->execute([$nama_unit, $aktif, $id]);
            
            if ($result) {
                echo json_encode(['success' => true, 'message' => 'Unit Pengolah berhasil diperbarui']);
            } else {
                throw new Exception('Gagal memperbarui Unit Pengolah');
            }
            break;
            
        case 'user_access':
            $uk_ids = $_POST['uk_ids'] ?? [];
            $up_ids = $_POST['up_ids'] ?? [];
            
            // Begin transaction
            $db->beginTransaction();
            
            try {
                // Delete existing assignments for this user and OPD
                $delete_stmt = $db->prepare("DELETE FROM user_opd_assignments WHERE user_id = ? AND opd_id = ?");
                $delete_stmt->execute([$id, $opd_id]);
                
                // Get current active year
                $year_stmt = $db->prepare("SELECT id FROM tahun WHERE aktif = 1 LIMIT 1");
                $year_stmt->execute();
                $tahun = $year_stmt->fetch(PDO::FETCH_ASSOC);
                $tahun_id = $tahun ? $tahun['id'] : 1;
                
                // Insert new UK assignments (role: penanggungjawab_uk)
                foreach ($uk_ids as $uk_id) {
                    $insert_stmt = $db->prepare("
                        INSERT INTO user_opd_assignments (user_id, opd_id, role_in_opd, tahun_id, created_at, updated_at) 
                        VALUES (?, ?, 'penanggungjawab_uk', ?, NOW(), NOW())
                    ");
                    $insert_stmt->execute([$id, $opd_id, $tahun_id]);
                }
                
                // Insert new UP assignments (role: penanggungjawab_up)
                foreach ($up_ids as $up_id) {
                    $insert_stmt = $db->prepare("
                        INSERT INTO user_opd_assignments (user_id, opd_id, role_in_opd, tahun_id, created_at, updated_at) 
                        VALUES (?, ?, 'penanggungjawab_up', ?, NOW(), NOW())
                    ");
                    $insert_stmt->execute([$id, $opd_id, $tahun_id]);
                }
                
                $db->commit();
                echo json_encode(['success' => true, 'message' => 'Akses user berhasil diperbarui']);
                
            } catch (Exception $e) {
                $db->rollback();
                throw $e;
            }
            break;
            
        default:
            throw new Exception('Tipe edit tidak dikenal');
    }
}

function saveAdd() {
    global $db;
    
    $type = $_POST['type'] ?? '';
    $opd_id = $_POST['opd_id'] ?? '';
    
    switch ($type) {
        case 'uk':
            $nama_unit = trim($_POST['nama_unit'] ?? '');
            $aktif = $_POST['aktif'] ?? 1;
            
            if (empty($nama_unit)) {
                throw new Exception('Nama Unit Kearsipan harus diisi');
            }
            
            $stmt = $db->prepare("INSERT INTO unit_kearsipan (nama_unit, opd_id, aktif) VALUES (?, ?, ?)");
            $result = $stmt->execute([$nama_unit, $opd_id, $aktif]);
            
            if ($result) {
                echo json_encode(['success' => true, 'message' => 'Unit Kearsipan berhasil ditambahkan']);
            } else {
                throw new Exception('Gagal menambahkan Unit Kearsipan');
            }
            break;
            
        case 'up':
            $nama_unit = trim($_POST['nama_unit'] ?? '');
            $aktif = $_POST['aktif'] ?? 1;
            
            if (empty($nama_unit)) {
                throw new Exception('Nama Unit Pengolah harus diisi');
            }
            
            $stmt = $db->prepare("INSERT INTO unit_pengolah (nama_unit, opd_id, aktif) VALUES (?, ?, ?)");
            $result = $stmt->execute([$nama_unit, $opd_id, $aktif]);
            
            if ($result) {
                echo json_encode(['success' => true, 'message' => 'Unit Pengolah berhasil ditambahkan']);
            } else {
                throw new Exception('Gagal menambahkan Unit Pengolah');
            }
            break;
            
        case 'user':
            $user_id = $_POST['user_id'] ?? '';
            
            if (empty($user_id)) {
                throw new Exception('User harus dipilih');
            }
            
            // Check if user already assigned to this OPD
            $check_stmt = $db->prepare("SELECT COUNT(*) FROM user_opd_assignments WHERE user_id = ? AND opd_id = ?");
            $check_stmt->execute([$user_id, $opd_id]);
            if ($check_stmt->fetchColumn() > 0) {
                throw new Exception('User sudah terdaftar di OPD ini');
            }
            
            // Get current active year
            $year_stmt = $db->prepare("SELECT id FROM tahun WHERE aktif = 1 LIMIT 1");
            $year_stmt->execute();
            $tahun = $year_stmt->fetch(PDO::FETCH_ASSOC);
            $tahun_id = $tahun ? $tahun['id'] : 1;
            
            $stmt = $db->prepare("
                INSERT INTO user_opd_assignments (user_id, opd_id, role_in_opd, tahun_id, created_at, updated_at) 
                VALUES (?, ?, 'auditor', ?, NOW(), NOW())
            ");
            $result = $stmt->execute([$user_id, $opd_id, $tahun_id]);
            
            if ($result) {
                echo json_encode(['success' => true, 'message' => 'User berhasil ditambahkan ke OPD']);
            } else {
                throw new Exception('Gagal menambahkan user ke OPD');
            }
            break;
            
        default:
            throw new Exception('Tipe tambah tidak dikenal');
    }
}

function deleteItem() {
    global $db;
    
    $type = $_POST['type'] ?? '';
    $id = $_POST['id'] ?? '';
    
    switch ($type) {
        case 'uk':
            // Check if UK is used by any user (check assignments for this UK's OPD with penanggungjawab_uk role)
            $check_stmt = $db->prepare("
                SELECT COUNT(*) FROM user_opd_assignments uoa
                JOIN unit_kearsipan uk ON uoa.opd_id = uk.opd_id
                WHERE uk.id = ? AND uoa.role_in_opd = 'penanggungjawab_uk'
            ");
            $check_stmt->execute([$id]);
            if ($check_stmt->fetchColumn() > 0) {
                throw new Exception('Unit Kearsipan tidak dapat dihapus karena masih digunakan oleh user');
            }
            
            $stmt = $db->prepare("DELETE FROM unit_kearsipan WHERE id = ?");
            $result = $stmt->execute([$id]);
            
            if ($result) {
                echo json_encode(['success' => true, 'message' => 'Unit Kearsipan berhasil dihapus']);
            } else {
                throw new Exception('Gagal menghapus Unit Kearsipan');
            }
            break;
            
        case 'up':
            // Check if UP is used by any user (check assignments for this UP's OPD with penanggungjawab_up role)
            $check_stmt = $db->prepare("
                SELECT COUNT(*) FROM user_opd_assignments uoa
                JOIN unit_pengolah up ON uoa.opd_id = up.opd_id
                WHERE up.id = ? AND uoa.role_in_opd = 'penanggungjawab_up'
            ");
            $check_stmt->execute([$id]);
            if ($check_stmt->fetchColumn() > 0) {
                throw new Exception('Unit Pengolah tidak dapat dihapus karena masih digunakan oleh user');
            }
            
            $stmt = $db->prepare("DELETE FROM unit_pengolah WHERE id = ?");
            $result = $stmt->execute([$id]);
            
            if ($result) {
                echo json_encode(['success' => true, 'message' => 'Unit Pengolah berhasil dihapus']);
            } else {
                throw new Exception('Gagal menghapus Unit Pengolah');
            }
            break;
            
        default:
            throw new Exception('Tipe hapus tidak dikenal');
    }
}
?>
