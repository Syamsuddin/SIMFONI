<?php
/**
 * SIMFONI - evaluasi_uk.php (Form Module)
 * 
 * Form untuk Evaluasi Unit Kearsipan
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
    <strong>Form Evaluasi UK</strong> - Sedang dalam pengembangan
</div>

<div class="card">
    <div class="card-header">
        <h6 class="mb-0">
            <i class="bi bi-clipboard-check"></i>
            Evaluasi Unit Kearsipan - Coming Soon
        </h6>
    </div>
    <div class="card-body text-center">
        <i class="bi bi-tools display-1 text-muted mb-3"></i>
        <h5>Form Sedang Dikembangkan</h5>
        <p class="text-muted">
            Form evaluasi untuk Unit Kearsipan akan segera tersedia.<br>
            Saat ini Anda dapat menggunakan form Data Umum UK.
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
                            <li><i class="bi bi-check-circle text-success"></i> Evaluasi Kelengkapan SDM</li>
                            <li><i class="bi bi-check-circle text-success"></i> Evaluasi Sarana Prasarana</li>
                            <li><i class="bi bi-check-circle text-success"></i> Evaluasi SOP Kearsipan</li>
                            <li><i class="bi bi-check-circle text-success"></i> Scoring Otomatis</li>
                            <li><i class="bi bi-check-circle text-success"></i> Laporan Evaluasi</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
