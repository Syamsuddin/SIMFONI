<?php
/**
 * SIMFONI - change_password.php
 * 
 * Authentication module - change_password.
 * 
 * @filename    change_password.php
 * @description Authentication module - change_password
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

$success_message = '';
$error_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $db && $user_id) {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    try {
        // Validate inputs
        if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
            throw new Exception('Semua field harus diisi.');
        }
        
        if ($new_password !== $confirm_password) {
            throw new Exception('Password baru dan konfirmasi password tidak cocok.');
        }
        
        if (strlen($new_password) < 8) {
            throw new Exception('Password baru harus minimal 8 karakter.');
        }
        
        // Verify current password
        $stmt = $db->prepare("SELECT password_hash FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
        
        if (!$user || !password_verify($current_password, $user['password_hash'])) {
            throw new Exception('Password saat ini tidak benar.');
        }
        
        // Check if new password is same as current
        if (password_verify($new_password, $user['password_hash'])) {
            throw new Exception('Password baru tidak boleh sama dengan password saat ini.');
        }
        
        // Hash new password
        $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
        
        // Update password
        $stmt = $db->prepare("
            UPDATE users 
            SET password = ?, password_hash = ?, updated_at = NOW() 
            WHERE id = ?
        ");
        $stmt->execute([$new_password_hash, $new_password_hash, $user_id]);
        
        // Log password change
        $auth->logSecurityEvent($user_id, 'password_change', [
            'changed_by' => $user_context['username'],
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
        ]);
        
        $success_message = 'Password berhasil diubah.';
        
        // Clear form data
        $_POST = [];
        
    } catch (Exception $e) {
        $error_message = $e->getMessage();
        
        // Log failed password change attempt
        $auth->logSecurityEvent($user_id, 'password_change_failed', [
            'reason' => $e->getMessage(),
            'attempted_by' => $user_context['username'],
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
        ]);
    }
}

// Page title
$page_title = "Ubah Password";
?>

<style>
.password-requirements {
    font-size: 0.875rem;
    color: #6c757d;
}
.password-requirements .requirement {
    padding: 0.25rem 0;
    display: flex;
    align-items: center;
}
.password-requirements .requirement.valid {
    color: #28a745;
}
.password-requirements .requirement.invalid {
    color: #dc3545;
}
.password-requirements .requirement i {
    font-size: 1rem;
    margin-right: 0.5rem;
}
.form-floating input.is-valid {
    border-color: #28a745;
}
.form-floating input.is-invalid {
    border-color: #dc3545;
}
.form-floating .valid-feedback,
.form-floating .invalid-feedback {
    margin-top: 0.25rem;
}
.password-strength {
    height: 4px;
    border-radius: 2px;
    background-color: #e9ecef;
    margin-top: 0.5rem;
    overflow: hidden;
}
.password-strength-bar {
    height: 100%;
    transition: all 0.3s ease;
    border-radius: 2px;
}
.strength-weak { background-color: #dc3545; width: 25%; }
.strength-fair { background-color: #ffc107; width: 50%; }
.strength-good { background-color: #17a2b8; width: 75%; }
.strength-strong { background-color: #28a745; width: 100%; }
</style>

<!-- Breadcrumb -->
<div class="container-fluid px-4 pt-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="?page=w3z8rpqd">Beranda</a></li>
            <li class="breadcrumb-item"><a href="?page=profilmnu">Profil</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= $page_title ?></li>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="material-icons me-2">lock</i><?= $page_title ?>
                    </h5>
                </div>
                <div class="card-body">
                    <?php if ($success_message): ?>
                        <div id="message-alert" class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="material-icons me-2">check_circle</i>
                            <?= htmlspecialchars($success_message) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($error_message): ?>
                        <div id="message-alert" class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="material-icons me-2">error</i>
                            <?= htmlspecialchars($error_message) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- User Info -->
                    <div class="alert alert-info">
                        <strong>Mengubah password untuk:</strong><br>
                        <?= htmlspecialchars($user_context['nama_lengkap']) ?> 
                        (@<?= htmlspecialchars($user_context['username']) ?>)
                    </div>

                        <!-- Change Password Form -->
                        <form method="POST" id="changePasswordForm">
                            <div class="form-floating mb-3">
                                <input type="password" class="form-control" id="current_password" name="current_password" placeholder="Password saat ini" required>
                                <label for="current_password">
                                    <i class="material-icons me-2">lock_open</i>Password Saat Ini
                                </label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="password" class="form-control" id="new_password" name="new_password" placeholder="Password baru" required>
                                <label for="new_password">
                                    <i class="material-icons me-2">lock</i>Password Baru
                                </label>
                                
                                <!-- Password Strength Indicator -->
                                <div class="password-strength">
                                    <div class="password-strength-bar" id="strengthBar"></div>
                                </div>
                                <small id="strengthText" class="form-text text-muted">Masukkan password baru</small>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Konfirmasi password" required>
                                <label for="confirm_password">
                                    <i class="material-icons me-2">lock</i>Konfirmasi Password Baru
                                </label>
                                <div class="invalid-feedback" id="confirmFeedback"></div>
                            </div>

                            <!-- Password Requirements -->
                            <div class="password-requirements mb-4">
                                <p class="mb-2"><strong>Persyaratan Password:</strong></p>
                                <div class="requirement" id="req-length">
                                    <i class="material-icons" style="font-size: 1rem;">close</i>
                                    Minimal 8 karakter
                                </div>
                                <div class="requirement" id="req-letter">
                                    <i class="material-icons" style="font-size: 1rem;">close</i>
                                    Mengandung huruf (a-z)
                                </div>
                                <div class="requirement" id="req-number">
                                    <i class="material-icons" style="font-size: 1rem;">close</i>
                                    Mengandung angka (0-9)
                                </div>
                                <div class="requirement" id="req-special">
                                    <i class="material-icons" style="font-size: 1rem;">close</i>
                                    Mengandung karakter khusus (!@#$%^&*)
                                </div>
                            </div>

                                <a href="?page=profilmnu" class="btn btn-secondary">
                                    <i class="material-icons me-2">arrow_back</i>
                                    Batal
                                </a>
                                <button type="submit" class="btn btn-primary" id="submitBtn" disabled>
                                    <i class="material-icons me-2">save</i>
                                    Ubah Password
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Security Tips -->
                <div class="card mt-4">
                    <div class="card-header bg-light">
                        <h6 class="mb-0">
                            <i class="material-icons me-2">security</i>
                            Tips Keamanan Password
                        </h6>
                    </div>
                    <div class="card-body">
                        <ul class="mb-0">
                            <li>Gunakan kombinasi huruf besar, huruf kecil, angka, dan simbol</li>
                            <li>Jangan gunakan informasi pribadi (nama, tanggal lahir, dll)</li>
                            <li>Hindari kata-kata yang mudah ditebak</li>
                            <li>Gunakan password yang berbeda untuk setiap akun</li>
                            <li>Ubah password secara berkala</li>
                            <li>Jangan bagikan password kepada siapa pun</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const newPassword = document.getElementById('new_password');
    const confirmPassword = document.getElementById('confirm_password');
    const strengthBar = document.getElementById('strengthBar');
    const strengthText = document.getElementById('strengthText');
    const submitBtn = document.getElementById('submitBtn');
    const confirmFeedback = document.getElementById('confirmFeedback');

    // Password requirements elements
    const reqLength = document.getElementById('req-length');
    const reqLetter = document.getElementById('req-letter');
    const reqNumber = document.getElementById('req-number');
    const reqSpecial = document.getElementById('req-special');

    function checkPasswordStrength(password) {
        let strength = 0;
        let strengthText = '';
        let strengthClass = '';

        // Reset requirements
        updateRequirement(reqLength, password.length >= 8);
        updateRequirement(reqLetter, /[a-zA-Z]/.test(password));
        updateRequirement(reqNumber, /[0-9]/.test(password));
        updateRequirement(reqSpecial, /[!@#$%^&*(),.?":{}|<>]/.test(password));

        // Calculate strength
        if (password.length >= 8) strength++;
        if (/[a-z]/.test(password)) strength++;
        if (/[A-Z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) strength++;

        // Set strength level
        if (password.length === 0) {
            strengthText = 'Masukkan password baru';
            strengthClass = '';
        } else if (strength <= 2) {
            strengthText = 'Password lemah';
            strengthClass = 'strength-weak';
        } else if (strength === 3) {
            strengthText = 'Password cukup';
            strengthClass = 'strength-fair';
        } else if (strength === 4) {
            strengthText = 'Password baik';
            strengthClass = 'strength-good';
        } else {
            strengthText = 'Password kuat';
            strengthClass = 'strength-strong';
        }

        return { strength, strengthText, strengthClass };
    }

    function updateRequirement(element, isValid) {
        const icon = element.querySelector('.material-icons');
        if (isValid) {
            element.classList.add('valid');
            element.classList.remove('invalid');
            icon.textContent = 'check';
            icon.style.color = '#28a745';
        } else {
            element.classList.add('invalid');
            element.classList.remove('valid');
            icon.textContent = 'close';
            icon.style.color = '#dc3545';
        }
    }

    function validateForm() {
        const currentPass = document.getElementById('current_password').value;
        const newPass = newPassword.value;
        const confirmPass = confirmPassword.value;

        const hasCurrentPass = currentPass.length > 0;
        const hasNewPass = newPass.length >= 8;
        const hasLetter = /[a-zA-Z]/.test(newPass);
        const hasNumber = /[0-9]/.test(newPass);
        const passwordsMatch = newPass === confirmPass && newPass.length > 0;

        const isValid = hasCurrentPass && hasNewPass && hasLetter && hasNumber && passwordsMatch;
        
        submitBtn.disabled = !isValid;
        
        return isValid;
    }

    // Password strength checker
    newPassword.addEventListener('input', function() {
        const result = checkPasswordStrength(this.value);
        
        strengthBar.className = 'password-strength-bar ' + result.strengthClass;
        strengthText.textContent = result.strengthText;
        
        validateForm();
    });

    // Confirm password checker
    confirmPassword.addEventListener('input', function() {
        const newPass = newPassword.value;
        const confirmPass = this.value;
        
        if (confirmPass.length > 0) {
            if (newPass === confirmPass) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
                confirmFeedback.textContent = '';
            } else {
                this.classList.remove('is-valid');
                this.classList.add('is-invalid');
                confirmFeedback.textContent = 'Password tidak cocok';
            }
        } else {
            this.classList.remove('is-valid', 'is-invalid');
            confirmFeedback.textContent = '';
        }

        validateForm();
    });

    // Current password checker
    document.getElementById('current_password').addEventListener('input', validateForm);

    // Form submission
    document.getElementById('changePasswordForm').addEventListener('submit', function(e) {
        if (!validateForm()) {
            e.preventDefault();
            alert('Mohon lengkapi semua field dengan benar.');
        }
    });

    // Auto-hide success/error messages after 5 seconds
    setTimeout(function() {
        const alert = document.getElementById('message-alert');
        if (alert) {
            alert.classList.add('fade');
            setTimeout(() => alert.remove(), 150);
        }
    }, 5000);
});
</script>
