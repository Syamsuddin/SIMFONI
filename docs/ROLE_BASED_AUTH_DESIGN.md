# 🔐 **ROLE-BASED AUTHENTICATION DESIGN - SIMFONI**

## **🎯 OVERVIEW ROLE SYSTEM**

SIMFONI menggunakan **4 role utama** dengan titik kait organisasi yang berbeda:

1. **👤 PENANGGUNG JAWAB UK** → `unit_kearsipan.user_id`
2. **👤 PENANGGUNG JAWAB UP** → `unit_pengolah.user_id` 
3. **👤 AUDITOR** → `auditor_assignments` (multi-OPD)
4. **👤 ADMIN** → akses semua data & role

---

## **🗄️ DATABASE SCHEMA ENHANCEMENT**

### **1. Enhanced User Context System**

```sql
-- ========================================
-- ROLE-BASED DATABASE SCHEMA
-- ========================================

-- 1. Tabel untuk assignment auditor ke multiple OPD
CREATE TABLE auditor_assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL COMMENT 'ID user auditor',
    opd_id INT NOT NULL COMMENT 'ID OPD yang diaudit',
    tahun_id INT NOT NULL COMMENT 'Tahun penugasan',
    assigned_by INT NOT NULL COMMENT 'ID user yang menugaskan (admin)',
    start_date DATE NOT NULL COMMENT 'Tanggal mulai tugas',
    end_date DATE NULL COMMENT 'Tanggal selesai tugas',
    status ENUM('active', 'inactive', 'completed') DEFAULT 'active',
    notes TEXT NULL COMMENT 'Catatan penugasan',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (opd_id) REFERENCES opd(id) ON DELETE CASCADE,
    FOREIGN KEY (tahun_id) REFERENCES tahun(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_by) REFERENCES users(id) ON DELETE RESTRICT,
    
    UNIQUE KEY unique_assignment (user_id, opd_id, tahun_id),
    INDEX idx_user_year (user_id, tahun_id),
    INDEX idx_opd_year (opd_id, tahun_id),
    INDEX idx_status (status)
);

-- 2. Enhanced unit_kearsipan dengan penanggung jawab
ALTER TABLE unit_kearsipan 
ADD COLUMN user_id INT NULL COMMENT 'Penanggung jawab UK' AFTER opd_id,
ADD INDEX fk_uk_user (user_id),
ADD CONSTRAINT fk_uk_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL;

-- 3. Enhanced unit_pengolah dengan penanggung jawab
ALTER TABLE unit_pengolah
ADD COLUMN user_id INT NULL COMMENT 'Penanggung jawab UP' AFTER opd_id,
ADD INDEX fk_up_user (user_id),
ADD CONSTRAINT fk_up_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL;

-- 4. Tabel untuk role definitions yang lebih fleksibel
CREATE TABLE user_roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    role_code ENUM('ADMIN', 'PJ_UK', 'PJ_UP', 'AUDITOR') NOT NULL,
    entity_type ENUM('system', 'opd', 'unit_kearsipan', 'unit_pengolah') DEFAULT 'system',
    entity_id INT NULL COMMENT 'ID dari entity terkait (opd_id, unit_id, dll)',
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_role_entity (user_id, role_code, entity_type, entity_id),
    INDEX idx_user_role (user_id, role_code),
    INDEX idx_role_entity (role_code, entity_type, entity_id)
);
```

### **2. Context Resolution View**

```sql
-- View untuk resolve user context berdasarkan role
CREATE VIEW v_user_context_resolution AS
SELECT 
    u.id as user_id,
    u.username,
    u.nama_lengkap,
    u.level_id,
    
    -- Role resolution
    CASE 
        WHEN EXISTS(SELECT 1 FROM user_roles WHERE user_id = u.id AND role_code = 'ADMIN') THEN 'ADMIN'
        WHEN EXISTS(SELECT 1 FROM unit_kearsipan WHERE user_id = u.id) THEN 'PJ_UK'
        WHEN EXISTS(SELECT 1 FROM unit_pengolah WHERE user_id = u.id) THEN 'PJ_UP'  
        WHEN EXISTS(SELECT 1 FROM auditor_assignments WHERE user_id = u.id AND status = 'active') THEN 'AUDITOR'
        ELSE 'UNDEFINED'
    END as primary_role,
    
    -- Context resolution for PJ_UK
    uk.id as unit_kearsipan_id,
    uk.nama_unit as nama_unit_kearsipan,
    uk.opd_id as uk_opd_id,
    opd_uk.nama_opd as uk_nama_opd,
    
    -- Context resolution for PJ_UP
    up.id as unit_pengolah_id,
    up.nama_unit as nama_unit_pengolah,
    up.opd_id as up_opd_id,
    opd_up.nama_opd as up_nama_opd,
    
    -- Context resolution for AUDITOR (current active assignments)
    GROUP_CONCAT(DISTINCT aa.opd_id) as auditor_opd_ids,
    GROUP_CONCAT(DISTINCT opd_audit.nama_opd) as auditor_opd_names

FROM users u
LEFT JOIN unit_kearsipan uk ON u.id = uk.user_id
LEFT JOIN opd opd_uk ON uk.opd_id = opd_uk.id
LEFT JOIN unit_pengolah up ON u.id = up.user_id  
LEFT JOIN opd opd_up ON up.opd_id = opd_up.id
LEFT JOIN auditor_assignments aa ON u.id = aa.user_id AND aa.status = 'active'
LEFT JOIN opd opd_audit ON aa.opd_id = opd_audit.id

WHERE u.status = 'aktif'
GROUP BY u.id;
```

---

## **🔧 ENHANCED AUTH CLASS**

### **Role-Based Context Resolution**

```php
<?php
class RoleBasedAuth extends Auth {
    
    /**
     * Get user context berdasarkan role
     */
    public function getUserContext($user_id) {
        $stmt = $this->conn->prepare("SELECT * FROM v_user_context_resolution WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $context = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$context) {
            return null;
        }
        
        // Process context berdasarkan role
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
     * Admin context - akses semua
     */
    private function getAdminContext($context) {
        return [
            'role' => 'ADMIN',
            'permissions' => [
                'access_all_opd' => true,
                'access_all_uk' => true,
                'access_all_up' => true,
                'manage_users' => true,
                'manage_assignments' => true,
                'view_all_reports' => true
            ],
            'scoped_data' => null, // No scoping untuk admin
            'available_opd' => $this->getAllOPD(),
            'can_switch_context' => true
        ];
    }
    
    /**
     * Penanggung Jawab UK context
     */
    private function getPJUKContext($context) {
        return [
            'role' => 'PJ_UK',
            'permissions' => [
                'manage_uk_data' => true,
                'submit_uk_evaluation' => true,
                'view_uk_reports' => true,
                'manage_uk_users' => false
            ],
            'scoped_data' => [
                'opd_id' => $context['uk_opd_id'],
                'unit_kearsipan_id' => $context['unit_kearsipan_id'],
                'nama_opd' => $context['uk_nama_opd'],
                'nama_unit' => $context['nama_unit_kearsipan']
            ],
            'available_opd' => [$context['uk_opd_id']], // Hanya OPD sendiri
            'can_switch_context' => false
        ];
    }
    
    /**
     * Penanggung Jawab UP context  
     */
    private function getPJUPContext($context) {
        return [
            'role' => 'PJ_UP',
            'permissions' => [
                'manage_up_data' => true,
                'submit_up_evaluation' => true,
                'view_up_reports' => true,
                'manage_up_users' => false
            ],
            'scoped_data' => [
                'opd_id' => $context['up_opd_id'],
                'unit_pengolah_id' => $context['unit_pengolah_id'],
                'nama_opd' => $context['up_nama_opd'],
                'nama_unit' => $context['nama_unit_pengolah']
            ],
            'available_opd' => [$context['up_opd_id']], // Hanya OPD sendiri
            'can_switch_context' => false
        ];
    }
    
    /**
     * Auditor context - multi OPD yang ditugaskan
     */
    private function getAuditorContext($context) {
        $assigned_opd_ids = explode(',', $context['auditor_opd_ids']);
        $assigned_opd_names = explode(',', $context['auditor_opd_names']);
        
        $available_opd = [];
        for ($i = 0; $i < count($assigned_opd_ids); $i++) {
            $available_opd[] = [
                'opd_id' => $assigned_opd_ids[$i],
                'nama_opd' => $assigned_opd_names[$i] ?? ''
            ];
        }
        
        return [
            'role' => 'AUDITOR',
            'permissions' => [
                'audit_uk' => true,
                'audit_up' => true,
                'create_lhas' => true,
                'view_audit_reports' => true,
                'submit_audit_results' => true
            ],
            'scoped_data' => [
                'assigned_opd_ids' => $assigned_opd_ids,
                'current_opd_id' => $assigned_opd_ids[0] ?? null, // Default ke OPD pertama
                'can_audit_multiple' => count($assigned_opd_ids) > 1
            ],
            'available_opd' => $available_opd,
            'can_switch_context' => count($assigned_opd_ids) > 1
        ];
    }
    
    /**
     * Switch context untuk multi-role users (terutama auditor)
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
        
        $this->logSecurityEvent($_SESSION['user_id'], 'context_switch', [
            'to_opd_id' => $target_opd_id,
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
                return $_SESSION['current_opd_id'] ?? null; // Admin bisa pilih
                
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
     * Check permission dengan context awareness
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
                return true; // Admin akses semua
            }
            
            // Check if user has access to this OPD
            $available_opd_ids = array_column($context['available_opd'], 'opd_id');
            return in_array($target_opd_id, $available_opd_ids);
        }
        
        return true;
    }
    
    /**
     * Get data filter untuk query scoping
     */
    public function getDataFilter() {
        $context = $this->getCurrentUserContext();
        
        if (!$context) {
            return ['error' => 'No context'];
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
}
?>
```

---

## **📋 IMPLEMENTATION USAGE EXAMPLES**

### **1. Updated dataUmum.php dengan Role Context**

```php
<?php
require_once __DIR__ . '/../../lib/config.php';
require_once __DIR__ . '/../../lib/role_auth.php';

$auth = new RoleBasedAuth($conn);

// Check authentication
if (!$auth->isAuthenticated()) {
    header('Location: /simfoni/page/auth/login.php');
    exit;
}

// Get data filter berdasarkan role
$filter = $auth->getDataFilter();

if (isset($filter['error'])) {
    die('Error: ' . $filter['error']);
}

// Ambil context yang sudah ter-resolve
$opd_id = $filter['opd_id'];
$unit_kearsipan_id = $filter['unit_kearsipan_id'];
$current_user_id = $filter['user_id'];

// Check permission
if (!$auth->canAccess('manage_uk_data', $opd_id)) {
    die('Error: Anda tidak memiliki akses untuk mengelola data UK.');
}

// Validasi role-specific access
if ($filter['role'] !== 'ADMIN' && $filter['role'] !== 'PJ_UK') {
    die('Error: Akses hanya untuk Penanggung Jawab UK atau Admin.');
}

// ... rest of code dengan data yang sudah ter-filter otomatis
```

### **2. Auditor Assignment Management (masterTugas.php)**

```php
<?php
// Only ADMIN can manage assignments
if (!$auth->canAccess('manage_assignments')) {
    die('Access denied');
}

// Assign auditor to multiple OPD
if ($_POST['action'] === 'assign_auditor') {
    $auditor_id = $_POST['auditor_id'];
    $opd_ids = $_POST['opd_ids']; // Array of OPD IDs
    $tahun_id = $_POST['tahun_id'];
    
    $conn->beginTransaction();
    
    try {
        // Clear existing assignments for this year
        $stmt = $conn->prepare("DELETE FROM auditor_assignments WHERE user_id = ? AND tahun_id = ?");
        $stmt->execute([$auditor_id, $tahun_id]);
        
        // Insert new assignments
        foreach ($opd_ids as $opd_id) {
            $stmt = $conn->prepare("
                INSERT INTO auditor_assignments (user_id, opd_id, tahun_id, assigned_by, start_date) 
                VALUES (?, ?, ?, ?, CURDATE())
            ");
            $stmt->execute([$auditor_id, $opd_id, $tahun_id, $_SESSION['user_id']]);
        }
        
        $conn->commit();
        echo json_encode(['success' => true, 'message' => 'Auditor berhasil ditugaskan']);
        
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
    exit;
}
?>
```

### **3. Context Switching untuk Auditor**

```php
<!-- UI untuk switch OPD context (khusus auditor multi-OPD) -->
<?php 
$context = $auth->getCurrentUserContext();
if ($context['can_switch_context'] && count($context['available_opd']) > 1): 
?>
<div class="context-switcher mb-3">
    <label class="form-label">OPD yang sedang diaudit:</label>
    <select class="form-select" id="opdContextSwitch">
        <?php foreach ($context['available_opd'] as $opd): ?>
        <option value="<?= $opd['opd_id'] ?>" 
                <?= ($opd['opd_id'] == $auth->getCurrentOPDId()) ? 'selected' : '' ?>>
            <?= htmlspecialchars($opd['nama_opd']) ?>
        </option>
        <?php endforeach; ?>
    </select>
</div>

<script>
document.getElementById('opdContextSwitch').addEventListener('change', function() {
    const opd_id = this.value;
    
    fetch('/simfoni/lib/switch_context.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({opd_id: opd_id})
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    });
});
</script>
<?php endif; ?>
```

---

## **✅ BENEFITS DARI DESIGN INI**

### **1. Role Clarity**
- ✅ **PJ UK** hanya akses unit kearsipan yang dia tanggung jawab
- ✅ **PJ UP** hanya akses unit pengolah yang dia tanggung jawab  
- ✅ **Auditor** akses multiple OPD sesuai penugasan
- ✅ **Admin** akses semua dengan full control

### **2. Data Security**  
- ✅ Automatic data scoping berdasarkan role
- ✅ Tidak ada hard-coded values lagi
- ✅ Context-aware permission system
- ✅ Audit trail untuk context switching

### **3. Flexibility**
- ✅ Auditor bisa ditugaskan ke multiple OPD
- ✅ Dynamic OPD context switching untuk auditor
- ✅ Admin bisa switch ke role manapun untuk testing
- ✅ Easy role management melalui database

### **4. Maintainability**
- ✅ Centralized auth logic
- ✅ Consistent permission checking
- ✅ Easy to extend untuk role baru
- ✅ Clear separation of concerns

**HASIL: Sistem auth yang robust, secure, dan sesuai business logic SIMFONI!** 🔐✨

---

## **🚪 DETAILED LOGIN PROCESS FLOW**

### **📋 STEP-BY-STEP LOGIN FLOW**

#### **🔹 Step 1: User Input Credentials**
```
User mengakses: /simfoni/page/auth/login.php
Input: username + password
```

#### **🔹 Step 2: Credential Validation**
```php
// Validasi basic credentials
$stmt = $conn->prepare("SELECT id, username, password_hash, nama_lengkap, status FROM users WHERE username = ? AND status = 'aktif'");
$stmt->execute([$username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user || !password_verify($password, $user['password_hash'])) {
    // LOGIN GAGAL
    return false;
}
```

#### **🔹 Step 3: Role Detection & Context Resolution**
```php
// Query ke v_user_context_resolution untuk determine role
$stmt = $conn->prepare("SELECT * FROM v_user_context_resolution WHERE user_id = ?");
$stmt->execute([$user['id']]);
$context = $stmt->fetch(PDO::FETCH_ASSOC);

// Hasil dari database view:
switch ($context['primary_role']) {
    case 'ADMIN': 
        // Context: All access, can switch to any OPD
        break;
    case 'PJ_UK': 
        // Context: Specific UK + OPD from unit_kearsipan.user_id
        break;
    case 'PJ_UP': 
        // Context: Specific UP + OPD from unit_pengolah.user_id  
        break;
    case 'AUDITOR': 
        // Context: Multiple OPD from auditor_assignments
        break;
    case 'UNDEFINED':
        // LOGIN DITOLAK - User tidak punya role
        break;
}
```

#### **🔹 Step 4: Permission & Menu Generation**
```php
// Generate permissions berdasarkan role
$permissions = $auth->getUserContext($user['id']);

// Generate allowed menus
$menuRenderer = new MenuRenderer($conn, $permissions);
$allowed_menus = $menuRenderer->getAllowedMenus($permissions['role']);

// Store to session
$_SESSION['user_id'] = $user['id'];
$_SESSION['user_context'] = $permissions;
$_SESSION['allowed_menus'] = $allowed_menus;
```

#### **🔹 Step 5: Initial Context Setup**
```php
// Set initial working context
if ($permissions['role'] === 'AUDITOR' && $permissions['can_switch_context']) {
    $_SESSION['current_opd_id'] = $permissions['scoped_data']['current_opd_id']; // First assigned OPD
} else {
    $_SESSION['current_opd_id'] = $permissions['scoped_data']['opd_id'] ?? null;
}
```

#### **🔹 Step 6: Security Logging**
```php
// Log successful login
$auth->logSecurityEvent($user['id'], 'login_success', [
    'role' => $permissions['role'],
    'ip_address' => $_SERVER['REMOTE_ADDR'],
    'user_agent' => $_SERVER['HTTP_USER_AGENT'],
    'login_time' => date('Y-m-d H:i:s')
]);
```

#### **🔹 Step 7: Redirect to Dashboard**
```php
// Redirect ke halaman beranda dengan context sudah ter-set
header('Location: /simfoni/page/beranda.php');
exit;
```

---

## **🎯 LOGIN RESULT SCENARIOS**

### **📊 Scenario 1: ADMIN Login Success**

**Input:**
- Username: `admin`
- Password: `correct_password`

**Database Check Results:**
```sql
-- v_user_context_resolution hasil:
user_id: 1
primary_role: 'ADMIN'
unit_kearsipan_id: NULL
unit_pengolah_id: NULL
auditor_opd_ids: NULL
```

**Generated Context:**
```php
$_SESSION['user_context'] = [
    'user_id' => 1,
    'nama_lengkap' => 'Super Administrator',
    'role' => 'ADMIN',
    'permissions' => [
        'access_all_opd' => true,
        'access_all_uk' => true,
        'access_all_up' => true,
        'manage_users' => true,
        'manage_assignments' => true,
        'view_all_reports' => true
    ],
    'scoped_data' => null, // No scoping
    'available_opd' => [...], // All OPD
    'can_switch_context' => true
];
```

**Menu Generated:**
- ✅ Dashboard
- ✅ Master Data (ALL submenu)
- ✅ Unit Kearsipan (ALL submenu)
- ✅ Unit Pengolah (ALL submenu)  
- ✅ Auditor (ALL submenu)
- ✅ Laporan (ALL submenu)
- ✅ Bantuan

**UI Elements After Login:**
```html
<!-- Navbar will show -->
<nav class="navbar">
    <!-- Full navigation menu -->
    <!-- User dropdown shows: "Super Administrator [ADMIN]" -->
    <!-- Context info shows: "Administrator Access" -->
    <!-- Context switcher: Dropdown semua OPD -->
</nav>
```

---

### **📊 Scenario 2: PJ_UK Login Success**

**Input:**
- Username: `pj_uk_dinkes`
- Password: `correct_password`

**Database Check Results:**
```sql
-- v_user_context_resolution hasil:
user_id: 15
primary_role: 'PJ_UK'
unit_kearsipan_id: 3
nama_unit_kearsipan: 'Unit Kearsipan Dinkes'
uk_opd_id: 5
uk_nama_opd: 'Dinas Kesehatan'
```

**Generated Context:**
```php
$_SESSION['user_context'] = [
    'user_id' => 15,
    'nama_lengkap' => 'Budi Santoso',
    'role' => 'PJ_UK',
    'permissions' => [
        'manage_uk_data' => true,
        'submit_uk_evaluation' => true,
        'view_uk_reports' => true,
        'manage_uk_users' => false
    ],
    'scoped_data' => [
        'opd_id' => 5,
        'unit_kearsipan_id' => 3,
        'nama_opd' => 'Dinas Kesehatan',
        'nama_unit' => 'Unit Kearsipan Dinkes'
    ],
    'available_opd' => [5], // Only Dinkes
    'can_switch_context' => false
];
```

**Menu Generated:**
- ✅ Dashboard
- ❌ Master Data (NO ACCESS)
- ✅ Unit Kearsipan (UK submenu only)
  - ✅ Data Umum UK
  - ✅ Evaluasi Mandiri UK
  - ✅ LHAS UK
- ❌ Unit Pengolah (NO ACCESS)
- ❌ Auditor (NO ACCESS)
- ✅ Laporan (LIMITED - LHAS only)
- ✅ Bantuan

**UI Elements After Login:**
```html
<nav class="navbar">
    <!-- Limited navigation menu -->
    <!-- User dropdown shows: "Budi Santoso [PJ_UK]" -->
    <!-- Context info shows: "OPD: Dinas Kesehatan, Unit: Unit Kearsipan Dinkes" -->
    <!-- NO context switcher (can_switch_context = false) -->
</nav>
```

**Data Scoping:**
- Semua query otomatis ter-filter: `WHERE opd_id = 5 AND unit_kearsipan_id = 3`
- User hanya lihat data UK Dinkes

---

### **📊 Scenario 3: PJ_UP Login Success**

**Input:**
- Username: `pj_up_bappeda`
- Password: `correct_password`

**Database Check Results:**
```sql
-- v_user_context_resolution hasil:
user_id: 22
primary_role: 'PJ_UP'
unit_pengolah_id: 8
nama_unit_pengolah: 'Unit Arsip Bappeda'
up_opd_id: 12
up_nama_opd: 'Bappeda Litbang'
```

**Generated Context:**
```php
$_SESSION['user_context'] = [
    'user_id' => 22,
    'nama_lengkap' => 'Siti Nurhaliza',
    'role' => 'PJ_UP',
    'permissions' => [
        'manage_up_data' => true,
        'submit_up_evaluation' => true,
        'view_up_reports' => true,
        'manage_up_users' => false
    ],
    'scoped_data' => [
        'opd_id' => 12,
        'unit_pengolah_id' => 8,
        'nama_opd' => 'Bappeda Litbang',
        'nama_unit' => 'Unit Arsip Bappeda'
    ],
    'available_opd' => [12], // Only Bappeda
    'can_switch_context' => false
];
```

**Menu Generated:**
- ✅ Dashboard
- ❌ Master Data (NO ACCESS)
- ❌ Unit Kearsipan (NO ACCESS)
- ✅ Unit Pengolah (UP submenu only)
  - ✅ Data Umum UP
  - ✅ Evaluasi Mandiri UP
  - ✅ LHAS UP
- ❌ Auditor (NO ACCESS)
- ✅ Laporan (LIMITED - LHAS only)
- ✅ Bantuan

**Data Scoping:**
- Semua query otomatis ter-filter: `WHERE opd_id = 12 AND unit_pengolah_id = 8`
- User hanya lihat data UP Bappeda

---

### **📊 Scenario 4: AUDITOR Multi-OPD Login Success**

**Input:**
- Username: `auditor_senior`
- Password: `correct_password`

**Database Check Results:**
```sql
-- v_user_context_resolution hasil:
user_id: 35
primary_role: 'AUDITOR'
auditor_opd_ids: '5,12,18,23' -- Assigned to 4 OPD
auditor_opd_names: 'Dinas Kesehatan,Bappeda Litbang,Dinas Pendidikan,Dinas Sosial'
```

**Generated Context:**
```php
$_SESSION['user_context'] = [
    'user_id' => 35,
    'nama_lengkap' => 'Dr. Ahmad Wijaya',
    'role' => 'AUDITOR',
    'permissions' => [
        'audit_uk' => true,
        'audit_up' => true,
        'create_lhas' => true,
        'view_audit_reports' => true,
        'submit_audit_results' => true
    ],
    'scoped_data' => [
        'assigned_opd_ids' => [5,12,18,23],
        'current_opd_id' => 5, // Default first OPD
        'can_audit_multiple' => true
    ],
    'available_opd' => [
        ['opd_id' => 5, 'nama_opd' => 'Dinas Kesehatan'],
        ['opd_id' => 12, 'nama_opd' => 'Bappeda Litbang'],
        ['opd_id' => 18, 'nama_opd' => 'Dinas Pendidikan'],
        ['opd_id' => 23, 'nama_opd' => 'Dinas Sosial'],
    ],
    'can_switch_context' => true
];

// Initial session
$_SESSION['current_opd_id'] = 5; // Dinas Kesehatan
```

**Menu Generated:**
- ✅ Dashboard
- ❌ Master Data (NO ACCESS)
- ❌ Unit Kearsipan (NO ACCESS - will see through Auditor menu)
- ❌ Unit Pengolah (NO ACCESS - will see through Auditor menu)
- ✅ Auditor (ALL submenu)
  - ✅ Audit Unit Kearsipan
  - ✅ Audit Unit Pengolah
  - ✅ Buat LHAS
- ✅ Laporan (ALL submenu)
  - ✅ Laporan LHAS
  - ✅ Rekapitulasi
  - ✅ BAB II
- ✅ Bantuan

**UI Elements After Login:**
```html
<nav class="navbar">
    <!-- Auditor-specific navigation -->
    <!-- User dropdown shows: "Dr. Ahmad Wijaya [AUDITOR]" -->
    <!-- Context info shows: "OPD: Dinas Kesehatan" -->
</nav>

<!-- Context Switcher appears -->
<div class="context-switcher">
    <select id="opdContextSwitcher">
        <option value="5" selected>Dinas Kesehatan</option>
        <option value="12">Bappeda Litbang</option>
        <option value="18">Dinas Pendidikan</option>
        <option value="23">Dinas Sosial</option>
    </select>
</div>
```

**Data Scoping:**
- Initial scope: `WHERE opd_id = 5` (Dinas Kesehatan)
- Bisa switch ke OPD lain dalam penugasan
- Auditor bisa lihat semua UK + UP dalam OPD yang sedang aktif

---

### **📊 Scenario 5: LOGIN FAILED Scenarios**

#### **🚫 Invalid Credentials**
```php
// Username/password salah
$result = [
    'success' => false,
    'message' => 'Username atau password tidak valid',
    'redirect' => '/simfoni/page/auth/login.php?error=invalid_credentials'
];
```

#### **🚫 User Inactive**
```php
// User ada tapi status = 'nonaktif'
$result = [
    'success' => false,
    'message' => 'Akun Anda telah dinonaktifkan. Hubungi administrator.',
    'redirect' => '/simfoni/page/auth/login.php?error=account_inactive'
];
```

#### **🚫 No Role Assigned**
```php
// primary_role = 'UNDEFINED'
$result = [
    'success' => false,
    'message' => 'Akun Anda belum memiliki role. Hubungi administrator.',
    'redirect' => '/simfoni/page/auth/login.php?error=no_role'
];
```

#### **🚫 Auditor No Active Assignment**
```php
// User adalah auditor tapi tidak ada assignment aktif
$result = [
    'success' => false,
    'message' => 'Anda belum memiliki tugas audit aktif. Hubungi administrator.',
    'redirect' => '/simfoni/page/auth/login.php?error=no_assignment'
];
```

---

## **⚡ PERFORMANCE & SECURITY CONSIDERATIONS**

### **🔐 Security Measures**
- ✅ **Password hashing** dengan `password_hash()`
- ✅ **Session regeneration** setelah login sukses
- ✅ **Login attempt limiting** (3 failed attempts = temp lock)
- ✅ **IP-based protection** untuk brute force
- ✅ **Audit logging** semua login activity
- ✅ **Session timeout** otomatis
- ✅ **CSRF protection** pada login form

### **⚡ Performance Optimizations**
- ✅ **Single view query** untuk context resolution
- ✅ **Session caching** context yang sudah resolve
- ✅ **Menu caching** hasil generation
- ✅ **Database indexing** optimal untuk auth queries
- ✅ **Lazy loading** permissions hanya saat diperlukan

### **🛡️ Error Handling**
```php
// Comprehensive error handling
try {
    $context = $auth->getUserContext($user_id);
    if (!$context) {
        throw new AuthException('Unable to resolve user context');
    }
} catch (AuthException $e) {
    error_log("Auth Error: " . $e->getMessage());
    // Redirect to error page with appropriate message
} catch (PDOException $e) {
    error_log("Database Error: " . $e->getMessage());
    // Redirect to maintenance page
}
```

---

## **🎯 POST-LOGIN USER EXPERIENCE**

### **Dashboard Landing Page**
Setelah login sukses, user akan melihat:

1. **Navigation Menu** - Sesuai role dan permissions
2. **Context Info** - OPD/Unit yang sedang aktif
3. **Quick Stats** - Data summary sesuai scope
4. **Context Switcher** - Jika applicable (Auditor/Admin)
5. **Recent Activity** - Log aktivitas terakhir
6. **Notifications** - Alert terkait role

### **Data Access Pattern**
```php
// Semua query otomatis ter-scope
$auth = new RoleBasedAuth($conn);
$filter = $auth->getDataFilter();

// Query example untuk data UK
$stmt = $conn->prepare("
    SELECT * FROM data_umum_uk 
    WHERE opd_id = ? 
    " . ($filter['unit_kearsipan_id'] ? " AND unit_kearsipan_id = ?" : "")
);

$params = [$filter['opd_id']];
if ($filter['unit_kearsipan_id']) {
    $params[] = $filter['unit_kearsipan_id'];
}

$stmt->execute($params);
```

**HASIL: Login flow yang secure, context-aware, dan user-friendly! Ready untuk implementation!** 🚀🔐
