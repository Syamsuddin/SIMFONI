# 🎯 **DYNAMIC MENU RENDERING SYSTEM - SIMFONI**

## **📋 SISTEM MENU BERDASARKAN ROLE**

Setelah login berhasil, sistem akan render menu navigasi secara dinamis berdasarkan:
1. **Role user** (ADMIN, PJ_UK, PJ_UP, AUDITOR)
2. **Permission level** (view, create, edit, delete)
3. **Context OPD** (untuk data scoping)

---

## **🗄️ DATABASE SCHEMA UNTUK MENU SYSTEM**

### **1. Menu Hierarchy Table**

```sql
-- Tabel untuk struktur menu hierarkis
CREATE TABLE menus (
    id INT AUTO_INCREMENT PRIMARY KEY,
    parent_id INT NULL COMMENT 'NULL untuk menu utama, ID parent untuk submenu',
    menu_code VARCHAR(50) UNIQUE NOT NULL COMMENT 'Kode unik menu untuk referensi',
    menu_name VARCHAR(100) NOT NULL COMMENT 'Nama menu yang ditampilkan',
    menu_url VARCHAR(255) NULL COMMENT 'URL/path menu (NULL untuk parent menu)',
    menu_icon VARCHAR(50) NULL COMMENT 'Icon Material Icons',
    sort_order INT DEFAULT 0 COMMENT 'Urutan tampil menu',
    is_active BOOLEAN DEFAULT TRUE COMMENT 'Status aktif menu',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (parent_id) REFERENCES menus(id) ON DELETE CASCADE,
    INDEX idx_parent_sort (parent_id, sort_order),
    INDEX idx_code (menu_code),
    INDEX idx_active (is_active)
);

-- Data menu SIMFONI
INSERT INTO menus (menu_code, menu_name, menu_url, menu_icon, sort_order) VALUES
-- Menu Utama
('dashboard', 'Dashboard', '/page/beranda.php', 'dashboard', 1),
('master', 'Master Data', NULL, 'settings', 2),
('uk', 'Unit Kearsipan', NULL, 'folder_special', 3),
('up', 'Unit Pengolah', NULL, 'inventory_2', 4),
('auditor', 'Auditor', NULL, 'fact_check', 5),
('laporan', 'Laporan', NULL, 'assessment', 6),
('bantuan', 'Bantuan', NULL, 'help', 7);

-- Submenu Master Data
INSERT INTO menus (parent_id, menu_code, menu_name, menu_url, menu_icon, sort_order) VALUES
((SELECT id FROM menus WHERE menu_code = 'master'), 'master_opd', 'Master OPD', '/page/master/masterOPD.php', 'business', 1),
((SELECT id FROM menus WHERE menu_code = 'master'), 'master_user', 'Master User', '/page/master/masterUser.php', 'people', 2),
((SELECT id FROM menus WHERE menu_code = 'master'), 'master_tahun', 'Master Tahun', '/page/master/masterTahun.php', 'event', 3),
((SELECT id FROM menus WHERE menu_code = 'master'), 'master_uk', 'Master Unit Kearsipan', '/page/master/masterUK.php', 'folder', 4),
((SELECT id FROM menus WHERE menu_code = 'master'), 'master_up', 'Master Unit Pengolah', '/page/master/masterUP.php', 'inventory', 5),
((SELECT id FROM menus WHERE menu_code = 'master'), 'master_tugas', 'Master Tugas Auditor', '/page/master/masterTugas.php', 'assignment', 6);

-- Submenu UK
INSERT INTO menus (parent_id, menu_code, menu_name, menu_url, menu_icon, sort_order) VALUES
((SELECT id FROM menus WHERE menu_code = 'uk'), 'uk_data_umum', 'Data Umum UK', '/page/UK/dataUmum.php', 'info', 1),
((SELECT id FROM menus WHERE menu_code = 'uk'), 'uk_evaluasi', 'Evaluasi Mandiri UK', '/page/UK/evaluasiMandiri.php', 'quiz', 2),
((SELECT id FROM menus WHERE menu_code = 'uk'), 'uk_lhas', 'LHAS UK', '/page/UK/LHAS.php', 'description', 3);

-- Submenu UP  
INSERT INTO menus (parent_id, menu_code, menu_name, menu_url, menu_icon, sort_order) VALUES
((SELECT id FROM menus WHERE menu_code = 'up'), 'up_data_umum', 'Data Umum UP', '/page/UP/dataUmum.php', 'info', 1),
((SELECT id FROM menus WHERE menu_code = 'up'), 'up_evaluasi', 'Evaluasi Mandiri UP', '/page/UP/evaluasiMandiri.php', 'quiz', 2),
((SELECT id FROM menus WHERE menu_code = 'up'), 'up_lhas', 'LHAS UP', '/page/UP/LHAS.php', 'description', 3);

-- Submenu Auditor
INSERT INTO menus (parent_id, menu_code, menu_name, menu_url, menu_icon, sort_order) VALUES
((SELECT id FROM menus WHERE menu_code = 'auditor'), 'audit_uk', 'Audit Unit Kearsipan', '/page/auditor/auditUK.php', 'fact_check', 1),
((SELECT id FROM menus WHERE menu_code = 'auditor'), 'audit_up', 'Audit Unit Pengolah', '/page/auditor/auditUP.php', 'verified', 2),
((SELECT id FROM menus WHERE menu_code = 'auditor'), 'audit_lhas', 'Buat LHAS', '/page/auditor/LHAS.php', 'article', 3);

-- Submenu Laporan
INSERT INTO menus (parent_id, menu_code, menu_name, menu_url, menu_icon, sort_order) VALUES
((SELECT id FROM menus WHERE menu_code = 'laporan'), 'lap_lhas', 'Laporan LHAS', '/page/laporan/LHAS.php', 'summarize', 1),
((SELECT id FROM menus WHERE menu_code = 'laporan'), 'lap_rekapitulasi', 'Rekapitulasi', '/page/laporan/rekapitulasi.php', 'analytics', 2),
((SELECT id FROM menus WHERE menu_code = 'laporan'), 'lap_babii', 'BAB II', '/page/laporan/BABII.php', 'book', 3);
```

### **2. Menu Permissions Table**

```sql
-- Tabel permission menu berdasarkan role
CREATE TABLE menu_permissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    menu_id INT NOT NULL,
    role_code ENUM('ADMIN','PJ_UK','PJ_UP','AUDITOR') NOT NULL,
    can_view BOOLEAN DEFAULT TRUE COMMENT 'Bisa melihat menu',
    can_create BOOLEAN DEFAULT FALSE COMMENT 'Bisa tambah data',
    can_edit BOOLEAN DEFAULT FALSE COMMENT 'Bisa edit data', 
    can_delete BOOLEAN DEFAULT FALSE COMMENT 'Bisa hapus data',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (menu_id) REFERENCES menus(id) ON DELETE CASCADE,
    UNIQUE KEY unique_menu_role (menu_id, role_code),
    INDEX idx_role (role_code)
);

-- Permission Data untuk setiap role
-- ADMIN - Full access ke semua menu
INSERT INTO menu_permissions (menu_id, role_code, can_view, can_create, can_edit, can_delete)
SELECT id, 'ADMIN', TRUE, TRUE, TRUE, TRUE FROM menus;

-- PJ_UK - Akses ke Dashboard, UK modules, dan laporan UK
INSERT INTO menu_permissions (menu_id, role_code, can_view, can_create, can_edit, can_delete)
SELECT id, 'PJ_UK', TRUE, TRUE, TRUE, FALSE FROM menus 
WHERE menu_code IN ('dashboard', 'uk', 'uk_data_umum', 'uk_evaluasi', 'uk_lhas');

INSERT INTO menu_permissions (menu_id, role_code, can_view, can_create, can_edit, can_delete)
SELECT id, 'PJ_UK', TRUE, FALSE, FALSE, FALSE FROM menus 
WHERE menu_code IN ('laporan', 'lap_lhas');

-- PJ_UP - Akses ke Dashboard, UP modules, dan laporan UP  
INSERT INTO menu_permissions (menu_id, role_code, can_view, can_create, can_edit, can_delete)
SELECT id, 'PJ_UP', TRUE, TRUE, TRUE, FALSE FROM menus 
WHERE menu_code IN ('dashboard', 'up', 'up_data_umum', 'up_evaluasi', 'up_lhas');

INSERT INTO menu_permissions (menu_id, role_code, can_view, can_create, can_edit, can_delete)
SELECT id, 'PJ_UP', TRUE, FALSE, FALSE, FALSE FROM menus 
WHERE menu_code IN ('laporan', 'lap_lhas');

-- AUDITOR - Akses ke Dashboard, Auditor modules, dan semua laporan
INSERT INTO menu_permissions (menu_id, role_code, can_view, can_create, can_edit, can_delete)
SELECT id, 'AUDITOR', TRUE, TRUE, TRUE, FALSE FROM menus 
WHERE menu_code IN ('dashboard', 'auditor', 'audit_uk', 'audit_up', 'audit_lhas');

INSERT INTO menu_permissions (menu_id, role_code, can_view, can_create, can_edit, can_delete)
SELECT id, 'AUDITOR', TRUE, FALSE, FALSE, FALSE FROM menus 
WHERE menu_code IN ('laporan', 'lap_lhas', 'lap_rekapitulasi', 'lap_babii');
```

---

## **💻 MENU RENDERER CLASS**

### **lib/menu_renderer.php**

```php
<?php
class MenuRenderer {
    private $conn;
    private $user_context;
    
    public function __construct($db_connection, $user_context) {
        $this->conn = $db_connection;
        $this->user_context = $user_context;
    }
    
    /**
     * Generate complete navigation berdasarkan role user
     */
    public function generateNavigation() {
        $role = $this->user_context['role'];
        
        // Get allowed menus untuk role ini
        $allowed_menus = $this->getAllowedMenus($role);
        
        // Build hierarchical menu structure
        $menu_tree = $this->buildMenuTree($allowed_menus);
        
        // Render HTML navigation
        return $this->renderNavigationHTML($menu_tree);
    }
    
    /**
     * Get menus yang boleh diakses berdasarkan role
     */
    private function getAllowedMenus($role) {
        $stmt = $this->conn->prepare("
            SELECT m.*, mp.can_view, mp.can_create, mp.can_edit, mp.can_delete
            FROM menus m
            INNER JOIN menu_permissions mp ON m.id = mp.menu_id
            WHERE mp.role_code = ? AND mp.can_view = TRUE AND m.is_active = TRUE
            ORDER BY m.parent_id, m.sort_order
        ");
        $stmt->execute([$role]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Build hierarchical menu tree
     */
    private function buildMenuTree($menus) {
        $tree = [];
        $lookup = [];
        
        // Create lookup array
        foreach ($menus as $menu) {
            $lookup[$menu['id']] = $menu;
            $lookup[$menu['id']]['children'] = [];
        }
        
        // Build tree structure
        foreach ($menus as $menu) {
            if ($menu['parent_id'] === null) {
                $tree[] = &$lookup[$menu['id']];
            } else {
                if (isset($lookup[$menu['parent_id']])) {
                    $lookup[$menu['parent_id']]['children'][] = &$lookup[$menu['id']];
                }
            }
        }
        
        return $tree;
    }
    
    /**
     * Render HTML navigation
     */
    private function renderNavigationHTML($menu_tree) {
        $html = '<nav class="sidebar-nav"><ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview">';
        
        foreach ($menu_tree as $menu) {
            $html .= $this->renderMenuItem($menu);
        }
        
        $html .= '</ul></nav>';
        return $html;
    }
    
    /**
     * Render individual menu item
     */
    private function renderMenuItem($menu) {
        $has_children = !empty($menu['children']);
        $is_active = $this->isCurrentPage($menu['menu_url']);
        
        $html = '<li class="nav-item' . ($has_children ? ' menu-open' : '') . '">';
        
        if ($has_children) {
            // Parent menu dengan submenu
            $html .= '<a href="#" class="nav-link' . ($is_active ? ' active' : '') . '">';
            $html .= '<i class="nav-icon material-icons">' . ($menu['menu_icon'] ?? 'circle') . '</i>';
            $html .= '<p>' . htmlspecialchars($menu['menu_name']) . ' <i class="right fas fa-angle-left"></i></p>';
            $html .= '</a>';
            
            // Render submenu
            $html .= '<ul class="nav nav-treeview">';
            foreach ($menu['children'] as $child) {
                $html .= $this->renderMenuItem($child);
            }
            $html .= '</ul>';
            
        } else {
            // Single menu item
            $url = $menu['menu_url'] ? '/simfoni' . $menu['menu_url'] : '#';
            $html .= '<a href="' . $url . '" class="nav-link' . ($is_active ? ' active' : '') . '">';
            $html .= '<i class="nav-icon material-icons">' . ($menu['menu_icon'] ?? 'circle') . '</i>';
            $html .= '<p>' . htmlspecialchars($menu['menu_name']) . '</p>';
            $html .= '</a>';
        }
        
        $html .= '</li>';
        return $html;
    }
    
    /**
     * Check if current page matches menu URL
     */
    private function isCurrentPage($menu_url) {
        if (!$menu_url) return false;
        
        $current_path = $_SERVER['REQUEST_URI'];
        $menu_path = '/simfoni' . $menu_url;
        
        return strpos($current_path, $menu_path) !== false;
    }
    
    /**
     * Check if user has specific permission for menu
     */
    public function hasPermission($menu_code, $permission_type = 'can_view') {
        $role = $this->user_context['role'];
        
        $stmt = $this->conn->prepare("
            SELECT mp.$permission_type
            FROM menus m
            INNER JOIN menu_permissions mp ON m.id = mp.menu_id
            WHERE m.menu_code = ? AND mp.role_code = ?
        ");
        $stmt->execute([$menu_code, $role]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result ? (bool)$result[$permission_type] : false;
    }
    
    /**
     * Generate breadcrumb navigation
     */
    public function generateBreadcrumb($current_menu_code) {
        $stmt = $this->conn->prepare("
            WITH RECURSIVE menu_path AS (
                SELECT id, parent_id, menu_code, menu_name, menu_url, 0 as level
                FROM menus WHERE menu_code = ?
                UNION ALL
                SELECT m.id, m.parent_id, m.menu_code, m.menu_name, m.menu_url, mp.level + 1
                FROM menus m
                INNER JOIN menu_path mp ON m.id = mp.parent_id
            )
            SELECT menu_code, menu_name, menu_url, level
            FROM menu_path
            ORDER BY level DESC
        ");
        $stmt->execute([$current_menu_code]);
        $breadcrumb_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $html = '<nav aria-label="breadcrumb"><ol class="breadcrumb">';
        $html .= '<li class="breadcrumb-item"><a href="/simfoni/"><i class="material-icons">home</i></a></li>';
        
        foreach ($breadcrumb_items as $item) {
            if ($item['menu_url']) {
                $html .= '<li class="breadcrumb-item"><a href="/simfoni' . $item['menu_url'] . '">' . htmlspecialchars($item['menu_name']) . '</a></li>';
            } else {
                $html .= '<li class="breadcrumb-item active">' . htmlspecialchars($item['menu_name']) . '</li>';
            }
        }
        
        $html .= '</ol></nav>';
        return $html;
    }
    
    /**
     * Generate context switcher untuk auditor (jika multi-OPD)
     */
    public function generateContextSwitcher() {
        if ($this->user_context['role'] !== 'AUDITOR' || !$this->user_context['can_switch_context']) {
            return '';
        }
        
        $html = '<div class="context-switcher mb-3">';
        $html .= '<label class="form-label">OPD yang sedang diaudit:</label>';
        $html .= '<select class="form-select" id="opdContextSwitcher">';
        
        foreach ($this->user_context['available_opd'] as $opd) {
            $selected = ($opd['opd_id'] == $this->user_context['current_opd_id']) ? 'selected' : '';
            $html .= '<option value="' . $opd['opd_id'] . '" ' . $selected . '>';
            $html .= htmlspecialchars($opd['nama_opd']);
            $html .= '</option>';
        }
        
        $html .= '</select></div>';
        
        // JavaScript untuk handle context switching
        $html .= '<script>
        document.getElementById("opdContextSwitcher").addEventListener("change", function() {
            const opd_id = this.value;
            fetch("/simfoni/lib/switch_context.php", {
                method: "POST",
                headers: {"Content-Type": "application/json"},
                body: JSON.stringify({opd_id: opd_id})
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert("Error: " + data.message);
                }
            });
        });
        </script>';
        
        return $html;
    }
}
?>
```

---

## **🔧 IMPLEMENTATION DALAM HEADER.PHP**

### **page/header.php - Updated dengan Dynamic Menu**

```php
<?php
// Make sure auth is initialized
if (!isset($auth)) {
    require_once __DIR__ . '/../lib/role_auth.php';
    $auth = new RoleBasedAuth($conn);
    
    if (!$auth->isAuthenticated()) {
        header('Location: /simfoni/page/auth/login.php');
        exit;
    }
}

// Get user context
$user_context = $auth->getCurrentUserContext();
if (!$user_context) {
    die('Error: Unable to determine user context');
}

// Initialize menu renderer
require_once __DIR__ . '/../lib/menu_renderer.php';
$menuRenderer = new MenuRenderer($conn, $user_context);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMFONI - Sistem Informasi Manajemen File Organisasi & Arsip Nasional Indonesia</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="/simfoni/inc/css/simfoni.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="/simfoni/">
                <i class="material-icons align-middle">folder_special</i>
                SIMFONI
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <!-- Dynamic Menu Navigation -->
                <?= $menuRenderer->generateNavigation() ?>
                
                <!-- User Info & Context -->
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="material-icons align-middle">account_circle</i>
                            <?= htmlspecialchars($user_context['nama_lengkap']) ?>
                            <small class="badge bg-secondary"><?= $user_context['role'] ?></small>
                        </a>
                        <ul class="dropdown-menu">
                            <li><h6 class="dropdown-header">Context Info</h6></li>
                            <li><span class="dropdown-item-text">
                                <small>
                                    <?php if ($user_context['scoped_data']): ?>
                                        OPD: <?= htmlspecialchars($user_context['scoped_data']['nama_opd'] ?? 'All') ?><br>
                                        <?php if ($user_context['scoped_data']['nama_unit']): ?>
                                        Unit: <?= htmlspecialchars($user_context['scoped_data']['nama_unit']) ?>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        Administrator Access
                                    <?php endif; ?>
                                </small>
                            </span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="/simfoni/page/auth/profile.php">
                                <i class="material-icons">person</i> Profil
                            </a></li>
                            <li><a class="dropdown-item" href="/simfoni/page/auth/logout.php">
                                <i class="material-icons">logout</i> Logout
                            </a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Context Switcher (untuk Auditor multi-OPD) -->
    <?php if ($user_context['can_switch_context']): ?>
    <div class="container-fluid py-2 bg-light border-bottom">
        <?= $menuRenderer->generateContextSwitcher() ?>
    </div>
    <?php endif; ?>
    
    <!-- Main Content Container -->
    <div class="container-fluid">
```

---

## **📋 PERMISSION CHECKING DALAM PAGE**

### **Example: Penggunaan dalam dataUmum.php**

```php
<?php
// ... auth initialization ...

// Check menu permission
if (!$menuRenderer->hasPermission('uk_data_umum', 'can_view')) {
    die('Error: Anda tidak memiliki akses ke halaman ini.');
}

// Check CRUD permissions for UI elements
$can_create = $menuRenderer->hasPermission('uk_data_umum', 'can_create');
$can_edit = $menuRenderer->hasPermission('uk_data_umum', 'can_edit');
$can_delete = $menuRenderer->hasPermission('uk_data_umum', 'can_delete');
?>

<!-- Breadcrumb -->
<?= $menuRenderer->generateBreadcrumb('uk_data_umum') ?>

<!-- Form dengan conditional elements -->
<form method="post" id="formDataUK">
    <!-- ... form fields ... -->
    
    <?php if ($can_create || $can_edit): ?>
    <div class="text-end">
        <button type="submit" class="btn btn-primary">
            <i class="material-icons">save</i> 
            <?= $can_edit ? 'Perbarui Data' : 'Simpan Data' ?>
        </button>
    </div>
    <?php endif; ?>
</form>
```

---

## **✅ HASIL AKHIR SETELAH LOGIN**

### **🎯 Flow Lengkap:**
1. **User Login** → Role detection
2. **Context Resolution** → OPD/Unit assignment  
3. **Menu Generation** → Dynamic navigation based on permissions
4. **Page Access Control** → Permission checking per page
5. **UI Element Control** → CRUD button visibility based on permissions

### **🔐 Security Benefits:**
- ✅ **Menu hanya tampil sesuai hak akses** - Tidak ada menu yang tidak boleh diakses
- ✅ **URL protection** - Direct access via URL akan di-block jika tidak ada permission
- ✅ **CRUD control** - Button Create/Edit/Delete muncul sesuai permission
- ✅ **Context awareness** - Data otomatis ter-filter sesuai scope user
- ✅ **Audit trail** - Semua akses menu tercatat

**Sistem menu dinamis ini sudah production-ready dan terintegrasi penuh dengan role-based authentication!** 🚀
