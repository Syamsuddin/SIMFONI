<?php
/**
 * SIMFONI — Komponen Avatar pengguna.
 *
 * Menampilkan foto profil bila tersedia, atau placeholder gradient berisi
 * inisial nama. Foto disajikan melalui endpoint terkontrol di bawah
 * /uploads/profile_photos/ (tanpa path hardcoded), konsisten dengan
 * assets/js/messaging.js.
 *
 * Parameter:
 *   $name  string  nama lengkap (untuk inisial & alt). Wajib.
 *   $photo ?string nama file foto profil (boleh null/kosong).
 *   $size  string  salah satu: tiny|small|medium|large|xlarge (default small).
 *
 * Kelas mengikuti components.css (.user-avatar, .user-avatar-{size},
 * .user-avatar-placeholder).
 */

/** @var string $name */
$name = isset($name) ? (string) $name : '';
/** @var string|null $photo */
$photo = isset($photo) && $photo !== null && (string) $photo !== '' ? (string) $photo : null;
/** @var string $size */
$size = isset($size) ? (string) $size : 'small';

$allowedSizes = ['tiny', 'small', 'medium', 'large', 'xlarge'];
if (!in_array($size, $allowedSizes, true)) {
    $size = 'small';
}

$initial = $name !== '' ? mb_strtoupper(mb_substr($name, 0, 1)) : '?';
$sizeClass = 'user-avatar-' . $size;

if ($photo !== null) {
    $src = url('/uploads/profile_photos/' . rawurlencode($photo));
    ?>
    <img src="<?= e($src) ?>"
         class="user-avatar <?= e($sizeClass) ?> rounded-circle"
         style="object-fit: cover;"
         alt="<?= e($name !== '' ? $name : 'Avatar') ?>">
    <?php
} else {
    ?>
    <span class="user-avatar <?= e($sizeClass) ?> user-avatar-placeholder rounded-circle"
          title="<?= e($name) ?>"><?= e($initial) ?></span>
    <?php
}
