<?php
/**
 * SIMFONI — Pagination (Bootstrap) reusable.
 *
 * Param:
 *   $page       int    halaman aktif (1-based)
 *   $totalPages int    total halaman
 *   $baseUrl    string path dasar (mis. /master/opd)
 *   $q          string (opsional) query pencarian yang dipertahankan
 */
$page = isset($page) ? (int) $page : 1;
$totalPages = isset($totalPages) ? (int) $totalPages : 1;
$baseUrl = isset($baseUrl) ? (string) $baseUrl : '';
$q = isset($q) ? (string) $q : '';

if ($totalPages <= 1) {
    return;
}

$mk = static function (int $p) use ($baseUrl, $q): string {
    $params = ['page' => $p];
    if ($q !== '') {
        $params['q'] = $q;
    }
    return url($baseUrl) . '?' . http_build_query($params);
};

$start = max(1, $page - 2);
$end = min($totalPages, $page + 2);
?>
<nav aria-label="Navigasi halaman">
  <ul class="pagination pagination-sm justify-content-end mb-0">
    <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
      <a class="page-link" href="<?= e($mk(max(1, $page - 1))) ?>">&laquo;</a>
    </li>
    <?php if ($start > 1): ?>
      <li class="page-item"><a class="page-link" href="<?= e($mk(1)) ?>">1</a></li>
      <?php if ($start > 2): ?><li class="page-item disabled"><span class="page-link">…</span></li><?php endif; ?>
    <?php endif; ?>
    <?php for ($p = $start; $p <= $end; $p++): ?>
      <li class="page-item <?= $p === $page ? 'active' : '' ?>">
        <a class="page-link" href="<?= e($mk($p)) ?>"><?= e($p) ?></a>
      </li>
    <?php endfor; ?>
    <?php if ($end < $totalPages): ?>
      <?php if ($end < $totalPages - 1): ?><li class="page-item disabled"><span class="page-link">…</span></li><?php endif; ?>
      <li class="page-item"><a class="page-link" href="<?= e($mk($totalPages)) ?>"><?= e($totalPages) ?></a></li>
    <?php endif; ?>
    <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
      <a class="page-link" href="<?= e($mk(min($totalPages, $page + 1))) ?>">&raquo;</a>
    </li>
  </ul>
</nav>
