<?php
/**
 * SIMFONI — Halaman Ubah Password.
 *
 * Form aman: password saat ini + password baru + konfirmasi. Submit POST
 * /ubah-password dengan csrf_field(). Validasi & complexity diperiksa
 * server-side (ProfileController); flash error/success dirender oleh
 * partials/flash di layout.
 *
 * @var \App\Auth\UserContext $user
 */

$user = $user ?? auth();
if ($user === null) {
    return;
}
?>
<div class="dashboard-simfoni">
  <div class="content-container">
    <h4 class="mb-3"><i class="bi bi-key me-2"></i>Ubah Password</h4>

    <div class="row">
      <div class="col-md-6">
        <div class="simfoni-box">
          <form method="post" action="<?= e(url('/ubah-password')) ?>" autocomplete="off">
            <?= csrf_field() ?>

            <div class="mb-3">
              <label for="current_password" class="form-label">Password Saat Ini</label>
              <input type="password" class="form-control" id="current_password"
                     name="current_password" required autofocus>
            </div>

            <div class="mb-3">
              <label for="new_password" class="form-label">Password Baru</label>
              <input type="password" class="form-control" id="new_password"
                     name="new_password" minlength="8" required>
              <div class="form-text">
                Minimal 8 karakter, mengandung minimal satu huruf dan satu angka.
              </div>
            </div>

            <div class="mb-3">
              <label for="new_password_confirmation" class="form-label">Konfirmasi Password Baru</label>
              <input type="password" class="form-control" id="new_password_confirmation"
                     name="new_password_confirmation" minlength="8" required>
            </div>

            <button type="submit" class="btn btn-warning">
              <i class="bi bi-shield-lock me-2"></i>Perbarui Password
            </button>
            <a href="<?= e(url('/profil')) ?>" class="btn btn-outline-secondary">
              <i class="bi bi-arrow-left me-2"></i>Kembali ke Profil
            </a>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
