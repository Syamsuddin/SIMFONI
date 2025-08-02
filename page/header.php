<?php
/**
 * Header with Role-Based Authentication for SIMFONI
 * 
 * Author: SIMFONI Development Team
 * Version: 2.0 (Enhanced with Auth System)
 */

// Initialize authentication system
require_once __DIR__ . '/../lib/config.php';
require_once __DIR__ . '/../lib/role_auth.php';
require_once __DIR__ . '/../lib/menu_renderer.php';

$auth = new RoleBasedAuth($conn);

// Check authentication
if (!$auth->isAuthenticated()) {
    header('Location: /simfoni/page/auth/login.php?error=session_expired');
    exit;
}

// Get user context
$user_context = $auth->getCurrentUserContext();
if (!$user_context) {
    header('Location: /simfoni/page/auth/login.php?error=no_role');
    exit;
}

// Initialize menu renderer
$menuRenderer = new MenuRenderer($conn, $user_context);

// Get current OPD info for display
$current_opd_id = $auth->getCurrentOPDId();
$current_opd_name = '';
if ($current_opd_id) {
    $stmt = $conn->prepare("SELECT nama_opd FROM opd WHERE id = ?");
    $stmt->execute([$current_opd_id]);
    $opd = $stmt->fetch(PDO::FETCH_ASSOC);
    $current_opd_name = $opd['nama_opd'] ?? '';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistem Informasi Manajemen File Organisasi & Arsip Nasional Indonesia"/>
    <meta name="author" content="SIMFONI Development Team"/>
    <title>SIMFONI - Sistem Informasi Manajemen File Organisasi & Arsip Nasional Indonesia</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="/simfoni/inc/css/simfoni.css" rel="stylesheet">
    
    <style>
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .user-context {
            font-size: 0.875rem;
            opacity: 0.9;
        }
        
        .role-badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
            border-radius: 0.375rem;
        }
        
        .context-switcher {
            background: rgba(255,255,255,0.1);
            border-radius: 0.5rem;
            padding: 1rem;
            margin-bottom: 1rem;
        }
        
        .context-switcher .form-label {
            color: white;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }
        
        .nav-link.active {
            background-color: rgba(255,255,255,0.2) !important;
            border-radius: 0.375rem;
        }
        
        .dropdown-item.active {
            background-color: var(--bs-primary);
        }
        
        .material-icons {
            vertical-align: middle;
            font-size: 1.2rem;
        }
        
        .navbar-nav .material-icons {
            font-size: 1rem;
        }
        
        .header-image {
            width: 100%;
            height: 120px;
            object-fit: cover;
        }
        
        .wrapper {
            min-height: 100vh;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- Header Image -->
        <header>
            <div class="bg-white shadow-sm">
                <img src="/simfoni/img/header.jpg" class="header-image img-fluid" alt="Header SIMFONI ARSIP" 
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                <div class="bg-primary text-white text-center py-3" style="display: none;">
                    <h3><i class="material-icons me-2">folder_special</i>SIMFONI</h3>
                    <p class="mb-0">Sistem Informasi Manajemen File Organisasi & Arsip Nasional Indonesia</p>
                </div>
            </div>
        </header>
        
        <!-- Navigation Bar -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
            <div class="container-fluid">
                <!-- Mobile toggle -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <!-- Dynamic Menu Navigation -->
                    <?= $menuRenderer->generateNavigation() ?>
                    
                    <!-- User Info & Actions -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Context Info (for non-admin users) -->
                        <?php if ($user_context['role'] !== 'ADMIN' && $user_context['scoped_data']): ?>
                        <li class="nav-item d-none d-lg-block">
                            <span class="navbar-text user-context me-3">
                                <i class="material-icons me-1">business</i>
                                <?= htmlspecialchars($user_context['scoped_data']['nama_opd'] ?? $current_opd_name) ?>
                                <?php if (isset($user_context['scoped_data']['nama_unit'])): ?>
                                    <br><small><i class="material-icons me-1" style="font-size: 0.8rem;">domain</i>
                                    <?= htmlspecialchars($user_context['scoped_data']['nama_unit']) ?></small>
                                <?php endif; ?>
                            </span>
                        </li>
                        <?php endif; ?>
                        
                        <!-- User Dropdown -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" 
                               role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="material-icons me-2">account_circle</i>
                                <div class="d-flex flex-column text-start">
                                    <span><?= htmlspecialchars($user_context['nama_lengkap']) ?></span>
                                    <small class="role-badge bg-light text-dark">
                                        <?= $user_context['role'] ?>
                                    </small>
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><h6 class="dropdown-header">
                                    <i class="material-icons me-2">info</i>Informasi Akun
                                </h6></li>
                                
                                <li><span class="dropdown-item-text">
                                    <strong>Role:</strong> <?= $user_context['role'] ?><br>
                                    <?php if ($user_context['scoped_data']): ?>
                                        <strong>OPD:</strong> <?= htmlspecialchars($user_context['scoped_data']['nama_opd'] ?? $current_opd_name) ?><br>
                                        <?php if (isset($user_context['scoped_data']['nama_unit'])): ?>
                                            <strong>Unit:</strong> <?= htmlspecialchars($user_context['scoped_data']['nama_unit']) ?>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <strong>Akses:</strong> Administrator Global
                                    <?php endif; ?>
                                </span></li>
                                
                                <li><hr class="dropdown-divider"></li>
                                
                                <!-- Context Switcher dalam dropdown untuk mobile -->
                                <?php if ($user_context['can_switch_context'] && count($user_context['available_opd']) > 1): ?>
                                <li class="d-lg-none">
                                    <div class="px-3 py-2">
                                        <label class="form-label small">OPD yang diakses:</label>
                                        <select class="form-select form-select-sm" id="mobileOpdSwitcher">
                                            <?php foreach ($user_context['available_opd'] as $opd): ?>
                                            <option value="<?= $opd['opd_id'] ?>" 
                                                    <?= ($opd['opd_id'] == $current_opd_id) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($opd['nama_opd']) ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </li>
                                <li class="d-lg-none"><hr class="dropdown-divider"></li>
                                <?php endif; ?>
                                
                                <li><a class="dropdown-item" href="/simfoni/page/beranda.php">
                                    <i class="material-icons me-2">dashboard</i>Dashboard
                                </a></li>
                                
                                <li><a class="dropdown-item" href="#" onclick="showUserProfile()">
                                    <i class="material-icons me-2">person</i>Profil Saya
                                </a></li>
                                
                                <li><hr class="dropdown-divider"></li>
                                
                                <li><a class="dropdown-item text-danger" href="/simfoni/page/auth/logout.php">
                                    <i class="material-icons me-2">logout</i>Keluar Sistem
                                </a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        
        <!-- Context Switcher for Desktop (for auditors/admins with multi-OPD access) -->
        <?php if ($user_context['can_switch_context'] && count($user_context['available_opd']) > 1): ?>
        <div class="container-fluid py-2 bg-light border-bottom d-none d-lg-block">
            <div class="row">
                <div class="col-md-4">
                    <?= $menuRenderer->generateContextSwitcher() ?>
                </div>
                <div class="col-md-8 text-end align-self-end">
                    <small class="text-muted">
                        <i class="material-icons me-1" style="font-size: 1rem;">info</i>
                        Anda dapat mengubah konteks OPD yang sedang diakses
                    </small>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Main Content Container -->
        <div class="container-fluid mt-4">
            
            <!-- Breadcrumb Container -->
            <div id="breadcrumb-container"></div>
            
            <!-- Alert Container for System Messages -->
            <div id="alert-container"></div>

        <!-- JavaScript Libraries -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.all.min.js"></script>
        
        <!-- Custom JavaScript -->
        <script>
            // Global SIMFONI object
            window.SIMFONI = {
                user: {
                    id: <?= $_SESSION['user_id'] ?>,
                    role: '<?= $user_context['role'] ?>',
                    name: '<?= htmlspecialchars($user_context['nama_lengkap']) ?>',
                    opd_id: <?= $current_opd_id ?: 'null' ?>,
                    can_switch_context: <?= $user_context['can_switch_context'] ? 'true' : 'false' ?>
                },
                baseUrl: '/simfoni'
            };
            
            // Mobile context switcher handler
            $(document).ready(function() {
                $('#mobileOpdSwitcher').on('change', function() {
                    const opd_id = $(this).val();
                    switchOPDContext(opd_id);
                });
            });
            
            // Context switching function
            function switchOPDContext(opd_id) {
                if (!opd_id) return;
                
                fetch('/simfoni/lib/switch_context.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({opd_id: parseInt(opd_id)})
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Konteks Berhasil Diubah',
                            text: 'Konteks OPD telah berhasil dialihkan ke: ' + data.current_opd.nama_opd,
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal Mengubah Konteks',
                            text: data.message
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Terjadi Kesalahan',
                        text: 'Gagal mengubah konteks OPD. Silakan coba lagi.'
                    });
                });
            }
            
            // Show user profile modal
            function showUserProfile() {
                Swal.fire({
                    title: 'Profil Pengguna',
                    html: `
                        <div class="text-start">
                            <p><strong>Nama Lengkap:</strong> <?= htmlspecialchars($user_context['nama_lengkap']) ?></p>
                            <p><strong>Username:</strong> <?= htmlspecialchars($user_context['username']) ?></p>
                            <p><strong>Role:</strong> <?= $user_context['role'] ?></p>
                            <?php if ($user_context['scoped_data']): ?>
                            <p><strong>OPD:</strong> <?= htmlspecialchars($user_context['scoped_data']['nama_opd'] ?? $current_opd_name) ?></p>
                            <?php if (isset($user_context['scoped_data']['nama_unit'])): ?>
                            <p><strong>Unit:</strong> <?= htmlspecialchars($user_context['scoped_data']['nama_unit']) ?></p>
                            <?php endif; ?>
                            <?php endif; ?>
                            <p><strong>Login:</strong> <?= date('d/m/Y H:i', $_SESSION['login_time'] ?? time()) ?></p>
                        </div>
                    `,
                    icon: 'info',
                    confirmButtonText: 'Tutup'
                });
            }
            
            // Show alerts
            function showAlert(type, message, title = '') {
                const alertContainer = document.getElementById('alert-container');
                const alertId = 'alert-' + Date.now();
                
                const alertHtml = `
                    <div class="alert alert-${type} alert-dismissible fade show" role="alert" id="${alertId}">
                        ${title ? '<strong>' + title + '</strong><br>' : ''}
                        ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                `;
                
                alertContainer.insertAdjacentHTML('beforeend', alertHtml);
                
                // Auto-remove after 5 seconds
                setTimeout(() => {
                    const alert = document.getElementById(alertId);
                    if (alert) {
                        const bsAlert = new bootstrap.Alert(alert);
                        bsAlert.close();
                    }
                }, 5000);
            }
        </script>
