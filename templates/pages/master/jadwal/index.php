<?php
/**
 * SIMFONI — Master Jadwal Evaluasi (daftar + modal CRUD).
 *
 * Data: $rows, $tahunList, $tahapanList, $q, $page, $totalPages, $total, $baseUrl.
 * Semua output dinamis diescape via e(); semua form POST membawa csrf_field().
 * Modal diisi oleh assets/js/master.js (data-action / data-fields).
 */
/** @var array<int,array<string,mixed>> $rows */
$rows = $rows ?? [];
$tahunList = $tahunList ?? [];
$tahapanList = $tahapanList ?? [];
$q = $q ?? '';
$total = $total ?? 0;
$page = $page ?? 1;
$perPage = $perPage ?? 20;
$baseUrl = $baseUrl ?? '/master/jadwal';

$fmtDate = static function (mixed $value): string {
    $value = (string) $value;
    if ($value === '') {
        return '';
    }
    $ts = strtotime($value);

    return $ts === false ? $value : date('d-m-Y', $ts);
};
?>
<div class="dashboard-simfoni">
  <div class="content-container">
    <?= partial('partials/flash') ?>

    <div class="simfoni-box">
      <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h5 class="mb-0"><i class="bi bi-calendar-event me-2"></i>Master Jadwal Evaluasi</h5>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#crudModal"
                data-action="<?= e(url($baseUrl)) ?>" data-title="Tambah Jadwal">
          <i class="bi bi-plus-lg me-1"></i>Tambah Jadwal
        </button>
      </div>

      <form method="get" action="<?= e(url($baseUrl)) ?>" class="row g-2 mb-3">
        <div class="col-sm-6 col-md-4">
          <div class="input-group input-group-sm">
            <input type="text" class="form-control" name="q" value="<?= e($q) ?>" placeholder="Cari tahun / tahapan…">
            <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
            <?php if ($q !== ''): ?>
              <a class="btn btn-outline-secondary" href="<?= e(url($baseUrl)) ?>">Reset</a>
            <?php endif; ?>
          </div>
        </div>
        <div class="col d-flex align-items-center justify-content-end">
          <span class="text-muted small">Total: <?= e($total) ?> jadwal</span>
        </div>
      </form>

      <div class="table-responsive">
        <table class="table table-hover table-striped table-sm align-middle mb-2">
          <thead>
            <tr>
              <th style="width:48px">No</th>
              <th style="width:110px">Tahun</th>
              <th>Tahapan</th>
              <th style="width:130px">Mulai</th>
              <th style="width:130px">Selesai</th>
              <th class="text-center" style="width:80px">Status</th>
              <th class="text-end" style="width:130px">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($rows === []): ?>
              <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data jadwal.</td></tr>
            <?php else: ?>
              <?php $no = ($page - 1) * $perPage; ?>
              <?php foreach ($rows as $row): ?>
                <?php
                  $fields = [
                      'tahun_id'   => (string) ($row['tahun_id'] ?? ''),
                      'tahapan_id' => (string) ($row['tahapan_id'] ?? ''),
                      'mulai'      => (string) ($row['mulai'] ?? ''),
                      'selesai'    => (string) ($row['selesai'] ?? ''),
                      'aktif'      => (string) ((int) ($row['aktif'] ?? 0)),
                  ];
                  $aktif = (int) ($row['aktif'] ?? 0) === 1;
                ?>
                <tr>
                  <td><?= e(++$no) ?></td>
                  <td><?= e($row['nama_tahun'] ?? '') ?></td>
                  <td><?= e($row['nama_tahapan'] ?? ($row['tahapan'] ?? '')) ?></td>
                  <td><?= e($fmtDate($row['mulai'] ?? '')) ?></td>
                  <td><?= e($fmtDate($row['selesai'] ?? '')) ?></td>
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
                            data-action="<?= e(url($baseUrl . '/' . (int) ($row['id'] ?? 0))) ?>"
                            data-title="Edit Jadwal"
                            data-fields="<?= e(json_encode($fields, JSON_UNESCAPED_UNICODE)) ?>">
                      <i class="bi bi-pencil-square"></i>
                    </button>
                    <form method="post" action="<?= e(url($baseUrl . '/' . (int) ($row['id'] ?? 0) . '/hapus')) ?>"
                          class="d-inline" data-confirm="Hapus jadwal tahapan &quot;<?= e($row['nama_tahapan'] ?? ($row['tahapan'] ?? '')) ?>&quot;?">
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
    </div>
  </div>
</div>

<!-- Modal CRUD -->
<div class="modal fade crud-modal" id="crudModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post" action="<?= e(url($baseUrl)) ?>">
        <?= csrf_field() ?>
        <div class="modal-header">
          <h5 class="modal-title" data-crud-title>Tambah Jadwal</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Tahun <span class="text-danger">*</span></label>
            <select class="form-select" name="tahun_id" required>
              <option value="">— Pilih Tahun —</option>
              <?php foreach ($tahunList as $t): ?>
                <option value="<?= e((int) ($t['id'] ?? 0)) ?>"><?= e($t['nama_tahun'] ?? '') ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Tahapan <span class="text-danger">*</span></label>
            <select class="form-select" name="tahapan_id" required>
              <option value="">— Pilih Tahapan —</option>
              <?php foreach ($tahapanList as $th): ?>
                <option value="<?= e((int) ($th['id'] ?? 0)) ?>"><?= e($th['nama_tahapan'] ?? '') ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="row g-3">
            <div class="col-sm-6 mb-3">
              <label class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
              <input type="date" class="form-control" name="mulai" required>
            </div>
            <div class="col-sm-6 mb-3">
              <label class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
              <input type="date" class="form-control" name="selesai" required>
            </div>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="aktif" value="1" id="jadwalAktif" checked>
            <label class="form-check-label" for="jadwalAktif">Aktif</label>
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
