<?php
/**
 * SIMFONI — Navbar (navbar-dark #012238).
 *
 * Menu dirender dari config/menu.php yang difilter per-role lewat
 * App\Auth\Rbac::menuFor(). Untuk pengguna terautentikasi: ikon pesan &
 * notifikasi (badge), serta blok info user (avatar/nama, #session-countdown,
 * #tanggal-jam-indo). Semua label diescape; href dibangun via url().
 *
 * Tiru markup navbar lama (page/header.php) seakurat mungkin.
 */

use App\Auth\Rbac;
use App\Auth\Role;

$user = auth();
$isAuth = $user !== null;
$role = $user?->role ?? Role::PUBLIC;

/** @var array<int,array<string,mixed>> $menu */
$menu = Rbac::menuFor($role);

/**
 * Render satu cabang menu (leaf atau dropdown) sebagai <li>.
 *
 * @param array<string,mixed> $item
 */
$renderItem = static function (array $item) use (&$renderItem): string {
    $label = (string) ($item['label'] ?? '');
    $icon = isset($item['icon']) ? (string) $item['icon'] : '';
    $route = isset($item['route']) ? (string) $item['route'] : null;
    /** @var array<int,array<string,mixed>> $children */
    $children = isset($item['children']) && is_array($item['children']) ? $item['children'] : [];

    $iconHtml = $icon !== '' ? '<i class="bi bi-' . e($icon) . ' me-1"></i>' : '';

    // Dropdown (punya anak).
    if ($children !== []) {
        $dropdownId = 'menu-' . substr(md5($label), 0, 8);
        $childActive = false;
        $childHtml = '';
        foreach ($children as $child) {
            if (!is_array($child)) {
                continue;
            }
            $childLabel = (string) ($child['label'] ?? '');
            $childIcon = isset($child['icon']) ? (string) $child['icon'] : '';
            $childRoute = isset($child['route']) ? (string) $child['route'] : '#';
            $activeClass = $childRoute !== '#' ? active_menu($childRoute) : '';
            if ($activeClass !== '') {
                $childActive = true;
            }
            $childIconHtml = $childIcon !== '' ? '<i class="bi bi-' . e($childIcon) . ' me-2"></i>' : '';

            // Logout harus POST + CSRF (route /logout adalah POST-only). Render
            // sebagai tombol di dalam form, bukan tautan GET.
            if ($childRoute === '/logout') {
                $childHtml .= '<li><form method="post" action="' . e(url('/logout')) . '" class="m-0">'
                    . csrf_field()
                    . '<button type="submit" class="dropdown-item">' . $childIconHtml . e($childLabel) . '</button>'
                    . '</form></li>';
                continue;
            }

            $childHtml .= '<li><a class="dropdown-item ' . e($activeClass) . '" href="'
                . e(url($childRoute)) . '">' . $childIconHtml . e($childLabel) . '</a></li>';
        }

        return '<li class="nav-item dropdown">'
            . '<a class="nav-link dropdown-toggle ' . ($childActive ? 'active' : '') . '" href="#" id="' . e($dropdownId) . '"'
            . ' role="button" data-bs-toggle="dropdown" aria-expanded="false">'
            . $iconHtml . e($label) . '</a>'
            . '<ul class="dropdown-menu" aria-labelledby="' . e($dropdownId) . '">' . $childHtml . '</ul>'
            . '</li>';
    }

    // Leaf. Logout (defensif) tetap POST + CSRF bila pernah jadi item top-level.
    if ($route === '/logout') {
        return '<li class="nav-item"><form method="post" action="' . e(url('/logout')) . '" class="d-inline">'
            . csrf_field()
            . '<button type="submit" class="nav-link btn btn-link border-0">' . $iconHtml . e($label) . '</button>'
            . '</form></li>';
    }

    $href = $route !== null ? url($route) : '#';
    $activeClass = $route !== null ? active_menu($route) : '';

    return '<li class="nav-item">'
        . '<a class="nav-link ' . e($activeClass) . '" href="' . e($href) . '">'
        . $iconHtml . e($label) . '</a></li>';
};
?>
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container-fluid">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <!-- MENU DINAMIS BERDASARKAN ROLE -->
      <ul class="navbar-nav me-auto">
        <?php foreach ($menu as $item): ?>
          <?php if (is_array($item)): ?>
            <?= $renderItem($item) ?>
          <?php endif; ?>
        <?php endforeach; ?>
      </ul>

      <ul class="navbar-nav ms-auto">
        <?php if ($isAuth): ?>
          <!-- Messages Icon -->
          <li class="nav-item dropdown me-2">
            <a class="nav-link position-relative" href="#" id="messagesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" title="Pesan" onclick="loadMessages()">
              <i class="material-icons text-warning nav-icon-md">mail</i>
              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger nav-badge" id="message-count">
                0
              </span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end nav-dropdown-wide" aria-labelledby="messagesDropdown">
              <li><h6 class="dropdown-header">Pesan Terbaru</h6></li>
              <li><hr class="dropdown-divider"></li>
              <div id="messages-list" class="nav-dropdown-scroll">
                <li><span class="dropdown-item-text text-muted">Loading...</span></li>
              </div>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-center small" href="#" onclick="showMessagesModal(); return false;">Lihat Semua Pesan</a></li>
            </ul>
          </li>

          <!-- Notifications Icon -->
          <li class="nav-item dropdown me-2">
            <a class="nav-link position-relative" href="#" id="notificationsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" title="Notifikasi" onclick="loadNotifications()">
              <i class="material-icons text-info nav-icon-md">notifications</i>
              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger nav-badge" id="notification-count">
                0
              </span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end nav-dropdown-wide" aria-labelledby="notificationsDropdown">
              <li><h6 class="dropdown-header">Notifikasi Terbaru</h6></li>
              <li><hr class="dropdown-divider"></li>
              <div id="notifications-list" class="nav-dropdown-scroll">
                <li><span class="dropdown-item-text text-muted">Loading...</span></li>
              </div>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-center small" href="#" onclick="markAllNotificationsRead(); return false;">Tandai Semua Dibaca</a></li>
            </ul>
          </li>
        <?php endif; ?>
      </ul>

      <span class="navbar-text text-white ms-3 d-none d-lg-block navbar-userinfo">
        <?php if ($isAuth): ?>
          <?php
          $namaLengkap = $user->namaLengkap !== '' ? $user->namaLengkap : 'Pengguna';
          $namaDisplay = mb_strlen($namaLengkap) > 24
              ? mb_substr($namaLengkap, 0, 24) . '...'
              : $namaLengkap;
          ?>
          <?= component('avatar', [
              'name'  => $namaLengkap,
              'photo' => $user->photoProfile,
              'size'  => 'tiny',
          ]) ?>
          User: <?= e($namaDisplay) ?> |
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
