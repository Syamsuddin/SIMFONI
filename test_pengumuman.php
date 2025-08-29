<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Pengumuman - SIMFONI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2>🔧 Test Pengumuman System</h2>
        
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>📊 Database Status</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        try {
                            require_once __DIR__ . '/lib/config.php';
                            
                            echo "<div class='alert alert-success'>✅ Database connection: OK</div>";
                            
                            // Check tables
                            $stmt = $db->prepare("SHOW TABLES LIKE 'pengumuman'");
                            $stmt->execute();
                            if ($stmt->rowCount() > 0) {
                                echo "<div class='alert alert-success'>✅ Table 'pengumuman': EXISTS</div>";
                            } else {
                                echo "<div class='alert alert-danger'>❌ Table 'pengumuman': NOT FOUND</div>";
                            }
                            
                            // Check sample data
                            $stmt = $db->prepare("SELECT COUNT(*) as total FROM pengumuman");
                            $stmt->execute();
                            $count = $stmt->fetchColumn();
                            
                            if ($count > 0) {
                                echo "<div class='alert alert-success'>✅ Sample data: {$count} records</div>";
                            } else {
                                echo "<div class='alert alert-warning'>⚠️ No sample data found</div>";
                            }
                            
                            // Check menu
                            $stmt = $db->prepare("SELECT COUNT(*) as total FROM menus WHERE label = 'Pengumuman'");
                            $stmt->execute();
                            $menu_count = $stmt->fetchColumn();
                            
                            if ($menu_count > 0) {
                                echo "<div class='alert alert-success'>✅ Menu 'Pengumuman': EXISTS</div>";
                            } else {
                                echo "<div class='alert alert-danger'>❌ Menu 'Pengumuman': NOT FOUND</div>";
                            }
                            
                        } catch (Exception $e) {
                            echo "<div class='alert alert-danger'>❌ Database error: " . htmlspecialchars($e->getMessage()) . "</div>";
                        }
                        ?>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>📂 File Status</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        $files_to_check = [
                            '/page/master/pengumuman.php' => 'Pengumuman Page',
                            '/db/migrations/add_menu_pengumuman.sql' => 'Migration File',
                            '/lib/messaging_api.php' => 'Messaging API',
                            '/page/header.php' => 'Header (with messaging)'
                        ];
                        
                        foreach ($files_to_check as $file => $description) {
                            $full_path = __DIR__ . $file;
                            if (file_exists($full_path)) {
                                $size = round(filesize($full_path) / 1024, 1);
                                echo "<div class='alert alert-success'>✅ {$description}: EXISTS ({$size}KB)</div>";
                            } else {
                                echo "<div class='alert alert-danger'>❌ {$description}: NOT FOUND</div>";
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>🎯 Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2 d-md-block">
                            <a href="/page/master/pengumuman.php" class="btn btn-primary">
                                <i class="material-icons align-middle">campaign</i>
                                Open Pengumuman Page
                            </a>
                            <a href="/index.php" class="btn btn-secondary">
                                <i class="material-icons align-middle">home</i>
                                Back to Dashboard
                            </a>
                            <a href="/page/header.php" class="btn btn-info">
                                <i class="material-icons align-middle">message</i>
                                Test Messaging
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if (isset($db)): ?>
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>📋 Sample Pengumuman Data</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        try {
                            $stmt = $db->prepare("SELECT * FROM pengumuman ORDER BY created_at DESC LIMIT 3");
                            $stmt->execute();
                            $pengumuman_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            
                            if (!empty($pengumuman_list)) {
                                echo "<div class='table-responsive'>";
                                echo "<table class='table table-sm table-striped'>";
                                echo "<thead><tr><th>ID</th><th>Judul</th><th>Status</th><th>Target</th><th>Created</th></tr></thead>";
                                echo "<tbody>";
                                
                                foreach ($pengumuman_list as $item) {
                                    $status_class = $item['status'] === 'aktif' ? 'success' : 'secondary';
                                    echo "<tr>";
                                    echo "<td>{$item['id']}</td>";
                                    echo "<td>" . htmlspecialchars(substr($item['judul'], 0, 30)) . "</td>";
                                    echo "<td><span class='badge bg-{$status_class}'>" . ucfirst($item['status']) . "</span></td>";
                                    echo "<td>" . ucfirst($item['target_user']) . "</td>";
                                    echo "<td>" . date('d/m/Y', strtotime($item['created_at'])) . "</td>";
                                    echo "</tr>";
                                }
                                
                                echo "</tbody></table></div>";
                            } else {
                                echo "<div class='alert alert-info'>No pengumuman data found.</div>";
                            }
                            
                        } catch (Exception $e) {
                            echo "<div class='alert alert-danger'>Error: " . htmlspecialchars($e->getMessage()) . "</div>";
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
