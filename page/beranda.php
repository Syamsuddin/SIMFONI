<?php
require_once __DIR__ . '/../lib/config.php';

// ---- Data dashboard ----
$opdCount = $conn->query("SELECT COUNT(*) FROM opd")->fetchColumn();
$ukCount = $conn->query("SELECT COUNT(*) FROM unit_kearsipan WHERE aktif=1")->fetchColumn();
$upCount = $conn->query("SELECT COUNT(*) FROM unit_pengolah WHERE aktif=1")->fetchColumn();
$pengumumanCount = 4; // Dummy, nanti bisa pakai query pengumuman jika ada
$tahunAktif = $conn->query("SELECT nama_tahun FROM tahun WHERE aktif=1 LIMIT 1")->fetchColumn() ?? date('Y');
$evaluasiMandiri = 13; // Dummy, ganti dengan query evaluasi jika sudah ada
$notifikasi = [
    "3 UK belum isi evaluasi mandiri.",
    "Periode pengisian Data Umum akan ditutup 31 Juli.",
    "Ada 2 catatan penting dari Auditor.",
];
?>

<style>
    .dashboard-simfoni {
        --color-biru: #3491fa;
        --color-hijau: #30b99a;
        --color-kuning: #ffb94a;
        --color-merah: #fa6053;
        --color-bg: #f7fbff;
        background: var(--color-bg);
        padding: 16px 0 0 0;
        min-height: 70vh; /* tidak terlalu besar supaya tidak mendorong footer */
        /* hilangkan padding/margin bawah */
    }
    .simfoni-card-stat {
        border-radius: 18px;
        color: #fff;
        font-weight: 600;
        font-size: 1.18rem;
        box-shadow: 0 3px 18px #b2c2ef1a;
        padding: 18px 24px 18px 24px;
        margin-bottom: 10px;
        display: flex;
        flex-direction: column;
        gap: 2px;
        align-items: start;
        min-height: 86px;
    }
    .simfoni-card-stat .stat-angka {
        font-size: 2.3rem;
        font-weight: 800;
        margin-bottom: 0;
        margin-top: 6px;
        line-height: 1.1;
    }
    .bg-biru { background: var(--color-biru); }
    .bg-hijau { background: var(--color-hijau); }
    .bg-kuning { background: var(--color-kuning); }
    .bg-merah { background: var(--color-merah); }

    .simfoni-box {
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 2px 8px #bdd6fa33;
        margin-bottom: 8px;
        padding: 18px 14px 16px 18px;
        min-height: 120px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
    }
    .simfoni-box h6, .simfoni-box h5 { color: #356dc5; margin-bottom: 10px; font-weight: 700;}
    .simfoni-action-btn {
        border-radius: 9px;
        font-size: 1.04rem;
        padding: 9px 19px;
        font-weight: 500;
        box-shadow: 0 2px 7px #e7eefc60;
        margin: 0 6px 0 0;
    }
    .simfoni-notif {
        font-size: 0.96rem;
        margin-bottom: 5px;
        padding-left: 22px;
        position: relative;
    }
    .simfoni-notif:before {
        content: '•';
        color: #fa6053;
        font-size: 1.35em;
        position: absolute; left: 0; top: -1px;
    }
    .simfoni-chat, .simfoni-insight {
        min-height: 70px;
        border-radius: 11px;
        background: #f2f7ff;
        box-shadow: 0 1px 6px #dbeafd60;
        padding: 10px 13px;
    }
    .simfoni-insight i { color: #3491fa; font-size: 1.5em; }
    .simfoni-chat i { color: #30b99a; font-size: 1.5em; }
    @media (max-width: 900px) {
        .dashboard-simfoni { padding: 0; }
        .simfoni-card-stat { font-size: 1.01rem; padding: 14px 12px;}
        .simfoni-box { padding: 11px 8px 12px 11px; }
    }
    /* Responsive fix: Hapus extra margin bawah pada container terakhir dashboard */
    .dashboard-simfoni .container {
        padding-bottom: 0 !important;
        margin-bottom: 0 !important;
    }
</style>

<div class="dashboard-simfoni">
    <div class="container">
        <!-- Row Statistik -->
        <div class="row g-3 mb-1">
            <div class="col-6 col-md-3">
                <div class="simfoni-card-stat bg-biru">
                    <div>Satuan Kerja (OPD)</div>
                    <div class="stat-angka"><?= $opdCount ?></div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="simfoni-card-stat bg-hijau">
                    <div>Unit Kearsipan</div>
                    <div class="stat-angka"><?= $ukCount ?></div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="simfoni-card-stat bg-kuning">
                    <div>Unit Pengolah</div>
                    <div class="stat-angka"><?= $upCount ?></div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="simfoni-card-stat bg-merah">
                    <div>Pengumuman</div>
                    <div class="stat-angka"><?= $pengumumanCount ?></div>
                </div>
            </div>
        </div>

        <!-- Row Utama Chart & Info: tinggi sebaris otomatis sama -->
        <div class="row g-3 align-items-stretch">
            <!-- Chart Absensi/Evaluasi (Bar) -->
            <div class="col-12 col-md-6 col-lg-5 d-flex align-items-stretch">
                <div class="simfoni-box h-100 w-100">
                    <h6>Progress Evaluasi Mandiri <?= $tahunAktif ?></h6>
                    <canvas id="barEvalSimfoni" height="300"></canvas>
                    <div style="font-size:0.94rem; color:#99a1b5; margin-top:7px">*Data dummy, update setelah pengisian nyata</div>
                </div>
            </div>
            <!-- Notifikasi & Insight -->
            <div class="col-12 col-md-6 col-lg-4 d-flex align-items-stretch">
                <div class="simfoni-box h-100 w-100">
                    <h6>Notifikasi & Pengingat</h6>
                    <?php foreach($notifikasi as $n): ?>
                        <div class="simfoni-notif"><?= $n ?></div>
                    <?php endforeach ?>
                    <hr>
                    <div class="simfoni-insight d-flex align-items-center gap-2 mb-1">
                        <i class="bi bi-bar-chart-fill"></i>
                        <div>
                            <strong><?= $evaluasiMandiri ?> Unit telah mengisi evaluasi</strong><br>
                            Per <?= date('d M Y') ?>.
                        </div>
                    </div>
                </div>
            </div>
            <!-- Pie Distribusi -->
            <div class="col-12 col-lg-3 d-flex align-items-stretch">
                <div class="simfoni-box h-100 w-100">
                    <h6>Distribusi Unit Aktif</h6>
                    <canvas id="pieUKUPSimfoni" height="110"></canvas>
                    <div style="font-size:0.94rem; color:#99a1b5; margin-top:7px">UK: <?= $ukCount ?> &nbsp; | &nbsp; UP: <?= $upCount ?></div>
                </div>
            </div>
        </div>
        <!-- Tidak ada <br> atau elemen kosong bawah -->
    </div>
</div>

<!-- Bootstrap Icons (untuk icon) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Bar Chart Progress Evaluasi Mandiri
    var barCtx = document.getElementById('barEvalSimfoni').getContext('2d');
    var barEvalSimfoni = new Chart(barCtx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr'],
            datasets: [
                {
                    label: 'Sudah Isi',
                    data: [27, 31, 32, 43], // dummy, bisa replace dg query
                    backgroundColor: '#3491fa',
                    borderRadius: 5
                },
                {
                    label: 'Belum Isi',
                    data: [12, 11, 10, 0],
                    backgroundColor: '#fa6053',
                    borderRadius: 5
                }
            ]
        },
        options: {
            plugins: { legend: {position: 'top'} },
            scales: { y: { beginAtZero: true, stepSize: 1 } }
        }
    });

    // Pie Chart UK vs UP Aktif
    var pieCtx = document.getElementById('pieUKUPSimfoni').getContext('2d');
    var pieUKUPSimfoni = new Chart(pieCtx, {
        type: 'doughnut',
        data: {
            labels: ['Unit Kearsipan', 'Unit Pengolah'],
            datasets: [{
                data: [<?= $ukCount ?>, <?= $upCount ?>],
                backgroundColor: ['#30b99a', '#ffb94a']
            }]
        },
        options: {
            plugins: { legend: {position: 'bottom'} },
            cutout: '65%'
        }
    });
});
</script>
