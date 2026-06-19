<?php
/**
 * SIMFONI — Halaman 403 (Akses Ditolak). Dirender di dalam layout app.
 */
?>
<div class="dashboard-simfoni">
  <div class="content-container">
    <div class="simfoni-box text-center py-5">
      <i class="bi bi-shield-lock-fill" style="font-size: 4rem; color: #fa6053;"></i>
      <h1 class="mt-3" style="font-weight: 800;">403</h1>
      <h5 class="mb-2">Akses Ditolak</h5>
      <p class="text-muted">Anda tidak memiliki hak akses untuk membuka halaman ini.</p>
      <a href="<?= e(url('/')) ?>" class="btn btn-primary mt-2">
        <i class="bi bi-house-fill me-2"></i>Kembali ke Beranda
      </a>
    </div>
  </div>
</div>
