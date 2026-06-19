<?php
/**
 * SIMFONI — Master Organisasi (UK & UP per OPD). Pola F4 (modal CRUD).
 *
 * Data: $opds (id, nama_opd, singkatan), $ukByOpd[opd_id][], $upByOpd[opd_id][], $baseUrl.
 * Semua output dinamis diescape via e(); semua form POST membawa csrf_field().
 * Modal diisi oleh assets/js/master.js (data-action / data-fields).
 */
/** @var array<int,array<string,mixed>> $opds */
$opds = $opds ?? [];
/** @var array<int,array<int,array<string,mixed>>> $ukByOpd */
$ukByOpd = $ukByOpd ?? [];
/** @var array<int,array<int,array<string,mixed>>> $upByOpd */
$upByOpd = $upByOpd ?? [];
$baseUrl = $baseUrl ?? '/master/organisasi';

$ukStore = url($baseUrl . '/uk');
$upStore = url($baseUrl . '/up');

/**
 * Render satu sublist unit (UK atau UP) di dalam accordion.
 *
 * @param array<int,array<string,mixed>> $units
 */
$renderUnits = static function (array $units, string $type, int $opdId, string $baseUrl): void {
    $isUk = $type === 'uk';
    $editBase = url($baseUrl . '/' . $type);
    foreach ($units as $unit) {
        $unitId = (int) ($unit['id'] ?? 0);
        $fields = [
            'opd_id'           => (string) ($unit['opd_id'] ?? $opdId),
            'nama_unit'        => (string) ($unit['nama_unit'] ?? ''),
            'penanggung_jawab' => (string) ($unit['penanggung_jawab'] ?? ''),
            'kontak'           => (string) ($unit['kontak'] ?? ''),
            'alamat'           => (string) ($unit['alamat'] ?? ''),
            'aktif'            => (int) ($unit['aktif'] ?? 1) === 1 ? '1' : '0',
        ];
        $modalTarget = $isUk ? '#ukModal' : '#upModal';
        $editTitle = $isUk ? 'Edit Unit Kearsipan' : 'Edit Unit Pengolah';
        ?>
        <div class="d-flex justify-content-between align-items-start border rounded p-2 mb-2 bg-white">
          <div class="me-2">
            <div class="fw-semibold"><?= e($unit['nama_unit'] ?? '') ?>
              <?php if ((int) ($unit['aktif'] ?? 1) !== 1): ?>
                <span class="badge bg-secondary ms-1">Nonaktif</span>
              <?php endif; ?>
            </div>
            <?php if (!empty($unit['penanggung_jawab'])): ?>
              <div class="small text-muted"><i class="bi bi-person me-1"></i><?= e($unit['penanggung_jawab']) ?></div>
            <?php endif; ?>
            <?php if (!empty($unit['kontak'])): ?>
              <div class="small text-muted"><i class="bi bi-telephone me-1"></i><?= e($unit['kontak']) ?></div>
            <?php endif; ?>
            <?php if (!empty($unit['alamat'])): ?>
              <div class="small text-muted"><i class="bi bi-geo-alt me-1"></i><?= e($unit['alamat']) ?></div>
            <?php endif; ?>
          </div>
          <div class="text-nowrap">
            <button type="button" class="btn btn-outline-primary btn-sm" title="Edit"
                    data-bs-toggle="modal" data-bs-target="<?= e($modalTarget) ?>"
                    data-action="<?= e($editBase . '/' . $unitId) ?>"
                    data-title="<?= e($editTitle) ?>"
                    data-fields="<?= e(json_encode($fields, JSON_UNESCAPED_UNICODE)) ?>">
              <i class="bi bi-pencil-square"></i>
            </button>
            <form method="post" action="<?= e($editBase . '/' . $unitId . '/hapus') ?>"
                  class="d-inline" data-confirm="Hapus &quot;<?= e($unit['nama_unit'] ?? '') ?>&quot;?">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
            </form>
          </div>
        </div>
        <?php
    }
};
?>
<div class="dashboard-simfoni">
  <div class="content-container">
    <?= partial('partials/flash') ?>

    <div class="simfoni-box">
      <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h5 class="mb-0"><i class="bi bi-diagram-3 me-2"></i>Master Organisasi</h5>
        <span class="text-muted small">Total: <?= e(count($opds)) ?> OPD</span>
      </div>

      <?php if ($opds === []): ?>
        <div class="alert alert-info mb-0"><i class="bi bi-info-circle me-2"></i>Belum ada data OPD.</div>
      <?php else: ?>
        <div class="accordion" id="accordionOrganisasi">
          <?php $no = 0; ?>
          <?php foreach ($opds as $opd): ?>
            <?php
              $opdId = (int) ($opd['id'] ?? 0);
              $no++;
              $ukList = $ukByOpd[$opdId] ?? [];
              $upList = $upByOpd[$opdId] ?? [];
              $collapseId = 'collapseOpd' . $opdId;
              $headingId = 'headingOpd' . $opdId;
              $ukAddFields = ['opd_id' => (string) $opdId, 'aktif' => '1'];
              $upAddFields = ['opd_id' => (string) $opdId, 'aktif' => '1'];
            ?>
            <div class="accordion-item">
              <h2 class="accordion-header" id="<?= e($headingId) ?>">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#<?= e($collapseId) ?>" aria-expanded="false"
                        aria-controls="<?= e($collapseId) ?>">
                  <span class="badge bg-secondary me-2"><?= e($no) ?></span>
                  <strong><?= e($opd['nama_opd'] ?? '') ?></strong>
                  <?php if (!empty($opd['singkatan'])): ?>
                    <small class="text-muted ms-2">(<?= e($opd['singkatan']) ?>)</small>
                  <?php endif; ?>
                  <span class="badge bg-info-subtle text-info-emphasis ms-3"><?= e(count($ukList)) ?> UK</span>
                  <span class="badge bg-success-subtle text-success-emphasis ms-1"><?= e(count($upList)) ?> UP</span>
                </button>
              </h2>
              <div id="<?= e($collapseId) ?>" class="accordion-collapse collapse"
                   aria-labelledby="<?= e($headingId) ?>" data-bs-parent="#accordionOrganisasi">
                <div class="accordion-body">
                  <div class="row g-3">
                    <!-- Unit Kearsipan -->
                    <div class="col-md-6">
                      <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="mb-0"><i class="bi bi-archive me-1"></i>Unit Kearsipan</h6>
                        <button type="button" class="btn btn-primary btn-sm"
                                data-bs-toggle="modal" data-bs-target="#ukModal"
                                data-action="<?= e($ukStore) ?>" data-title="Tambah Unit Kearsipan"
                                data-fields="<?= e(json_encode($ukAddFields, JSON_UNESCAPED_UNICODE)) ?>">
                          <i class="bi bi-plus-lg me-1"></i>Tambah UK
                        </button>
                      </div>
                      <?php if ($ukList === []): ?>
                        <p class="text-muted fst-italic small mb-0">Belum ada Unit Kearsipan.</p>
                      <?php else: ?>
                        <?php $renderUnits($ukList, 'uk', $opdId, $baseUrl); ?>
                      <?php endif; ?>
                    </div>

                    <!-- Unit Pengolah -->
                    <div class="col-md-6">
                      <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="mb-0"><i class="bi bi-layers me-1"></i>Unit Pengolah</h6>
                        <button type="button" class="btn btn-success btn-sm"
                                data-bs-toggle="modal" data-bs-target="#upModal"
                                data-action="<?= e($upStore) ?>" data-title="Tambah Unit Pengolah"
                                data-fields="<?= e(json_encode($upAddFields, JSON_UNESCAPED_UNICODE)) ?>">
                          <i class="bi bi-plus-lg me-1"></i>Tambah UP
                        </button>
                      </div>
                      <?php if ($upList === []): ?>
                        <p class="text-muted fst-italic small mb-0">Belum ada Unit Pengolah.</p>
                      <?php else: ?>
                        <?php $renderUnits($upList, 'up', $opdId, $baseUrl); ?>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php
/**
 * Render satu modal unit (UK atau UP). Memakai .crud-modal + master.js.
 *
 * @param array<int,array<string,mixed>> $opds
 */
$renderModal = static function (string $modalId, string $title, string $storeUrl, array $opds): void {
    ?>
    <div class="modal fade crud-modal" id="<?= e($modalId) ?>" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <form method="post" action="<?= e($storeUrl) ?>">
            <?= csrf_field() ?>
            <div class="modal-header">
              <h5 class="modal-title" data-crud-title><?= e($title) ?></h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
              <div class="mb-3">
                <label class="form-label">OPD <span class="text-danger">*</span></label>
                <select class="form-select" name="opd_id" required>
                  <option value="">— Pilih OPD —</option>
                  <?php foreach ($opds as $opd): ?>
                    <option value="<?= e((int) ($opd['id'] ?? 0)) ?>">
                      <?= e($opd['nama_opd'] ?? '') ?><?= !empty($opd['singkatan']) ? ' (' . e($opd['singkatan']) . ')' : '' ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="mb-3">
                <label class="form-label">Nama Unit <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="nama_unit" maxlength="100" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Penanggung Jawab</label>
                <input type="text" class="form-control" name="penanggung_jawab" maxlength="100">
              </div>
              <div class="mb-3">
                <label class="form-label">Kontak</label>
                <input type="text" class="form-control" name="kontak" maxlength="50">
              </div>
              <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea class="form-control" name="alamat" rows="2" maxlength="255"></textarea>
              </div>
              <div class="form-check">
                <input type="checkbox" class="form-check-input" id="<?= e($modalId) ?>Aktif" name="aktif" value="1" checked>
                <label class="form-check-label" for="<?= e($modalId) ?>Aktif">Aktif</label>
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
    <?php
};
?>

<!-- Modal Unit Kearsipan -->
<?php $renderModal('ukModal', 'Tambah Unit Kearsipan', $ukStore, $opds); ?>

<!-- Modal Unit Pengolah -->
<?php $renderModal('upModal', 'Tambah Unit Pengolah', $upStore, $opds); ?>
