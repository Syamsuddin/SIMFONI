<?php
/**
 * SIMFONI — Master Tahun (daftar + modal CRUD). Mengikuti pola modul referensi OPD.
 *
 * Data: $rows, $page, $totalPages, $total, $perPage, $baseUrl.
 * Semua output dinamis diescape via e(); semua form POST membawa csrf_field().
 * Modal diisi oleh assets/js/master.js (data-action / data-fields).
 */
/** @var array<int,array<string,mixed>> $rows */
$rows = $rows ?? [];
$total = $total ?? 0;
$page = $page ?? 1;
$perPage = $perPage ?? 20;
$baseUrl = $baseUrl ?? '/master/tahun';
?>
<div class="dashboard-simfoni">
  <div class="content-container">
    <?= partial('partials/flash') ?>

    <div class="simfoni-box">
      <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h5 class="mb-0"><i class="bi bi-calendar3 me-2"></i>Master Tahun</h5>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#crudModal"
                data-action="<?= e(url($baseUrl)) ?>" data-title="Tambah Tahun">
          <i class="bi bi-plus-lg me-1"></i>Tambah Tahun
        </button>
      </div>

      <div class="d-flex align-items-center justify-content-end mb-3">
        <span class="text-muted small">Total: <?= e($total) ?> tahun</span>
      </div>

      <div class="table-responsive">
        <table class="table table-hover table-striped table-sm align-middle mb-2">
          <thead>
            <tr>
              <th style="width:48px">No</th>
              <th>Tahun</th>
              <th style="width:140px">Status</th>
              <th class="text-end" style="width:200px">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($rows === []): ?>
              <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data tahun.</td></tr>
            <?php else: ?>
              <?php $no = ($page - 1) * $perPage; ?>
              <?php foreach ($rows as $row): ?>
                <?php
                  $id = (int) ($row['id'] ?? 0);
                  $aktif = (int) ($row['aktif'] ?? 0) === 1;
                  $fields = [
                      'nama_tahun' => (string) ($row['nama_tahun'] ?? ''),
                  ];
                ?>
                <tr>
                  <td><?= e(++$no) ?></td>
                  <td><?= e($row['nama_tahun'] ?? '') ?></td>
                  <td>
                    <?php if ($aktif): ?>
                      <span class="badge bg-success-subtle text-success-emphasis"><i class="bi bi-check-circle me-1"></i>Aktif</span>
                    <?php else: ?>
                      <span class="badge bg-secondary-subtle text-secondary-emphasis">Nonaktif</span>
                    <?php endif; ?>
                  </td>
                  <td class="text-end">
                    <?php if (!$aktif): ?>
                      <form method="post" action="<?= e(url($baseUrl . '/' . $id . '/aktifkan')) ?>"
                            class="d-inline" data-confirm="Aktifkan tahun &quot;<?= e($row['nama_tahun'] ?? '') ?>&quot;? Tahun aktif lain akan dinonaktifkan.">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-outline-success btn-sm" title="Aktifkan">
                          <i class="bi bi-check2-circle me-1"></i>Aktifkan
                        </button>
                      </form>
                    <?php endif; ?>
                    <button type="button" class="btn btn-outline-primary btn-sm" title="Edit"
                            data-bs-toggle="modal" data-bs-target="#crudModal"
                            data-action="<?= e(url($baseUrl . '/' . $id)) ?>"
                            data-title="Edit Tahun"
                            data-fields="<?= e(json_encode($fields, JSON_UNESCAPED_UNICODE)) ?>">
                      <i class="bi bi-pencil-square"></i>
                    </button>
                    <?php if (!$aktif): ?>
                      <form method="post" action="<?= e(url($baseUrl . '/' . $id . '/hapus')) ?>"
                            class="d-inline" data-confirm="Hapus tahun &quot;<?= e($row['nama_tahun'] ?? '') ?>&quot;?">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                      </form>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <?= partial('partials/pagination', ['page' => $page, 'totalPages' => $totalPages ?? 1, 'baseUrl' => $baseUrl, 'q' => '']) ?>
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
          <h5 class="modal-title" data-crud-title>Tambah Tahun</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Tahun <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="nama_tahun" maxlength="4" inputmode="numeric"
                   pattern="\d{4}" placeholder="mis. 2026" required>
            <div class="form-text">4 digit angka, mis. 2026.</div>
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
