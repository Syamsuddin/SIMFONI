<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Marquee Spacing Reduction - SIMFONI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">
                    <i class="material-icons align-middle me-2">height</i>
                    Test Marquee Spacing Reduction
                </h4>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <h5><i class="bi bi-arrows-vertical me-2"></i>Marquee Spacing Update</h5>
                    <p class="mb-0">Mengurangi margin/padding pada marquee agar teks lebih rapat dengan baris marquee (atas dan bawah).</p>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-danger text-white">
                                <h6 class="mb-0">❌ SEBELUM (Loose Spacing)</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <strong>Properties:</strong>
                                    <ul class="small">
                                        <li>Container padding: <code>1px</code></li>
                                        <li>Wrapper padding: <code>3px 12px</code></li>
                                        <li>Min-height: <code>17px</code></li>
                                        <li>Line-height: <code>1.2</code></li>
                                    </ul>
                                </div>
                                
                                <!-- Old marquee simulation -->
                                <div style="
                                    background: #fff9c4;
                                    border-radius: 4px;
                                    padding: 1px;
                                    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
                                    overflow: hidden;
                                    position: relative;
                                    margin: 0;
                                ">
                                    <div style="
                                        background: #fef3cdff;
                                        border-radius: 3px;
                                        padding: 3px 12px;
                                        overflow: hidden;
                                        white-space: nowrap;
                                        position: relative;
                                        min-height: 17px;
                                    ">
                                        <div style="
                                            display: inline-flex;
                                            align-items: center;
                                            color: #1a1a1a;
                                            font-weight: 400;
                                            font-size: 13px;
                                            gap: 6px;
                                            line-height: 1.2;
                                        ">
                                            <i class="material-icons" style="font-size: 14px; color: #333333;">campaign</i>
                                            <span>Selamat datang di SIMFONI - Old Spacing</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-success text-white">
                                <h6 class="mb-0">✅ SESUDAH (Tight Spacing)</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <strong>Properties:</strong>
                                    <ul class="small">
                                        <li>Container padding: <code>0px</code> (-100%)</li>
                                        <li>Wrapper padding: <code>2px 12px</code> (-33%)</li>
                                        <li>Min-height: <code>15px</code> (-12%)</li>
                                        <li>Line-height: <code>1.1</code> (-8%)</li>
                                    </ul>
                                </div>
                                
                                <!-- New marquee simulation -->
                                <div style="
                                    background: #fff9c4;
                                    border-radius: 4px;
                                    padding: 0px;
                                    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
                                    overflow: hidden;
                                    position: relative;
                                    margin: 0;
                                ">
                                    <div style="
                                        background: #fef3cdff;
                                        border-radius: 3px;
                                        padding: 2px 12px;
                                        overflow: hidden;
                                        white-space: nowrap;
                                        position: relative;
                                        min-height: 15px;
                                    ">
                                        <div style="
                                            display: inline-flex;
                                            align-items: center;
                                            color: #1a1a1a;
                                            font-weight: 400;
                                            font-size: 13px;
                                            gap: 6px;
                                            line-height: 1.1;
                                        ">
                                            <i class="material-icons" style="font-size: 14px; color: #333333;">campaign</i>
                                            <span>Selamat datang di SIMFONI - New Spacing</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <h5>📏 Spacing Comparison</h5>
                    <div class="table-responsive">
                        <table class="table table-sm table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>Element</th>
                                    <th>Property</th>
                                    <th>Before</th>
                                    <th>After</th>
                                    <th>Change</th>
                                    <th>Impact</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="table-warning">
                                    <td rowspan="1">Container</td>
                                    <td><code>padding</code></td>
                                    <td><code>1px</code></td>
                                    <td><code>0px</code></td>
                                    <td><span class="badge bg-success">-100%</span></td>
                                    <td>Eliminasi ruang luar</td>
                                </tr>
                                <tr class="table-info">
                                    <td rowspan="2">Wrapper</td>
                                    <td><code>padding</code></td>
                                    <td><code>3px 12px</code></td>
                                    <td><code>2px 12px</code></td>
                                    <td><span class="badge bg-success">-33%</span></td>
                                    <td>Kurangi ruang vertikal</td>
                                </tr>
                                <tr class="table-info">
                                    <td><code>min-height</code></td>
                                    <td><code>17px</code></td>
                                    <td><code>15px</code></td>
                                    <td><span class="badge bg-success">-12%</span></td>
                                    <td>Tinggi minimum lebih kecil</td>
                                </tr>
                                <tr class="table-success">
                                    <td>Content</td>
                                    <td><code>line-height</code></td>
                                    <td><code>1.2</code></td>
                                    <td><code>1.1</code></td>
                                    <td><span class="badge bg-success">-8%</span></td>
                                    <td>Jarak antar baris lebih rapat</td>
                                </tr>
                                <tr class="table-secondary">
                                    <td>Mobile Wrapper</td>
                                    <td><code>padding & min-height</code></td>
                                    <td><code>2px 10px, 18px</code></td>
                                    <td><code>1px 10px, 14px</code></td>
                                    <td><span class="badge bg-info">-50%, -22%</span></td>
                                    <td>Mobile lebih kompak</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-4">
                    <h5>🎨 Visual Height Comparison</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Before - Loose (≈19px total height)</h6>
                            <div class="bg-light p-2 rounded mb-2">
                                <div style="
                                    background: #fff9c4;
                                    padding: 1px;
                                    border-radius: 4px;
                                ">
                                    <div style="
                                        background: #fef3cdff;
                                        padding: 3px 12px;
                                        min-height: 17px;
                                        border-radius: 3px;
                                        display: flex;
                                        align-items: center;
                                    ">
                                        <span style="font-size: 13px; line-height: 1.2;">📢 Old Spacing</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6>After - Tight (≈15px total height)</h6>
                            <div class="bg-light p-2 rounded mb-2">
                                <div style="
                                    background: #fff9c4;
                                    padding: 0px;
                                    border-radius: 4px;
                                ">
                                    <div style="
                                        background: #fef3cdff;
                                        padding: 2px 12px;
                                        min-height: 15px;
                                        border-radius: 3px;
                                        display: flex;
                                        align-items: center;
                                    ">
                                        <span style="font-size: 13px; line-height: 1.1;">📢 New Spacing</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <h5>📱 Responsive Changes</h5>
                    <div class="alert alert-info">
                        <h6>Mobile (≤768px):</h6>
                        <ul class="mb-0">
                            <li><strong>Wrapper padding</strong>: <code>2px 10px</code> → <code>1px 10px</code> (50% reduction)</li>
                            <li><strong>Min-height</strong>: <code>18px</code> → <code>14px</code> (22% reduction)</li>
                            <li><strong>Font-size</strong>: <code>12px</code> (unchanged)</li>
                        </ul>
                    </div>
                </div>

                <div class="mt-4">
                    <h5>💡 Benefits</h5>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="alert alert-success">
                                <h6><i class="bi bi-arrows-vertical me-2"></i>Space Efficiency</h6>
                                <ul class="mb-0 small">
                                    <li>~4px tinggi berkurang</li>
                                    <li>Layout lebih kompak</li>
                                    <li>Footer tidak mengganggu</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="alert alert-info">
                                <h6><i class="bi bi-eye me-2"></i>Visual Appeal</h6>
                                <ul class="mb-0 small">
                                    <li>Teks lebih rapat</li>
                                    <li>Terlihat lebih terintegrasi</li>
                                    <li>Proporsi lebih baik</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="alert alert-primary">
                                <h6><i class="bi bi-phone me-2"></i>Mobile UX</h6>
                                <ul class="mb-0 small">
                                    <li>Lebih hemat ruang layar</li>
                                    <li>Scrolling lebih sedikit</li>
                                    <li>Konten utama lebih fokus</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="text-center">
                    <div class="alert alert-success">
                        <h5><i class="bi bi-check-circle me-2"></i>Marquee Spacing Reduced</h5>
                        <p class="mb-0">Marquee sekarang lebih rapat dan efisien dalam penggunaan ruang vertikal.</p>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                        <a href="/" class="btn btn-primary">
                            <i class="material-icons align-middle me-1" style="font-size: 16px;">home</i>
                            Test Live Marquee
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
