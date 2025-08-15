<?php
/**
 * SIMFONI - masterTahun.php
 * 
 * Master data management - masterTahun.
 * 
 * @filename    masterTahun.php
 * @description Master data management - masterTahun
 * @author      Syams
 * @created     August 11, 2025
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
    } catch (Exception $e) {
        error_log("Auth initialization error: " . $e->getMessage());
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
                $nama_tahun = trim($_POST['nama_tahun']);

                // Validasi dasar
                if (empty($nama_tahun)) {
                    $error_message = 'Tahun wajib diisi.';
                } else {
                    // Cek duplikasi nama_tahun
                    $cek = $conn->prepare("SELECT COUNT(*) FROM tahun WHERE nama_tahun = ? AND id != ?");
                    $cek->execute([$nama_tahun, $id]);
                    if ($cek->fetchColumn() > 0) {
                        $error_message = 'Tahun sudah terdaftar!';
                    } else {
                        if ($id) {
                            // Update tahun
                            $stmt = $conn->prepare("UPDATE tahun SET nama_tahun=? WHERE id=?");
                            $stmt->execute([$nama_tahun, $id]);
                            $success_message = "Tahun berhasil diupdate.";
                        } else {
                            // Tambah tahun baru: default tidak aktif
                            $stmt = $conn->prepare("INSERT INTO tahun (nama_tahun, aktif) VALUES (?, 0)");
                            $stmt->execute([$nama_tahun]);
                            $success_message = "Tahun berhasil ditambahkan.";
                        }
                    }
                }
                break;

            case 'delete':
                $id = intval($_POST['id'] ?? 0);
                if (!$id) {
                    $error_message = 'ID tidak valid.';
                } else {
                    $stmt = $conn->prepare("DELETE FROM tahun WHERE id=?");
                    $stmt->execute([$id]);
                    $success_message = 'Tahun berhasil dihapus.';
                }
                break;

            case 'toggle_aktif':
                $id = intval($_POST['id'] ?? 0);
                $tahun = trim($_POST['tahun'] ?? '');
                $aktif = isset($_POST['aktif']) && $_POST['aktif'] == '1' ? 0 : 1; // Toggle
                if (!$id) {
                    $error_message = 'ID tidak valid.';
                } else {
                    if ($aktif == 1) {
                        // Nonaktifkan semua tahun terlebih dahulu
                        $stmt = $conn->prepare("UPDATE tahun SET aktif = 0");
                        $stmt->execute();
                    }
                    $stmt = $conn->prepare("UPDATE tahun SET aktif=? WHERE id=?");
                    $stmt->execute([$aktif, $id]);
                    
                    // Refresh system context when tahun aktif changes
                    if ($auth && $aktif == 1) {
                        $auth->refreshSystemContext();
                    }
                    
                    $success_message = $aktif ? "Tahun $tahun berhasil diaktifkan. Tahun lain otomatis dinonaktifkan." : "Tahun $tahun berhasil dinonaktifkan.";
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

// Fetch tahun
try {
    $result = $conn->query("SELECT * FROM tahun ORDER BY nama_tahun ASC");
    if (!$result) {
        throw new Exception("Query failed");
    }
} catch (Exception $e) {
    die("Error fetching data: " . $e->getMessage());
}
?>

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
            
            <h2 class="fs-4 fw-bold text-dark mb-4 text-center">Daftar Tahun</h2>
            
            <button class="btn btn-primary mb-3 btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#addTahun">Tambah</button>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th style="width: 5%; text-align:center;">No</th>
                            <th style="text-align:center;">Tahun</th>
                            <th style="text-align:center;">Status</th>
                            <th style="width: 15%; text-align:center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php $no = 1;
                    while ($row = $result->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td style="text-align:center;"><?php echo $no++; ?></td>
                            <td style="text-align:center;"><?php echo htmlspecialchars($row['nama_tahun']); ?></td>
                            <td style="text-align:center;">
                                <?php if ($row['aktif'] == 1): ?>
                                    <form method="POST" action="" style="display:inline;" onsubmit="return confirm('Menonaktifkan tahun akan berakibat pada keseluruhan jadwal Evaluasi Kearsipan tahun tersebut. Anda yakin akan menonaktifkan tahun <?php echo htmlspecialchars($row['nama_tahun']); ?>?')">
                                        <input type="hidden" name="action" value="toggle_aktif">
                                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                        <input type="hidden" name="tahun" value="<?php echo htmlspecialchars($row['nama_tahun']); ?>">
                                        <input type="hidden" name="aktif" value="1">
                                        <button type="submit" class="btn btn-success btn-sm">Aktif</button>
                                    </form>
                                <?php else: ?>
                                    <form method="POST" action="" style="display:inline;" onsubmit="return confirm('Mengaktifkan tahun akan berakibat pada keseluruhan jadwal Evaluasi Kearsipan tahun tersebut. Anda yakin akan mengaktifkan tahun <?php echo htmlspecialchars($row['nama_tahun']); ?>?')">
                                        <input type="hidden" name="action" value="toggle_aktif">
                                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                        <input type="hidden" name="tahun" value="<?php echo htmlspecialchars($row['nama_tahun']); ?>">
                                        <input type="hidden" name="aktif" value="0">
                                        <button type="submit" class="btn btn-secondary btn-sm">Tidak Aktif</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                            <td style="text-align:center;">
                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editTahun"
                                    onclick="editTahun(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars($row['nama_tahun']); ?>')">Ubah</button>
                                <form method="POST" action="" style="display:inline;" onsubmit="return confirm('Anda yakin ingin menghapus tahun ini?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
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

<!-- Modal Tambah Tahun -->
<div class="modal fade" id="addTahun" tabindex="-1" aria-labelledby="addTahunLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="">
                <input type="hidden" name="action" value="save">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="addTahunLabel">Tambah Tahun</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table">
                        <tbody>
                            <tr>
                                <td><label for="nama_tahun" class="form-label">Tahun</label></td>
                                <td><input type="text" class="form-control" id="nama_tahun" name="nama_tahun" required></td>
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

<!-- Modal Edit Tahun -->
<div class="modal fade" id="editTahun" tabindex="-1" aria-labelledby="editTahunLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="">
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="editTahunLabel">Ubah Tahun</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table">
                        <tbody>
                            <tr>
                                <td><label for="edit_tahun" class="form-label">Tahun</label></td>
                                <td><input type="text" class="form-control" id="edit_tahun" name="nama_tahun" required></td>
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
// Function to populate edit modal
function editTahun(id, nama_tahun) {
    console.log('Edit function called with ID:', id, 'Nama:', nama_tahun);
    $('#edit_id').val(id);
    $('#edit_tahun').val(nama_tahun);
}
</script>
