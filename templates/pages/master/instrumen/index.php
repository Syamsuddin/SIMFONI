<?php
/**
 * SIMFONI — Master Instrumen (UK / UP). Template BERSAMA, diparameterkan $tipe.
 *
 * Data:
 *   $tipe       'uk'|'up'            tipe instrumen yang dikelola
 *   $labelTipe  string              label manusiawi (mis. "Instrumen UK")
 *   $baseUrl    string              prefix route (mis. /master/instrumen-uk)
 *   $rows       array               daftar instrumen (+ jumlah_pilihan)
 *   $q,$page,$perPage,$total,$totalPages
 *   $tahun      array|null          tahun aktif (id, nama_tahun)
 *   $selected   array|null          instrumen yang sedang dikelola pilihannya
 *   $pilihan    array               pilihan jawaban untuk $selected
 *
 * KEAMANAN: SEMUA output dinamis di-escape via e() — termasuk `definisi`, yang
 * di aplikasi lama menjadi lubang stored-XSS karena dirender sebagai HTML mentah.
 * Setiap form POST membawa csrf_field(). Modal CRUD diisi oleh assets/js/master.js
 * (data-action / data-fields).
 */
/** @var array<int,array<string,mixed>> $rows */
$rows = $rows ?? [];
$q = $q ?? '';
$total = $total ?? 0;
$page = $page ?? 1;
$perPage = $perPage ?? 20;
$tipe = $tipe ?? 'uk';
$labelTipe = $labelTipe ?? 'Instrumen';
$baseUrl = $baseUrl ?? '/master/instrumen-uk';
$tahun = $tahun ?? null;
$selected = $selected ?? null;
$pilihan = $pilihan ?? [];
$tahunNama = $tahun['nama_tahun'] ?? null;
$hasTahun = $tahun !== null;
?>
<div class="dashboard-simfoni">
  <div class="content-container">
    <?= partial('partials/flash') ?>

    <div class="simfoni-box">
      <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h5 class="mb-0">
          <i class="bi bi-list-check me-2"></i>Master <?= e($labelTipe) ?>
          <?php if ($tahunNama !== null): ?>
            <span class="badge bg-primary-subtle text-primary-emphasis ms-2">Tahun <?= e($tahunNama) ?></span>
          <?php endif; ?>
        </h5>
        <?php if ($hasTahun): ?>
          <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#crudModal"
                  data-action="<?= e(url($baseUrl)) ?>" data-title="Tambah <?= e($labelTipe) ?>">
            <i class="bi bi-plus-lg me-1"></i>Tambah <?= e($labelTipe) ?>
          </button>
        <?php endif; ?>
      </div>

      <?php if (!$hasTahun): ?>
        <div class="alert alert-warning mb-0">
          <i class="bi bi-exclamation-triangle me-1"></i>Belum ada tahun aktif. Aktifkan tahun terlebih dahulu untuk mengelola instrumen.
        </div>
      <?php else: ?>

      <form method="get" action="<?= e(url($baseUrl)) ?>" class="row g-2 mb-3">
        <div class="col-sm-6 col-md-4">
          <div class="input-group input-group-sm">
            <input type="text" class="form-control" name="q" value="<?= e($q) ?>" placeholder="Cari kode / aspek / pernyataan…">
            <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
            <?php if ($q !== ''): ?>
              <a class="btn btn-outline-secondary" href="<?= e(url($baseUrl)) ?>">Reset</a>
            <?php endif; ?>
          </div>
        </div>
        <div class="col d-flex align-items-center justify-content-end">
          <span class="text-muted small">Total: <?= e($total) ?> instrumen</span>
        </div>
      </form>

      <div class="table-responsive">
        <table class="table table-hover table-striped table-sm align-middle mb-2">
          <thead>
            <tr>
              <th style="width:48px">No</th>
              <th style="width:90px">Kode</th>
              <th style="width:140px">Aspek</th>
              <th>Pernyataan</th>
              <th class="text-center" style="width:90px">#Pilihan</th>
              <th class="text-center" style="width:70px">Aktif</th>
              <th class="text-end" style="width:170px">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($rows === []): ?>
              <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data instrumen.</td></tr>
            <?php else: ?>
              <?php $no = ($page - 1) * $perPage; ?>
              <?php foreach ($rows as $row): ?>
                <?php
                  $id = (int) ($row['id'] ?? 0);
                  $fields = [
                      'kode'       => (string) ($row['kode'] ?? ''),
                      'aspek'      => (string) ($row['aspek'] ?? ''),
                      'sub_aspek'  => (string) ($row['sub_aspek'] ?? ''),
                      'pernyataan' => (string) ($row['pernyataan'] ?? ''),
                      'urutan'     => (string) ($row['urutan'] ?? 0),
                      'aktif'      => ((int) ($row['aktif'] ?? 0)) === 1 ? '1' : '0',
                      'definisi'   => (string) ($row['definisi'] ?? ''),
                  ];
                  $aktif = ((int) ($row['aktif'] ?? 0)) === 1;
                ?>
                <tr>
                  <td><?= e(++$no) ?></td>
                  <td><span class="fw-semibold"><?= e($row['kode'] ?? '') ?></span></td>
                  <td><?= e($row['aspek'] ?? '') ?><?php if (!empty($row['sub_aspek'])): ?><br><small class="text-muted"><?= e($row['sub_aspek']) ?></small><?php endif; ?></td>
                  <td>
                    <?= e($row['pernyataan'] ?? '') ?>
                    <?php if (!empty($row['definisi'])): ?>
                      <button type="button" class="btn btn-link btn-sm p-0 ms-1 align-baseline" title="Lihat definisi operasional"
                              data-bs-toggle="modal" data-bs-target="#definisiModal"
                              data-definisi-kode="<?= e($row['kode'] ?? '') ?>"
                              data-definisi-text="<?= e($row['definisi']) ?>">
                        <i class="bi bi-info-circle"></i>
                      </button>
                    <?php endif; ?>
                  </td>
                  <td class="text-center">
                    <a href="<?= e(url($baseUrl . '?instrumen=' . $id)) ?>" class="badge bg-info-subtle text-info-emphasis text-decoration-none">
                      <?= e($row['jumlah_pilihan'] ?? 0) ?>
                    </a>
                  </td>
                  <td class="text-center">
                    <?php if ($aktif): ?>
                      <span class="badge bg-success-subtle text-success-emphasis">Aktif</span>
                    <?php else: ?>
                      <span class="badge bg-secondary-subtle text-secondary-emphasis">Nonaktif</span>
                    <?php endif; ?>
                  </td>
                  <td class="text-end">
                    <button type="button" class="btn btn-outline-primary btn-sm" title="Edit"
                            data-bs-toggle="modal" data-bs-target="#crudModal"
                            data-action="<?= e(url($baseUrl . '/' . $id)) ?>"
                            data-title="Edit <?= e($labelTipe) ?>"
                            data-fields="<?= e(json_encode($fields, JSON_UNESCAPED_UNICODE)) ?>">
                      <i class="bi bi-pencil-square"></i>
                    </button>
                    <a href="<?= e(url($baseUrl . '?instrumen=' . $id)) ?>" class="btn btn-outline-info btn-sm" title="Kelola Pilihan">
                      <i class="bi bi-ui-checks"></i>
                    </a>
                    <form method="post" action="<?= e(url($baseUrl . '/' . $id . '/hapus')) ?>"
                          class="d-inline" data-confirm="Hapus instrumen &quot;<?= e($row['kode'] ?? '') ?>&quot;?">
                      <?= csrf_field() ?>
                      <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <?= partial('partials/pagination', ['page' => $page, 'totalPages' => $totalPages ?? 1, 'baseUrl' => $baseUrl, 'q' => $q]) ?>

      <?php endif; ?>
    </div>

    <?php if ($selected !== null): ?>
      <?php $selId = (int) ($selected['id'] ?? 0); ?>
      <div class="simfoni-box mt-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
          <h6 class="mb-0">
            <i class="bi bi-ui-checks me-2"></i>Pilihan Jawaban —
            <span class="fw-semibold"><?= e($selected['kode'] ?? '') ?></span>
          </h6>
          <div class="d-flex gap-2">
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#pilihanModal">
              <i class="bi bi-plus-lg me-1"></i>Tambah Pilihan
            </button>
            <a href="<?= e(url($baseUrl)) ?>" class="btn btn-outline-secondary btn-sm">
              <i class="bi bi-x-lg me-1"></i>Tutup
            </a>
          </div>
        </div>

        <p class="text-muted small mb-2"><?= e($selected['pernyataan'] ?? '') ?></p>

        <div class="table-responsive">
          <table class="table table-striped table-sm align-middle mb-0">
            <thead>
              <tr>
                <th style="width:80px">Label</th>
                <th style="width:90px" class="text-center">Nilai</th>
                <th>Deskripsi</th>
                <th class="text-end" style="width:80px">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($pilihan === []): ?>
                <tr><td colspan="4" class="text-center text-muted py-3">Belum ada pilihan jawaban.</td></tr>
              <?php else: ?>
                <?php foreach ($pilihan as $pj): ?>
                  <?php $pid = (int) ($pj['id'] ?? 0); ?>
                  <tr>
                    <td><span class="badge bg-dark-subtle text-dark-emphasis"><?= e($pj['label'] ?? '') ?></span></td>
                    <td class="text-center"><?= e($pj['nilai'] ?? 0) ?></td>
                    <td><?= e($pj['deskripsi'] ?? '') ?></td>
                    <td class="text-end">
                      <form method="post" action="<?= e(url($baseUrl . '/pilihan/' . $pid . '/hapus')) ?>"
                            class="d-inline" data-confirm="Hapus pilihan &quot;<?= e($pj['label'] ?? '') ?>&quot;?">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Modal CRUD Instrumen -->
<div class="modal fade crud-modal" id="crudModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="post" action="<?= e(url($baseUrl)) ?>">
        <?= csrf_field() ?>
        <div class="modal-header">
          <h5 class="modal-title" data-crud-title>Tambah <?= e($labelTipe) ?></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-3">
              <label class="form-label">Kode <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="kode" maxlength="10" required autocomplete="off">
            </div>
            <div class="col-md-3">
              <label class="form-label">Urutan</label>
              <input type="number" class="form-control" name="urutan" value="0" min="0">
            </div>
            <div class="col-md-6 d-flex align-items-end">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="aktif" id="instrumenAktif" value="1" checked>
                <label class="form-check-label" for="instrumenAktif">Aktif</label>
              </div>
            </div>
            <div class="col-md-6">
              <label class="form-label">Aspek</label>
              <input type="text" class="form-control" name="aspek" maxlength="100" autocomplete="off">
            </div>
            <div class="col-md-6">
              <label class="form-label">Sub Aspek</label>
              <input type="text" class="form-control" name="sub_aspek" maxlength="100" autocomplete="off">
            </div>
            <div class="col-12">
              <label class="form-label">Pernyataan <span class="text-danger">*</span></label>
              <textarea class="form-control" name="pernyataan" rows="2" required></textarea>
            </div>
            <div class="col-12">
              <label class="form-label">Definisi Operasional</label>
              <textarea class="form-control" name="definisi" rows="4"
                        placeholder="Penjelasan detail cara penilaian / indikator."></textarea>
              <small class="text-muted">Teks biasa; HTML tidak dieksekusi (ditampilkan apa adanya).</small>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Definisi Operasional (read-only, escaped) -->
<div class="modal fade" id="definisiModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Definisi Operasional: <span data-definisi-title></span></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <p class="mb-0" style="white-space:pre-wrap" data-definisi-body></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<?php if ($selected !== null): ?>
<!-- Modal Tambah Pilihan Jawaban -->
<div class="modal fade" id="pilihanModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post" action="<?= e(url($baseUrl . '/' . (int) ($selected['id'] ?? 0) . '/pilihan')) ?>">
        <?= csrf_field() ?>
        <div class="modal-header">
          <h5 class="modal-title">Tambah Pilihan — <?= e($selected['kode'] ?? '') ?></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-4">
              <label class="form-label">Label <span class="text-danger">*</span></label>
              <input type="text" class="form-control text-center" name="label" maxlength="1" required autocomplete="off" placeholder="a">
            </div>
            <div class="col-8">
              <label class="form-label">Nilai <span class="text-danger">*</span></label>
              <input type="number" class="form-control" name="nilai" required value="0">
            </div>
            <div class="col-12">
              <label class="form-label">Deskripsi <span class="text-danger">*</span></label>
              <textarea class="form-control" name="deskripsi" rows="2" maxlength="255" required></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>

<script>
  // Definisi modal: isi judul + body via textContent (tanpa innerHTML → aman XSS).
  (function () {
    var modal = document.getElementById('definisiModal');
    if (!modal) { return; }
    modal.addEventListener('show.bs.modal', function (event) {
      var btn = event.relatedTarget;
      if (!btn) { return; }
      var title = modal.querySelector('[data-definisi-title]');
      var body = modal.querySelector('[data-definisi-body]');
      if (title) { title.textContent = btn.getAttribute('data-definisi-kode') || ''; }
      if (body) { body.textContent = btn.getAttribute('data-definisi-text') || ''; }
    });
  })();
</script>
