<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test User Display Name Truncation - SIMFONI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">
                    <i class="bi bi-person-badge me-2"></i>
                    Test User Display Name Truncation
                </h4>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <h5><i class="bi bi-info-circle me-2"></i>User Display Name Update</h5>
                    <p class="mb-0">Nama user di navbar sekarang dipotong maksimal 24 karakter untuk tampilan yang lebih rapi.</p>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-danger text-white">
                                <h6 class="mb-0">❌ SEBELUM (No Limit)</h6>
                            </div>
                            <div class="card-body">
                                <div class="bg-light p-2 rounded mb-2">
                                    <code>User: <?= htmlspecialchars($user_context['nama_lengkap'] ?? 'Unknown') ?></code>
                                </div>
                                <p><strong>Masalah:</strong></p>
                                <ul class="mb-0">
                                    <li>Nama panjang memakan ruang navbar</li>
                                    <li>Layout tidak konsisten</li>
                                    <li>Tidak responsive</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-success text-white">
                                <h6 class="mb-0">✅ SESUDAH (24 char limit)</h6>
                            </div>
                            <div class="card-body">
                                <div class="bg-light p-2 rounded mb-2">
                                    <code>User: <?= htmlspecialchars($nama_display) ?></code>
                                </div>
                                <p><strong>Solusi:</strong></p>
                                <ul class="mb-0">
                                    <li>Maksimal 24 karakter + "..."</li>
                                    <li>Layout navbar konsisten</li>
                                    <li>Responsive friendly</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <h5>📋 Test Cases</h5>
                    <div class="table-responsive">
                        <table class="table table-sm table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>Original Name</th>
                                    <th>Length</th>
                                    <th>Display Result</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $testNames = [
                                    "John Doe",
                                    "Muhammad Abdullah Rahman",
                                    "Siti Nurhaliza Binti Ahmad",
                                    "Dr. Prof. Ir. H. Ahmad Dahlan Wijayakusuma, M.Sc., Ph.D.",
                                    "Raden Mas Adipati Ario Danurejo",
                                    "Unknown"
                                ];
                                
                                foreach ($testNames as $name) {
                                    $length = strlen($name);
                                    $display = strlen($name) > 24 ? substr($name, 0, 24) . '...' : $name;
                                    $status = $length > 24 ? 'Truncated' : 'Original';
                                    $badgeClass = $length > 24 ? 'bg-warning' : 'bg-success';
                                    
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($name) . "</td>";
                                    echo "<td>{$length} chars</td>";
                                    echo "<td><code>" . htmlspecialchars($display) . "</code></td>";
                                    echo "<td><span class='badge {$badgeClass}'>{$status}</span></td>";
                                    echo "</tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-4">
                    <h5>🎨 Visual Preview</h5>
                    <div class="alert alert-secondary">
                        <h6>Navbar Simulation</h6>
                        <?php foreach ($testNames as $name): ?>
                            <?php 
                            $display = strlen($name) > 24 ? substr($name, 0, 24) . '...' : $name;
                            ?>
                            <div class="bg-dark text-white p-2 rounded mb-2">
                                <span class="navbar-text" style="font-size: 0.97rem;">
                                    <i class="bi bi-person-circle me-1"></i>User: <?= htmlspecialchars($display) ?> | 
                                    <i class="bi bi-clock me-1"></i>Session: 29:45 | 
                                    18/08/2025 14:30:15
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="mt-4">
                    <h5>💻 Code Implementation</h5>
                    <div class="bg-light p-3 rounded">
                        <h6>PHP Code Added:</h6>
                        <pre><code><?php echo htmlspecialchars('<?php 
$user_context = $auth->getCurrentUserContext(); 
$nama_lengkap = $user_context[\'nama_lengkap\'] ?? \'Unknown\';
$nama_display = strlen($nama_lengkap) > 24 ? substr($nama_lengkap, 0, 24) . \'...\' : $nama_lengkap;
?>
<i class="bi bi-person-circle me-1"></i>User: <?= htmlspecialchars($nama_display) ?>'); ?></code></pre>
                    </div>
                </div>

                <div class="mt-4">
                    <h5>📏 Character Limit Options</h5>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="alert alert-info">
                                <h6>20 Characters</h6>
                                <p class="mb-0">Very compact, good for mobile</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="alert alert-success">
                                <h6>24 Characters</h6>
                                <p class="mb-0"><strong>Recommended</strong> - Balance of space & readability</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="alert alert-warning">
                                <h6>30 Characters</h6>
                                <p class="mb-0">More readable but takes more space</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="text-center">
                    <div class="alert alert-success">
                        <h5><i class="bi bi-check-circle me-2"></i>User Display Updated</h5>
                        <p class="mb-0">Nama user di navbar sekarang dibatasi maksimal 24 karakter untuk tampilan yang lebih konsisten.</p>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                        <a href="/" class="btn btn-primary">
                            <i class="bi bi-house me-1"></i>
                            Test Live Navbar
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
