<?php
/**
 * SIMFONI — Flash messages.
 *
 * Merender flash session (error/success/info/warning) sebagai alert Bootstrap
 * yang dapat ditutup. Setiap bucket dikonsumsi (read-and-remove) oleh
 * flash_messages(). Semua teks diescape via e().
 */

$messages = flash_messages();

if ($messages === []) {
    return;
}

/** Pemetaan tipe flash → kelas alert Bootstrap + ikon. */
$variants = [
    'error'   => ['class' => 'danger',  'icon' => 'exclamation-triangle-fill'],
    'danger'  => ['class' => 'danger',  'icon' => 'exclamation-triangle-fill'],
    'success' => ['class' => 'success', 'icon' => 'check-circle-fill'],
    'info'    => ['class' => 'info',    'icon' => 'info-circle-fill'],
    'warning' => ['class' => 'warning', 'icon' => 'exclamation-circle-fill'],
];
?>
<div class="container-fluid px-0 pt-2">
  <?php foreach ($messages as $type => $message): ?>
    <?php $v = $variants[$type] ?? $variants['info']; ?>
    <div class="alert alert-<?= e($v['class']) ?> alert-dismissible fade show" role="alert">
      <i class="bi bi-<?= e($v['icon']) ?> me-2"></i><?= e($message) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
  <?php endforeach; ?>
</div>
