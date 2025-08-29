# QODER - SISTEM ROUTING, HAK AKSES USER, DAN MENU RENDER

## 📋 Daftar Isi

- [Overview Sistem](#overview-sistem)
- [Arsitektur Routing](#arsitektur-routing)
- [Sistem Hak Akses User](#sistem-hak-akses-user)
- [Menu Rendering System](#menu-rendering-system)
- [Database Schema](#database-schema)
- [Implementation Details](#implementation-details)
- [Security Features](#security-features)
- [Best Practices](#best-practices)

## 🎯 Overview Sistem

SIMFONI menggunakan **token-based routing system** yang terintegrasi dengan **role-based access control (RBAC)** dan **dynamic menu rendering**. Sistem ini dirancang untuk memberikan keamanan maksimal dengan single entry point dan kontrol akses berbasis database.

### Komponen Utama

1. **Token-Based Routing** - Sistem navigasi menggunakan token unik 10 karakter
2. **Role-Based Access Control** - 5 level user dengan hak akses berbeda
3. **Dynamic Menu Rendering** - Menu yang dirender berdasarkan role dan database
4. **Context Management** - Manajemen konteks multi-organisasi

---

## 🛣️ Arsitektur Routing

### Single Entry Point Pattern

```php
// index.php - Main Entry Point
$page = filter_input(INPUT_GET, 'page', FILTER_SANITIZE_SPECIAL_CHARS);
$token = empty($page) ? 'w3z8rpqd' : $page; // Default: Beranda
$modurl = './page/' . show($token);

// Validasi dan routing
if ($modurl && is_string($modurl) && strpos($modurl, './page/') === 0 && file_exists($modurl)) {
    include $modurl;
} else {
    include './page/404.php';
}
```

### Token Mapping System

| Token | Module | File Path | Access Level |
|-------|---------|-----------|--------------|
| `w3z8rpqd` | **Beranda** | `beranda.php` | All Users |
| `ek8d9s2v` | **Pengaturan** | `master/pengaturan.php` | Admin Only |
| `ls7k9m2qp` | **Log System** | `master/log.php` | Admin Only |
| `d2rbv0kz` | **Master Tahun** | `master/masterTahun.php` | Admin Only |
| `jx0kw13v` | **Master OPD** | `master/masterOPD.php` | Admin Only |
| `hij12klm34` | **Master Organisasi** | `master/masterOrganisasi.php` | Admin Only |
| `b0w3cpvm` | **Master User** | `master/masterUser.php` | Admin Only |
| `a9d2g8qs` | **Master Auditor** | `master/masterAuditor.php` | Admin Only |
| `n7xv0zpd` | **Master Form UK** | `master/masterUK.php` | Admin Only |
| `u6p3km2c` | **Master Form UP** | `master/masterUP.php` | Admin Only |
| `e9p3as2w` | **Master Jadwal** | `master/masterJadwal.php` | Admin Only |

### UK (Unit Kearsipan) Routes

| Token | Module | File Path | Access Level |
|-------|---------|-----------|--------------|
| `q4c8a1vn` | **Data Umum UK** | `UK/dataUmum.php` | PJ_UK, Auditor |
| `y1v9mtcz` | **Evaluasi Mandiri UK** | `UK/evaluasiMandiri.php` | PJ_UK, Auditor |
| `f7xw2mzn` | **RHAS UK** | `UK/RHAS.php` | PJ_UK, Auditor |
| `h4k8p1ds` | **Evaluasi Final UK** | `UK/evaluasiFinal.php` | PJ_UK, Auditor |
| `g1z7b9xu` | **LAKI UK** | `UK/LAKI.php` | PJ_UK, Auditor |

### UP (Unit Pengolah) Routes

| Token | Module | File Path | Access Level |
|-------|---------|-----------|--------------|
| `t19uvm8k` | **Data Umum UP** | `UP/dataUmum.php` | PJ_UP, Auditor |
| `z2vx7r1p` | **Evaluasi Mandiri UP** | `UP/evaluasiMandiri.php` | PJ_UP, Auditor |
| `j7q3zmwy` | **RHAS UP** | `UP/RHAS.php` | PJ_UP, Auditor |
| `x3mb6zwq` | **Evaluasi Final UP** | `UP/evaluasiFinal.php` | PJ_UP, Auditor |
| `m2b5k7pd` | **LAKI UP** | `UP/LAKI.php` | PJ_UP, Auditor |

### Auditor Routes

| Token | Module | File Path | Access Level |
|-------|---------|-----------|--------------|
| `a1p9sd8e` | **Data Umum Auditor** | `auditor/dataUmum.php` | Auditor Only |
| `e5u3vm9s` | **Evaluasi Mandiri Auditor** | `auditor/evaluasiMandiri.php` | Auditor Only |
| `u8k5x2qn` | **RHAS Auditor** | `auditor/RHAS.php` | Auditor Only |
| `q7w1nd3z` | **Evaluasi Final Auditor** | `auditor/evaluasiFinal.php` | Auditor Only |
| `p4n8bx9m` | **LAKI Auditor** | `auditor/LAKI.php` | Auditor Only |
| `hdyj4uh2` | **Rangkuman Auditor** | `auditor/rangkuman.php` | Auditor Only |

### Routing Security Features

- **Path Traversal Prevention**: Validasi `strpos($modurl, './page/') === 0`
- **File Existence Check**: `file_exists($modurl)` sebelum include
- **Input Sanitization**: `FILTER_SANITIZE_SPECIAL_CHARS`
- **404 Fallback**: Redirect ke halaman 404 jika route tidak valid

---

## 👥 Sistem Hak Akses User

### Role Hierarchy

```
Level 1 (Admin) → Full Access (40+ menus)
    ↓
Level 2 (Auditor) → Multi-OPD Access (16 menus)
    ↓
Level 3 (PJ UK) → UK-specific Access (14 menus)
    ↓
Level 4 (PJ UP) → UP-specific Access (14 menus)
    ↓
Level 5 (Public) → Limited Access (4 menus)
```

### User Levels (levels table)

| Level ID | Role Name | Description | Menu Count |
|----------|-----------|-------------|------------|
| **1** | `admin` | **Super Administrator** - Full system access | 40+ |
| **2** | `auditor` | **Auditor** - Multi-OPD audit capabilities | 16 |
| **3** | `penanggungjawab_uk` | **PJ UK** - Unit Kearsipan Manager | 14 |
| **4** | `penanggungjawab_up` | **PJ UP** - Unit Pengolah Manager | 14 |
| **5** | `Publik` | **Public/Guest** - Limited access | 4 |

### Access Rights Matrix

#### 🔧 Level 1 (Admin) - Complete System Control

**Total Access**: 40+ menu items

**Capabilities:**
- ✅ All Master Data Management
- ✅ All UK/UP/Auditor Modules
- ✅ Complete Reporting System
- ✅ User Management
- ✅ System Configuration
- ✅ Activity Monitoring

**Exclusive Admin Access:**
- Master Tahun, OPD, User, Auditor
- Master Form UK/UP
- Master Jadwal & Organisasi
- System Settings

#### 👨‍💼 Level 2 (Auditor) - Multi-OPD Audit Access

**Total Access**: 16 menu items

**Capabilities:**
- ✅ Cross-organizational audit
- ✅ Multi-OPD context switching
- ✅ Comprehensive reporting
- ✅ Audit trail management

**Access Pattern:**
```sql
-- Auditor assigned OPD
SELECT opd.* FROM opd 
JOIN auditor_assignments aa ON opd.id = aa.opd_id 
WHERE aa.user_id = ? AND aa.tahun_id = ?
```

#### 📁 Level 3 (PJ UK) - Unit Kearsipan Manager

**Total Access**: 14 menu items

**Capabilities:**
- ✅ UK-specific data management
- ✅ UK evaluation workflows
- ✅ UK reporting
- ✅ Archive management

**Restricted To:**
- Only assigned Unit Kearsipan
- UK-specific modules only
- Limited reporting scope

#### 📂 Level 4 (PJ UP) - Unit Pengolah Manager

**Total Access**: 14 menu items

**Capabilities:**
- ✅ UP-specific data management
- ✅ UP evaluation workflows
- ✅ UP reporting
- ✅ Document processing

**Restricted To:**
- Only assigned Unit Pengolah
- UP-specific modules only
- Limited reporting scope

#### 👤 Level 5 (Public) - Guest Access

**Total Access**: 4 menu items

**Capabilities:**
- ✅ Help documentation
- ✅ Public resources
- ✅ Login access

**Limited To:**
- Read-only help content
- Public documentation
- No data access

### Access Control Implementation

```php
// Role-based access control
$allowedRoles = ['auditor', 'admin', 'super_admin'];
if (!in_array($userContext['role'], $allowedRoles)) {
    echo json_encode(['success' => false, 'message' => 'Insufficient permissions']);
    exit;
}
```

---

## 🖼️ Menu Rendering System

### Dynamic Menu Architecture

```php
class MenuRenderer {
    private $conn;
    private $user_context;
    
    public function generateNavigation() {
        $role = $this->user_context['role'];
        $allowed_menus = $this->getAllowedMenus($role);
        $menu_tree = $this->buildMenuTree($allowed_menus);
        return $this->renderNavigationHTML($menu_tree);
    }
}
```

### Menu Structure (menus table)

```sql
CREATE TABLE `menus` (
  `id` int NOT NULL,
  `label` varchar(50) NOT NULL,
  `url` varchar(100) DEFAULT NULL,
  `token` varchar(10) DEFAULT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `parent_id` int DEFAULT NULL,
  `urutan` int DEFAULT '0',
  `definisi` mediumtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### Hierarchical Menu Tree

```
1. Beranda (w3z8rpqd)
2. Admin
   ├── 10. Pengaturan (ek8d9s2v)
   ├── 48. Log System (ls7k9m2qp)
   ├── 11. Master Tahun (d2rbv0kz)
   ├── 12. Master OPD (jx0kw13v)
   ├── 47. Master Organisasi (hij12klm34)
   ├── 13. Master User (b0w3cpvm)
   ├── 14. Master Auditor (a9d2g8qs)
   ├── 15. Master Form UK (n7xv0zpd)
   ├── 16. Master Form UP (u6p3km2c)
   └── 17. Master Jadwal (e9p3as2w)
3. UK
   ├── 19. Data Umum (q4c8a1vn)
   ├── 20. Evaluasi Mandiri (y1v9mtcz)
   ├── 21. RHAS (f7xw2mzn)
   ├── 22. Evaluasi Final (h4k8p1ds)
   └── 23. LAKI (g1z7b9xu)
4. UP
   ├── 24. Data Umum (t19uvm8k)
   ├── 25. Evaluasi Mandiri (z2vx7r1p)
   ├── 26. RHAS (j7q3zmwy)
   ├── 27. Evaluasi Final (x3mb6zwq)
   └── 28. LAKI (m2b5k7pd)
5. Auditor
   ├── 29. Data Umum (a1p9sd8e)
   ├── 30. Evaluasi Mandiri (e5u3vm9s)
   ├── 31. RHAS (u8k5x2qn)
   ├── 32. Evaluasi Final (q7w1nd3z)
   ├── 33. LAKI (p4n8bx9m)
   └── 34. Rangkuman (hdyj4uh2)
6. Laporan
   ├── 35. RHAS (k5l3mz9x)
   ├── 36. LAKI (m8k2w7pd)
   ├── 37. Rangkuman (ksduav31)
   ├── 38. BAB II (p1hvmz47)
   └── 39. Rekapitulasi (zo8wrqjp)
7. Bantuan
   ├── 40. Manual Book (f8w2mqzk)
   └── 41. Peraturan (nx7k3vua)
8. User
   ├── 43. Login (amavcyil)
   ├── 44. Logout (wzpraoep)
   ├── 45. Profil (plhppgnw)
   └── 46. Ubah Password (chpwdmnu)
```

### Menu Rendering by Role

#### Admin Menu (Full Access)
```html
<ul class="navbar-nav me-auto">
  <li class="nav-item"><a href="?page=w3z8rpqd">🏠 Beranda</a></li>
  <li class="nav-item dropdown">
    <a class="dropdown-toggle">⚙️ Admin</a>
    <ul class="dropdown-menu">
      <li><a href="?page=ek8d9s2v">🔧 Pengaturan</a></li>
      <li><a href="?page=d2rbv0kz">📅 Master Tahun</a></li>
      <li><a href="?page=jx0kw13v">🏢 Master OPD</a></li>
      <!-- ... more admin menus -->
    </ul>
  </li>
  <!-- ... other menu sections -->
</ul>
```

#### PJ UK Menu (Limited Access)
```html
<ul class="navbar-nav me-auto">
  <li class="nav-item"><a href="?page=w3z8rpqd">🏠 Beranda</a></li>
  <li class="nav-item dropdown">
    <a class="dropdown-toggle">📁 UK</a>
    <ul class="dropdown-menu">
      <li><a href="?page=q4c8a1vn">ℹ️ Data Umum</a></li>
      <li><a href="?page=y1v9mtcz">📊 Evaluasi Mandiri</a></li>
      <li><a href="?page=f7xw2mzn">📄 RHAS</a></li>
      <!-- ... UK-specific menus only -->
    </ul>
  </li>
  <!-- ... reporting and help sections -->
</ul>
```

---

## 🗄️ Database Schema

### Core Tables

#### access_rights
```sql
CREATE TABLE `access_rights` (
  `id` int NOT NULL,
  `level_id` int NOT NULL,    -- Links to levels.id
  `menu_id` int NOT NULL      -- Links to menus.id
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

#### levels
```sql
CREATE TABLE `levels` (
  `id` int NOT NULL,
  `nama_level` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `levels` VALUES
(1, 'admin'),
(2, 'auditor'),
(3, 'penanggungjawab_uk'),
(4, 'penanggungjawab_up'),
(5, 'Publik');
```

#### menus
```sql
CREATE TABLE `menus` (
  `id` int NOT NULL,
  `label` varchar(50) NOT NULL,
  `url` varchar(100) DEFAULT NULL,
  `token` varchar(10) DEFAULT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `parent_id` int DEFAULT NULL,
  `urutan` int DEFAULT '0',
  `definisi` mediumtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### Relational Mapping

```
users.level_id → levels.id
access_rights.level_id → levels.id
access_rights.menu_id → menus.id
menus.parent_id → menus.id (self-reference)
```

---

## 🔧 Implementation Details

### System Context Management

```php
class SystemContext {
    public function getActiveTahun() {
        $stmt = $this->conn->prepare("SELECT id, nama_tahun FROM tahun WHERE aktif = 1 LIMIT 1");
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function getSystemContext() {
        $tahun_aktif = $this->getActiveTahun();
        $tahapan_aktif = $this->getActiveTahapan($tahun_aktif['id']);
        
        return [
            'tahun_aktif' => $tahun_aktif,
            'tahapan_aktif' => $tahapan_aktif,
            'last_updated' => date('Y-m-d H:i:s')
        ];
    }
}
```

### Authentication Flow

```php
// 1. User Login
$auth = new RoleBasedAuth($pdo);
if ($auth->authenticate($username, $password)) {
    $_SESSION['user_context'] = $auth->getCurrentUserContext();
}

// 2. Menu Access Check
$userContext = $_SESSION['user_context'];
$allowedMenus = $this->getAllowedMenus($userContext['role']);

// 3. Route Validation
if (!$this->hasAccessToRoute($token, $userContext['level_id'])) {
    header('Location: ?page=w3z8rpqd'); // Redirect to dashboard
    exit;
}
```

### Multi-Organizational Context

```php
// Auditor context switching
$stmt = $conn->prepare("
    SELECT opd.*, aa.role_in_opd 
    FROM opd 
    JOIN auditor_assignments aa ON opd.id = aa.opd_id 
    WHERE aa.user_id = ? AND aa.tahun_id = ?
");
$stmt->execute([$user_id, $tahun_id]);
$accessible_opd = $stmt->fetchAll();
```

---

## 🔒 Security Features

### 1. Token-Based Routing Security

- **Unique 10-character tokens** prevent route guessing
- **Path traversal protection** dengan validasi direktori
- **File existence validation** sebelum include
- **Input sanitization** pada semua parameter

### 2. Role-Based Access Control

- **Database-driven permissions** via access_rights table
- **Session-based authentication** dengan timeout
- **Multi-level authorization** checks
- **Context validation** untuk multi-organization

### 3. Activity Logging

```sql
CREATE TABLE `activity_logs` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `menu_token` varchar(10) NOT NULL,
  `menu_label` varchar(100) NOT NULL,
  `module_path` varchar(255) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `access_time` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `session_id` varchar(100) DEFAULT NULL
) ENGINE=InnoDB;
```

### 4. Session Management

- **Auto-logout** setelah 2 jam inaktivitas
- **Session regeneration** untuk security
- **Failed login protection** (3 attempts, 15 menit lockout)
- **IP address tracking** dan user agent logging

---

## 📝 Best Practices

### 1. Adding New Routes

```php
// 1. Add menu to database
INSERT INTO menus (label, url, token, icon, parent_id, urutan) 
VALUES ('New Module', 'module/new.php', 'abc123def4', 'icon-name', NULL, 10);

// 2. Add access rights
INSERT INTO access_rights (level_id, menu_id) 
VALUES (1, LAST_INSERT_ID()); -- Admin access

// 3. Create module file
// ./page/module/new.php

// 4. Update routing function if needed
function show($token) {
    $routes = [
        'abc123def4' => 'module/new.php',
        // ... existing routes
    ];
    return $routes[$token] ?? '404.php';
}
```

### 2. Role Permission Management

```php
// Check user access to specific menu
function userHasMenuAccess($user_level_id, $menu_id) {
    global $conn;
    $stmt = $conn->prepare("
        SELECT COUNT(*) FROM access_rights 
        WHERE level_id = ? AND menu_id = ?
    ");
    $stmt->execute([$user_level_id, $menu_id]);
    return $stmt->fetchColumn() > 0;
}
```

### 3. Menu Rendering Optimization

```php
// Cache menu structure in session
if (!isset($_SESSION['user_menu_cache'])) {
    $menuRenderer = new MenuRenderer($conn, $_SESSION['user_context']);
    $_SESSION['user_menu_cache'] = $menuRenderer->generateNavigation();
}
echo $_SESSION['user_menu_cache'];
```

### 4. Security Checklist

- ✅ Validasi semua input parameters
- ✅ Gunakan prepared statements untuk SQL
- ✅ Implement CSRF protection
- ✅ Log semua aktivitas user
- ✅ Regular session cleanup
- ✅ Monitor failed login attempts
- ✅ Validate file paths sebelum include
- ✅ Implement proper error handling

---

## 📊 Performance Considerations

### Database Optimization

```sql
-- Indexes untuk performance
CREATE INDEX idx_access_rights_level ON access_rights(level_id);
CREATE INDEX idx_access_rights_menu ON access_rights(menu_id);
CREATE INDEX idx_menus_parent ON menus(parent_id);
CREATE INDEX idx_menus_token ON menus(token);
CREATE INDEX idx_activity_logs_user ON activity_logs(user_id);
CREATE INDEX idx_activity_logs_time ON activity_logs(access_time);
```

### Caching Strategy

- **Session-based menu caching** untuk mengurangi database queries
- **System context caching** dengan auto-refresh
- **Route mapping caching** untuk token resolution
- **User permissions caching** per session

---

## 🔧 Troubleshooting

### Common Issues

1. **Route Not Found (404)**
   - Periksa token mapping di function `show()`
   - Pastikan file exists di direktori `./page/`
   - Validasi access rights di database

2. **Access Denied**
   - Cek user level_id di session
   - Validasi access_rights table
   - Periksa role assignment yang benar

3. **Menu Tidak Muncul**
   - Pastikan data ada di menus table
   - Cek access_rights untuk level user
   - Validasi parent_id hierarchy

4. **Context Switching Issues**
   - Periksa auditor_assignments table
   - Validasi tahun_aktif context
   - Clear session cache jika perlu

---

## 📈 Future Enhancements

### Planned Improvements

1. **API-based Routing** untuk SPA support
2. **Permission Caching** dengan Redis
3. **Audit Trail Enhancement** dengan detailed logging
4. **Menu Versioning** untuk dynamic updates
5. **Role Inheritance** untuk complex hierarchies

### Scalability Considerations

- **Database partitioning** untuk activity_logs
- **Load balancing** untuk session management
- **CDN integration** untuk static assets
- **Microservices migration** untuk future growth

---

**Generated by:** Qoder AI Assistant  
**Date:** 2025-08-23  
**Version:** SIMFONI v2.2  
**Document Type:** Technical Architecture Documentation