<?php
/**
 * SIMFONI — Layout aplikasi (shell head + content + footer).
 *
 * Satu file layout menggantikan pasangan page/header.php + page/footer.php lama.
 * Struktur: .wrapper > <header>(banner + navbar) > .container-fluid($content)
 * > marquee > footer; lalu modal pesan (auth), toast, dan script.
 *
 * Variabel yang tersedia (disuntik View + helper global):
 *   $content            string HTML halaman (wajib)
 *   $title              ?string judul tambahan untuk <title>
 *   $session_remaining  ?int detik sisa sesi (dipakai window.SIMFONI)
 *   $announcementText   ?string teks marquee (opsional; partial mengambil sendiri)
 *
 * Tidak ada <style>/<script> inline besar di sini — hanya blok kecil
 * window.SIMFONI yang menyuplai baseUrl/csrf/isAuth/sessionRemaining ke asset JS.
 */

/** @var string $content */
$content = $content ?? '';

/** @var string|null $title */
$pageTitle = isset($title) && (string) $title !== ''
    ? (string) $title . ' — SIMFONI ARSIP'
    : 'SIMFONI ARSIP';

$isAuth = auth() !== null;

$sessionRemaining = isset($session_remaining) && is_numeric($session_remaining)
    ? (int) $session_remaining
    : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="description" content="Sistem Informasi Monitoring dan Evaluasi Kearsipan - Kabupaten HSS"/>
  <meta name="author" content="Diskominfo HSS"/>
  <title><?= e($pageTitle) ?></title>

  <!-- Bootstrap 5.3.3 (CSS) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous"/>
  <!-- Bootstrap Icons 1.11.3 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"/>
  <!-- Roboto + Material Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;800&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>

  <!-- SIMFONI styles (ekstraksi inline lama, dirapikan) -->
  <link href="<?= e(asset('css/layout.css')) ?>" rel="stylesheet"/>
  <link href="<?= e(asset('css/components.css')) ?>" rel="stylesheet"/>
  <link href="<?= e(asset('css/marquee.css')) ?>" rel="stylesheet"/>
  <link href="<?= e(asset('css/dashboard.css')) ?>" rel="stylesheet"/>
</head>
<body>
  <div class="wrapper">
    <header>
      <div class="bg-white shadow-sm">
        <img src="<?= e(asset('img/header.jpg')) ?>" class="header-image img-fluid" alt="Header SIMFONI ARSIP"/>
      </div>

      <?= partial('partials/navbar') ?>
    </header>
    <!-- END HEADER -->

    <!-- Main Content -->
    <div class="container-fluid">
      <?= partial('partials/flash') ?>
      <?= $content ?>
    </div>

    <?= partial('partials/marquee', isset($announcementText) ? ['announcementText' => $announcementText] : []) ?>

    <?= partial('partials/footer') ?>
  </div>
  <!-- END WRAPPER -->

  <?php if ($isAuth): ?>
    <?= partial('partials/messages_modal') ?>
  <?php endif; ?>

  <?= partial('partials/toast') ?>

  <!-- Konfigurasi global (satu-satunya script inline yang diizinkan) -->
  <script>
    window.SIMFONI = {
      baseUrl: <?= json_encode(url(), JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
      csrf: <?= json_encode(csrf_token(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
      isAuth: <?= $isAuth ? 'true' : 'false' ?>,
      sessionRemaining: <?= $sessionRemaining ?>
    };
  </script>

  <!-- Bootstrap bundle JS (tanpa jQuery global) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

  <!-- SIMFONI JS modules -->
  <script src="<?= e(asset('js/app.js')) ?>"></script>
  <script src="<?= e(asset('js/clock.js')) ?>"></script>
  <?php if ($isAuth): ?>
    <script src="<?= e(asset('js/session.js')) ?>"></script>
    <script src="<?= e(asset('js/messaging.js')) ?>"></script>
    <script src="<?= e(asset('js/master.js')) ?>"></script>
  <?php endif; ?>
</body>
</html>
