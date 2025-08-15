<?php
/**
 * SIMFONI - pengaturan.php
 * 
 * Master data management - pengaturan.
 * 
 * @filename    pengaturan.php
 * @description Master data management - pengaturan
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

require_once __DIR__ . '/../../lib/config.php';
require_once __DIR__ . '/../../lib/role_auth.php';

// Authentication required
$is_authenticated = false;
$user_context = null;

if ($db !== null) {
    $auth = new RoleBasedAuth($db);
    if ($auth->isAuthenticated()) {
        $is_authenticated = true; 
        $user_context = $auth->getCurrentUserContext();
    }
}

if (!$is_authenticated) {
    header('Location: /simfoni/page/auth/login.php');
    exit;
}

// Get levels data for dropdown
$levels = [];
if ($db) {
    try {
        $levels_result = $db->query("SELECT id, nama_level FROM levels ORDER BY nama_level");
        $levels = $levels_result->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // Handle error silently, levels will remain empty array
    }
}

// Ensure user_context has level_id if not already present
if ($user_context && $db && !isset($user_context['level_id'])) {
    try {
        $user_stmt = $db->prepare("SELECT level_id FROM users WHERE id = ?");
        $user_stmt->execute([$user_context['user_id']]);
        $user_data = $user_stmt->fetch();
        if ($user_data) {
            $user_context['level_id'] = $user_data['level_id'];
        }
    } catch (PDOException $e) {
        // Handle error silently
    }
}

// Handle form submissions
$message = '';
$message_type = '';

if ($_POST) {
    if (isset($_POST['update_profile']) && $db && isset($user_context['user_id'])) {
        // Update profile logic
        $nama_lengkap = trim($_POST['nama_lengkap']);
        $level_id = intval($_POST['level_id'] ?? 0);
        
        if (!empty($nama_lengkap) && $level_id > 0) {
            // Check if level exists
            $check_level = $db->prepare("SELECT id FROM levels WHERE id = ?");
            $check_level->execute([$level_id]);
            
            if ($check_level->fetchColumn()) {
                $stmt = $db->prepare("UPDATE users SET nama_lengkap = ?, level_id = ? WHERE id = ?");
                if ($stmt->execute([$nama_lengkap, $level_id, $user_context['user_id']])) {
                    $message = 'Profil berhasil diperbarui!';
                    $message_type = 'success';
                    // Refresh user context - get updated level name
                    $user_stmt = $db->prepare("SELECT l.nama_level FROM users u 
                                               JOIN levels l ON u.level_id = l.id 
                                               WHERE u.id = ?");
                    $user_stmt->execute([$user_context['user_id']]);
                    $updated_user = $user_stmt->fetch();
                    if ($updated_user) {
                        $user_context['nama_lengkap'] = $nama_lengkap;
                        $user_context['role'] = $updated_user['nama_level'];
                        $user_context['role_display'] = $updated_user['nama_level'];
                        $user_context['level_id'] = $level_id;
                    }
                } else {
                    $message = 'Gagal memperbarui profil!';
                    $message_type = 'danger';
                }
            } else {
                $message = 'Level yang dipilih tidak valid!';
                $message_type = 'danger';
            }
        } else {
            $message = 'Semua field wajib diisi dengan benar!';
            $message_type = 'danger';
        }
    }
    
    if (isset($_POST['change_password']) && $db && isset($user_context['user_id'])) {
        // Change password logic
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        // Get current password hash from database
        $stmt = $db->prepare("SELECT password_hash FROM users WHERE id = ?");
        $stmt->execute([$user_context['user_id']]);
        $user_data = $stmt->fetch();
        
        if ($user_data && password_verify($current_password, $user_data['password_hash'])) {
            if ($new_password === $confirm_password && strlen($new_password) >= 6) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $db->prepare("UPDATE users SET password = ?, password_hash = ? WHERE id = ?");
                if ($stmt->execute([$hashed_password, $hashed_password, $user_context['user_id']])) {
                    $message = 'Password berhasil diubah!';
                    $message_type = 'success';
                } else {
                    $message = 'Gagal mengubah password!';
                    $message_type = 'danger';
                }
            } else {
                $message = 'Password baru tidak valid atau konfirmasi tidak cocok!';
                $message_type = 'danger';
            }
        } else {
            $message = 'Password lama tidak benar!';
            $message_type = 'danger';
        }
    }
    
    // Master Tahapan CRUD Handler
    if (isset($_POST['tahapan_action']) && $db && strtolower($user_context['role']) === 'admin') {
        $tahapan_action = $_POST['tahapan_action'];
        
        try {
            switch ($tahapan_action) {
                case 'add':
                    $nama_tahapan = trim($_POST['nama_tahapan'] ?? '');
                    
                    if (empty($nama_tahapan)) {
                        $message = 'Nama tahapan wajib diisi!';
                        $message_type = 'danger';
                    } else {
                        // Check if tahapan already exists
                        $check_stmt = $db->prepare("SELECT id FROM tahapan WHERE nama_tahapan = ?");
                        $check_stmt->execute([$nama_tahapan]);
                        
                        if ($check_stmt->fetchColumn()) {
                            $message = 'Tahapan dengan nama tersebut sudah ada!';
                            $message_type = 'danger';
                        } else {
                            $stmt = $db->prepare("INSERT INTO tahapan (nama_tahapan) VALUES (?)");
                            if ($stmt->execute([$nama_tahapan])) {
                                $message = 'Tahapan berhasil ditambahkan!';
                                $message_type = 'success';
                            } else {
                                $message = 'Gagal menambahkan tahapan!';
                                $message_type = 'danger';
                            }
                        }
                    }
                    break;
                    
                case 'edit':
                    $tahapan_id = intval($_POST['tahapan_id'] ?? 0);
                    $nama_tahapan = trim($_POST['nama_tahapan'] ?? '');
                    
                    if (!$tahapan_id || empty($nama_tahapan)) {
                        $message = 'ID tahapan dan nama tahapan wajib diisi!';
                        $message_type = 'danger';
                    } else {
                        // Check if tahapan name already exists (excluding current record)
                        $check_stmt = $db->prepare("SELECT id FROM tahapan WHERE nama_tahapan = ? AND id != ?");
                        $check_stmt->execute([$nama_tahapan, $tahapan_id]);
                        
                        if ($check_stmt->fetchColumn()) {
                            $message = 'Tahapan dengan nama tersebut sudah ada!';
                            $message_type = 'danger';
                        } else {
                            $stmt = $db->prepare("UPDATE tahapan SET nama_tahapan = ? WHERE id = ?");
                            if ($stmt->execute([$nama_tahapan, $tahapan_id])) {
                                $message = 'Tahapan berhasil diupdate!';
                                $message_type = 'success';
                            } else {
                                $message = 'Gagal mengupdate tahapan!';
                                $message_type = 'danger';
                            }
                        }
                    }
                    break;
                    
                case 'delete':
                    $tahapan_id = intval($_POST['tahapan_id'] ?? 0);
                    
                    if (!$tahapan_id) {
                        $message = 'ID tahapan tidak valid!';
                        $message_type = 'danger';
                    } else {
                        // Check if tahapan is being used in jadwal_evaluasi
                        $check_stmt = $db->prepare("SELECT COUNT(*) FROM jadwal_evaluasi WHERE tahapan_id = ?");
                        $check_stmt->execute([$tahapan_id]);
                        $usage_count = $check_stmt->fetchColumn();
                        
                        if ($usage_count > 0) {
                            $message = "Tahapan tidak dapat dihapus karena sedang digunakan dalam $usage_count jadwal evaluasi!";
                            $message_type = 'danger';
                        } else {
                            $stmt = $db->prepare("DELETE FROM tahapan WHERE id = ?");
                            if ($stmt->execute([$tahapan_id])) {
                                $message = 'Tahapan berhasil dihapus!';
                                $message_type = 'success';
                            } else {
                                $message = 'Gagal menghapus tahapan!';
                                $message_type = 'danger';
                            }
                        }
                    }
                    break;
                    
                default:
                    $message = 'Aksi tidak dikenal!';
                    $message_type = 'danger';
                    break;
            }
        } catch (PDOException $e) {
            $message = 'Database error: ' . $e->getMessage();
            $message_type = 'danger';
        }
    }
    
    if (isset($_POST['update_system_config']) && $db && strtolower($user_context['role']) === 'admin') {
        // Update system configuration logic
        $base_url = trim($_POST['base_url']);
        $db_host = trim($_POST['db_host']);
        $db_port = trim($_POST['db_port']);
        $db_name = trim($_POST['db_name']);
        $db_user = trim($_POST['db_user']);
        $db_pass = $_POST['db_pass']; // Don't trim password to preserve spaces
        
        // Read current config file
        $config_file = __DIR__ . '/../../lib/config.php';
        if (file_exists($config_file)) {
            $config_content = file_get_contents($config_file);
            
            // Update base URL
            if (!empty($base_url)) {
                $config_content = preg_replace(
                    '/define\s*\(\s*[\'"]BASE_URL[\'"]\s*,\s*[\'"][^\'"]*[\'"]\s*\);/',
                    "define('BASE_URL', '" . addslashes($base_url) . "');",
                    $config_content
                );
            }
            
            // Update database config
            if (!empty($db_host)) {
                $config_content = preg_replace(
                    '/\$host\s*=\s*[\'"][^\'"]*[\'"];/',
                    '$host = \'' . addslashes($db_host) . '\';',
                    $config_content
                );
            }
            
            if (!empty($db_port)) {
                $config_content = preg_replace(
                    '/\$port\s*=\s*[^;]*;/',
                    '$port = ' . intval($db_port) . ';',
                    $config_content
                );
            }
            
            if (!empty($db_name)) {
                $config_content = preg_replace(
                    '/\$db_name\s*=\s*[\'"][^\'"]*[\'"];/',
                    '$db_name= \'' . addslashes($db_name) . '\';',
                    $config_content
                );
            }
            
            if (!empty($db_user)) {
                $config_content = preg_replace(
                    '/\$user\s*=\s*[\'"][^\'"]*[\'"];/',
                    '$user = \'' . addslashes($db_user) . '\';',
                    $config_content
                );
            }
            
            if (!empty($db_pass)) {
                $config_content = preg_replace(
                    '/\$pass\s*=\s*[\'"][^\'"]*[\'"];/',
                    '$pass = \'' . addslashes($db_pass) . '\';',
                    $config_content
                );
            }
            
            // Write updated config
            if (file_put_contents($config_file, $config_content)) {
                $message = 'Konfigurasi sistem berhasil diperbarui! Refresh halaman untuk melihat perubahan.';
                $message_type = 'success';
            } else {
                $message = 'Gagal menyimpan konfigurasi sistem! Pastikan file config.php dapat ditulis.';
                $message_type = 'danger';
            }
        } else {
            $message = 'File konfigurasi tidak ditemukan!';
            $message_type = 'danger';
        }
    }
}

// Get user login history (last 10)
$login_history = [];
if ($db && isset($user_context['user_id'])) {
    $stmt = $db->prepare("SELECT login_time, logout_time, ip_address, status FROM login_logs WHERE user_id = ? ORDER BY login_time DESC LIMIT 10");
    $stmt->execute([$user_context['user_id']]);
    $login_history = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get all users login history for admin (last 50)
$all_login_history = [];
if ($db && strtolower($user_context['role']) === 'admin') {
    $stmt = $db->prepare("
        SELECT ll.login_time, ll.logout_time, ll.ip_address, ll.status, ll.message,
               u.username, u.nama_lengkap 
        FROM login_logs ll 
        JOIN users u ON ll.user_id = u.id 
        ORDER BY ll.login_time DESC 
        LIMIT 50
    ");
    $stmt->execute();
    $all_login_history = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get user activity logs
$user_activity_logs = [];
if ($db && isset($user_context['user_id']) && $auth) {
    $user_activity_logs = $auth->getUserActivityLogs($user_context['user_id'], 20);
}

// Get all users activity logs for admin
$all_activity_logs = [];
if ($db && strtolower($user_context['role']) === 'admin' && $auth) {
    $all_activity_logs = $auth->getUserActivityLogs(null, 50);
}

// Get tahapan data for admin
$tahapan_data = [];
if ($db && strtolower($user_context['role']) === 'admin') {
    $stmt = $db->prepare("SELECT * FROM tahapan ORDER BY id ASC");
    $stmt->execute();
    $tahapan_data = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get system info
$db_status = $db ? 'Connected' : 'Disconnected';
$php_version = phpversion();
$current_time = date('Y-m-d H:i:s');

// Get current system configuration
$current_config = [
    'base_url' => defined('BASE_URL') ? constant('BASE_URL') : '',
    'db_host' => '',
    'db_port' => '',
    'db_name' => '',
    'db_user' => '',
    'db_pass' => ''
];

// Read config file to get current database settings
$config_file = __DIR__ . '/../../lib/config.php';
if (file_exists($config_file)) {
    $config_content = file_get_contents($config_file);
    
    // Extract database config using regex
    if (preg_match('/\$host\s*=\s*[\'"]([^\'"]*)[\'"];/', $config_content, $matches)) {
        $current_config['db_host'] = $matches[1];
    }
    if (preg_match('/\$port\s*=\s*([^;]*);/', $config_content, $matches)) {
        $current_config['db_port'] = trim($matches[1]);
    }
    if (preg_match('/\$db_name\s*=\s*[\'"]([^\'"]*)[\'"];/', $config_content, $matches)) {
        $current_config['db_name'] = $matches[1];
    }
    if (preg_match('/\$user\s*=\s*[\'"]([^\'"]*)[\'"];/', $config_content, $matches)) {
        $current_config['db_user'] = $matches[1];
    }
    if (preg_match('/\$pass\s*=\s*[\'"]([^\'"]*)[\'"];/', $config_content, $matches)) {
        $current_config['db_pass'] = $matches[1];
    }
}

// Include header
include_once __DIR__ . '/../header.php';
?>

<style>
    .content-container {
        margin: 20px;
        padding: 15px;
        min-height: calc(100vh - 200px);
    }
    @media (max-width: 768px) {
        .content-container {
            margin: 10px;
            padding: 10px;
        }
    }
    .settings-card {
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        margin-bottom: 20px;
        padding: 20px;
    }
    .settings-header {
        color: #356dc5;
        font-weight: 700;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid #e9ecef;
    }
    .quick-link-btn {
        border-radius: 8px;
        padding: 12px 16px;
        margin-bottom: 10px;
        display: block;
        text-decoration: none;
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        color: #495057;
        transition: all 0.3s ease;
    }
    .quick-link-btn:hover {
        background: #e9ecef;
        color: #356dc5;
        transform: translateX(5px);
    }
    .system-info-item {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid #f1f3f4;
    }
    .system-info-item:last-child {
        border-bottom: none;
    }
</style>

<div class="content-container">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="alert alert-primary border-0" style="border-radius: 8px;">
                <div class="d-flex align-items-center">
                    <i class="bi bi-gear-fill me-3" style="font-size: 1.5rem;"></i>
                    <div>
                        <h4 class="mb-1">Pengaturan Sistem</h4>
                        <p class="mb-0">Kelola pengaturan pribadi dan akses cepat ke master data</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if ($message): ?>
    <div class="row mb-3">
        <div class="col-12">
            <div class="alert alert-<?= $message_type ?> alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($message) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Profile Settings -->
        <div class="col-md-6">
            <div class="settings-card">
                <h5 class="settings-header">
                    <i class="bi bi-person-circle me-2"></i>Profil Saya
                </h5>
                
                <form method="POST">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" value="<?= htmlspecialchars($user_context['username']) ?>" readonly>
                        <div class="form-text">Username tidak dapat diubah</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" 
                               value="<?= htmlspecialchars($user_context['nama_lengkap']) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="level_id" class="form-label">Role</label>
                        <select class="form-select" id="level_id" name="level_id" required>
                            <option value="">Pilih Role...</option>
                            <?php foreach ($levels as $level): ?>
                                <option value="<?= $level['id'] ?>" 
                                        <?= (isset($user_context['level_id']) && $user_context['level_id'] == $level['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($level['nama_level']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text">
                            <i class="bi bi-info-circle me-1"></i>
                            Pilih role sesuai dengan tanggung jawab Anda. 
                            <?php if (strtolower($user_context['role']) !== 'admin'): ?>
                                <strong>Perhatian:</strong> Mengubah role akan mempengaruhi akses menu Anda.
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <button type="submit" name="update_profile" class="btn btn-primary">
                        <i class="bi bi-check-circle me-2"></i>Perbarui Profil
                    </button>
                </form>
            </div>
        </div>

        <!-- Change Password -->
        <div class="col-md-6">
            <div class="settings-card">
                <h5 class="settings-header">
                    <i class="bi bi-key me-2"></i>Ubah Password
                </h5>
                
                <form method="POST">
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Password Lama</label>
                        <input type="password" class="form-control" id="current_password" name="current_password" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="new_password" class="form-label">Password Baru</label>
                        <input type="password" class="form-control" id="new_password" name="new_password" required minlength="6">
                        <div class="form-text">Minimal 6 karakter</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required minlength="6">
                    </div>
                    
                    <button type="submit" name="change_password" class="btn btn-warning">
                        <i class="bi bi-shield-lock me-2"></i>Ubah Password
                    </button>
                </form>
            </div>
        </div>

        <?php if (strtolower($user_context['role']) === 'admin'): ?>
        <!-- System Information -->
        <div class="col-md-6">
            <div class="settings-card">
                <h5 class="settings-header">
                    <i class="bi bi-info-circle me-2"></i>Informasi Sistem
                </h5>
                
                <div class="system-info-item">
                    <strong>Database Status:</strong>
                    <span class="badge bg-<?= $db ? 'success' : 'danger' ?>"><?= $db_status ?></span>
                </div>
                
                <div class="system-info-item">
                    <strong>PHP Version:</strong>
                    <span><?= $php_version ?></span>
                </div>
                
                <div class="system-info-item">
                    <strong>Server Time:</strong>
                    <span><?= $current_time ?> WITA</span>
                </div>
                
                <div class="system-info-item">
                    <strong>User ID:</strong>
                    <span><?= isset($user_context['user_id']) ? $user_context['user_id'] : 'N/A' ?></span>
                </div>
                
                <div class="system-info-item">
                    <strong>Last Login:</strong>
                    <span><?= !empty($login_history) ? date('d/m/Y H:i', strtotime($login_history[0]['login_time'])) : 'N/A' ?></span>
                </div>
            </div>
        </div>

        <!-- Quick Links to Master Data (Admin Only) -->
        <div class="col-md-6">
            <div class="settings-card">
                <h5 class="settings-header">
                    <i class="bi bi-collection me-2"></i>Master Data (Admin)
                </h5>
                
                <a href="?page=b0w3cpvm" class="quick-link-btn">
                    <i class="bi bi-people me-2"></i>Master Pengguna
                    <i class="bi bi-arrow-right float-end mt-1"></i>
                </a>
                
                <a href="?page=d2rbv0kz" class="quick-link-btn">
                    <i class="bi bi-calendar3 me-2"></i>Master Tahun
                    <i class="bi bi-arrow-right float-end mt-1"></i>
                </a>
                
                <a href="?page=jx0kw13v" class="quick-link-btn">
                    <i class="bi bi-building me-2"></i>Master OPD
                    <i class="bi bi-arrow-right float-end mt-1"></i>
                </a>
                
                <a href="?page=n7xv0zpd" class="quick-link-btn">
                    <i class="bi bi-folder2 me-2"></i>Master Unit Kearsipan
                    <i class="bi bi-arrow-right float-end mt-1"></i>
                </a>
                
                <a href="?page=u6p3km2c" class="quick-link-btn">
                    <i class="bi bi-folder me-2"></i>Master Unit Pengolah
                    <i class="bi bi-arrow-right float-end mt-1"></i>
                </a>
            </div>
        </div>

        <!-- Master Tahapan CRUD (Admin Only) -->
        <div class="col-12">
            <div class="settings-card">
                <h5 class="settings-header">
                    <i class="bi bi-list-check me-2"></i>Master Tahapan Evaluasi (Admin)
                </h5>
                
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <p class="mb-0 text-muted">Kelola tahapan evaluasi yang digunakan dalam sistem</p>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addTahapanModal">
                        <i class="bi bi-plus-circle me-1"></i>Tambah Tahapan
                    </button>
                </div>
                
                <?php if (!empty($tahapan_data)): ?>
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th width="10%">ID</th>
                                <th width="60%">Nama Tahapan</th>
                                <th width="30%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tahapan_data as $tahapan): ?>
                            <tr>
                                <td>
                                    <span class="badge bg-secondary"><?= $tahapan['id'] ?></span>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($tahapan['nama_tahapan']) ?></strong>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-outline-warning btn-sm me-1" 
                                            onclick="editTahapan(<?= $tahapan['id'] ?>, '<?= addslashes(htmlspecialchars($tahapan['nama_tahapan'])) ?>')"
                                            data-bs-toggle="modal" data-bs-target="#editTahapanModal">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form method="POST" style="display:inline;" 
                                          onsubmit="return confirm('Yakin ingin menghapus tahapan \'<?= addslashes(htmlspecialchars($tahapan['nama_tahapan'])) ?>\'?\n\nPeringatan: Tahapan yang sedang digunakan dalam jadwal evaluasi tidak dapat dihapus.')">
                                        <input type="hidden" name="tahapan_action" value="delete">
                                        <input type="hidden" name="tahapan_id" value="<?= $tahapan['id'] ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-3">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Total: <?= count($tahapan_data) ?> tahapan. Tahapan yang sedang digunakan dalam jadwal evaluasi tidak dapat dihapus.
                    </small>
                </div>
                
                <?php else: ?>
                <div class="alert alert-info border-0" style="border-radius: 6px;">
                    <i class="bi bi-info-circle me-2"></i>
                    Belum ada data tahapan evaluasi
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- System Configuration (Admin Only) -->
        <div class="col-12">
            <div class="settings-card">
                <h5 class="settings-header">
                    <i class="bi bi-gear me-2"></i>Konfigurasi Sistem (Admin)
                </h5>
                
                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="base_url" class="form-label">Base URL</label>
                            <input type="url" class="form-control" id="base_url" name="base_url" 
                                   value="<?= htmlspecialchars($current_config['base_url']) ?>" 
                                   placeholder="http://localhost/simfoni">
                            <div class="form-text">URL dasar aplikasi</div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="db_host" class="form-label">Database Host</label>
                            <input type="text" class="form-control" id="db_host" name="db_host" 
                                   value="<?= htmlspecialchars($current_config['db_host']) ?>" 
                                   placeholder="localhost">
                            <div class="form-text">Hostname database server</div>
                        </div>
                        
                        <div class="col-md-3">
                            <label for="db_port" class="form-label">Database Port</label>
                            <input type="number" class="form-control" id="db_port" name="db_port" 
                                   value="<?= htmlspecialchars($current_config['db_port']) ?>" 
                                   placeholder="3306">
                            <div class="form-text">Port database</div>
                        </div>
                        
                        <div class="col-md-3">
                            <label for="db_name" class="form-label">Database Name</label>
                            <input type="text" class="form-control" id="db_name" name="db_name" 
                                   value="<?= htmlspecialchars($current_config['db_name']) ?>" 
                                   placeholder="simfoni">
                            <div class="form-text">Nama database</div>
                        </div>
                        
                        <div class="col-md-3">
                            <label for="db_user" class="form-label">Database Username</label>
                            <input type="text" class="form-control" id="db_user" name="db_user" 
                                   value="<?= htmlspecialchars($current_config['db_user']) ?>" 
                                   placeholder="root">
                            <div class="form-text">Username database</div>
                        </div>
                        
                        <div class="col-md-3">
                            <label for="db_pass" class="form-label">Database Password</label>
                            <input type="password" class="form-control" id="db_pass" name="db_pass" 
                                   value="<?= htmlspecialchars($current_config['db_pass']) ?>" 
                                   placeholder="••••••••">
                            <div class="form-text">Password database</div>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <div class="alert alert-warning border-0" style="border-radius: 6px;">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>Peringatan:</strong> Perubahan konfigurasi database memerlukan restart aplikasi untuk berlaku efektif.
                        </div>
                        
                        <button type="submit" name="update_system_config" class="btn btn-danger">
                            <i class="bi bi-gear-fill me-2"></i>Perbarui Konfigurasi Sistem
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>

        <!-- Activity Log -->
        <div class="col-12">
            <div class="settings-card">
                <h5 class="settings-header">
                    <i class="bi bi-activity me-2"></i>Log Aktivitas (20 Terakhir)
                </h5>
                
                <?php if (!empty($user_activity_logs)): ?>
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Menu/Halaman</th>
                                <th>Path Module</th>
                                <th>IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($user_activity_logs as $log): ?>
                            <tr>
                                <td>
                                    <small class="text-muted">
                                        <i class="bi bi-clock me-1"></i><?= date('d/m/Y H:i:s', strtotime($log['access_time'])) ?>
                                    </small>
                                </td>
                                <td>
                                    <span class="badge bg-primary"><?= htmlspecialchars($log['menu_label']) ?></span>
                                </td>
                                <td>
                                    <small class="text-muted"><?= htmlspecialchars($log['module_path'] ?? '-') ?></small>
                                </td>
                                <td>
                                    <small class="text-muted"><?= htmlspecialchars($log['ip_address']) ?></small>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="alert alert-info border-0" style="border-radius: 6px;">
                    <i class="bi bi-info-circle me-2"></i>
                    Belum ada log aktivitas untuk akun Anda
                </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if (strtolower($user_context['role']) === 'admin'): ?>
        <!-- All Users Activity Log (Admin Only) -->
        <div class="col-12">
            <div class="settings-card">
                <h5 class="settings-header">
                    <i class="bi bi-people me-2"></i>Log Aktivitas Semua User (50 Terakhir)
                </h5>
                
                <?php if (!empty($all_activity_logs)): ?>
                <!-- Activity Statistics -->
                <div class="row mb-3">
                    <div class="col-md-3">
                        <div class="stats-item">
                            <small class="text-muted">Total Aktivitas</small>
                            <h6 class="mb-1 text-primary"><?= count($all_activity_logs) ?></h6>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-item">
                            <small class="text-muted">Hari Ini</small>
                            <h6 class="mb-1 text-success"><?= count(array_filter($all_activity_logs, fn($log) => date('Y-m-d', strtotime($log['access_time'])) === date('Y-m-d'))) ?></h6>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-item">
                            <small class="text-muted">User Aktif</small>
                            <h6 class="mb-1 text-info"><?= count(array_unique(array_column($all_activity_logs, 'username'))) ?></h6>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-item">
                            <small class="text-muted">Menu Terakses</small>
                            <h6 class="mb-1 text-warning"><?= count(array_unique(array_column($all_activity_logs, 'menu_label'))) ?></h6>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>User</th>
                                <th>Menu/Halaman</th>
                                <th>Path Module</th>
                                <th>IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($all_activity_logs as $log): ?>
                            <tr>
                                <td>
                                    <small class="text-muted">
                                        <i class="bi bi-clock me-1"></i><?= date('d/m/Y H:i:s', strtotime($log['access_time'])) ?>
                                    </small>
                                </td>
                                <td>
                                    <div>
                                        <strong><?= htmlspecialchars($log['nama_lengkap']) ?></strong>
                                        <br><small class="text-muted">@<?= htmlspecialchars($log['username']) ?></small>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-primary"><?= htmlspecialchars($log['menu_label']) ?></span>
                                </td>
                                <td>
                                    <small class="text-muted"><?= htmlspecialchars($log['module_path'] ?? '-') ?></small>
                                </td>
                                <td>
                                    <small class="text-muted"><?= htmlspecialchars($log['ip_address']) ?></small>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="alert alert-info border-0" style="border-radius: 6px;">
                    <i class="bi bi-info-circle me-2"></i>
                    Belum ada log aktivitas sistem
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Login History -->
        <div class="col-12">
            <div class="settings-card">
                <h5 class="settings-header">
                    <i class="bi bi-clock-history me-2"></i>Riwayat Login (10 Terakhir)
                </h5>
                
                <?php if (!empty($login_history)): ?>
                                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Waktu Login</th>
                                <th>Waktu Logout</th>
                                <th>Waktu Kerja</th>
                                <th>IP Address</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($login_history as $log): ?>
                            <tr>
                                <td><?= date('d/m/Y H:i:s', strtotime($log['login_time'])) ?></td>
                                <td><?= $log['logout_time'] ? date('d/m/Y H:i:s', strtotime($log['logout_time'])) : '-' ?></td>
                                <td>
                                    <?php 
                                    if ($log['logout_time'] && $log['login_time']) {
                                        $login_dt = new DateTime($log['login_time']);
                                        $logout_dt = new DateTime($log['logout_time']);
                                        $diff = $login_dt->diff($logout_dt);
                                        
                                        $hours = $diff->h + ($diff->days * 24);
                                        $minutes = $diff->i;
                                        
                                        if ($hours > 0) {
                                            echo $hours . "j " . $minutes . "m";
                                        } elseif ($minutes > 0) {
                                            echo $minutes . "m";
                                        } else {
                                            echo "< 1m";
                                        }
                                    } else {
                                        echo '<span class="text-muted">Aktif</span>';
                                    }
                                    ?>
                                </td>
                                <td><?= htmlspecialchars($log['ip_address']) ?></td>
                                <td class="text-center">
                                    <span class="badge bg-<?= 
                                        $log['status'] === 'success' ? 'success' : 
                                        ($log['status'] === 'logout' ? 'secondary' : 
                                        ($log['status'] === 'timeout' ? 'warning' : 'danger')) ?>">
                                        <?= $log['status'] === 'timeout' ? 'Timeout' : ucfirst($log['status']) ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php elseif (!$is_authenticated): ?>
                <div class="alert alert-warning text-center">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Login diperlukan</strong><br>
                    Silakan login terlebih dahulu untuk melihat riwayat login Anda.
                </div>
                <?php elseif (!isset($user_context['user_id'])): ?>
                <div class="alert alert-info text-center">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>Data user tidak lengkap</strong><br>
                    Session user tidak valid. Silakan login ulang.
                </div>
                <?php else: ?>
                <div class="text-center text-muted py-4">
                    <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                    <p class="mt-2">Belum ada riwayat login untuk akun Anda</p>
                    <small class="text-muted">User ID: <?= $user_context['user_id'] ?? 'Unknown' ?></small>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if (strtolower($user_context['role']) === 'admin'): ?>
        <!-- All Users Login History (Admin Only) -->
        <div class="col-12">
            <div class="settings-card">
                <h5 class="settings-header">
                    <i class="bi bi-people me-2"></i>Riwayat Login Semua User (50 Terakhir)
                </h5>
                
                <?php if (!empty($all_login_history)): ?>
                <!-- Quick Stats -->
                <div class="row mb-3">
                    <div class="col-md-3">
                        <div class="text-center p-2 bg-primary bg-opacity-10 rounded">
                            <h6 class="mb-1 text-primary"><?= count($all_login_history) ?></h6>
                            <small class="text-muted">Total Records</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-2 bg-success bg-opacity-10 rounded">
                            <h6 class="mb-1 text-success"><?= count(array_filter($all_login_history, fn($log) => $log['status'] === 'success')) ?></h6>
                            <small class="text-muted">Login Berhasil</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-2 bg-secondary bg-opacity-10 rounded">
                            <h6 class="mb-1 text-secondary"><?= count(array_filter($all_login_history, fn($log) => $log['status'] === 'logout')) ?></h6>
                            <small class="text-muted">Logout</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-2 bg-danger bg-opacity-10 rounded">
                            <h6 class="mb-1 text-danger"><?= count(array_filter($all_login_history, fn($log) => $log['status'] === 'failed')) ?></h6>
                            <small class="text-muted">Login Gagal</small>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Nama Lengkap</th>
                                <th>Waktu Login</th>
                                <th>Waktu Logout</th>
                                <th>Waktu Kerja</th>
                                <th>IP Address</th>
                                <th class="text-center">Status</th>
                                <th>Pesan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($all_login_history as $log): ?>
                            <tr>
                                <td>
                                    <strong><?= htmlspecialchars($log['username']) ?></strong>
                                </td>
                                <td><?= htmlspecialchars($log['nama_lengkap']) ?></td>
                                <td><?= date('d/m/Y H:i:s', strtotime($log['login_time'])) ?></td>
                                <td><?= $log['logout_time'] ? date('d/m/Y H:i:s', strtotime($log['logout_time'])) : '-' ?></td>
                                <td>
                                    <?php 
                                    if ($log['logout_time'] && $log['login_time']) {
                                        $login_dt = new DateTime($log['login_time']);
                                        $logout_dt = new DateTime($log['logout_time']);
                                        $diff = $login_dt->diff($logout_dt);
                                        
                                        $hours = $diff->h + ($diff->days * 24);
                                        $minutes = $diff->i;
                                        
                                        if ($hours > 0) {
                                            echo '<span class="badge bg-info">' . $hours . "j " . $minutes . "m" . '</span>';
                                        } elseif ($minutes > 0) {
                                            echo '<span class="badge bg-info">' . $minutes . "m" . '</span>';
                                        } else {
                                            echo '<span class="badge bg-light text-dark">< 1m</span>';
                                        }
                                    } else {
                                        echo '<span class="badge bg-success">Aktif</span>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <code><?= htmlspecialchars($log['ip_address']) ?></code>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-<?= 
                                        $log['status'] === 'success' ? 'success' : 
                                        ($log['status'] === 'logout' ? 'secondary' : 
                                        ($log['status'] === 'timeout' ? 'warning' : 'danger')) ?>">
                                        <?= $log['status'] === 'timeout' ? 'Timeout' : ucfirst($log['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <small class="text-muted"><?= htmlspecialchars($log['message'] ?? '') ?></small>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-3">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Menampilkan 50 aktivitas login terakhir dari semua user. Data diurutkan dari yang terbaru.
                    </small>
                </div>
                
                <?php else: ?>
                <div class="text-center text-muted py-4">
                    <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                    <p class="mt-2">Belum ada riwayat login sistem</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Add Tahapan -->
<div class="modal fade" id="addTahapanModal" tabindex="-1" aria-labelledby="addTahapanModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="tahapan_action" value="add">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="addTahapanModalLabel">
                        <i class="bi bi-plus-circle me-2"></i>Tambah Tahapan Evaluasi
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="add_nama_tahapan" class="form-label">Nama Tahapan</label>
                        <input type="text" class="form-control" id="add_nama_tahapan" name="nama_tahapan" 
                               placeholder="Contoh: Pengisian Data Umum" required maxlength="255">
                        <div class="form-text">Masukkan nama tahapan evaluasi yang unik</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Tahapan -->
<div class="modal fade" id="editTahapanModal" tabindex="-1" aria-labelledby="editTahapanModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="tahapan_action" value="edit">
                <input type="hidden" name="tahapan_id" id="edit_tahapan_id">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title" id="editTahapanModalLabel">
                        <i class="bi bi-pencil me-2"></i>Edit Tahapan Evaluasi
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_nama_tahapan" class="form-label">Nama Tahapan</label>
                        <input type="text" class="form-control" id="edit_nama_tahapan" name="nama_tahapan" 
                               required maxlength="255">
                        <div class="form-text">Masukkan nama tahapan evaluasi yang unik</div>
                    </div>
                    <div class="alert alert-warning border-0" style="border-radius: 6px;">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Perhatian:</strong> Perubahan nama tahapan akan mempengaruhi data jadwal evaluasi yang menggunakan tahapan ini.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-check-circle me-1"></i>Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Password validation and role change warning
document.addEventListener('DOMContentLoaded', function() {
    const newPassword = document.getElementById('new_password');
    const confirmPassword = document.getElementById('confirm_password');
    const roleSelect = document.getElementById('level_id');
    const originalRole = roleSelect ? roleSelect.value : '';
    
    function validatePassword() {
        if (newPassword && confirmPassword) {
            if (newPassword.value !== confirmPassword.value) {
                confirmPassword.setCustomValidity('Password tidak cocok');
            } else {
                confirmPassword.setCustomValidity('');
            }
        }
    }
    
    // Role change warning
    function checkRoleChange() {
        if (roleSelect && roleSelect.value !== originalRole) {
            if (!confirm('Mengubah role akan mempengaruhi akses sistem Anda. Apakah Anda yakin ingin melanjutkan?')) {
                roleSelect.value = originalRole;
                return false;
            }
        }
        return true;
    }
    
    // Form submission validation
    document.getElementById('updateProfileForm').addEventListener('submit', function(e) {
        if (!checkRoleChange()) {
            e.preventDefault();
            return false;
        }
    });
    
    if (newPassword && confirmPassword) {
        newPassword.addEventListener('change', validatePassword);
        confirmPassword.addEventListener('keyup', validatePassword);
    }
    
    if (roleSelect) {
        roleSelect.addEventListener('change', function() {
            if (this.value !== originalRole) {
                this.style.borderColor = '#ffc107';
                this.style.backgroundColor = '#fff3cd';
            } else {
                this.style.borderColor = '';
                this.style.backgroundColor = '';
            }
        });
    }
});

// Function to populate edit tahapan modal
function editTahapan(id, namaTahapan) {
    console.log('Edit tahapan:', id, namaTahapan);
    document.getElementById('edit_tahapan_id').value = id;
    document.getElementById('edit_nama_tahapan').value = namaTahapan;
}
</script>

<?php
// Include footer
include_once __DIR__ . '/../footer.php';
?>
