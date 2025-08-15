<?php
/**
 * SIMFONI - manualBook.php
 * 
 * Help dan dokumentasi module - manualBook.
 * 
 * @filename    manualBook.php
 * @description Help dan dokumentasi module - manualBook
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
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="material-icons">book</i> 
                        Manual Book SIMFONI ARSIP
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h6>Panduan Penggunaan Sistem</h6>
                            <p>SIMFONI ARSIP (Sistem Informasi Monitoring dan Evaluasi Kearsipan) adalah sistem yang digunakan untuk mengelola dan memantau pengelolaan kearsipan di lingkungan Pemerintah Kabupaten Hulu Sungai Selatan.</p>
                            
                            <div class="accordion" id="manualAccordion">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                            <i class="material-icons me-2">login</i> Cara Login ke Sistem
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#manualAccordion">
                                        <div class="accordion-body">
                                            <ol>
                                                <li>Klik menu "User" atau tombol "Masuk Sistem" di pojok kanan atas</li>
                                                <li>Pilih "Login" dari dropdown menu</li>
                                                <li>Masukkan username dan password yang telah diberikan</li>
                                                <li>Klik tombol "Login"</li>
                                                <li>Sistem akan mengarahkan ke dashboard sesuai dengan role pengguna</li>
                                            </ol>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                            <i class="material-icons me-2">dashboard</i> Navigasi Dashboard
                                        </button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#manualAccordion">
                                        <div class="accordion-body">
                                            <h6>Menu Utama:</h6>
                                            <ul>
                                                <li><strong>Beranda:</strong> Halaman utama sistem</li>
                                                <li><strong>Admin:</strong> Menu khusus administrator sistem</li>
                                                <li><strong>UK (Unit Kearsipan):</strong> Menu untuk pengelolaan unit kearsipan</li>
                                                <li><strong>UP (Unit Pengolah):</strong> Menu untuk pengelolaan unit pengolah</li>
                                                <li><strong>Auditor:</strong> Menu khusus auditor</li>
                                                <li><strong>Laporan:</strong> Menu untuk melihat berbagai laporan</li>
                                                <li><strong>Bantuan:</strong> Menu bantuan dan panduan</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingThree">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                            <i class="material-icons me-2">folder</i> Pengelolaan Data
                                        </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#manualAccordion">
                                        <div class="accordion-body">
                                            <h6>Fitur Utama:</h6>
                                            <ul>
                                                <li><strong>Data Umum:</strong> Input dan update data umum unit</li>
                                                <li><strong>Evaluasi Mandiri:</strong> Proses evaluasi mandiri sesuai instrumen</li>
                                                <li><strong>RHAS:</strong> Risalah Hasil Audit dan Supervisi</li>
                                                <li><strong>Laporan:</strong> Generate berbagai laporan monitoring</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6><i class="material-icons">support</i> Bantuan Teknis</h6>
                                    <p>Jika mengalami kesulitan dalam penggunaan sistem, hubungi:</p>
                                    <ul class="list-unstyled">
                                        <li><i class="material-icons">phone</i> Tel: (0517) 21xxx</li>
                                        <li><i class="material-icons">email</i> Email: diskominfo@hss.go.id</li>
                                        <li><i class="material-icons">location_on</i> Alamat: Jl. P. Antasari No.1 Kandangan</li>
                                    </ul>
                                    
                                    <hr>
                                    
                                    <h6><i class="material-icons">schedule</i> Jam Operasional</h6>
                                    <p class="small">
                                        Senin - Jumat: 08:00 - 16:00 WITA<br>
                                        Istirahat: 12:00 - 13:00 WITA
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <a href="?page=" class="btn btn-secondary">
                                    <i class="material-icons">arrow_back</i> Kembali ke Bantuan
                                </a>
                                <a href="?page=nx7k3vua" class="btn btn-success">
                                    <i class="material-icons">gavel</i> Lihat Peraturan
                                </a>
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
