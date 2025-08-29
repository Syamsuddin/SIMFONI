# SIMFONI Security Implementation To-Do List

## 🎯 Application-Level Security Improvements

**Focus**: Direct code changes to fix security vulnerabilities identified in ISO 27001 analysis  
**Priority**: Based on Risk Level (Critical → High → Medium → Low)

---

## 🚨 CRITICAL PRIORITY (Fix Immediately - Week 1)

### 1. **HTTPS Enforcement & Security Headers**
**Risk**: Session hijacking, MITM attacks | **Effort**: 2 hours

#### Files to modify:
- `lib/config.php` - Add HTTPS detection and enforcement
- `.htaccess` - Force HTTPS redirect and security headers

#### Implementation:
```php
// lib/config.php - Add after session configuration
$is_https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') 
    || $_SERVER['SERVER_PORT'] == 443;

// Force HTTPS in production
if (!$is_https && !in_array($_SERVER['HTTP_HOST'], ['localhost', '127.0.0.1'])) {
    $redirect_url = 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
    header("Location: $redirect_url", true, 301);
    exit;
}

// Update session security
ini_set('session.cookie_secure', $is_https ? 1 : 0);
ini_set('session.cookie_samesite', 'Strict');

// Security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
if ($is_https) {
    header('Strict-Transport-Security: max-age=31536000');
}
```

```apache
# .htaccess - Add to root directory
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteCond %{HTTP_HOST} !^(localhost|127\.0\.0\.1)
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

<FilesMatch "\.(sql|md|log|env|bak)$">
    Order Allow,Deny
    Deny from all
</FilesMatch>
```

---

### 2. **Environment Variables for Database Credentials**
**Risk**: Credential exposure | **Effort**: 1 hour

#### Files to modify:
- Create `.env` file
- Update `lib/config.php`
- Update `.gitignore`

#### Implementation:
```env
# .env file (create in root)
DB_HOST=127.0.0.1
DB_PORT=8889
DB_NAME=simfoni
DB_USER=root
DB_PASS=root
APP_DEBUG=false
```

```php
// lib/config.php - Replace database configuration
function loadEnv($file) {
    if (!file_exists($file)) return;
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos($line, '#') === 0) continue;
        list($key, $value) = explode('=', $line, 2);
        $_ENV[trim($key)] = trim($value);
    }
}

loadEnv(__DIR__ . '/../.env');

$host = $_ENV['DB_HOST'] ?? '127.0.0.1';
$user = $_ENV['DB_USER'] ?? 'root';
$pass = $_ENV['DB_PASS'] ?? 'root';
// ... rest of database connection
```

---

### 3. **Enhanced Input Validation & XSS Protection**
**Risk**: Code injection, XSS attacks | **Effort**: 3 hours

#### Files to modify:
- Create `lib/security.php`
- Update all form handlers

#### Implementation:
```php
// lib/security.php - Create new file
<?php
class SecurityHelper {
    public static function sanitizeInput($input, $type = 'string') {
        if (is_array($input)) {
            return array_map(function($item) use ($type) {
                return self::sanitizeInput($item, $type);
            }, $input);
        }
        
        $input = str_replace(chr(0), '', $input); // Remove null bytes
        
        switch ($type) {
            case 'email':
                return filter_var($input, FILTER_SANITIZE_EMAIL);
            case 'int':
                return filter_var($input, FILTER_SANITIZE_NUMBER_INT);
            case 'html':
                return htmlspecialchars($input, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            case 'filename':
                return preg_replace('/[^a-zA-Z0-9_\-\.]/', '', $input);
            default:
                return htmlspecialchars(trim($input), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }
    }
    
    public static function validateInput($input, $rules) {
        $errors = [];
        
        if (isset($rules['required']) && $rules['required'] && empty($input)) {
            $errors[] = 'Field is required';
        }
        
        if (!empty($input)) {
            if (isset($rules['min_length']) && strlen($input) < $rules['min_length']) {
                $errors[] = "Minimum length is {$rules['min_length']} characters";
            }
            
            if (isset($rules['type']) && $rules['type'] === 'username') {
                if (!preg_match('/^[a-zA-Z0-9_]{3,50}$/', $input)) {
                    $errors[] = 'Username must be 3-50 characters, letters, numbers and underscore only';
                }
            }
        }
        
        return $errors;
    }
    
    public static function generateSecureToken($length = 32) {
        return bin2hex(random_bytes($length / 2));
    }
    
    public static function checkRateLimit($identifier, $max_attempts = 5, $window = 300) {
        $cache_file = sys_get_temp_dir() . '/simfoni_rate_limit_' . md5($identifier) . '.json';
        
        $attempts = [];
        if (file_exists($cache_file)) {
            $attempts = json_decode(file_get_contents($cache_file), true) ?: [];
        }
        
        $current_time = time();
        $attempts = array_filter($attempts, function($timestamp) use ($current_time, $window) {
            return ($current_time - $timestamp) < $window;
        });
        
        if (count($attempts) >= $max_attempts) {
            return false;
        }
        
        $attempts[] = $current_time;
        file_put_contents($cache_file, json_encode($attempts), LOCK_EX);
        return true;
    }
}
```

---

## 🔒 HIGH PRIORITY (Fix Week 2)

### 4. **Enhanced Password Security & Rate Limiting**
**Risk**: Brute force attacks | **Effort**: 2 hours

#### Files to modify:
- `lib/role_auth.php`

#### Implementation:
```php
// Add to RoleBasedAuth class in lib/role_auth.php

private function validatePasswordStrength($password) {
    $errors = [];
    
    if (strlen($password) < 12) {
        $errors[] = 'Password must be at least 12 characters long';
    }
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = 'Password must contain uppercase letter';
    }
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = 'Password must contain lowercase letter';  
    }
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = 'Password must contain number';
    }
    if (!preg_match('/[^A-Za-z0-9]/', $password)) {
        $errors[] = 'Password must contain special character';
    }
    
    return $errors;
}

// Update login method to include rate limiting
public function login($username, $password) {
    // Rate limiting check
    $client_ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    if (!SecurityHelper::checkRateLimit("login_$client_ip", 5, 300)) {
        return [
            'success' => false,
            'message' => 'Too many login attempts. Try again in 5 minutes.'
        ];
    }
    
    // ... existing login logic ...
    
    // Log security event
    $this->logSecurityEvent($user['id'] ?? null, 'login_attempt', [
        'username' => $username,
        'ip_address' => $client_ip,
        'success' => isset($user) && $user
    ]);
}

private function logSecurityEvent($user_id, $event_type, $details = []) {
    try {
        $stmt = $this->conn->prepare("
            INSERT INTO security_logs (user_id, event_type, ip_address, details, created_at) 
            VALUES (?, ?, ?, ?, NOW())
        ");
        $stmt->execute([
            $user_id,
            $event_type,
            $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            json_encode($details)
        ]);
    } catch (Exception $e) {
        error_log("Security logging error: " . $e->getMessage());
    }
}
```

---

### 5. **Database Security Tables**
**Risk**: Missing security logging | **Effort**: 1 hour

#### Files to create:
- `db/security_tables.sql`

#### Implementation:
```sql
-- db/security_tables.sql
CREATE TABLE IF NOT EXISTS `security_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `event_type` varchar(50) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `details` json DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `event_type` (`event_type`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `remember_tokens` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `token_hash` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Security configuration
CREATE TABLE IF NOT EXISTS `security_config` (
  `config_key` varchar(100) NOT NULL,
  `config_value` text NOT NULL,
  `description` text,
  PRIMARY KEY (`config_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `security_config` VALUES
('max_login_attempts', '3', 'Maximum failed login attempts'),
('lockout_duration', '900', 'Lockout duration in seconds'),
('session_timeout', '3600', 'Session timeout in seconds'),
('password_min_length', '12', 'Minimum password length');
```

---

### 6. **File Upload Security Enhancement**
**Risk**: Malicious file uploads | **Effort**: 2 hours

#### Files to modify:
- `page/auth/profile.php`
- All file upload handlers

#### Implementation:
```php
// Update file upload in page/auth/profile.php
if (isset($_POST['upload_photo']) && isset($_FILES['profile_photo'])) {
    require_once __DIR__ . '/../../lib/security.php';
    
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    $max_size = 2 * 1024 * 1024; // 2MB
    
    // Validate file
    if ($_FILES['profile_photo']['size'] > $max_size) {
        $error_message = "File size exceeds 2MB limit";
    } elseif (!in_array($_FILES['profile_photo']['type'], $allowed_types)) {
        $error_message = "Only JPEG, PNG, GIF files allowed";
    } else {
        // Additional security checks
        $file_info = getimagesize($_FILES['profile_photo']['tmp_name']);
        if ($file_info === false) {
            $error_message = "File is not a valid image";
        } else {
            // Generate secure filename
            $extension = pathinfo($_FILES['profile_photo']['name'], PATHINFO_EXTENSION);
            $secure_filename = 'profile_' . $user_context['user_id'] . '_' . time() . '.' . $extension;
            
            $upload_dir = __DIR__ . '/../../uploads/profile_photos/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            if (move_uploaded_file($_FILES['profile_photo']['tmp_name'], $upload_dir . $secure_filename)) {
                // Update database and session
                $stmt = $db->prepare("UPDATE users SET photo_profile = ? WHERE id = ?");
                $stmt->execute([$secure_filename, $user_context['user_id']]);
                $_SESSION['user_context']['photo_profile'] = $secure_filename;
                $success_message = "Profile photo updated successfully";
            }
        }
    }
}
```

---

## ⚠️ MEDIUM PRIORITY (Fix Week 3-4)

### 7. **CSRF Protection**
**Risk**: Cross-site request forgery | **Effort**: 3 hours

#### Files to create/modify:
- Create `lib/csrf_helper.php`
- Update all forms

#### Implementation:
```php
// lib/csrf_helper.php
<?php
class CSRFProtection {
    public static function generateToken() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    
    public static function validateToken($token) {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
    
    public static function getTokenField() {
        $token = self::generateToken();
        return "<input type='hidden' name='csrf_token' value='" . htmlspecialchars($token) . "'>";
    }
    
    public static function requireValidToken() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? '';
            if (!self::validateToken($token)) {
                http_response_code(403);
                die('CSRF token validation failed');
            }
        }
    }
}

// Usage in forms: echo CSRFProtection::getTokenField();
// Usage in handlers: CSRFProtection::requireValidToken();
```

---

### 8. **Enhanced Error Handling**
**Risk**: Information disclosure | **Effort**: 2 hours

#### Files to create:
- `lib/error_handler.php`

#### Implementation:
```php
// lib/error_handler.php
<?php
class ErrorHandler {
    public static function handleException($e) {
        error_log("Exception: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine());
        
        if ($_ENV['APP_DEBUG'] ?? false) {
            return ['error' => $e->getMessage()];
        } else {
            return ['error' => 'An internal error occurred. Please try again later.'];
        }
    }
    
    public static function sanitizeErrorMessage($message) {
        $patterns = [
            '/password/i' => '[REDACTED]',
            '/token/i' => '[REDACTED]',
            '/key/i' => '[REDACTED]'
        ];
        
        return preg_replace(array_keys($patterns), array_values($patterns), $message);
    }
}
```

---

## 📋 LOW PRIORITY (Fix Week 5-6)

### 9. **Audit Logging for Data Changes**
**Files**: Create `lib/audit_logger.php`

### 10. **Security Monitoring Dashboard**
**Files**: Create `page/admin/security_dashboard.php`

### 11. **Database Connection SSL**
**Files**: Update `lib/config.php` PDO options

---

## 🚀 Implementation Checklist

### **Week 1 - Critical Fixes**
- [ ] Deploy HTTPS enforcement
- [ ] Create .env file and update database config
- [ ] Add security headers
- [ ] Create security.php helper
- [ ] Update .gitignore to exclude .env

### **Week 2 - High Priority**
- [ ] Run security_tables.sql migration
- [ ] Enhanced password validation
- [ ] Add rate limiting to login
- [ ] Secure file upload handling
- [ ] Add security event logging

### **Week 3-4 - Medium Priority**
- [ ] Implement CSRF protection on all forms
- [ ] Add input validation to all form handlers
- [ ] Enhanced error handling
- [ ] Security monitoring setup

### **Week 5-6 - Low Priority**
- [ ] Audit logging for data changes
- [ ] Security dashboard implementation
- [ ] Performance optimization
- [ ] Documentation updates

---

## 🛠️ Quick Setup Commands

```bash
# 1. Create required directories
mkdir -p uploads/profile_photos logs backups lib

# 2. Set permissions
chmod 755 uploads/profile_photos
chmod 755 logs
chmod 600 .env (after creating)

# 3. Run security migration
mysql -u root -p simfoni < db/security_tables.sql

# 4. Test HTTPS (after SSL setup)
curl -I https://yourdomain.com/simfoni/

# 5. Verify security headers
curl -I https://yourdomain.com/simfoni/ | grep -E "(X-Content-Type|X-Frame|Strict-Transport)"
```

---

## 📊 Success Metrics

Track these metrics after implementation:
- ✅ Failed login attempts per day
- ✅ CSRF token validation success rate  
- ✅ File upload rejection rate
- ✅ Security event log entries
- ✅ HTTPS usage percentage
- ✅ Session timeout effectiveness

---

**Priority Order**: Week 1 items address critical vulnerabilities that could lead to system compromise.  
**Testing**: Test each change on staging environment before production.  
**Rollback**: Keep backups of original files before modifications.

**Status**: Ready for implementation ✅