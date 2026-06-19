<?php
/**
 * SIMFONI — Halaman Profil.
 *
 * Menampilkan data UserContext dan form pembaruan (nama lengkap + foto profil).
 * Submit POST /profil dengan csrf_field() dan enctype multipart (untuk foto).
 * Flash error/success dirender oleh partials/flash di layout. Semua output
 * data dinamis diescape.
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
    <h4 class="mb-3"><i class="bi bi-person-vcard-fill me-2"></i>Profil Pengguna</h4>

    <div class="row g-3">
      <!-- Kartu identitas -->
      <div class="col-md-4">
        <div class="simfoni-box text-center">
          <div class="mb-3 d-flex justify-content-center">
            <?= component('avatar', [
                'name'  => $user->namaLengkap,
                'photo' => $user->photoProfile,
                'size'  => 'xlarge',
            ]) ?>
          </div>
          <h5 class="mb-1"><?= e($user->namaLengkap) ?></h5>
          <div class="text-muted mb-2">@<?= e($user->username) ?></div>
          <span class="simfoni-badge"><?= e($user->role->label()) ?></span>
        </div>
      </div>

      <!-- Form pembaruan -->
      <div class="col-md-8">
        <div class="simfoni-box">
          <h6 class="mb-3">Perbarui Profil</h6>
          <form method="post" action="<?= e(url('/profil')) ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="mb-3">
              <label for="username_display" class="form-label">Username</label>
              <input type="text" class="form-control" id="username_display"
                     value="<?= e($user->username) ?>" disabled readonly>
              <div class="form-text">Username tidak dapat diubah.</div>
            </div>

            <div class="mb-3">
              <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
              <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap"
                     value="<?= old('nama_lengkap', $user->namaLengkap) ?>"
                     minlength="3" maxlength="150" required>
            </div>

            <div class="mb-3">
              <label for="photo_profile" class="form-label">Foto Profil</label>
              <input type="file" class="form-control" id="photo_profile" name="photo_profile"
                     accept="image/jpeg,image/png,image/gif">
              <div class="form-text">Format JPG, PNG, atau GIF. Kosongkan bila tidak ingin mengubah.</div>
            </div>

            <button type="submit" class="btn btn-primary">
              <i class="bi bi-save me-2"></i>Simpan Perubahan
            </button>
            <a href="<?= e(url('/ubah-password')) ?>" class="btn btn-outline-warning">
              <i class="bi bi-key me-2"></i>Ubah Password
            </a>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
