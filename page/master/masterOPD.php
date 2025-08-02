<?php
/* ------------------------------------------------------------------
 * Filename: masterOPD.php
 * Description: Modul master data OPD untuk aplikasi SIMFONI ARSIP
 * Author: (adaptasi pola Syams Ideris)
 * Created: 2025-07-14
 * Version: 1.0.0
 * ------------------------------------------------------------------ */

// Pastikan sudah include config & koneksi
require_once __DIR__ . '/../../lib/config.php';

// ========== Ambil data OPD untuk dropdown/modal/tabel ==========
$opds = $conn->query("
    SELECT o.*, 
           COALESCE(uk.jumlah_uk, 0) as jumlah_uk,
           COALESCE(up.jumlah_up, 0) as jumlah_up
    FROM opd o
    LEFT JOIN (
        SELECT opd_id, COUNT(*) as jumlah_uk 
        FROM unit_kearsipan 
        WHERE aktif = 1 
        GROUP BY opd_id
    ) uk ON o.id = uk.opd_id
    LEFT JOIN (
        SELECT opd_id, COUNT(*) as jumlah_up 
        FROM unit_pengolah 
        WHERE aktif = 1 
        GROUP BY opd_id
    ) up ON o.id = up.opd_id
    ORDER BY o.id ASC
")->fetchAll(PDO::FETCH_ASSOC);

// ========== Handler AJAX CRUD ==========
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    $action = $_POST['action'];

    try {
        switch ($action) {
            case 'save':
                $id = intval($_POST['id'] ?? 0);
                $nama_opd = trim($_POST['nama_opd']);
                $singkatan = trim($_POST['singkatan'] ?? '');
                $alamat = trim($_POST['alamat'] ?? '');

                // Validasi wajib
                if (empty($nama_opd)) {
                    echo json_encode(['success' => false, 'msg' => 'Nama OPD wajib diisi.']);
                    exit;
                }

                // Cek duplikasi nama_opd (unik, case-insensitive)
                $cek = $conn->prepare("SELECT COUNT(*) FROM opd WHERE LOWER(nama_opd) = LOWER(?) AND id != ?");
                $cek->execute([$nama_opd, $id]);
                if ($cek->fetchColumn() > 0) {
                    echo json_encode(['success' => false, 'msg' => 'Nama OPD sudah terdaftar!']);
                    exit;
                }

                if ($id) {
                    // Update
                    $stmt = $conn->prepare("UPDATE opd SET nama_opd=?, singkatan=?, alamat=? WHERE id=?");
                    $stmt->execute([$nama_opd, $singkatan, $alamat, $id]);
                    $msg = "Data OPD berhasil diupdate.";
                } else {
                    // Tambah
                    $stmt = $conn->prepare("INSERT INTO opd (nama_opd, singkatan, alamat) VALUES (?, ?, ?)");
                    $stmt->execute([$nama_opd, $singkatan, $alamat]);
                    $msg = "Data OPD berhasil ditambahkan.";
                }
                echo json_encode(['success' => true, 'msg' => $msg]);
                break;

            case 'delete':
                $id = intval($_POST['id'] ?? 0);
                if (!$id) {
                    echo json_encode(['success' => false, 'msg' => 'ID tidak valid.']);
                    exit;
                }
                $stmt = $conn->prepare("DELETE FROM opd WHERE id=?");
                $stmt->execute([$id]);
                echo json_encode(['success' => true, 'msg' => 'Data OPD berhasil dihapus.']);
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

// Handler untuk mendapatkan detail unit
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action'])) {
    header('Content-Type: application/json');
    $action = $_GET['action'];
    
    try {
        if ($action === 'get_unit_kearsipan') {
            $opd_id = intval($_GET['opd_id'] ?? 0);
            if (!$opd_id) {
                echo json_encode(['success' => false, 'msg' => 'OPD ID tidak valid.']);
                exit;
            }
            
            $stmt = $conn->prepare("
                SELECT id, nama_unit, penanggung_jawab, kontak 
                FROM unit_kearsipan 
                WHERE opd_id = ? AND aktif = 1 
                ORDER BY nama_unit ASC
            ");
            $stmt->execute([$opd_id]);
            $units = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode(['success' => true, 'data' => $units]);
            
        } elseif ($action === 'get_unit_pengolah') {
            $opd_id = intval($_GET['opd_id'] ?? 0);
            if (!$opd_id) {
                echo json_encode(['success' => false, 'msg' => 'OPD ID tidak valid.']);
                exit;
            }
            
            $stmt = $conn->prepare("
                SELECT id, nama_unit, penanggung_jawab, kontak 
                FROM unit_pengolah 
                WHERE opd_id = ? AND aktif = 1 
                ORDER BY nama_unit ASC
            ");
            $stmt->execute([$opd_id]);
            $units = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode(['success' => true, 'data' => $units]);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'msg' => 'Terjadi kesalahan pada database: ' . $e->getMessage()]);
    }
    exit;
}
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
            <h2 class="fs-4 fw-bold text-dark mb-4 text-center">Daftar Organisasi Perangkat Daerah (OPD)</h2>
            <button class="btn btn-primary mb-3 btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#addOPD">Tambah</button>
            <table id="opdTable" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th align="center">No</th>
                        <th>Nama OPD</th>
                        <th>Singkatan</th>
                        <th align="center">Jumlah UK</th>
                        <th align="center">Jumlah UP</th>
                        <th>Alamat</th>
                        <th align="center" width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    foreach ($opds as $row): ?>
                        <tr>
                            <td align="center"><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['nama_opd']); ?></td>
                            <td><?= htmlspecialchars($row['singkatan']); ?></td>
                            <td align="center">
                                <span class="badge bg-primary btn-detail-uk" 
                                      style="cursor: pointer;" 
                                      data-opd-id="<?= $row['id']; ?>" 
                                      data-opd-nama="<?= htmlspecialchars($row['nama_opd']); ?>"
                                      title="Klik untuk melihat detail Unit Kearsipan">
                                    <?= $row['jumlah_uk']; ?>
                                </span>
                            </td>
                            <td align="center">
                                <span class="badge bg-success btn-detail-up" 
                                      style="cursor: pointer;" 
                                      data-opd-id="<?= $row['id']; ?>" 
                                      data-opd-nama="<?= htmlspecialchars($row['nama_opd']); ?>"
                                      title="Klik untuk melihat detail Unit Pengolah">
                                    <?= $row['jumlah_up']; ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($row['alamat']); ?></td>
                            <td align="center">
                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editOPD"
                                    data-id="<?= $row['id']; ?>"
                                    data-nama_opd="<?= htmlspecialchars($row['nama_opd']); ?>"
                                    data-singkatan="<?= htmlspecialchars($row['singkatan']); ?>"
                                    data-alamat="<?= htmlspecialchars($row['alamat']); ?>">Ubah</button>
                                <button class="btn btn-danger btn-sm btn-delete" data-id="<?= $row['id']; ?>">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<!-- Modal Tambah OPD -->
<div class="modal fade" id="addOPD" tabindex="-1" aria-labelledby="addOPDLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formAddOPD">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="addOPDLabel">Tambah OPD</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table">
                        <tbody>
                            <tr>
                                <td><label for="nama_opd" class="form-label">Nama OPD :</label></td>
                                <td><input type="text" class="form-control" id="nama_opd" name="nama_opd" required></td>
                            </tr>
                            <tr>
                                <td><label for="singkatan" class="form-label">Singkatan :</label></td>
                                <td><input type="text" class="form-control" id="singkatan" name="singkatan"></td>
                            </tr>
                            <tr>
                                <td><label for="alamat" class="form-label">Alamat :</label></td>
                                <td><input type="text" class="form-control" id="alamat" name="alamat"></td>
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

<!-- Modal Edit OPD -->
<div class="modal fade" id="editOPD" tabindex="-1" aria-labelledby="editOPDLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formEditOPD">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="editOPDLabel">Ubah OPD</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table">
                        <tbody>
                            <tr>
                                <td><label for="edit_nama_opd" class="form-label">Nama OPD</label></td>
                                <td><input type="text" class="form-control" id="edit_nama_opd" name="nama_opd" required></td>
                            </tr>
                            <tr>
                                <td><label for="edit_singkatan" class="form-label">Singkatan</label></td>
                                <td><input type="text" class="form-control" id="edit_singkatan" name="singkatan"></td>
                            </tr>
                            <tr>
                                <td><label for="edit_alamat" class="form-label">Alamat</label></td>
                                <td><input type="text" class="form-control" id="edit_alamat" name="alamat"></td>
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

<!-- Modal Detail Unit Kearsipan -->
<div class="modal fade" id="modalDetailUK" tabindex="-1" aria-labelledby="modalDetailUKLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalDetailUKLabel">Detail Unit Kearsipan - <span id="namaOpdUK"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="loadingUK" class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Memuat data Unit Kearsipan...</p>
                </div>
                <div id="contentUK" style="display: none;">
                    <table class="table table-striped table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th width="10%" class="text-center">No</th>
                                <th>Nama Unit Kearsipan</th>
                                <th>Penanggung Jawab</th>
                                <th>Kontak</th>
                            </tr>
                        </thead>
                        <tbody id="tableBodyUK">
                        </tbody>
                    </table>
                </div>
                <div id="emptyUK" style="display: none;">
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle"></i> Belum ada Unit Kearsipan yang terdaftar untuk OPD ini.
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Unit Pengolah -->
<div class="modal fade" id="modalDetailUP" tabindex="-1" aria-labelledby="modalDetailUPLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="modalDetailUPLabel">Detail Unit Pengolah - <span id="namaOpdUP"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="loadingUP" class="text-center">
                    <div class="spinner-border text-success" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Memuat data Unit Pengolah...</p>
                </div>
                <div id="contentUP" style="display: none;">
                    <table class="table table-striped table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th width="10%" class="text-center">No</th>
                                <th>Nama Unit Pengolah</th>
                                <th>Penanggung Jawab</th>
                                <th>Kontak</th>
                            </tr>
                        </thead>
                        <tbody id="tableBodyUP">
                        </tbody>
                    </table>
                </div>
                <div id="emptyUP" style="display: none;">
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle"></i> Belum ada Unit Pengolah yang terdaftar untuk OPD ini.
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#opdTable').DataTable();

    // Populate Edit Modal
    $('#editOPD').on('show.bs.modal', function(event) {
        var button = $(event.relatedTarget);
        var id = button.data('id');
        var nama_opd = button.data('nama_opd');
        var singkatan = button.data('singkatan');
        var alamat = button.data('alamat');

        var modal = $(this);
        modal.find('#edit_id').val(id);
        modal.find('#edit_nama_opd').val(nama_opd);
        modal.find('#edit_singkatan').val(singkatan);
        modal.find('#edit_alamat').val(alamat);
    });

    // AJAX handler
    function handleAjaxRequest(data) {
        $.ajax({
            url: 'page/master/masterOPD.php',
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

    // Tambah OPD
    $('#formAddOPD').on('submit', function(e) {
        e.preventDefault();
        const formData = $(this).serialize() + '&action=save';
        handleAjaxRequest(formData);
    });

    // Edit OPD
    $('#formEditOPD').on('submit', function(e) {
        e.preventDefault();
        const formData = $(this).serialize() + '&action=save';
        handleAjaxRequest(formData);
    });

    // Hapus OPD
    $('#opdTable').on('click', '.btn-delete', function() {
        const id = $(this).data('id');
        Swal.fire({
            title: 'Anda yakin?',
            text: "Data OPD ini akan dihapus permanen!",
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

    // Detail Unit Kearsipan
    $('.btn-detail-uk').on('click', function() {
        const opdId = $(this).data('opd-id');
        const opdNama = $(this).data('opd-nama');
        
        $('#namaOpdUK').text(opdNama);
        $('#modalDetailUK').modal('show');
        
        // Reset tampilan
        $('#loadingUK').show();
        $('#contentUK').hide();
        $('#emptyUK').hide();
        
        // Ambil data unit kearsipan
        $.ajax({
            url: 'page/master/masterOPD.php',
            type: 'GET',
            data: { action: 'get_unit_kearsipan', opd_id: opdId },
            dataType: 'json',
            success: function(res) {
                $('#loadingUK').hide();
                
                if (res.success && res.data.length > 0) {
                    let tableRows = '';
                    res.data.forEach(function(unit, index) {
                        tableRows += `
                            <tr>
                                <td class="text-center">${index + 1}</td>
                                <td>${unit.nama_unit || '-'}</td>
                                <td>${unit.penanggung_jawab || '-'}</td>
                                <td>${unit.kontak || '-'}</td>
                            </tr>
                        `;
                    });
                    $('#tableBodyUK').html(tableRows);
                    $('#contentUK').show();
                } else {
                    $('#emptyUK').show();
                }
            },
            error: function() {
                $('#loadingUK').hide();
                $('#emptyUK').show();
                Swal.fire('Error!', 'Gagal memuat data Unit Kearsipan.', 'error');
            }
        });
    });

    // Detail Unit Pengolah
    $('.btn-detail-up').on('click', function() {
        const opdId = $(this).data('opd-id');
        const opdNama = $(this).data('opd-nama');
        
        $('#namaOpdUP').text(opdNama);
        $('#modalDetailUP').modal('show');
        
        // Reset tampilan
        $('#loadingUP').show();
        $('#contentUP').hide();
        $('#emptyUP').hide();
        
        // Ambil data unit pengolah
        $.ajax({
            url: 'page/master/masterOPD.php',
            type: 'GET',
            data: { action: 'get_unit_pengolah', opd_id: opdId },
            dataType: 'json',
            success: function(res) {
                $('#loadingUP').hide();
                
                if (res.success && res.data.length > 0) {
                    let tableRows = '';
                    res.data.forEach(function(unit, index) {
                        tableRows += `
                            <tr>
                                <td class="text-center">${index + 1}</td>
                                <td>${unit.nama_unit || '-'}</td>
                                <td>${unit.penanggung_jawab || '-'}</td>
                                <td>${unit.kontak || '-'}</td>
                            </tr>
                        `;
                    });
                    $('#tableBodyUP').html(tableRows);
                    $('#contentUP').show();
                } else {
                    $('#emptyUP').show();
                }
            },
            error: function() {
                $('#loadingUP').hide();
                $('#emptyUP').show();
                Swal.fire('Error!', 'Gagal memuat data Unit Pengolah.', 'error');
            }
        });
    });

});
</script>
