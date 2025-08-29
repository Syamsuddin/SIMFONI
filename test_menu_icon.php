<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Menu Pengumuman Icon - SIMFONI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">
                    <i class="bi bi-megaphone me-2"></i>
                    Test Menu Pengumuman Icon
                </h4>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <h5><i class="bi bi-info-circle me-2"></i>Icon System Information</h5>
                    <p class="mb-0">SIMFONI menggunakan <strong>Bootstrap Icons</strong> untuk sistem menu, bukan Material Icons.</p>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-danger text-white">
                                <h6 class="mb-0">❌ WRONG (Material Icons)</h6>
                            </div>
                            <div class="card-body">
                                <p><strong>Code:</strong> <code>'campaign'</code></p>
                                <p><strong>Renders as:</strong></p>
                                <div class="bg-light p-2 rounded mb-2">
                                    <code>&lt;i class="bi bi-campaign"&gt;&lt;/i&gt;</code>
                                </div>
                                <p><strong>Result:</strong> <i class="bi bi-campaign"></i> (Broken - doesn't exist in Bootstrap Icons)</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-success text-white">
                                <h6 class="mb-0">✅ CORRECT (Bootstrap Icons)</h6>
                            </div>
                            <div class="card-body">
                                <p><strong>Code:</strong> <code>'megaphone'</code></p>
                                <p><strong>Renders as:</strong></p>
                                <div class="bg-light p-2 rounded mb-2">
                                    <code>&lt;i class="bi bi-megaphone"&gt;&lt;/i&gt;</code>
                                </div>
                                <p><strong>Result:</strong> <i class="bi bi-megaphone"></i> Pengumuman</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <h5>📋 Bootstrap Icons Options for Announcements</h5>
                    <div class="table-responsive">
                        <table class="table table-sm table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>Icon Code</th>
                                    <th>Visual</th>
                                    <th>Menu Preview</th>
                                    <th>Description</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="table-success">
                                    <td><code>megaphone</code></td>
                                    <td><i class="bi bi-megaphone fs-4"></i></td>
                                    <td><i class="bi bi-megaphone me-2"></i>Pengumuman</td>
                                    <td>Speaker/Announcement (Recommended)</td>
                                </tr>
                                <tr>
                                    <td><code>broadcast</code></td>
                                    <td><i class="bi bi-broadcast fs-4"></i></td>
                                    <td><i class="bi bi-broadcast me-2"></i>Pengumuman</td>
                                    <td>Broadcasting symbol</td>
                                </tr>
                                <tr>
                                    <td><code>chat-left-text</code></td>
                                    <td><i class="bi bi-chat-left-text fs-4"></i></td>
                                    <td><i class="bi bi-chat-left-text me-2"></i>Pengumuman</td>
                                    <td>Message/Text bubble</td>
                                </tr>
                                <tr>
                                    <td><code>info-circle</code></td>
                                    <td><i class="bi bi-info-circle fs-4"></i></td>
                                    <td><i class="bi bi-info-circle me-2"></i>Pengumuman</td>
                                    <td>Information circle</td>
                                </tr>
                                <tr>
                                    <td><code>bell</code></td>
                                    <td><i class="bi bi-bell fs-4"></i></td>
                                    <td><i class="bi bi-bell me-2"></i>Pengumuman</td>
                                    <td>Notification bell</td>
                                </tr>
                                <tr>
                                    <td><code>volume-up</code></td>
                                    <td><i class="bi bi-volume-up fs-4"></i></td>
                                    <td><i class="bi bi-volume-up me-2"></i>Pengumuman</td>
                                    <td>Audio/Sound</td>
                                </tr>
                                <tr>
                                    <td><code>newspaper</code></td>
                                    <td><i class="bi bi-newspaper fs-4"></i></td>
                                    <td><i class="bi bi-newspaper me-2"></i>Pengumuman</td>
                                    <td>News/Publication</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-4">
                    <h5>🔧 SQL Fixes Applied</h5>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="alert alert-success">
                                <h6>✅ Migration Files Updated</h6>
                                <ul class="mb-2">
                                    <li><code>/db/migrations/add_menu_pengumuman.sql</code> - Icon changed from 'campaign' to 'megaphone'</li>
                                    <li><code>/db/migrations/fix_pengumuman_icon.sql</code> - New migration to fix existing data</li>
                                </ul>
                                
                                <div class="bg-light p-3 rounded mt-2">
                                    <h6>SQL Command to Fix Database:</h6>
                                    <pre><code>UPDATE menus 
SET icon = 'megaphone'
WHERE label = 'Pengumuman' 
AND token = 'a7b9c3d2e1';</code></pre>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <h5>📖 How SIMFONI Menu Icons Work</h5>
                    <div class="alert alert-info">
                        <p><strong>In lib/lib.php (line ~224):</strong></p>
                        <pre class="bg-dark text-light p-2 rounded"><code>$icon = $menu['icon'] ? '&lt;i class="bi bi-' . htmlspecialchars($menu['icon']) . ' me-2"&gt;&lt;/i&gt;' : '';</code></pre>
                        <p class="mt-2 mb-0">
                            The system automatically prepends <code>bi bi-</code> to the icon value from database, 
                            so storing <code>'megaphone'</code> becomes <code>'bi bi-megaphone'</code> in HTML.
                        </p>
                    </div>
                </div>
                
                <div class="text-center">
                    <div class="alert alert-success">
                        <h5><i class="bi bi-check-circle me-2"></i>Icon Fixed</h5>
                        <p class="mb-0">Menu Pengumuman now uses proper Bootstrap icon: <code>megaphone</code></p>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                        <a href="/page/master/pengumuman.php" class="btn btn-primary">
                            <i class="bi bi-megaphone me-1"></i>
                            Test Pengumuman Menu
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
