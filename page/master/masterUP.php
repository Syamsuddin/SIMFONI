<?php

/* ------------------------------------------------------------------
 * Filename   : masterUP.php
 * Location   : /pages/master/
 * Modul      : Master Instrumen UP (Unit Pengolah Arsip)
 * Akses      : Admin
 * Deskripsi  : 
 *   - Menampilkan dan mengelola daftar instrumen evaluasi untuk Unit Kearsipan (UK)
 *   - Mendukung CRUD instrumen dan pilihan jawaban (a–e) per tahun
 *   - Menggunakan filter tahun aktif
 *   - Tidak menggunakan AJAX (semua proses reload server-side)
 *   - Menyimpan data ke tabel: instrumen, pilihan_jawaban
 * Versi      : 1.0.0
 * Tanggal    : 2025-07-18
 * ------------------------------------------------------------------ */

require_once __DIR__ . '/../../lib/config.php';

// ===== tahun filter =====
$tahunAktif = $conn->query("SELECT id FROM tahun WHERE aktif = 1 LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$tahun_id = $_GET['tahun_id'] ?? ($_POST['tahun_id'] ?? ($tahunAktif['id'] ?? null));

// ===== ambil data instrumen =====
$rows = [];
if ($tahun_id !== null) {
    $stmt = $conn->prepare("SELECT * FROM instrumen WHERE tipe = 'up' AND tahun_id = ?");
    $stmt->execute([$tahun_id]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Pilihan jawaban per instrumen
$pjw = [];
if ($rows) {
    $ids = array_column($rows, 'id');
    if ($ids) {
        $qs = implode(',', array_fill(0, count($ids), '?'));
        $pj_stmt = $conn->prepare("SELECT * FROM pilihan_jawaban WHERE instrumen_id IN ($qs) ORDER BY instrumen_id, label");
        $pj_stmt->execute($ids);
        while ($p = $pj_stmt->fetch(PDO::FETCH_ASSOC)) {
            $pjw[$p['instrumen_id']][] = $p;
        }
    }
}

?>

<div class="container py-4">
    <div class="row mb-2">
        <div class="col text-center">
            <h3 class="mb-0">Form Instruman Evaluasi Unit Pengolah Arsip</h3>
        </div>
    </div>
    
    <div class="table-responsive">
        <table id="tableUK" class="table table-bordered table-striped align-middle">
            <thead class="table-primary">
                <tr>
                    <th width="2%">No</th>
                    <th width="5%">Kode</th>
                    <th width="10%">Aspek</th>
                    <th width="10%">Sub Aspek</th>
                    <th width="20%">Pernyataan</th>
                    <th>Pilihan Jawaban (a-e)</th>
                    <th width="">Definisi Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; foreach($rows as $r): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($r['kode']) ?></td>
                    <td><?= htmlspecialchars($r['aspek']) ?></td>
                    <td><?= htmlspecialchars($r['sub_aspek']) ?></td>
                    <td><?= nl2br(htmlspecialchars($r['pernyataan'])) ?></td>
                    <td style="min-width:120px">
                        <?php
                        $pjwMap = [];
                        if (!empty($pjw[$r['id']])) {
                            foreach ($pjw[$r['id']] as $pj) {
                                $pjwMap[$pj['label']] = $pj;
                            }
                            foreach (['a','b','c','d','e'] as $lbl) {
                                if (isset($pjwMap[$lbl])) {
                                    $p = $pjwMap[$lbl];
                                    echo "<b>".htmlspecialchars($p['label']).".</b> ".htmlspecialchars($p['deskripsi'])." <small class='text-secondary'>(Nilai: ".htmlspecialchars($p['nilai']).")</small><br>";
                                }
                            }
                        } else {
                            echo '<i class="text-muted">-</i>';
                        }
                        ?>
                    </td>
                    <td>
                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalDefinisi<?= $r['id'] ?>">Lihat</button>
                        <!-- Modal Definisi -->
                        <div class="modal fade" id="modalDefinisi<?= $r['id'] ?>" tabindex="-1" aria-labelledby="modalDefinisiLabel<?= $r['id'] ?>" aria-hidden="true">
                          <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                              <div class="modal-header bg-info text-white">
                                <h5 class="modal-title" id="modalDefinisiLabel<?= $r['id'] ?>">Definisi Operasional: <?= htmlspecialchars($r['kode']) ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                              </div>
                              <div class="modal-body text-left">
                                <?= $r['definisi'] ? $r['definisi'] : '<i class=\'text-muted\'>Belum ada definisi</i>' ?>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                              </div>
                            </div>
                          </div>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formTambah">
                <input type="hidden" name="tahun_id" id="formTambahTahunId">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalTambahLabel">Tambah Instrumen UP</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <!-- Form utama instrumen -->
                    <div class="mb-2">
                        <label>Kode <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="kode" required maxlength="10" autocomplete="off">
                    </div>
                    <div class="mb-2">
                        <label>Aspek <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="aspek" required maxlength="100" autocomplete="off">
                    </div>
                    <div class="mb-2">
                        <label>Sub Aspek</label>
                        <input type="text" class="form-control" name="sub_aspek" maxlength="100" autocomplete="off">
                    </div>
                    <div class="mb-2">
                        <label>Pernyataan <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="pernyataan" required maxlength="255"></textarea>
                    </div>
                    <hr>
                    <label class="fw-bold">Pilihan Jawaban (a–e):</label>
                    <?php foreach(['a'=>1,'b'=>2,'c'=>3,'d'=>4,'e'=>5] as $label=>$nilai): ?>
                        <div class="row mb-2">
                            <div class="col-2 text-center">
                                <input type="text" class="form-control text-center" name="pjw[<?= $label ?>][label]" value="<?= $label ?>" readonly>
                            </div>
                            <div class="col-2">
                                <input type="number" class="form-control text-center" name="pjw[<?= $label ?>][nilai]" value="<?= $nilai ?>" min="1" max="5" required>
                            </div>
                            <div class="col-8">
                                <input type="text" class="form-control" name="pjw[<?= $label ?>][deskripsi]" placeholder="Deskripsi jawaban <?= $label ?>" required maxlength="255">
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>


