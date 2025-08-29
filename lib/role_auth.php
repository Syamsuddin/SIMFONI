<?php
/**
 * SIMFONI - role_auth.php
 * 
 * Role-Based Authentication System for SIMFONI.
 * Handles authentication, role detection, context resolution, dan access control.
 * 
 * @filename    role_auth.php
 * @description Role-Based Authentication System untuk SIMFONI ARSIP
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.2
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

/**
 * Role-Based Authentication System for SIMFONI
 * 
 * This class handles authentication, role detection, context resolution,
 * and permission management for the SIMFONI archival system.
 * 
 * @author SIMFONI Development Team
 * @version 1.0
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/system_context.php';

class RoleBasedAuth {
    private $conn;
    private $systemContext;
    private $session_lifetime = 3600; // 1 hour
    private $max_login_attempts = 3;
    private $lockout_duration = 900; // 15 minutes
    
    public function __construct($db_connection) {
        $this->conn = $db_connection;
        $this->systemContext = new SystemContext($db_connection);
        $this->conn = $db_connection;
        
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Validate existing session
        $this->validateSession();
    }
    
    /**
     * Authenticate user with username and password
     */
    public function login($username, $password) {
        try {
            // Check if user is temporarily locked out
            if ($this->isLockedOut($username)) {
                return [
                    'success' => false,
                    'message' => 'Akun Anda terkunci sementara karena terlalu banyak percobaan login yang gagal. Coba lagi dalam 15 menit.',
                    'locked_until' => $this->getLockoutExpiry($username)
                ];
            }
            
            // Get user data
            $stmt = $this->conn->prepare("
                SELECT id, username, password_hash, nama_lengkap, status 
                FROM users 
                WHERE username = ? AND status = 'aktif'
            ");
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Verify credentials
            if (!$user || !password_verify($password, $user['password_hash'])) {
                $this->recordFailedLogin($username);
                return [
                    'success' => false,
                    'message' => 'Username atau password tidak valid.'
                ];
            }
            
            // Get user context and role
            $context = $this->getUserContext($user['id']);
            if (!$context) {
                return [
                    'success' => false,
                    'message' => 'Akun Anda belum memiliki role yang valid. Hubungi administrator.'
                ];
            }
            
            // Clear failed login attempts
            $this->clearFailedLogins($username);
            
            // Regenerate session ID for security (disabled to avoid headers already sent)
            // session_regenerate_id(true);
            
            // Set session data
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['level_id'] = $context['level_id'] ?? null; // Add level_id to session
            $_SESSION['user_context'] = $context;
            $_SESSION['login_time'] = time();
            $_SESSION['last_activity'] = time();
            
            // Set initial working context
            $this->setInitialContext($context);
            
            // Initialize system context (tahun aktif & tahapan)
            $this->initializeSystemContext();
            
            // Log successful login
            $this->logSecurityEvent($user['id'], 'login_success', [
                'role' => $context['role'],
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
            ]);
            
            // Also log to login_logs table
            try {
                $login_stmt = $this->conn->prepare("
                    INSERT INTO login_logs (user_id, username, login_time, ip_address, user_agent, status, message) 
                    VALUES (?, ?, NOW(), ?, ?, 'success', 'Login berhasil')
                ");
                $login_stmt->execute([
                    $user['id'],
                    $user['username'],
                    $_SERVER['REMOTE_ADDR'] ?? 'unknown',
                    $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
                ]);
            } catch (Exception $e) {
                error_log("Login log error: " . $e->getMessage());
            }
            
            return [
                'success' => true,
                'message' => 'Login berhasil.',
                'user' => [
                    'id' => $user['id'],
                    'nama_lengkap' => $user['nama_lengkap'],
                    'role' => $context['role']
                ],
                'redirect' => '/simfoni/page/beranda.php'
            ];
            
        } catch (Exception $e) {
            error_log("Login Error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan sistem. Silakan coba lagi.'
            ];
        }
    }
    
    /**
     * Logout user and clear session
     */
    public function logout() {
        if (isset($_SESSION['user_id'])) {
            $this->logSecurityEvent($_SESSION['user_id'], 'logout', [
                'session_duration' => time() - ($_SESSION['login_time'] ?? time())
            ]);
            
            // Also log to login_logs table
            try {
                $logout_stmt = $this->conn->prepare("
                    UPDATE login_logs 
                    SET logout_time = NOW(), status = 'logout', message = 'Logout berhasil'
                    WHERE user_id = ? AND logout_time IS NULL 
                    ORDER BY login_time DESC LIMIT 1
                ");
                $logout_stmt->execute([$_SESSION['user_id']]);
            } catch (Exception $e) {
                error_log("Logout log error: " . $e->getMessage());
            }
        }
        
        // Clear session data
        session_unset();
        session_destroy();
        
        // Only start new session if we're not in a routing context
        // where session might already be managed
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
            session_regenerate_id(true);
        }
        
        return [
            'success' => true,
            'message' => 'Logout berhasil.',
            'redirect' => '/simfoni/page/auth/login.php'
        ];
    }
    
    /**
     * Check if user is authenticated
     */
    public function isAuthenticated() {
        return isset($_SESSION['user_id']) && isset($_SESSION['user_context']);
    }
    
    /**
     * Get user context based on role detection
     */
    public function getUserContext($user_id) {
        $stmt = $this->conn->prepare("SELECT * FROM v_user_context_resolution WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $context = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$context) {
            return null;
        }
        
        // Process context based on role
        switch ($context['primary_role']) {
            case 'ADMIN':
                return $this->getAdminContext($context);
                
            case 'PJ_UK':
                return $this->getPJUKContext($context);
                
            case 'PJ_UP':
                return $this->getPJUPContext($context);
                
            case 'AUDITOR':
                return $this->getAuditorContext($context);
                
            default:
                return null;
        }
    }
    
    /**
     * Get current user context from session
     */
    public function getCurrentUserContext() {
        return $_SESSION['user_context'] ?? null;
    }
    
    /**
     * Admin context - full access
     */
    private function getAdminContext($context) {
        return [
            'user_id' => $context['user_id'],
            'username' => $context['username'],
            'nama_lengkap' => $context['nama_lengkap'],
            'level_id' => $context['level_id'], // Add level_id for routing
            'role' => 'ADMIN',
            'permissions' => [
                'access_all_opd' => true,
                'access_all_uk' => true,
                'access_all_up' => true,
                'manage_users' => true,
                'manage_assignments' => true,
                'view_all_reports' => true,
                'manage_master_data' => true
            ],
            'scoped_data' => null, // No scoping for admin
            'available_opd' => $this->getAllOPD(),
            'can_switch_context' => true,
            'system_context' => $this->systemContext->getSystemContext()
        ];
    }
    
    /**
     * PJ UK context - unit kearsipan specific
     */
    private function getPJUKContext($context) {
        if (!$context['unit_kearsipan_id']) {
            return null; // PJ UK must have unit assignment
        }
        
        return [
            'user_id' => $context['user_id'],
            'username' => $context['username'],
            'nama_lengkap' => $context['nama_lengkap'],
            'level_id' => $context['level_id'], // Add level_id for routing
            'role' => 'PJ_UK',
            'permissions' => [
                'manage_uk_data' => true,
                'submit_uk_evaluation' => true,
                'view_uk_reports' => true,
                'access_uk_modules' => true
            ],
            'scoped_data' => [
                'opd_id' => $context['uk_opd_id'],
                'unit_kearsipan_id' => $context['unit_kearsipan_id'],
                'nama_opd' => $context['uk_nama_opd'],
                'nama_unit' => $context['nama_unit_kearsipan']
            ],
            'available_opd' => [
                ['opd_id' => $context['uk_opd_id'], 'nama_opd' => $context['uk_nama_opd']]
            ],
            'can_switch_context' => false,
            'system_context' => $this->systemContext->getSystemContext()
        ];
    }
    
    /**
     * PJ UP context - unit pengolah specific
     */
    private function getPJUPContext($context) {
        if (!$context['unit_pengolah_id']) {
            return null; // PJ UP must have unit assignment
        }
        
        return [
            'user_id' => $context['user_id'],
            'username' => $context['username'],
            'nama_lengkap' => $context['nama_lengkap'],
            'level_id' => $context['level_id'], // Add level_id for routing
            'role' => 'PJ_UP',
            'permissions' => [
                'manage_up_data' => true,
                'submit_up_evaluation' => true,
                'view_up_reports' => true,
                'access_up_modules' => true
            ],
            'scoped_data' => [
                'opd_id' => $context['up_opd_id'],
                'unit_pengolah_id' => $context['unit_pengolah_id'],
                'nama_opd' => $context['up_nama_opd'],
                'nama_unit' => $context['nama_unit_pengolah']
            ],
            'available_opd' => [
                ['opd_id' => $context['up_opd_id'], 'nama_opd' => $context['up_nama_opd']]
            ],
            'can_switch_context' => false,
            'system_context' => $this->systemContext->getSystemContext()
        ];
    }
    
    /**
     * Auditor context - can work without OPD assignments
     */
    private function getAuditorContext($context) {
        // Auditor doesn't require OPD assignments to login, just level_id = 2
        // OPD assignments are optional for audit distribution
        
        $assigned_opd_ids = [];
        $assigned_opd_names = [];
        $available_opd = [];
        
        // If there are OPD assignments, process them
        if (!empty($context['auditor_opd_ids'])) {
            $assigned_opd_ids = array_filter(explode(',', $context['auditor_opd_ids']));
            $assigned_opd_names = array_filter(explode(',', $context['auditor_opd_names']));
            
            for ($i = 0; $i < count($assigned_opd_ids); $i++) {
                $available_opd[] = [
                    'opd_id' => $assigned_opd_ids[$i],
                    'nama_opd' => $assigned_opd_names[$i] ?? ''
                ];
            }
        }
        
        return [
            'user_id' => $context['user_id'],
            'username' => $context['username'],
            'nama_lengkap' => $context['nama_lengkap'],
            'level_id' => $context['level_id'], // Add level_id for routing
            'role' => 'AUDITOR',
            'permissions' => [
                'audit_uk' => true,
                'audit_up' => true,
                'create_lhas' => true,
                'view_audit_reports' => true,
                'submit_audit_results' => true,
                'access_auditor_modules' => true
            ],
            'scoped_data' => [
                'assigned_opd_ids' => $assigned_opd_ids,
                'current_opd_id' => $assigned_opd_ids[0] ?? null,
                'can_audit_multiple' => count($assigned_opd_ids) > 1
            ],
            'available_opd' => $available_opd,
            'can_switch_context' => count($assigned_opd_ids) > 1,
            'system_context' => $this->systemContext->getSystemContext()
        ];
    }
    
    /**
     * Switch OPD context for multi-OPD users
     */
    public function switchOPDContext($target_opd_id) {
        $context = $this->getCurrentUserContext();
        
        if (!$context || !$context['can_switch_context']) {
            return false;
        }
        
        // Verify access to target OPD
        $has_access = false;
        foreach ($context['available_opd'] as $opd) {
            if ($opd['opd_id'] == $target_opd_id) {
                $has_access = true;
                break;
            }
        }
        
        if (!$has_access) {
            return false;
        }
        
        // Update session context
        $_SESSION['current_opd_id'] = $target_opd_id;
        
        // Get OPD details
        $stmt = $this->conn->prepare("SELECT nama_opd FROM opd WHERE id = ?");
        $stmt->execute([$target_opd_id]);
        $opd = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $_SESSION['current_opd_name'] = $opd['nama_opd'] ?? '';
        
        // Log context switch
        $this->logSecurityEvent($_SESSION['user_id'], 'context_switch', [
            'to_opd_id' => $target_opd_id,
            'to_opd_name' => $opd['nama_opd'] ?? '',
            'role' => $context['role']
        ]);
        
        return true;
    }
    
    /**
     * Get current working OPD ID
     */
    public function getCurrentOPDId() {
        $context = $this->getCurrentUserContext();
        
        if (!$context) {
            return null;
        }
        
        switch ($context['role']) {
            case 'ADMIN':
                return $_SESSION['current_opd_id'] ?? null;
                
            case 'PJ_UK':
                return $context['scoped_data']['opd_id'];
                
            case 'PJ_UP':
                return $context['scoped_data']['opd_id'];
                
            case 'AUDITOR':
                return $_SESSION['current_opd_id'] ?? $context['scoped_data']['current_opd_id'];
                
            default:
                return null;
        }
    }
    
    /**
     * Check if user has specific permission
     */
    public function canAccess($permission, $target_opd_id = null) {
        $context = $this->getCurrentUserContext();
        
        if (!$context) {
            return false;
        }
        
        // Check basic permission
        if (!isset($context['permissions'][$permission]) || !$context['permissions'][$permission]) {
            return false;
        }
        
        // Check OPD-level access if target specified
        if ($target_opd_id) {
            if ($context['role'] === 'ADMIN') {
                return true; // Admin has access to all
            }
            
            // Check if user has access to this OPD
            $available_opd_ids = array_column($context['available_opd'], 'opd_id');
            return in_array($target_opd_id, $available_opd_ids);
        }
        
        return true;
    }
    
    /**
     * Get data filter for scoped queries
     */
    public function getDataFilter() {
        $context = $this->getCurrentUserContext();
        
        if (!$context) {
            return ['error' => 'No authentication context'];
        }
        
        $current_opd_id = $this->getCurrentOPDId();
        
        return [
            'role' => $context['role'],
            'opd_id' => $current_opd_id,
            'unit_kearsipan_id' => $context['scoped_data']['unit_kearsipan_id'] ?? null,
            'unit_pengolah_id' => $context['scoped_data']['unit_pengolah_id'] ?? null,
            'user_id' => $_SESSION['user_id']
        ];
    }
    
    /**
     * Set initial context after login
     */
    private function setInitialContext($context) {
        if ($context['role'] === 'AUDITOR' && $context['can_switch_context']) {
            $_SESSION['current_opd_id'] = $context['scoped_data']['current_opd_id'];
        } elseif ($context['scoped_data']) {
            $_SESSION['current_opd_id'] = $context['scoped_data']['opd_id'];
        }
    }
    
    /**
     * Get all OPD for admin context
     */
    private function getAllOPD() {
        $stmt = $this->conn->prepare("SELECT id as opd_id, nama_opd FROM opd ORDER BY nama_opd");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Initialize system context for tahun aktif and tahapan
     */
    private function initializeSystemContext() {
        // System context akan di-load via global helper functions
        // Tidak perlu action khusus di sini
    }
    
    /**
     * Get current system context
     */
    public function getSystemContext() {
        return $this->systemContext->getSystemContext();
    }
    
    /**
     * Refresh system context (call when admin changes tahun aktif)
     */
    public function refreshSystemContext() {
        // Clear session cache and get fresh context
        unset($_SESSION['system_context']);
        return $this->systemContext->getSystemContext();
    }
    
    /**
     * Update last activity and refresh system context if needed
     */
    public function updateActivity() {
        if ($this->isAuthenticated()) {
            $_SESSION['last_activity'] = time();
            
            // Check if system context needs refresh
            if ($this->systemContext && $this->systemContext->needsRefresh()) {
                $this->refreshSystemContext();
            }
        }
    }
    
    /**
     * Validate current session
     */
    /**
     * Get session time remaining in seconds
     */
    public function getSessionTimeRemaining() {
        if (!$this->isAuthenticated() || !isset($_SESSION['last_activity'])) {
            return 0;
        }
        
        $elapsed = time() - $_SESSION['last_activity'];
        $remaining = $this->session_lifetime - $elapsed;
        
        return max(0, $remaining);
    }
    
    /**
     * Check if session is about to expire (less than 5 minutes)
     */
    public function isSessionExpiringSoon() {
        return $this->getSessionTimeRemaining() <= 300; // 5 minutes
    }
    
    private function validateSession() {
        if (!$this->isAuthenticated()) {
            return;
        }
        
        // Check session timeout
        if (isset($_SESSION['last_activity']) && 
            (time() - $_SESSION['last_activity']) > $this->session_lifetime) {
            
            // Log timeout logout to login_logs before destroying session
            try {
                $timeout_stmt = $this->conn->prepare("
                    UPDATE login_logs 
                    SET logout_time = NOW(), status = 'timeout', message = 'Session timeout - Auto logout' 
                    WHERE user_id = ? AND logout_time IS NULL 
                    ORDER BY login_time DESC LIMIT 1
                ");
                $timeout_stmt->execute([$_SESSION['user_id']]);
            } catch (Exception $e) {
                error_log("Timeout logout log error: " . $e->getMessage());
            }
            
            $this->logout();
            return;
        }
        
        // Update last activity
        $_SESSION['last_activity'] = time();
    }
    
    /**
     * Check if user is locked out due to failed login attempts
     */
    private function isLockedOut($username) {
        $stmt = $this->conn->prepare("
            SELECT COUNT(*) as attempts, MAX(attempt_time) as last_attempt 
            FROM login_attempts 
            WHERE username = ? AND attempt_time > DATE_SUB(NOW(), INTERVAL ? SECOND)
        ");
        $stmt->execute([$username, $this->lockout_duration]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result['attempts'] >= $this->max_login_attempts;
    }
    
    /**
     * Get lockout expiry time
     */
    private function getLockoutExpiry($username) {
        $stmt = $this->conn->prepare("
            SELECT DATE_ADD(MAX(attempt_time), INTERVAL ? SECOND) as lockout_expires
            FROM login_attempts 
            WHERE username = ?
        ");
        $stmt->execute([$this->lockout_duration, $username]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result['lockout_expires'] ?? null;
    }
    
    /**
     * Record failed login attempt
     */
    private function recordFailedLogin($username) {
        $stmt = $this->conn->prepare("
            INSERT INTO login_attempts (username, ip_address, user_agent, attempt_time) 
            VALUES (?, ?, ?, NOW())
        ");
        $stmt->execute([
            $username,
            $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
        ]);
    }
    
    /**
     * Clear failed login attempts for user
     */
    private function clearFailedLogins($username) {
        $stmt = $this->conn->prepare("DELETE FROM login_attempts WHERE username = ?");
        $stmt->execute([$username]);
    }
    
    /**
     * Log security events
     */
    public function logSecurityEvent($user_id, $event_type, $details = []) {
        try {
            $stmt = $this->conn->prepare("
                INSERT INTO security_logs (user_id, event_type, event_details, ip_address, user_agent, created_at) 
                VALUES (?, ?, ?, ?, ?, NOW())
            ");
            $stmt->execute([
                $user_id,
                $event_type,
                json_encode($details),
                $_SERVER['REMOTE_ADDR'] ?? 'unknown',
                $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
            ]);
        } catch (Exception $e) {
            error_log("Security Log Error: " . $e->getMessage());
        }
    }
    
    /**
     * Log user activity when accessing menus/modules
     */
    public function logMenuActivity($menu_token, $module_path = null) {
        if (!$this->isAuthenticated()) {
            return;
        }
        
        try {
            // Get menu label from database
            $menu_label = 'Unknown Menu';
            if ($menu_token) {
                $menu_stmt = $this->conn->prepare("SELECT label FROM menus WHERE token = ? LIMIT 1");
                $menu_stmt->execute([$menu_token]);
                $menu_data = $menu_stmt->fetch(PDO::FETCH_ASSOC);
                if ($menu_data) {
                    $menu_label = $menu_data['label'];
                }
            }
            
            $stmt = $this->conn->prepare("
                INSERT INTO activity_logs (user_id, username, menu_token, menu_label, module_path, ip_address, user_agent, session_id) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $_SESSION['user_id'],
                $_SESSION['username'] ?? 'unknown',
                $menu_token,
                $menu_label,
                $module_path,
                $_SERVER['REMOTE_ADDR'] ?? 'unknown',
                $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
                session_id()
            ]);
        } catch (Exception $e) {
            error_log("Activity Log Error: " . $e->getMessage());
        }
    }
    
    /**
     * Get user activity logs
     */
    public function getUserActivityLogs($user_id = null, $limit = 50) {
        try {
            if ($user_id) {
                // Get logs for specific user
                $stmt = $this->conn->prepare("
                    SELECT al.*, u.nama_lengkap 
                    FROM activity_logs al 
                    JOIN users u ON al.user_id = u.id 
                    WHERE al.user_id = ? 
                    ORDER BY al.access_time DESC 
                    LIMIT ?
                ");
                $stmt->execute([$user_id, $limit]);
            } else {
                // Get all activity logs (admin only)
                $stmt = $this->conn->prepare("
                    SELECT al.*, u.nama_lengkap 
                    FROM activity_logs al 
                    JOIN users u ON al.user_id = u.id 
                    ORDER BY al.access_time DESC 
                    LIMIT ?
                ");
                $stmt->execute([$limit]);
            }
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Get Activity Logs Error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Require authentication - redirect if not authenticated
     */
    public function requireAuth() {
        if (!$this->isAuthenticated()) {
            header('Location: /simfoni/page/auth/login.php');
            exit;
        }
    }
    
    /**
     * Require specific role - die if not authorized
     */
    public function requireRole($allowed_roles) {
        $this->requireAuth();
        
        $user_context = $this->getCurrentUserContext();
        if (!in_array($user_context['role'], (array)$allowed_roles)) {
            http_response_code(403);
            die('Error: Anda tidak memiliki role yang diperlukan untuk mengakses halaman ini.');
        }
    }
    
    /**
     * Log user activity
     */
    public function logActivity($activity_type, $description, $details = []) {
        if (isset($_SESSION['user_id'])) {
            $this->logSecurityEvent($_SESSION['user_id'], $activity_type, [
                'description' => $description,
                'details' => $details
            ]);
        }
    }
    
    /**
     * Check if current user has access to a specific menu
     */
    public function hasMenuAccess($menu_url) {
        $context = $this->getCurrentUserContext();
        
        if (!$context) {
            return false;
        }
        
        $level_id = $context['level_id'];
        
        try {
            // Get menu_id from URL
            $stmt = $this->conn->prepare("SELECT id FROM menus WHERE url = ?");
            $stmt->execute([$menu_url]);
            $menu = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$menu) {
                return false; // Menu not found
            }
            
            // Check if user's level has access to this menu
            $stmt = $this->conn->prepare("
                SELECT COUNT(*) as has_access 
                FROM access_rights 
                WHERE level_id = ? AND menu_id = ?
            ");
            $stmt->execute([$level_id, $menu['id']]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $result['has_access'] > 0;
            
        } catch (Exception $e) {
            error_log("Menu access check error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Require menu access - redirect if not authorized
     */
    public function requireMenuAccess($menu_url) {
        $this->requireAuth();
        
        if (!$this->hasMenuAccess($menu_url)) {
            header('Location: /page/404.php');
            exit;
        }
    }
    
    /**
     * Require specific permission - die if not authorized
     */
    public function requirePermission($permission, $opd_id = null) {
        $this->requireAuth();
        
        if (!$this->canAccess($permission, $opd_id)) {
            http_response_code(403);
            die('Error: Anda tidak memiliki akses untuk melakukan operasi ini.');
        }
    }
}
?>
