<?php
/**
 * SIMFONI — Halaman Login (kartu glassmorphism).
 *
 * Memakai kelas .login-* dari assets/css/login.css (diekstrak dari simfoni.css).
 * Form username/password men-submit POST /login dengan csrf_field(); nilai
 * username dipertahankan via old('username'); error login ditampilkan dari
 * flash. Stylesheet login dimuat khusus halaman ini (bukan global).
 *
 * Dirender di dalam layout app (konten = kartu login), sesuai ARCH_CONTRACTS.
 */
?>
<link href="<?= e(asset('css/login.css')) ?>" rel="stylesheet"/>

<div class="login-container">
  <div class="login-card">
    <div class="login-header">
      <i class="bi bi-shield-lock-fill logo-icon"></i>
      <h4>SIMFONI ARSIP</h4>
      <p>Sistem Informasi Monitoring &amp; Evaluasi Kearsipan</p>
    </div>
    <div class="login-body">
      <?php $error = old_flash('error'); ?>
      <?php if ($error !== null && (string) $error !== ''): ?>
        <div class="alert alert-danger" role="alert">
          <i class="bi bi-exclamation-triangle-fill me-2"></i><?= e($error) ?>
        </div>
      <?php endif; ?>

      <?php if (($req_error = $_GET['error'] ?? '') === 'session_expired'): ?>
        <div class="alert alert-warning" role="alert">
          <i class="bi bi-clock-history me-2"></i>Sesi Anda telah berakhir. Silakan masuk kembali.
        </div>
      <?php endif; ?>

      <form method="post" action="<?= e(url('/login')) ?>" autocomplete="off">
        <?= csrf_field() ?>

        <div class="form-floating">
          <i class="bi bi-person input-icon"></i>
          <input type="text" class="form-control" id="username" name="username"
                 placeholder="Username" value="<?= old('username') ?>" required autofocus>
          <label for="username">Username</label>
        </div>

        <div class="form-floating">
          <i class="bi bi-lock input-icon"></i>
          <input type="password" class="form-control" id="password" name="password"
                 placeholder="Password" required>
          <label for="password">Password</label>
        </div>

        <div class="d-grid">
          <button type="submit" class="btn btn-login">
            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
          </button>
        </div>
      </form>

      <div class="login-footer">
        <small>
          <i class="bi bi-shield-check me-1"></i>
          Dispersip Kabupaten Hulu Sungai Selatan
        </small>
      </div>
    </div>
  </div>
</div>
