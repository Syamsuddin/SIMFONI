<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marquee Pengumuman Status - SIMFONI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">
                            <i class="material-icons align-middle me-2">check_circle</i>
                            Marquee Pengumuman - UPDATED
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-success">
                            <h5><i class="material-icons align-middle me-2">campaign</i>Marquee Integration Updated</h5>
                            <p class="mb-0">
                                Marquee di footer.php sudah berhasil diintegrasikan dengan tabel pengumuman yang baru.
                            </p>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-danger text-white">
                                        <h6 class="mb-0">❌ SEBELUM (Old Table)</h6>
                                    </div>
                                    <div class="card-body">
                                        <pre class="bg-light p-2 rounded"><code>SELECT content 
FROM announcements 
WHERE is_active = 1 
AND start_date <= NOW() 
AND (end_date IS NULL OR end_date >= NOW())
ORDER BY created_at DESC 
LIMIT 3</code></pre>
                                        <div class="alert alert-danger">
                                            <small>❌ Menggunakan tabel 'announcements' yang lama</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-success text-white">
                                        <h6 class="mb-0">✅ SESUDAH (New Table)</h6>
                                    </div>
                                    <div class="card-body">
                                        <pre class="bg-light p-2 rounded"><code>SELECT judul, konten 
FROM pengumuman 
WHERE status = 'aktif' 
AND tampil_marquee = 1
AND tanggal_mulai <= NOW() 
AND (tanggal_selesai IS NULL OR tanggal_selesai >= NOW())
ORDER BY prioritas DESC, created_at DESC 
LIMIT 3</code></pre>
                                        <div class="alert alert-success">
                                            <small>✅ Menggunakan tabel 'pengumuman' yang baru</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <h5>🔄 Query Improvements</h5>
                            <div class="table-responsive">
                                <table class="table table-sm table-striped">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Aspek</th>
                                            <th>Sebelum</th>
                                            <th>Sesudah</th>
                                            <th>Manfaat</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Tabel</td>
                                            <td><code>announcements</code></td>
                                            <td><code>pengumuman</code></td>
                                            <td>Konsistensi dengan sistem</td>
                                        </tr>
                                        <tr>
                                            <td>Field Data</td>
                                            <td><code>content</code></td>
                                            <td><code>judul, konten</code></td>
                                            <td>Data lebih lengkap & terstruktur</td>
                                        </tr>
                                        <tr>
                                            <td>Status Field</td>
                                            <td><code>is_active</code></td>
                                            <td><code>status = 'aktif'</code></td>
                                            <td>Status lebih jelas (draft/aktif/nonaktif)</td>
                                        </tr>
                                        <tr>
                                            <td>Marquee Control</td>
                                            <td>-</td>
                                            <td><code>tampil_marquee = 1</code></td>
                                            <td>Kontrol khusus tampil di marquee</td>
                                        </tr>
                                        <tr>
                                            <td>Prioritas</td>
                                            <td>-</td>
                                            <td><code>ORDER BY prioritas DESC</code></td>
                                            <td>Pengumuman penting muncul dulu</td>
                                        </tr>
                                        <tr>
                                            <td>Format Output</td>
                                            <td>Konten saja</td>
                                            <td>Judul: Konten</td>
                                            <td>Informasi lebih jelas & kontekstual</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="mt-4">
                            <h5>📋 Marquee Features</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="alert alert-info">
                                        <h6><i class="material-icons align-middle me-2">settings</i>Fitur Kontrol</h6>
                                        <ul class="mb-0">
                                            <li>✅ Toggle tampil/sembunyikan di marquee</li>
                                            <li>✅ Prioritas pengumuman</li>
                                            <li>✅ Status aktif/nonaktif</li>
                                            <li>✅ Periode tampil (start/end date)</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="alert alert-success">
                                        <h6><i class="material-icons align-middle me-2">format_list_bulleted</i>Format Display</h6>
                                        <ul class="mb-0">
                                            <li>✅ Format: "Judul: Konten"</li>
                                            <li>✅ Max 100 karakter + "..."</li>
                                            <li>✅ Multiple announcements dengan " • "</li>
                                            <li>✅ Fallback message jika kosong</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <h5>🎯 Testing & Verification</h5>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                                <a href="/test_marquee_pengumuman.php" class="btn btn-primary" target="_blank">
                                    <i class="material-icons align-middle me-1">science</i>
                                    Test Marquee Integration
                                </a>
                                <a href="/page/master/pengumuman.php" class="btn btn-success" target="_blank">
                                    <i class="material-icons align-middle me-1">campaign</i>
                                    Kelola Pengumuman
                                </a>
                                <a href="/" class="btn btn-info" target="_blank">
                                    <i class="material-icons align-middle me-1">home</i>
                                    Lihat Marquee Live
                                </a>
                            </div>
                        </div>

                        <div class="mt-4">
                            <div class="alert alert-warning">
                                <h6>📝 Cara Menampilkan Pengumuman di Marquee</h6>
                                <ol class="mb-0">
                                    <li>Buat pengumuman baru via menu <strong>Admin → Master → Pengumuman</strong></li>
                                    <li>Set <strong>Status = "Aktif"</strong></li>
                                    <li>Centang <strong>"Tampilkan di Marquee Footer"</strong></li>
                                    <li>Atur <strong>Tanggal Mulai</strong> (dan Selesai jika perlu)</li>
                                    <li>Set <strong>Prioritas</strong> untuk urutan tampil</li>
                                    <li>Simpan - akan muncul otomatis di marquee</li>
                                </ol>
                            </div>
                        </div>
                        
                        <div class="text-center">
                            <div class="alert alert-success">
                                <h5><i class="material-icons align-middle me-2">task_alt</i>Marquee Integration Complete</h5>
                                <p class="mb-0">Footer marquee sudah terintegrasi dengan sistem pengumuman yang baru!</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
