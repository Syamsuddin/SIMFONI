<?php
/**
 * SIMFONI - index.php
 * 
 * Help dan dokumentasi module - index.
 * 
 * @filename    index.php
 * @description Help dan dokumentasi module - index
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.2
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

// Include header with authentication check
require_once __DIR__ . '/../header.php';
?>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="material-icons">help</i> 
                        Menu Bantuan SIMFONI ARSIP
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="material-icons" style="font-size: 48px; color: #007bff;">book</i>
                                    </div>
                                    <h5 class="card-title">Manual Book</h5>
                                    <p class="card-text">Panduan lengkap penggunaan sistem SIMFONI ARSIP untuk semua pengguna.</p>
                                    <a href="?page=f8w2mqzk" class="btn btn-primary">
                                        <i class="material-icons">launch</i> Buka Manual Book
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-4">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="material-icons" style="font-size: 48px; color: #28a745;">gavel</i>
                                    </div>
                                    <h5 class="card-title">Peraturan/Perundangan Kearsipan</h5>
                                    <p class="card-text">Kumpulan peraturan dan perundang-undangan terkait kearsipan di Indonesia.</p>
                                    <a href="?page=nx7k3vua" class="btn btn-success">
                                        <i class="material-icons">launch</i> Lihat Peraturan
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="alert alert-info">
                                <h6><i class="material-icons">info</i> Informasi</h6>
                                <p class="mb-0">
                                    Menu bantuan ini dapat diakses oleh semua pengguna, baik yang telah login maupun belum. 
                                    Untuk mengakses fitur lengkap sistem, silakan <a href="?page=amavcyil" class="alert-link">login terlebih dahulu</a>.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Include footer
require_once __DIR__ . '/../footer.php';
?>
