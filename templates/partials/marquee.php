<?php
/**
 * SIMFONI — Marquee pengumuman (ticker kuning berjalan).
 *
 * Markup identik dengan footer.php lama. Teks diambil dari $announcementText
 * bila layout/controller menyuplainya; jika tidak, partial mengambil sendiri
 * lewat PengumumanRepository (dijaga isConnected()), dengan fallback ke teks
 * sambutan default. Semua output diescape via e().
 *
 * @var string|null $announcementText
 */

use App\Core\Kernel;
use App\Repositories\PengumumanRepository;

$default = 'Selamat datang di SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan Online';

if (isset($announcementText) && (string) $announcementText !== '') {
    $text = (string) $announcementText;
} else {
    $text = $default;
    try {
        $kernel = Kernel::getInstance();
        if ($kernel->db->isConnected()) {
            $repo = new PengumumanRepository($kernel->db);
            $rows = $repo->activeMarquee();
            if ($rows !== []) {
                $parts = [];
                foreach ($rows as $row) {
                    $judul = (string) ($row['judul'] ?? '');
                    $konten = (string) ($row['konten'] ?? '');
                    if (mb_strlen($konten) > 100) {
                        $konten = mb_substr($konten, 0, 100) . '...';
                    }
                    $parts[] = $judul . ': ' . $konten;
                }
                if ($parts !== []) {
                    $text = implode(' • ', $parts);
                }
            }
        }
    } catch (\Throwable $e) {
        // Degradasi diam-diam: pertahankan teks default tanpa membocorkan error.
        $text = $default;
    }
}
?>
<!-- Modern Marquee Container -->
<div class="marquee-container">
  <div class="marquee-wrapper">
    <div class="marquee-content">
      <i class="material-icons marquee-icon">campaign</i>
      <span class="marquee-text"><?= e($text) ?></span>
    </div>
  </div>
</div>
