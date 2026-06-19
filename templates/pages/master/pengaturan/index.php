<?php
/**
 * SIMFONI — Master Pengaturan (form pengaturan aplikasi + info sistem).
 *
 * Data: $settings (peta key=>value untuk app_name/instansi/marquee_default),
 *       $system (info read-only), $baseUrl.
 * Semua output dinamis diescape via e(); form POST membawa csrf_field().
 * Pengaturan disimpan ke tabel app_settings (BUKAN ke berkas PHP).
 */
/** @var array<string,string> $settings */
$settings = $settings ?? [];
/** @var array<string,string> $system */
$system = $system ?? [];
$baseUrl = $baseUrl ?? '/master/pengaturan';

$appName  = (string) ($settings['app_name'] ?? '');
$instansi = (string) ($settings['instansi'] ?? '');
$marquee  = (string) ($settings['marquee_default'] ?? '');
?>
<div class="dashboard-simfoni">
  <div class="content-container">
    <?= partial('partials/flash') ?>

    <div class="row g-3">
      <div class="col-lg-8">
        <div class="simfoni-box">
          <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <h5 class="mb-0"><i class="bi bi-gear me-2"></i>Pengaturan Aplikasi</h5>
          </div>

          <form method="post" action="<?= e(url($baseUrl)) ?>">
            <?= csrf_field() ?>
            <div class="mb-3">
              <label class="form-label" for="app_name">Nama Aplikasi</label>
              <input type="text" class="form-control" id="app_name" name="app_name"
                     maxlength="100" value="<?= e($appName) ?>" placeholder="contoh: SIMFONI ARSIP">
              <div class="form-text">Ditampilkan pada judul dan kepala halaman.</div>
            </div>
            <div class="mb-3">
              <label class="form-label" for="instansi">Instansi</label>
              <input type="text" class="form-control" id="instansi" name="instansi"
                     maxlength="150" value="<?= e($instansi) ?>" placeholder="Nama instansi / pemerintah daerah">
            </div>
            <div class="mb-3">
              <label class="form-label" for="marquee_default">Teks Berjalan (Marquee) Default</label>
              <textarea class="form-control" id="marquee_default" name="marquee_default"
                        rows="3" maxlength="500" placeholder="Teks pengumuman berjalan default"><?= e($marquee) ?></textarea>
              <div class="form-text">Maksimal 500 karakter.</div>
            </div>
            <div class="text-end">
              <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Pengaturan</button>
            </div>
          </form>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="simfoni-box">
          <h5 class="mb-3"><i class="bi bi-info-circle me-2"></i>Informasi Sistem</h5>
          <ul class="list-group list-group-flush">
            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
              <span class="text-muted">Tahun Aktif</span>
              <span class="fw-semibold"><?= e($system['tahun_aktif'] ?? '—') ?></span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
              <span class="text-muted">Environment</span>
              <span class="badge bg-secondary-subtle text-secondary-emphasis"><?= e($system['environment'] ?? '—') ?></span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
              <span class="text-muted">Versi PHP</span>
              <span class="fw-semibold"><?= e($system['php_version'] ?? '—') ?></span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
              <span class="text-muted">Status Database</span>
              <?php $connected = ($system['db_status'] ?? '') === 'Terhubung'; ?>
              <span class="badge <?= $connected ? 'bg-success-subtle text-success-emphasis' : 'bg-danger-subtle text-danger-emphasis' ?>">
                <?= e($system['db_status'] ?? '—') ?>
              </span>
            </li>
          </ul>
          <p class="text-muted small mb-0 mt-3">
            <i class="bi bi-shield-lock me-1"></i>Pengaturan disimpan di basis data, bukan di berkas konfigurasi.
          </p>
        </div>
      </div>
    </div>
  </div>
</div>
