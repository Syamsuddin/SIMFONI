<?php
/**
 * Test script untuk melihat RHAS tanpa pengecekan evaluasi mandiri
 */
?>
<!DOCTYPE html>
<html>
<head>
    <title>Test RHAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5>RHAS Unit Kearsipan (UK)</h5>
                    </div>
                    <div class="card-body text-center">
                        <p>Form RHAS untuk Unit Kearsipan sudah tidak ada pengecekan status evaluasi mandiri.</p>
                        <a href="page/UK/RHAS.php" class="btn btn-primary" target="_blank">
                            <i class="material-icons align-middle">description</i> 
                            Lihat RHAS UK
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5>RHAS Unit Pengolah (UP)</h5>
                    </div>
                    <div class="card-body text-center">
                        <p>Form RHAS untuk Unit Pengolah sudah tidak ada pengecekan status evaluasi mandiri.</p>
                        <a href="page/UP/RHAS.php" class="btn btn-success" target="_blank">
                            <i class="material-icons align-middle">description</i> 
                            Lihat RHAS UP
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-4">
            <div class="alert alert-success">
                <h6><i class="material-icons align-middle">check_circle</i> CSS Sudah Tersentralisasi:</h6>
                <ul class="mb-0">
                    <li>✅ <strong>Semua CSS RHAS</strong> sudah dipindahkan ke <code>inc/css/simfoni.css</code></li>
                    <li>✅ <strong>UK RHAS:</strong> Menggunakan kelas <code>.uk</code> untuk styling biru</li>
                    <li>✅ <strong>UP RHAS:</strong> Menggunakan kelas <code>.up</code> untuk styling hijau</li>
                    <li>✅ <strong>Kode lebih bersih:</strong> Tidak ada duplikasi CSS di setiap file</li>
                    <li>✅ <strong>Mudah maintenance:</strong> Semua styling RHAS terpusat di satu file</li>
                    <li>🎯 <strong>Print-friendly:</strong> CSS print sudah dioptimalkan untuk kedua jenis RHAS</li>
                </ul>
            </div>

            <div class="alert alert-info">
                <h6><i class="material-icons align-middle">info</i> Detail CSS Classes:</h6>
                <div class="row">
                    <div class="col-md-6">
                        <strong>UK Classes (Biru):</strong>
                        <ul class="small">
                            <li><code>.statistik-box.uk</code></li>
                            <li><code>.aspek-header.uk</code></li>
                            <li><code>.sub-aspek-header.uk</code></li>
                            <li><code>.form-control.uk:focus</code></li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <strong>UP Classes (Hijau):</strong>
                        <ul class="small">
                            <li><code>.statistik-box.up</code></li>
                            <li><code>.aspek-header.up</code></li>
                            <li><code>.sub-aspek-header.up</code></li>
                            <li><code>.form-control.up:focus</code></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
