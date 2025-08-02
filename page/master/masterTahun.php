<?php
/* ------------------------------------------------------------------
 * Filename: masterTahun.php
 * Description: Tahun management for the SIMFONI ARSIP application
 * Author: Syams Ideris
 * Created: 2025-07-12
 * Version: 1.1.2 (Aktif/Nonaktif by tombol, hanya satu tahun aktif)
 * ------------------------------------------------------------------ */

require_once __DIR__ . '/../../lib/config.php';

// ========== HANDLER CRUD AJAX ==========
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    $action = $_POST['action'];

    try {
        switch ($action) {
            case 'save':
                $id = intval($_POST['id'] ?? 0);
                $nama_tahun = trim($_POST['nama_tahun']);

                // Validasi dasar
                if (empty($nama_tahun)) {
                    echo json_encode(['success' => false, 'msg' => 'Tahun wajib diisi.']);
                    exit;
                }

                // Cek duplikasi nama_tahun
                $cek = $conn->prepare("SELECT COUNT(*) FROM tahun WHERE nama_tahun = ? AND id != ?");
                $cek->execute([$nama_tahun, $id]);
                if ($cek->fetchColumn() > 0) {
                    echo json_encode(['success' => false, 'msg' => 'Tahun sudah terdaftar!']);
                    exit;
                }

                if ($id) {
                    // Update tahun
                    $stmt = $conn->prepare("UPDATE tahun SET nama_tahun=? WHERE id=?");
                    $stmt->execute([$nama_tahun, $id]);
                    $msg = "Tahun berhasil diupdate.";
                } else {
                    // Tambah tahun baru: default tidak aktif
                    $stmt = $conn->prepare("INSERT INTO tahun (nama_tahun, aktif) VALUES (?, 0)");
                    $stmt->execute([$nama_tahun]);
                    $msg = "Tahun berhasil ditambahkan.";
                }
                echo json_encode(['success' => true, 'msg' => $msg]);
                break;

            case 'delete':
                $id = intval($_POST['id'] ?? 0);
                if (!$id) {
                    echo json_encode(['success' => false, 'msg' => 'ID tidak valid.']);
                    exit;
                }
                $stmt = $conn->prepare("DELETE FROM tahun WHERE id=?");
                $stmt->execute([$id]);
                echo json_encode(['success' => true, 'msg' => 'Tahun berhasil dihapus.']);
                break;

            case 'toggle_aktif':
                $id = intval($_POST['id'] ?? 0);
                $tahun = trim($_POST['tahun'] ?? '');
                $aktif = isset($_POST['aktif']) && $_POST['aktif'] == '1' ? 0 : 1; // Toggle
                if (!$id) {
                    echo json_encode(['success' => false, 'msg' => 'ID tidak valid.']);
                    exit;
                }
                if ($aktif == 1) {
                    // Nonaktifkan semua tahun terlebih dahulu
                    $stmt = $conn->prepare("UPDATE tahun SET aktif = 0");
                    $stmt->execute();
                }
                $stmt = $conn->prepare("UPDATE tahun SET aktif=? WHERE id=?");
                $stmt->execute([$aktif, $id]);
                $msg = $aktif ? "Tahun $tahun berhasil diaktifkan. Tahun lain otomatis dinonaktifkan." : "Tahun $tahun berhasil dinonaktifkan.";
                echo json_encode(['success' => true, 'msg' => $msg]);
                break;

            default:
                echo json_encode(['success' => false, 'msg' => 'Aksi tidak dikenal.']);
                break;
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'msg' => 'Terjadi kesalahan pada database: ' . $e->getMessage()]);
    }
    exit;
}

// Fetch tahun
$result = $conn->query("SELECT * FROM tahun ORDER BY nama_tahun ASC");
?>

<!-- DataTables Bootstrap 5 CSS & JS CDN -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" />
<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<main class="d-flex align-items-center justify-content-center py-2 px-4">
    <section class="w-100" style="max-width: 1200px;">
        <div class="bg-white p-5">
            <h2 class="fs-4 fw-bold text-dark mb-4 text-center">Daftar Tahun</h2>
            <button class="btn btn-primary mb-3 btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#addTahun">Tambah</button>
            <table id="tahunTable" class="table table-striped table-bordered">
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
                                    <button class="btn btn-success btn-sm btn-toggle-aktif"
                                        data-id="<?php echo $row['id']; ?>"
                                        data-tahun="<?php echo htmlspecialchars($row['nama_tahun']); ?>"
                                        data-aktif="1">Aktif</button>
                                <?php else: ?>
                                    <button class="btn btn-secondary btn-sm btn-toggle-aktif"
                                        data-id="<?php echo $row['id']; ?>"
                                        data-tahun="<?php echo htmlspecialchars($row['nama_tahun']); ?>"
                                        data-aktif="0">Tidak Aktif</button>
                                <?php endif; ?>
                            </td>
                            <td style="text-align:center;">
                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editTahun"
                                    data-id="<?php echo $row['id']; ?>"
                                    data-nama_tahun="<?php echo htmlspecialchars($row['nama_tahun']); ?>">Ubah</button>
                                <button class="btn btn-danger btn-sm btn-delete" data-id="<?php echo $row['id']; ?>">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<!-- Modal Tambah Tahun -->
<div class="modal fade" id="addTahun" tabindex="-1" aria-labelledby="addTahunLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formAddTahun">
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
            <form id="formEditTahun">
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
    $(document).ready(function() {
        $('#tahunTable').DataTable();

        // Populate edit modal
        $('#editTahun').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            var id = button.data('id');
            var nama_tahun = button.data('nama_tahun');

            var modal = $(this);
            modal.find('#edit_id').val(id);
            modal.find('#edit_tahun').val(nama_tahun);
        });

        // Toggle Aktif/Nonaktif
        $('#tahunTable').on('click', '.btn-toggle-aktif', function() {
            const id = $(this).data('id');
            const tahun = $(this).data('tahun');
            const aktif = $(this).data('aktif');
            const statusBaru = aktif == '1' ? 'menonaktifkan' : 'mengaktifkan';
            Swal.fire({
                title: 'Konfirmasi',
                text: `Meng${statusBaru} tahun akan berakibat pada keseluruhan jadwal Evaluasi Kearsipan tahun tersebut. Anda yakin akan ${statusBaru} tahun ${tahun}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: `Ya, ${statusBaru}`,
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: 'page/master/masterTahun.php',
                        type: 'POST',
                        data: { action: 'toggle_aktif', id: id, tahun: tahun, aktif: aktif },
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
                            Swal.fire('Error!', 'Terjadi kesalahan pada server.', 'error');
                        }
                    });
                }
            });
        });

        // Handle AJAX request
        function handleAjaxRequest(data) {
            $.ajax({
                url: 'page/master/masterTahun.php',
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

        // Submit Add Tahun form
        $('#formAddTahun').on('submit', function(e) {
            e.preventDefault();
            const formData = $(this).serialize() + '&action=save';
            handleAjaxRequest(formData);
        });

        // Submit Edit Tahun form
        $('#formEditTahun').on('submit', function(e) {
            e.preventDefault();
            const formData = $(this).serialize() + '&action=save';
            handleAjaxRequest(formData);
        });

        // Delete Tahun
        $('#tahunTable').on('click', '.btn-delete', function() {
            const id = $(this).data('id');
            Swal.fire({
                title: 'Anda yakin?',
                text: "Tahun ini akan dihapus secara permanen!",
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
    });
</script>
