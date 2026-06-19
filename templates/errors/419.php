<?php
/**
 * SIMFONI — Halaman 419 (Sesi/Token Kedaluwarsa). Dirender di dalam layout app.
 */
?>
<div class="dashboard-simfoni">
  <div class="content-container">
    <div class="simfoni-box text-center py-5">
      <i class="bi bi-hourglass-split" style="font-size: 4rem; color: #ffb94a;"></i>
      <h1 class="mt-3" style="font-weight: 800;">419</h1>
      <h5 class="mb-2">Sesi Kedaluwarsa</h5>
      <p class="text-muted">
        Token keamanan tidak valid atau sesi Anda telah berakhir.
        Muat ulang halaman lalu coba kembali.
      </p>
      <a href="<?= e(url('/')) ?>" class="btn btn-primary mt-2">
        <i class="bi bi-arrow-clockwise me-2"></i>Kembali ke Beranda
      </a>
    </div>
  </div>
</div>
