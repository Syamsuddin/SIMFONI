# MULTI_ROLE.md - Instruksi Teknis Implementasi Multi-Role

## Ringkasan Analisis dari dataUmum.php

Setelah menganalisis file `dataUmum.php` di modul UK (Unit Kearsipan), ditemukan pola implementasi multi-role yang menggunakan **Router Pattern** untuk memisahkan logic berdasarkan role user. Sistem ini memungkinkan file yang sama menangani berbagai role dengan implementasi yang berbeda.

## Arsitektur Multi-Role System

### 1. **Router File (Main Entry Point)**
File utama berfungsi sebagai router yang menentukan implementasi mana yang akan digunakan:

```php
// File: page/[MODULE]/[FUNCTION].php
// Contoh: page/UK/dataUmum.php

<?php
require_once __DIR__ . '/../../lib/config.php';
require_once __DIR__ . '/../../lib/role_auth.php';

// Inisialisasi authentication
$auth = new RoleBasedAuth($pdo);
if (!$auth->isAuthenticated()) {
    header('Location: /page/auth/login.php');
    exit;
}

// Ambil user context
$userContext = $_SESSION['user_context'];

// Tentukan role - Admin jika level_id = 1
$isAdmin = (isset($userContext['level_id']) && $userContext['level_id'] == 1) || 
           (isset($_SESSION['level_id']) && $_SESSION['level_id'] == 1);

// ROUTER LOGIC - INCLUDE FILE BERDASARKAN ROLE
if ($isAdmin) {
    // Admin: Route ke file Admin
    include __DIR__ . '/[FUNCTION]Admin.php';
} else {
    // Regular User: Route ke file sesuai role
    include __DIR__ . '/[FUNCTION][ROLE].php';
}
?>
```

### 2. **Implementation Files**
Setiap role memiliki file implementasi terpisah:

- **Admin Implementation**: `[FUNCTION]Admin.php`
- **Role-Specific Implementation**: `[FUNCTION][ROLE].php`

### 3. **Shared Components**
- **Partial Views**: `partials/form_[component].php`
- **Authentication Library**: `lib/role_auth.php`
- **System Context**: `lib/system_context.php`

## Implementasi Step-by-Step untuk Modul Baru

### Step 1: Siapkan File Router Utama

Buat atau modifikasi file utama (contoh: `evaluasiMandiri.php`):

```php
<?php
/**
 * SIMFONI - evaluasiMandiri.php
 * 
 * [MODULE] module - evaluasiMandiri.
 * 
 * @filename    evaluasiMandiri.php
 * @description [MODULE] module - evaluasiMandiri (Multi-Role Router)
 * @author      Syams
 * @created     [DATE]
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

require_once __DIR__ . '/../../lib/config.php';
require_once __DIR__ . '/../../lib/role_auth.php';

// Use correct PDO variable from config.php
$pdo = $db;

/** @var PDO $pdo */
// Pastikan koneksi database terinisialisasi sebagai PDO
if (!($pdo instanceof PDO)) {
    if (isset($db) && $db instanceof PDO) {
        $pdo = $db;
    } else {
        throw new Exception('Database connection not initialized');
    }
}

// Inisialisasi sistem authentication
$auth = new RoleBasedAuth($pdo);

// Validasi authentication
if (!$auth->isAuthenticated()) {
    header('Location: /page/auth/login.php');
    exit;
}

// Ambil context user dari session dengan error handling
if (!isset($_SESSION['user_context'])) {
    // Coba refresh user context
    try {
        if (isset($_SESSION['user_id'])) {
            $userContext = $auth->getUserContext($_SESSION['user_id']);
            if ($userContext) {
                $_SESSION['user_context'] = $userContext;
            } else {
                throw new Exception('Gagal memuat context user.');
            }
        } else {
            throw new Exception('Session tidak valid.');
        }
    } catch (Exception $e) {
        // Jika ada error, redirect ke login
        header('Location: /page/auth/login.php');
        exit;
    }
}

$userContext = $_SESSION['user_context'];

// Tentukan role user - Admin jika level_id = 1
$isAdmin = (isset($userContext['level_id']) && $userContext['level_id'] == 1) || 
           (isset($_SESSION['level_id']) && $_SESSION['level_id'] == 1);

// ====================================================================
// ROUTER LOGIC - INCLUDE FILE BERDASARKAN ROLE
// ====================================================================

if ($isAdmin) {
    // Admin: Route ke evaluasiMandiriAdmin.php
    include __DIR__ . '/evaluasiMandiriAdmin.php';
} else {
    // PJ_UK: Route ke evaluasiMandiriUK.php  
    include __DIR__ . '/evaluasiMandiriUK.php';
}
?>
```

### Step 2: Buat File Admin Implementation

File: `evaluasiMandiriAdmin.php`

```php
<?php
/**
 * SIMFONI - evaluasiMandiriAdmin.php
 * 
 * [MODULE] module - evaluasiMandiriAdmin.
 * 
 * @filename    evaluasiMandiriAdmin.php
 * @description [MODULE] module - evaluasiMandiriAdmin
 * @author      Syams
 * @created     [DATE]
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

// File ini di-include dari evaluasiMandiri.php
// Variables yang tersedia: $pdo, $auth, $userContext, $isAdmin

require_once __DIR__ . '/../../lib/system_context.php';
$systemContext = new SystemContext($pdo);

// Initialize variables
$errorMsg = '';

// Ambil tahun_id dari user context
$tahun_id = $userContext['tahun_id'] ?? null;
if (!$tahun_id) {
    // Fallback: ambil tahun aktif dari database
    $stmt = $pdo->prepare("SELECT id FROM tahun WHERE aktif = 1 LIMIT 1");
    $stmt->execute();
    $tahun_aktif = $stmt->fetch(PDO::FETCH_ASSOC);
    $tahun_id = $tahun_aktif ? $tahun_aktif['id'] : 2; // Default fallback
}

$user_id = $userContext['user_id'];

// ===== ADMIN LOGIC =====
// Admin bisa pilih OPD mana saja via dropdown

if (isset($_GET['opd_id']) && $_GET['opd_id'] !== '') {
    $opd_id = $_GET['opd_id'];
} else {
    // Default ke OPD pertama jika tidak ada pilihan
    $stmt = $pdo->prepare("SELECT id FROM opd ORDER BY id LIMIT 1");
    $stmt->execute();
    $firstOpd = $stmt->fetch(PDO::FETCH_ASSOC);
    $opd_id = $firstOpd ? $firstOpd['id'] : null;
}

// Handler POST untuk simpan data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action === 'save') {
        try {
            // Validasi dan proses data untuk Admin
            // Admin dapat mengakses semua OPD
            
            // ... logic admin specific ...
            
            $pdo->commit();
            $isSuccess = true;
            
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollback();
            }
            $errorMsg = 'Error: ' . $e->getMessage();
        }
    }
}

// Ambil nama OPD untuk display
$namaOPD = '';
try {
    $stmt = $pdo->prepare("SELECT nama_opd FROM opd WHERE id = ?");
    $stmt->execute([$opd_id]);
    $opd = $stmt->fetch(PDO::FETCH_ASSOC);
    $namaOPD = $opd ? $opd['nama_opd'] : 'OPD Tidak Ditemukan';
} catch (Exception $e) {
    $namaOPD = 'Error';
}
?>

<!-- Admin OPD Selector -->
<div class="alert alert-info mb-4">
    <h5>🔧 Mode Administrator</h5>
    <p class="mb-3">Pilih OPD untuk melihat/mengelola evaluasi mandiri:</p>
    <form method="get" class="row g-3 align-items-end">
        <input type="hidden" name="page" value="[PAGE_CODE]">
        <div class="col-md-6">
            <label for="opd_id" class="form-label">Pilih OPD:</label>
            <select name="opd_id" id="opd_id" class="form-select" onchange="this.form.submit()">
                <?php
                try {
                    $stmt = $pdo->prepare("SELECT id, nama_opd FROM opd ORDER BY id");
                    $stmt->execute();
                    $opdList = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    foreach ($opdList as $opd) {
                        $selected = ($opd['id'] == $opd_id) ? 'selected' : '';
                        echo "<option value='{$opd['id']}' {$selected}>" . htmlspecialchars($opd['nama_opd']) . "</option>";
                    }
                } catch (Exception $e) {
                    echo "<option value=''>Error loading OPD list</option>";
                }
                ?>
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary">Pilih OPD</button>
        </div>
    </form>
</div>

<?php if (!$opd_id): ?>
    <div class="alert alert-danger">
        <h4>🚫 Tidak Ada OPD Tersedia</h4>
        <p>Tidak ada OPD yang dapat dipilih.</p>
    </div>
<?php else: ?>
    <!-- Form untuk Admin -->
    <?php include __DIR__ . '/partials/form_evaluasi_mandiri.php'; ?>
<?php endif; ?>
```

### Step 3: Buat File Role-Specific Implementation

File: `evaluasiMandiriUK.php`

```php
<?php
/**
 * SIMFONI - evaluasiMandiriUK.php
 * 
 * [MODULE] module - evaluasiMandiriUK.
 * 
 * @filename    evaluasiMandiriUK.php
 * @description [MODULE] module - evaluasiMandiriUK
 * @author      Syams
 * @created     [DATE]
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

// File ini di-include dari evaluasiMandiri.php
// Variables yang tersedia: $pdo, $auth, $userContext, $isAdmin = false

require_once __DIR__ . '/../../lib/system_context.php';
$systemContext = new SystemContext($pdo);

// Initialize variables
$errorMsg = '';

// Ambil tahun_id dari user context
$tahun_id = $userContext['tahun_id'] ?? null;
if (!$tahun_id) {
    // Fallback: ambil tahun aktif dari database
    $stmt = $pdo->prepare("SELECT id FROM tahun WHERE aktif = 1 LIMIT 1");
    $stmt->execute();
    $tahun_aktif = $stmt->fetch(PDO::FETCH_ASSOC);
    $tahun_id = $tahun_aktif ? $tahun_aktif['id'] : 2; // Default fallback
}

$user_id = $userContext['user_id'];

// ===== PJ_UK LOGIC =====
// PJ_UK hanya bisa akses UK yang ditugaskan ke mereka

$opd_id = null;
$unit_kearsipan_id = null;

// Cek dari user context dulu
if (isset($userContext['uk_opd_id']) && $userContext['uk_opd_id']) {
    $opd_id = $userContext['uk_opd_id'];
    $unit_kearsipan_id = $userContext['unit_kearsipan_id'] ?? null;
} else {
    // Query database untuk assignment user
    try {
        $stmt = $pdo->prepare("
            SELECT DISTINCT 
                uoa.opd_id, 
                uk.id as unit_kearsipan_id
            FROM user_opd_assignments uoa
            LEFT JOIN unit_kearsipan uk ON uk.opd_id = uoa.opd_id
            WHERE uoa.user_id = ? AND uoa.tahun_id = ? AND uoa.role_in_opd = 'penanggungjawab_uk'
            LIMIT 1
        ");
        $stmt->execute([$user_id, $tahun_id]);
        $assignment = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($assignment) {
            $opd_id = $assignment['opd_id'];
            $unit_kearsipan_id = $assignment['unit_kearsipan_id'];
        } else {
            $errorMsg = "Akun Anda belum terdaftar pada unit kearsipan manapun. Silakan hubungi administrator untuk mengatur unit kearsipan Anda.";
        }
        
    } catch (Exception $e) {
        $errorMsg = 'Error sistem: ' . $e->getMessage();
    }
}

// Handler POST untuk simpan data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action === 'save') {
        try {
            // Validasi dan proses data untuk PJ_UK
            // PJ_UK hanya dapat mengakses OPD yang ditugaskan
            
            if (!$opd_id) {
                throw new Exception('Anda tidak memiliki akses ke OPD manapun.');
            }
            
            // ... logic role specific ...
            
            $pdo->commit();
            $isSuccess = true;
            
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollback();
            }
            $errorMsg = 'Error: ' . $e->getMessage();
        }
    }
}

// Error handling jika tidak ada akses
if (!$opd_id) {
    ?>
    <div class="alert alert-danger">
        <h4>🚫 Akses Ditolak</h4>
        <p><?= htmlspecialchars($errorMsg) ?></p>
    </div>
    <?php
    return;
}

// Ambil nama OPD untuk display
$namaOPD = '';
try {
    $stmt = $pdo->prepare("SELECT nama_opd FROM opd WHERE id = ?");
    $stmt->execute([$opd_id]);
    $opd = $stmt->fetch(PDO::FETCH_ASSOC);
    $namaOPD = $opd ? $opd['nama_opd'] : 'OPD Tidak Ditemukan';
} catch (Exception $e) {
    $namaOPD = 'Error';
}
?>

<!-- Header untuk PJ_UK -->
<div class="alert alert-info mb-4">
    <h5>📋 Unit Kearsipan - Evaluasi Mandiri</h5>
    <p class="mb-0">
        <strong>OPD:</strong> <?= htmlspecialchars($namaOPD) ?> | 
        <strong>PJ:</strong> <?= htmlspecialchars($userContext['nama_lengkap']) ?>
    </p>
</div>

<!-- Form untuk PJ_UK -->
<?php include __DIR__ . '/partials/form_evaluasi_mandiri.php'; ?>
```

### Step 4: Buat Partial View (Shared Component)

File: `partials/form_evaluasi_mandiri.php`

```php
<?php
/**
 * Shared form component for evaluasi mandiri
 * Variables available: $pdo, $opd_id, $tahun_id, $isAdmin, $userContext
 */

// Ambil data yang sudah ada (jika ada)
$dataEvaluasi = null;
try {
    $stmt = $pdo->prepare("SELECT * FROM evaluasi_mandiri WHERE tahun_id = ? AND opd_id = ?");
    $stmt->execute([$tahun_id, $opd_id]);
    $dataEvaluasi = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $errorMsg = 'Error mengambil data: ' . $e->getMessage();
}
?>

<!-- Messages -->
<?php if (isset($isSuccess) && $isSuccess): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle-fill me-2"></i>Data evaluasi mandiri berhasil disimpan!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (!empty($errorMsg)): ?>
    <div class="alert alert-warning alert-dismissible fade show">
        <strong>⚠️ Perhatian!</strong> <?= htmlspecialchars($errorMsg) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Form Evaluasi Mandiri -->
<form method="POST">
    <input type="hidden" name="action" value="save">
    
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="bi bi-clipboard-check me-2"></i>Form Evaluasi Mandiri
            </h5>
        </div>
        <div class="card-body">
            <!-- Form fields specific to evaluasi mandiri -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Contoh Field <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="field_name" required
                           value="<?= htmlspecialchars($dataEvaluasi['field_name'] ?? '') ?>"
                           placeholder="Placeholder text">
                </div>
                <!-- Add more fields as needed -->
            </div>
        </div>
        <div class="card-footer">
            <div class="d-flex justify-content-between">
                <a href="?page=beranda" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-2"></i>Simpan Data
                </button>
            </div>
        </div>
    </div>
</form>
```

## Checklist Implementasi

### ✅ File Structure
- [ ] Router file utama: `[MODULE]/[FUNCTION].php`
- [ ] Admin implementation: `[MODULE]/[FUNCTION]Admin.php`
- [ ] Role-specific implementation: `[MODULE]/[FUNCTION][ROLE].php`
- [ ] Shared partial: `[MODULE]/partials/form_[component].php`

### ✅ Authentication & Authorization
- [ ] Include `role_auth.php` di router file
- [ ] Validasi authentication dengan `$auth->isAuthenticated()`
- [ ] Ambil user context dari session
- [ ] Tentukan role dengan `$isAdmin` logic

### ✅ Database & Business Logic
- [ ] Inisialisasi PDO connection
- [ ] Ambil tahun_id dari user context atau fallback
- [ ] Admin: OPD selector dropdown
- [ ] Role-specific: Query assignment dari database
- [ ] Error handling yang proper

### ✅ UI/UX Considerations
- [ ] Admin mode indicator (alert info)
- [ ] OPD selector untuk admin
- [ ] Role-specific headers
- [ ] Error messages yang informatif
- [ ] Success/feedback messages

### ✅ Security
- [ ] Input validation & sanitization
- [ ] SQL injection prevention (prepared statements)
- [ ] XSS prevention (htmlspecialchars)
- [ ] Proper error handling tanpa expose sensitive info

## Template Variables yang Perlu Disesuaikan

| Placeholder | Deskripsi | Contoh |
|-------------|-----------|---------|
| `[MODULE]` | Nama modul | UK, UP, Auditor |
| `[FUNCTION]` | Nama fungsi | evaluasiMandiri, dataUmum |
| `[ROLE]` | Nama role | UK, UP, Auditor |
| `[PAGE_CODE]` | Code halaman untuk routing | q4c8a1vn |
| `[DATE]` | Tanggal pembuatan | August 12, 2025 |

## Tips Implementasi

1. **Copy-paste dari dataUmum.php**: Gunakan file yang sudah ada sebagai template
2. **Sesuaikan database queries**: Ganti nama tabel dan field sesuai kebutuhan
3. **Test dengan berbagai role**: Pastikan routing berfungsi untuk admin dan non-admin
4. **Error handling**: Implementasikan error handling yang robust
5. **UI consistency**: Gunakan styling dan komponen yang konsisten

## Troubleshooting

1. **Headers already sent**: Pastikan tidak ada output sebelum header redirect
2. **Session issues**: Cek validasi session dan user context
3. **Database connection**: Pastikan $pdo terinisialisasi dengan benar
4. **Role detection**: Debug dengan var_dump untuk memastikan $isAdmin logic
5. **File includes**: Pastikan path file include sudah benar

---

**Catatan**: Dokumen ini dibuat berdasarkan analisis file `dataUmum.php` di modul UK. Sesuaikan implementasi sesuai dengan kebutuhan spesifik modul dan role yang akan dikembangkan.
