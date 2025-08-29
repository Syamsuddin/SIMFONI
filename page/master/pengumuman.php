<?php
/**
 * SIMFONI - pengumuman.php
 * 
 * Master data management - Pengumuman.
 * 
 * @filename    pengumuman.php
 * @description Master data management - Pengumuman
 * @author      Syams
 * @created     August 18, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

require_once __DIR__ . '/../../lib/config.php';
require_once __DIR__ . '/../../lib/role_auth.php';
require_once __DIR__ . '/../../lib/system_context.php';

// Check database connection
if (!$conn || !$db) {
    die('Koneksi database tidak tersedia.');
}

// Initialize auth for system context refresh
$auth = null;
if (isset($db) && $db !== null) {
    try {
        $auth = new RoleBasedAuth($db);
        // Check admin access
        if (!$auth->isAuthenticated()) {
            header('Location: ../../page/auth/login.php');
            exit;
        }
        
        $user_context = $auth->getCurrentUserContext();
        if (!isset($user_context['level_id']) || $user_context['level_id'] != 1) {
            header('Location: ../../page/404.php');
            exit;
        }
    } catch (Exception $e) {
        error_log("Auth initialization error: " . $e->getMessage());
        die('Error: Authentication failed');
    }
}

// Initialize notification variables
$success_message = '';
$error_message = '';

// Function to generate notifications
function generateNotifications($db, $pengumuman_id, $judul, $konten, $target_user, $user_id) {
    try {
        $users = [];
        switch ($target_user) {
            case 'semua':
                $stmt = $db->prepare("SELECT id FROM users WHERE status = 'aktif'");
                $stmt->execute();
                $users = $stmt->fetchAll(PDO::FETCH_COLUMN);
                break;
            case 'admin':
                $stmt = $db->prepare("SELECT id FROM users WHERE level_id = 1 AND status = 'aktif'");
                $stmt->execute();
                $users = $stmt->fetchAll(PDO::FETCH_COLUMN);
                break;
            case 'auditor':
                $stmt = $db->prepare("SELECT id FROM users WHERE level_id = 2 AND status = 'aktif'");
                $stmt->execute();
                $users = $stmt->fetchAll(PDO::FETCH_COLUMN);
                break;
            case 'pj_uk':
                $stmt = $db->prepare("SELECT id FROM users WHERE level_id = 3 AND status = 'aktif'");
                $stmt->execute();
                $users = $stmt->fetchAll(PDO::FETCH_COLUMN);
                break;
            case 'pj_up':
                $stmt = $db->prepare("SELECT id FROM users WHERE level_id = 4 AND status = 'aktif'");
                $stmt->execute();
                $users = $stmt->fetchAll(PDO::FETCH_COLUMN);
                break;
        }

        if (!empty($users)) {
            $notification_stmt = $db->prepare("
                INSERT INTO notifications (user_id, type, title, content, is_read, created_at) 
                VALUES (?, 'system', ?, ?, FALSE, NOW())
            ");
            
            $short_content = strlen($konten) > 100 ? substr($konten, 0, 100) . '...' : $konten;
            
            foreach ($users as $target_user_id) {
                $notification_stmt->execute([$target_user_id, "📢 {$judul}", $short_content]);
            }
        }
    } catch (Exception $e) {
        error_log("Error generating notifications: " . $e->getMessage());
    }
}

// ========== HANDLER CRUD ==========
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    try {
        switch ($action) {
            case 'save':
                $id = intval($_POST['id'] ?? 0);
                $judul = trim($_POST['judul'] ?? '');
                $konten = trim($_POST['konten'] ?? '');
                $jenis = $_POST['jenis'] ?? 'info';
                $status = $_POST['status'] ?? 'draft';
                $tanggal_mulai = $_POST['tanggal_mulai'] ?? '';
                $tanggal_selesai = $_POST['tanggal_selesai'] ?: null;
                $target_user = $_POST['target_user'] ?? 'semua';
                $prioritas = intval($_POST['prioritas'] ?? 1);
                $tampil_marquee = isset($_POST['tampil_marquee']) ? 1 : 0;

                // Validasi dasar
                if (empty($judul) || empty($konten) || empty($tanggal_mulai)) {
                    $error_message = 'Judul, konten, dan tanggal mulai wajib diisi.';
                } else {
                    if ($id) {
                        // Update pengumuman
                        $stmt = $conn->prepare("UPDATE pengumuman SET judul=?, konten=?, jenis=?, status=?, tanggal_mulai=?, tanggal_selesai=?, target_user=?, prioritas=?, tampil_marquee=?, updated_at=NOW() WHERE id=?");
                        $stmt->execute([$judul, $konten, $jenis, $status, $tanggal_mulai, $tanggal_selesai, $target_user, $prioritas, $tampil_marquee, $id]);
                        $success_message = "Pengumuman berhasil diupdate.";
                    } else {
                        // Tambah pengumuman baru
                        $stmt = $conn->prepare("INSERT INTO pengumuman (judul, konten, jenis, status, tanggal_mulai, tanggal_selesai, target_user, prioritas, tampil_marquee, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                        $stmt->execute([$judul, $konten, $jenis, $status, $tanggal_mulai, $tanggal_selesai, $target_user, $prioritas, $tampil_marquee, $user_context['user_id']]);
                        $success_message = "Pengumuman berhasil ditambahkan.";
                        
                        // Generate notifications jika status aktif
                        if ($status === 'aktif') {
                            $pengumuman_id = $conn->lastInsertId();
                            generateNotifications($db, $pengumuman_id, $judul, $konten, $target_user, $user_context['user_id']);
                        }
                    }
                }
                break;

            case 'delete':
                $id = intval($_POST['id'] ?? 0);
                if (!$id) {
                    $error_message = 'ID tidak valid.';
                } else {
                    $stmt = $conn->prepare("DELETE FROM pengumuman WHERE id=?");
                    $stmt->execute([$id]);
                    $success_message = 'Pengumuman berhasil dihapus.';
                }
                break;

            case 'toggle_status':
                $id = intval($_POST['id'] ?? 0);
                $new_status = $_POST['new_status'] ?? 'nonaktif';
                if (!$id) {
                    $error_message = 'ID tidak valid.';
                } else {
                    $stmt = $conn->prepare("UPDATE pengumuman SET status=?, updated_at=NOW() WHERE id=?");
                    $stmt->execute([$new_status, $id]);
                    $success_message = "Status pengumuman berhasil diubah menjadi {$new_status}.";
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

// Fetch pengumuman
try {
    $result = $conn->query("SELECT p.*, u.nama_lengkap as creator_name FROM pengumuman p LEFT JOIN users u ON p.created_by = u.id ORDER BY p.prioritas DESC, p.created_at DESC");
    if (!$result) {
        throw new Exception("Query failed");
    }
} catch (Exception $e) {
    die("Error fetching data: " . $e->getMessage());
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
</style>

<!-- Bootstrap Alert untuk Notifikasi -->
<?php if (isset($_SESSION['success'])): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <?php echo htmlspecialchars($_SESSION['success']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <?php echo htmlspecialchars($_SESSION['error']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php unset($_SESSION['error']); ?>
<?php endif; ?>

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
            
            <!-- Header Section -->
            <div class="master-auditor-header">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h3 class="mb-2">
                            <i class="bi bi-megaphone-fill me-2"></i>
                            Manajemen Pengumuman
                        </h3>
                        <p class="mb-0">Kelola dan pantau pengumuman sistem untuk pengguna dalam sistem SIMFONI</p>
                    </div>
                    <div class="text-end">
                        <div class="badge bg-light text-dark fs-6 px-3 py-2">
                            Total: <?php 
                                try {
                                    $count_stmt = $conn->prepare("SELECT COUNT(*) FROM announcements");
                                    $count_stmt->execute();
                                    echo $count_stmt->fetchColumn();
                                } catch (Exception $e) {
                                    echo "0";
                                }
                            ?> Pengumuman
                        </div>
                    </div>
                </div>
            </div>
            
            <button class="btn btn-primary mb-3 btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#addPengumuman">Tambah Pengumuman</button>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th style="width: 5%; text-align:center;">No</th>
                            <th style="text-align:center;">Judul</th>
                            <th style="text-align:center;">Jenis</th>
                            <th style="text-align:center;">Target User</th>
                            <th style="text-align:center;">Status</th>
                            <th style="text-align:center;">Tanggal</th>
                            <th style="width: 20%; text-align:center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php $no = 1;
                    while ($row = $result->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td style="text-align:center;"><?php echo $no++; ?></td>
                            <td>
                                <strong><?php echo htmlspecialchars($row['judul']); ?></strong>
                                <br><small class="text-muted"><?php echo htmlspecialchars(substr($row['konten'], 0, 60)); ?>...</small>
                                <?php if ($row['tampil_marquee']): ?>
                                    <br><span class="badge bg-info">Marquee</span>
                                <?php endif; ?>
                            </td>
                            <td style="text-align:center;">
                                <?php
                                $jenis_badges = [
                                    'info' => 'bg-info',
                                    'penting' => 'bg-warning text-dark',
                                    'mendesak' => 'bg-danger'
                                ];
                                $badge_class = $jenis_badges[$row['jenis']] ?? 'bg-secondary';
                                ?>
                                <span class="badge <?php echo $badge_class; ?>"><?php echo ucfirst($row['jenis']); ?></span>
                                <br><small class="text-muted">P<?php echo $row['prioritas']; ?></small>
                            </td>
                            <td style="text-align:center;">
                                <?php
                                $targets = [
                                    'semua' => 'Semua User',
                                    'admin' => 'Admin',
                                    'auditor' => 'Auditor',
                                    'pj_uk' => 'PJ UK',
                                    'pj_up' => 'PJ UP'
                                ];
                                echo $targets[$row['target_user']] ?? ucfirst($row['target_user']);
                                ?>
                            </td>
                            <td style="text-align:center;">
                                <?php if ($row['status'] === 'aktif'): ?>
                                    <form method="POST" action="" style="display:inline;" id="deactivateForm<?= $row['id']; ?>">
                                        <input type="hidden" name="action" value="toggle_status">
                                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                        <input type="hidden" name="new_status" value="nonaktif">
                                        <button type="button" class="btn btn-success btn-sm" 
                                                onclick="confirmDeactivate('<?= htmlspecialchars($row['judul']); ?>', <?= $row['id']; ?>)">Aktif</button>
                                    </form>
                                <?php else: ?>
                                    <form method="POST" action="" style="display:inline;" id="activateForm<?= $row['id']; ?>">
                                        <input type="hidden" name="action" value="toggle_status">
                                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                        <input type="hidden" name="new_status" value="aktif">
                                        <button type="button" class="btn btn-secondary btn-sm" 
                                                onclick="confirmActivate('<?= htmlspecialchars($row['judul']); ?>', <?= $row['id']; ?>)">
                                                <?php echo ucfirst($row['status']); ?>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                            <td style="text-align:center;">
                                <small>
                                    <?php echo date('d/m/Y', strtotime($row['tanggal_mulai'])); ?>
                                    <?php if ($row['tanggal_selesai']): ?>
                                        <br>s/d <?php echo date('d/m/Y', strtotime($row['tanggal_selesai'])); ?>
                                    <?php endif; ?>
                                </small>
                            </td>
                            <td style="text-align:center;">
                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editPengumuman"
                                    onclick="editPengumuman(<?php echo htmlspecialchars(json_encode($row)); ?>)">Ubah</button>
                                <form method="POST" action="" style="display:inline;" id="deleteForm<?= $row['id']; ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    <button type="button" class="btn btn-danger btn-sm" 
                                            onclick="confirmDelete('<?= htmlspecialchars($row['judul']); ?>', <?= $row['id']; ?>)">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            </div>
        </div>
    </section>
</main>

<!-- Modal Tambah Pengumuman -->
<div class="modal fade" id="addPengumuman" tabindex="-1" aria-labelledby="addPengumumanLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="">
                <input type="hidden" name="action" value="save">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="addPengumumanLabel">Tambah Pengumuman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="judul" class="form-label">Judul Pengumuman *</label>
                                <input type="text" class="form-control" id="judul" name="judul" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="jenis" class="form-label">Jenis</label>
                                <select class="form-select" id="jenis" name="jenis">
                                    <option value="info">Info</option>
                                    <option value="penting">Penting</option>
                                    <option value="mendesak">Mendesak</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="konten" class="form-label">Konten Pengumuman *</label>
                        <textarea class="form-control" id="konten" name="konten" rows="4" required></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tanggal_mulai" class="form-label">Tanggal Mulai *</label>
                                <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                                <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="target_user" class="form-label">Target User</label>
                                <select class="form-select" id="target_user" name="target_user">
                                    <option value="semua">Semua User</option>
                                    <option value="admin">Admin</option>
                                    <option value="auditor">Auditor</option>
                                    <option value="pj_uk">PJ UK</option>
                                    <option value="pj_up">PJ UP</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="prioritas" class="form-label">Prioritas</label>
                                <select class="form-select" id="prioritas" name="prioritas">
                                    <option value="1">1 - Normal</option>
                                    <option value="2">2 - Tinggi</option>
                                    <option value="3">3 - Urgent</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="draft">Draft</option>
                                    <option value="aktif">Aktif</option>
                                    <option value="nonaktif">Non Aktif</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="tampil_marquee" id="tampil_marquee">
                            <label class="form-check-label" for="tampil_marquee">
                                Tampilkan di Marquee Footer
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Pengumuman -->
<div class="modal fade" id="editPengumuman" tabindex="-1" aria-labelledby="editPengumumanLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="">
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="editPengumumanLabel">Ubah Pengumuman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="edit_judul" class="form-label">Judul Pengumuman *</label>
                                <input type="text" class="form-control" id="edit_judul" name="judul" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="edit_jenis" class="form-label">Jenis</label>
                                <select class="form-select" id="edit_jenis" name="jenis">
                                    <option value="info">Info</option>
                                    <option value="penting">Penting</option>
                                    <option value="mendesak">Mendesak</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_konten" class="form-label">Konten Pengumuman *</label>
                        <textarea class="form-control" id="edit_konten" name="konten" rows="4" required></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_tanggal_mulai" class="form-label">Tanggal Mulai *</label>
                                <input type="date" class="form-control" id="edit_tanggal_mulai" name="tanggal_mulai" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_tanggal_selesai" class="form-label">Tanggal Selesai</label>
                                <input type="date" class="form-control" id="edit_tanggal_selesai" name="tanggal_selesai">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="edit_target_user" class="form-label">Target User</label>
                                <select class="form-select" id="edit_target_user" name="target_user">
                                    <option value="semua">Semua User</option>
                                    <option value="admin">Admin</option>
                                    <option value="auditor">Auditor</option>
                                    <option value="pj_uk">PJ UK</option>
                                    <option value="pj_up">PJ UP</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="edit_prioritas" class="form-label">Prioritas</label>
                                <select class="form-select" id="edit_prioritas" name="prioritas">
                                    <option value="1">1 - Normal</option>
                                    <option value="2">2 - Tinggi</option>
                                    <option value="3">3 - Urgent</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="edit_status" class="form-label">Status</label>
                                <select class="form-select" id="edit_status" name="status">
                                    <option value="draft">Draft</option>
                                    <option value="aktif">Aktif</option>
                                    <option value="nonaktif">Non Aktif</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="tampil_marquee" id="edit_tampil_marquee">
                            <label class="form-check-label" for="edit_tampil_marquee">
                                Tampilkan di Marquee Footer
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Load SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.27/dist/sweetalert2.all.min.js"></script>

<script>
// SweetAlert2 Toast Configuration
const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer)
        toast.addEventListener('mouseleave', Swal.resumeTimer)
    }
});

// Function to populate edit modal
function editPengumuman(data) {
    console.log('Edit function called with data:', data);
    $('#edit_id').val(data.id);
    $('#edit_judul').val(data.judul);
    $('#edit_konten').val(data.konten);
    $('#edit_jenis').val(data.jenis);
    $('#edit_tanggal_mulai').val(data.tanggal_mulai);
    $('#edit_tanggal_selesai').val(data.tanggal_selesai || '');
    $('#edit_target_user').val(data.target_user);
    $('#edit_prioritas').val(data.prioritas);
    $('#edit_status').val(data.status);
    $('#edit_tampil_marquee').prop('checked', data.tampil_marquee == 1);
}

// Function to confirm deactivate pengumuman
function confirmDeactivate(judulPengumuman, pengumumanId) {
    Swal.fire({
        title: 'Menonaktifkan Pengumuman?',
        html: `
            <div style="text-align: left; line-height: 1.6;">
                <strong>Pengumuman:</strong> ${judulPengumuman}
                <br><br>
                <span style="color: #dc3545; font-weight: bold;">⚠️ PERINGATAN:</span>
                <br>
                Menonaktifkan pengumuman akan menghentikan tampilan pengumuman untuk semua user target.
                <br><br>
                Anda yakin akan menonaktifkan pengumuman <strong>${judulPengumuman}</strong>?
            </div>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ffc107',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Nonaktifkan!',
        cancelButtonText: 'Batal',
        focusCancel: true
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('deactivateForm' + pengumumanId).submit();
        }
    });
}

// Function to confirm activate pengumuman
function confirmActivate(judulPengumuman, pengumumanId) {
    Swal.fire({
        title: 'Mengaktifkan Pengumuman?',
        html: `
            <div style="text-align: left; line-height: 1.6;">
                <strong>Pengumuman:</strong> ${judulPengumuman}
                <br><br>
                <span style="color: #0d6efd; font-weight: bold;">ℹ️ INFORMASI:</span>
                <br>
                Mengaktifkan pengumuman akan:
                <ul class="text-left mt-2" style="display: inline-block;">
                    <li>Menampilkan pengumuman kepada target user</li>
                    <li>Mengirim notifikasi otomatis</li>
                    <li>Menampilkan di marquee (jika dicentang)</li>
                </ul>
                <br>
                Anda yakin akan mengaktifkan pengumuman <strong>${judulPengumuman}</strong>?
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Aktifkan!',
        cancelButtonText: 'Batal',
        focusCancel: true
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('activateForm' + pengumumanId).submit();
        }
    });
}

// Function to confirm delete pengumuman
function confirmDelete(judulPengumuman, pengumumanId) {
    Swal.fire({
        title: 'Hapus Pengumuman?',
        html: `
            <div style="text-align: left; line-height: 1.6;">
                Anda yakin ingin menghapus pengumuman <strong>${judulPengumuman}</strong>?
                <br><br>
                <span style="color: #dc3545; font-weight: bold;">⚠️ PERINGATAN:</span>
                <br>
                Menghapus pengumuman akan:
                <ul class="text-left mt-2" style="display: inline-block;">
                    <li>Menghapus pengumuman dari sistem</li>
                    <li>Menghapus notifikasi terkait</li>
                    <li>Menghilangkan dari marquee</li>
                </ul>
                <br>
                <span style="color: #dc3545; font-weight: bold;">Aksi ini tidak dapat dibatalkan!</span>
            </div>
        `,
        icon: 'error',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        focusCancel: true
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('deleteForm' + pengumumanId).submit();
        }
    });
}

// Set default date to today on page load
document.addEventListener('DOMContentLoaded', function() {
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('tanggal_mulai').value = today;
});
</script>
