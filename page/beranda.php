<?php
/**
 * SIMFONI - beranda.php
 * 
 * SIMFONI component - beranda.
 * 
 * @filename    beranda.php
 * @description SIMFONI component - beranda
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.2
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

// Use auth instance from header.php (should always be available through routing)
$is_authenticated = isset($is_authenticated) ? $is_authenticated : false;
$user_context = null;

// Ensure database connection is available
if (!isset($db)) {
    require_once __DIR__ . '/../lib/config.php';
}

// Ensure session is started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if ($is_authenticated && isset($auth) && $auth !== null) {
    $user_context = $auth->getCurrentUserContext();
}
?>

<style>
    :root {
        --color-biru: #3491fa;
        --color-hijau: #30b99a;
        --color-kuning: #ffb94a;
        --color-merah: #fa6053;
        --color-ungu: #764ba2;
        --color-bg: #f7fbff;
    }
    .dashboard-simfoni {
        background: linear-gradient(120deg, #f7fbff 60%, #e9f0fb 100%);
        padding: 15px 15px 15px 15px;
        margin-bottom: 0;
    }
    .simfoni-hero {
        background: linear-gradient(120deg, #3491fa 0%, #764ba2 100%);
        color: #fff;
        border-radius: 18px;
        box-shadow: 0 6px 24px #3491fa22;
        padding: 28px 24px 20px 24px;
        margin-bottom: 20px;
        position: relative;
        overflow: hidden;
        animation: fadeInDown 1s;
    }
    .simfoni-hero .simfoni-hero-icon {
        font-size: 5rem;
        opacity: 0.15;
        position: absolute;
        right: 32px;
        top: 24px;
        pointer-events: none;
    }
    .simfoni-hero h1 {
        font-weight: 800;
        font-size: 2.2rem;
        margin-bottom: 0.3rem;
        letter-spacing: 1px;
        line-height: 1.2;
    }
    .simfoni-hero p {
        font-size: 1.1rem;
        margin-bottom: 0;
        opacity: 0.95;
        line-height: 1.3;
    }
    .simfoni-box {
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 3px 12px #bdd6fa33;
        margin-bottom: 18px;
        padding: 20px 18px;
        min-height: 90px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
        transition: box-shadow 0.2s, transform 0.2s;
        border: 1px solid #f0f4fa;
    }
    .simfoni-box:hover {
        box-shadow: 0 8px 32px #3491fa22;
        transform: translateY(-2px) scale(1.01);
    }
    .simfoni-box h6, .simfoni-box h5 { 
        color: #356dc5; 
        margin-bottom: 10px; 
        font-weight: 800;
        letter-spacing: 0.5px;
        line-height: 1.3;
    }
    .simfoni-box .bi {
        transition: transform 0.2s;
    }
    .simfoni-box:hover .bi {
        transform: scale(1.15) rotate(-6deg);
    }
    .content-container {
        margin: 0 auto;
        padding: 0;
        max-width: 1200px;
        min-height: auto;
    }
    .simfoni-badge {
        font-size: 0.9rem;
        border-radius: 8px;
        padding: 0.3em 0.8em;
        font-weight: 600;
        background: linear-gradient(90deg, #30b99a 0%, #3491fa 100%);
        color: #fff;
        box-shadow: 0 2px 8px #30b99a22;
        margin-bottom: 0.8rem;
        display: inline-block;
    }
    .simfoni-quickinfo {
        display: flex;
        gap: 18px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }
    .simfoni-quickinfo .info-card {
        flex: 1 1 200px;
        background: linear-gradient(120deg, #3491fa 0%, #30b99a 100%);
        color: #fff;
        border-radius: 14px;
        box-shadow: 0 2px 8px #3491fa22;
        padding: 18px 14px;
        text-align: center;
        font-size: 1.05rem;
        font-weight: 600;
        position: relative;
        overflow: hidden;
        margin-bottom: 0;
        animation: fadeInUp 1s;
    }
    .simfoni-quickinfo .info-card .bi {
        font-size: 2.2rem;
        margin-bottom: 0.4rem;
        opacity: 0.18;
        position: absolute;
        right: 14px;
        bottom: 8px;
        pointer-events: none;
    }
    @media (max-width: 768px) {
        .dashboard-simfoni {
            padding: 8px 8px 0 8px;
        }
        .content-container {
            margin: 0;
            padding: 0;
        }
        .simfoni-quickinfo {
            flex-direction: column;
            gap: 10px;
            margin-bottom: 18px;
        }
        .simfoni-box {
            margin-bottom: 12px;
            padding: 16px 14px;
            min-height: 80px;
        }
        .simfoni-hero {
            padding: 20px 16px 16px 16px;
            margin-bottom: 16px;
        }
    }
    @keyframes fadeInDown {
        from { opacity: 0; transform: translateY(-30px); }
        to { opacity: 1; transform: none; }
    }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: none; }
    }
    
    /* Override untuk menghilangkan space kosong */
    .container-fluid {
        padding-bottom: 0 !important;
        margin-bottom: 0 !important;
    }
    
    body {
        margin-bottom: 0 !important;
    }
</style>

<div class="dashboard-simfoni">
    <div class="content-container">
        <!-- Hero Section -->
        <div class="simfoni-hero mb-4">
            <div class="simfoni-hero-icon"><i class="bi bi-cloud-arrow-up"></i></div>
            <h1>Selamat Datang di <span style="color:#ffb94a;">SIMFONI ARSIP</span></h1>
            <p>Sistem Informasi Monitoring & Evaluasi Kearsipan<br>Kabupaten Hulu Sungai Selatan</p>
        </div>
        <?php if (!$is_authenticated): ?>
        <!-- Quick Info Section (Public) -->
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
                Audit & Laporan
            </div>
        </div>

        <!-- Statistik Peringkat Tertinggi -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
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
                <div class="simfoni-box py-2" style="background: linear-gradient(135deg, #764ba2 0%, #fa6053 100%); color: #fff;">
                    <div class="d-flex align-items-center mb-1">
                        <i class="bi bi-trophy" style="font-size:1.8rem;"></i>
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
                        <?php
                        // Get user photo
                        $photo_profile = null;
                        try {
                            if (isset($db) && $db !== null && isset($_SESSION['username'])) {
                                $stmt = $db->prepare("SELECT photo_profile FROM users WHERE username = ?");
                                $stmt->execute([$_SESSION['username']]);
                                $user_photo = $stmt->fetch(PDO::FETCH_ASSOC);
                                $photo_profile = $user_photo['photo_profile'] ?? null;
                            }
                        } catch (Exception $e) {
                            // If error, just use default icon
                        }
                        ?>
                        
                        <div class="me-3" style="position: relative;">
                            <?php if ($photo_profile && file_exists(__DIR__ . '/../uploads/profile_photos/' . $photo_profile)): ?>
                                <img src="uploads/profile_photos/<?= htmlspecialchars($photo_profile) ?>" 
                                     style="width: 64px; height: 64px; border-radius: 50%; object-fit: cover; border: 3px solid rgba(255,255,255,0.3); box-shadow: 0 4px 12px rgba(0,0,0,0.2);" 
                                     alt="Profile Photo">
                            <?php else: ?>
                                <div style="width: 64px; height: 64px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; border: 3px solid rgba(255,255,255,0.3); box-shadow: 0 4px 12px rgba(0,0,0,0.2);">
                                    <span style="font-size: 2rem; font-weight: bold; color: white;">
                                        <?= strtoupper(substr($user_context['nama_lengkap'], 0, 1)) ?>
                                    </span>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div>
                            <h5 class="mb-1" style="line-height: 1.3;">Selamat datang, <?= htmlspecialchars($user_context['nama_lengkap']) ?>!</h5>
                            <p class="mb-0" style="line-height: 1.4;">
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
        <div class="row mb-3">
            <div class="col-md-6">
                <div class="simfoni-box" style="border-left: 4px solid #3491fa;">
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-calendar-check" style="font-size: 1.4rem; color: #3491fa; margin-right: 8px;"></i>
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
                    <?php if ($tahapan_aktif): ?>
                        <div class="mb-1">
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
                                <div class="text-center mt-1">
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
                            <p class="text-muted small mt-1 mb-0">Belum ada jadwal evaluasi yang tersedia</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Current Date & Last Update Info -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="simfoni-box" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border: 1px solid #dee2e6;">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <i class="bi bi-calendar-today text-primary mb-1" style="font-size: 1.1rem;"></i>
                            <div>
                                <small class="text-muted d-block">Tanggal Hari Ini</small>
                                <strong><?= date('d F Y') ?></strong>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <i class="bi bi-clock text-success mb-1" style="font-size: 1.1rem;"></i>
                            <div>
                                <small class="text-muted d-block">Waktu Saat Ini</small>
                                <strong id="current-time"><?= date('H:i:s') ?></strong>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <i class="bi bi-arrow-clockwise text-info mb-1" style="font-size: 1.1rem;"></i>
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
        <div class="row g-3 mb-0">
            <div class="col-12">
                <div class="simfoni-box" style="margin-bottom: 0; padding: 16px 18px;">
                    <h6 class="mb-2">Aksi Cepat</h6>
                    <div class="d-flex flex-wrap gap-2">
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
