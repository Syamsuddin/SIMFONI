<?php
/**
 * SIMFONI - masterUser.php
 * 
 * Master data management - masterUser.
 * 
 * @filename    masterUser.php
 * @description Master data management - masterUser
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

// Menggunakan __DIR__ untuk memastikan path selalu benar
require_once __DIR__ . '/../../lib/config.php';
require_once __DIR__ . '/../../lib/user_photo_helper.php';

// Check database connection
if (!$conn || $db_error) {
    die("Database connection failed: " . ($db_error ?? "Unknown error"));
}

// Fetch levels for dropdowns once and store in an array to prevent issues with multiple loops
$levels = $conn->query("SELECT id, nama_level FROM levels ORDER BY nama_level")->fetchAll(PDO::FETCH_ASSOC);

// Check for default level parameter from URL
$default_level = isset($_GET['default_level']) ? trim($_GET['default_level']) : '';
$default_level_id = 0;
if ($default_level) {
    // Find level ID by name
    foreach ($levels as $level) {
        if (strtolower($level['nama_level']) === strtolower($default_level)) {
            $default_level_id = $level['id'];
            break;
        }
    }
}

// Initialize notification variables
$success_message = '';
$error_message = '';

// ========== HANDLER CRUD ==========
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    try {
        switch ($action) {
            case 'save':
                $id = intval($_POST['id'] ?? 0);
                $username = trim($_POST['username']);
                $nama_lengkap = trim($_POST['nama_lengkap']);
                $level_id = intval($_POST['level_id']);
                $status = $_POST['status'];

                // Validasi wajib
                if (empty($username) || empty($nama_lengkap) || empty($level_id)) {
                    $error_message = 'Semua field wajib diisi.';
                } else {
                    // Cek duplikasi username
                    $cek = $conn->prepare("SELECT COUNT(*) FROM users WHERE username = ? AND id != ?");
                    $cek->execute([$username, $id]);
                    if ($cek->fetchColumn() > 0) {
                        $error_message = 'Username sudah terdaftar!';
                    } else {
                        if ($id) {
                            // Update user
                            $stmt = $conn->prepare("UPDATE users SET username=?, nama_lengkap=?, level_id=?, status=? WHERE id=?");
                            $stmt->execute([$username, $nama_lengkap, $level_id, $status, $id]);
                            $success_message = "Data user berhasil diupdate.";
                        } else {
                            // Add user dengan password default
                            $password_hash = password_hash('rahasia123', PASSWORD_DEFAULT);
                            $stmt = $conn->prepare("INSERT INTO users (username, password_hash, nama_lengkap, level_id, status) VALUES (?, ?, ?, ?, ?)");
                            $stmt->execute([$username, $password_hash, $nama_lengkap, $level_id, $status]);
                            $success_message = "Data user berhasil ditambahkan dengan password default: rahasia123";
                        }
                    }
                }
                break;

            case 'delete':
                $id = intval($_POST['id'] ?? 0);
                if (!$id) {
                    $error_message = 'ID tidak valid.';
                } else {
                    // Mulai transaction untuk memastikan data consistency
                    $conn->beginTransaction();
                    try {
                        // Hapus assignments terlebih dahulu (foreign key constraint)
                        $stmt_assignments = $conn->prepare("DELETE FROM user_opd_assignments WHERE user_id = ?");
                        $stmt_assignments->execute([$id]);
                        $deleted_assignments = $stmt_assignments->rowCount();
                        
                        // Hapus user
                        $stmt_user = $conn->prepare("DELETE FROM users WHERE id = ?");
                        $stmt_user->execute([$id]);
                        
                        $conn->commit();
                        $success_message = "Data user berhasil dihapus" . 
                                         ($deleted_assignments > 0 ? " (termasuk {$deleted_assignments} penugasan)" : "") . ".";
                    } catch (Exception $e) {
                        $conn->rollBack();
                        $error_message = 'Gagal menghapus user: ' . $e->getMessage();
                    }
                }
                break;

            case 'reset_password':
                $id = intval($_POST['id'] ?? 0);
                if (!$id) {
                    $error_message = 'ID tidak valid.';
                } else {
                    $password_hash = password_hash('rahasia123', PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("UPDATE users SET password_hash=? WHERE id=?");
                    $stmt->execute([$password_hash, $id]);
                    $success_message = 'Password user berhasil direset ke: rahasia123';
                }
                break;

            default:
                $error_message = 'Aksi tidak dikenal.';
                break;
        }
    } catch (PDOException $e) {
        $error_message = 'Terjadi kesalahan pada database: ' . $e->getMessage();
    }
}

// Fetch users with assignment count
$result = $conn->query("
    SELECT users.*, 
           levels.nama_level,
           COUNT(uoa.id) as total_assignments,
           users.photo_profile
    FROM users 
    LEFT JOIN levels ON users.level_id = levels.id 
    LEFT JOIN user_opd_assignments uoa ON users.id = uoa.user_id
    GROUP BY users.id, users.username, users.nama_lengkap, users.level_id, users.status, users.created_at, users.updated_at, users.photo_profile, levels.nama_level
    ORDER BY users.nama_lengkap ASC
");
?>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.27/dist/sweetalert2.all.min.js"></script>

<style>
/* Master Header Styling */
.master-auditor-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 25px;
}

/* Filter Section Styling */
.filter-section {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 20px;
    border-left: 4px solid #0d6efd;
}

.input-group .form-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
}

#filterInfo {
    animation: slideDown 0.3s ease-out;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Table responsive improvements */
@media (max-width: 768px) {
    .col-md-6 {
        margin-bottom: 10px;
    }
    
    .d-flex.gap-2 {
        flex-wrap: wrap;
    }
    
    .input-group {
        max-width: 100% !important;
    }
}

/* Status badges styling */
.badge {
    font-size: 0.75em;
}

/* Button hover effects */
.btn-sm:hover {
    transform: translateY(-1px);
    transition: all 0.2s ease;
}
</style>

<main class="d-flex align-items-center justify-content-center py-2 px-4">
    <section class="w-100" style="max-width: 1200px;">
        <div class="bg-white p-5">
            <!-- Notification messages -->
            <?php if (!empty($success_message)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($success_message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <!-- Header Section -->
            <div class="master-auditor-header">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h3 class="mb-2">
                            <i class="bi bi-people-fill me-2"></i>
                            Master Data User
                        </h3>
                        <p class="mb-0">Kelola dan pantau semua pengguna dalam sistem SIMFONI</p>
                    </div>
                    <div class="text-end">
                        <div class="badge bg-light text-dark fs-6 px-3 py-2">
                            Total: <?php 
                                $total_users = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
                                echo $total_users;
                            ?> User
                        </div>
                    </div>
                </div>
            </div>

            <?php if (!empty($error_message)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($error_message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <!-- Statistics Section -->
            <div class="row mb-3">
                <div class="col-12">
                    <div class="alert alert-light border">
                        <div class="row text-center">
                            <div class="col-md-3">
                                <i class="bi bi-people-fill text-primary"></i>
                                <strong class="d-block">Total User</strong>
                                <span class="badge bg-primary"><?php 
                                    $total_users = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
                                    echo $total_users;
                                ?></span>
                            </div>
                            <div class="col-md-3">
                                <i class="bi bi-check-circle-fill text-success"></i>
                                <strong class="d-block">User Aktif</strong>
                                <span class="badge bg-success"><?php 
                                    $active_users = $conn->query("SELECT COUNT(*) FROM users WHERE status = 'aktif'")->fetchColumn();
                                    echo $active_users;
                                ?></span>
                            </div>
                            <div class="col-md-3">
                                <i class="bi bi-x-circle-fill text-danger"></i>
                                <strong class="d-block">User Nonaktif</strong>
                                <span class="badge bg-danger"><?php 
                                    $inactive_users = $conn->query("SELECT COUNT(*) FROM users WHERE status = 'nonaktif'")->fetchColumn();
                                    echo $inactive_users;
                                ?></span>
                            </div>
                            <div class="col-md-3">
                                <i class="bi bi-diagram-3-fill text-info"></i>
                                <strong class="d-block">Total Level</strong>
                                <span class="badge bg-info"><?php echo count($levels); ?></span>
                            </div>
                        </div>
                        
                        <!-- Level Breakdown -->
                        <hr class="my-2">
                        <div class="row">
                            <div class="col-12">
                                <small class="text-muted d-block mb-2"><strong>Breakdown by Level:</strong></small>
                                <div class="d-flex flex-wrap gap-2 justify-content-center">
                                    <?php
                                    // Get level statistics
                                    $level_stats = $conn->query("
                                        SELECT l.nama_level, COUNT(u.id) as user_count 
                                        FROM levels l 
                                        LEFT JOIN users u ON l.id = u.level_id 
                                        GROUP BY l.id, l.nama_level 
                                        ORDER BY user_count DESC, l.nama_level
                                    ")->fetchAll(PDO::FETCH_ASSOC);
                                    
                                    $colors = ['primary', 'success', 'warning', 'info', 'secondary'];
                                    foreach ($level_stats as $index => $stat):
                                        $color = $colors[$index % count($colors)];
                                    ?>
                                        <span class="badge bg-<?= $color ?> me-1">
                                            <?= htmlspecialchars($stat['nama_level']) ?>: <?= $stat['user_count'] ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Filter Section -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#addUser">
                        <i class="bi bi-plus-circle me-1"></i>Tambah User
                    </button>
                </div>
                <div class="col-md-6">
                    <div class="d-flex gap-2 justify-content-end">
                        <div class="input-group" style="max-width: 300px;">
                            <span class="input-group-text">
                                <i class="bi bi-funnel"></i>
                            </span>
                            <select class="form-select" id="levelFilter" onchange="filterByLevel()">
                                <option value="">Semua Level</option>
                                <?php foreach ($levels as $level): ?>
                                    <option value="<?php echo htmlspecialchars($level['nama_level']); ?>">
                                        <?php echo htmlspecialchars($level['nama_level']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button class="btn btn-outline-secondary btn-sm" onclick="resetFilter()" title="Reset Filter">
                            <i class="bi bi-arrow-clockwise"></i>
                        </button>
                    </div>
                </div>
            </div>
            <table id="userTable" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th align="center">No</th>
                        <th>Foto</th>
                        <th>Username</th>
                        <th>Nama Lengkap</th>
                        <th>Level</th>
                        <th>Status</th>
                        <th align="center">Penugasan</th>
                        <th align="center" width="300px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    while ($row = $result->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td align="center"><?php echo $no++; ?></td>
                            <td align="center"><?php echo getTableAvatar($row['photo_profile'], $row['nama_lengkap']); ?></td>
                            <td align="center"><?php echo htmlspecialchars($row['username']); ?></td>
                            <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                            <td align="center"><?php echo htmlspecialchars($row['nama_level']); ?></td>
                            <td align="center">
                                <?php if ($row['status'] == 'aktif'): ?>
                                    <span class="badge bg-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td align="center">
                                <?php if ($row['total_assignments'] > 0): ?>
                                    <span class="badge bg-info"><?= $row['total_assignments'] ?> OPD</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Belum ditugaskan</span>
                                <?php endif; ?>
                            </td>
                            <td align="center">
                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editUser"
                                    onclick="editUser(<?= $row['id']; ?>, '<?= addslashes(htmlspecialchars($row['username'])); ?>', '<?= addslashes(htmlspecialchars($row['nama_lengkap'])); ?>', <?= $row['level_id']; ?>, '<?= addslashes(htmlspecialchars($row['status'])); ?>')">Ubah</button>
                                <?php if ($row['total_assignments'] > 0): ?>
                                <button class="btn btn-info btn-sm" title="Lihat Penugasan" 
                                        onclick="showUserAssignments(<?= $row['id']; ?>, '<?= addslashes(htmlspecialchars($row['nama_lengkap'])); ?>')">
                                    <i class="bi bi-list-task"></i>
                                </button>
                                <?php endif; ?>
                                <form method="POST" action="" style="display:inline;" id="deleteForm<?= $row['id']; ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                    <button type="button" class="btn btn-danger btn-sm" 
                                            onclick="confirmDelete('<?= addslashes(htmlspecialchars($row['nama_lengkap'])); ?>', <?= $row['id']; ?>)">Hapus</button>
                                </form>
                                <form method="POST" action="" style="display:inline;" id="resetPasswordForm<?= $row['id']; ?>">
                                    <input type="hidden" name="action" value="reset_password">
                                    <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                    <button type="button" class="btn btn-info btn-sm" 
                                            onclick="confirmResetPassword('<?= addslashes(htmlspecialchars($row['nama_lengkap'])); ?>', <?= $row['id']; ?>)">Reset Password</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<!-- Add User Modal -->
<div class="modal fade" id="addUser" tabindex="-1" aria-labelledby="addUserLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="">
                <input type="hidden" name="action" value="save">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="addUserLabel">Tambah User Simfoni</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table">
                        <tbody>
                            <tr>
                                <td><label for="username" class="form-label">Username</label></td>
                                <td><input type="text" class="form-control" id="username" name="username" required></td>
                            </tr>
                            <tr>
                                <td><label for="nama_lengkap" class="form-label">Nama Lengkap</label></td>
                                <td><input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required></td>
                            </tr>
                            <tr>
                                <td><label for="level_id" class="form-label">Level</label></td>
                                <td>
                                    <select class="form-select" id="level_id" name="level_id" required>
                                        <option value="">Pilih Level User...</option>
                                        <?php foreach ($levels as $level): ?>
                                            <option value="<?php echo $level['id']; ?>" 
                                                    <?php echo ($default_level_id == $level['id']) ? 'selected' : ''; ?>
                                                    title="<?php echo ucfirst($level['nama_level']); ?>">
                                                <?php echo htmlspecialchars($level['nama_level']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <small class="form-text text-muted">Level menentukan hak akses user dalam sistem</small>
                                </td>
                            </tr>
                            <tr>
                                <td><label for="status" class="form-label">Status</label></td>
                                <td>
                                    <select class="form-select" id="status" name="status">
                                        <option value="aktif">Aktif</option>
                                        <option value="nonaktif">Nonaktif</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <div class="alert alert-info mb-0">
                                        <i class="bi bi-info-circle me-2"></i>
                                        <strong>Info:</strong> User baru akan dibuat dengan password default: <code>rahasia123</code>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUser" tabindex="-1" aria-labelledby="editUserLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="">
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="editUserLabel">Ubah User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table">
                        <tbody>
                            <tr>
                                <td><label for="username" class="form-label">Username</label></td>
                                <td><input type="text" class="form-control" id="edit_username" name="username" required></td>
                            </tr>
                            <tr>
                                <td><label for="nama_lengkap" class="form-label">Nama Lengkap</label></td>
                                <td><input type="text" class="form-control" id="edit_nama_lengkap" name="nama_lengkap" required></td>
                            </tr>
                            <tr>
                                <td><label for="edit_level_id" class="form-label">Level</label></td>
                                <td>
                                    <select class="form-select" id="edit_level_id" name="level_id" required>
                                        <?php foreach ($levels as $level): ?>
                                            <option value="<?php echo $level['id']; ?>" 
                                                    title="<?php echo ucfirst($level['nama_level']); ?>">
                                                <?php echo htmlspecialchars($level['nama_level']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <small class="form-text text-muted">Mengubah level akan mempengaruhi hak akses user</small>
                                </td>
                            </tr>
                            <tr>
                                <td><label for="status" class="form-label">Status</label></td>
                                <td>
                                    <select class="form-select" id="edit_status" name="status">
                                        <option value="aktif">Aktif</option>
                                        <option value="nonaktif">Nonaktif</option>
                                    </select>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#userTable').DataTable();
});

// Function to populate edit modal
function editUser(id, username, nama_lengkap, level_id, status) {
    console.log('Edit User function called with ID:', id, 'Username:', username, 'Nama:', nama_lengkap, 'Level:', level_id, 'Status:', status);
    $('#edit_id').val(id);
    $('#edit_username').val(username);
    $('#edit_nama_lengkap').val(nama_lengkap);
    $('#edit_level_id').val(level_id);
    $('#edit_status').val(status);
}

// Function to show user assignments
function showUserAssignments(userId, userName) {
    // Simple alert for now - can be enhanced with modal later
    Swal.fire({
        icon: 'info',
        title: 'Penugasan User',
        html: `
            <div style="text-align: left;">
                <strong>Melihat penugasan untuk:</strong> ${userName}
                <br><br>
                Fitur ini akan menampilkan detail penugasan user di OPD terkait.
                <br><br>
                <em>(Dapat dikembangkan dengan modal popup yang menampilkan data dari user_opd_assignments)</em>
            </div>
        `,
        confirmButtonText: 'OK',
        confirmButtonColor: '#0d6efd'
    });
    
    // TODO: Implement modal popup with assignment details
    // Can fetch data via AJAX and display in modal
    console.log('Show assignments for user ID:', userId, 'Name:', userName);
}

// Function to filter table by level
function filterByLevel() {
    const selectedLevel = document.getElementById('levelFilter').value.toLowerCase();
    const table = document.getElementById('userTable');
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
    let visibleCount = 0;
    
    for (let i = 0; i < rows.length; i++) {
        const levelCell = rows[i].getElementsByTagName('td')[3]; // Level column (index 3)
        
        if (levelCell) {
            const levelText = levelCell.textContent.toLowerCase().trim();
            
            if (selectedLevel === '' || levelText.includes(selectedLevel)) {
                rows[i].style.display = '';
                visibleCount++;
                // Update row number
                const noCell = rows[i].getElementsByTagName('td')[0];
                if (noCell) {
                    noCell.textContent = visibleCount;
                }
            } else {
                rows[i].style.display = 'none';
            }
        }
    }
    
    // Show info about filtered results
    updateFilterInfo(visibleCount, rows.length);
}

// Function to reset filter
function resetFilter() {
    document.getElementById('levelFilter').value = '';
    const table = document.getElementById('userTable');
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
    
    for (let i = 0; i < rows.length; i++) {
        rows[i].style.display = '';
        // Reset row numbers
        const noCell = rows[i].getElementsByTagName('td')[0];
        if (noCell) {
            noCell.textContent = i + 1;
        }
    }
    
    // Remove filter info
    removeFilterInfo();
}

// Function to update filter info
function updateFilterInfo(visibleCount, totalCount) {
    // Remove existing filter info
    removeFilterInfo();
    
    if (visibleCount < totalCount) {
        const table = document.getElementById('userTable');
        const filterInfo = document.createElement('div');
        filterInfo.id = 'filterInfo';
        filterInfo.className = 'alert alert-info mt-2 mb-0';
        filterInfo.innerHTML = `
            <i class="bi bi-info-circle me-2"></i>
            Menampilkan <strong>${visibleCount}</strong> dari <strong>${totalCount}</strong> user
            <button type="button" class="btn-close float-end" onclick="resetFilter()" aria-label="Reset Filter"></button>
        `;
        table.parentNode.insertBefore(filterInfo, table.nextSibling);
    }
}

// Function to remove filter info
function removeFilterInfo() {
    const existingInfo = document.getElementById('filterInfo');
    if (existingInfo) {
        existingInfo.remove();
    }
}

// Function to confirm delete user with SweetAlert2
function confirmDelete(userName, userId) {
    Swal.fire({
        icon: 'warning',
        title: '⚠️ PERINGATAN',
        html: `
            <div style="text-align: left; line-height: 1.6;">
                Menghapus user ini akan juga menghapus <strong>SEMUA penugasan terkait!</strong>
                <br><br>
                Apakah Anda yakin ingin menghapus user <strong>${userName}</strong>?
                <br><br>
                <span style="color: #dc3545; font-weight: bold;">Aksi ini tidak dapat dibatalkan!</span>
            </div>
        `,
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        focusCancel: true
    }).then((result) => {
        if (result.isConfirmed) {
            // Submit the form
            document.getElementById('deleteForm' + userId).submit();
        }
    });
}

// Function to confirm reset password with SweetAlert2
function confirmResetPassword(userName, userId) {
    Swal.fire({
        icon: 'question',
        title: 'Reset Password',
        html: `
            <div style="text-align: left; line-height: 1.6;">
                Reset password untuk <strong>${userName}</strong>?
                <br><br>
                <span style="color: #0d6efd; font-weight: bold;">Password akan direset ke: rahasia123</span>
            </div>
        `,
        showCancelButton: true,
        confirmButtonColor: '#0d6efd',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Reset!',
        cancelButtonText: 'Batal',
        focusCancel: true
    }).then((result) => {
        if (result.isConfirmed) {
            // Submit the form
            document.getElementById('resetPasswordForm' + userId).submit();
        }
    });
}
</script>
