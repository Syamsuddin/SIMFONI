<?php
/**
 * SIMFONI - log.php
 * 
 * Log System - Activity and Login History Management.
 * 
 * @filename    log.php
 * @description Log System - Activity and Login History Management
 * @author      Syams
 * @created     August 23, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.2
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

// Admin access required for this page
if (!$user_context || strtolower($user_context['role']) !== 'admin') {
    header('Location: /simfoni/?page=w3z8rpqd');
    exit;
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

// Pagination settings
$records_per_page = max(10, min(100, intval($_GET['per_page'] ?? 10))); // Allow 10-100 records per page
$current_page = max(1, intval($_GET['page_num'] ?? 1));
$offset = ($current_page - 1) * $records_per_page;

// Search parameters
$search_activity = trim($_GET['search_activity'] ?? '');
$search_login = trim($_GET['search_login'] ?? '');
$search_all_activity = trim($_GET['search_all_activity'] ?? '');
$search_all_login = trim($_GET['search_all_login'] ?? '');

// Get user activity logs with pagination and search
$user_activity_logs = [];
$user_activity_total = 0;
if ($db && isset($user_context['user_id'])) {
    try {
        // Count total records
        $count_sql = "SELECT COUNT(*) FROM activity_logs WHERE user_id = ?";
        $count_params = [$user_context['user_id']];
        
        if (!empty($search_activity)) {
            $count_sql .= " AND (menu_label LIKE ? OR module_path LIKE ? OR ip_address LIKE ?)";
            $search_param = '%' . $search_activity . '%';
            $count_params = array_merge($count_params, [$search_param, $search_param, $search_param]);
        }
        
        $count_stmt = $db->prepare($count_sql);
        $count_stmt->execute($count_params);
        $user_activity_total = $count_stmt->fetchColumn();
        
        // Get paginated records
        $sql = "SELECT al.*, u.nama_lengkap FROM activity_logs al 
                JOIN users u ON al.user_id = u.id 
                WHERE al.user_id = ?";
        $params = [$user_context['user_id']];
        
        if (!empty($search_activity)) {
            $sql .= " AND (al.menu_label LIKE ? OR al.module_path LIKE ? OR al.ip_address LIKE ?)";
            $search_param = '%' . $search_activity . '%';
            $params = array_merge($params, [$search_param, $search_param, $search_param]);
        }
        
        $sql .= " ORDER BY al.access_time DESC LIMIT ? OFFSET ?";
        $params = array_merge($params, [$records_per_page, $offset]);
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $user_activity_logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching user activity logs: " . $e->getMessage());
    }
}

// Get all users activity logs with pagination and search (Admin only)
$all_activity_logs = [];
$all_activity_total = 0;
if ($db && strtolower($user_context['role']) === 'admin') {
    try {
        // Count total records
        $count_sql = "SELECT COUNT(*) FROM activity_logs al JOIN users u ON al.user_id = u.id";
        $count_params = [];
        
        if (!empty($search_all_activity)) {
            $count_sql .= " WHERE (al.menu_label LIKE ? OR al.module_path LIKE ? OR al.ip_address LIKE ? OR u.username LIKE ? OR u.nama_lengkap LIKE ?)";
            $search_param = '%' . $search_all_activity . '%';
            $count_params = [$search_param, $search_param, $search_param, $search_param, $search_param];
        }
        
        $count_stmt = $db->prepare($count_sql);
        $count_stmt->execute($count_params);
        $all_activity_total = $count_stmt->fetchColumn();
        
        // Get paginated records
        $sql = "SELECT al.*, u.nama_lengkap, u.username FROM activity_logs al 
                JOIN users u ON al.user_id = u.id";
        $params = [];
        
        if (!empty($search_all_activity)) {
            $sql .= " WHERE (al.menu_label LIKE ? OR al.module_path LIKE ? OR al.ip_address LIKE ? OR u.username LIKE ? OR u.nama_lengkap LIKE ?)";
            $search_param = '%' . $search_all_activity . '%';
            $params = [$search_param, $search_param, $search_param, $search_param, $search_param];
        }
        
        $sql .= " ORDER BY al.access_time DESC LIMIT ? OFFSET ?";
        $params = array_merge($params, [$records_per_page, $offset]);
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $all_activity_logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching all activity logs: " . $e->getMessage());
    }
}

// Get user login history with pagination and search
$login_history = [];
$login_total = 0;
if ($db && isset($user_context['user_id'])) {
    try {
        // Count total records
        $count_sql = "SELECT COUNT(*) FROM login_logs WHERE user_id = ?";
        $count_params = [$user_context['user_id']];
        
        if (!empty($search_login)) {
            $count_sql .= " AND (ip_address LIKE ? OR status LIKE ?)";
            $search_param = '%' . $search_login . '%';
            $count_params = array_merge($count_params, [$search_param, $search_param]);
        }
        
        $count_stmt = $db->prepare($count_sql);
        $count_stmt->execute($count_params);
        $login_total = $count_stmt->fetchColumn();
        
        // Get paginated records
        $sql = "SELECT login_time, logout_time, ip_address, status FROM login_logs WHERE user_id = ?";
        $params = [$user_context['user_id']];
        
        if (!empty($search_login)) {
            $sql .= " AND (ip_address LIKE ? OR status LIKE ?)";
            $search_param = '%' . $search_login . '%';
            $params = array_merge($params, [$search_param, $search_param]);
        }
        
        $sql .= " ORDER BY login_time DESC LIMIT ? OFFSET ?";
        $params = array_merge($params, [$records_per_page, $offset]);
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $login_history = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching login history: " . $e->getMessage());
    }
}

// Get all users login history with pagination and search (Admin only)
$all_login_history = [];
$all_login_total = 0;
if ($db && strtolower($user_context['role']) === 'admin') {
    try {
        // Count total records
        $count_sql = "SELECT COUNT(*) FROM login_logs ll JOIN users u ON ll.user_id = u.id";
        $count_params = [];
        
        if (!empty($search_all_login)) {
            $count_sql .= " WHERE (ll.ip_address LIKE ? OR ll.status LIKE ? OR u.username LIKE ? OR u.nama_lengkap LIKE ?)";
            $search_param = '%' . $search_all_login . '%';
            $count_params = [$search_param, $search_param, $search_param, $search_param];
        }
        
        $count_stmt = $db->prepare($count_sql);
        $count_stmt->execute($count_params);
        $all_login_total = $count_stmt->fetchColumn();
        
        // Get paginated records
        $sql = "SELECT ll.login_time, ll.logout_time, ll.ip_address, ll.status, ll.message,
                       u.username, u.nama_lengkap 
                FROM login_logs ll 
                JOIN users u ON ll.user_id = u.id";
        $params = [];
        
        if (!empty($search_all_login)) {
            $sql .= " WHERE (ll.ip_address LIKE ? OR ll.status LIKE ? OR u.username LIKE ? OR u.nama_lengkap LIKE ?)";
            $search_param = '%' . $search_all_login . '%';
            $params = [$search_param, $search_param, $search_param, $search_param];
        }
        
        $sql .= " ORDER BY ll.login_time DESC LIMIT ? OFFSET ?";
        $params = array_merge($params, [$records_per_page, $offset]);
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $all_login_history = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching all login history: " . $e->getMessage());
    }
}

// Pagination helper function
function generatePagination($current_page, $total_records, $records_per_page, $search_param = '', $search_type = '') {
    $total_pages = ceil($total_records / $records_per_page);
    if ($total_pages <= 1) return '';
    
    $pagination = '<nav aria-label="Pagination"><ul class="pagination pagination-sm justify-content-center">';
    
    // Build base URL with common parameters
    $base_url = '?page=ls7k9m2qp&per_page=' . $records_per_page;
    if (!empty($search_param) && !empty($search_type)) {
        $base_url .= '&' . $search_type . '=' . urlencode($search_param);
    }
    
    // Previous button
    if ($current_page > 1) {
        $prev_page = $current_page - 1;
        $pagination .= '<li class="page-item"><a class="page-link" href="' . $base_url . '&page_num=' . $prev_page . '">Previous</a></li>';
    }
    
    // Page numbers
    $start_page = max(1, $current_page - 2);
    $end_page = min($total_pages, $current_page + 2);
    
    for ($i = $start_page; $i <= $end_page; $i++) {
        $active = ($i == $current_page) ? ' active' : '';
        $pagination .= '<li class="page-item' . $active . '"><a class="page-link" href="' . $base_url . '&page_num=' . $i . '">' . $i . '</a></li>';
    }
    
    // Next button
    if ($current_page < $total_pages) {
        $next_page = $current_page + 1;
        $pagination .= '<li class="page-item"><a class="page-link" href="' . $base_url . '&page_num=' . $next_page . '">Next</a></li>';
    }
    
    $pagination .= '</ul></nav>';
    return $pagination;
}

// Include header
include_once __DIR__ . '/../header.php';
?>

<style>
    /* Log System Header Styling */
    .log-system-header {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 25px;
    }
    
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
    .log-card {
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        margin-bottom: 20px;
        padding: 20px;
    }
    .log-header {
        color: #28a745;
        font-weight: 700;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid #e9ecef;
    }
    .stats-item {
        text-align: center;
        padding: 15px;
        border-radius: 8px;
        background: #f8f9fa;
        border: 1px solid #dee2e6;
    }
    
    /* Search and Pagination Styles */
    .search-form {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 20px;
    }
    
    .search-input {
        border-radius: 6px;
        border: 1px solid #ced4da;
        padding: 8px 12px;
        font-size: 0.9rem;
    }
    
    .search-input:focus {
        border-color: #28a745;
        box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
    }
    
    .search-btn {
        border-radius: 6px;
        padding: 8px 16px;
        font-size: 0.9rem;
        font-weight: 500;
    }
    
    .clear-btn {
        border-radius: 6px;
        padding: 8px 16px;
        font-size: 0.9rem;
        font-weight: 500;
        background: #6c757d;
        border-color: #6c757d;
    }
    
    .clear-btn:hover {
        background: #5a6268;
        border-color: #545b62;
    }
    
    .pagination-info {
        background: #e7f3ff;
        border: 1px solid #bee5eb;
        border-radius: 6px;
        padding: 10px 15px;
        margin-bottom: 15px;
        font-size: 0.9rem;
        color: #0c5460;
    }
    
    .pagination .page-link {
        color: #28a745;
        border-color: #dee2e6;
        padding: 6px 12px;
        font-size: 0.9rem;
    }
    
    .pagination .page-link:hover {
        color: #1e7e34;
        background-color: #e8f5e8;
        border-color: #28a745;
    }
    
    .pagination .page-item.active .page-link {
        background-color: #28a745;
        border-color: #28a745;
    }
    
    .records-per-page {
        margin-bottom: 15px;
    }
    
    .records-per-page select {
        border-radius: 6px;
        border: 1px solid #ced4da;
        padding: 5px 10px;
        font-size: 0.9rem;
    }
</style>

<div class="content-container">
    <!-- Header Section -->
    <div class="log-system-header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h3 class="mb-2">
                    <i class="bi bi-activity me-2"></i>
                    Log System
                </h3>
                <p class="mb-0">Monitoring aktivitas dan riwayat login dalam sistem SIMFONI</p>
            </div>
            <div class="text-end">
                <div class="badge bg-light text-dark fs-6 px-3 py-2">
                    <i class="bi bi-person-circle me-1"></i>
                    <?= htmlspecialchars($user_context['nama_lengkap'] ?? 'Admin') ?>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- User Activity Log -->
        <div class="col-12">
            <div class="log-card">
                <h5 class="log-header">
                    <i class="bi bi-activity me-2"></i>Log Aktivitas Saya
                </h5>
                
                <!-- Search Form -->
                <div class="search-form">
                    <form method="GET" class="row g-2 align-items-center">
                        <input type="hidden" name="page" value="ls7k9m2qp">
                        <div class="col-md-4">
                            <label class="form-label mb-1 small text-muted">Cari aktivitas:</label>
                            <input type="text" name="search_activity" class="form-control search-input" 
                                   placeholder="Menu, path, atau IP address..." 
                                   value="<?= htmlspecialchars($search_activity) ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label mb-1 small text-muted">&nbsp;</label>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-success search-btn">
                                    <i class="bi bi-search me-1"></i>Cari
                                </button>
                                <?php if (!empty($search_activity)): ?>
                                <a href="?page=ls7k9m2qp" class="btn btn-secondary clear-btn">
                                    <i class="bi bi-x-circle me-1"></i>Clear
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label mb-1 small text-muted">Records per page:</label>
                            <select name="per_page" class="form-select form-select-sm" style="width: auto; display: inline-block;">
                                <option value="10" <?= $records_per_page == 10 ? 'selected' : '' ?>>10</option>
                                <option value="25" <?= $records_per_page == 25 ? 'selected' : '' ?>>25</option>
                                <option value="50" <?= $records_per_page == 50 ? 'selected' : '' ?>>50</option>
                            </select>
                        </div>
                    </form>
                </div>
                
                <?php if ($user_activity_total > 0): ?>
                <!-- Pagination Info -->
                <div class="pagination-info">
                    <i class="bi bi-info-circle me-1"></i>
                    Menampilkan <?= $offset + 1 ?> - <?= min($offset + $records_per_page, $user_activity_total) ?> dari <?= $user_activity_total ?> total aktivitas
                    <?php if (!empty($search_activity)): ?>
                        <span class="badge bg-primary ms-2">Filtered by: "<?= htmlspecialchars($search_activity) ?>"</span>
                    <?php endif; ?>
                </div>
                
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
                
                <!-- Pagination -->
                <?= generatePagination($current_page, $user_activity_total, $records_per_page, $search_activity, 'search_activity') ?>
                
                <?php else: ?>
                <div class="alert alert-info border-0" style="border-radius: 6px;">
                    <i class="bi bi-info-circle me-2"></i>
                    <?php if (!empty($search_activity)): ?>
                        Tidak ada aktivitas yang ditemukan untuk pencarian "<?= htmlspecialchars($search_activity) ?>"
                    <?php else: ?>
                        Belum ada log aktivitas untuk akun Anda
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- All Users Activity Log (Admin Only) -->
        <div class="col-12">
            <div class="log-card">
                <h5 class="log-header">
                    <i class="bi bi-people me-2"></i>Log Aktivitas Semua User
                </h5>
                
                <!-- Search Form -->
                <div class="search-form">
                    <form method="GET" class="row g-2 align-items-center">
                        <input type="hidden" name="page" value="ls7k9m2qp">
                        <div class="col-md-4">
                            <label class="form-label mb-1 small text-muted">Cari aktivitas:</label>
                            <input type="text" name="search_all_activity" class="form-control search-input" 
                                   placeholder="User, menu, path, atau IP..." 
                                   value="<?= htmlspecialchars($search_all_activity) ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label mb-1 small text-muted">&nbsp;</label>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-success search-btn">
                                    <i class="bi bi-search me-1"></i>Cari
                                </button>
                                <?php if (!empty($search_all_activity)): ?>
                                <a href="?page=ls7k9m2qp" class="btn btn-secondary clear-btn">
                                    <i class="bi bi-x-circle me-1"></i>Clear
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label mb-1 small text-muted">Records per page:</label>
                            <select name="per_page" class="form-select form-select-sm" style="width: auto; display: inline-block;">
                                <option value="10" <?= $records_per_page == 10 ? 'selected' : '' ?>>10</option>
                                <option value="25" <?= $records_per_page == 25 ? 'selected' : '' ?>>25</option>
                                <option value="50" <?= $records_per_page == 50 ? 'selected' : '' ?>>50</option>
                            </select>
                        </div>
                    </form>
                </div>
                
                <?php if ($all_activity_total > 0): ?>
                <!-- Activity Statistics -->
                <div class="row mb-3">
                    <div class="col-md-3">
                        <div class="stats-item">
                            <small class="text-muted">Total Aktivitas</small>
                            <h6 class="mb-1 text-primary"><?= $all_activity_total ?></h6>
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
                
                <!-- Pagination Info -->
                <div class="pagination-info">
                    <i class="bi bi-info-circle me-1"></i>
                    Menampilkan <?= $offset + 1 ?> - <?= min($offset + $records_per_page, $all_activity_total) ?> dari <?= $all_activity_total ?> total aktivitas
                    <?php if (!empty($search_all_activity)): ?>
                        <span class="badge bg-primary ms-2">Filtered by: "<?= htmlspecialchars($search_all_activity) ?>"</span>
                    <?php endif; ?>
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
                
                <!-- Pagination -->
                <?= generatePagination($current_page, $all_activity_total, $records_per_page, $search_all_activity, 'search_all_activity') ?>
                
                <?php else: ?>
                <div class="alert alert-info border-0" style="border-radius: 6px;">
                    <i class="bi bi-info-circle me-2"></i>
                    <?php if (!empty($search_all_activity)): ?>
                        Tidak ada aktivitas yang ditemukan untuk pencarian "<?= htmlspecialchars($search_all_activity) ?>"
                    <?php else: ?>
                        Belum ada log aktivitas sistem
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- My Login History -->
        <div class="col-12">
            <div class="log-card">
                <h5 class="log-header">
                    <i class="bi bi-clock-history me-2"></i>Riwayat Login Saya
                </h5>
                
                <!-- Search Form -->
                <div class="search-form">
                    <form method="GET" class="row g-2 align-items-center">
                        <input type="hidden" name="page" value="ls7k9m2qp">
                        <div class="col-md-4">
                            <label class="form-label mb-1 small text-muted">Cari riwayat login:</label>
                            <input type="text" name="search_login" class="form-control search-input" 
                                   placeholder="IP address atau status..." 
                                   value="<?= htmlspecialchars($search_login) ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label mb-1 small text-muted">&nbsp;</label>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-success search-btn">
                                    <i class="bi bi-search me-1"></i>Cari
                                </button>
                                <?php if (!empty($search_login)): ?>
                                <a href="?page=ls7k9m2qp" class="btn btn-secondary clear-btn">
                                    <i class="bi bi-x-circle me-1"></i>Clear
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label mb-1 small text-muted">Records per page:</label>
                            <select name="per_page" class="form-select form-select-sm" style="width: auto; display: inline-block;">
                                <option value="10" <?= $records_per_page == 10 ? 'selected' : '' ?>>10</option>
                                <option value="25" <?= $records_per_page == 25 ? 'selected' : '' ?>>25</option>
                                <option value="50" <?= $records_per_page == 50 ? 'selected' : '' ?>>50</option>
                            </select>
                        </div>
                    </form>
                </div>
                
                <?php if ($login_total > 0): ?>
                <!-- Pagination Info -->
                <div class="pagination-info">
                    <i class="bi bi-info-circle me-1"></i>
                    Menampilkan <?= $offset + 1 ?> - <?= min($offset + $records_per_page, $login_total) ?> dari <?= $login_total ?> total riwayat login
                    <?php if (!empty($search_login)): ?>
                        <span class="badge bg-primary ms-2">Filtered by: "<?= htmlspecialchars($search_login) ?>"</span>
                    <?php endif; ?>
                </div>
                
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
                
                <!-- Pagination -->
                <?= generatePagination($current_page, $login_total, $records_per_page, $search_login, 'search_login') ?>
                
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
                <div class="alert alert-info border-0" style="border-radius: 6px;">
                    <i class="bi bi-info-circle me-2"></i>
                    <?php if (!empty($search_login)): ?>
                        Tidak ada riwayat login yang ditemukan untuk pencarian "<?= htmlspecialchars($search_login) ?>"
                    <?php else: ?>
                        Belum ada riwayat login untuk akun Anda
                    <?php endif; ?>
                    <small class="text-muted d-block mt-1">User ID: <?= $user_context['user_id'] ?? 'Unknown' ?></small>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- All Users Login History (Admin Only) -->
        <div class="col-12">
            <div class="log-card">
                <h5 class="log-header">
                    <i class="bi bi-people me-2"></i>Riwayat Login Semua User
                </h5>
                
                <!-- Search Form -->
                <div class="search-form">
                    <form method="GET" class="row g-2 align-items-center">
                        <input type="hidden" name="page" value="ls7k9m2qp">
                        <div class="col-md-4">
                            <label class="form-label mb-1 small text-muted">Cari riwayat login:</label>
                            <input type="text" name="search_all_login" class="form-control search-input" 
                                   placeholder="User, IP, atau status..." 
                                   value="<?= htmlspecialchars($search_all_login) ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label mb-1 small text-muted">&nbsp;</label>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-success search-btn">
                                    <i class="bi bi-search me-1"></i>Cari
                                </button>
                                <?php if (!empty($search_all_login)): ?>
                                <a href="?page=ls7k9m2qp" class="btn btn-secondary clear-btn">
                                    <i class="bi bi-x-circle me-1"></i>Clear
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label mb-1 small text-muted">Records per page:</label>
                            <select name="per_page" class="form-select form-select-sm" style="width: auto; display: inline-block;">
                                <option value="10" <?= $records_per_page == 10 ? 'selected' : '' ?>>10</option>
                                <option value="25" <?= $records_per_page == 25 ? 'selected' : '' ?>>25</option>
                                <option value="50" <?= $records_per_page == 50 ? 'selected' : '' ?>>50</option>
                            </select>
                        </div>
                    </form>
                </div>
                
                <?php if ($all_login_total > 0): ?>
                <!-- Quick Stats -->
                <div class="row mb-3">
                    <div class="col-md-3">
                        <div class="text-center p-2 bg-primary bg-opacity-10 rounded">
                            <h6 class="mb-1 text-primary"><?= $all_login_total ?></h6>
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
                
                <!-- Pagination Info -->
                <div class="pagination-info">
                    <i class="bi bi-info-circle me-1"></i>
                    Menampilkan <?= $offset + 1 ?> - <?= min($offset + $records_per_page, $all_login_total) ?> dari <?= $all_login_total ?> total riwayat login
                    <?php if (!empty($search_all_login)): ?>
                        <span class="badge bg-primary ms-2">Filtered by: "<?= htmlspecialchars($search_all_login) ?>"</span>
                    <?php endif; ?>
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
                
                <!-- Pagination -->
                <?= generatePagination($current_page, $all_login_total, $records_per_page, $search_all_login, 'search_all_login') ?>
                
                <div class="mt-3">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Data diurutkan dari yang terbaru. Gunakan pencarian untuk filter data spesifik.
                    </small>
                </div>
                
                <?php else: ?>
                <div class="alert alert-info border-0" style="border-radius: 6px;">
                    <i class="bi bi-info-circle me-2"></i>
                    <?php if (!empty($search_all_login)): ?>
                        Tidak ada riwayat login yang ditemukan untuk pencarian "<?= htmlspecialchars($search_all_login) ?>"
                    <?php else: ?>
                        Belum ada riwayat login sistem
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-submit form when records per page is changed
document.addEventListener('DOMContentLoaded', function() {
    const perPageSelects = document.querySelectorAll('select[name="per_page"]');
    
    perPageSelects.forEach(function(select) {
        select.addEventListener('change', function() {
            // Submit the parent form
            this.closest('form').submit();
        });
    });
    
    // Clear search functionality
    const clearButtons = document.querySelectorAll('.clear-btn');
    clearButtons.forEach(function(button) {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            // Get current per_page value
            const form = this.closest('.log-card').querySelector('form');
            const perPageValue = form.querySelector('select[name="per_page"]').value;
            // Redirect with only per_page parameter
            window.location.href = '?page=ls7k9m2qp&per_page=' + perPageValue;
        });
    });
    
    // Enhance search forms with Enter key submission
    const searchInputs = document.querySelectorAll('.search-input');
    searchInputs.forEach(function(input) {
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                this.closest('form').submit();
            }
        });
    });
    
    // Add loading state to search buttons
    const searchForms = document.querySelectorAll('.search-form form');
    searchForms.forEach(function(form) {
        form.addEventListener('submit', function() {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Loading...';
                submitBtn.disabled = true;
            }
        });
    });
});
</script>

<?php
// Include footer
include_once __DIR__ . '/../footer.php';
?>