<?php
/* ------------------------------------------------------------------
 * Filename : masterJadwal.php
 * Description: Master jadwal evaluasi, view saja (AJAX handler terpisah)
 * Author   : (adaptasi pola Syams Ideris)
 * Version  : 1.4.0
 * ------------------------------------------------------------------ */

require_once __DIR__ . '/../../lib/config.php';

// ========== Ambil data tahun & tentukan tahun aktif ==========
$daftarTahun = $conn->query(
    "SELECT id, nama_tahun FROM tahun ORDER BY nama_tahun DESC"
)->fetchAll(PDO::FETCH_ASSOC);

$tahunAktif = $conn->query(
    "SELECT id FROM tahun WHERE aktif=1 LIMIT 1"
)->fetch(PDO::FETCH_ASSOC);

$tahun_id = $tahunAktif['id'] ?? ($daftarTahun[0]['id'] ?? 0);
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
            <select class="form-control form-control-sm" id="tahunSelect">
                <?php foreach ($daftarTahun as $t): ?>
                    <option value="<?= htmlspecialchars($t['id']) ?>" <?= $t['id'] == $tahun_id ? 'selected' : '' ?>>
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
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<script>
$(document).ready(function() {
    let tbl = $('#tblJadwal').DataTable({
        ajax: {
            url: 'page/master/ajaxJadwal.php',
            type: 'GET',
            data: function(d) {
                d.tahun_id = $('#tahunSelect').val();
            },
            dataSrc: 'data'
        },
        columns: [
            { data: 'no' },
            { data: 'tahapan' },
            { data: 'mulai' },
            { data: 'selesai' },
            { data: 'aksi', orderable: false, searchable: false }
        ],
        paging: true,
        lengthChange: false,
        searching: true,
        ordering: true,
        info: true,
        autoWidth: false,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
        }
    });

    $('#tahunSelect').change(function() {
        tbl.ajax.reload();
    });
});
</script>
