<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman File Structure Fixed - SIMFONI</title>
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
                            Pengumuman File Structure - CORRECTED
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-success">
                            <h5><i class="material-icons align-middle me-2">folder_open</i>File Structure Fixed</h5>
                            <p class="mb-0">
                                File pengumuman.php telah dipindahkan ke lokasi yang benar sesuai struktur SIMFONI:
                            </p>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-danger text-white">
                                        <h6 class="mb-0">❌ WRONG Location (Removed)</h6>
                                    </div>
                                    <div class="card-body">
                                        <p><code>/master/pengumuman.php</code></p>
                                        <div class="alert alert-danger">
                                            <small>❌ File removed from incorrect location</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-success text-white">
                                        <h6 class="mb-0">✅ CORRECT Location</h6>
                                    </div>
                                    <div class="card-body">
                                        <p><code>/page/master/pengumuman.php</code></p>
                                        <?php
                                        $correct_file = __DIR__ . '/page/master/pengumuman.php';
                                        if (file_exists($correct_file)) {
                                            $size = round(filesize($correct_file) / 1024, 1);
                                            $lines = count(file($correct_file));
                                            echo "<div class='alert alert-success'>";
                                            echo "<i class='material-icons align-middle me-2'>check</i>";
                                            echo "<strong>File Found</strong><br>";
                                            echo "<small>Size: {$size}KB | Lines: {$lines}</small>";
                                            echo "</div>";
                                        } else {
                                            echo "<div class='alert alert-danger'>File not found</div>";
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <h5>🔧 Changes Applied</h5>
                            <div class="table-responsive">
                                <table class="table table-sm table-striped">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Component</th>
                                            <th>Before</th>
                                            <th>After</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>File Location</td>
                                            <td><code>/master/pengumuman.php</code></td>
                                            <td><code>/page/master/pengumuman.php</code></td>
                                            <td><span class="badge bg-success">Fixed</span></td>
                                        </tr>
                                        <tr>
                                            <td>Require Paths</td>
                                            <td><code>__DIR__ . '/../lib/'</code></td>
                                            <td><code>__DIR__ . '/../../lib/'</code></td>
                                            <td><span class="badge bg-success">Fixed</span></td>
                                        </tr>
                                        <tr>
                                            <td>Redirect Paths</td>
                                            <td><code>../page/auth/login.php</code></td>
                                            <td><code>../../page/auth/login.php</code></td>
                                            <td><span class="badge bg-success">Fixed</span></td>
                                        </tr>
                                        <tr>
                                            <td>Database Menu URL</td>
                                            <td><code>master/pengumuman.php</code></td>
                                            <td><code>page/master/pengumuman.php</code></td>
                                            <td><span class="badge bg-warning">Needs Update</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="mt-4">
                            <h5>📋 SIMFONI Structure Compliance</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="alert alert-info">
                                        <h6><i class="material-icons align-middle me-2">folder_special</i>SIMFONI Directory Structure</h6>
                                        <ul class="mb-0">
                                            <li>✅ <code>/page/</code> - Main page directory</li>
                                            <li>✅ <code>/page/master/</code> - Master data pages</li>
                                            <li>✅ <code>/lib/</code> - Library files</li>
                                            <li>✅ <code>/db/</code> - Database files</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="alert alert-primary">
                                        <h6><i class="material-icons align-middle me-2">route</i>Routing & Access</h6>
                                        <ul class="mb-0">
                                            <li>✅ File: <code>/page/master/pengumuman.php</code></li>
                                            <li>⚠️ Menu URL: <code>page/master/pengumuman.php</code></li>
                                            <li>✅ Token: <code>a7b9c3d2e1</code></li>
                                            <li>✅ Access: Admin only (level_id = 1)</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <h5>🚀 Next Steps</h5>
                            <div class="alert alert-warning">
                                <h6>Database Update Required</h6>
                                <p class="mb-2">Run the following SQL to update menu URL:</p>
                                <div class="bg-light p-2 rounded">
                                    <code>
                                        UPDATE menus SET url = 'page/master/pengumuman.php' WHERE nama_menu = 'Pengumuman' AND token = 'a7b9c3d2e1';
                                    </code>
                                </div>
                                <p class="mt-2 mb-0">
                                    <strong>Migration file:</strong> <code>/db/migrations/fix_pengumuman_url.sql</code>
                                </p>
                            </div>
                        </div>
                        
                        <div class="text-center">
                            <div class="alert alert-success">
                                <h5><i class="material-icons align-middle me-2">task_alt</i>File Structure Corrected</h5>
                                <p class="mb-0">Pengumuman file is now in the correct SIMFONI location: <code>/page/master/pengumuman.php</code></p>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <a href="/page/master/pengumuman.php" class="btn btn-primary" target="_blank">
                                    <i class="material-icons align-middle me-1">open_in_new</i>
                                    Test Pengumuman Page
                                </a>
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
