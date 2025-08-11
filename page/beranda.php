<?php
/**
 * Dashboard Beranda SIMFONI - Simplified Version
 */

// Use auth instance from header.php (should always be available through routing)
$is_authenticated = isset($is_authenticated) ? $is_authenticated : false;
$user_context = null;

if ($is_authenticated && isset($auth) && $auth !== null) {
    $user_context = $auth->getCurrentUserContext();
}
?>

<style>
    .dashboard-simfoni {
        --color-biru: #3491fa;
        --color-hijau: #30b99a;
        --color-kuning: #ffb94a;
        --color-merah: #fa6053;
        --color-bg: #f7fbff;
        background: var(--color-bg);
        padding: 20px 0;
        min-height: calc(100vh - 200px);
    }
    .simfoni-box {
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 2px 8px #bdd6fa33;
        margin-bottom: 20px;
        padding: 20px;
        min-height: 120px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
    }
    .simfoni-box h6, .simfoni-box h5 { 
        color: #356dc5; 
        margin-bottom: 15px; 
        font-weight: 700;
    }
    .content-container {
        margin: 20px;
        padding: 15px;
        min-height: calc(100vh - 200px);
    }
    @media (max-width: 768px) {
        .content-container {
            margin: 10px;
            padding: 10px;
        }
    }
</style>

<div class="content-container">
    <?php if (!$is_authenticated): ?>
        <!-- Welcome Section for Non-Authenticated Users -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="alert alert-primary border-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 12px;">
                    <div class="text-center">
                        <h2 class="mb-3">Selamat Datang di SIMFONI ARSIP</h2>
                        <a href="/simfoni/page/auth/login.php" class="btn btn-light btn-lg">
                            <i class="bi bi-box-arrow-in-right me-2"></i>
                            Masuk ke Sistem
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Public Information + Grafik & Tabel -->
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="simfoni-box text-center">
                    <i class="bi bi-archive" style="font-size: 3rem; color: #3491fa; margin-bottom: 1rem;"></i>
                    <h5>Monitoring Kearsipan</h5>
                    <p class="text-muted">Sistem monitoring dan evaluasi untuk unit kearsipan dan unit pengolah di lingkungan Pemerintah Kabupaten HSS</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="simfoni-box text-center">
                    <i class="bi bi-graph-up" style="font-size: 3rem; color: #30b99a; margin-bottom: 1rem;"></i>
                    <h5>Evaluasi Mandiri</h5>
                    <p class="text-muted">Platform evaluasi mandiri untuk peningkatan kualitas pengelolaan kearsipan secara berkelanjutan</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="simfoni-box text-center">
                    <i class="bi bi-clipboard-check" style="font-size: 3rem; color: #ffb94a; margin-bottom: 1rem;"></i>
                    <h5>Audit & Laporan</h5>
                    <p class="text-muted">Sistem audit dan pelaporan hasil evaluasi kearsipan untuk transparansi dan akuntabilitas</p>
                </div>
            </div>
        </div>

        <!-- Statistik Peringkat Tertinggi -->
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="simfoni-box py-3" style="background: linear-gradient(135deg, #30b99a 0%, #3491fa 100%); color: #fff;">
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-trophy" style="font-size:2rem;"></i>
                        <span class="fw-bold ms-2">Peringkat Tertinggi UK</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped table-sm text-white mb-0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>UK (Singkatan OPD)</th>
                                    <th class="text-end">Skor</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td>1</td><td>SETDA</td><td class="text-end">95</td></tr>
                                <tr><td>2</td><td>Disdikbud</td><td class="text-end">92</td></tr>
                                <tr><td>3</td><td>Dinkes</td><td class="text-end">90</td></tr>
                                <tr><td>4</td><td>Diskominfo</td><td class="text-end">88</td></tr>
                                <tr><td>5</td><td>BKPSDM</td><td class="text-end">87</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="simfoni-box py-3" style="background: linear-gradient(135deg, #ffb94a 0%, #fa6053 100%); color: #fff;">
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-trophy" style="font-size:2rem;"></i>
                        <span class="fw-bold ms-2">Peringkat Tertinggi UP</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped table-sm text-white mb-0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>UP (Singkatan OPD)</th>
                                    <th class="text-end">Skor</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td>1</td><td>SETWAN</td><td class="text-end">93</td></tr>
                                <tr><td>2</td><td>Disperkim LH</td><td class="text-end">91</td></tr>
                                <tr><td>3</td><td>Disdukcapil</td><td class="text-end">89</td></tr>
                                <tr><td>4</td><td>DP2KBP3A</td><td class="text-end">87</td></tr>
                                <tr><td>5</td><td>Dishub</td><td class="text-end">85</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="simfoni-box py-3" style="background: linear-gradient(135deg, #764ba2 0%, #fa6053 100%); color: #fff;">
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-trophy" style="font-size:2rem;"></i>
                        <span class="fw-bold ms-2">Peringkat Tertinggi OPD</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped table-sm text-white mb-0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>OPD (Singkatan)</th>
                                    <th class="text-end">Skor</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td>1</td><td>DPUTR</td><td class="text-end">91</td></tr>
                                <tr><td>2</td><td>Dispusip</td><td class="text-end">89</td></tr>
                                <tr><td>3</td><td>DKP</td><td class="text-end">88</td></tr>
                                <tr><td>4</td><td>BPBD</td><td class="text-end">86</td></tr>
                                <tr><td>5</td><td>Disporapar</td><td class="text-end">85</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <?php if ($db === null): ?>
            <div class="row mt-5">
                <div class="col-12">
                    <div class="alert alert-warning border-0" style="border-radius: 12px;">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Peringatan:</strong> Database tidak tersedia saat ini. Beberapa fitur mungkin tidak dapat diakses.
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Chart.js -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
        <script src="/simfoni/inc/js/beranda_chart.js"></script>

    <?php else: ?>
        <!-- Welcome Section for Authenticated Users -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-info border-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 12px;">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-person-circle me-3" style="font-size: 2rem;"></i>
                        <div>
                            <h5 class="mb-1">Selamat datang, <?= htmlspecialchars($user_context['nama_lengkap']) ?>!</h5>
                            <p class="mb-0">
                                Role: <strong><?= htmlspecialchars($user_context['role_display'] ?? $user_context['role']) ?></strong>
                                <?php if (isset($user_context['opd_nama']) && $user_context['opd_nama']): ?>
                                    | OPD: <strong><?= htmlspecialchars($user_context['opd_nama']) ?></strong>
                                <?php endif; ?>
                                | Login: <?= date('d M Y, H:i') ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- System Context Information -->
        <?php 
        require_once __DIR__ . '/../lib/system_context.php';
        $system_context = getSystemContext();
        if ($system_context): 
            $tahun_aktif = $system_context['tahun_aktif'];
            $tahapan_aktif = $system_context['tahapan_aktif'];
        ?>
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="simfoni-box" style="border-left: 4px solid #3491fa;">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-calendar-check" style="font-size: 1.5rem; color: #3491fa; margin-right: 10px;"></i>
                        <h6 class="mb-0">Tahun Evaluasi Aktif</h6>
                    </div>
                    <?php if ($tahun_aktif): ?>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Tahun Saat Ini:</span>
                            <span class="badge bg-success fs-6"><?= htmlspecialchars($tahun_aktif['nama_tahun']) ?></span>
                        </div>
                    <?php else: ?>
                        <div class="text-center">
                            <span class="badge bg-warning">Belum ada tahun yang diaktifkan</span>
                            <p class="text-muted small mt-2 mb-0">Hubungi administrator untuk mengaktifkan tahun evaluasi</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-md-6">
                <div class="simfoni-box" style="border-left: 4px solid #30b99a;">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-clock-history" style="font-size: 1.5rem; color: #30b99a; margin-right: 10px;"></i>
                        <h6 class="mb-0">Tahapan Evaluasi</h6>
                    </div>
                    <?php if ($tahapan_aktif): ?>
                        <div class="mb-2">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="text-muted">Tahapan:</span>
                                <span class="badge bg-<?= $tahapan_aktif['is_active'] ? 'primary' : 'secondary' ?>">
                                    <?= htmlspecialchars($tahapan_aktif['nama_tahapan']) ?>
                                </span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small">Periode:</span>
                                <span class="small">
                                    <?= date('d/m/Y', strtotime($tahapan_aktif['mulai'])) ?> - 
                                    <?= date('d/m/Y', strtotime($tahapan_aktif['selesai'])) ?>
                                </span>
                            </div>
                            <?php if (!$tahapan_aktif['is_active']): ?>
                                <div class="text-center mt-2">
                                    <small class="text-info">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Tahapan ini akan dimulai pada <?= date('d M Y', strtotime($tahapan_aktif['mulai'])) ?>
                                    </small>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center">
                            <span class="badge bg-warning">Tidak ada tahapan aktif</span>
                            <p class="text-muted small mt-2 mb-0">Belum ada jadwal evaluasi yang tersedia</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Current Date & Last Update Info -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="simfoni-box" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border: 1px solid #dee2e6;">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <i class="bi bi-calendar-today text-primary mb-2" style="font-size: 1.2rem;"></i>
                            <div>
                                <small class="text-muted d-block">Tanggal Hari Ini</small>
                                <strong><?= date('d F Y') ?></strong>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <i class="bi bi-clock text-success mb-2" style="font-size: 1.2rem;"></i>
                            <div>
                                <small class="text-muted d-block">Waktu Saat Ini</small>
                                <strong id="current-time"><?= date('H:i:s') ?></strong>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <i class="bi bi-arrow-clockwise text-info mb-2" style="font-size: 1.2rem;"></i>
                            <div>
                                <small class="text-muted d-block">Context Update</small>
                                <strong><?= date('H:i', strtotime($system_context['last_updated'])) ?></strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Quick Actions for Authenticated Users -->
        <div class="row g-4">
            <div class="col-12">
                <div class="simfoni-box">
                    <h6>Aksi Cepat</h6>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="?page=plhppgnw" class="btn btn-outline-secondary">
                            <i class="bi bi-person me-2"></i> Profil
                        </a>
                        <a href="?page=chpwdmnu" class="btn btn-outline-warning">
                            <i class="bi bi-key me-2"></i> Ubah Password
                        </a>
                        <a href="?page=wzpraoep" class="btn btn-outline-danger">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<!-- JavaScript for Real-time Clock -->
<script>
function updateClock() {
    const now = new Date();
    const timeString = now.toLocaleTimeString('id-ID', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    });
    
    const clockElement = document.getElementById('current-time');
    if (clockElement) {
        clockElement.textContent = timeString;
    }
}

// Update clock every second
if (document.getElementById('current-time')) {
    setInterval(updateClock, 1000);
    updateClock(); // Initial call
}
</script>
