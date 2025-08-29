<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Login Button Size - SIMFONI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">
                    <i class="bi bi-ui-radios me-2"></i>
                    Test Login Button Size Reduction
                </h4>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <h5><i class="bi bi-info-circle me-2"></i>Button Size Update</h5>
                    <p class="mb-0">Ukuran tombol "Masuk Sistem" diperkecil untuk tampilan yang lebih proporsional.</p>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-danger text-white">
                                <h6 class="mb-0">❌ SEBELUM (Large)</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <strong>Properties:</strong>
                                    <ul class="small">
                                        <li>padding: <code>1rem</code></li>
                                        <li>font-size: <code>1.1rem</code></li>
                                        <li>border-radius: <code>16px</code></li>
                                        <li>box-shadow: <code>0 8px 25px</code></li>
                                    </ul>
                                </div>
                                <button class="btn" style="
                                    width: 100%;
                                    padding: 1rem;
                                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                                    border: none;
                                    border-radius: 16px;
                                    color: white;
                                    font-size: 1.1rem;
                                    font-weight: 600;
                                    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
                                ">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>
                                    Masuk Sistem (Old Size)
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-success text-white">
                                <h6 class="mb-0">✅ SESUDAH (Smaller)</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <strong>Properties:</strong>
                                    <ul class="small">
                                        <li>padding: <code>0.75rem</code> (-25%)</li>
                                        <li>font-size: <code>1rem</code> (-9%)</li>
                                        <li>border-radius: <code>12px</code> (-25%)</li>
                                        <li>box-shadow: <code>0 6px 20px</code> (-20%)</li>
                                    </ul>
                                </div>
                                <button class="btn" style="
                                    width: 100%;
                                    padding: 0.75rem;
                                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                                    border: none;
                                    border-radius: 12px;
                                    color: white;
                                    font-size: 1rem;
                                    font-weight: 600;
                                    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.3);
                                ">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>
                                    Masuk Sistem (New Size)
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <h5>📏 Size Comparison</h5>
                    <div class="table-responsive">
                        <table class="table table-sm table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>Property</th>
                                    <th>Before</th>
                                    <th>After</th>
                                    <th>Change</th>
                                    <th>Impact</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>padding</code></td>
                                    <td><code>1rem</code></td>
                                    <td><code>0.75rem</code></td>
                                    <td><span class="badge bg-success">-25%</span></td>
                                    <td>Tinggi tombol lebih kecil</td>
                                </tr>
                                <tr>
                                    <td><code>font-size</code></td>
                                    <td><code>1.1rem</code></td>
                                    <td><code>1rem</code></td>
                                    <td><span class="badge bg-success">-9%</span></td>
                                    <td>Teks lebih proporsional</td>
                                </tr>
                                <tr>
                                    <td><code>border-radius</code></td>
                                    <td><code>16px</code></td>
                                    <td><code>12px</code></td>
                                    <td><span class="badge bg-info">-25%</span></td>
                                    <td>Sudut lebih moderat</td>
                                </tr>
                                <tr>
                                    <td><code>box-shadow</code></td>
                                    <td><code>0 8px 25px</code></td>
                                    <td><code>0 6px 20px</code></td>
                                    <td><span class="badge bg-info">-20%</span></td>
                                    <td>Bayangan lebih halus</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-4">
                    <h5>🎨 Visual Form Preview</h5>
                    <div class="row">
                        <div class="col-md-8 mx-auto">
                            <div class="card">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">Form Login - New Button Size</h6>
                                </div>
                                <div class="card-body">
                                    <form>
                                        <div class="mb-3">
                                            <label class="form-label small">Username:</label>
                                            <input type="text" class="form-control form-control-sm" placeholder="Masukkan username">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small">Password:</label>
                                            <input type="password" class="form-control form-control-sm" placeholder="Masukkan password">
                                        </div>
                                        <div class="mb-3">
                                            <div class="form-check form-check-sm">
                                                <input class="form-check-input" type="checkbox" id="remember">
                                                <label class="form-check-label small" for="remember">
                                                    Ingat Saya
                                                </label>
                                            </div>
                                        </div>
                                        <button type="button" class="btn" style="
                                            width: 100%;
                                            padding: 0.75rem;
                                            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                                            border: none;
                                            border-radius: 12px;
                                            color: white;
                                            font-size: 1rem;
                                            font-weight: 600;
                                            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.3);
                                            transition: all 0.3s ease;
                                        " onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                                            <i class="bi bi-box-arrow-in-right me-2"></i>
                                            Masuk Sistem
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <h5>💡 Benefits</h5>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="alert alert-success">
                                <h6><i class="bi bi-eye me-2"></i>Visual</h6>
                                <ul class="mb-0 small">
                                    <li>Lebih proporsional</li>
                                    <li>Tidak terlalu dominan</li>
                                    <li>Konsisten dengan form</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="alert alert-info">
                                <h6><i class="bi bi-phone me-2"></i>Mobile</h6>
                                <ul class="mb-0 small">
                                    <li>Menghemat ruang layar</li>
                                    <li>Lebih mudah di-tap</li>
                                    <li>Form lebih kompak</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="alert alert-primary">
                                <h6><i class="bi bi-speedometer me-2"></i>UX</h6>
                                <ul class="mb-0 small">
                                    <li>Loading lebih cepat</li>
                                    <li>Fokus pada konten</li>
                                    <li>Pengalaman lebih baik</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="text-center">
                    <div class="alert alert-success">
                        <h5><i class="bi bi-check-circle me-2"></i>Button Size Updated</h5>
                        <p class="mb-0">Tombol "Masuk Sistem" sekarang lebih kecil dan proporsional dengan form login.</p>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                        <a href="/page/auth/login.php" class="btn btn-primary">
                            <i class="bi bi-box-arrow-in-right me-1"></i>
                            Test Live Login Form
                        </a>
                        <button class="btn btn-secondary" onclick="location.reload()">
                            <i class="bi bi-arrow-clockwise me-1"></i>
                            Refresh Test
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
