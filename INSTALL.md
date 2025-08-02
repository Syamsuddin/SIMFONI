# Installation Guide - SIMFONI v2.0

Panduan lengkap instalasi SIMFONI dengan Role-Based Authentication System.

## 📋 Prerequisites

### System Requirements
- **Operating System**: Linux (Ubuntu 20.04+/CentOS 8+), macOS, atau Windows
- **Web Server**: Apache 2.4+ atau Nginx 1.18+
- **PHP**: 8.3+ dengan extensions berikut:
  - pdo_mysql
  - json  
  - mbstring
  - openssl
  - curl
  - gd (optional)
- **Database**: MySQL 8.0+ atau MariaDB 10.6+
- **Memory**: Minimum 512MB RAM
- **Storage**: Minimum 100MB free space

### Development Tools
- Git
- Composer (optional)
- Text editor atau IDE

## 🚀 Installation Steps

### 1. Clone Repository

```bash
# Clone dari GitHub
git clone https://github.com/YOUR_USERNAME/simfoni.git
cd simfoni

# Atau download ZIP dan extract
wget https://github.com/YOUR_USERNAME/simfoni/archive/main.zip
unzip main.zip
cd simfoni-main
```

### 2. Web Server Setup

#### Apache Configuration

Buat virtual host file (`/etc/apache2/sites-available/simfoni.conf`):

```apache
<VirtualHost *:80>
    ServerName simfoni.local
    DocumentRoot /var/www/simfoni
    
    <Directory /var/www/simfoni>
        AllowOverride All
        Require all granted
        DirectoryIndex index.php
    </Directory>
    
    # Security headers
    Header always set X-Content-Type-Options nosniff
    Header always set X-Frame-Options DENY  
    Header always set X-XSS-Protection "1; mode=block"
    
    # Prevent access to sensitive files
    <FilesMatch "\.(sql|md|json|log)$">
        Require all denied
    </FilesMatch>
    
    ErrorLog ${APACHE_LOG_DIR}/simfoni_error.log
    CustomLog ${APACHE_LOG_DIR}/simfoni_access.log combined
</VirtualHost>
```

Enable site dan modules:
```bash
sudo a2ensite simfoni.conf
sudo a2enmod rewrite headers
sudo systemctl restart apache2
```

#### Nginx Configuration

File konfigurasi (`/etc/nginx/sites-available/simfoni`):

```nginx
server {
    listen 80;
    server_name simfoni.local;
    root /var/www/simfoni;
    index index.php index.html;
    
    # Security headers
    add_header X-Content-Type-Options nosniff;
    add_header X-Frame-Options DENY;
    add_header X-XSS-Protection "1; mode=block";
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
    
    # Deny access to sensitive files
    location ~* \.(sql|md|json|log)$ {
        deny all;
    }
    
    # Optimize static files
    location ~* \.(css|js|png|jpg|jpeg|gif|ico|svg)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
}
```

Enable site:
```bash
sudo ln -s /etc/nginx/sites-available/simfoni /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
```

### 3. Database Setup

#### Create Database
```bash
mysql -u root -p
```

```sql
CREATE DATABASE simfoni CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'simfoni_user'@'localhost' IDENTIFIED BY 'strong_password_here';
GRANT ALL PRIVILEGES ON simfoni.* TO 'simfoni_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

#### Import Schema
```bash
# Import main schema
mysql -u simfoni_user -p simfoni < db/simfoni.sql

# Import authentication schema
mysql -u simfoni_user -p simfoni < db/auth_schema.sql

# Import sample data (optional untuk testing)
mysql -u simfoni_user -p simfoni < db/sample_data.sql
```

### 4. Application Configuration

#### Copy Configuration File
```bash
cp lib/config.example.php lib/config.php
```

#### Edit Configuration
Edit `lib/config.php` sesuai environment Anda:

```php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'simfoni');
define('DB_USER', 'simfoni_user');
define('DB_PASS', 'strong_password_here');

// Application Settings
define('APP_URL', 'http://simfoni.local');
define('DEBUG_MODE', false); // Set to true untuk development

// Security Settings
define('SESSION_COOKIE_SECURE', false); // Set to true jika menggunakan HTTPS
```

### 5. File Permissions

```bash
# Set proper permissions
find . -type f -exec chmod 644 {} \;
find . -type d -exec chmod 755 {} \;

# Special permissions untuk upload dan logs
chmod 755 uploads/
chmod 755 logs/
chmod 600 lib/config.php

# Untuk SELinux (jika menggunakan CentOS/RHEL)
sudo setsebool -P httpd_can_network_connect 1
sudo chcon -R -t httpd_exec_t /var/www/simfoni/
```

### 6. DNS/Host Configuration

Tambahkan entry ke `/etc/hosts` (atau hosts file Windows):
```
127.0.0.1    simfoni.local
```

## 🧪 Testing Installation

### 1. Basic Access Test
```bash
curl -I http://simfoni.local
# Should return 200 OK
```

### 2. Database Connection Test
```bash
php -r "
require 'lib/config.php';
try {
    \$pdo = getDatabaseConnection();
    echo 'Database connection: OK' . PHP_EOL;
} catch (Exception \$e) {
    echo 'Database error: ' . \$e->getMessage() . PHP_EOL;
}
"
```

### 3. Login Test
1. Buka browser: `http://simfoni.local`
2. Akan redirect ke login page
3. Login dengan default credentials:
   - Username: `admin`
   - Password: `admin123`
4. Berhasil login akan redirect ke beranda

## 🔒 Production Setup

### 1. HTTPS Configuration

#### Apache SSL
```apache
<VirtualHost *:443>
    ServerName simfoni.yourdomain.com
    DocumentRoot /var/www/simfoni
    
    SSLEngine on
    SSLCertificateFile /path/to/cert.pem
    SSLCertificateKeyFile /path/to/private.key
    
    # Additional SSL security
    SSLProtocol all -SSLv2 -SSLv3 -TLSv1 -TLSv1.1
    SSLCipherSuite EECDH+AESGCM:EDH+AESGCM
    SSLHonorCipherOrder on
    Header always set Strict-Transport-Security "max-age=63072000"
</VirtualHost>
```

#### Nginx SSL
```nginx
server {
    listen 443 ssl http2;
    server_name simfoni.yourdomain.com;
    
    ssl_certificate /path/to/cert.pem;
    ssl_certificate_key /path/to/private.key;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers EECDH+AESGCM:EDH+AESGCM;
    
    add_header Strict-Transport-Security "max-age=63072000" always;
}
```

### 2. Production Configuration Updates

Edit `lib/config.php`:
```php
// Production settings
define('DEBUG_MODE', false);
define('SHOW_PHP_ERRORS', false);
define('SESSION_COOKIE_SECURE', true);
define('ENABLE_SECURITY_HEADERS', true);
define('ENABLE_AUDIT_LOGGING', true);
```

### 3. Security Hardening

#### File Permissions
```bash
# Restrictive permissions
find /var/www/simfoni -type f -exec chmod 644 {} \;
find /var/www/simfoni -type d -exec chmod 755 {} \;
chmod 600 /var/www/simfoni/lib/config.php
chmod 750 /var/www/simfoni/uploads/
chmod 750 /var/www/simfoni/logs/

# Owner settings
chown -R www-data:www-data /var/www/simfoni/
```

#### Database Security
```sql
-- Remove default test users
DELETE FROM users WHERE username IN ('test', 'demo');

-- Update default admin password
UPDATE users SET password_hash = PASSWORD_HASH('new_secure_password') 
WHERE username = 'admin';

-- Create database backup user
CREATE USER 'backup_user'@'localhost' IDENTIFIED BY 'backup_password';
GRANT SELECT, LOCK TABLES ON simfoni.* TO 'backup_user'@'localhost';
```

### 4. Monitoring Setup

#### Log Rotation
Create `/etc/logrotate.d/simfoni`:
```
/var/www/simfoni/logs/*.log {
    daily
    missingok
    rotate 30
    compress
    notifempty
    create 644 www-data www-data
    postrotate
        systemctl reload apache2 > /dev/null 2>&1 || true
    endscript
}
```

#### Backup Script
Create `/usr/local/bin/simfoni-backup.sh`:
```bash
#!/bin/bash
BACKUP_DIR="/backups/simfoni"
DATE=$(date +%Y%m%d_%H%M%S)

# Database backup
mysqldump -u backup_user -p'backup_password' simfoni > "$BACKUP_DIR/db_$DATE.sql"

# Files backup
tar -czf "$BACKUP_DIR/files_$DATE.tar.gz" -C /var/www simfoni --exclude='logs/*' --exclude='uploads/*'

# Cleanup old backups (keep 30 days)
find "$BACKUP_DIR" -name "*.sql" -mtime +30 -delete
find "$BACKUP_DIR" -name "*.tar.gz" -mtime +30 -delete
```

Add to crontab:
```bash
0 2 * * * /usr/local/bin/simfoni-backup.sh
```

## 🐛 Troubleshooting

### Common Issues

#### 1. Database Connection Failed
```bash
# Check MySQL service
sudo systemctl status mysql

# Test connection
mysql -u simfoni_user -p -e "SELECT 1;"

# Check PHP MySQL extension
php -m | grep -i mysql
```

#### 2. Permission Denied Errors
```bash
# Check web server error logs
tail -f /var/log/apache2/error.log
# or
tail -f /var/log/nginx/error.log

# Fix permissions
sudo chown -R www-data:www-data /var/www/simfoni/
sudo chmod -R 755 /var/www/simfoni/
```

#### 3. Session Issues
```bash
# Check session directory permissions
ls -la /var/lib/php/sessions/

# PHP session configuration
php -i | grep session
```

#### 4. Upload/Log Directory Issues
```bash
# Create missing directories
mkdir -p /var/www/simfoni/uploads/{documents,images,temp,archive}
mkdir -p /var/www/simfoni/logs/

# Set permissions
chown www-data:www-data /var/www/simfoni/uploads/
chown www-data:www-data /var/www/simfoni/logs/
```

### Performance Optimization

#### PHP-FPM Tuning
Edit `/etc/php/8.3/fpm/pool.d/www.conf`:
```ini
pm = dynamic
pm.max_children = 50
pm.start_servers = 5
pm.min_spare_servers = 5
pm.max_spare_servers = 35
pm.max_requests = 500
```

#### MySQL Tuning
Add to `/etc/mysql/mysql.conf.d/mysqld.cnf`:
```ini
innodb_buffer_pool_size = 256M
query_cache_size = 32M
query_cache_limit = 2M
max_connections = 100
```

#### Apache/Nginx Optimization
Enable compression dan caching untuk static files.

## 📚 Post-Installation Tasks

### 1. Create Admin User
```sql
INSERT INTO users (username, password_hash, nama_lengkap, email, status) 
VALUES ('your_admin', PASSWORD_HASH('secure_password'), 'Your Name', 'admin@yourdomain.com', 'aktif');

INSERT INTO user_roles (user_id, opd_id, role_type, status) 
VALUES (LAST_INSERT_ID(), 1, 'ADMIN', 'aktif');
```

### 2. Configure Organization Data
```sql
UPDATE opd SET nama_opd = 'Your Organization Name' WHERE id = 1;
```

### 3. Setup Email Notifications (Optional)
Configure SMTP settings di `lib/config.php` untuk email notifications.

### 4. SSL Certificate Setup
Gunakan Let's Encrypt untuk free SSL certificate:
```bash
sudo certbot --apache -d simfoni.yourdomain.com
```

## 🚀 Going Live Checklist

- [ ] Database backup created
- [ ] HTTPS configured and working
- [ ] Default passwords changed
- [ ] File permissions secured
- [ ] Monitoring setup
- [ ] Backup strategy implemented
- [ ] DNS records configured
- [ ] Firewall rules configured
- [ ] Security headers enabled
- [ ] Error logging configured

## 📞 Support

Jika mengalami kesulitan dalam instalasi:

1. **Check Documentation**: Baca `/docs` folder
2. **GitHub Issues**: Search existing issues
3. **Create Issue**: Dengan informasi sistem lengkap
4. **Email Support**: support@simfoni.go.id

---

**Congratulations!** SIMFONI v2.0 sekarang sudah terpasang dan siap digunakan. 🎉
