<?php
/**
 * Login Page for SIMFONI Role-Based Authentication System
 */

require_once __DIR__ . '/../../lib/config.php';
require_once __DIR__ . '/../../lib/role_auth.php';

$auth = new RoleBasedAuth($conn);

// Redirect if already authenticated
if ($auth->isAuthenticated()) {
    header('Location: /simfoni/page/beranda.php');
    exit;
}

$error_message = '';
$success_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error_message = 'Username dan password harus diisi.';
    } else {
        $result = $auth->login($username, $password);
        
        if ($result['success']) {
            header('Location: ' . $result['redirect']);
            exit;
        } else {
            $error_message = $result['message'];
        }
    }
}

// Handle logout message
if (isset($_GET['logout']) && $_GET['logout'] === 'success') {
    $success_message = 'Anda telah berhasil logout.';
}

// Handle error messages from URL
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'session_expired':
            $error_message = 'Sesi Anda telah berakhir. Silakan login kembali.';
            break;
        case 'access_denied':
            $error_message = 'Akses ditolak. Silakan login dengan akun yang sesuai.';
            break;
        case 'invalid_credentials':
            $error_message = 'Username atau password tidak valid.';
            break;
        case 'account_inactive':
            $error_message = 'Akun Anda telah dinonaktifkan. Hubungi administrator.';
            break;
        case 'no_role':
            $error_message = 'Akun Anda belum memiliki role. Hubungi administrator.';
            break;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIMFONI</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    
    <!-- Custom CSS -->
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .login-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            backdrop-filter: blur(10px);
            overflow: hidden;
        }
        
        .login-header {
            background: linear-gradient(45deg, #4CAF50, #45a049);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        
        .login-body {
            padding: 2rem;
        }
        
        .form-floating > .form-control {
            border: 2px solid #e9ecef;
            border-radius: 15px;
            transition: all 0.3s ease;
        }
        
        .form-floating > .form-control:focus {
            border-color: #4CAF50;
            box-shadow: 0 0 0 0.2rem rgba(76, 175, 80, 0.25);
        }
        
        .btn-login {
            background: linear-gradient(45deg, #4CAF50, #45a049);
            border: none;
            border-radius: 15px;
            padding: 12px 30px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(76, 175, 80, 0.3);
        }
        
        .system-info {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 1.5rem;
            margin-top: 2rem;
        }
        
        .role-badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            margin: 0.25rem;
            background: linear-gradient(45deg, #2196F3, #1976D2);
            color: white;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 500;
        }
        
        .alert {
            border-radius: 15px;
            border: none;
        }
        
        .material-icons {
            vertical-align: middle;
        }
        
        @media (max-width: 768px) {
            .login-container {
                margin: 1rem;
                border-radius: 15px;
            }
            
            .login-header, .login-body {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-8">
                <div class="login-container">
                    <div class="row g-0">
                        <!-- Left Side - Login Form -->
                        <div class="col-md-6">
                            <div class="login-header">
                                <i class="material-icons" style="font-size: 3rem; margin-bottom: 1rem;">folder_special</i>
                                <h2 class="mb-0">SIMFONI</h2>
                                <p class="mb-0">Sistem Informasi Manajemen File<br>Organisasi & Arsip Nasional Indonesia</p>
                            </div>
                            
                            <div class="login-body">
                                <!-- Error Messages -->
                                <?php if ($error_message): ?>
                                    <div class="alert alert-danger d-flex align-items-center" role="alert">
                                        <i class="material-icons me-2">error</i>
                                        <div><?= htmlspecialchars($error_message) ?></div>
                                    </div>
                                <?php endif; ?>
                                
                                <!-- Success Messages -->
                                <?php if ($success_message): ?>
                                    <div class="alert alert-success d-flex align-items-center" role="alert">
                                        <i class="material-icons me-2">check_circle</i>
                                        <div><?= htmlspecialchars($success_message) ?></div>
                                    </div>
                                <?php endif; ?>
                                
                                <!-- Login Form -->
                                <form method="POST" action="" id="loginForm">
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" id="username" name="username" 
                                               placeholder="Username" required value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                                        <label for="username">
                                            <i class="material-icons me-2">person</i>Username
                                        </label>
                                    </div>
                                    
                                    <div class="form-floating mb-4">
                                        <input type="password" class="form-control" id="password" name="password" 
                                               placeholder="Password" required>
                                        <label for="password">
                                            <i class="material-icons me-2">lock</i>Password
                                        </label>
                                    </div>
                                    
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary btn-login">
                                            <i class="material-icons me-2">login</i>
                                            Masuk ke Sistem
                                        </button>
                                    </div>
                                </form>
                                
                                <!-- Additional Links -->
                                <div class="text-center mt-4">
                                    <p class="text-muted mb-0">
                                        <small>Lupa password? Hubungi administrator sistem</small>
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Right Side - System Information -->
                        <div class="col-md-6 d-none d-md-block">
                            <div style="padding: 2rem; background: #f8f9fa; height: 100%;">
                                <h4 class="mb-4">
                                    <i class="material-icons me-2">info</i>
                                    Informasi Sistem
                                </h4>
                                
                                <div class="mb-4">
                                    <h6><i class="material-icons me-2">security</i>Role-Based Access Control</h6>
                                    <p class="text-muted mb-3">Sistem menggunakan kontrol akses berdasarkan peran untuk keamanan data yang optimal.</p>
                                    
                                    <div>
                                        <span class="role-badge">
                                            <i class="material-icons me-1" style="font-size: 16px;">admin_panel_settings</i>
                                            Administrator
                                        </span>
                                        <span class="role-badge">
                                            <i class="material-icons me-1" style="font-size: 16px;">folder_special</i>
                                            PJ Unit Kearsipan
                                        </span>
                                        <span class="role-badge">
                                            <i class="material-icons me-1" style="font-size: 16px;">inventory_2</i>
                                            PJ Unit Pengolah
                                        </span>
                                        <span class="role-badge">
                                            <i class="material-icons me-1" style="font-size: 16px;">fact_check</i>
                                            Auditor
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <h6><i class="material-icons me-2">shield</i>Keamanan Sistem</h6>
                                    <ul class="list-unstyled text-muted">
                                        <li><i class="material-icons me-2" style="font-size: 16px;">check</i>Enkripsi password</li>
                                        <li><i class="material-icons me-2" style="font-size: 16px;">check</i>Session timeout otomatis</li>
                                        <li><i class="material-icons me-2" style="font-size: 16px;">check</i>Audit trail lengkap</li>
                                        <li><i class="material-icons me-2" style="font-size: 16px;">check</i>Proteksi brute force</li>
                                    </ul>
                                </div>
                                
                                <div class="mb-4">
                                    <h6><i class="material-icons me-2">computer</i>Persyaratan Sistem</h6>
                                    <ul class="list-unstyled text-muted">
                                        <li><i class="material-icons me-2" style="font-size: 16px;">web</i>Browser modern (Chrome, Firefox, Safari, Edge)</li>
                                        <li><i class="material-icons me-2" style="font-size: 16px;">javascript</i>JavaScript harus diaktifkan</li>
                                        <li><i class="material-icons me-2" style="font-size: 16px;">cookie</i>Cookies harus diizinkan</li>
                                    </ul>
                                </div>
                                
                                <div class="system-info">
                                    <small class="text-muted">
                                        <strong>SIMFONI v1.0</strong><br>
                                        Sistem Informasi Manajemen File Organisasi & Arsip Nasional Indonesia<br>
                                        &copy; <?= date('Y') ?> - Badan Arsip Daerah
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Login Form Enhancement -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const loginForm = document.getElementById('loginForm');
            const submitBtn = loginForm.querySelector('button[type="submit"]');
            
            loginForm.addEventListener('submit', function(e) {
                // Disable submit button to prevent double submission
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Memproses...';
                
                // Re-enable button after 3 seconds (in case of error)
                setTimeout(function() {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="material-icons me-2">login</i>Masuk ke Sistem';
                }, 3000);
            });
            
            // Auto-focus on username field
            document.getElementById('username').focus();
            
            // Clear error messages on input
            const inputs = loginForm.querySelectorAll('input');
            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    const alerts = document.querySelectorAll('.alert-danger');
                    alerts.forEach(alert => {
                        alert.style.opacity = '0.5';
                    });
                });
            });
        });
    </script>
</body>
</html>
