<?php
/**
 * SIMFONI - peraturan.php
 * 
 * Help dan dokumentasi module - peraturan.
 * 
 * @filename    peraturan.php
 * @description Help dan dokumentasi module - peraturan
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
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="material-icons">gavel</i> 
                        Peraturan/Perundangan Kearsipan
                    </h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h6><i class="material-icons">info</i> Informasi</h6>
                        <p class="mb-0">Berikut adalah kumpulan peraturan dan perundang-undangan yang mengatur pengelolaan kearsipan di Indonesia dan Kabupaten Hulu Sungai Selatan.</p>
                    </div>
                    
                    <div class="row">
                        <div class="col-12">
                            <h6 class="border-bottom pb-2 mb-3">Peraturan Tingkat Nasional</h6>
                            
                            <div class="list-group mb-4">
                                <div class="list-group-item">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">Undang-Undang Nomor 43 Tahun 2009</h6>
                                        <small class="text-muted">2009</small>
                                    </div>
                                    <p class="mb-1">Tentang Kearsipan</p>
                                    <small class="text-muted">Undang-undang yang mengatur sistem kearsipan nasional di Indonesia.</small>
                                </div>
                                
                                <div class="list-group-item">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">Peraturan Pemerintah Nomor 28 Tahun 2012</h6>
                                        <small class="text-muted">2012</small>
                                    </div>
                                    <p class="mb-1">Tentang Pelaksanaan Undang-Undang Nomor 43 Tahun 2009 tentang Kearsipan</p>
                                    <small class="text-muted">Peraturan pelaksanaan untuk implementasi UU Kearsipan.</small>
                                </div>
                                
                                <div class="list-group-item">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">Peraturan ANRI Nomor 37 Tahun 2016</h6>
                                        <small class="text-muted">2016</small>
                                    </div>
                                    <p class="mb-1">Tentang Pedoman Penyelenggaraan Kearsipan di Lingkungan Pemerintah Daerah</p>
                                    <small class="text-muted">Pedoman teknis penyelenggaraan kearsipan untuk pemda.</small>
                                </div>
                                
                                <div class="list-group-item">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">Peraturan ANRI Nomor 8 Tahun 2019</h6>
                                        <small class="text-muted">2019</small>
                                    </div>
                                    <p class="mb-1">Tentang Tata Cara Evaluasi Penyelenggaraan Kearsipan</p>
                                    <small class="text-muted">Pedoman evaluasi dan monitoring kearsipan.</small>
                                </div>
                            </div>
                            
                            <h6 class="border-bottom pb-2 mb-3">Peraturan Tingkat Daerah</h6>
                            
                            <div class="list-group mb-4">
                                <div class="list-group-item">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">Peraturan Bupati HSS</h6>
                                        <small class="text-muted">Tahun 2020</small>
                                    </div>
                                    <p class="mb-1">Tentang Penyelenggaraan Kearsipan di Kabupaten Hulu Sungai Selatan</p>
                                    <small class="text-muted">Peraturan lokal yang mengatur kearsipan di lingkungan Pemkab HSS.</small>
                                </div>
                                
                                <div class="list-group-item">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">SK Bupati HSS</h6>
                                        <small class="text-muted">Tahun 2021</small>
                                    </div>
                                    <p class="mb-1">Tentang Pembentukan Tim Monitoring dan Evaluasi Kearsipan</p>
                                    <small class="text-muted">Surat keputusan pembentukan tim monev kearsipan.</small>
                                </div>
                            </div>
                            
                            <h6 class="border-bottom pb-2 mb-3">Standar dan Pedoman Teknis</h6>
                            
                            <div class="list-group mb-4">
                                <div class="list-group-item">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">Instrumen Evaluasi Kearsipan</h6>
                                        <small class="text-muted">2022</small>
                                    </div>
                                    <p class="mb-1">Standar instrumen untuk evaluasi penyelenggaraan kearsipan</p>
                                    <small class="text-muted">Pedoman teknis evaluasi yang digunakan dalam sistem SIMFONI.</small>
                                </div>
                                
                                <div class="list-group-item">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">Jadwal Retensi Arsip (JRA)</h6>
                                        <small class="text-muted">2021</small>
                                    </div>
                                    <p class="mb-1">Jadwal Retensi Arsip Pemerintah Kabupaten HSS</p>
                                    <small class="text-muted">Dokumen yang mengatur masa simpan dan nasib akhir arsip.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="alert alert-warning">
                                <h6><i class="material-icons">warning</i> Catatan Penting</h6>
                                <p class="mb-0">
                                    Untuk mengakses dokumen lengkap peraturan-peraturan di atas, silakan hubungi 
                                    <strong>Diskominfo Kabupaten HSS</strong> atau kunjungi website resmi 
                                    <a href="https://hss.go.id" target="_blank" class="alert-link">hss.go.id</a>
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <a href="javascript:history.back()" class="btn btn-secondary">
                                    <i class="material-icons">arrow_back</i> Kembali
                                </a>
                                <a href="?page=f8w2mqzk" class="btn btn-info">
                                    <i class="material-icons">book</i> Manual Book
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
