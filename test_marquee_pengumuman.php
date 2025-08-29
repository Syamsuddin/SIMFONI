<?php
/**
 * Test Marquee Pengumuman Integration
 * Verifies that marquee displays announcements from pengumuman table
 */

require_once __DIR__ . '/lib/config.php';

echo "<!DOCTYPE html>\n";
echo "<html lang='id'>\n";
echo "<head>\n";
echo "    <meta charset='UTF-8'>\n";
echo "    <meta name='viewport' content='width=device-width, initial-scale=1.0'>\n";
echo "    <title>Test Marquee Pengumuman - SIMFONI</title>\n";
echo "    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css' rel='stylesheet'>\n";
echo "    <link href='https://fonts.googleapis.com/icon?family=Material+Icons' rel='stylesheet'>\n";
echo "</head>\n";
echo "<body>\n";
echo "    <div class='container mt-5'>\n";
echo "        <div class='card'>\n";
echo "            <div class='card-header bg-info text-white'>\n";
echo "                <h4 class='mb-0'><i class='material-icons align-middle me-2'>campaign</i>Test Marquee Pengumuman Integration</h4>\n";
echo "            </div>\n";
echo "            <div class='card-body'>\n";

// Test database connection
if (!isset($db) || !$db instanceof PDO) {
    echo "                <div class='alert alert-danger'>❌ Database connection failed</div>\n";
    echo "            </div>\n";
    echo "        </div>\n";
    echo "    </div>\n";
    echo "</body>\n";
    echo "</html>";
    exit;
}

echo "                <div class='alert alert-success'>✅ Database connection successful</div>\n";

// Check if pengumuman table exists
try {
    $stmt = $db->query("SHOW TABLES LIKE 'pengumuman'");
    $tableExists = $stmt->rowCount() > 0;
    
    if ($tableExists) {
        echo "                <div class='alert alert-success'>✅ Tabel 'pengumuman' ditemukan</div>\n";
    } else {
        echo "                <div class='alert alert-danger'>❌ Tabel 'pengumuman' tidak ditemukan</div>\n";
        echo "            </div>\n";
        echo "        </div>\n";
        echo "    </div>\n";
        echo "</body>\n";
        echo "</html>";
        exit;
    }
} catch (Exception $e) {
    echo "                <div class='alert alert-danger'>❌ Error checking table: " . htmlspecialchars($e->getMessage()) . "</div>\n";
    echo "            </div>\n";
    echo "        </div>\n";
    echo "    </div>\n";
    echo "</body>\n";
    echo "</html>";
    exit;
}

// Get all pengumuman data
try {
    $stmt = $db->query("SELECT id, judul, konten, status, tampil_marquee, tanggal_mulai, tanggal_selesai, created_at FROM pengumuman ORDER BY created_at DESC");
    $allPengumuman = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "                <h5>📊 Data Pengumuman (Total: " . count($allPengumuman) . ")</h5>\n";
    
    if (empty($allPengumuman)) {
        echo "                <div class='alert alert-warning'>⚠️ Tidak ada data pengumuman ditemukan</div>\n";
    } else {
        echo "                <div class='table-responsive'>\n";
        echo "                    <table class='table table-sm table-striped'>\n";
        echo "                        <thead class='table-dark'>\n";
        echo "                            <tr>\n";
        echo "                                <th>ID</th>\n";
        echo "                                <th>Judul</th>\n";
        echo "                                <th>Status</th>\n";
        echo "                                <th>Marquee</th>\n";
        echo "                                <th>Periode</th>\n";
        echo "                            </tr>\n";
        echo "                        </thead>\n";
        echo "                        <tbody>\n";
        
        foreach ($allPengumuman as $item) {
            $statusBadge = $item['status'] === 'aktif' ? 'bg-success' : 'bg-secondary';
            $marqueeBadge = $item['tampil_marquee'] ? 'bg-info' : 'bg-light text-dark';
            $marqueeText = $item['tampil_marquee'] ? 'Ya' : 'Tidak';
            
            echo "                            <tr>\n";
            echo "                                <td>" . htmlspecialchars($item['id']) . "</td>\n";
            echo "                                <td>" . htmlspecialchars(substr($item['judul'], 0, 30)) . "...</td>\n";
            echo "                                <td><span class='badge {$statusBadge}'>" . htmlspecialchars(ucfirst($item['status'])) . "</span></td>\n";
            echo "                                <td><span class='badge {$marqueeBadge}'>{$marqueeText}</span></td>\n";
            echo "                                <td><small>" . date('d/m/Y', strtotime($item['tanggal_mulai']));
            if ($item['tanggal_selesai']) {
                echo " - " . date('d/m/Y', strtotime($item['tanggal_selesai']));
            }
            echo "</small></td>\n";
            echo "                            </tr>\n";
        }
        
        echo "                        </tbody>\n";
        echo "                    </table>\n";
        echo "                </div>\n";
    }
} catch (Exception $e) {
    echo "                <div class='alert alert-danger'>❌ Error fetching pengumuman: " . htmlspecialchars($e->getMessage()) . "</div>\n";
}

// Test marquee query (same as footer.php)
echo "                <hr>\n";
echo "                <h5>🎯 Test Marquee Query</h5>\n";

try {
    $stmt = $db->prepare("
        SELECT judul, konten 
        FROM pengumuman 
        WHERE status = 'aktif' 
        AND tampil_marquee = 1
        AND tanggal_mulai <= NOW() 
        AND (tanggal_selesai IS NULL OR tanggal_selesai >= NOW())
        ORDER BY prioritas DESC, created_at DESC 
        LIMIT 3
    ");
    $stmt->execute();
    $pengumuman = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($pengumuman)) {
        echo "                <div class='alert alert-warning'>\n";
        echo "                    <h6>⚠️ Tidak ada pengumuman aktif untuk marquee</h6>\n";
        echo "                    <p class='mb-0'>Kriteria marquee:</p>\n";
        echo "                    <ul class='mb-0'>\n";
        echo "                        <li>Status = 'aktif'</li>\n";
        echo "                        <li>tampil_marquee = 1</li>\n";
        echo "                        <li>tanggal_mulai <= hari ini</li>\n";
        echo "                        <li>tanggal_selesai >= hari ini (atau NULL)</li>\n";
        echo "                    </ul>\n";
        echo "                </div>\n";
    } else {
        echo "                <div class='alert alert-success'>\n";
        echo "                    <h6>✅ Ditemukan " . count($pengumuman) . " pengumuman untuk marquee</h6>\n";
        
        $announcements = [];
        foreach ($pengumuman as $item) {
            $content = strlen($item['konten']) > 100 ? substr($item['konten'], 0, 100) . '...' : $item['konten'];
            $announcements[] = $item['judul'] . ': ' . $content;
        }
        $announcementText = implode(' • ', $announcements);
        
        echo "                    <div class='bg-light p-3 mt-2 rounded'>\n";
        echo "                        <strong>Preview Marquee Text:</strong><br>\n";
        echo "                        <em>" . htmlspecialchars($announcementText) . "</em>\n";
        echo "                    </div>\n";
        echo "                </div>\n";
        
        // Show marquee preview
        echo "                <div class='mt-3'>\n";
        echo "                    <h6>🎬 Marquee Preview</h6>\n";
        echo "                    <div style='background: #fff9c4; padding: 8px 12px; border-radius: 4px; overflow: hidden; white-space: nowrap;'>\n";
        echo "                        <i class='material-icons' style='vertical-align: middle; margin-right: 8px; color: #f57c00;'>campaign</i>\n";
        echo "                        <span style='color: #333; font-size: 14px; animation: marquee 20s linear infinite;'>" . htmlspecialchars($announcementText) . "</span>\n";
        echo "                    </div>\n";
        echo "                    <style>\n";
        echo "                        @keyframes marquee {\n";
        echo "                            0% { transform: translateX(100%); }\n";
        echo "                            100% { transform: translateX(-100%); }\n";
        echo "                        }\n";
        echo "                    </style>\n";
        echo "                </div>\n";
    }
    
} catch (Exception $e) {
    echo "                <div class='alert alert-danger'>❌ Error testing marquee query: " . htmlspecialchars($e->getMessage()) . "</div>\n";
}

// Test footer.php integration
echo "                <hr>\n";
echo "                <h5>📄 Footer Integration Status</h5>\n";

$footerFile = __DIR__ . '/page/footer.php';
if (file_exists($footerFile)) {
    $footerContent = file_get_contents($footerFile);
    
    if (strpos($footerContent, 'FROM pengumuman') !== false) {
        echo "                <div class='alert alert-success'>✅ Footer.php sudah menggunakan tabel 'pengumuman'</div>\n";
        
        if (strpos($footerContent, 'tampil_marquee = 1') !== false) {
            echo "                <div class='alert alert-success'>✅ Footer.php sudah mengecek field 'tampil_marquee'</div>\n";
        } else {
            echo "                <div class='alert alert-warning'>⚠️ Footer.php belum mengecek field 'tampil_marquee'</div>\n";
        }
    } else {
        echo "                <div class='alert alert-danger'>❌ Footer.php masih menggunakan tabel lama 'announcements'</div>\n";
    }
} else {
    echo "                <div class='alert alert-danger'>❌ File footer.php tidak ditemukan</div>\n";
}

echo "                <div class='mt-4 text-center'>\n";
echo "                    <a href='/page/master/pengumuman.php' class='btn btn-primary me-2'>Kelola Pengumuman</a>\n";
echo "                    <button class='btn btn-success' onclick='location.reload()'>Refresh Test</button>\n";
echo "                </div>\n";

echo "            </div>\n";
echo "        </div>\n";
echo "    </div>\n";
echo "</body>\n";
echo "</html>";
?>
