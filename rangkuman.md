# 📊 **RANGKUMAN PROYEK SIMFONI ARSIP**

## **🎯 OVERVIEW PROYEK**

**SIMFONI** adalah sistem informasi manajemen evaluasi kearsipan berbasis web yang dibangun dengan **PHP & MySQL** untuk mengelola evaluasi unit kearsipan dan unit pengolah di lingkungan pemerintahan.

---

## **🛠️ TEKNOLOGI STACK**

### **Backend:**
- **PHP 8.3.14** - Server-side logic
- **MySQL 8.0.40** - Database management
- **PDO** - Database abstraction layer

### **Frontend:**
- **Bootstrap 5** - UI Framework
- **jQuery 3.6.0** - JavaScript library
- **DataTables** - Table management
- **SweetAlert2** - Notifications & confirmations
- **Material Icons** - Icon system

### **Development Environment:**
- **MAMP** - Local development server
- **phpMyAdmin** - Database management
- **Visual Studio Code** - Code editor

---

## **📁 STRUKTUR PROYEK**

```
/Applications/MAMP/htdocs/simfoni/
├── index.php                    ✅ Main entry point
├── db/
│   └── simfoni.sql             ✅ Database schema
├── lib/
│   ├── config.php              ✅ Database connection
│   └── lib.php                 ✅ Helper functions
├── inc/css/
│   └── simfoni.css             ✅ Custom styling
└── page/
    ├── header.php              ✅ Layout header
    ├── footer.php              ✅ Layout footer
    ├── beranda.php             ✅ Dashboard
    ├── 404.php                 ✅ Error page
    ├── master/
    │   ├── masterOPD.php       ✅ OPD management
    │   ├── masterUser.php      ✅ User management
    │   └── prompt modul.txt    ✅ Development guide
    ├── UK/
    │   ├── dataUmum.php        ✅ UK general data
    │   └── evaluasiMandiri.php ✅ UK self evaluation
    ├── UP/ (planned)
    ├── auditor/ (planned)
    └── laporan/ (planned)
```

---

## **🗄️ DATABASE SCHEMA**

### **Core Tables:**
- **`users`** - User management (6 active users)
- **`opd`** - Organization units (38 OPDs)
- **`tahun`** - Evaluation years
- **`levels`** - User access levels

### **Master Data:**
- **`unit_kearsipan`** - Archive units
- **`unit_pengolah`** - Processing units
- **`instrumen`** - Evaluation instruments
- **`pilihan_jawaban`** - Answer choices

### **Transaction Tables:**
- **`data_umum_uk`** - UK general data
- **`jawaban_evaluasi`** - Evaluation responses

### **Enhanced Relations:**
```sql
-- Foreign Key Constraints Added
unit_kearsipan.opd_id → opd.id
data_umum_uk.unit_kearsipan_id → unit_kearsipan.id
data_umum_uk.user_id_penanggung_jawab → users.id
jawaban_evaluasi.user_id → users.id
```

### **🚨 CRITICAL GAP - User Organization Mapping:**
```sql
-- MASALAH: Users tidak terhubung dengan OPD/Unit secara langsung
-- DAMPAK: Setelah login, tidak ada opd_id/unit_id yang terdefinisi
-- SOLUSI: Role-based Organization Mapping dengan titik kait spesifik
```

### **🎯 ROLE-BASED ARCHITECTURE DESIGN:**

#### **Role Mapping Logic:**
```sql
-- 1. PENANGGUNG JAWAB UK → unit_kearsipan.id
-- 2. PENANGGUNG JAWAB UP → unit_pengolah.id  
-- 3. AUDITOR → masterTugas.php (multi-OPD assignment)
-- 4. ADMIN → akses semua role dan data
```

### **🎯 ROLE-BASED ARCHITECTURE DESIGN:**

#### **Role Mapping Logic:**
```sql
-- 1. PENANGGUNG JAWAB UK → unit_kearsipan.user_id
-- 2. PENANGGUNG JAWAB UP → unit_pengolah.user_id  
-- 3. AUDITOR → auditor_assignments (multi-OPD assignment)
-- 4. ADMIN → akses semua role dan data
```

#### **Context Resolution After Login:**
```php
// PENANGGUNG JAWAB UK:
$_SESSION['role'] = 'PJ_UK';
$_SESSION['opd_id'] = unit_kearsipan.opd_id;
$_SESSION['unit_kearsipan_id'] = unit_kearsipan.id;

// PENANGGUNG JAWAB UP:
$_SESSION['role'] = 'PJ_UP';  
$_SESSION['opd_id'] = unit_pengolah.opd_id;
$_SESSION['unit_pengolah_id'] = unit_pengolah.id;

// AUDITOR:
$_SESSION['role'] = 'AUDITOR';
$_SESSION['assigned_opd_ids'] = [1,5,12]; // From auditor_assignments
$_SESSION['current_opd_id'] = 1; // Switchable context

// ADMIN:
$_SESSION['role'] = 'ADMIN';
$_SESSION['can_access_all'] = true;
$_SESSION['current_context'] = 'switchable'; // Can impersonate any role
```

#### **Required Database Schema:**
```sql
-- Enhanced tables dengan user assignments
ALTER TABLE unit_kearsipan ADD COLUMN user_id INT;
ALTER TABLE unit_pengolah ADD COLUMN user_id INT;

-- Auditor assignment table  
CREATE TABLE auditor_assignments (
    user_id INT, opd_id INT, tahun_id INT,
    status ENUM('active','inactive') DEFAULT 'active'
);

-- Comprehensive role resolution view
CREATE VIEW v_user_context_resolution AS
SELECT u.id, u.username,
    CASE 
        WHEN u.level_id = 1 THEN 'ADMIN'
        WHEN uk.user_id IS NOT NULL THEN 'PJ_UK' 
        WHEN up.user_id IS NOT NULL THEN 'PJ_UP'
        WHEN aa.user_id IS NOT NULL THEN 'AUDITOR'
    END as role,
    uk.id as unit_kearsipan_id, uk.opd_id as uk_opd_id,
    up.id as unit_pengolah_id, up.opd_id as up_opd_id,
    GROUP_CONCAT(aa.opd_id) as auditor_opd_ids
FROM users u
LEFT JOIN unit_kearsipan uk ON u.id = uk.user_id
LEFT JOIN unit_pengolah up ON u.id = up.user_id  
LEFT JOIN auditor_assignments aa ON u.id = aa.user_id AND aa.status = 'active'
GROUP BY u.id;
```

#### **Implementation Files Needed:**
- 📄 [`docs/ROLE_BASED_AUTH_DESIGN.md`](docs/ROLE_BASED_AUTH_DESIGN.md ) ✅ **CREATED**
- 📄 `lib/role_auth.php` - Enhanced auth class
- 📄 `page/master/masterTugas.php` - Auditor assignment management
- 📄 `page/auth/login.php` - Role-aware login
- 📄 `lib/context_helper.php` - Context switching utilities
- 📄 `lib/menu_renderer.php` - **Dynamic menu system** 🎯

### **🎯 DYNAMIC MENU RENDERING SYSTEM:**

#### **Menu Database Schema:**
```sql
-- Tabel menu hierarchy
CREATE TABLE menus (
    id INT AUTO_INCREMENT PRIMARY KEY,
    parent_id INT NULL,
    menu_code VARCHAR(50) UNIQUE NOT NULL,
    menu_name VARCHAR(100) NOT NULL,
    menu_url VARCHAR(255) NULL,
    menu_icon VARCHAR(50) NULL,
    sort_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (parent_id) REFERENCES menus(id)
);

-- Tabel permission menu per role
CREATE TABLE menu_permissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    menu_id INT NOT NULL,
    role_code ENUM('ADMIN','PJ_UK','PJ_UP','AUDITOR') NOT NULL,
    can_view BOOLEAN DEFAULT TRUE,
    can_create BOOLEAN DEFAULT FALSE,
    can_edit BOOLEAN DEFAULT FALSE,
    can_delete BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (menu_id) REFERENCES menus(id),
    UNIQUE KEY unique_menu_role (menu_id, role_code)
);
```

#### **Menu Rendering After Login:**
```php
// 1. Detect user role → Get allowed menus → Render navigation
$menuRenderer = new MenuRenderer($auth->getCurrentContext());
$navigation = $menuRenderer->generateNavigation();

// 2. Context-aware menu items based on role:
// ADMIN: All menus
// PJ_UK: UK modules + reports 
// PJ_UP: UP modules + reports
// AUDITOR: Audit modules + assigned OPD data
```

---

## **✅ FITUR YANG SUDAH SELESAI**

### **1. Master Data Management**
#### **masterOPD.php** - Enhanced ⭐
- ✅ CRUD operations for OPD data
-