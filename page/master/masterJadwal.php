<?php
/* ------------------------------------------------------------------
 * Filename : masterJadwal.php
 * Description: Master jadwal evaluasi, view saja (AJAX handler terpisah)
 * Author   : (adaptasi pola Syams Ideris)
 * Version  : 1.4.0
 * ------------------------------------------------------------------ */

require_once __DIR__ . '/../../lib/config.php';

// ========== Ambil data tahun & tentukan tahun aktif ==========
$daftarTahun = $db->query("SELECT id, nama_tahun FROM tahun ORDER BY nama_tahun DESC")->fetchAll(PDO::FETCH_ASSOC);
$tahun_aktif = $db->query("SELECT id FROM tahun WHERE aktif = 1 LIMIT 1")->fetchColumn();

// ambil jadwal berdasarkan tahun (default = tahun pertama)
$tahun_id = $tahun_aktif;
$jadwal = $db->prepare(
    "SELECT id, tahapan, mulai, selesai, aktif
     FROM jadwal_evaluasi
     WHERE tahun_id = ?
     ORDER BY mulai ASC"
);
$jadwal->execute([$tahun_id]);
$rows = $jadwal->fetchAll(PDO::FETCH_ASSOC);
?>


<!-- DataTables CSS -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css"/>
<!-- DataTables JS & jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<div class="container mt-4">
    <div class="row mb-2 text-center">
        <div class="col">
            <h3>Master Jadwal Evaluasi</h3>
        </div>
    </div>
    <div class="row mb-2 align-items-center">
        <div class="col-md-11 mb-1">
            <button class="btn btn-sm btn-primary" id="btnTambahJadwal">Tambah Jadwal</button>
        </div>
        <div class="col-md-1 mb-1">
            <select class="form-select form-select-sm" id="tahunSelect">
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
                        <?= $r['aktif']
                            ? '<span class="badge bg-success">Aktif</span>'
                            : '<span class="badge bg-secondary">Tidak Aktif</span>'
                        ?>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-warning btnEdit" 
                            data-id="<?= $r['id'] ?>"
                            data-tahapan="<?= htmlspecialchars($r['tahapan']) ?>"
                            data-mulai="<?= $r['mulai'] ?>"
                            data-selesai="<?= $r['selesai'] ?>"
                            data-aktif="<?= $r['aktif'] ?>">
                            Edit
                        </button>
                        <button class="btn btn-sm btn-danger btnHapus" data-id="<?= $r['id'] ?>">
                            Hapus
                        </button>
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

<!-- MODAL EDIT JADWAL -->
<div class="modal fade" id="modalEditJadwal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="formEditJadwal">
            <div class="modal-header">
                <h5 class="modal-title">Edit Jadwal Evaluasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="editId">
                <div class="mb-3">
                    <label for="editTahapan" class="form-label">Tahapan</label>
                    <input type="text" class="form-control" name="tahapan" id="editTahapan" required>
                </div>
                <div class="mb-3">
                    <label for="editMulai" class="form-label">Tanggal Mulai</label>
                    <input type="date" class="form-control" name="mulai" id="editMulai" required>
                </div>
                <div class="mb-3">
                    <label for="editSelesai" class="form-label">Tanggal Selesai</label>
                    <input type="date" class="form-control" name="selesai" id="editSelesai" required>
                </div>
                <div class="mb-3">
                    <label for="editAktif" class="form-label">Status</label>
                    <select class="form-select" name="aktif" id="editAktif">
                        <option value="1">Aktif</option>
                        <option value="0">Tidak Aktif</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL KONFIRMASI HAPUS -->
<div class="modal fade" id="modalHapusJadwal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">Yakin ingin menghapus jadwal <strong id="namaJadwalHapus"></strong>?</p>
                <small class="text-muted">Data yang dihapus tidak dapat dikembalikan.</small>
                <input type="hidden" id="hapusJadwalId">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" id="btnKonfirmasiHapus">Hapus</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            </div>
        </div>
    </div>
</div>

<script>
$(function () {
    // Handler tahun select
    $('#tahunSelect').on('change', function () {
        window.location.search = 'http://localhost:8888/index.php?page=e9p3as2w&tahun_id=' + $(this).val();
    });

    // Handler Edit Jadwal
    $('.btnEdit').on('click', function() {
        let id = $(this).data('id');
        let tahapan = $(this).data('tahapan');
        let mulai = $(this).data('mulai');
        let selesai = $(this).data('selesai');
        let aktif = $(this).data('aktif');

        $('#editId').val(id);
        $('#editTahapan').val(tahapan);
        $('#editMulai').val(mulai);
        $('#editSelesai').val(selesai);
        $('#editAktif').val(aktif);

        $('#modalEditJadwal').modal('show');
    });

    // Submit Form Edit
    $('#formEditJadwal').on('submit', function(e) {
        e.preventDefault();
        $.post('ajaxJadwal.php', {
            action: 'edit',
            id: $('#editId').val(),
            tahapan: $('#editTahapan').val(),
            mulai: $('#editMulai').val(),
            selesai: $('#editSelesai').val(),
            aktif: $('#editAktif').val()
        }, function(res) {
            if (res.success) {
                $('#modalEditJadwal').modal('hide');
                location.reload();
            } else {
                alert(res.msg || 'Gagal mengupdate jadwal');
            }
        }, 'json');
    });

    // Handler Hapus Jadwal - Tampilkan Modal
    $('.btnHapus').on('click', function() {
        let id = $(this).data('id');
        let tahapan = $(this).closest('tr').find('td:nth-child(2)').text(); // Ambil nama tahapan dari tabel
        
        $('#hapusJadwalId').val(id);
        $('#namaJadwalHapus').text(tahapan);
        $('#modalHapusJadwal').modal('show');
    });

    // Konfirmasi Hapus dari Modal
    $('#btnKonfirmasiHapus').on('click', function() {
        let id = $('#hapusJadwalId').val();
        
        $.post('ajaxJadwal.php', {
            action: 'hapus',
            id: id
        }, function(res) {
            $('#modalHapusJadwal').modal('hide');
            if (res.success) {
                location.reload();
            } else {
                alert(res.msg || 'Gagal menghapus jadwal');
            }
        }, 'json');
    });

});
</script>


