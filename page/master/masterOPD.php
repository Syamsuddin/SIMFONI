<?php
/**
 * SIMFONI - masterOPD.php
 * 
 * Master data management - masterOPD.
 * 
 * @filename    masterOPD.php
 * @description Master data management - masterOPD
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

// Pastikan sudah include config & koneksi
require_once __DIR__ . '/../../lib/config.php';

// Check database connection
if (!$conn || !$db) {
    die('Koneksi database tidak tersedia.');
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
                $nama_opd = trim($_POST['nama_opd']);
                $singkatan = trim($_POST['singkatan'] ?? '');
                $alamat = trim($_POST['alamat'] ?? '');

                // Validasi wajib
                if (empty($nama_opd)) {
                    $error_message = 'Nama OPD wajib diisi.';
                } else {
                    // Cek duplikasi nama_opd (unik, case-insensitive)
                    $cek = $conn->prepare("SELECT COUNT(*) FROM opd WHERE LOWER(nama_opd) = LOWER(?) AND id != ?");
                    $cek->execute([$nama_opd, $id]);
                    if ($cek->fetchColumn() > 0) {
                        $error_message = 'Nama OPD sudah terdaftar!';
                    } else {
                        if ($id) {
                            // Update
                            $stmt = $conn->prepare("UPDATE opd SET nama_opd=?, singkatan=?, alamat=? WHERE id=?");
                            $stmt->execute([$nama_opd, $singkatan, $alamat, $id]);
                            $success_message = "Data OPD berhasil diupdate.";
                        } else {
                            // Tambah
                            $stmt = $conn->prepare("INSERT INTO opd (nama_opd, singkatan, alamat) VALUES (?, ?, ?)");
                            $stmt->execute([$nama_opd, $singkatan, $alamat]);
                            $success_message = "Data OPD berhasil ditambahkan.";
                        }
                    }
                }
                break;

            case 'delete':
                $id = intval($_POST['id'] ?? 0);
                if (!$id) {
                    $error_message = 'ID tidak valid.';
                } else {
                    $stmt = $conn->prepare("DELETE FROM opd WHERE id=?");
                    $stmt->execute([$id]);
                    $success_message = 'Data OPD berhasil dihapus.';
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

// Handler untuk mendapatkan detail unit (tetap AJAX karena hanya menampilkan data)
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<main class="d-flex align-items-center justify-content-center py-2 px-4">
    <section class="w-100" style="max-width: 1200px;">
        <div class="bg-white p-5">
            <!-- Notification messages -->
            <!-- Header Section -->
            <div class="master-auditor-header">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h3 class="mb-2">
                            <i class="bi bi-building-fill me-2"></i>
                            Master Data OPD
                        </h3>
                        <p class="mb-0">Kelola dan pantau semua Organisasi Perangkat Daerah dalam sistem SIMFONI</p>
                    </div>
                    <div class="text-end">
                        <div class="badge bg-light text-dark fs-6 px-3 py-2">
                            Total: <?php 
                                try {
                                    $count_stmt = $conn->prepare("SELECT COUNT(*) FROM opd");
                                    $count_stmt->execute();
                                    echo $count_stmt->fetchColumn();
                                } catch (Exception $e) {
                                    echo "0";
                                }
                            ?> OPD
                        </div>
                    </div>
                </div>
            </div>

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
                                      data-opd-nama="<?= addslashes(htmlspecialchars($row['nama_opd'])); ?>"
                                      title="Klik untuk melihat detail Unit Kearsipan">
                                    <?= $row['jumlah_uk']; ?>
                                </span>
                            </td>
                            <td align="center">
                                <span class="badge bg-success btn-detail-up" 
                                      style="cursor: pointer;" 
                                      data-opd-id="<?= $row['id']; ?>" 
                                      data-opd-nama="<?= addslashes(htmlspecialchars($row['nama_opd'])); ?>"
                                      title="Klik untuk melihat detail Unit Pengolah">
                                    <?= $row['jumlah_up']; ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($row['alamat']); ?></td>
                            <td align="center">
                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editOPD"
                                    onclick="editOPD(<?= $row['id']; ?>, '<?= addslashes(htmlspecialchars($row['nama_opd'])); ?>', '<?= addslashes(htmlspecialchars($row['singkatan'])); ?>', '<?= addslashes(htmlspecialchars(str_replace(["\r\n", "\r", "\n"], ' ', $row['alamat']))); ?>')">Ubah</button>
                                <form method="POST" action="" style="display:inline;" onsubmit="return confirm('Anda yakin ingin menghapus OPD ini?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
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
            <form method="POST" action="">
                <input type="hidden" name="action" value="save">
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
            <form method="POST" action="">
                <input type="hidden" name="action" value="save">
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

    // Detail Unit Kearsipan (tetap AJAX - hanya menampilkan data)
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
            url: window.location.href,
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
                alert('Gagal memuat data Unit Kearsipan.');
            }
        });
    });

    // Detail Unit Pengolah (tetap AJAX - hanya menampilkan data)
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
            url: window.location.href,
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
                alert('Gagal memuat data Unit Pengolah.');
            }
        });
    });
});

// Function to populate edit modal
function editOPD(id, nama_opd, singkatan, alamat) {
    console.log('Edit OPD function called with ID:', id, 'Nama:', nama_opd, 'Singkatan:', singkatan, 'Alamat:', alamat);
    $('#edit_id').val(id);
    $('#edit_nama_opd').val(nama_opd);
    $('#edit_singkatan').val(singkatan);
    $('#edit_alamat').val(alamat);
}
</script>
