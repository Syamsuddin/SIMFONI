<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Master Pengumuman - SIMFONI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">
                            <i class="material-icons align-middle me-2">campaign</i>
                            Test Master Pengumuman SIMFONI
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h5>📂 File Status</h5>
                                <div class="list-group">
                                    <?php
                                    $files_to_check = [
                                        '/master/pengumuman.php' => 'Master Pengumuman (New)',
                                        '/page/master/pengumuman.php' => 'Page Pengumuman (Old)',
                                        '/lib/config.php' => 'Config Library',
                                        '/lib/role_auth.php' => 'Role Auth Library'
                                    ];
                                    
                                    foreach ($files_to_check as $file => $description) {
                                        $full_path = __DIR__ . $file;
                                        if (file_exists($full_path)) {
                                            $size = round(filesize($full_path) / 1024, 1);
                                            echo "<div class='list-group-item list-group-item-success'>";
                                            echo "<i class='material-icons align-middle me-2'>check_circle</i>";
                                            echo "<strong>{$description}</strong><br>";
                                            echo "<small class='text-muted'>{$file} ({$size}KB)</small>";
                                            echo "</div>";
                                        } else {
                                            echo "<div class='list-group-item list-group-item-danger'>";
                                            echo "<i class='material-icons align-middle me-2'>cancel</i>";
                                            echo "<strong>{$description}</strong><br>";
                                            echo "<small class='text-muted'>{$file} (NOT FOUND)</small>";
                                            echo "</div>";
                                        }
                                    }
                                    ?>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <h5>🔗 Menu Database</h5>
                                <?php
                                try {
                                    require_once __DIR__ . '/lib/config.php';
                                    
                                    $stmt = $db->prepare("SELECT id, label, url, token, parent_id FROM menus WHERE label = 'Pengumuman' ORDER BY id DESC");
                                    $stmt->execute();
                                    $menus = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                    
                                    if (!empty($menus)) {
                                        echo "<div class='table-responsive'>";
                                        echo "<table class='table table-sm'>";
                                        echo "<thead><tr><th>ID</th><th>URL</th><th>Token</th></tr></thead>";
                                        echo "<tbody>";
                                        foreach ($menus as $menu) {
                                            $highlight = $menu['url'] === 'master/pengumuman.php' ? 'table-success' : '';
                                            echo "<tr class='{$highlight}'>";
                                            echo "<td>{$menu['id']}</td>";
                                            echo "<td><code>{$menu['url']}</code></td>";
                                            echo "<td><span class='badge bg-info'>{$menu['token']}</span></td>";
                                            echo "</tr>";
                                        }
                                        echo "</tbody></table>";
                                        echo "</div>";
                                    } else {
                                        echo "<div class='alert alert-warning'>No pengumuman menus found</div>";
                                    }
                                    
                                } catch (Exception $e) {
                                    echo "<div class='alert alert-danger'>DB Error: " . htmlspecialchars($e->getMessage()) . "</div>";
                                }
                                ?>
                                
                                <h5 class="mt-4">📊 Pengumuman Data</h5>
                                <?php
                                if (isset($db)) {
                                    try {
                                        $stmt = $db->prepare("SELECT COUNT(*) as total FROM pengumuman");
                                        $stmt->execute();
                                        $count = $stmt->fetchColumn();
                                        
                                        echo "<div class='alert alert-info'>";
                                        echo "<i class='material-icons align-middle me-2'>info</i>";
                                        echo "<strong>Total Pengumuman:</strong> {$count} records";
                                        echo "</div>";
                                        
                                    } catch (Exception $e) {
                                        echo "<div class='alert alert-warning'>Could not count pengumuman: " . htmlspecialchars($e->getMessage()) . "</div>";
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <h5>🎯 Quick Tests</h5>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-start">
                            <a href="/master/pengumuman.php" class="btn btn-primary" target="_blank">
                                <i class="material-icons align-middle me-1">campaign</i>
                                Test New Master/Pengumuman
                            </a>
                            <a href="/page/master/pengumuman.php" class="btn btn-secondary" target="_blank">
                                <i class="material-icons align-middle me-1">folder</i>
                                Test Old Page/Master/Pengumuman
                            </a>
                            <a href="/index.php" class="btn btn-success">
                                <i class="material-icons align-middle me-1">dashboard</i>
                                Go to Dashboard
                            </a>
                        </div>
                        
                        <div class="mt-4">
                            <div class="alert alert-info">
                                <i class="material-icons align-middle me-2">lightbulb</i>
                                <strong>Routing Information:</strong>
                                <br>SIMFONI menggunakan routing format: <code>?page=TOKEN</code>
                                <br>File master pengumuman: <code>/master/pengumuman.php</code>
                                <br>Menu URL: <code>master/pengumuman.php</code>
                                <br>Token: <code>a7b9c3d2e1</code>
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
