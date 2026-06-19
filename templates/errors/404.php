<?php
/**
 * SIMFONI — Halaman 404 (Tidak Ditemukan). Dirender di dalam layout app.
 */
?>
<div class="dashboard-simfoni">
  <div class="content-container">
    <div class="simfoni-box text-center py-5">
      <i class="bi bi-compass" style="font-size: 4rem; color: #3491fa;"></i>
      <h1 class="mt-3" style="font-weight: 800;">404</h1>
      <h5 class="mb-2">Halaman Tidak Ditemukan</h5>
      <p class="text-muted">Maaf, halaman yang Anda cari tidak tersedia atau telah dipindahkan.</p>
      <a href="<?= e(url('/')) ?>" class="btn btn-primary mt-2">
        <i class="bi bi-house-fill me-2"></i>Kembali ke Beranda
      </a>
    </div>
  </div>
</div>
