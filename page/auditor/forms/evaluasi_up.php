<?php
/**
 * SIMFONI - evaluasi_up.php (Form Module)
 * 
 * Form untuk Evaluasi Unit Pengolah
 * Dipanggil secara dinamis oleh dataEvaluasi.php
 */

// Validasi parameter
if (!isset($_POST['kode_opd']) || !isset($_POST['tahun'])) {
    echo '<div class="alert alert-danger">Parameter tidak lengkap!</div>';
    exit;
}

$kode_opd = $_POST['kode_opd'];
$tahun = $_POST['tahun'];
?>

<div class="alert alert-info">
    <i class="bi bi-info-circle"></i>
    <strong>Form Evaluasi UP</strong> - Sedang dalam pengembangan
</div>

<div class="card">
    <div class="card-header">
        <h6 class="mb-0">
            <i class="bi bi-clipboard-check-fill"></i>
            Evaluasi Unit Pengolah - Coming Soon
        </h6>
    </div>
    <div class="card-body text-center">
        <i class="bi bi-gear display-1 text-muted mb-3"></i>
        <h5>Form Sedang Dikembangkan</h5>
        <p class="text-muted">
            Form evaluasi untuk Unit Pengolah akan segera tersedia.<br>
            Saat ini Anda dapat menggunakan form Data Umum UP.
        </p>
        <p class="small">
            <strong>OPD:</strong> <?= htmlspecialchars($kode_opd) ?><br>
            <strong>Tahun:</strong> <?= htmlspecialchars($tahun) ?>
        </p>
        
        <div class="row mt-4">
            <div class="col-md-6 offset-md-3">
                <div class="card bg-light">
                    <div class="card-body">
                        <h6>Fitur yang akan tersedia:</h6>
                        <ul class="list-unstyled text-start">
                            <li><i class="bi bi-check-circle text-success"></i> Evaluasi Pengelolaan Arsip</li>
                            <li><i class="bi bi-check-circle text-success"></i> Evaluasi Prosedur Kearsipan</li>
                            <li><i class="bi bi-check-circle text-success"></i> Evaluasi Sistem Klasifikasi</li>
                            <li><i class="bi bi-check-circle text-success"></i> Assessment Komprehensif</li>
                            <li><i class="bi bi-check-circle text-success"></i> Rekomendasi Perbaikan</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
