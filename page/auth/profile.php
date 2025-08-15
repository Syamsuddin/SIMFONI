<?php
/**
 * SIMFONI - profile.php
 * 
 * Authentication module - profile.
 * 
 * @filename    profile.php
 * @description Authentication module - profile
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

// Variables $db, $auth, $is_authenticated sudah tersedia dari header.php jika melalui routing
// Jika akses langsung, perlu include manual
if (!isset($db)) {
    require_once __DIR__ . '/../../lib/config.php';
    require_once __DIR__ . '/../../lib/role_auth.php';
    
    // Initialize auth instance if database is available
    $auth = null;
    if (isset($db) && $db !== null) {
        try {
            $auth = new RoleBasedAuth($db);
        } catch (Exception $e) {
            error_log("Auth initialization error: " . $e->getMessage());
        }
    }
}

// Require authentication
$user_context = null;
$user_id = null;

if ($auth) {
    $auth->requireAuth();
    $user_context = $auth->getCurrentUserContext();
    $user_id = $_SESSION['user_id'] ?? null;
} else {
    // If no auth available, redirect to login
    header('Location: ?page=login&error=database_unavailable');
    exit;
}

// Get detailed user information
$user_details = null;
$error_message = '';
if ($db && $user_id) {
    try {
        $stmt = $db->prepare("
            SELECT u.*, 
                   DATE_FORMAT(u.created_at, '%d/%m/%Y %H:%i') as created_formatted,
                   DATE_FORMAT(u.updated_at, '%d/%m/%Y %H:%i') as updated_formatted
            FROM users u 
            WHERE u.id = ?
        ");
        $stmt->execute([$user_id]);
        $user_details = $stmt->fetch();
    } catch (Exception $e) {
        $error_message = "Error loading user details: " . $e->getMessage();
    }
}

// Get user roles detail using the new view system
$user_roles = [];
$roles_error = '';
if ($db && $user_id) {
    try {
        // Use the new v_user_context_resolution view instead of deprecated tables
        $stmt = $db->prepare("
            SELECT 
                primary_role as role_code,
                uk_nama_opd, nama_unit_kearsipan, unit_kearsipan_id,
                up_nama_opd, nama_unit_pengolah, unit_pengolah_id,
                auditor_opd_names,
                username, nama_lengkap
            FROM v_user_context_resolution 
            WHERE user_id = ?
        ");
        $stmt->execute([$user_id]);
        $context = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($context) {
            // Create role description based on role_code
            $role_descriptions = [
                'ADMIN' => 'Administrator',
                'PJ_UK' => 'Penanggung Jawab Unit Kearsipan',
                'PJ_UP' => 'Penanggung Jawab Unit Pengolah',
                'AUDITOR' => 'Auditor'
            ];
            
            // Create a single role entry based on the user's primary role
            $role_entry = [
                'source_table' => 'v_user_context_resolution',
                'role_code' => $context['role_code'],
                'role_description' => $role_descriptions[$context['role_code']] ?? $context['role_code'],
                'entity_type' => 'opd',
                'is_active' => 1,
                'assigned_at' => date('Y-m-d H:i:s'),
                'uk_count' => null,
                'up_count' => null
            ];
            
            // Add role-specific information
            switch ($context['role_code']) {
                case 'PJ_UK':
                    $role_entry['nama_opd'] = $context['uk_nama_opd'];
                    $role_entry['nama_unit_kearsipan'] = $context['nama_unit_kearsipan'];
                    $role_entry['entity_id'] = $context['unit_kearsipan_id'];
                    break;
                    
                case 'PJ_UP':
                    $role_entry['nama_opd'] = $context['up_nama_opd'];
                    $role_entry['nama_unit_pengolah'] = $context['nama_unit_pengolah'];
                    $role_entry['entity_id'] = $context['unit_pengolah_id'];
                    break;
                    
                case 'AUDITOR':
                    $role_entry['assigned_opd_names'] = $context['auditor_opd_names'];
                    $role_entry['assignment_summary'] = 'Multiple OPD assignments';
                    break;
                    
                default:
                    // Admin or other roles
                    $role_entry['nama_opd'] = 'System Wide Access';
                    break;
            }
            
            $user_roles[] = $role_entry;
        }
        
    } catch (Exception $e) {
        $roles_error = $e->getMessage();
    }
}

// Get recent login history
$login_history = [];
$history_error = '';
if ($db && $user_id) {
    try {
        $stmt = $db->prepare("
            SELECT event_type, event_details, ip_address, user_agent, created_at,
                   DATE_FORMAT(created_at, '%d/%m/%Y %H:%i:%s') as formatted_time
            FROM security_logs 
            WHERE user_id = ? AND event_type IN ('login_success', 'logout', 'context_switch')
            ORDER BY created_at DESC 
            LIMIT 10
        ");
        $stmt->execute([$user_id]);
        $login_history = $stmt->fetchAll();
    } catch (Exception $e) {
        $history_error = $e->getMessage();
    }
}

// Page title and breadcrumb
$page_title = "Profil Pengguna";
?>

<style>
.profile-avatar {
    width: 120px;
    height: 120px;
    background: linear-gradient(135deg, #007bff, #0056b3);
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    color: white;
    font-size: 3rem;
    font-weight: bold;
    margin: 0 auto 1rem;
}
.role-badge {
    font-size: 0.875rem;
    padding: 0.5rem 1rem;
}
.info-card .list-group-item {
    border: none;
    padding: 0.75rem 0;
    border-bottom: 1px solid #eee;
}
.info-card .list-group-item:last-child {
    border-bottom: none;
}
.activity-item {
    border-left: 3px solid #007bff;
    padding-left: 1rem;
    margin-bottom: 1rem;
}
.activity-item.logout {
    border-left-color: #dc3545;
}
.activity-item.context_switch {
    border-left-color: #28a745;
}
</style>

<!-- Breadcrumb -->
<div class="container-fluid px-4 pt-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="?page=w3z8rpqd">Beranda</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= $page_title ?></li>
        </ol>
    </nav>

    <!-- Error Message -->
    <?php if ($error_message): ?>
        <div class="alert alert-danger" role="alert">
            <i class="material-icons align-middle">error</i>
            <?= htmlspecialchars($error_message) ?>
        </div>
    <?php endif; ?>

        <div class="row">
            <!-- Profile Card -->
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <?php if ($user_context): ?>
                            <div class="profile-avatar">
                                <?= strtoupper(substr($user_context['nama_lengkap'], 0, 2)) ?>
                            </div>
                            
                            <h4 class="card-title"><?= htmlspecialchars($user_context['nama_lengkap']) ?></h4>
                            <p class="text-muted">@<?= htmlspecialchars($user_context['username']) ?></p>
                            
                            <div class="mb-3">
                                <span class="badge bg-primary role-badge">
                                    <i class="material-icons" style="font-size: 1rem; vertical-align: middle;">
                                        <?php
                                        switch($user_context['role']) {
                                            case 'ADMIN': echo 'admin_panel_settings'; break;
                                            case 'PJ_UK': echo 'folder_special'; break;
                                            case 'PJ_UP': echo 'assignment'; break;
                                            case 'AUDITOR': echo 'fact_check'; break;
                                            default: echo 'person'; break;
                                        }
                                        ?>
                                    </i>
                                    <?= htmlspecialchars($user_context['role']) ?>
                                </span>
                            </div>

                            <?php if (isset($user_context['scoped_data']['nama_opd'])): ?>
                                <p class="text-muted">
                                    <i class="material-icons align-middle">business</i>
                                    <?= htmlspecialchars($user_context['scoped_data']['nama_opd']) ?>
                                </p>
                            <?php endif; ?>

                            <div class="d-grid gap-2">
                                <a href="?page=chpwdmnu" class="btn btn-outline-primary">
                                    <i class="material-icons">lock</i>
                                    Ubah Password
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <i class="material-icons align-middle">warning</i>
                                Data user tidak tersedia.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- User Information -->
            <div class="col-lg-8 mb-4">
                <div class="card info-card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="material-icons align-middle">info</i>
                            Informasi Akun
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if ($user_details): ?>
                            <div class="list-group list-group-flush">
                                <div class="list-group-item d-flex justify-content-between">
                                    <strong>Username:</strong>
                                    <span><?= htmlspecialchars($user_details['username']) ?></span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between">
                                    <strong>Nama Lengkap:</strong>
                                    <span><?= htmlspecialchars($user_details['nama_lengkap']) ?></span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between">
                                    <strong>Status:</strong>
                                    <span class="badge bg-<?= $user_details['status'] === 'aktif' ? 'success' : 'secondary' ?>">
                                        <?= htmlspecialchars($user_details['status']) ?>
                                    </span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between">
                                    <strong>Dibuat:</strong>
                                    <span><?= htmlspecialchars($user_details['created_formatted'] ?: 'N/A') ?></span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between">
                                    <strong>Terakhir Update:</strong>
                                    <span><?= htmlspecialchars($user_details['updated_formatted'] ?: 'N/A') ?></span>
                                </div>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">Data user tidak dapat dimuat.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- User Roles -->
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="material-icons align-middle">assignment_ind</i>
                            Role & Assignment
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($user_roles)): ?>
                            <?php foreach ($user_roles as $role): ?>
                                <div class="border rounded p-3 mb-3">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div class="flex-grow-1">
                                            <!-- Baris 1: Role -->
                                            <div class="mb-2">
                                                <i class="material-icons" style="font-size: 1.2rem; vertical-align: middle; color: #007bff;">
                                                    <?php
                                                    switch($role['role_code']) {
                                                        case 'ADMIN': echo 'admin_panel_settings'; break;
                                                        case 'PJ_UK': echo 'folder_special'; break;
                                                        case 'PJ_UP': echo 'assignment'; break;
                                                        case 'AUDITOR': echo 'fact_check'; break;
                                                        default: echo 'person'; break;
                                                    }
                                                    ?>
                                                </i>
                                                <strong style="font-size: 1.1rem;"><?= htmlspecialchars($role['role_description']) ?></strong>
                                            </div>
                                            
                                            <!-- Baris 2: OPD -->
                                            <div class="mb-2">
                                                <i class="material-icons" style="font-size: 1rem; vertical-align: middle; color: #6c757d;">business</i>
                                                <strong>OPD:</strong>
                                                <?php
                                                if ($role['role_code'] === 'ADMIN') {
                                                    echo '<span class="text-success">Semua OPD</span>';
                                                } else {
                                                    echo htmlspecialchars((isset($role['nama_opd']) ? $role['nama_opd'] : '') ?: 'Tidak ditentukan');
                                                }
                                                ?>
                                            </div>
                                            
                                            <!-- Baris 3: UK -->
                                            <div class="mb-2">
                                                <i class="material-icons" style="font-size: 1rem; vertical-align: middle; color: #6c757d;">folder_special</i>
                                                <strong>UK:</strong>
                                                <?php
                                                if ($role['role_code'] === 'ADMIN') {
                                                    echo '<span class="text-success">Semua UK</span>';
                                                } elseif ($role['role_code'] === 'AUDITOR' && isset($role['uk_count'])) {
                                                    echo '<span class="text-info">' . $role['uk_count'] . ' UK</span>';
                                                } elseif ($role['role_code'] === 'PJ_UK') {
                                                    echo htmlspecialchars((isset($role['nama_unit_kearsipan']) ? $role['nama_unit_kearsipan'] : '') ?: 'UK yang ditanggungjawabi');
                                                } elseif ($role['role_code'] === 'PJ_UP') {
                                                    echo '<span class="text-muted">-</span>';
                                                } else {
                                                    echo htmlspecialchars((isset($role['nama_unit_kearsipan']) ? $role['nama_unit_kearsipan'] : '') ?: 'Tidak ditentukan');
                                                }
                                                ?>
                                            </div>
                                            
                                            <!-- Baris 4: UP -->
                                            <div class="mb-2">
                                                <i class="material-icons" style="font-size: 1rem; vertical-align: middle; color: #6c757d;">assignment</i>
                                                <strong>UP:</strong>
                                                <?php
                                                if ($role['role_code'] === 'ADMIN') {
                                                    echo '<span class="text-success">Semua UP</span>';
                                                } elseif ($role['role_code'] === 'AUDITOR' && isset($role['up_count'])) {
                                                    echo '<span class="text-info">' . $role['up_count'] . ' UP</span>';
                                                } elseif ($role['role_code'] === 'PJ_UP') {
                                                    echo htmlspecialchars((isset($role['nama_unit_pengolah']) ? $role['nama_unit_pengolah'] : '') ?: 'UP yang ditanggungjawabi');
                                                } elseif ($role['role_code'] === 'PJ_UK') {
                                                    echo '<span class="text-muted">-</span>';
                                                } else {
                                                    echo htmlspecialchars((isset($role['nama_unit_pengolah']) ? $role['nama_unit_pengolah'] : '') ?: 'Tidak ditentukan');
                                                }
                                                ?>
                                            </div>
                                            
                                            <!-- Assignment info -->
                                            <?php if (isset($role['assigned_at']) && $role['assigned_at']): ?>
                                                <div>
                                                    <small class="text-muted">
                                                        <i class="material-icons" style="font-size: 0.875rem;">schedule</i>
                                                        Ditugaskan: <?= date('d/m/Y H:i', strtotime($role['assigned_at'])) ?>
                                                    </small>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <div class="text-end">
                                            <span class="badge bg-success">Aktif</span>
                                            <?php if (isset($role['source_table'])): ?>
                                                <br><small class="text-muted"><?= ucfirst(str_replace('_', ' ', $role['source_table'])) ?></small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <i class="material-icons align-middle">warning</i>
                                Tidak ada role yang aktif.
                                <?php if (isset($roles_error) && !empty($roles_error)): ?>
                                    <br><small>Error: <?= htmlspecialchars($roles_error) ?></small>
                                <?php endif; ?>
                                <br><small class="text-muted">Role auditor harus ditugaskan melalui menu "Pembagian OPD Auditor" atau role lain melalui menu "Master User".</small>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="material-icons align-middle">history</i>
                            Aktivitas Terakhir
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($login_history)): ?>
                            <div style="max-height: 400px; overflow-y: auto;">
                                <?php foreach ($login_history as $activity): ?>
                                    <div class="activity-item <?= $activity['event_type'] ?>">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="mb-1">
                                                    <?php
                                                    switch($activity['event_type']) {
                                                        case 'login_success':
                                                            echo '<i class="material-icons" style="font-size: 1rem; color: #007bff;">login</i> Login Berhasil';
                                                            break;
                                                        case 'logout':
                                                            echo '<i class="material-icons" style="font-size: 1rem; color: #dc3545;">logout</i> Logout';
                                                            break;
                                                        case 'context_switch':
                                                            echo '<i class="material-icons" style="font-size: 1rem; color: #28a745;">swap_horiz</i> Switch Context';
                                                            break;
                                                        default:
                                                            echo htmlspecialchars($activity['event_type']);
                                                            break;
                                                    }
                                                    ?>
                                                </h6>
                                                <small class="text-muted">
                                                    <?= htmlspecialchars($activity['formatted_time']) ?> • 
                                                    IP: <?= htmlspecialchars($activity['ip_address']) ?>
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">
                                <i class="material-icons align-middle">info</i>
                                Tidak ada riwayat aktivitas.
                                <?php if (isset($history_error)): ?>
                                    <br><small>Error: <?= htmlspecialchars($history_error) ?></small>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
</div>
