# SIMFONI Implementation Guide

## Overview
SIMFONI (Sistem Monitoring dan Evaluasi Kearsipan Online) adalah sistem aplikasi web untuk monitoring dan evaluasi kearsipan di lingkungan pemerintahan yang dikembangkan dengan teknologi PHP modern dan sistem routing dinamis.

## System Requirements
- PHP 8.3.14+
- MySQL 8.0+
- Apache/Nginx Web Server
- Bootstrap 5.3.x Frontend Framework
- jQuery 3.6+

## Installation Guide

### 1. Database Setup
```sql
-- Create database
CREATE DATABASE simfoni;
USE simfoni;

-- Import complete schema with sample data
mysql -u username -p simfoni < db/simfoni.sql
```

### 2. Configuration
1. Copy `lib/config.example.php` to `lib/config.php`
2. Update database credentials:
```php
<?php
$host = "localhost";
$username = "your_username"; 
$password = "your_password";
$database = "simfoni";
$charset = "utf8mb4";
?>
```

### 3. File Permissions
```bash
chmod 755 uploads/
chmod 755 logs/
chmod 644 lib/config.php
```

## Architecture Overview

### Routing System
SIMFONI menggunakan sistem routing berbasis token untuk navigasi yang aman:

```php
// Token-based navigation
$menu_token = $_GET['token'] ?? 'w3z8rpqd'; // Default: Beranda
$routing = [
    'w3z8rpqd' => './page/beranda.php',
    'd2rbv0kz' => './page/master/masterTahun.php',
    'jx0kw13v' => './page/master/masterOPD.php',
    // ... mapping lengkap ada di system_context.php
];
```

### Database Schema (Key Tables)

#### Core Tables
- `users` (46 records): User accounts dengan role-based access
- `roles` (4 records): Admin, Auditor, UK, UP
- `opd` (43 records): Organisasi Perangkat Daerah
- `tahun` (4 records): Periode audit (2022-2025)
- `menu_items` (34 records): Struktur menu dinamis
- `auditor_assignments` (148 records): Penugasan auditor ke OPD

#### Operational Tables  
- `activity_logs` (437+ records): Log aktivitas sistem real-time
- `instrumen_uk` (320 records): Instrumen evaluasi Unit Kearsipan
- `instrumen_up` (140 records): Instrumen evaluasi Unit Pengolah
- `jadwal_audit` (35 records): Penjadwalan audit
- `organisasi` (47 records): Master data organisasi kearsipan

## Directory Structure
```
simfoni/
├── db/                    # Database dan migrasi
│   ├── simfoni.sql       # Schema lengkap + data
│   └── migrations/       # Schema updates
├── docs/                 # Dokumentasi lengkap
│   └── SIMFONI.md       # Dokumentasi utama (774 lines)
├── img/                  # Assets gambar
├── inc/                  # Frontend assets
│   ├── css/
│   └── js/
├── lib/                  # Core system libraries
│   ├── config.php       # Database config
│   ├── lib.php         # Utility functions
│   ├── menu_renderer.php # Menu sistem
│   ├── role_auth.php   # Authorization
│   ├── system_context.php # Routing & context
│   └── user_access_helper.php # Access control
├── logs/                # Application logs
├── page/                # Application modules
│   ├── auth/           # Login, logout, profile
│   ├── master/         # Master data management
│   │   ├── masterTahun.php
│   │   ├── masterOPD.php
│   │   ├── masterOrganisasi.php
│   │   ├── masterUser.php
│   │   ├── masterAuditor.php
│   │   ├── masterUK.php
│   │   ├── masterUP.php
│   │   └── masterJadwal.php
│   ├── UK/             # Unit Kearsipan
│   │   ├── dataUmum.php
│   │   ├── evaluasiMandiri.php
│   │   └── RHAS.php
│   ├── UP/             # Unit Pengolah
│   │   ├── dataUmum.php
│   │   └── RHAS.php
│   └── auditor/        # Audit management
│       ├── dataUmum.php
│       └── RHAS.php
├── uploads/             # File storage
│   └── evaluasi/       # Upload terstruktur per tahun/OPD
└── index.php           # Single entry point
```

## Features & Modules (95% Complete)

### ✅ Authentication System
- Multi-role login dengan session management
- Password change dan profile management
- Activity logging dan session tracking
- Role-based menu rendering

### ✅ Master Data Management
- **Master Tahun**: Manajemen periode audit (2022-2025)
- **Master OPD**: 43 OPD aktif dengan hierarki
- **Master Organisasi**: 47 organisasi kearsipan
- **Master User**: 46 user dengan role assignment
- **Master Auditor**: Auditor assignment ke OPD
- **Master UK/UP**: 460 instrumen evaluasi total
- **Master Jadwal**: 35 jadwal audit aktif

### ✅ Core Modules
- **Unit Kearsipan (UK)**: Data umum, evaluasi mandiri, RHAS
- **Unit Pengolah (UP)**: Data umum dan RHAS
- **Auditor Dashboard**: Assignment management dan reporting
- **Reporting System**: RHAS generation dengan PDF export

### ✅ File Management
- Upload terstruktur: `/uploads/evaluasi/{tahun}/{opd}/`
- File validation dan security checks
- PDF generation untuk laporan
- Document categorization

### ✅ System Monitoring
- Real-time activity logging (437+ entries)
- User session tracking
- System error logging
- Performance monitoring

## Usage Guide

### For System Administrators
```php
// Login sebagai admin
Role: 'admin'
Capabilities: 
- Full access to all master data
- User management dan role assignment
- System configuration
- Activity monitoring
```

### For Auditors
```php
// Login sebagai auditor  
Role: 'auditor'
Capabilities:
- View assigned OPD (via auditor_assignments)
- Access audit forms untuk UK/UP
- Generate dan submit RHAS
- Monitor audit progress
```

### For UK/UP Users
```php
// Login sebagai UK atau UP
Role: 'uk' | 'up'  
Capabilities:
- Access role-specific forms
- Upload supporting documents
- Track submission status
- View audit feedback
```

## Development Guide

### Adding New Features
1. **Create Module**: Add to appropriate `/page/` directory
2. **Update Routing**: Add token mapping di `system_context.php`
3. **Database Changes**: Create migration di `/db/migrations/`
4. **Menu Integration**: Update `menu_items` table
5. **Permissions**: Update `role_auth.php`

### Code Standards
```php
// Error handling
try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
} catch(PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    // Handle gracefully
}

// Input validation
$input = filter_input(INPUT_POST, 'field', FILTER_SANITIZE_STRING);
if (empty($input)) {
    throw new InvalidArgumentException("Field required");
}
```

### Security Implementation
- **SQL Injection Prevention**: All queries use prepared statements
- **XSS Protection**: Input sanitization dan output encoding
- **CSRF Protection**: Token validation on forms
- **File Upload Security**: Type validation dan file scanning
- **Access Control**: Role-based permission checks

## Performance Optimization

### Database Optimization
- Proper indexing pada key tables
- Query optimization dengan prepared statements  
- Connection pooling untuk high load
- Regular maintenance dan backup procedures

### Frontend Optimization
- Bootstrap 5.3.x untuk responsive design
- jQuery 3.6+ untuk interactivity
- CSS/JS minification
- Image optimization

## Monitoring & Maintenance

### Log Files
```bash
# Error tracking
tail -f logs/error.log

# Activity monitoring  
tail -f logs/last-json.log

# Database queries
grep "SQL Error" logs/error.log
```

### Backup Procedures
```bash
# Database backup dengan compression
mysqldump --single-transaction --routines --triggers \
  -u username -p simfoni | gzip > backup_$(date +%Y%m%d_%H%M%S).sql.gz

# File system backup
tar -czf simfoni_files_$(date +%Y%m%d).tar.gz \
  uploads/ logs/ inc/ --exclude='*.tmp'
```

### Health Checks
```bash
# Check database connectivity
php -r "
try {
    \$pdo = new PDO('mysql:host=localhost;dbname=simfoni', 'user', 'pass');
    echo 'Database: OK\n';
} catch(Exception \$e) {
    echo 'Database: FAILED - ' . \$e->getMessage() . '\n';
}
"

# Check file permissions
ls -la uploads/ logs/ lib/config.php
```

## Troubleshooting

### Common Issues
1. **Database Connection**: Check config.php dan MySQL service
2. **File Upload**: Verify permissions dan upload_max_filesize
3. **Session Issues**: Clear browser data, check session.save_path
4. **Permission Denied**: Validate file/directory ownership
5. **Menu Not Loading**: Check menu_items table dan routing tokens

### Debug Mode
```php
// Enable debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Database query debugging
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
```

## Current Status (as of August 2025)

### System Statistics
- **Database**: 15+ tables dengan 1,500+ records
- **Users**: 46 active users across 4 roles
- **OPD Coverage**: 43 regional work units
- **Activity Logs**: 437+ tracked activities
- **File Uploads**: Organized by year/OPD structure
- **Completion Rate**: 95% of planned modules

### Recent Updates
- Routing system upgrade dengan token-based navigation
- Enhanced security dengan role-based access control
- Improved UI dengan Bootstrap 5.3.x
- Comprehensive activity logging
- Advanced file management system

## Support & Documentation

### Technical Support
- **System Documentation**: `/docs/SIMFONI.md` (774 lines comprehensive guide)
- **Database Schema**: `/db/simfoni.sql` (complete with sample data)
- **Change Log**: `CHANGELOG.md` (development timeline)
- **Implementation Notes**: Current document

### Contact Information
For technical support, system issues, atau feature requests, hubungi development team melalui system administrator atau refer ke dokumentasi lengkap di direktori `/docs/`.

### 3. Interface Admin
- `page/master/masterUserAssignment.php` - Interface admin untuk manage assignment
- `page/master/ajax_user_assignments.php` - AJAX handler untuk assignment

### 4. Testing & Documentation
- `test_new_assignment_system.php` - Script untuk testing
- `MIGRATION_NOTES.md` - Catatan migrasi
- `update_includes.php` - Script untuk update include files

## Cara Implementasi

### Step 1: Database Migration
```bash
# Jalankan migration script
mysql -u username -p database_name < migration_new_user_assignment.sql
```

### Step 2: Update Existing Files
```php
// Ganti semua include/require ke helper baru
require_once 'lib/user_access_helper_new_assignment.php';

// Update function calls
$accessible_uk = getUserAccessibleUK($conn, $user_id, $tahun_id);
$accessible_up = getUserAccessibleUP($conn, $user_id, $tahun_id);
$accessible_opd = getUserAccessibleOPD($conn, $user_id, $tahun_id);
```

### Step 3: Testing
```bash
# Akses test script melalui browser
http://localhost/simfoni/test_new_assignment_system.php
```

### Step 4: Admin Assignment
```bash
# Akses interface admin untuk assignment
http://localhost/simfoni/page/master/masterUserAssignment.php
```

## Fungsi Utama Baru

### Core Functions
```php
getCurrentTahunId($conn) // Get active year ID
getUserLevel($conn, $user_id) // Get user level/role
getUserOpdAssignments($conn, $user_id, $tahun_id) // Get user assignments
```

### Access Functions
```php
getUserAccessibleOPD($conn, $user_id, $tahun_id) // Get accessible OPDs
getUserAccessibleUK($conn, $user_id, $tahun_id) // Get accessible UKs
getUserAccessibleUP($conn, $user_id, $tahun_id) // Get accessible UPs
```

### Check Functions
```php
userHasAccessToOPD($conn, $user_id, $opd_id, $tahun_id)
userHasAccessToUK($conn, $user_id, $uk_id, $tahun_id)
userHasAccessToUP($conn, $user_id, $up_id, $tahun_id)
```

### Management Functions
```php
createUserAssignment($conn, $user_id, $opd_id, $role_in_opd, $up_id, $tahun_id)
removeUserAssignment($conn, $user_id, $tahun_id)
getUserAssignmentSummary($conn, $user_id, $tahun_id)
```

## Query Examples

### Get Auditor's Accessible Units
```sql
-- UK yang bisa diakses auditor
SELECT uk.* FROM unit_kearsipan uk
JOIN user_opd_assignments uoa ON uk.opd_id = uoa.opd_id
WHERE uoa.user_id = ? AND uoa.role_in_opd = 'auditor' AND uoa.tahun_id = ?

-- UP yang bisa diakses auditor
SELECT up.* FROM unit_pengolah up
JOIN user_opd_assignments uoa ON up.opd_id = uoa.opd_id
WHERE uoa.user_id = ? AND uoa.role_in_opd = 'auditor' AND uoa.tahun_id = ?
```

### Get PJ UK's Unit
```sql
SELECT uk.* FROM unit_kearsipan uk
JOIN user_opd_assignments uoa ON uk.opd_id = uoa.opd_id
WHERE uoa.user_id = ? AND uoa.role_in_opd = 'penanggungjawab_uk' AND uoa.tahun_id = ?
```

### Get PJ UP's Unit
```sql
SELECT up.* FROM unit_pengolah up
JOIN user_opd_assignments uoa ON up.id = uoa.up_id
WHERE uoa.user_id = ? AND uoa.role_in_opd = 'penanggungjawab_up' AND uoa.tahun_id = ?
```

## Migration dari Sistem Lama

### Data Migration
1. Data dari `unit_kearsipan.user_id` → `user_opd_assignments` dengan role 'penanggungjawab_uk'
2. Data dari `unit_pengolah.user_id` → `user_opd_assignments` dengan role 'penanggungjawab_up'
3. Tahun aktif (2025) akan digunakan sebagai default tahun_id

### Code Migration
1. Ganti `require_once 'user_access_helper.php'` → `require_once 'user_access_helper_new_assignment.php'`
2. Update function calls untuk include tahun_id parameter
3. Replace manual queries dengan new access functions

### File Updates Needed
- Files yang menggunakan `user_unit_access` table
- Files yang query `unit_kearsipan.user_id` atau `unit_pengolah.user_id`
- Files yang implement access control logic

## Testing Checklist
- [ ] Admin bisa akses semua units
- [ ] Auditor hanya bisa akses OPD yang di-assign
- [ ] PJ UK hanya bisa akses UK yang di-assign
- [ ] PJ UP hanya bisa akses UP yang di-assign
- [ ] Assignment interface berfungsi dengan benar
- [ ] Business rules di-enforce (no duplicate assignments)
- [ ] Migration data berhasil
- [ ] Historical data dengan tahun tracking

## Rollback Plan
Jika perlu rollback:
1. Restore backup database
2. Revert file changes menggunakan git
3. Update includes kembali ke helper lama

Sistem ini memberikan struktur yang lebih clean, scalable, dan maintainable untuk access control dengan tracking tahun yang proper.
