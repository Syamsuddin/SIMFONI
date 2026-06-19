<?php
/**
 * SIMFONI — Log Sistem (penampil READ-ONLY).
 *
 * Data: $tab ('aktivitas'|'login'|'keamanan'), $rows, $page, $perPage,
 *       $total, $totalPages, $baseUrl.
 * Hanya GET; tidak ada form mutasi sehingga tidak ada csrf_field() di sini.
 * SEMUA output dinamis (termasuk ip_address & user_agent yang berasal dari
 * klien) WAJIB diescape via e().
 */
/** @var array<int,array<string,mixed>> $rows */
$rows = $rows ?? [];
$tab = $tab ?? 'aktivitas';
$total = $total ?? 0;
$page = $page ?? 1;
$perPage = $perPage ?? 20;
$totalPages = $totalPages ?? 1;
$baseUrl = $baseUrl ?? '/master/log';

$tabs = [
    'aktivitas' => ['label' => 'Aktivitas', 'icon' => 'bi-activity'],
    'login'     => ['label' => 'Login', 'icon' => 'bi-box-arrow-in-right'],
    'keamanan'  => ['label' => 'Keamanan', 'icon' => 'bi-shield-lock'],
];

// Pertahankan tab aktif di tautan pagination (?tab=...&page=...).
$pageLink = static function (int $p) use ($baseUrl, $tab): string {
    return url($baseUrl) . '?' . http_build_query(['tab' => $tab, 'page' => $p]);
};
$pageStart = max(1, $page - 2);
$pageEnd = min($totalPages, $page + 2);

$fmt = static function (?string $ts): string {
    if ($ts === null || $ts === '' || $ts === '0000-00-00 00:00:00') {
        return '-';
    }
    $t = strtotime($ts);
    return $t === false ? $ts : date('d/m/Y H:i:s', $t);
};

$statusBadge = static function (string $status): string {
    return match ($status) {
        'success' => 'bg-success-subtle text-success-emphasis',
        'failed'  => 'bg-danger-subtle text-danger-emphasis',
        'logout'  => 'bg-secondary-subtle text-secondary-emphasis',
        default   => 'bg-light text-muted',
    };
};
?>
<div class="dashboard-simfoni">
  <div class="content-container">
    <?= partial('partials/flash') ?>

    <div class="simfoni-box">
      <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h5 class="mb-0"><i class="bi bi-journal-text me-2"></i>Log Sistem</h5>
        <span class="text-muted small">Total: <?= e($total) ?> entri</span>
      </div>

      <ul class="nav nav-tabs mb-3">
        <?php foreach ($tabs as $key => $meta): ?>
          <li class="nav-item">
            <a class="nav-link <?= $tab === $key ? 'active' : '' ?>"
               href="<?= e(url($baseUrl) . '?tab=' . rawurlencode($key)) ?>">
              <i class="bi <?= e($meta['icon']) ?> me-1"></i><?= e($meta['label']) ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>

      <div class="table-responsive">
        <?php if ($tab === 'login'): ?>
          <table class="table table-hover table-striped table-sm align-middle mb-2">
            <thead>
              <tr>
                <th style="width:48px">No</th>
                <th>User</th>
                <th style="width:160px">Waktu Login</th>
                <th style="width:160px">Waktu Logout</th>
                <th style="width:120px">IP</th>
                <th class="text-center" style="width:90px">Status</th>
                <th>Pesan</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($rows === []): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada log login.</td></tr>
              <?php else: ?>
                <?php $no = ($page - 1) * $perPage; ?>
                <?php foreach ($rows as $row): ?>
                  <?php $st = (string) ($row['status'] ?? ''); ?>
                  <tr>
                    <td><?= e(++$no) ?></td>
                    <td>
                      <span class="fw-medium"><?= e($row['nama_lengkap'] ?? '-') ?></span>
                      <div class="text-muted small"><?= e($row['username'] ?? '') ?></div>
                    </td>
                    <td><?= e($fmt(isset($row['login_time']) ? (string) $row['login_time'] : null)) ?></td>
                    <td><?= e($fmt(isset($row['logout_time']) ? (string) $row['logout_time'] : null)) ?></td>
                    <td><code class="small"><?= e($row['ip_address'] ?? '-') ?></code></td>
                    <td class="text-center">
                      <span class="badge <?= e($statusBadge($st)) ?>"><?= e($st !== '' ? $st : '-') ?></span>
                    </td>
                    <td class="small"><?= e($row['message'] ?? '') ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>

        <?php elseif ($tab === 'keamanan'): ?>
          <table class="table table-hover table-striped table-sm align-middle mb-2">
            <thead>
              <tr>
                <th style="width:48px">No</th>
                <th style="width:160px">Waktu</th>
                <th>User</th>
                <th style="width:180px">Event</th>
                <th>Detail</th>
                <th style="width:120px">IP</th>
                <th>User Agent</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($rows === []): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada log keamanan.</td></tr>
              <?php else: ?>
                <?php $no = ($page - 1) * $perPage; ?>
                <?php foreach ($rows as $row): ?>
                  <?php
                    $detail = $row['event_details'] ?? null;
                    if (is_string($detail) && $detail !== '') {
                        $decoded = json_decode($detail, true);
                        if (is_array($decoded)) {
                            $detail = json_encode($decoded, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                        }
                    }
                    $detail = is_string($detail) ? $detail : '';
                  ?>
                  <tr>
                    <td><?= e(++$no) ?></td>
                    <td><?= e($fmt(isset($row['created_at']) ? (string) $row['created_at'] : null)) ?></td>
                    <td>
                      <?php if (($row['user_id'] ?? null) !== null): ?>
                        <span class="fw-medium"><?= e($row['nama_lengkap'] ?? '-') ?></span>
                        <div class="text-muted small"><?= e($row['username'] ?? '') ?></div>
                      <?php else: ?>
                        <span class="text-muted">—</span>
                      <?php endif; ?>
                    </td>
                    <td><span class="badge bg-warning-subtle text-warning-emphasis"><?= e($row['event_type'] ?? '') ?></span></td>
                    <td class="small text-break" style="max-width:260px"><?= e($detail) ?></td>
                    <td><code class="small"><?= e($row['ip_address'] ?? '-') ?></code></td>
                    <td class="small text-muted text-break" style="max-width:240px"><?= e($row['user_agent'] ?? '') ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>

        <?php else: /* aktivitas */ ?>
          <table class="table table-hover table-striped table-sm align-middle mb-2">
            <thead>
              <tr>
                <th style="width:48px">No</th>
                <th style="width:160px">Waktu</th>
                <th>User</th>
                <th>Aksi / Halaman</th>
                <th style="width:120px">IP</th>
                <th>User Agent</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($rows === []): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada log aktivitas.</td></tr>
              <?php else: ?>
                <?php $no = ($page - 1) * $perPage; ?>
                <?php foreach ($rows as $row): ?>
                  <?php
                    $label = (string) ($row['menu_label'] ?? '');
                    $aksi = $label !== '' ? $label : (string) ($row['module_path'] ?? '');
                  ?>
                  <tr>
                    <td><?= e(++$no) ?></td>
                    <td><?= e($fmt(isset($row['access_time']) ? (string) $row['access_time'] : null)) ?></td>
                    <td>
                      <span class="fw-medium"><?= e($row['nama_lengkap'] ?? '-') ?></span>
                      <div class="text-muted small"><?= e($row['username'] ?? '') ?></div>
                    </td>
                    <td class="small text-break" style="max-width:260px"><?= e($aksi !== '' ? $aksi : '-') ?></td>
                    <td><code class="small"><?= e($row['ip_address'] ?? '-') ?></code></td>
                    <td class="small text-muted text-break" style="max-width:240px"><?= e($row['user_agent'] ?? '') ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>

      <?php if ($totalPages > 1): ?>
        <nav aria-label="Navigasi halaman">
          <ul class="pagination pagination-sm justify-content-end mb-0">
            <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
              <a class="page-link" href="<?= e($pageLink(max(1, $page - 1))) ?>">&laquo;</a>
            </li>
            <?php if ($pageStart > 1): ?>
              <li class="page-item"><a class="page-link" href="<?= e($pageLink(1)) ?>">1</a></li>
              <?php if ($pageStart > 2): ?><li class="page-item disabled"><span class="page-link">…</span></li><?php endif; ?>
            <?php endif; ?>
            <?php for ($p = $pageStart; $p <= $pageEnd; $p++): ?>
              <li class="page-item <?= $p === $page ? 'active' : '' ?>">
                <a class="page-link" href="<?= e($pageLink($p)) ?>"><?= e($p) ?></a>
              </li>
            <?php endfor; ?>
            <?php if ($pageEnd < $totalPages): ?>
              <?php if ($pageEnd < $totalPages - 1): ?><li class="page-item disabled"><span class="page-link">…</span></li><?php endif; ?>
              <li class="page-item"><a class="page-link" href="<?= e($pageLink($totalPages)) ?>"><?= e($totalPages) ?></a></li>
            <?php endif; ?>
            <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
              <a class="page-link" href="<?= e($pageLink(min($totalPages, $page + 1))) ?>">&raquo;</a>
            </li>
          </ul>
        </nav>
      <?php endif; ?>
    </div>
  </div>
</div>
