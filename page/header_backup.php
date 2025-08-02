<?php
  /* ------------------------------------------------------------------
   * Filname    : header.php
   * Description: Head section point for the SIMFONI ARSIP application
   * Author     : Syams Ideris
   * Created    : 2025-07-12
   * Version    : 1.0.0
   * ------------------------------------------------------------------ */

  require_once './lib/lib.php';
  require_once './lib/config.php'; // Include database connection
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
      <!-- MENU KIRI -->
      <ul class="navbar-nav me-auto">
        <?php echo renderMenu($conn, 'left'); ?>
      </ul>
      <!-- MENU KANAN -->
      <ul class="navbar-nav ms-auto">
        <?php echo renderMenu($conn, 'right'); ?>
      </ul>
    </div>
  </div>
</nav>

    </header>
    <!-- END HEADER -->
