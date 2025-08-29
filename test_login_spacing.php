<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Login Form Spacing - SIMFONI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">
                    <i class="bi bi-ui-radios me-2"></i>
                    Test Login Form Spacing Update
                </h4>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <h5><i class="bi bi-info-circle me-2"></i>Login Form Spacing Improvements</h5>
                    <p class="mb-0">Jarak antar elemen form login telah diperkecil untuk tampilan yang lebih kompak dan rapi.</p>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-danger text-white">
                                <h6 class="mb-0">❌ SEBELUM (Loose Spacing)</h6>
                            </div>
                            <div class="card-body">
                                <h6>CSS Values:</h6>
                                <ul class="mb-2">
                                    <li><code>.form-group</code>: margin-bottom: <del>1rem</del></li>
                                    <li><code>.form-label</code>: margin-bottom: <del>0.5rem</del></li>
                                    <li><code>.form-input</code>: padding: <del>0.8rem 1rem</del></li>
                                    <li><code>.form-check-group</code>: margin: <del>1.5rem 0</del></li>
                                    <li><code>.login-header</code>: padding: <del>1.5rem 2rem 1rem</del></li>
                                </ul>
                                <div class="alert alert-warning">
                                    <small>Terlalu banyak ruang kosong, form terlihat stretched</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-success text-white">
                                <h6 class="mb-0">✅ SESUDAH (Compact Spacing)</h6>
                            </div>
                            <div class="card-body">
                                <h6>CSS Values:</h6>
                                <ul class="mb-2">
                                    <li><code>.form-group</code>: margin-bottom: <strong>0.75rem</strong></li>
                                    <li><code>.form-label</code>: margin-bottom: <strong>0.3rem</strong></li>
                                    <li><code>.form-input</code>: padding: <strong>0.7rem 1rem</strong></li>
                                    <li><code>.form-check-group</code>: margin: <strong>1rem 0</strong></li>
                                    <li><code>.login-header</code>: padding: <strong>1rem 2rem 0.5rem</strong></li>
                                </ul>
                                <div class="alert alert-success">
                                    <small>Spacing optimal, form lebih kompak dan professional</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <h5>📏 Spacing Reduction Summary</h5>
                    <div class="table-responsive">
                        <table class="table table-sm table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>Element</th>
                                    <th>Property</th>
                                    <th>Before</th>
                                    <th>After</th>
                                    <th>Reduction</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>.form-group</code></td>
                                    <td>margin-bottom</td>
                                    <td>1rem (16px)</td>
                                    <td>0.75rem (12px)</td>
                                    <td><span class="badge bg-success">-4px</span></td>
                                </tr>
                                <tr>
                                    <td><code>.form-label</code></td>
                                    <td>margin-bottom</td>
                                    <td>0.5rem (8px)</td>
                                    <td>0.3rem (4.8px)</td>
                                    <td><span class="badge bg-success">-3.2px</span></td>
                                </tr>
                                <tr>
                                    <td><code>.form-input</code></td>
                                    <td>padding (vertical)</td>
                                    <td>0.8rem (12.8px)</td>
                                    <td>0.7rem (11.2px)</td>
                                    <td><span class="badge bg-success">-3.2px</span></td>
                                </tr>
                                <tr>
                                    <td><code>.form-check-group</code></td>
                                    <td>margin (vertical)</td>
                                    <td>1.5rem (24px)</td>
                                    <td>1rem (16px)</td>
                                    <td><span class="badge bg-success">-8px</span></td>
                                </tr>
                                <tr>
                                    <td><code>.login-header</code></td>
                                    <td>padding</td>
                                    <td>1.5rem 2rem 1rem</td>
                                    <td>1rem 2rem 0.5rem</td>
                                    <td><span class="badge bg-success">-16px</span></td>
                                </tr>
                                <tr>
                                    <td><code>.login-body</code></td>
                                    <td>padding-bottom</td>
                                    <td>1.5rem (24px)</td>
                                    <td>1rem (16px)</td>
                                    <td><span class="badge bg-success">-8px</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-4">
                    <h5>🎨 Visual Impact</h5>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="alert alert-info">
                                <h6>Form Height</h6>
                                <p class="mb-0">Reduced by approximately <strong>40-50px</strong></p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="alert alert-success">
                                <h6>User Experience</h6>
                                <p class="mb-0">More <strong>compact</strong> and <strong>professional</strong> appearance</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="alert alert-primary">
                                <h6>Mobile Friendly</h6>
                                <p class="mb-0">Better fit on <strong>smaller screens</strong></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <h5>📱 Responsive Benefits</h5>
                    <div class="alert alert-secondary">
                        <h6>Mobile & Tablet Improvements:</h6>
                        <ul class="mb-0">
                            <li>✅ Form fits better on smaller screens</li>
                            <li>✅ Less scrolling required</li>
                            <li>✅ More content visible above fold</li>
                            <li>✅ Better touch target spacing maintained</li>
                        </ul>
                    </div>
                </div>

                <div class="mt-4">
                    <h5>💻 Code Changes Applied</h5>
                    <div class="bg-light p-3 rounded">
                        <h6>CSS Updates in login.php:</h6>
                        <pre><code>/* Form Group Spacing */
.form-group {
    margin-bottom: 0.75rem; /* ← Reduced from 1rem */
}

/* Label Spacing */
.form-label {
    margin-bottom: 0.3rem; /* ← Reduced from 0.5rem */
}

/* Input Field Padding */
.form-input {
    padding: 0.7rem 1rem; /* ← Reduced from 0.8rem 1rem */
}

/* Checkbox Group */
.form-check-group {
    margin: 1rem 0; /* ← Reduced from 1.5rem 0 */
}

/* Header & Body */
.login-header {
    padding: 1rem 2rem 0.5rem; /* ← Reduced from 1.5rem 2rem 1rem */
}
.login-body {
    padding: 0 2rem 1rem; /* ← Reduced from 0 2rem 1.5rem */
}</code></pre>
                    </div>
                </div>
                
                <div class="text-center">
                    <div class="alert alert-success">
                        <h5><i class="bi bi-check-circle me-2"></i>Login Form Updated</h5>
                        <p class="mb-0">Form login sekarang memiliki spacing yang lebih rapat dan kompak.</p>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                        <a href="/page/auth/login.php" class="btn btn-primary">
                            <i class="bi bi-box-arrow-in-right me-1"></i>
                            Test Login Form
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
