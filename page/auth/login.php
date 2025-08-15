<?php
/**
 * SIMFONI - login.php
 * 
 * Authentication module - login.
 * 
 * @filename    login.php
 * @description Authentication module - login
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

// Initialize message variables
if (!isset($error_message)) {
    $error_message = '';
}
$success_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Debug logging
    error_log("LOGIN ATTEMPT: username=$username, auth_available=" . ($auth ? 'yes' : 'no') . ", db_available=" . ($db ? 'yes' : 'no'));
    
    if (empty($username) || empty($password)) {
        $error_message = 'Username dan password harus diisi.';
        error_log("LOGIN ERROR: Empty credentials");
    } elseif ($auth === null) {
        $error_message = 'Terjadi kesalahan sistem. Database tidak tersedia.';
        error_log("LOGIN ERROR: Auth is null");
    } else {
        try {
            $result = $auth->login($username, $password);
            
            if ($result && isset($result['success']) && $result['success']) {
                error_log("LOGIN: Successful login for user: $username");
                
                // Check if headers already sent
                if (headers_sent($file, $line)) {
                    error_log("LOGIN: Headers already sent at $file:$line, using JavaScript redirect");
                    // Use JavaScript redirect as fallback
                    $success_message = 'Login berhasil! Mengalihkan ke beranda...';
                    $redirect_url = '/simfoni/index.php?page=w3z8rpqd';
                } else {
                    // Immediate redirect without showing form again
                    header('Location: /simfoni/index.php?page=w3z8rpqd');
                    exit();
                }
            } else {
                $error_message = $result['message'] ?? 'Login gagal';
                error_log("LOGIN ERROR: " . $error_message);
            }
        } catch (Exception $e) {
            error_log("LOGIN EXCEPTION: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine());
            error_log("LOGIN EXCEPTION TRACE: " . $e->getTraceAsString());
            $error_message = 'Terjadi kesalahan sistem. Silakan coba lagi.';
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
        case 'database_unavailable':
            $error_message = 'Database tidak tersedia. Pastikan server MySQL MAMP sedang berjalan.';
            break;
    }
}
?>

<style>
/* Modern Login Design */
.login-container {
    min-height: 70vh;
    background: transparent;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    margin: 20px 0;
    position: relative;
}

.login-card {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 24px;
    box-shadow: 
        0 30px 60px rgba(0, 0, 0, 0.12),
        0 20px 40px rgba(0, 0, 0, 0.08);
    max-width: 420px;
    width: 100%;
    overflow: hidden;
    animation: slideInScale 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    z-index: 1;
}

.login-header {
    padding: 1.5rem 2rem 1rem;
    text-align: center;
    background: transparent;
}

.login-logo {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
    animation: float 3s ease-in-out infinite;
}

.login-logo i {
    font-size: 2rem;
    color: white;
}

.login-header h4 {
    color: #2d3748;
    font-weight: 700;
    margin-bottom: 0.3rem;
    font-size: 1.5rem;
}

.login-header p {
    color: #718096;
    margin: 0;
    font-size: 0.95rem;
}

.login-body {
    padding: 0 2rem 1.5rem;
}

.form-group {
    margin-bottom: 1rem;
    position: relative;
}

.form-label {
    display: block;
    margin-bottom: 0.5rem;
    color: #4a5568;
    font-weight: 600;
    font-size: 0.9rem;
}

.form-input {
    width: 100%;
    padding: 0.8rem 1rem;
    border: 2px solid #e2e8f0;
    border-radius: 16px;
    background: #f8fafc;
    font-size: 1rem;
    transition: all 0.3s ease;
    box-sizing: border-box;
}

.form-input:focus {
    outline: none;
    border-color: #667eea;
    background: white;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    transform: translateY(-1px);
}

.form-input::placeholder {
    color: #a0aec0;
}

.btn-login {
    width: 100%;
    padding: 1rem;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 16px;
    color: white;
    font-size: 1.1rem;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
    position: relative;
    overflow: hidden;
}

.btn-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 35px rgba(102, 126, 234, 0.4);
    background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
}

.btn-login:active {
    transform: translateY(0);
}

.btn-login::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    transition: all 0.5s;
    transform: translate(-50%, -50%);
}

.btn-login:active::before {
    width: 300px;
    height: 300px;
}

.alert {
    border: none;
    border-radius: 16px;
    padding: 1.2rem;
    margin-bottom: 1.5rem;
    animation: slideInDown 0.5s ease-out;
    border-left: 4px solid;
}

.alert-success {
    background: linear-gradient(135deg, #f0fff4 0%, #c6f6d5 100%);
    color: #2f855a;
    border-left-color: #38a169;
}

.alert-danger {
    background: linear-gradient(135deg, #fff5f5 0%, #fed7d7 100%);
    color: #c53030;
    border-left-color: #e53e3e;
}

.alert-warning {
    background: linear-gradient(135deg, #fffaf0 0%, #feebc8 100%);
    color: #c05621;
    border-left-color: #ed8936;
}

.login-footer {
    text-align: center;
    padding-top: 1rem;
    border-top: 1px solid #e2e8f0;
    margin-top: 0.5rem;
}

.login-footer small {
    color: #718096;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

/* Enhanced Animations */
@keyframes slideInScale {
    0% {
        opacity: 0;
        transform: translateY(30px) scale(0.9);
    }
    100% {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

@keyframes slideInDown {
    0% {
        opacity: 0;
        transform: translateY(-20px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes float {
    0%, 100% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-10px);
    }
}

/* Loading State */
.btn-loading {
    position: relative;
    color: transparent !important;
}

.btn-loading::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 24px;
    height: 24px;
    margin: -12px 0 0 -12px;
    border: 3px solid rgba(255, 255, 255, 0.3);
    border-top-color: white;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Responsive Design */
@media (max-width: 768px) {
    .login-container {
        padding: 15px;
        margin: 15px 0;
    }
    
    .login-card {
        border-radius: 20px;
        margin: 0;
    }
    
    .login-header {
        padding: 1.2rem 1.5rem 0.8rem;
    }
    
    .login-body {
        padding: 0 1.5rem 1.2rem;
    }
    
    .login-logo {
        width: 50px;
        height: 50px;
    }
    
    .login-logo i {
        font-size: 1.5rem;
    }
    
    .login-header h4 {
        font-size: 1.3rem;
    }
}
</style>

<!-- Login Content -->
<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <div class="login-logo">
                <i class="material-icons">folder_shared</i>
            </div>
            <h4>Login SIMFONI</h4>
            <p>Sistem Informasi Pembinaan, Pelaporan dan Evaluasi Kearsipan</p>
        </div>
        
        <div class="login-body">
            <!-- Success Message -->
            <?php if ($success_message): ?>
                <div class="alert alert-success">
                    <i class="material-icons align-middle me-2">check_circle</i>
                    <?= htmlspecialchars($success_message) ?>
                </div>
            <?php endif; ?>

            <!-- Error Message -->
            <?php if ($error_message): ?>
                <div class="alert alert-danger">
                    <i class="material-icons align-middle me-2">error</i>
                    <?= $error_message ?>
                </div>
            <?php endif; ?>

            <!-- Database Status -->
            <?php if ($db === null): ?>
                <div class="alert alert-warning">
                    <i class="material-icons align-middle me-2">warning</i>
                    <strong>Peringatan:</strong> Koneksi database tidak tersedia. 
                    <br><small>Pastikan server database sudah berjalan.</small>
                </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form method="POST" id="loginForm" <?= $db === null ? 'disabled' : '' ?>>
                <div class="form-group">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-input" id="username" name="username" 
                           required autocomplete="username" placeholder="Masukkan username Anda"
                           <?= $db === null ? 'disabled' : '' ?>>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-input" id="password" name="password" 
                           required autocomplete="current-password" placeholder="Masukkan password Anda"
                           <?= $db === null ? 'disabled' : '' ?>>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn-login" <?= $db === null ? 'disabled' : '' ?>>
                        <i class="material-icons align-middle me-2">login</i>
                        <?= $db === null ? 'Database Tidak Tersedia' : 'Masuk Sistem' ?>
                    </button>
                </div>
            </form>

            <div class="login-footer">
                <small class="text-muted">
                    <i class="material-icons align-middle" style="font-size: 1rem;">info</i>
                    Gunakan username dan password yang telah diberikan
                </small>
            </div>
        </div>
    </div>
</div>

<script>
// Redirect on successful login (fallback if headers already sent)
<?php if (isset($redirect_url)): ?>
setTimeout(function() {
    window.location.href = '<?= $redirect_url ?>';
}, 2000); // 2 second delay to show success message
<?php endif; ?>

document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('loginForm');
    const submitBtn = loginForm.querySelector('button[type="submit"]');
    
    loginForm.addEventListener('submit', function(e) {
        const username = document.getElementById('username').value.trim();
        const password = document.getElementById('password').value;
        
        if (!username || !password) {
            e.preventDefault();
            alert('Username dan password harus diisi.');
            return;
        }
        
        // Show loading state
        const originalText = submitBtn.innerHTML;
        submitBtn.classList.add('btn-loading');
        submitBtn.disabled = true;
        
        // Reset on error (form will be reloaded anyway if successful)
        setTimeout(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.classList.remove('btn-loading');
            submitBtn.disabled = false;
        }, 3000);
    });
    
    // Add subtle animations on input focus
    const inputs = document.querySelectorAll('.form-input');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'translateY(-2px)';
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'translateY(0)';
        });
    });
});
</script>