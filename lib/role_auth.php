<?php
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

class RoleBasedAuth {
    private $conn;
    private $session_lifetime = 3600; // 1 hour
    private $max_login_attempts = 3;
    private $lockout_duration = 900; // 15 minutes
    
    public function __construct($db_connection) {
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
                SELECT id, username, password_hash, nama_lengkap, status, email 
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
            
            // Regenerate session ID for security
            session_regenerate_id(true);
            
            // Set session data
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['user_context'] = $context;
            $_SESSION['login_time'] = time();
            $_SESSION['last_activity'] = time();
            
            // Set initial working context
            $this->setInitialContext($context);
            
            // Log successful login
            $this->logSecurityEvent($user['id'], 'login_success', [
                'role' => $context['role'],
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
            ]);
            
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
        }
        
        // Clear session
        session_unset();
        session_destroy();
        
        // Start new session
        session_start();
        session_regenerate_id(true);
        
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
            'can_switch_context' => true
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
            'can_switch_context' => false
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
            'can_switch_context' => false
        ];
    }
    
    /**
     * Auditor context - multi OPD assignments
     */
    private function getAuditorContext($context) {
        if (!$context['auditor_opd_ids']) {
            return null; // Auditor must have active assignments
        }
        
        $assigned_opd_ids = array_filter(explode(',', $context['auditor_opd_ids']));
        $assigned_opd_names = array_filter(explode(',', $context['auditor_opd_names']));
        
        $available_opd = [];
        for ($i = 0; $i < count($assigned_opd_ids); $i++) {
            $available_opd[] = [
                'opd_id' => $assigned_opd_ids[$i],
                'nama_opd' => $assigned_opd_names[$i] ?? ''
            ];
        }
        
        return [
            'user_id' => $context['user_id'],
            'username' => $context['username'],
            'nama_lengkap' => $context['nama_lengkap'],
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
            'can_switch_context' => count($assigned_opd_ids) > 1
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
        $stmt = $this->conn->prepare("SELECT id as opd_id, nama_opd FROM opd WHERE status = 'aktif' ORDER BY nama_opd");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Validate current session
     */
    private function validateSession() {
        if (!$this->isAuthenticated()) {
            return;
        }
        
        // Check session timeout
        if (isset($_SESSION['last_activity']) && 
            (time() - $_SESSION['last_activity']) > $this->session_lifetime) {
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
     * Require authentication - redirect if not authenticated
     */
    public function requireAuth() {
        if (!$this->isAuthenticated()) {
            header('Location: /simfoni/page/auth/login.php');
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
