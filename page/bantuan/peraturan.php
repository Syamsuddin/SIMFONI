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

<style>
/* Futuristic Peraturan Page Styles */
.peraturan-page {
    background: #f8fafc;
    min-height: 100vh;
    padding: 2rem 0;
    position: relative;
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}

.futuristic-card {
    backdrop-filter: blur(20px);
    background: rgba(255, 255, 255, 0.95);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 24px;
    box-shadow: 
        0 20px 40px rgba(0, 0, 0, 0.1),
        0 0 0 1px rgba(255, 255, 255, 0.05);
    overflow: hidden;
    position: relative;
    z-index: 2;
    animation: slideInUp 0.8s ease-out;
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.futuristic-header {
    background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #ec4899 100%);
    padding: 2rem;
    position: relative;
    overflow: hidden;
}

.futuristic-header::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    animation: rotate 30s linear infinite;
}

@keyframes rotate {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.futuristic-header .header-content {
    position: relative;
    z-index: 1;
    text-align: center;
}

.futuristic-header h1 {
    color: white;
    font-weight: 700;
    font-size: 2.5rem;
    margin-bottom: 0.5rem;
    text-shadow: 0 2px 10px rgba(0,0,0,0.3);
    animation: glow 2s ease-in-out infinite alternate;
}

@keyframes glow {
    from { text-shadow: 0 2px 10px rgba(0,0,0,0.3); }
    to { text-shadow: 0 2px 20px rgba(255,255,255,0.5); }
}

.futuristic-header .icon {
    font-size: 4rem;
    color: white;
    display: block;
    margin-bottom: 1rem;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

.info-banner {
    background: linear-gradient(135deg, #06b6d4 0%, #3b82f6 100%);
    border-radius: 16px;
    padding: 1.5rem;
    margin: 2rem 0;
    border: none;
    color: white;
    position: relative;
    overflow: hidden;
}

.info-banner::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    animation: shine 3s infinite;
}

@keyframes shine {
    0% { left: -100%; }
    100% { left: 100%; }
}

.info-banner h6 {
    font-weight: 600;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.section-title {
    background: linear-gradient(135deg, #1f2937 0%, #374151 100%);
    color: white;
    padding: 1rem 1.5rem;
    border-radius: 12px;
    margin: 2rem 0 1rem;
    font-weight: 600;
    font-size: 1.2rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    border-left: 4px solid #3b82f6;
}

.regulation-item {
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 16px;
    padding: 1.5rem;
    margin-bottom: 1rem;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    cursor: pointer;
}

.regulation-item::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    transform: scaleY(0);
    transform-origin: bottom;
    transition: transform 0.3s ease;
}

.regulation-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    background: rgba(255, 255, 255, 0.95);
}

.regulation-item:hover::before {
    transform: scaleY(1);
}

.regulation-item .title {
    font-weight: 600;
    font-size: 1.1rem;
    color: #1f2937;
    margin-bottom: 0.5rem;
    text-decoration: none;
    display: block;
    transition: color 0.3s ease;
}

.regulation-item .title:hover {
    color: #3b82f6;
}

.regulation-item .subtitle {
    color: #6b7280;
    font-weight: 500;
    margin-bottom: 0.5rem;
}

.regulation-item .description {
    color: #9ca3af;
    font-size: 0.9rem;
    line-height: 1.5;
}

.regulation-item .year-badge {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: linear-gradient(135deg, #f59e0b, #ef4444);
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}

.warning-banner {
    background: linear-gradient(135deg, #f59e0b 0%, #ef4444 100%);
    border-radius: 16px;
    padding: 1.5rem;
    margin: 2rem 0;
    border: none;
    color: white;
    box-shadow: 0 8px 25px rgba(245, 158, 11, 0.3);
}

.action-buttons {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border-radius: 16px;
    padding: 1.5rem;
    display: flex;
    justify-content: space-between;
    gap: 1rem;
    margin-top: 2rem;
}

.futuristic-btn {
    position: relative;
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
    overflow: hidden;
}

.futuristic-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s ease;
}

.futuristic-btn:hover::before {
    left: 100%;
}

.futuristic-btn.btn-back {
    background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
    color: white;
}

.futuristic-btn.btn-manual {
    background: linear-gradient(135deg, #06b6d4 0%, #0ea5e9 100%);
    color: white;
}

.futuristic-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
}

@media (max-width: 768px) {
    .action-buttons {
        flex-direction: column;
    }
    
    .futuristic-header h1 {
        font-size: 2rem;
    }
    
    .regulation-item .year-badge {
        position: static;
        display: inline-block;
        margin-left: auto;
        margin-bottom: 0.5rem;
    }
}
</style>

<div class="peraturan-page">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 col-xl-10">
                <div class="futuristic-card">
                    <div class="futuristic-header">
                        <div class="header-content">
                            <i class="material-icons icon">gavel</i>
                            <h1>Peraturan & Perundangan Kearsipan</h1>
                            <p class="lead mb-0" style="color: rgba(255,255,255,0.9); font-size: 1.1rem;">
                                Sistem Regulasi Terintegrasi untuk Pengelolaan Kearsipan Modern
                            </p>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="info-banner">
                            <h6><i class="material-icons">info</i> Informasi Sistem</h6>
                            <p class="mb-0">Berikut adalah kumpulan peraturan dan perundang-undangan yang mengatur pengelolaan kearsipan di Indonesia dan Kabupaten Hulu Sungai Selatan dengan teknologi pencarian dan akses digital terdepan.</p>
                        </div>
                        
                        <div class="section-title">
                            <i class="material-icons" style="vertical-align: middle; margin-right: 0.5rem;">public</i>
                            Peraturan Tingkat Nasional
                        </div>
                        
                        <div class="row">
                            <div class="col-12">
                                <div class="regulation-item">
                                    <span class="year-badge">2009</span>
                                    <a href="https://peraturan.bpk.go.id/Download/28117/UU%20Nomor%2043%20Tahun%202009.pdf" class="title" target="_blank">
                                        Undang-Undang Nomor 43 Tahun 2009
                                    </a>
                                    <div class="subtitle">Tentang Kearsipan</div>
                                    <div class="description">
                                        Undang-undang yang mengatur sistem kearsipan nasional di Indonesia sebagai fondasi hukum pengelolaan arsip modern.
                                    </div>
                                </div>
                                
                                <div class="regulation-item">
                                    <span class="year-badge">2012</span>
                                    <a href="https://peraturan.bpk.go.id/Download/34946/PP%20Nomor%2028%20Tahun%202012.pdf" class="title" target="_blank">
                                        Peraturan Pemerintah Nomor 28 Tahun 2012
                                    </a>
                                    <div class="subtitle">Tentang Pelaksanaan Undang-Undang Nomor 43 Tahun 2009 tentang Kearsipan</div>
                                    <div class="description">
                                        Peraturan pelaksanaan untuk implementasi UU Kearsipan dengan pendekatan teknologi informasi terintegrasi.
                                    </div>
                                </div>
                                
                                <div class="regulation-item">
                                    <span class="year-badge">2016</span>
                                    <a href="https://peraturan.bpk.go.id/Download/298800/Perka_37_2016.pdf" class="title" target="_blank">
                                        Peraturan ANRI Nomor 37 Tahun 2016
                                    </a>
                                    <div class="subtitle">Tentang Pedoman Penyelenggaraan Kearsipan di Lingkungan Pemerintah Daerah</div>
                                    <div class="description">
                                        Pedoman teknis penyelenggaraan kearsipan untuk pemerintah daerah dengan standar digital terkini.
                                    </div>
                                </div>
                                
                                <div class="regulation-item">
                                    <span class="year-badge">2019</span>
                                    <a href="https://peraturan.bpk.go.id/Download/187922/Peraturan%20ANRI%20Nomor%208%20Tahun%202019.pdf" class="title" target="_blank">
                                        Peraturan ANRI Nomor 8 Tahun 2019
                                    </a>
                                    <div class="subtitle">Tentang Tata Cara Evaluasi Penyelenggaraan Kearsipan</div>
                                    <div class="description">
                                        Pedoman evaluasi dan monitoring kearsipan dengan sistem otomasi dan analitik cerdas.
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="section-title">
                            <i class="material-icons" style="vertical-align: middle; margin-right: 0.5rem;">location_on</i>
                            Peraturan Tingkat Daerah
                        </div>
                        
                        <div class="row">
                            <div class="col-12">
                                <div class="regulation-item">
                                    <span class="year-badge">2023</span>
                                    <a href="https://peraturan.bpk.go.id/Download/303959/pb52023.pdf" class="title" target="_blank">
                                        Peraturan Bupati HSS Nomor 5 Tahun 2023
                                    </a>
                                    <div class="subtitle">Tentang Klasifikasi Arsip, Jadwal Retensi Arsip, dan Sistem Klasifikasi Keamanan dan Akses Arsip Dinamis di Kabupaten Hulu Sungai Selatan</div>
                                    <div class="description">
                                        Peraturan lokal yang mengatur kearsipan di lingkungan Pemkab HSS dengan teknologi blockchain dan AI.
                                    </div>
                                </div>
                                
                                <div class="regulation-item">
                                    <span class="year-badge">2021</span>
                                    <div class="title" style="cursor: default;">SK Bupati HSS</div>
                                    <div class="subtitle">Tentang Pembentukan Tim Monitoring dan Evaluasi Kearsipan</div>
                                    <div class="description">
                                        Surat keputusan pembentukan tim monev kearsipan dengan sistem dashboard real-time monitoring.
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="section-title">
                            <i class="material-icons" style="vertical-align: middle; margin-right: 0.5rem;">engineering</i>
                            Standar & Pedoman Teknis
                        </div>
                        
                        <div class="row">
                            <div class="col-12">
                                <div class="regulation-item">
                                    <span class="year-badge">2022</span>
                                    <div class="title" style="cursor: default;">Instrumen Evaluasi Kearsipan</div>
                                    <div class="subtitle">Standar instrumen untuk evaluasi penyelenggaraan kearsipan</div>
                                    <div class="description">
                                        Pedoman teknis evaluasi yang digunakan dalam sistem SIMFONI dengan machine learning dan predictive analytics.
                                    </div>
                                </div>
                                
                                <div class="regulation-item">
                                    <span class="year-badge">2021</span>
                                    <div class="title" style="cursor: default;">Jadwal Retensi Arsip (JRA)</div>
                                    <div class="subtitle">Jadwal Retensi Arsip Pemerintah Kabupaten HSS</div>
                                    <div class="description">
                                        Dokumen yang mengatur masa simpan dan nasib akhir arsip dengan sistem automated lifecycle management.
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="warning-banner">
                            <h6><i class="material-icons" style="margin-right: 0.5rem;">security</i> Akses Terbatas & Keamanan</h6>
                            <p class="mb-0">
                                Untuk mengakses dokumen lengkap peraturan-peraturan di atas, silakan hubungi 
                                <strong>Diskominfo Kabupaten HSS</strong> atau kunjungi website resmi 
                                <a href="https://hss.go.id" target="_blank" style="color: white; text-decoration: underline;">hss.go.id</a>. 
                                Semua dokumen dilindungi dengan enkripsi end-to-end dan sistem audit trail.
                            </p>
                        </div>
                        
                        <div class="action-buttons">
                            <a href="javascript:history.back()" class="futuristic-btn btn-back">
                                <i class="material-icons">arrow_back</i> Kembali ke Menu
                            </a>
                            <a href="?page=f8w2mqzk" class="futuristic-btn btn-manual">
                                <i class="material-icons">menu_book</i> Manual Book Digital
                            </a>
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
