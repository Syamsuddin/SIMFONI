<?php
/**
 * SIMFONI — Master Penugasan (Auditor & PJ).
 *
 * Mengelola `user_opd_assignments` untuk semua peran non-admin.
 * Data: $rows, $users, $opd, $unitPengolah, $tahunList, $tahunId, $roles, $baseUrl.
 * Semua output dinamis diescape via e(); semua form POST membawa csrf_field().
 * Modal "Tambah" diisi/di-reset oleh assets/js/master.js (data-action).
 *
 * @var array<int,array<string,mixed>> $rows
 * @var array<int,array<string,mixed>> $users
 * @var array<int,array<string,mixed>> $opd
 * @var array<int,array<string,mixed>> $unitPengolah
 * @var array<int,array<string,mixed>> $tahunList
 * @var array<string,string> $roles
 */
$rows = $rows ?? [];
$users = $users ?? [];
$opd = $opd ?? [];
$unitPengolah = $unitPengolah ?? [];
$tahunList = $tahunList ?? [];
$tahunId = (int) ($tahunId ?? 0);
$roles = $roles ?? [];
$baseUrl = $baseUrl ?? '/master/auditor';

// Peta opd_id → daftar unit pengolah, untuk memfilter select up_id di klien.
$upByOpd = [];
foreach ($unitPengolah as $up) {
    $oid = (int) ($up['opd_id'] ?? 0);
    $upByOpd[$oid][] = [
        'id'        => (int) ($up['id'] ?? 0),
        'nama_unit' => (string) ($up['nama_unit'] ?? ''),
    ];
}
?>
<div class="dashboard-simfoni">
  <div class="content-container">
    <?= partial('partials/flash') ?>

    <div class="simfoni-box">
      <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h5 class="mb-0"><i class="bi bi-people-fill me-2"></i>Manajemen Penugasan (Auditor &amp; PJ)</h5>
        <button type="button" class="btn btn-primary btn-sm"
                <?= $tahunId > 0 ? '' : 'disabled' ?>
                data-bs-toggle="modal" data-bs-target="#crudModal"
                data-action="<?= e(url($baseUrl)) ?>" data-title="Tambah Penugasan">
          <i class="bi bi-plus-lg me-1"></i>Tambah Penugasan
        </button>
      </div>

      <form method="get" action="<?= e(url($baseUrl)) ?>" class="row g-2 mb-3">
        <div class="col-sm-6 col-md-4">
          <label class="form-label small mb-1">Tahun</label>
          <div class="input-group input-group-sm">
            <span class="input-group-text"><i class="bi bi-calendar3"></i></span>
            <select name="tahun_id" class="form-select" onchange="this.form.submit()">
              <?php if ($tahunList === []): ?>
                <option value="">— Tidak ada tahun —</option>
              <?php else: ?>
                <?php foreach ($tahunList as $t): ?>
                  <option value="<?= e((int) ($t['id'] ?? 0)) ?>" <?= $tahunId === (int) ($t['id'] ?? 0) ? 'selected' : '' ?>>
                    <?= e($t['nama_tahun'] ?? '') ?><?= (int) ($t['aktif'] ?? 0) === 1 ? ' (aktif)' : '' ?>
                  </option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
            <noscript><button class="btn btn-outline-secondary" type="submit">Tampilkan</button></noscript>
          </div>
        </div>
        <div class="col d-flex align-items-end justify-content-end">
          <span class="text-muted small">Total: <?= e(count($rows)) ?> penugasan</span>
        </div>
      </form>

      <div class="table-responsive">
        <table class="table table-hover table-striped table-sm align-middle mb-2">
          <thead>
            <tr>
              <th style="width:48px">No</th>
              <th>Nama User</th>
              <th>OPD</th>
              <th style="width:180px">Peran</th>
              <th>Unit Pengolah</th>
              <th class="text-end" style="width:90px">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($rows === []): ?>
              <tr><td colspan="6" class="text-center text-muted py-4">Belum ada penugasan untuk tahun ini.</td></tr>
            <?php else: ?>
              <?php $no = 0; ?>
              <?php foreach ($rows as $row): ?>
                <?php $roleKey = (string) ($row['role_in_opd'] ?? ''); ?>
                <tr>
                  <td><?= e(++$no) ?></td>
                  <td><?= e($row['nama_lengkap'] ?? '') ?></td>
                  <td>
                    <?= e($row['nama_opd'] ?? '') ?>
                    <?php if (!empty($row['singkatan'])): ?>
                      <span class="text-muted small">(<?= e($row['singkatan']) ?>)</span>
                    <?php endif; ?>
                  </td>
                  <td><span class="badge bg-info-subtle text-info-emphasis"><?= e($roles[$roleKey] ?? $roleKey) ?></span></td>
                  <td><?= e($row['nama_unit'] ?? '') !== '' ? e($row['nama_unit']) : '<span class="text-muted">—</span>' ?></td>
                  <td class="text-end">
                    <form method="post" action="<?= e(url($baseUrl . '/' . (int) ($row['id'] ?? 0) . '/hapus')) ?>"
                          class="d-inline" data-confirm="Hapus penugasan ini?">
                      <?= csrf_field() ?>
                      <input type="hidden" name="tahun_id" value="<?= e($tahunId) ?>">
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
  </div>
</div>

<!-- Modal Tambah Penugasan -->
<div class="modal fade crud-modal" id="crudModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post" action="<?= e(url($baseUrl)) ?>" id="assignmentForm">
        <?= csrf_field() ?>
        <div class="modal-header">
          <h5 class="modal-title" data-crud-title>Tambah Penugasan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">User <span class="text-danger">*</span></label>
            <select class="form-select" name="user_id" required>
              <option value="">— Pilih User —</option>
              <?php foreach ($users as $u): ?>
                <option value="<?= e((int) ($u['id'] ?? 0)) ?>">
                  <?= e($u['nama_lengkap'] ?? '') ?><?= !empty($u['username']) ? ' (' . e($u['username']) . ')' : '' ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">OPD <span class="text-danger">*</span></label>
            <select class="form-select" name="opd_id" id="assignOpd" required>
              <option value="">— Pilih OPD —</option>
              <?php foreach ($opd as $o): ?>
                <option value="<?= e((int) ($o['id'] ?? 0)) ?>">
                  <?= e($o['nama_opd'] ?? '') ?><?= !empty($o['singkatan']) ? ' (' . e($o['singkatan']) . ')' : '' ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Peran <span class="text-danger">*</span></label>
            <select class="form-select" name="role_in_opd" id="assignRole" required>
              <option value="">— Pilih Peran —</option>
              <?php foreach ($roles as $key => $label): ?>
                <option value="<?= e($key) ?>"><?= e($label) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3" id="upWrapper" style="display:none;">
            <label class="form-label">Unit Pengolah <span class="text-danger">*</span></label>
            <select class="form-select" name="up_id" id="assignUp">
              <option value="">— Pilih OPD terlebih dahulu —</option>
            </select>
            <div class="form-text">Wajib untuk peran Penanggung Jawab UP. Hanya unit milik OPD terpilih.</div>
          </div>
          <div class="mb-1">
            <label class="form-label">Tahun <span class="text-danger">*</span></label>
            <select class="form-select" name="tahun_id" required>
              <option value="">— Pilih Tahun —</option>
              <?php foreach ($tahunList as $t): ?>
                <option value="<?= e((int) ($t['id'] ?? 0)) ?>" <?= $tahunId === (int) ($t['id'] ?? 0) ? 'selected' : '' ?>>
                  <?= e($t['nama_tahun'] ?? '') ?><?= (int) ($t['aktif'] ?? 0) === 1 ? ' (aktif)' : '' ?>
                </option>
              <?php endforeach; ?>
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

<script>
(function () {
  'use strict';
  // Unit pengolah per OPD (id → [{id, nama_unit}]).
  var UP_BY_OPD = <?= json_encode($upByOpd, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

  var roleEl = document.getElementById('assignRole');
  var opdEl = document.getElementById('assignOpd');
  var upWrap = document.getElementById('upWrapper');
  var upEl = document.getElementById('assignUp');

  function rebuildUp() {
    if (!upEl) { return; }
    var opdId = opdEl ? parseInt(opdEl.value, 10) : 0;
    var list = (opdId && UP_BY_OPD[opdId]) ? UP_BY_OPD[opdId] : [];
    while (upEl.firstChild) { upEl.removeChild(upEl.firstChild); }
    var placeholder = document.createElement('option');
    placeholder.value = '';
    placeholder.textContent = opdId ? '— Pilih Unit Pengolah —' : '— Pilih OPD terlebih dahulu —';
    upEl.appendChild(placeholder);
    list.forEach(function (u) {
      var opt = document.createElement('option');
      opt.value = String(u.id);
      opt.textContent = u.nama_unit;
      upEl.appendChild(opt);
    });
  }

  function syncRole() {
    if (!roleEl || !upWrap || !upEl) { return; }
    var isUp = roleEl.value === 'penanggungjawab_up';
    upWrap.style.display = isUp ? '' : 'none';
    upEl.required = isUp;
    if (isUp) { rebuildUp(); }
  }

  if (roleEl) { roleEl.addEventListener('change', syncRole); }
  if (opdEl) { opdEl.addEventListener('change', function () { if (roleEl && roleEl.value === 'penanggungjawab_up') { rebuildUp(); } }); }

  // Reset tampilan saat modal dibuka (master.js sudah mereset nilai form).
  var modal = document.getElementById('crudModal');
  if (modal) {
    modal.addEventListener('shown.bs.modal', function () { syncRole(); });
  }
})();
</script>
