<?php
/**
 * SIMFONI - Menu Structure Verification
 * Menampilkan struktur menu untuk verifikasi pengumuman sudah masuk ke kelompok Master
 */

require_once __DIR__ . '/lib/config.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Menu Structure - SIMFONI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">
                            <i class="material-icons align-middle me-2">menu</i>
                            Struktur Menu SIMFONI
                        </h4>
                        <small class="text-muted">Verifikasi menu Pengumuman sudah masuk ke kelompok Master</small>
                    </div>
                    <div class="card-body">
                        <?php
                        try {
                            // Get main menus
                            $stmt = $db->prepare("
                                SELECT id, label, icon, url 
                                FROM menus 
                                WHERE parent_id IS NULL 
                                ORDER BY urutan
                            ");
                            $stmt->execute();
                            $main_menus = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            
                            echo "<div class='list-group'>";
                            
                            foreach ($main_menus as $main_menu) {
                                $icon = $main_menu['icon'] ?? 'folder';
                                echo "<div class='list-group-item'>";
                                echo "<div class='d-flex align-items-center'>";
                                echo "<i class='material-icons me-3 text-primary'>{$icon}</i>";
                                echo "<div class='flex-grow-1'>";
                                echo "<h6 class='mb-1'>" . htmlspecialchars($main_menu['label']) . "</h6>";
                                
                                // Get submenus
                                $sub_stmt = $db->prepare("
                                    SELECT label, icon, url, token 
                                    FROM menus 
                                    WHERE parent_id = ? 
                                    ORDER BY urutan
                                ");
                                $sub_stmt->execute([$main_menu['id']]);
                                $sub_menus = $sub_stmt->fetchAll(PDO::FETCH_ASSOC);
                                
                                if (!empty($sub_menus)) {
                                    echo "<div class='mt-2'>";
                                    foreach ($sub_menus as $sub_menu) {
                                        $sub_icon = $sub_menu['icon'] ?? 'chevron_right';
                                        $is_pengumuman = strpos($sub_menu['label'], 'Pengumuman') !== false;
                                        $highlight_class = $is_pengumuman ? 'bg-success text-white' : 'bg-light';
                                        
                                        echo "<div class='d-flex align-items-center mb-1 p-2 rounded {$highlight_class}'>";
                                        echo "<i class='material-icons me-2' style='font-size: 16px;'>{$sub_icon}</i>";
                                        echo "<span class='me-2'>" . htmlspecialchars($sub_menu['label']) . "</span>";
                                        
                                        if ($sub_menu['token']) {
                                            echo "<small class='badge bg-secondary'>{$sub_menu['token']}</small>";
                                        }
                                        
                                        if ($is_pengumuman && $sub_menu['url'] === '/page/master/pengumuman.php') {
                                            echo "<span class='badge bg-warning text-dark ms-2'>✓ NEW</span>";
                                        }
                                        echo "</div>";
                                    }
                                    echo "</div>";
                                }
                                
                                echo "</div></div>";
                                echo "</div>";
                            }
                            
                            echo "</div>";
                            
                        } catch (Exception $e) {
                            echo "<div class='alert alert-danger'>Error: " . htmlspecialchars($e->getMessage()) . "</div>";
                        }
                        ?>
                    </div>
                </div>
                
                <div class="card mt-4">
                    <div class="card-header">
                        <h5>
                            <i class="material-icons align-middle me-2">campaign</i>
                            Detail Menu Pengumuman
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php
                        try {
                            $stmt = $db->prepare("
                                SELECT m.*, p.label as parent_label 
                                FROM menus m
                                LEFT JOIN menus p ON m.parent_id = p.id
                                WHERE m.label = 'Pengumuman' 
                                AND m.url = '/page/master/pengumuman.php'
                            ");
                            $stmt->execute();
                            $pengumuman_menu = $stmt->fetch(PDO::FETCH_ASSOC);
                            
                            if ($pengumuman_menu) {
                                echo "<div class='table-responsive'>";
                                echo "<table class='table table-sm'>";
                                echo "<tr><td><strong>ID Menu</strong></td><td>{$pengumuman_menu['id']}</td></tr>";
                                echo "<tr><td><strong>Label</strong></td><td>{$pengumuman_menu['label']}</td></tr>";
                                echo "<tr><td><strong>URL</strong></td><td><code>{$pengumuman_menu['url']}</code></td></tr>";
                                echo "<tr><td><strong>Token</strong></td><td><span class='badge bg-info'>{$pengumuman_menu['token']}</span></td></tr>";
                                echo "<tr><td><strong>Icon</strong></td><td><i class='material-icons'>{$pengumuman_menu['icon']}</i> {$pengumuman_menu['icon']}</td></tr>";
                                echo "<tr><td><strong>Parent Menu</strong></td><td>{$pengumuman_menu['parent_label']}</td></tr>";
                                echo "<tr><td><strong>Urutan</strong></td><td>{$pengumuman_menu['urutan']}</td></tr>";
                                echo "</table>";
                                echo "</div>";
                                
                                echo "<div class='alert alert-success mt-3'>";
                                echo "<i class='material-icons align-middle me-2'>check_circle</i>";
                                echo "<strong>Status:</strong> Menu Pengumuman berhasil ditambahkan ke kelompok Master (Admin)";
                                echo "</div>";
                                
                            } else {
                                echo "<div class='alert alert-warning'>Menu Pengumuman tidak ditemukan</div>";
                            }
                            
                        } catch (Exception $e) {
                            echo "<div class='alert alert-danger'>Error: " . htmlspecialchars($e->getMessage()) . "</div>";
                        }
                        ?>
                    </div>
                </div>
                
                <div class="card mt-4">
                    <div class="card-header">
                        <h5>
                            <i class="material-icons align-middle me-2">security</i>
                            Access Rights
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php
                        try {
                            $stmt = $db->prepare("
                                SELECT ar.*, m.label as menu_label, l.level_nama 
                                FROM access_rights ar
                                JOIN menus m ON ar.menu_id = m.id
                                JOIN level l ON ar.level_id = l.id
                                WHERE m.label = 'Pengumuman' 
                                AND m.url = '/page/master/pengumuman.php'
                            ");
                            $stmt->execute();
                            $access_rights = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            
                            if (!empty($access_rights)) {
                                echo "<div class='table-responsive'>";
                                echo "<table class='table table-sm table-striped'>";
                                echo "<thead><tr><th>Menu</th><th>Level</th><th>Access</th></tr></thead>";
                                echo "<tbody>";
                                
                                foreach ($access_rights as $right) {
                                    echo "<tr>";
                                    echo "<td>{$right['menu_label']}</td>";
                                    echo "<td><span class='badge bg-primary'>{$right['level_nama']}</span></td>";
                                    echo "<td><i class='material-icons text-success'>check</i> Allowed</td>";
                                    echo "</tr>";
                                }
                                
                                echo "</tbody></table>";
                                echo "</div>";
                            } else {
                                echo "<div class='alert alert-warning'>Tidak ada access rights ditemukan</div>";
                            }
                            
                        } catch (Exception $e) {
                            echo "<div class='alert alert-danger'>Error: " . htmlspecialchars($e->getMessage()) . "</div>";
                        }
                        ?>
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <a href="/page/master/pengumuman.php" class="btn btn-primary">
                        <i class="material-icons align-middle me-1">campaign</i>
                        Buka Halaman Pengumuman
                    </a>
                    <a href="/index.php" class="btn btn-secondary">
                        <i class="material-icons align-middle me-1">home</i>
                        Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
