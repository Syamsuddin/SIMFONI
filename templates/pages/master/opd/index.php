<?php
/**
 * SIMFONI — Master OPD (daftar + modal CRUD). Modul referensi pola F4.
 *
 * Data: $rows, $q, $page, $totalPages, $total, $baseUrl.
 * Semua output dinamis diescape via e(); semua form POST membawa csrf_field().
 * Modal diisi oleh assets/js/master.js (data-action / data-fields).
 */
/** @var array<int,array<string,mixed>> $rows */
$rows = $rows ?? [];
$q = $q ?? '';
$total = $total ?? 0;
$page = $page ?? 1;
$perPage = $perPage ?? 20;
$baseUrl = $baseUrl ?? '/master/opd';
?>
<div class="dashboard-simfoni">
  <div class="content-container">
    <?= partial('partials/flash') ?>

    <div class="simfoni-box">
      <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h5 class="mb-0"><i class="bi bi-building me-2"></i>Master OPD</h5>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#crudModal"
                data-action="<?= e(url($baseUrl)) ?>" data-title="Tambah OPD">
          <i class="bi bi-plus-lg me-1"></i>Tambah OPD
        </button>
      </div>

      <form method="get" action="<?= e(url($baseUrl)) ?>" class="row g-2 mb-3">
        <div class="col-sm-6 col-md-4">
          <div class="input-group input-group-sm">
            <input type="text" class="form-control" name="q" value="<?= e($q) ?>" placeholder="Cari nama / singkatan…">
            <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
            <?php if ($q !== ''): ?>
              <a class="btn btn-outline-secondary" href="<?= e(url($baseUrl)) ?>">Reset</a>
            <?php endif; ?>
          </div>
        </div>
        <div class="col d-flex align-items-center justify-content-end">
          <span class="text-muted small">Total: <?= e($total) ?> OPD</span>
        </div>
      </form>

      <div class="table-responsive">
        <table class="table table-hover table-striped table-sm align-middle mb-2">
          <thead>
            <tr>
              <th style="width:48px">No</th>
              <th>Nama OPD</th>
              <th style="width:110px">Singkatan</th>
              <th>Alamat</th>
              <th class="text-center" style="width:64px">UK</th>
              <th class="text-center" style="width:64px">UP</th>
              <th class="text-end" style="width:130px">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($rows === []): ?>
              <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data OPD.</td></tr>
            <?php else: ?>
              <?php $no = ($page - 1) * $perPage; ?>
              <?php foreach ($rows as $row): ?>
                <?php
                  $fields = [
                      'nama_opd'  => (string) ($row['nama_opd'] ?? ''),
                      'singkatan' => (string) ($row['singkatan'] ?? ''),
                      'alamat'    => (string) ($row['alamat'] ?? ''),
                  ];
                ?>
                <tr>
                  <td><?= e(++$no) ?></td>
                  <td><?= e($row['nama_opd'] ?? '') ?></td>
                  <td><?= e($row['singkatan'] ?? '') ?></td>
                  <td><?= e($row['alamat'] ?? '') ?></td>
                  <td class="text-center"><span class="badge bg-info-subtle text-info-emphasis"><?= e($row['jumlah_uk'] ?? 0) ?></span></td>
                  <td class="text-center"><span class="badge bg-success-subtle text-success-emphasis"><?= e($row['jumlah_up'] ?? 0) ?></span></td>
                  <td class="text-end">
                    <button type="button" class="btn btn-outline-primary btn-sm" title="Edit"
                            data-bs-toggle="modal" data-bs-target="#crudModal"
                            data-action="<?= e(url($baseUrl . '/' . (int) ($row['id'] ?? 0))) ?>"
                            data-title="Edit OPD"
                            data-fields="<?= e(json_encode($fields, JSON_UNESCAPED_UNICODE)) ?>">
                      <i class="bi bi-pencil-square"></i>
                    </button>
                    <form method="post" action="<?= e(url($baseUrl . '/' . (int) ($row['id'] ?? 0) . '/hapus')) ?>"
                          class="d-inline" data-confirm="Hapus OPD &quot;<?= e($row['nama_opd'] ?? '') ?>&quot;?">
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
          <h5 class="modal-title" data-crud-title>Tambah OPD</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Nama OPD <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="nama_opd" maxlength="100" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Singkatan</label>
            <input type="text" class="form-control" name="singkatan" maxlength="20">
          </div>
          <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea class="form-control" name="alamat" rows="2" maxlength="255"></textarea>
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
