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

<style>
/* Modern Manual Book Styles */
.manual-container {
    background: #f8fafc;
    min-height: 100vh;
    padding: 2rem 0;
}

.manual-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    overflow: hidden;
}

.manual-header {
    background: linear-gradient(135deg, #1e40af 0%, #3b82f6 50%, #06b6d4 100%);
    color: white;
    padding: 2rem;
    text-align: center;
}

.manual-header h1 {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    text-shadow: 0 2px 10px rgba(0,0,0,0.3);
}

.manual-header .subtitle {
    font-size: 1.2rem;
    opacity: 0.9;
}

.version-badge {
    background: rgba(255,255,255,0.2);
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: 600;
    margin-top: 1rem;
    display: inline-block;
}

.accordion-button {
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    font-weight: 600;
    border: none !important;
    box-shadow: none !important;
}

.accordion-button:not(.collapsed) {
    background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
    color: white;
}

.feature-card {
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 1rem;
    border-left: 4px solid #3b82f6;
    transition: all 0.3s ease;
}

.feature-card:hover {
    transform: translateX(5px);
    box-shadow: 0 5px 15px rgba(59, 130, 246, 0.2);
}

.tech-specs {
    background: linear-gradient(135deg, #1f2937 0%, #374151 100%);
    color: white;
    border-radius: 12px;
    padding: 1.5rem;
    margin: 1rem 0;
}

.module-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1rem;
    margin: 1rem 0;
}

.module-card {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    border-top: 4px solid #3b82f6;
}

.contact-card {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    border-radius: 16px;
    padding: 1.5rem;
    box-shadow: 0 8px 25px rgba(16, 185, 129, 0.3);
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 1rem;
    margin: 1rem 0;
}

.stat-item {
    text-align: center;
    padding: 1rem;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    border-radius: 8px;
}

.stat-number {
    font-size: 2rem;
    font-weight: 700;
    color: #3b82f6;
    display: block;
}

@media (max-width: 768px) {
    .manual-header h1 {
        font-size: 2rem;
    }
    
    .module-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="manual-container">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 col-xl-10">
                <div class="manual-card">
                    <div class="manual-header">
                        <i class="material-icons" style="font-size: 4rem; margin-bottom: 1rem;">menu_book</i>
                        <h1>Manual Book SIMFONI</h1>
                        <p class="subtitle">Sistem Informasi Monitoring dan Evaluasi Kearsipan Online</p>
                        <div class="version-badge">
                            <i class="material-icons" style="vertical-align: middle;">info</i> Version 2.2 - Production Ready
                        </div>
                    </div>
                    <div class="card-body p-4">
                        
                        <!-- Application Overview -->
                        <div class="feature-card">
                            <h4><i class="material-icons" style="vertical-align: middle; color: #3b82f6;">dashboard</i> Tentang SIMFONI</h4>
                            <p><strong>SIMFONI</strong> (Sistem Informasi Monitoring dan Evaluasi Kearsipan Online) adalah solusi digital enterprise untuk modernisasi manajemen kearsipan di instansi pemerintah Indonesia. Aplikasi ini menyediakan sistem terintegrasi untuk pengelolaan dokumen, evaluasi mandiri, audit kearsipan, dan pelaporan dengan dukungan multi-organisasi dan kontrol akses berbasis peran.</p>
                        </div>

                        <!-- System Statistics -->
                        <h5 class="mt-4 mb-3"><i class="material-icons" style="color: #3b82f6;">analytics</i> Statistik Sistem</h5>
                        <div class="stats-grid">
                            <div class="stat-item">
                                <span class="stat-number">43</span>
                                <small>OPD Aktif</small>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">460+</span>
                                <small>Instrumen Evaluasi</small>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">46</span>
                                <small>User Terdaftar</small>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">96%</span>
                                <small>Tingkat Penyelesaian</small>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">13K+</span>
                                <small>Baris Kode</small>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">57+</span>
                                <small>File PHP</small>
                            </div>
                        </div>

                        <!-- Technical Specifications -->
                        <div class="tech-specs">
                            <h5><i class="material-icons" style="vertical-align: middle;">build</i> Spesifikasi Teknis</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <ul class="mb-0">
                                        <li><strong>Backend:</strong> PHP 8.3+ dengan PDO MySQL</li>
                                        <li><strong>Frontend:</strong> Bootstrap 5.3 + jQuery</li>
                                        <li><strong>Database:</strong> MySQL 8.0+ dengan normalisasi penuh</li>
                                        <li><strong>Security:</strong> bcrypt hashing, session management</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <ul class="mb-0">
                                        <li><strong>Arsitektur:</strong> MVC Pattern dengan Router System</li>
                                        <li><strong>UI/UX:</strong> Responsive design, 44+ professional icons</li>
                                        <li><strong>Performance:</strong> Query optimization, caching</li>
                                        <li><strong>Logging:</strong> Complete audit trail (437+ records)</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Main Modules -->
                        <h5 class="mt-4 mb-3"><i class="material-icons" style="color: #3b82f6;">apps</i> Modul Utama Aplikasi</h5>
                        <div class="module-grid">
                            <div class="module-card">
                                <h6><i class="material-icons" style="color: #10b981;">folder_open</i> Unit Kearsipan (UK)</h6>
                                <ul class="small mb-0">
                                    <li>Data Umum organisasi kearsipan</li>
                                    <li>Evaluasi Mandiri dengan progress tracking</li>
                                    <li>RHAS (Risalah Hasil Audit Sementara)</li>
                                    <li>Multi-role router untuk Admin dan PJ_UK</li>
                                </ul>
                            </div>
                            <div class="module-card">
                                <h6><i class="material-icons" style="color: #8b5cf6;">business</i> Unit Pengolah (UP)</h6>
                                <ul class="small mb-0">
                                    <li>Manajemen data umum unit pengolah</li>
                                    <li>RHAS untuk unit pengolah</li>
                                    <li>Evaluasi mandiri UP</li>
                                    <li>Export dan print functionality</li>
                                </ul>
                            </div>
                            <div class="module-card">
                                <h6><i class="material-icons" style="color: #f59e0b;">supervisor_account</i> Auditor Dashboard</h6>
                                <ul class="small mb-0">
                                    <li>Interface audit dengan multi-context support</li>
                                    <li>Review dan edit hasil evaluasi mandiri</li>
                                    <li>Tools evaluasi comprehensive</li>
                                    <li>Dashboard auditor dengan statistik</li>
                                </ul>
                            </div>
                            <div class="module-card">
                                <h6><i class="material-icons" style="color: #ef4444;">admin_panel_settings</i> Master Data</h6>
                                <ul class="small mb-0">
                                    <li>Master OPD: 43 organisasi aktif</li>
                                    <li>Master User: Role assignment system</li>
                                    <li>Master Tahun: Periode audit 2022-2025</li>
                                    <li>Master Jadwal: 35 jadwal audit aktif</li>
                                </ul>
                            </div>
                            <div class="module-card">
                                <h6><i class="material-icons" style="color: #06b6d4;">assessment</i> Sistem Pelaporan</h6>
                                <ul class="small mb-0">
                                    <li>RHAS Comprehensive dengan PDF export</li>
                                    <li>Activity Monitoring real-time</li>
                                    <li>Dashboard Analytics interaktif</li>
                                    <li>Export system multi-format</li>
                                </ul>
                            </div>
                            <div class="module-card">
                                <h6><i class="material-icons" style="color: #64748b;">help_center</i> Bantuan & Dokumentasi</h6>
                                <ul class="small mb-0">
                                    <li>User manual komprehensif</li>
                                    <li>Peraturan dan perundangan</li>
                                    <li>Panduan teknis</li>
                                    <li>FAQ dan troubleshooting</li>
                                </ul>
                            </div>
                        </div>

                        <!-- User Guide Accordion -->
                        <div class="accordion mt-4" id="manualAccordion">
                            <!-- Login System -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingLogin">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseLogin">
                                        <i class="material-icons me-2">login</i> Sistem Login dan Autentikasi
                                    </button>
                                </h2>
                                <div id="collapseLogin" class="accordion-collapse collapse show" data-bs-parent="#manualAccordion">
                                    <div class="accordion-body">
                                        <h6>🔐 Multi-Role Authentication System</h6>
                                        <p>SIMFONI menggunakan sistem autentikasi berbasis role dengan 4 level akses:</p>
                                        <ul>
                                            <li><strong>ADMIN (Level 1):</strong> Super administrator dengan akses penuh sistem</li>
                                            <li><strong>PJ_UK (Level 3):</strong> Penanggung Jawab Unit Kearsipan</li>
                                            <li><strong>PJ_UP (Level 4):</strong> Penanggung Jawab Unit Pengolah</li>
                                            <li><strong>AUDITOR (Level 5):</strong> Auditor dengan akses multi-OPD</li>
                                        </ul>
                                        
                                        <h6 class="mt-3">📋 Cara Login:</h6>
                                        <ol>
                                            <li>Klik menu "User" atau tombol "Masuk Sistem" di pojok kanan atas</li>
                                            <li>Pilih "Login" dari dropdown menu</li>
                                            <li>Masukkan username dan password yang telah diberikan</li>
                                            <li>Sistem akan validasi dan redirect sesuai role user</li>
                                            <li>Session timeout otomatis setelah 1 jam untuk keamanan</li>
                                        </ol>
                                        
                                        <div class="alert alert-warning mt-2">
                                            <small><i class="material-icons">security</i> <strong>Keamanan:</strong> 
                                            Sistem akan lock akun setelah 3x gagal login selama 15 menit. Semua aktivitas login tercatat dalam audit log.</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Dashboard Navigation -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingDashboard">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDashboard">
                                        <i class="material-icons me-2">dashboard</i> Navigasi Dashboard dan Menu
                                    </button>
                                </h2>
                                <div id="collapseDashboard" class="accordion-collapse collapse" data-bs-parent="#manualAccordion">
                                    <div class="accordion-body">
                                        <h6>🎯 Menu Utama Berdasarkan Role:</h6>
                                        
                                        <div class="row mt-3">
                                            <div class="col-md-6">
                                                <h6 class="text-primary">👑 Admin Dashboard:</h6>
                                                <ul class="small">
                                                    <li><strong>Beranda:</strong> Overview sistem dan statistik</li>
                                                    <li><strong>Master:</strong> Kelola OPD, User, Tahun, Jadwal</li>
                                                    <li><strong>UK/UP:</strong> Akses semua modul dengan context switching</li>
                                                    <li><strong>Auditor:</strong> Tools audit dan assignment</li>
                                                    <li><strong>Laporan:</strong> Comprehensive reporting</li>
                                                </ul>
                                            </div>
                                            <div class="col-md-6">
                                                <h6 class="text-success">📁 User Dashboard (PJ_UK/PJ_UP):</h6>
                                                <ul class="small">
                                                    <li><strong>Beranda:</strong> Dashboard personal</li>
                                                    <li><strong>Data Umum:</strong> Kelola data organisasi</li>
                                                    <li><strong>Evaluasi Mandiri:</strong> Self-assessment</li>
                                                    <li><strong>RHAS:</strong> Risalah hasil audit</li>
                                                    <li><strong>Bantuan:</strong> Manual dan peraturan</li>
                                                </ul>
                                            </div>
                                        </div>
                                        
                                        <h6 class="mt-3 text-warning">🔍 Auditor Dashboard:</h6>
                                        <ul class="small">
                                            <li><strong>Assignment Management:</strong> Kelola penugasan audit</li>
                                            <li><strong>RHAS Review:</strong> Review dan edit hasil evaluasi</li>
                                            <li><strong>Multi-OPD Access:</strong> Context switching antar organisasi</li>
                                            <li><strong>Reporting Tools:</strong> Generate laporan audit</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Data Management -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingData">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseData">
                                        <i class="material-icons me-2">folder_open</i> Pengelolaan Data dan Evaluasi
                                    </button>
                                </h2>
                                <div id="collapseData" class="accordion-collapse collapse" data-bs-parent="#manualAccordion">
                                    <div class="accordion-body">
                                        <h6>📋 Modul Evaluasi Mandiri:</h6>
                                        <p>Sistem evaluasi mandiri menggunakan instrumen standar dengan 460+ pertanyaan evaluasi untuk UK dan UP.</p>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <h6 class="text-primary">Unit Kearsipan (UK):</h6>
                                                <ul class="small">
                                                    <li><strong>Data Umum:</strong> Profil organisasi kearsipan</li>
                                                    <li><strong>Evaluasi Mandiri:</strong> Self-assessment dengan progress tracking</li>
                                                    <li><strong>RHAS:</strong> Risalah Hasil Audit Sementara</li>
                                                    <li><strong>Upload Dokumen:</strong> Manajemen file evaluasi</li>
                                                </ul>
                                                
                                                <div class="alert alert-info p-2 mt-2">
                                                    <small><i class="material-icons">info</i> Admin dapat mengakses semua OPD melalui dropdown selector</small>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <h6 class="text-success">Unit Pengolah (UP):</h6>
                                                <ul class="small">
                                                    <li><strong>Data Umum:</strong> Profil unit pengolah</li>
                                                    <li><strong>RHAS:</strong> Laporan audit unit pengolah</li>
                                                    <li><strong>Export System:</strong> PDF dan print functionality</li>
                                                    <li><strong>Validasi:</strong> Kelengkapan evaluasi mandiri</li>
                                                </ul>
                                            </div>
                                        </div>

                                        <h6 class="mt-3">🎯 Proses Evaluasi:</h6>
                                        <ol>
                                            <li><strong>Isi Data Umum:</strong> Lengkapi profil organisasi</li>
                                            <li><strong>Evaluasi Mandiri:</strong> Jawab instrumen evaluasi dengan skor 0-4</li>
                                            <li><strong>Upload Dokumen:</strong> Lampirkan dokumen pendukung</li>
                                            <li><strong>Generate RHAS:</strong> Sistem akan membuat laporan otomatis</li>
                                            <li><strong>Review Auditor:</strong> Auditor melakukan review dan validasi</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- RHAS System -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingRHAS">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseRHAS">
                                        <i class="material-icons me-2">assignment</i> RHAS (Risalah Hasil Audit Sementara)
                                    </button>
                                </h2>
                                <div id="collapseRHAS" class="accordion-collapse collapse" data-bs-parent="#manualAccordion">
                                    <div class="accordion-body">
                                        <p>RHAS adalah dokumen formal yang merangkum hasil evaluasi kearsipan berdasarkan instrumen standar ANRI.</p>
                                        
                                        <h6>📊 Komponen RHAS:</h6>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <ul class="small">
                                                    <li><strong>Header Dokumen:</strong> Identitas organisasi dan periode</li>
                                                    <li><strong>Ringkasan Eksekutif:</strong> Overview hasil evaluasi</li>
                                                    <li><strong>Detail Penilaian:</strong> Per aspek dan sub aspek</li>
                                                    <li><strong>Skor dan Kategori:</strong> Penilaian kuantitatif</li>
                                                </ul>
                                            </div>
                                            <div class="col-md-6">
                                                <ul class="small">
                                                    <li><strong>Rekomendasi:</strong> Saran perbaikan</li>
                                                    <li><strong>Tindak Lanjut:</strong> Action plan</li>
                                                    <li><strong>Timeline:</strong> Jadwal implementasi</li>
                                                    <li><strong>Signature Block:</strong> Tanda tangan digital</li>
                                                </ul>
                                            </div>
                                        </div>
                                        
                                        <h6 class="mt-3">⚙️ Fitur RHAS:</h6>
                                        <ul>
                                            <li><strong>Auto-Generate:</strong> Sistem membuat RHAS otomatis dari hasil evaluasi</li>
                                            <li><strong>Multi-Format Export:</strong> PDF, Word, Excel</li>
                                            <li><strong>Print Ready:</strong> Layout optimized untuk cetak</li>
                                            <li><strong>Version Control:</strong> Tracking perubahan dan approval</li>
                                            <li><strong>Audit Trail:</strong> Log semua modifikasi</li>
                                        </ul>

                                        <div class="alert alert-success p-2 mt-2">
                                            <small><i class="material-icons">check_circle</i> RHAS dapat di-generate setelah evaluasi mandiri selesai diisi minimal 80%</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Security & Administration -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingSecurity">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSecurity">
                                        <i class="material-icons me-2">security</i> Keamanan dan Administrasi
                                    </button>
                                </h2>
                                <div id="collapseSecurity" class="accordion-collapse collapse" data-bs-parent="#manualAccordion">
                                    <div class="accordion-body">
                                        <h6>🔒 Sistem Keamanan Enterprise:</h6>
                                        <ul class="small">
                                            <li><strong>Password Policy:</strong> bcrypt hashing dengan salt</li>
                                            <li><strong>Session Management:</strong> Auto-logout setelah 1 jam inaktif</li>
                                            <li><strong>Failed Login Protection:</strong> Lock setelah 3x gagal, 15 menit</li>
                                            <li><strong>IP Tracking:</strong> Log alamat IP dan user agent</li>
                                            <li><strong>CSRF Protection:</strong> Token validation untuk form</li>
                                            <li><strong>SQL Injection Prevention:</strong> Prepared statements</li>
                                            <li><strong>XSS Protection:</strong> Input sanitization</li>
                                        </ul>

                                        <h6 class="mt-3">📊 Activity Logging:</h6>
                                        <p class="small">Sistem mencatat semua aktivitas user dalam detail log (437+ records tersimpan):</p>
                                        <ul class="small">
                                            <li>Login/logout activities dengan timestamp</li>
                                            <li>Page access dan navigation tracking</li>
                                            <li>Data modification dengan before/after values</li>
                                            <li>File upload/download activities</li>
                                            <li>System configuration changes</li>
                                        </ul>

                                        <h6 class="mt-3">🔧 Master Data Administration:</h6>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <ul class="small">
                                                    <li><strong>Master OPD:</strong> 43 organisasi aktif</li>
                                                    <li><strong>Master User:</strong> 46 user dengan role assignment</li>
                                                    <li><strong>Master Tahun:</strong> Periode 2022-2025</li>
                                                </ul>
                                            </div>
                                            <div class="col-md-6">
                                                <ul class="small">
                                                    <li><strong>Master Instrumen:</strong> 460+ pertanyaan evaluasi</li>
                                                    <li><strong>Master Jadwal:</strong> 35 jadwal audit aktif</li>
                                                    <li><strong>Master Assignment:</strong> User-OPD mapping</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Technical Support -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingTech">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTech">
                                        <i class="material-icons me-2">build</i> Spesifikasi Teknis dan Troubleshooting
                                    </button>
                                </h2>
                                <div id="collapseTech" class="accordion-collapse collapse" data-bs-parent="#manualAccordion">
                                    <div class="accordion-body">
                                        <h6>⚡ Performance & Scalability:</h6>
                                        <ul class="small">
                                            <li><strong>Database:</strong> Fully normalized schema dengan 20+ tables</li>
                                            <li><strong>Query Optimization:</strong> Indexed queries untuk performa tinggi</li>
                                            <li><strong>Caching System:</strong> Database query caching</li>
                                            <li><strong>File Management:</strong> Organized upload system</li>
                                            <li><strong>Memory Usage:</strong> Optimized untuk production environment</li>
                                        </ul>

                                        <h6 class="mt-3">🔧 Common Troubleshooting:</h6>
                                        <div class="accordion" id="troubleshootAccordion">
                                            <div class="accordion-item">
                                                <h2 class="accordion-header">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#troubleLogin">
                                                        Login Issues
                                                    </button>
                                                </h2>
                                                <div id="troubleLogin" class="accordion-collapse collapse" data-bs-parent="#troubleshootAccordion">
                                                    <div class="accordion-body small">
                                                        <ul>
                                                            <li>Pastikan username/password benar (case-sensitive)</li>
                                                            <li>Clear browser cache dan cookies</li>
                                                            <li>Tunggu 15 menit jika akun ter-lock</li>
                                                            <li>Hubungi admin untuk reset password</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-item">
                                                <h2 class="accordion-header">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#troubleUpload">
                                                        File Upload Problems
                                                    </button>
                                                </h2>
                                                <div id="troubleUpload" class="accordion-collapse collapse" data-bs-parent="#troubleshootAccordion">
                                                    <div class="accordion-body small">
                                                        <ul>
                                                            <li>Maksimum file size: 5MB per file</li>
                                                            <li>Format supported: PDF, DOC, DOCX, JPG, PNG</li>
                                                            <li>Pastikan koneksi internet stabil</li>
                                                            <li>Retry upload jika gagal</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <h6 class="mt-3">📋 Browser Compatibility:</h6>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p class="small"><strong>Recommended:</strong></p>
                                                <ul class="small">
                                                    <li>Chrome 90+</li>
                                                    <li>Firefox 85+</li>
                                                    <li>Safari 14+</li>
                                                    <li>Edge 90+</li>
                                                </ul>
                                            </div>
                                            <div class="col-md-6">
                                                <p class="small"><strong>Features Required:</strong></p>
                                                <ul class="small">
                                                    <li>JavaScript enabled</li>
                                                    <li>Cookies enabled</li>
                                                    <li>Local storage support</li>
                                                    <li>CSS3 dan HTML5 support</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Contact Information -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="contact-card">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <h5><i class="material-icons" style="vertical-align: middle;">support_agent</i> Bantuan Teknis & Support</h5>
                                            <p class="mb-2">Tim Support SIMFONI siap membantu Anda 24/7 untuk semua kebutuhan teknis dan panduan penggunaan.</p>
                                            
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <p class="mb-1"><i class="material-icons" style="font-size: 1rem;">phone</i> <strong>Hotline:</strong> (0517) 21xxx</p>
                                                    <p class="mb-1"><i class="material-icons" style="font-size: 1rem;">email</i> <strong>Email:</strong> simfoni@hss.go.id</p>
                                                    <p class="mb-1"><i class="material-icons" style="font-size: 1rem;">web</i> <strong>Website:</strong> https://hss.go.id</p>
                                                </div>
                                                <div class="col-md-6">
                                                    <p class="mb-1"><i class="material-icons" style="font-size: 1rem;">location_on</i> <strong>Alamat:</strong></p>
                                                    <p class="mb-0 small">Diskominfo Kabupaten HSS<br>Jl. P. Antasari No.1 Kandangan<br>Kalimantan Selatan</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 text-md-end">
                                            <h6><i class="material-icons" style="vertical-align: middle;">schedule</i> Jam Operasional</h6>
                                            <p class="mb-1"><strong>Senin - Jumat:</strong><br>08:00 - 16:00 WITA</p>
                                            <p class="mb-0"><strong>Istirahat:</strong><br>12:00 - 13:00 WITA</p>
                                            <div class="mt-3">
                                                <span class="badge bg-light text-dark">Response Time: &lt; 2 jam</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-between align-items-center mt-4 p-3 bg-light rounded">
                            <a href="?page=" class="btn btn-outline-secondary">
                                <i class="material-icons">arrow_back</i> Kembali ke Bantuan
                            </a>
                            <div class="btn-group">
                                <a href="?page=nx7k3vua" class="btn btn-primary">
                                    <i class="material-icons">gavel</i> Lihat Peraturan
                                </a>
                                <button class="btn btn-success" onclick="window.print()">
                                    <i class="material-icons">print</i> Cetak Manual
                                </button>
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
