<?php
/* ------------------------------------------------------------------
 * Filename: masterUser .php
 * Description: User management for the SIMFONI ARSIP application
 * Author: Syams Ideris
 * Created: 2025-07-12
 * Version: 1.0.0
 * ------------------------------------------------------------------ */

// Menggunakan __DIR__ untuk memastikan path selalu benar
require_once __DIR__ . '/../../lib/config.php';

// Check database connection
if (!$conn || $db_error) {
    die("Database connection failed: " . ($db_error ?? "Unknown error"));
}

// Fetch levels for dropdowns once and store in an array to prevent issues with multiple loops
$levels = $conn->query("SELECT id, nama_level FROM levels ORDER BY nama_level")->fetchAll(PDO::FETCH_ASSOC);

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
           COUNT(uoa.id) as total_assignments
    FROM users 
    LEFT JOIN levels ON users.level_id = levels.id 
    LEFT JOIN user_opd_assignments uoa ON users.id = uoa.user_id
    GROUP BY users.id, users.username, users.nama_lengkap, users.level_id, users.status, users.created_at, users.updated_at, levels.nama_level
    ORDER BY users.nama_lengkap ASC
");
?>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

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
            
            <?php if (!empty($error_message)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($error_message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <h2 class="fs-4 fw-bold text-dark mb-4 text-center">Daftar User</h2>
            <button class="btn btn-primary mb-3 btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#addUser">Tambah</button>
            <table id="userTable" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th align="center">No</th>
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
                                <form method="POST" action="" style="display:inline;" onsubmit="return confirm('⚠️ PERINGATAN: Menghapus user ini akan juga menghapus SEMUA penugasan terkait!\\n\\nApakah Anda yakin ingin menghapus user <?= addslashes(htmlspecialchars($row['nama_lengkap'])); ?>?\\n\\nAksi ini tidak dapat dibatalkan!')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                                <form method="POST" action="" style="display:inline;" onsubmit="return confirm('Reset password untuk <?= addslashes(htmlspecialchars($row['nama_lengkap'])); ?>?\\n\\nPassword akan direset ke: rahasia123')">
                                    <input type="hidden" name="action" value="reset_password">
                                    <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                    <button type="submit" class="btn btn-info btn-sm">Reset Password</button>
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
    alert(`Melihat penugasan untuk: ${userName}\n\nFitur ini akan menampilkan detail penugasan user di OPD terkait.\n\n(Dapat dikembangkan dengan modal popup yang menampilkan data dari user_opd_assignments)`);
    
    // TODO: Implement modal popup with assignment details
    // Can fetch data via AJAX and display in modal
    console.log('Show assignments for user ID:', userId, 'Name:', userName);
}
</script>
