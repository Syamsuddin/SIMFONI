<?php
/**
 * SIMFONI — Halaman "Dalam Pengembangan" (placeholder modul).
 *
 * Dirender oleh PlaceholderController untuk rute menu yang controllernya belum
 * dibangun. Menampilkan label modul yang diminta (sudah diresolusi dari
 * config/menu.php). Dirender di dalam layout app.
 *
 * @var string $label
 */
$label = isset($label) && (string) $label !== '' ? (string) $label : 'Modul';
?>
<div class="dashboard-simfoni">
  <div class="content-container">
    <div class="simfoni-box text-center py-5">
      <i class="bi bi-cone-striped" style="font-size: 4rem; color: #ffb94a;"></i>
      <h4 class="mt-3" style="font-weight: 800;"><?= e($label) ?></h4>
      <span class="simfoni-badge">Dalam Pengembangan</span>
      <p class="text-muted mt-2">
        Modul <strong><?= e($label) ?></strong> sedang dalam tahap pengembangan
        dan akan segera tersedia.
      </p>
      <a href="<?= e(url('/')) ?>" class="btn btn-primary mt-2">
        <i class="bi bi-house-fill me-2"></i>Kembali ke Beranda
      </a>
    </div>
  </div>
</div>
