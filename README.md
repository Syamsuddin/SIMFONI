# SIMFONI - Sistem Informasi Manajemen File Organisasi & Arsip Nasional Indonesia

[![PHP Version](https://img.shields.io/badge/PHP-8.3%2B-blue.svg)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.0%2B-orange.svg)](https://mysql.com)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-purple.svg)](https://getbootstrap.com)
[![License](https://img.shields.io/badge/License-Proprietary-red.svg)](#)

## 📋 Deskripsi

SIMFONI (Sistem Informasi Manajemen File Organisasi & Arsip Nasional Indonesia) adalah aplikasi web berbasis PHP untuk manajemen kearsipan dan audit dokumen pada instansi pemerintah. Sistem ini dilengkapi dengan role-based authentication system dan multi-organizational context switching.

## ✨ Fitur Utama

### 🔐 Authentication & Authorization
- **Role-Based Access Control (RBAC)** dengan 4 level akses:
  - `ADMIN` - Akses penuh ke semua modul dan OPD
  - `PJ_UK` - Penanggung Jawab Unit Kearsipan (scoped per unit)
  - `PJ_UP` - Penanggung Jawab Unit Pengolah (scoped per unit)
  - `AUDITOR` - Auditor dengan multi-OPD assignment

### 🏢 Multi-Organizational Support
- Context switching untuk user dengan akses multi-OPD
- Data filtering otomatis berdasarkan scope organisasi
- Dynamic menu rendering berdasarkan role dan context

### 📊 Modul Aplikasi
- **Master Data**: Manajemen OPD, Unit Kearsipan, Unit Pengolah, Users, Jadwal
- **Evaluasi Mandiri**: Form penilaian kearsipan untuk UK dan UP
- **Audit System**: LHAS (Lembar Hasil Audit Sementara) dan RHAS
- **Laporan**: Dashboard dan reporting berdasarkan role
- **Bantuan**: Dokumentasi dan panduan penggunaan

### 🔒 Security Features
- Password hashing menggunakan PHP `password_hash()`
- Session management dengan timeout otomatis
- Failed login attempt tracking dengan lockout mechanism
- CSRF protection untuk form submissions
- Security audit logging untuk semua aktivitas sensitif
- IP address dan user agent tracking

## 🛠️ Requirements

### System Requirements
- **PHP**: 8.3 atau lebih tinggi
- **Database**: MySQL 8.0+ atau MariaDB 10.6+
- **Web Server**: Apache 2.4+ atau Nginx 1.18+
- **Memory**: Minimum 512MB RAM
- **Storage**: Minimum 100MB free space

### PHP Extensions
```
- pdo_mysql
- session
- json
- mbstring
- openssl
- curl
- gd (optional, untuk image processing)
```

## 📦 Instalasi

### 1. Clone Repository
```bash
git clone https://github.com/[username]/simfoni.git
cd simfoni
```

### 2. Database Setup
```bash
# Import schema database
mysql -u username -p simfoni < db/simfoni.sql
mysql -u username -p simfoni < db/auth_schema.sql

# Import data sample (optional)
mysql -u username -p simfoni < db/sample_data.sql
```

### 3. Konfigurasi
```bash
# Copy dan edit file konfigurasi
cp lib/config.example.php lib/config.php
```

Edit `lib/config.php`:
```php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'simfoni');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');

// Application Settings
define('APP_URL', 'http://localhost/simfoni');
define('APP_NAME', 'SIMFONI');
define('APP_VERSION', '2.0');
```

### 4. Set Permissions
```bash
chmod 755 uploads/
chmod 755 logs/
chmod 644 lib/config.php
```

### 5. Web Server Setup

#### Apache (.htaccess)
```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php [QSA,L]

# Security headers
Header always set X-Content-Type-Options nosniff
Header always set X-Frame-Options DENY
Header always set X-XSS-Protection "1; mode=block"
```

#### Nginx
```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}

location ~ \.php$ {
    fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
    fastcgi_index index.php;
    fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    include fastcgi_params;
}
```

## 🚀 Penggunaan

### Default Login
Setelah instalasi, gunakan akun default:
```
Username: admin
Password: admin123
```

**⚠️ PENTING**: Segera ganti password default setelah login pertama!

### Role Assignment
```sql
-- Contoh assignment user sebagai PJ UK
INSERT INTO user_roles (user_id, opd_id, role_type, unit_kearsipan_id) 
VALUES (2, 1, 'PJ_UK', 1);

-- Contoh assignment user sebagai Auditor multi-OPD
INSERT INTO auditor_assignments (user_id, opd_id, status, assigned_date) 
VALUES (3, 1, 'aktif', NOW()), (3, 2, 'aktif', NOW());
```

## 📁 Struktur Project

```
simfoni/
├── db/                     # Database schemas & migrations
│   ├── auth_schema.sql    # Authentication system schema
│   ├── simfoni.sql       # Main application schema
│   └── sample_data.sql   # Sample data untuk testing
├── docs/                  # Dokumentasi
├── img/                   # Asset gambar
├── inc/                   # CSS & JavaScript files
│   ├── css/
│   └── js/
├── lib/                   # Core libraries
│   ├── config.php        # Database & app configuration
│   ├── role_auth.php     # Authentication system
│   ├── menu_renderer.php # Dynamic menu generator
│   ├── switch_context.php # Context switching API
│   └── lib.php           # Utility functions
├── logs/                  # Application logs
├── page/                  # Application pages
│   ├── auth/             # Authentication pages
│   ├── auditor/          # Auditor specific modules
│   ├── bantuan/          # Help & documentation
│   ├── laporan/          # Reports & dashboards
│   ├── master/           # Master data management
│   ├── UK/               # Unit Kearsipan modules
│   └── UP/               # Unit Pengolah modules
├── uploads/               # File upload directory
├── index.php             # Application entry point
└── README.md             # This file
```

## 🔧 Development

### Menambah Role Baru
1. Tambahkan role di enum `user_roles.role_type`
2. Update `RoleBasedAuth::getUserContext()` method
3. Buat context method baru (contoh: `getNewRoleContext()`)
4. Update permissions di `menu_renderer.php`

### Menambah Permission Baru
```php
// Di context method (contoh: getAdminContext)
'permissions' => [
    'existing_permission' => true,
    'new_permission' => true,  // Tambah permission baru
]
```

### Database Migration
```sql
-- Contoh migration
ALTER TABLE users ADD COLUMN new_field VARCHAR(255) AFTER existing_field;
-- Jangan lupa update di git dengan file migration terpisah
```

## 🐛 Troubleshooting

### Common Issues

**Login gagal terus menerus**
```bash
# Check database connection
php -r "
$pdo = new PDO('mysql:host=localhost;dbname=simfoni', 'user', 'pass');
echo 'DB Connection OK';
"

# Check user table
mysql -u user -p -e "SELECT username, status FROM simfoni.users LIMIT 5;"
```

**Session timeout terlalu cepat**
```php
// Di lib/role_auth.php, adjust session lifetime
private $session_lifetime = 7200; // 2 hours instead of 1
```

**Permission denied errors**
```bash
# Fix file permissions
find . -type f -exec chmod 644 {} \;
find . -type d -exec chmod 755 {} \;
chmod 755 uploads/ logs/
```

## 📚 API Documentation

### Authentication API
```php
// Login
POST /page/auth/login.php
{
    "username": "user123",
    "password": "password123"
}

// Response
{
    "success": true,
    "message": "Login berhasil",
    "user": {...},
    "redirect": "/simfoni/page/beranda.php"
}
```

### Context Switching API
```php
// Switch OPD context
POST /lib/switch_context.php
{
    "action": "switch_opd",
    "target_opd_id": 2
}
```

## 🤝 Contributing

1. Fork repository
2. Create feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Open Pull Request

### Code Standards
- Follow PSR-12 coding standards
- Use meaningful variable names
- Add PHPDoc comments untuk functions
- Validate all inputs
- Use prepared statements untuk database queries

## 📄 License

Proprietary software. All rights reserved.
© 2025 Dinas Perpustakaan dan Kearsipan, Pemkab HSS

## 👥 Authors

- **SIMFONI Development Team** - Initial work and authentication system
- **Syams Ideris** - Original SIMFONI application

## 📞 Support

Untuk dukungan teknis dan pertanyaan:
- Email: support@simfoni.go.id
- Dokumentasi: [docs/](docs/)
- Issues: [GitHub Issues](https://github.com/[username]/simfoni/issues)

## 🔄 Changelog

### Version 2.0 (2025-08-02)
- ✅ Implementasi Role-Based Authentication System
- ✅ Multi-organizational context switching
- ✅ Dynamic menu rendering
- ✅ Enhanced security features
- ✅ Responsive UI dengan Bootstrap 5
- ✅ Comprehensive audit logging

### Version 1.0 (2025-07-12)
- ✅ Basic SIMFONI application
- ✅ Master data management
- ✅ Basic authentication
- ✅ Core archival modules

---

**⚠️ Catatan Keamanan**: Selalu gunakan HTTPS di production environment dan update password default setelah instalasi.
