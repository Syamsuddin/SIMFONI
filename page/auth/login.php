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
    require_once __DIR__ . '/../../lib/system_context.php';
    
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

// Get available years for dropdown
$available_years = [];
$current_active_year = null;
$systemContext = null;

if ($db !== null) {
    try {
        // Initialize system context
        $systemContext = new SystemContext($db);
        
        // Get all available years
        $available_years = $systemContext->getAllTahun();
        
        // Get current active year
        $current_active_year = $systemContext->getActiveTahun();
    } catch (Exception $e) {
        error_log("Error getting years: " . $e->getMessage());
    }
}

// Check for remember me cookies
$remembered_username = $_COOKIE['simfoni_remember_username'] ?? '';
$remembered_password = $_COOKIE['simfoni_remember_password'] ?? '';
$remember_me_checked = !empty($remembered_username) && !empty($remembered_password);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $selected_year_id = intval($_POST['tahun_id'] ?? 0);
    $remember_me = isset($_POST['remember_me']) && $_POST['remember_me'] === '1';
    
    // Debug logging
    error_log("LOGIN ATTEMPT: username=$username, selected_year_id=$selected_year_id, remember_me=" . ($remember_me ? 'yes' : 'no') . ", auth_available=" . ($auth ? 'yes' : 'no') . ", db_available=" . ($db ? 'yes' : 'no'));
    
    if (empty($username) || empty($password)) {
        $error_message = 'Username dan password harus diisi.';
        error_log("LOGIN ERROR: Empty credentials");
    } elseif ($selected_year_id <= 0) {
        $error_message = 'Silakan pilih tahun yang valid.';
        error_log("LOGIN ERROR: Invalid year selected");
    } elseif ($auth === null) {
        $error_message = 'Terjadi kesalahan sistem. Database tidak tersedia.';
        error_log("LOGIN ERROR: Auth is null");
    } else {
        try {
            // First, update the active year if different from current
            if ($selected_year_id != ($current_active_year['id'] ?? 0)) {
                if ($systemContext && $systemContext->setActiveTahun($selected_year_id)) {
                    error_log("LOGIN: Updated active year to ID: $selected_year_id");
                } else {
                    error_log("LOGIN ERROR: Failed to update active year to ID: $selected_year_id");
                    $error_message = 'Gagal mengupdate tahun aktif. Silakan coba lagi.';
                    return;
                }
            }
            
            $result = $auth->login($username, $password);
            
            if ($result && isset($result['success']) && $result['success']) {
                error_log("LOGIN: Successful login for user: $username with year: $selected_year_id");
                
                // Handle remember me functionality
                if ($remember_me) {
                    // Set cookies for 30 days
                    $cookie_expiry = time() + (30 * 24 * 60 * 60); // 30 days
                    
                    // Use secure cookies with httponly flag
                    setcookie('simfoni_remember_username', $username, [
                        'expires' => $cookie_expiry,
                        'path' => '/simfoni/',
                        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
                        'httponly' => true,
                        'samesite' => 'Lax'
                    ]);
                    
                    // For password, use base64 encoding (not recommended for production)
                    // In production, consider using a secure token-based approach
                    setcookie('simfoni_remember_password', base64_encode($password), [
                        'expires' => $cookie_expiry,
                        'path' => '/simfoni/',
                        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
                        'httponly' => true,
                        'samesite' => 'Lax'
                    ]);
                    
                    error_log("LOGIN: Remember me cookies set for user: $username");
                } else {
                    // Clear remember me cookies if not checked
                    setcookie('simfoni_remember_username', '', [
                        'expires' => time() - 3600,
                        'path' => '/simfoni/'
                    ]);
                    setcookie('simfoni_remember_password', '', [
                        'expires' => time() - 3600,
                        'path' => '/simfoni/'
                    ]);
                }
                
                // Store selected year in session for user context
                $_SESSION['user_selected_year_id'] = $selected_year_id;
                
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
    padding: 1.5rem 2rem 1rem; /* Increased bottom padding from 0.5rem to 1rem */
    text-align: center;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 24px 24px 0 0;
    position: relative;
    overflow: hidden;
}

.login-header::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    pointer-events: none;
}

.login-logo {
    width: 60px;
    height: 60px;
    background: rgba(255, 255, 255, 0.95);
    border: 2px solid rgba(255, 255, 255, 0.8);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    box-shadow: 
        0 10px 30px rgba(0, 0, 0, 0.2),
        inset 0 1px 0 rgba(255, 255, 255, 0.3);
    animation: float 3s ease-in-out infinite;
    backdrop-filter: blur(10px);
}

.login-logo i {
    font-size: 2rem;
    color: #667eea;
    text-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.login-header h4 {
    color: white;
    font-weight: 700;
    margin-bottom: 0.3rem;
    font-size: 1.5rem;
    position: relative;
    z-index: 2;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    letter-spacing: -0.02em;
}

.login-header p {
    color: rgba(255, 255, 255, 0.95);
    margin: 0;
    font-size: 0.95rem;
    position: relative;
    z-index: 2;
    font-weight: 400;
    line-height: 1.4;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
}

.login-body {
    padding: 1.5rem 2rem 1rem; /* Increased top padding from 0 to 1.5rem for more space from header */
}

.form-group {
    margin-bottom: 1rem; /* Increased back from 0.75rem to 1rem for better spacing */
    position: relative;
}

.form-group:first-of-type {
    margin-top: 0.5rem; /* Add extra space for first form group */
}

.form-label {
    display: block;
    margin-bottom: 0.3rem; /* Reduced from 0.5rem */
    color: #4a5568;
    font-weight: 600;
    font-size: 0.9rem;
}

.form-input {
    width: 100%;
    padding: 0.7rem 1rem; /* Reduced from 0.8rem 1rem */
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

/* Select dropdown specific styling */
.form-input select {
    cursor: pointer;
}

.form-input option {
    padding: 0.5rem;
    background: white;
    color: #2d3748;
}

/* Remember Me Checkbox Styling */
.form-check-group {
    margin: 1rem 0; /* Reduced from 1.5rem 0 */
}

.form-check-label {
    display: flex;
    align-items: center;
    cursor: pointer;
    font-size: 0.9rem;
    color: #4a5568;
    user-select: none;
    position: relative;
}

.form-checkbox {
    position: absolute;
    opacity: 0;
    cursor: pointer;
    height: 0;
    width: 0;
}

.checkmark {
    position: relative;
    height: 20px;
    width: 20px;
    background-color: #f8fafc;
    border: 2px solid #e2e8f0;
    border-radius: 6px;
    margin-right: 12px;
    transition: all 0.3s ease;
    flex-shrink: 0;
}

.form-check-label:hover .checkmark {
    border-color: #667eea;
    background-color: #edf2f7;
}

.form-checkbox:checked ~ .checkmark {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-color: #667eea;
}

.checkmark:after {
    content: "";
    position: absolute;
    display: none;
    left: 6px;
    top: 2px;
    width: 6px;
    height: 10px;
    border: solid white;
    border-width: 0 2px 2px 0;
    transform: rotate(45deg);
}

.form-checkbox:checked ~ .checkmark:after {
    display: block;
}

.form-checkbox:disabled ~ .checkmark {
    background-color: #f7fafc;
    border-color: #e2e8f0;
    opacity: 0.6;
    cursor: not-allowed;
}

.btn-login {
    width: 100%;
    padding: 0.75rem;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 12px;
    color: white;
    font-size: 1rem;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.3);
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
        padding: 1.2rem 1.5rem 1rem; /* Adjusted for mobile with consistent spacing */
    }
    
    .login-body {
        padding: 1.2rem 1.5rem 1rem; /* Consistent with header spacing */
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
                           value="<?= htmlspecialchars($_POST['username'] ?? $remembered_username) ?>"
                           <?= $db === null ? 'disabled' : '' ?>>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-input" id="password" name="password" 
                           required autocomplete="current-password" placeholder="Masukkan password Anda"
                           value="<?= htmlspecialchars($_POST['password'] ?? base64_decode($remembered_password)) ?>"
                           <?= $db === null ? 'disabled' : '' ?>>
                </div>

                <div class="form-group">
                    <label for="tahun_id" class="form-label">Tahun Evaluasi</label>
                    <select class="form-input" id="tahun_id" name="tahun_id" required <?= $db === null ? 'disabled' : '' ?>>
                        <?php if (empty($available_years)): ?>
                            <option value="">Tidak ada data tahun tersedia</option>
                        <?php else: ?>
                            <?php foreach ($available_years as $year): ?>
                                <?php 
                                $selected = '';
                                // Check if there's a posted value (form resubmission after error)
                                if (isset($_POST['tahun_id']) && $_POST['tahun_id'] == $year['id']) {
                                    $selected = 'selected';
                                } elseif (!isset($_POST['tahun_id']) && $year['aktif'] == 1) {
                                    // Default to active year if no form submission
                                    $selected = 'selected';
                                }
                                ?>
                                <option value="<?= $year['id'] ?>" <?= $selected ?>>
                                    <?= htmlspecialchars($year['nama_tahun']) ?>
                                    <?= ($year['aktif'] == 1) ? ' (Aktif)' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="form-group form-check-group">
                    <label class="form-check-label">
                        <input type="checkbox" class="form-checkbox" id="remember_me" name="remember_me" value="1" 
                               <?php 
                               // Check if form was submitted with remember_me checked, or if cookies exist
                               $is_checked = isset($_POST['remember_me']) ? 
                                           ($_POST['remember_me'] === '1') : 
                                           $remember_me_checked;
                               echo $is_checked ? 'checked' : '';
                               ?> 
                               <?= $db === null ? 'disabled' : '' ?>>
                        <span class="checkmark"></span>
                        Ingat username dan password
                    </label>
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
    const usernameField = document.getElementById('username');
    const passwordField = document.getElementById('password');
    const rememberMeCheckbox = document.getElementById('remember_me');
    
    // Auto-fill functionality if remember me data exists
    if (usernameField.value && passwordField.value && rememberMeCheckbox.checked) {
        console.log('Remember me data loaded');
    }
    
    // Handle remember me checkbox change
    rememberMeCheckbox.addEventListener('change', function() {
        if (!this.checked) {
            // If unchecked, warn user that saved data will be cleared
            if (usernameField.value || passwordField.value) {
                const confirmClear = confirm('Apakah Anda yakin ingin menghapus data yang tersimpan?');
                if (!confirmClear) {
                    this.checked = true;
                }
            }
        }
    });
    
    loginForm.addEventListener('submit', function(e) {
        const username = usernameField.value.trim();
        const password = passwordField.value;
        const tahunId = document.getElementById('tahun_id').value;
        
        if (!username || !password) {
            e.preventDefault();
            alert('Username dan password harus diisi.');
            return;
        }
        
        if (!tahunId) {
            e.preventDefault();
            alert('Silakan pilih tahun evaluasi.');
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