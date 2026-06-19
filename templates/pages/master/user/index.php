<?php
/**
 * SIMFONI — Master Pengguna (daftar + modal CRUD). Mengikuti pola modul OPD.
 *
 * Data: $rows, $levels, $q, $page, $totalPages, $total, $baseUrl.
 * Semua output dinamis diescape via e(); semua form POST membawa csrf_field().
 * Modal diisi oleh assets/js/master.js (data-action / data-fields).
 * Edit TIDAK memuat field password (gunakan tombol Reset Password).
 */
/** @var array<int,array<string,mixed>> $rows */
/** @var array<int,array<string,mixed>> $levels */
$rows = $rows ?? [];
$levels = $levels ?? [];
$q = $q ?? '';
$total = $total ?? 0;
$page = $page ?? 1;
$perPage = $perPage ?? 20;
$baseUrl = $baseUrl ?? '/master/user';
?>
<div class="dashboard-simfoni">
  <div class="content-container">
    <?= partial('partials/flash') ?>

    <div class="simfoni-box">
      <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h5 class="mb-0"><i class="bi bi-people me-2"></i>Master Pengguna</h5>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#crudModal"
                data-action="<?= e(url($baseUrl)) ?>" data-title="Tambah Pengguna">
          <i class="bi bi-plus-lg me-1"></i>Tambah Pengguna
        </button>
      </div>

      <form method="get" action="<?= e(url($baseUrl)) ?>" class="row g-2 mb-3">
        <div class="col-sm-6 col-md-4">
          <div class="input-group input-group-sm">
            <input type="text" class="form-control" name="q" value="<?= e($q) ?>" placeholder="Cari nama / username…">
            <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
            <?php if ($q !== ''): ?>
              <a class="btn btn-outline-secondary" href="<?= e(url($baseUrl)) ?>">Reset</a>
            <?php endif; ?>
          </div>
        </div>
        <div class="col d-flex align-items-center justify-content-end">
          <span class="text-muted small">Total: <?= e($total) ?> pengguna</span>
        </div>
      </form>

      <div class="table-responsive">
        <table class="table table-hover table-striped table-sm align-middle mb-2">
          <thead>
            <tr>
              <th style="width:48px">No</th>
              <th>Nama</th>
              <th style="width:160px">Username</th>
              <th style="width:140px">Level</th>
              <th class="text-center" style="width:100px">Status</th>
              <th class="text-end" style="width:180px">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($rows === []): ?>
              <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data pengguna.</td></tr>
            <?php else: ?>
              <?php $no = ($page - 1) * $perPage; ?>
              <?php foreach ($rows as $row): ?>
                <?php
                  $rid = (int) ($row['id'] ?? 0);
                  $status = (string) ($row['status'] ?? 'aktif');
                  $fields = [
                      'nama_lengkap' => (string) ($row['nama_lengkap'] ?? ''),
                      'username'     => (string) ($row['username'] ?? ''),
                      'level_id'     => (string) ((int) ($row['level_id'] ?? 0)),
                      'status'       => $status,
                  ];
                ?>
                <tr>
                  <td><?= e(++$no) ?></td>
                  <td><?= e($row['nama_lengkap'] ?? '') ?></td>
                  <td><?= e($row['username'] ?? '') ?></td>
                  <td><?= e($row['nama_level'] ?? '-') ?></td>
                  <td class="text-center">
                    <?php if ($status === 'aktif'): ?>
                      <span class="badge bg-success-subtle text-success-emphasis">Aktif</span>
                    <?php else: ?>
                      <span class="badge bg-secondary-subtle text-secondary-emphasis">Nonaktif</span>
                    <?php endif; ?>
                  </td>
                  <td class="text-end">
                    <button type="button" class="btn btn-outline-primary btn-sm" title="Edit"
                            data-bs-toggle="modal" data-bs-target="#crudModal"
                            data-action="<?= e(url($baseUrl . '/' . $rid)) ?>"
                            data-title="Edit Pengguna"
                            data-fields="<?= e(json_encode($fields, JSON_UNESCAPED_UNICODE)) ?>">
                      <i class="bi bi-pencil-square"></i>
                    </button>
                    <form method="post" action="<?= e(url($baseUrl . '/' . $rid . '/reset-password')) ?>"
                          class="d-inline" data-confirm="Reset password &quot;<?= e($row['username'] ?? '') ?>&quot;?">
                      <?= csrf_field() ?>
                      <button type="submit" class="btn btn-outline-warning btn-sm" title="Reset Password"><i class="bi bi-key"></i></button>
                    </form>
                    <form method="post" action="<?= e(url($baseUrl . '/' . $rid . '/hapus')) ?>"
                          class="d-inline" data-confirm="Hapus pengguna &quot;<?= e($row['nama_lengkap'] ?? '') ?>&quot;?">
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
          <h5 class="modal-title" data-crud-title>Tambah Pengguna</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="nama_lengkap" maxlength="100" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Username <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="username" maxlength="50" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Level <span class="text-danger">*</span></label>
            <select class="form-select" name="level_id" required>
              <option value="">— Pilih Level —</option>
              <?php foreach ($levels as $level): ?>
                <option value="<?= e((int) ($level['id'] ?? 0)) ?>"><?= e($level['nama_level'] ?? '') ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Status <span class="text-danger">*</span></label>
            <select class="form-select" name="status" required>
              <option value="aktif">Aktif</option>
              <option value="nonaktif">Nonaktif</option>
            </select>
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
