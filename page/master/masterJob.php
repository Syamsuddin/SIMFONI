<?php
/* ------------------------------------------------------------------
 * Filename    : masterJob.php
 * Modul       : Pembagian Tugas Auditor ke OPD
 * Deskripsi   : Admin membagi/mengedit tugas OPD pada tiap auditor.
 * Author      : Syams Ideri
 * Created     : 2025-07-17
 * Versi       : 1.0.0
 * Lokasi      : /page/master/masterJob.php
 * ------------------------------------------------------------------ */

require_once __DIR__ . '/../../lib/config.php';

// Ambil daftar tahun dengan error handling
try {
    $daftarTahun = $conn->query("SELECT id, nama_tahun FROM tahun ORDER BY nama_tahun DESC")->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    die("Error mengambil data tahun: " . $e->getMessage());
}

// abmil tahun id langsung (nanti di coding lagi hehehe)
$tahun_id = 2;

// --- Handle POST Simpan assignment (langsung, tanpa redirect) ---
$isSuccess = false;
$errorMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['auditor_id'])) {
    try {
        $auditor_id = intval($_POST['auditor_id']);
        $opd_ids = $_POST['opd_ids'] ?? [];
        
        // Validasi input
        if (!$auditor_id || !$tahun_id) {
            throw new Exception('Parameter auditor_id atau tahun_id tidak valid');
        }
        
        // Mulai transaction
        $conn->beginTransaction();
        
        // Hapus penugasan lama
        $stmt = $conn->prepare("DELETE FROM tugas_auditor WHERE auditor_id=? AND tahun_id=?");
        $stmt->execute([$auditor_id, $tahun_id]);
        
        // Insert penugasan baru jika ada
        if (!empty($opd_ids)) {
            $stmt = $conn->prepare("INSERT INTO tugas_auditor (auditor_id, tahun_id, opd_id) VALUES (?, ?, ?)");
            foreach($opd_ids as $opd_id) {
                $opd_id = intval($opd_id); // Validasi sebagai integer
                if ($opd_id > 0) {
                    $stmt->execute([$auditor_id, $tahun_id, $opd_id]);
                }
            }
        }
        
        // Commit jika semua berhasil
        $conn->commit();
        $isSuccess = true;
        
    } catch (Exception $e) {
        // Rollback jika ada error
        if ($conn->inTransaction()) {
            $conn->rollback();
        }
        $isSuccess = false;
        $errorMsg = 'Error: ' . $e->getMessage();
    }
}

$auditors = $conn->query("SELECT id, nama_lengkap FROM users WHERE level_id=(SELECT id FROM levels WHERE nama_level='auditor') AND status='aktif' ORDER BY nama_lengkap ASC")->fetchAll(PDO::FETCH_ASSOC);
$opds = $conn->query("SELECT id, nama_opd FROM opd ORDER BY nama_opd ASC")->fetchAll(PDO::FETCH_ASSOC);

// Mapping penugasan auditor->OPD (tabel untuk penampilan utama)
$stmt = $conn->prepare("SELECT t.opd_id, t.auditor_id FROM tugas_auditor t WHERE t.tahun_id=?");
$stmt->execute([$tahun_id]);
$penugasan = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $penugasan[$row['auditor_id']][] = $row['opd_id'];
}

// Mapping OPD ke auditor untuk disable checkbox
$stmt = $conn->prepare("SELECT opd_id, auditor_id FROM tugas_auditor WHERE tahun_id=?");
$stmt->execute([$tahun_id]);
$opd_to_auditor = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $opd_to_auditor[$row['opd_id']] = $row['auditor_id'];
}
$auditor_nama_map = [];
foreach($auditors as $a) {
    $auditor_nama_map[$a['id']] = $a['nama_lengkap'];
}

// Dapatkan url routing SIMFONI untuk modul ini (page=TOKEN)
$currentUrl = $_SERVER['REQUEST_URI'];
$parsed = parse_url($currentUrl);
$path = $parsed['path'] ?? 'index.php';
parse_str($parsed['query'] ?? '', $queryArr);
$queryArr['tahun_id'] = $tahun_id;
if (isset($queryArr['success'])) unset($queryArr['success']); // Hapus param sukses supaya tidak loop modal
$finalUrl = $path . '?' . http_build_query($queryArr);
?>
<main class="d-flex align-items-center justify-content-center py-2 px-4">
  <section class="w-100" style="max-width: 1200px;">
    <div class="bg-white p-5">
      <h3 class="mb-3">Pembagian Tugas Auditor</h3>
      <div class="row mb-3 align-items-end">
        <div class="col-auto">
            <label for="tahun_id" class="form-label mb-0"><strong>Tahun</strong></label>
        </div>
        <div class="col-auto">
            <form id="tahunForm" method="get" action="<?=$finalUrl?>" class="mb-0">
              <select name="tahun_id" id="tahun_id" class="form-select form-select-sm d-inline-block" style="width:auto;min-width:100px;" onchange="document.getElementById('tahunForm').submit()">
                 <?php foreach ($daftarTahun as $t): ?>
                <option value="<?=$t['id']?>" <?=$t['id']==$tahun_id?'selected':''?>><?=$t['nama_tahun']?></option>
                  <?php endforeach;?>
              </select>
            </form>
        </div>
      </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped align-middle" id="tabelAuditor">
                <thead class="table-light">
                    <tr>
                        <th style="width:40px">No</th>
                        <th style="width:220px">Auditor</th>
                        <th>Daftar OPD Ditugaskan</th>
                        <th style="width:80px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php $no=1; foreach($auditors as $aud): 
                    $daftar_opd_id = $penugasan[$aud['id']] ?? [];
                ?>
                    <tr>
                        <td><?=$no++?></td>
                        <td><?=htmlspecialchars($aud['nama_lengkap'])?></td>
                        <td>
                            <?php if($daftar_opd_id): ?>
                                <?php foreach($daftar_opd_id as $i=>$id_opd): 
                                    $nama_opd = array_filter($opds, fn($o)=>$o['id']==$id_opd);
                                    $nama_opd = $nama_opd ? array_values($nama_opd)[0]['nama_opd'] : '(OPD?)';
                                ?>
                                    <?=($i+1).". ".htmlspecialchars($nama_opd)?><br>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <span class="text-danger">Belum ada tugas</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <button type="button" class="btn btn-primary btn-sm btn-tugas"
                                data-auditor-id="<?=$aud['id']?>"
                                data-nama="<?=htmlspecialchars($aud['nama_lengkap'])?>"
                                data-opd="<?=htmlspecialchars(json_encode($daftar_opd_id))?>"
                                onclick="showTugasModal(this)"
                            >Tugas</button>
                        </td>
                    </tr>
                <?php endforeach;?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Form Penugasan -->
    <div class="modal fade" id="modalTugas" tabindex="-1" aria-labelledby="modalTugasLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
      <div class="modal-content">
        <form method="post" id="formTugas">
          <div class="modal-header">
            <h5 class="modal-title" id="modalTugasLabel">Atur Tugas Auditor</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body">
              <input type="hidden" name="auditor_id" id="auditor_id">
              <div class="mb-2"><strong id="modalAuditorNama"></strong></div>
              <div class="mb-2">Checklist OPD sebagai tugas auditor:</div>
              <div class="row">
                  <div class="col-12" id="modalOPDList" style="max-height:350px; overflow-y:auto; overflow-x:auto;">
                      <!-- Checkbox diisi via JS -->
                  </div>
              </div>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-success btn-sm" id="btnSimpanTugas">Simpan</button>
            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Konfirmasi Sukses Gaya Modern -->
    <div class="modal fade" id="modalSukses" tabindex="-1" aria-labelledby="modalSuksesLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center p-3">
      <div class="my-3">
        <div style="display:inline-block; background:#e8f5e9; border-radius:50%; width:64px; height:64px;">
          <span style="color:#43a047;font-size:40px;line-height:64px;display:inline-block;">&#10003;</span>
        </div>
      </div>
      <h4 class="fw-bold mt-3 mb-2">Berhasil!</h4>
      <div class="mb-3 text-muted">Penugasan auditor ke OPD telah disimpan.</div>
      <div class="d-flex justify-content-center gap-2 mb-2">
        <button type="button" class="btn btn-success px-4" id="btnOkeSukses">OK</button>
      </div>
    </div>
  </div>
</div>
    </div> 
  </section>
</main>

<script>
const opds = <?=json_encode($opds)?>;
const opdToAuditor = <?=json_encode($opd_to_auditor)?>;
const auditorNamaMap = <?=json_encode($auditor_nama_map)?>;

// Modal utama (penugasan auditor)
function showTugasModal(btn) {
    let auditorId = btn.dataset.auditorId;
    let nama = btn.dataset.nama;
    let opd_ids = JSON.parse(btn.dataset.opd);
    document.getElementById('modalTugasLabel').innerText = 'Atur Tugas Auditor: ' + nama;
    document.getElementById('modalAuditorNama').innerText = nama;
    document.getElementById('auditor_id').value = auditorId;

    let opd_html = '';
    opds.forEach(opd => {
        let checked = opd_ids.includes(opd.id) ? 'checked' : '';
        let disabled = '';
        let info = '';
        if (opdToAuditor[opd.id] && opdToAuditor[opd.id] != auditorId) {
            disabled = 'disabled';
            info = `<span class="badge bg-warning text-dark ms-2">Sudah ditugaskan ke: ${auditorNamaMap[opdToAuditor[opd.id]]}</span>`;
        }
        opd_html += `<div class="form-check mb-1">
            <input class="form-check-input" type="checkbox" value="${opd.id}" name="opd_ids[]" id="opd${opd.id}" ${checked} ${disabled}>
            <label class="form-check-label" for="opd${opd.id}">${opd.nama_opd}</label>
            ${info}
        </div>`;
    });
    document.getElementById('modalOPDList').innerHTML = opd_html;

    var modal = new bootstrap.Modal(document.getElementById('modalTugas'));
    window._modalTugasInstance = modal;
    modal.show();
}

// Intercept submit: tampilkan modal sukses jika berhasil
document.addEventListener('DOMContentLoaded', function() {
    <?php if ($isSuccess): ?>
        // Modal sukses gaya modern
        var modalSukses = new bootstrap.Modal(document.getElementById('modalSukses'));
        modalSukses.show();

        document.getElementById('btnOkeSukses').onclick = function() {
            modalSukses.hide();
            window.location = <?=json_encode($finalUrl)?>;
        }
    <?php endif; ?>
});
</script>
