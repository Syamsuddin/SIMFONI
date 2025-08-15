<?php
/**
 * SIMFONI - header.php
 * 
 * Head section point untuk aplikasi SIMFONI ARSIP.
 * Handles HTML head, navigation, authentication check, dan responsive layout.
 * 
 * @filename    header.php
 * @description Head section point untuk SIMFONI ARSIP application
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.2
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

  require_once __DIR__ . '/../lib/lib.php';
  require_once __DIR__ . '/../lib/config.php'; // Include database connection
  require_once __DIR__ . '/../lib/role_auth.php';

  // Initialize auth system only if database is available
  $auth = null;
  $is_authenticated = false;
  
  if ($db !== null) {
    $auth = new RoleBasedAuth($db);
    $is_authenticated = $auth->isAuthenticated();
    
    // Update activity if user is authenticated (extends session)
    if ($is_authenticated) {
      $auth->updateActivity();
    }
  }
  
  // Check if this is a public page
  $current_page = basename($_SERVER['PHP_SELF']);
  $public_pages = ['login.php'];
  $is_public_page = in_array($current_page, $public_pages);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="description" content="Sistem Informasi Monitoring dan Evaluasi Kearsipan - Kabupaten HSS"/>
  <meta name="author" content="Diskominfo HSS"/>
  <title>SIMFONI ARSIP</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous"/>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
  <!-- <link rel="icon" href="./img/favicon.ico" type="image/x-icon"/> -->
  <link href="./inc/css/simfoni.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>
<body>
  <div class="wrapper">
    <header>
      <div class="bg-white shadow-sm">
        <img src="./img/header.jpg" class="header-image img-fluid" alt="Header SIMFONI ARSIP"/>
      </div>

      <!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container-fluid">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <!-- MENU DINAMIS BERDASARKAN STATUS AUTHENTICATION -->
      <ul class="navbar-nav me-auto">
        <?php echo renderMenu($db, 'left', 1, $is_authenticated); ?>
      </ul>
      <ul class="navbar-nav ms-auto">
        <?php echo renderMenu($db, 'right', 1, $is_authenticated); ?>
      </ul>
      <span class="navbar-text text-white ms-3 d-none d-lg-block" style="font-size: 0.97rem;">
        <?php if ($is_authenticated && $auth): ?>
          <?php $user_context = $auth->getCurrentUserContext(); ?>
          <i class="bi bi-person-circle me-1"></i>User: <?= htmlspecialchars($user_context['nama_lengkap'] ?? 'Unknown') ?> | 
          <span id="session-info" class="me-2">
            <i class="bi bi-clock me-1"></i>
            <span id="session-countdown"></span>
          </span> |
        <?php else: ?>
          <i class="bi bi-person me-1"></i>User: - | 
        <?php endif; ?>
        <span id="tanggal-jam-indo"></span>
      </span>
    </div>
  </div>
</nav>


    </header>
    <!-- END HEADER -->

<script>
function updateTanggalJamIndo() {
    const hari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    const bulan = [
        'Januari','Februari','Maret','April','Mei','Juni',
        'Juli','Agustus','September','Oktober','November','Desember'
    ];
    const now = new Date();
    // WITA = UTC+8
    let utc = now.getTime() + (now.getTimezoneOffset() * 60000);
    let wita = new Date(utc + (8 * 3600000));
    const h = hari[wita.getDay()];
    const t = wita.getDate();
    const b = bulan[wita.getMonth()];
    const y = wita.getFullYear();
    const jam = wita.toLocaleTimeString('id-ID', { hour12: false });
    document.getElementById('tanggal-jam-indo').textContent =
        `${h}, ${t} ${b} ${y} - ${jam} WITA`;
}
document.addEventListener('DOMContentLoaded', function() {
    updateTanggalJamIndo();
    setInterval(updateTanggalJamIndo, 1000);
    
    <?php if ($is_authenticated && $auth): ?>
    // Session timeout management
    let sessionTimeRemaining = <?= $auth->getSessionTimeRemaining() ?>;
    let warningShown = false;
    
    function updateSessionCountdown() {
        if (sessionTimeRemaining <= 0) {
            // Session expired, redirect to login
            alert('Sesi Anda telah berakhir. Silakan login kembali.');
            window.location.href = '?page=amavcyil&error=session_expired';
            return;
        }
        
        // Show warning when 5 minutes left
        if (sessionTimeRemaining <= 300 && !warningShown) {
            warningShown = true;
            if (confirm('Sesi Anda akan berakhir dalam 5 menit. Klik OK untuk memperpanjang sesi.')) {
                // Refresh page to extend session
                window.location.reload();
            }
        }
        
        // Update countdown display
        const minutes = Math.floor(sessionTimeRemaining / 60);
        const seconds = sessionTimeRemaining % 60;
        const countdownElement = document.getElementById('session-countdown');
        
        if (countdownElement) {
            if (sessionTimeRemaining <= 300) {
                // Red color when expiring soon
                countdownElement.innerHTML = `<span class="text-warning">${minutes}:${seconds.toString().padStart(2, '0')}</span>`;
            } else {
                // Normal color
                countdownElement.innerHTML = `${minutes}:${seconds.toString().padStart(2, '0')}`;
            }
        }
        
        sessionTimeRemaining--;
    }
    
    // Update session countdown every second
    updateSessionCountdown();
    setInterval(updateSessionCountdown, 1000);
    <?php endif; ?>
});
</script>

    <!-- Main Content Container -->
    <div class="container-fluid">
