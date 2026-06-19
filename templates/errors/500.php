<?php
/**
 * SIMFONI — Halaman 500 (Kesalahan Sistem). Dirender di dalam layout app.
 *
 * Tidak pernah menampilkan detail exception ke klien (ARCH_CONTRACTS §0/§3);
 * ErrorHandler menyediakan fallback HTML inline bila lapisan view tidak siap.
 */
?>
<div class="dashboard-simfoni">
  <div class="content-container">
    <div class="simfoni-box text-center py-5">
      <i class="bi bi-exclamation-octagon-fill" style="font-size: 4rem; color: #fa6053;"></i>
      <h1 class="mt-3" style="font-weight: 800;">500</h1>
      <h5 class="mb-2">Terjadi Kesalahan Sistem</h5>
      <p class="text-muted">
        Maaf, terjadi kesalahan saat memproses permintaan Anda.
        Tim kami telah dicatat untuk menindaklanjuti. Silakan coba beberapa saat lagi.
      </p>
      <a href="<?= e(url('/')) ?>" class="btn btn-primary mt-2">
        <i class="bi bi-house-fill me-2"></i>Kembali ke Beranda
      </a>
    </div>
  </div>
</div>
