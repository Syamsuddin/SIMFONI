<?php
/**
 * SIMFONI — Beranda / Dashboard.
 *
 * Dua varian, mengikuti page/beranda.php lama:
 *   - Publik           : hero, quickinfo, tabel peringkat contoh (UK/UP/OPD),
 *                        chart (Chart.js + assets/js/beranda_chart.js).
 *   - Terautentikasi   : welcome card, kartu tahun/tahapan, aksi cepat.
 *
 * Style dipindah ke assets/css/dashboard.css; script jam dipindah ke
 * assets/js/dashboard.js. Semua data dinamis diescape via e().
 *
 * Variabel dari BerandaController:
 * @var bool                     $is_authenticated
 * @var \App\Auth\UserContext|null $user
 * @var bool                     $db_available
 * @var array<string,mixed>|null $tahun_aktif
 * @var string|null              $tahapan_aktif
 * @var array<int,array<string,mixed>> $peringkat_uk
 * @var array<int,array<string,mixed>> $peringkat_up
 */

$isAuthenticated = !empty($is_authenticated);
$dbAvailable = !empty($db_available);
$tahunAktif = $tahun_aktif ?? null;
$tahapanAktif = $tahapan_aktif ?? null;
$peringkatUk = is_array($peringkat_uk ?? null) ? $peringkat_uk : [];
$peringkatUp = is_array($peringkat_up ?? null) ? $peringkat_up : [];
$user = $user ?? null;
// dashboard.css dimuat global oleh layout (kelas .simfoni-box/.simfoni-badge
// dipakai lintas halaman). Chart.js + beranda_chart.js tetap dimuat khusus
// halaman ini di bawah karena hanya relevan untuk dashboard publik.
?>
<div class="dashboard-simfoni">
  <div class="content-container">
    <!-- Hero Section -->
    <div class="simfoni-hero mb-4">
      <div class="simfoni-hero-icon"><i class="bi bi-cloud-arrow-up"></i></div>
      <h1>Selamat Datang di <span style="color:#ffb94a;">SIMFONI ARSIP</span></h1>
      <p>Sistem Informasi Monitoring &amp; Evaluasi Kearsipan<br>Kabupaten Hulu Sungai Selatan</p>
    </div>

    <?php if (!$isAuthenticated): ?>
      <!-- ====================== VARIAN PUBLIK ====================== -->

      <!-- Quick Info Section -->
      <div class="simfoni-quickinfo mb-4">
        <div class="info-card">
          <div><i class="bi bi-archive"></i></div>
          Monitoring Kearsipan
        </div>
        <div class="info-card" style="background: linear-gradient(120deg, #30b99a 0%, #ffb94a 100%);">
          <div><i class="bi bi-graph-up"></i></div>
          Evaluasi Mandiri
        </div>
        <div class="info-card" style="background: linear-gradient(120deg, #ffb94a 0%, #fa6053 100%);">
          <div><i class="bi bi-clipboard-check"></i></div>
          Audit &amp; Laporan
        </div>
      </div>

      <!-- Statistik Peringkat Tertinggi -->
      <div class="row g-3 mb-4">
        <div class="col-md-6">
          <div class="simfoni-box py-2" style="background: linear-gradient(135deg, #30b99a 0%, #3491fa 100%); color: #fff;">
            <div class="d-flex align-items-center mb-1">
              <i class="bi bi-trophy" style="font-size:1.8rem;"></i>
              <span class="fw-bold ms-2">Peringkat Tertinggi UK</span>
            </div>
            <div class="table-responsive">
              <table class="table table-hover table-striped table-sm text-white mb-0">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Unit Kearsipan (OPD)</th>
                    <th class="text-end">Nilai</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($peringkatUk as $row): ?>
                    <tr>
                      <td><?= e($row['peringkat'] ?? '') ?></td>
                      <td><?= e($row['nama_opd'] ?? '') ?></td>
                      <td class="text-end"><?= e(number_format((float) ($row['nilai'] ?? 0), 1)) ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="simfoni-box py-2" style="background: linear-gradient(135deg, #ffb94a 0%, #fa6053 100%); color: #fff;">
            <div class="d-flex align-items-center mb-1">
              <i class="bi bi-trophy" style="font-size:1.8rem;"></i>
              <span class="fw-bold ms-2">Peringkat Tertinggi UP</span>
            </div>
            <div class="table-responsive">
              <table class="table table-hover table-striped table-sm text-white mb-0">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Unit Pengolah (OPD)</th>
                    <th class="text-end">Nilai</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($peringkatUp as $row): ?>
                    <tr>
                      <td><?= e($row['peringkat'] ?? '') ?></td>
                      <td><?= e($row['nama_opd'] ?? '') ?></td>
                      <td class="text-end"><?= e(number_format((float) ($row['nilai'] ?? 0), 1)) ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <?php if (!$dbAvailable): ?>
        <div class="row mt-3">
          <div class="col-12">
            <div class="alert alert-warning border-0" style="border-radius: 12px;">
              <i class="bi bi-exclamation-triangle me-2"></i>
              <strong>Peringatan:</strong> Database tidak tersedia saat ini. Beberapa fitur mungkin tidak dapat diakses.
            </div>
          </div>
        </div>
      <?php endif; ?>

      <!-- Chart Section -->
      <div class="row g-3 mb-4">
        <div class="col-md-6">
          <div class="simfoni-box">
            <canvas id="chartTrenEvaluasi"></canvas>
          </div>
        </div>
        <div class="col-md-6">
          <div class="simfoni-box">
            <canvas id="chartRadarDimensi"></canvas>
          </div>
        </div>
      </div>

      <!-- Chart.js + skrip chart beranda (khusus halaman ini) -->
      <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
      <script src="<?= e(asset('js/beranda_chart.js')) ?>"></script>

    <?php else: ?>
      <!-- =================== VARIAN TERAUTENTIKASI =================== -->

      <?php
      $namaLengkap = $user?->namaLengkap ?? '';
      $roleLabel = $user?->role->label() ?? '';
      ?>

      <!-- Welcome Card -->
      <div class="row mb-4">
        <div class="col-12">
          <div class="alert alert-info border-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 12px;">
            <div class="d-flex align-items-center">
              <div class="me-3" style="position: relative;">
                <?= component('avatar', [
                    'name'  => $namaLengkap,
                    'photo' => $user?->photoProfile,
                    'size'  => 'large',
                ]) ?>
              </div>
              <div>
                <h5 class="mb-1" style="line-height: 1.3;">Selamat datang, <?= e($namaLengkap) ?>!</h5>
                <p class="mb-0" style="line-height: 1.4;">
                  Role: <strong><?= e($roleLabel) ?></strong>
                  | Login: <?= e(date('d M Y, H:i')) ?>
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- System Context: Tahun & Tahapan -->
      <div class="row mb-3">
        <div class="col-md-6">
          <div class="simfoni-box" style="border-left: 4px solid #3491fa;">
            <div class="d-flex align-items-center mb-2">
              <i class="bi bi-calendar-check" style="font-size: 1.4rem; color: #3491fa; margin-right: 8px;"></i>
              <h6 class="mb-0">Tahun Evaluasi Aktif</h6>
            </div>
            <?php if (is_array($tahunAktif) && isset($tahunAktif['nama_tahun'])): ?>
              <div class="d-flex justify-content-between align-items-center">
                <span class="text-muted">Tahun Saat Ini:</span>
                <span class="badge bg-success fs-6"><?= e($tahunAktif['nama_tahun']) ?></span>
              </div>
            <?php else: ?>
              <div class="text-center">
                <span class="badge bg-warning">Belum ada tahun yang diaktifkan</span>
                <p class="text-muted small mt-1 mb-0">Hubungi administrator untuk mengaktifkan tahun evaluasi</p>
              </div>
            <?php endif; ?>
          </div>
        </div>
        <div class="col-md-6">
          <div class="simfoni-box" style="border-left: 4px solid #30b99a;">
            <div class="d-flex align-items-center mb-2">
              <i class="bi bi-clock-history" style="font-size: 1.4rem; color: #30b99a; margin-right: 8px;"></i>
              <h6 class="mb-0">Tahapan Evaluasi</h6>
            </div>
            <?php if ($tahapanAktif !== null && (string) $tahapanAktif !== ''): ?>
              <div class="d-flex justify-content-between align-items-center">
                <span class="text-muted">Tahapan:</span>
                <span class="badge bg-primary"><?= e($tahapanAktif) ?></span>
              </div>
            <?php else: ?>
              <div class="text-center">
                <span class="badge bg-warning">Tidak ada tahapan aktif</span>
                <p class="text-muted small mt-1 mb-0">Belum ada jadwal evaluasi yang tersedia</p>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <!-- Tanggal & Waktu -->
      <div class="row mb-3">
        <div class="col-12">
          <div class="simfoni-box" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border: 1px solid #dee2e6;">
            <div class="row text-center">
              <div class="col-md-6">
                <i class="bi bi-calendar2-day text-primary mb-1" style="font-size: 1.1rem;"></i>
                <div>
                  <small class="text-muted d-block">Tanggal Hari Ini</small>
                  <strong><?= e(date('d F Y')) ?></strong>
                </div>
              </div>
              <div class="col-md-6">
                <i class="bi bi-clock text-success mb-1" style="font-size: 1.1rem;"></i>
                <div>
                  <small class="text-muted d-block">Waktu Saat Ini</small>
                  <strong id="current-time"><?= e(date('H:i:s')) ?></strong>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Quick Actions -->
      <div class="row g-3 mb-0">
        <div class="col-12">
          <div class="simfoni-box" style="margin-bottom: 0; padding: 16px 18px;">
            <h6 class="mb-2">Aksi Cepat</h6>
            <div class="d-flex flex-wrap gap-2">
              <a href="<?= e(url('/profil')) ?>" class="btn btn-outline-secondary">
                <i class="bi bi-person me-2"></i> Profil
              </a>
              <a href="<?= e(url('/ubah-password')) ?>" class="btn btn-outline-warning">
                <i class="bi bi-key me-2"></i> Ubah Password
              </a>
              <form method="post" action="<?= e(url('/logout')) ?>" class="d-inline">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-outline-danger">
                  <i class="bi bi-box-arrow-right me-2"></i> Logout
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>

      <!-- Jam real-time beranda -->
      <script src="<?= e(asset('js/dashboard.js')) ?>"></script>

    <?php endif; ?>
  </div>
</div>
