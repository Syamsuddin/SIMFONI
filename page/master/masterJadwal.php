<?php
/**
 * SIMFONI - masterJadwal.php
 * 
 * Master data management - masterJadwal.
 * 
 * @filename    masterJadwal.php
 * @description Master data management - masterJadwal
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

require_once __DIR__ . '/../../lib/config.php';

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
                $tahapan_id = intval($_POST['tahapan_id'] ?? 0);
                $mulai = $_POST['mulai'] ?? '';
                $selesai = $_POST['selesai'] ?? '';
                $aktif = intval($_POST['aktif'] ?? 0);
                $tahun_id = intval($_POST['tahun_id'] ?? 0);
                
                // Ambil nama tahapan berdasarkan tahapan_id
                $tahapan = '';
                if ($tahapan_id) {
                    $stmt_tahapan = $conn->prepare("SELECT nama_tahapan FROM tahapan WHERE id = ?");
                    $stmt_tahapan->execute([$tahapan_id]);
                    $tahapan = $stmt_tahapan->fetchColumn();
                }
                
                // Validasi wajib
                if (!$tahapan_id || empty($mulai) || empty($selesai) || !$tahun_id) {
                    $error_message = 'Semua field wajib diisi.';
                } elseif (strtotime($selesai) < strtotime($mulai)) {
                    $error_message = 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.';
                } else {
                    if ($id) {
                        // Update jadwal dengan tahapan_id dan tahapan
                        $stmt = $conn->prepare("UPDATE jadwal_evaluasi SET tahapan_id=?, tahapan=?, mulai=?, selesai=?, aktif=? WHERE id=?");
                        $stmt->execute([$tahapan_id, $tahapan, $mulai, $selesai, $aktif, $id]);
                        $success_message = "Jadwal berhasil diupdate.";
                    } else {
                        // Insert jadwal baru dengan tahapan_id dan tahapan
                        $stmt = $conn->prepare("INSERT INTO jadwal_evaluasi (tahun_id, tahapan_id, tahapan, mulai, selesai, aktif) VALUES (?, ?, ?, ?, ?, ?)");
                        $stmt->execute([$tahun_id, $tahapan_id, $tahapan, $mulai, $selesai, $aktif]);
                        $success_message = "Jadwal berhasil ditambahkan.";
                    }
                }
                break;
                
            case 'delete':
                $id = intval($_POST['id'] ?? 0);
                if (!$id) {
                    $error_message = 'ID tidak valid.';
                } else {
                    $stmt = $conn->prepare("DELETE FROM jadwal_evaluasi WHERE id = ?");
                    $stmt->execute([$id]);
                    $success_message = "Jadwal berhasil dihapus.";
                }
                break;
                
            default:
                $error_message = 'Aksi tidak dikenal.';
                break;
        }
    } catch (PDOException $e) {
        $error_message = 'Database error: ' . $e->getMessage();
    }
}

// ========== Ambil data tahun & tentukan tahun aktif ==========
$daftarTahun = $conn->query("SELECT id, nama_tahun FROM tahun ORDER BY nama_tahun DESC")->fetchAll(PDO::FETCH_ASSOC);

// Ambil data tahapan untuk dropdown
$daftarTahapan = $conn->query("SELECT id, nama_tahapan FROM tahapan ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);

// Ambil tahun aktif dari field aktif=1
$tahun_aktif = $conn->query("SELECT id FROM tahun WHERE aktif = 1 LIMIT 1")->fetchColumn();

// Ambil tahun dari parameter GET atau gunakan tahun aktif sebagai default
$tahun_id = isset($_GET['tahun_id']) ? intval($_GET['tahun_id']) : $tahun_aktif;

// ambil jadwal berdasarkan tahun yang dipilih dengan status aktif dari tabel tahun
$jadwal = $conn->prepare(
    "SELECT jadwal_evaluasi.id, jadwal_evaluasi.tahapan_id, th.nama_tahapan as tahapan, jadwal_evaluasi.mulai, jadwal_evaluasi.selesai, jadwal_evaluasi.aktif as jadwal_aktif, t.aktif as tahun_aktif
     FROM jadwal_evaluasi
     JOIN tahun t ON jadwal_evaluasi.tahun_id = t.id
     LEFT JOIN tahapan th ON jadwal_evaluasi.tahapan_id = th.id
     WHERE jadwal_evaluasi.tahun_id = ?
     ORDER BY jadwal_evaluasi.mulai ASC"
);
$jadwal->execute([$tahun_id]);
$rows = $jadwal->fetchAll(PDO::FETCH_ASSOC);
?>


<!-- DataTables CSS -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css"/>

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
<!-- DataTables JS & jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<div class="container mt-4">
    <!-- Header Section -->
    <div class="master-auditor-header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h3 class="mb-2">
                    <i class="bi bi-calendar-event-fill me-2"></i>
                    Master Jadwal Evaluasi
                </h3>
                <p class="mb-0">Kelola dan pantau jadwal evaluasi kearsipan dalam sistem SIMFONI</p>
                <?php if (!empty($nama_tahun_aktif)): ?>
                    <small class="text-muted">Tahun: <?= htmlspecialchars($nama_tahun_aktif); ?></small>
                <?php endif; ?>
            </div>
            <div class="text-end">
                <div class="badge bg-light text-dark fs-6 px-3 py-2">
                    Total: <?= count($rows) ?> Jadwal
                </div>
            </div>
        </div>
    </div>
    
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
    
    <div class="row mb-2 align-items-center">
        <div class="col-md-11 mb-1">
            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">Tambah Jadwal</button>
        </div>
        <div class="col-md-1 mb-1">
            <select class="form-select form-select-sm" id="tahunSelect" onchange="changeTahun(this.value)">
               <?php foreach ($daftarTahun as $t): ?>
                  <option value="<?= $t['id'] ?>" <?= $t['id'] == $tahun_id ? 'selected' : '' ?>>
                      <?= htmlspecialchars($t['nama_tahun']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
          </div>
    </div>

    <div class="table-responsive">
      <table class="table table-striped table-bordered" id="tblJadwal">
        <thead>
            <tr>
                <th>No</th>
                <th>Tahapan</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="tblBody">
            <?php foreach ($rows as $i => $r): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($r['tahapan']) ?></td>
                    <td><?= date('d-m-Y', strtotime($r['mulai'])) ?></td>
                    <td><?= date('d-m-Y', strtotime($r['selesai'])) ?></td>
                    <td>
                        <?= $r['tahun_aktif']
                            ? '<span class="badge bg-success">Aktif</span>'
                            : '<span class="badge bg-secondary">Tidak Aktif</span>'
                        ?>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal"
                            onclick="editJadwal(<?= $r['id']; ?>, <?= $r['tahapan_id'] ?? 0; ?>, '<?= $r['mulai']; ?>', '<?= $r['selesai']; ?>', <?= $r['jadwal_aktif']; ?>)">
                            Edit
                        </button>
                        <form method="POST" action="" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus jadwal <?= addslashes(htmlspecialchars($r['tahapan'])); ?>?')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $r['id']; ?>">
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$rows): ?>
                <tr><td colspan="6" class="text-center">Tidak ada jadwal untuk tahun ini.</td></tr>
            <?php endif; ?>
        </tbody>
      </table>
    </div>
</div>

<!-- Modal Tambah Jadwal -->
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="">
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="tahun_id" value="<?= $tahun_id; ?>">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="addModalLabel">Tambah Jadwal Evaluasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="tahapan_id" class="form-label">Tahapan</label>
                        <select class="form-select" name="tahapan_id" id="tahapan_id" required>
                            <option value="">-- Pilih Tahapan --</option>
                            <?php foreach ($daftarTahapan as $tahapan_item): ?>
                                <option value="<?= $tahapan_item['id'] ?>">
                                    <?= htmlspecialchars($tahapan_item['nama_tahapan']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="mulai" class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" name="mulai" id="mulai" required>
                    </div>
                    <div class="mb-3">
                        <label for="selesai" class="form-label">Tanggal Selesai</label>
                        <input type="date" class="form-control" name="selesai" id="selesai" required>
                    </div>
                    <div class="mb-3">
                        <label for="aktif" class="form-label">Status Jadwal</label>
                        <select class="form-select" name="aktif" id="aktif">
                            <option value="1">Aktif</option>
                            <option value="0">Tidak Aktif</option>
                        </select>
                        <small class="text-muted">Note: Status tampilan berdasarkan tahun aktif, bukan status jadwal ini.</small>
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

<!-- Modal Edit Jadwal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="">
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="id" id="edit_id">
                <input type="hidden" name="tahun_id" value="<?= $tahun_id; ?>">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="editModalLabel">Edit Jadwal Evaluasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_tahapan_id" class="form-label">Tahapan</label>
                        <select class="form-select" name="tahapan_id" id="edit_tahapan_id" required>
                            <option value="">-- Pilih Tahapan --</option>
                            <?php foreach ($daftarTahapan as $tahapan_item): ?>
                                <option value="<?= $tahapan_item['id'] ?>">
                                    <?= htmlspecialchars($tahapan_item['nama_tahapan']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit_mulai" class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" name="mulai" id="edit_mulai" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_selesai" class="form-label">Tanggal Selesai</label>
                        <input type="date" class="form-control" name="selesai" id="edit_selesai" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_aktif" class="form-label">Status Jadwal</label>
                        <select class="form-select" name="aktif" id="edit_aktif">
                            <option value="1">Aktif</option>
                            <option value="0">Tidak Aktif</option>
                        </select>
                        <small class="text-muted">Note: Status tampilan berdasarkan tahun aktif, bukan status jadwal ini.</small>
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

<script>
$(document).ready(function() {
    $('#tblJadwal').DataTable();
    
    // Handler tahun select - reload dengan tahun_id yang dipilih
    $('#tahunSelect').on('change', function () {
        var tahunId = $(this).val();
        console.log('Tahun dipilih:', tahunId); // Debug log
        
        // Ambil URL saat ini tanpa query string
        var currentUrl = window.location.pathname;
        var pageParam = new URLSearchParams(window.location.search).get('page');
        
        console.log('Current URL:', currentUrl); // Debug log
        console.log('Page param:', pageParam); // Debug log
        
        if (pageParam) {
            // Jika ada parameter page, pertahankan
            window.location.href = currentUrl + '?page=' + pageParam + '&tahun_id=' + tahunId;
        } else {
            // Jika tidak ada parameter page, hanya gunakan tahun_id
            window.location.href = currentUrl + '?tahun_id=' + tahunId;
        }
    });
});

// Backup function untuk onchange handler
function changeTahun(tahunId) {
    console.log('changeTahun called with:', tahunId);
    
    // Ambil URL saat ini
    var currentUrl = window.location.pathname;
    var urlParams = new URLSearchParams(window.location.search);
    var pageParam = urlParams.get('page');
    
    if (pageParam) {
        window.location.href = currentUrl + '?page=' + pageParam + '&tahun_id=' + tahunId;
    } else {
        window.location.href = currentUrl + '?tahun_id=' + tahunId;
    }
}

// Function untuk populate edit modal
function editJadwal(id, tahapan_id, mulai, selesai, aktif) {
    console.log('Edit jadwal:', id, tahapan_id, mulai, selesai, aktif);
    $('#edit_id').val(id);
    $('#edit_tahapan_id').val(tahapan_id);
    $('#edit_mulai').val(mulai);
    $('#edit_selesai').val(selesai);
    $('#edit_aktif').val(aktif);
}
</script>


