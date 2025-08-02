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

// Fetch levels for dropdowns once and store in an array to prevent issues with multiple loops
$levels = $conn->query("SELECT id, nama_level FROM levels ORDER BY nama_level")->fetchAll(PDO::FETCH_ASSOC);

// ========== HANDLER CRUD AJAX ==========
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    $action = $_POST['action'];

    try {
        switch ($action) {
            case 'save':
                $id = intval($_POST['id'] ?? 0);
                $username = trim($_POST['username']);
                $nama_lengkap = trim($_POST['nama_lengkap']);
                $level_id = intval($_POST['level_id']);
                $status = $_POST['status'];

                // Validasi dasar
                if (empty($username) || empty($nama_lengkap) || empty($level_id)) {
                    echo json_encode(['success' => false, 'msg' => 'Semua field wajib diisi.']);
                    exit;
                }

                // Cek duplikasi username
                $cek = $conn->prepare("SELECT COUNT(*) FROM users WHERE username = ? AND id != ?");
                $cek->execute([$username, $id]);
                if ($cek->fetchColumn() > 0) {
                    echo json_encode(['success' => false, 'msg' => 'Username sudah terdaftar!']);
                    exit;
                }

                if ($id) {
                    // Update user
                    $stmt = $conn->prepare("UPDATE users SET username=?, nama_lengkap=?, level_id=?, status=? WHERE id=?");
                    $stmt->execute([$username, $nama_lengkap, $level_id, $status, $id]);
                    $msg = "User berhasil diupdate.";
                } else {
                    // Add user dengan password default
                    $password = password_hash('simfoniarsip2025#', PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("INSERT INTO users (username, password, nama_lengkap, level_id, status) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$username, $password, $nama_lengkap, $level_id, $status]);
                    $msg = "User berhasil ditambahkan.";
                }
                echo json_encode(['success' => true, 'msg' => $msg]);
                break;

            case 'delete':
                $id = intval($_POST['id'] ?? 0);
                if (!$id) {
                    echo json_encode(['success' => false, 'msg' => 'ID tidak valid.']);
                    exit;
                }
                $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
                $stmt->execute([$id]);
                echo json_encode(['success' => true, 'msg' => 'User berhasil dihapus.']);
                break;

            case 'reset_password':
                $id = intval($_POST['id'] ?? 0);
                if (!$id) {
                    echo json_encode(['success' => false, 'msg' => 'ID tidak valid.']);
                    exit;
                }
                $password = password_hash('simfoniarsip2025#', PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
                $stmt->execute([$password, $id]);
                echo json_encode(['success' => true, 'msg' => 'Password user berhasil direset.']);
                break;

            default:
                echo json_encode(['success' => false, 'msg' => 'Aksi tidak dikenal.']);
                break;
        }
    } catch (PDOException $e) {
        // Log error jika perlu
        echo json_encode(['success' => false, 'msg' => 'Terjadi kesalahan pada database: ' . $e->getMessage()]);
    }
    exit;
}

// Fetch users
$result = $conn->query("SELECT users.*, levels.nama_level FROM users LEFT JOIN levels ON users.level_id = levels.id ORDER BY users.nama_lengkap ASC");
?>

<!-- DataTables Bootstrap 5 CSS & JS CDN -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" />
<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<main class="d-flex align-items-center justify-content-center py-52 px-4">
    <section class="w-100" style="max-width: 1200px;">
        <div class="bg-white p-5">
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
                        <th align="center">Aksi</th>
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
                            <td><?php echo $row['status']; ?></td>
                            <td align=center>
                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editUser"
                                    data-id="<?php echo $row['id']; ?>"
                                    data-username="<?php echo $row['username']; ?>"
                                    data-nama="<?php echo $row['nama_lengkap']; ?>"
                                    data-level="<?php echo $row['level_id']; ?>"
                                    data-status="<?php echo $row['status']; ?>">Ubah</button>
                                <button class="btn btn-danger btn-sm btn-delete" data-id="<?php echo $row['id']; ?>">
                                    Hapus
                                </button>
                                <button class="btn btn-info btn-sm btn-reset-password" data-id="<?php echo $row['id']; ?>">
                                    Reset Password
                                </button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<!-- Add User Modal -->
<div class="modal fade" id="addUser" tabindex="-1" aria-labelledby="addUser Label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formAddUser">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="addUser Label">Tambah User Simfoni</h5>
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
                                        <?php foreach ($levels as $level): ?>
                                            <option value="<?php echo $level['id']; ?>"><?php echo htmlspecialchars($level['nama_level']); ?></option>
                                        <?php endforeach; ?>
                                    </select>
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
<div class="modal fade" id="editUser" tabindex="-1" aria-labelledby="editUser Label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formEditUser">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="editUser Label">Ubah User</h5>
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
                                            <option value="<?php echo $level['id']; ?>"><?php echo htmlspecialchars($level['nama_level']); ?></option>
                                        <?php endforeach; ?>
                                    </select>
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

        // Populate edit modal
        $('#editUser').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            var id = button.data('id');
            var username = button.data('username');
            var nama = button.data('nama');
            var level = button.data('level');
            var status = button.data('status');

            var modal = $(this);
            modal.find('#edit_id').val(id);
            modal.find('#edit_username').val(username);
            modal.find('#edit_nama_lengkap').val(nama);
            modal.find('#edit_level_id').val(level);
            modal.find('#edit_status').val(status);
        });

        // Handle AJAX request
        function handleAjaxRequest(data, successCallback) {
            $.ajax({
                url: 'page/master/masterUser.php',
                type: 'POST',
                data: data,
                dataType: 'json',
                success: function(res) {
                    if (res.success) {
                        Swal.fire('Berhasil!', res.msg, 'success').then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Gagal!', res.msg, 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error!', 'Terjadi kesalahan saat menghubungi server.', 'error');
                }
            });
        }

        // Submit Add User form
        $('#formAddUser').on('submit', function(e) {
            e.preventDefault();
            const formData = $(this).serialize() + '&action=save';
            handleAjaxRequest(formData);
        });

        // Submit Edit User form
        $('#formEditUser').on('submit', function(e) {
            e.preventDefault();
            const formData = $(this).serialize() + '&action=save';
            handleAjaxRequest(formData);
        });

        // Delete User
        $('#userTable').on('click', '.btn-delete', function() {
            const id = $(this).data('id');
            Swal.fire({
                title: 'Anda yakin?',
                text: "User ini akan dihapus secara permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    handleAjaxRequest({ action: 'delete', id: id });
                }
            });
        });

        // Reset Password
        $('#userTable').on('click', '.btn-reset-password', function() {
            const id = $(this).data('id');
            Swal.fire({
                title: 'Reset Password?',
                text: "Password user akan direset ke default Simfoni Arsip.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#17a2b8',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, reset!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    handleAjaxRequest({ action: 'reset_password', id: id });
                }
            });
        });

    });
</script>
