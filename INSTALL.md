# Installation Guide - SIMFONI v2.0

Panduan lengkap instalasi SIMFONI dengan Role-Based Authentication System.

## 📋 Prerequisites

### System Requirements
- **Operating System**: Linux (Ubuntu 20.04+/CentOS 8+), macOS, atau Windows
- **Web Server**: Apache 2.4+ atau Nginx 1.18+
- **PHP**: 8.3+ dengan extensions berikut:
  - pdo_mysql (required)
  - json (### 4. Login Test
1. **Buka browser**: `http://simfoni.local`
2. **Verify redirect**: Should redirect ke login page (`/page/auth/login.php`)
3. **Test default credentials**:
   - Username: `admin`
   - Password: `admin123`
4. **Successful login**: Should redirect ke beranda dengan proper user session
5. **Test different roles**: Login dengan different user roles jika ada

### 5. Upload Directory Test
```bash
# Test upload directory is writable
touch uploads/test.txt
echo "Test content" > uploads/test.txt
if [ -f uploads/test.txt ]; then
    echo "Upload directory: OK"
    rm uploads/test.txt
else
    echo "Upload directory: ERROR - not writable"
fi
```

### 6. Error Logging Test
```bash
# Test log directory is writable
echo "Test log entry" >> logs/test.log
if [ -f logs/test.log ]; then
    echo "Log directory: OK"
    rm logs/test.log
else
    echo "Log directory: ERROR - not writable"
fi
```d)
  - mbstring (required)
  - openssl (required)
  - curl (required)
  - zip (required)
  - fileinfo (required)
  - session (required)
  - filter (required)
  - gd (optional - untuk image processing)
  - intl (optional - untuk internationalization)
- **Database**: MySQL 8.0+ atau MariaDB 10.6+
- **Memory**: Minimum 1GB RAM (2GB+ recommended untuk production)
- **Storage**: Minimum 500MB free space (lebih banyak untuk uploads dan logs)
- **Network**: Port 80/443 accessible (untuk web access)

### Development Tools
- Git 2.25+
- Composer 2.0+ (recommended untuk dependency management)
- Text editor atau IDE (VS Code, PHPStorm, dll)
- Node.js 16+ dan npm (jika menggunakan asset building)
- Docker dan Docker Compose (optional - untuk containerized development)

### Pre-Installation Checklist
- [ ] Verify PHP version: `php -v`
- [ ] Check PHP extensions: `php -m`
- [ ] Verify MySQL/MariaDB: `mysql --version`  
- [ ] Test database connection: `mysql -u root -p`
- [ ] Check web server status: `systemctl status apache2` atau `systemctl status nginx`
- [ ] Verify disk space: `df -h`
- [ ] Check memory: `free -h`

## 🚀 Installation Steps

### 1. Clone Repository

```bash
# Clone dari GitHub (production)
git clone https://github.com/Syamsuddin/simfoni.git
cd simfoni

# Atau clone dengan specific branch
git clone -b main https://github.com/Syamsuddin/simfoni.git
cd simfoni

# Atau download ZIP dan extract
wget https://github.com/Syamsuddin/simfoni/archive/refs/heads/main.zip
unzip main.zip
mv simfoni-main simfoni
cd simfoni

# Verify repository structure
ls -la
# Should show: db/, docs/, inc/, lib/, page/, uploads/, etc.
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
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, DROP, INDEX, ALTER ON simfoni.* TO 'simfoni_user'@'localhost';
FLUSH PRIVILEGES;

-- Verify user creation
SELECT User, Host FROM mysql.user WHERE User = 'simfoni_user';

-- Test connection
EXIT;
```

Test koneksi dengan user baru:
```bash
mysql -u simfoni_user -p -e "SELECT 1 as test;"
```

#### Import Schema
```bash
# Verify schema files exist
ls -la db/
# Should show: simfoni.sql, auth_schema.sql, etc.

# Import main schema
mysql -u simfoni_user -p simfoni < db/simfoni.sql

# Verify main schema import
mysql -u simfoni_user -p simfoni -e "SHOW TABLES;"

# Import authentication schema
mysql -u simfoni_user -p simfoni < db/auth_schema.sql

# Verify auth schema import
mysql -u simfoni_user -p simfoni -e "SELECT COUNT(*) FROM users;"

# Import sample data (optional untuk testing)
# mysql -u simfoni_user -p simfoni < db/sample_data.sql

# Run any schema updates if needed
mysql -u simfoni_user -p simfoni < db/schema_improvements.sql
```

### 4. Application Configuration

#### Copy Configuration File
```bash
# Copy main configuration
cp lib/config.example.php lib/config.php

# Verify file was created
ls -la lib/config.php

# Create environment file if needed
touch .env
```

#### Edit Configuration
Edit `lib/config.php` sesuai environment Anda:

```php
<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'simfoni');
define('DB_USER', 'simfoni_user');
define('DB_PASS', 'strong_password_here');
define('DB_CHARSET', 'utf8mb4');

// Application Settings
define('APP_URL', 'http://simfoni.local');
define('APP_NAME', 'SIMFONI v2.0');
define('APP_VERSION', '2.0.0');
define('DEBUG_MODE', false); // Set to true untuk development
define('SHOW_PHP_ERRORS', false); // Set to true untuk development

// Security Settings
define('SESSION_COOKIE_SECURE', false); // Set to true jika menggunakan HTTPS
define('SESSION_COOKIE_HTTPONLY', true);
define('SESSION_COOKIE_SAMESITE', 'Strict');
define('CSRF_TOKEN_NAME', '_token');

// Upload Settings
define('MAX_UPLOAD_SIZE', 10 * 1024 * 1024); // 10MB
define('ALLOWED_UPLOAD_TYPES', 'pdf,doc,docx,xls,xlsx,jpg,jpeg,png');

// Logging Settings
define('ENABLE_ERROR_LOGGING', true);
define('ENABLE_AUDIT_LOGGING', true);
define('LOG_LEVEL', 'ERROR'); // DEBUG, INFO, WARNING, ERROR

// Email Settings (optional)
define('SMTP_ENABLED', false);
define('SMTP_HOST', '');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', '');
define('SMTP_PASSWORD', '');
define('SMTP_FROM_EMAIL', 'noreply@simfoni.go.id');
define('SMTP_FROM_NAME', 'SIMFONI System');
?>
```

**Security Note**: Pastikan file `config.php` memiliki permission yang aman:
```bash
chmod 600 lib/config.php
```

### 5. File Permissions

```bash
# Set proper permissions
find . -type f -exec chmod 644 {} \;
find . -type d -exec chmod 755 {} \;

# Create required directories if not exist
mkdir -p uploads/{documents,images,temp,archive}
mkdir -p logs

# Special permissions untuk upload dan logs
chmod 755 uploads/
chmod 755 uploads/*
chmod 755 logs/
chmod 600 lib/config.php

# Set ownership (adjust user:group as needed)
# For Apache
sudo chown -R www-data:www-data .
# For Nginx
# sudo chown -R nginx:nginx .

# Untuk SELinux (jika menggunakan CentOS/RHEL)
if command -v setsebool &> /dev/null; then
    sudo setsebool -P httpd_can_network_connect 1
    sudo chcon -R -t httpd_exec_t /var/www/simfoni/
fi

# Verify permissions
ls -la uploads/ logs/ lib/config.php
```

### 6. DNS/Host Configuration

Tambahkan entry ke `/etc/hosts` (atau hosts file Windows):
```
127.0.0.1    simfoni.local
```

## 🧪 Testing Installation

### 1. Basic Access Test
```bash
# Test HTTP response
curl -I http://simfoni.local
# Should return: HTTP/1.1 200 OK or HTTP/1.1 302 Found (redirect to login)

# Test with verbose output
curl -v http://simfoni.local

# Check if redirects to login page
curl -L -o /dev/null -s -w "%{http_code}\n" http://simfoni.local
```

### 2. Database Connection Test
```bash
php -r "
require_once 'lib/config.php';
require_once 'lib/lib.php';
try {
    \$pdo = getDatabaseConnection();
    echo 'Database connection: OK' . PHP_EOL;
    
    // Test query
    \$stmt = \$pdo->query('SELECT COUNT(*) as count FROM users');
    \$result = \$stmt->fetch();
    echo 'Users table accessible: ' . \$result['count'] . ' records' . PHP_EOL;
} catch (Exception \$e) {
    echo 'Database error: ' . \$e->getMessage() . PHP_EOL;
    exit(1);
}
"
```

### 3. PHP Configuration Test
```bash
# Check PHP version and modules
php -v
php -m | grep -E "(pdo_mysql|mbstring|openssl|curl|json)"

# Test file permissions
ls -la lib/config.php uploads/ logs/

# Check web server can read files
sudo -u www-data php -r "
if (is_readable('lib/config.php')) {
    echo 'Config file readable: OK' . PHP_EOL;
} else {
    echo 'Config file NOT readable: ERROR' . PHP_EOL;
}
"
```

### 4. Login Test
1. Buka browser: `http://simfoni.local`
2. Akan redirect ke login page
3. Login dengan default credentials:
   - Username: `admin`
   - Password: `admin123`
4. Berhasil login akan redirect ke beranda

## � Docker Installation (Alternative)

Untuk setup yang lebih mudah, Anda bisa menggunakan Docker:

### Prerequisites
- Docker 20.10+
- Docker Compose 2.0+

### Docker Setup
Create `docker-compose.yml`:
```yaml
version: '3.8'

services:
  web:
    image: php:8.3-apache
    container_name: simfoni_web
    ports:
      - "8080:80"
    volumes:
      - .:/var/www/html
      - ./docker/apache/simfoni.conf:/etc/apache2/sites-available/000-default.conf
    depends_on:
      - db
    environment:
      - APACHE_DOCUMENT_ROOT=/var/www/html
    command: >
      bash -c "
      apt-get update &&
      apt-get install -y libzip-dev zip libpng-dev &&
      docker-php-ext-install pdo pdo_mysql zip gd &&
      a2enmod rewrite headers &&
      apache2-foreground
      "

  db:
    image: mysql:8.0
    container_name: simfoni_db
    restart: always
    environment:
      MYSQL_ROOT_PASSWORD: rootpass123
      MYSQL_DATABASE: simfoni
      MYSQL_USER: simfoni_user
      MYSQL_PASSWORD: simfoni_pass123
    ports:
      - "3306:3306"
    volumes:
      - mysql_data:/var/lib/mysql
      - ./db:/docker-entrypoint-initdb.d

  phpmyadmin:
    image: phpmyadmin:latest
    container_name: simfoni_pma
    ports:
      - "8081:80"
    environment:
      PMA_HOST: db
      PMA_USER: root
      PMA_PASSWORD: rootpass123
    depends_on:
      - db

volumes:
  mysql_data:
```

### Docker Commands
```bash
# Start services
docker-compose up -d

# View logs
docker-compose logs -f web

# Stop services
docker-compose down

# Access web container
docker-compose exec web bash

# Import database (if needed)
docker-compose exec db mysql -u root -p simfoni < db/simfoni.sql
```

### Access Points
- **Application**: http://localhost:8080
- **phpMyAdmin**: http://localhost:8081
- **Database**: localhost:3306

## 🚀 Quick Installation Script

Create `install.sh` untuk automated installation:

```bash
#!/bin/bash

set -e

echo "🚀 SIMFONI Installation Script"
echo "=============================="

# Check prerequisites
echo "Checking prerequisites..."

# Check PHP
if ! command -v php &> /dev/null; then
    echo "❌ PHP is not installed"
    exit 1
fi

PHP_VERSION=$(php -r 'echo PHP_VERSION;')
echo "✅ PHP version: $PHP_VERSION"

# Check MySQL
if ! command -v mysql &> /dev/null; then
    echo "❌ MySQL is not installed"
    exit 1
fi

echo "✅ MySQL found"

# Check required PHP extensions
REQUIRED_EXTENSIONS=("pdo_mysql" "json" "mbstring" "openssl" "curl")
for ext in "${REQUIRED_EXTENSIONS[@]}"; do
    if ! php -m | grep -q "^$ext$"; then
        echo "❌ PHP extension $ext is not installed"
        exit 1
    fi
    echo "✅ PHP extension $ext found"
done

# Database setup
echo "Setting up database..."
read -p "Enter MySQL root password: " -s DB_ROOT_PASS
echo
read -p "Enter database name [simfoni]: " DB_NAME
DB_NAME=${DB_NAME:-simfoni}

read -p "Enter database user [simfoni_user]: " DB_USER
DB_USER=${DB_USER:-simfoni_user}

read -p "Enter database password: " -s DB_PASS
echo

# Create database
mysql -u root -p$DB_ROOT_PASS -e "
CREATE DATABASE IF NOT EXISTS $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS '$DB_USER'@'localhost' IDENTIFIED BY '$DB_PASS';
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, DROP, INDEX, ALTER ON $DB_NAME.* TO '$DB_USER'@'localhost';
FLUSH PRIVILEGES;
"

echo "✅ Database created"

# Import schema
if [ -f "db/simfoni.sql" ]; then
    mysql -u $DB_USER -p$DB_PASS $DB_NAME < db/simfoni.sql
    echo "✅ Main schema imported"
fi

if [ -f "db/auth_schema.sql" ]; then
    mysql -u $DB_USER -p$DB_PASS $DB_NAME < db/auth_schema.sql
    echo "✅ Auth schema imported"
fi

# Configuration setup
echo "Setting up configuration..."
cp lib/config.example.php lib/config.php

# Update config.php with database details
sed -i "s/define('DB_NAME', '.*');/define('DB_NAME', '$DB_NAME');/" lib/config.php
sed -i "s/define('DB_USER', '.*');/define('DB_USER', '$DB_USER');/" lib/config.php
sed -i "s/define('DB_PASS', '.*');/define('DB_PASS', '$DB_PASS');/" lib/config.php

echo "✅ Configuration updated"

# Set permissions
echo "Setting file permissions..."
find . -type f -exec chmod 644 {} \;
find . -type d -exec chmod 755 {} \;
chmod 600 lib/config.php
chmod 755 uploads/ logs/

mkdir -p uploads/{documents,images,temp,archive}
mkdir -p logs

echo "✅ Permissions set"

# Test database connection
echo "Testing database connection..."
php -r "
require_once 'lib/config.php';
require_once 'lib/lib.php';
try {
    \$pdo = getDatabaseConnection();
    echo '✅ Database connection successful' . PHP_EOL;
} catch (Exception \$e) {
    echo '❌ Database connection failed: ' . \$e->getMessage() . PHP_EOL;
    exit(1);
}
"

echo ""
echo "🎉 Installation completed successfully!"
echo ""
echo "Next steps:"
echo "1. Configure your web server virtual host"
echo "2. Update DNS/hosts file if needed"
echo "3. Access http://your-domain/ to test"
echo "4. Login with default admin credentials"
echo ""
echo "Default login:"
echo "Username: admin"
echo "Password: admin123"
echo ""
echo "⚠️  Remember to change default password after first login!"
```

Make it executable:
```bash
chmod +x install.sh
./install.sh
```

## 🔧 Alternative Installation Methods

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
DELETE FROM users WHERE username IN ('test', 'demo', 'sample');

-- Update default admin password (use proper PHP password_hash)
-- Note: Password will be hashed using PHP's password_hash() function
-- UPDATE users SET password_hash = 'will_be_updated_via_admin_panel' WHERE username = 'admin';

-- Create database backup user
CREATE USER 'backup_user'@'localhost' IDENTIFIED BY 'backup_password_here';
GRANT SELECT, LOCK TABLES ON simfoni.* TO 'backup_user'@'localhost';
FLUSH PRIVILEGES;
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
**Note**: Use proper password hashing yang sesuai dengan PHP `password_hash()` function.

```sql
-- Example: Create new admin user (password akan di-hash via PHP)
-- Gunakan admin panel atau PHP script untuk create user dengan proper password hashing

-- Via PHP script (create admin_user_setup.php):
```

Create file `admin_user_setup.php`:
```php
<?php
require_once 'lib/config.php';
require_once 'lib/lib.php';

$username = 'your_admin';
$password = 'your_secure_password'; // Will be hashed
$nama_lengkap = 'Your Full Name';
$email = 'admin@yourdomain.com';

try {
    $pdo = getDatabaseConnection();
    
    // Hash password using PHP's password_hash
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert user
    $stmt = $pdo->prepare("
        INSERT INTO users (username, password_hash, nama_lengkap, email, status, created_at) 
        VALUES (?, ?, ?, ?, 'aktif', NOW())
    ");
    $stmt->execute([$username, $password_hash, $nama_lengkap, $email]);
    $user_id = $pdo->lastInsertId();
    
    // Assign admin role
    $stmt = $pdo->prepare("
        INSERT INTO user_roles (user_id, opd_id, role_type, status, created_at) 
        VALUES (?, 1, 'ADMIN', 'aktif', NOW())
    ");
    $stmt->execute([$user_id]);
    
    echo "Admin user created successfully with ID: $user_id\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// Delete this file after use for security
unlink(__FILE__);
?>
```

Run the script:
```bash
php admin_user_setup.php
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

## � Health Check & Monitoring

### Health Check Endpoint
Create `health-check.php` untuk monitoring:

```php
<?php
header('Content-Type: application/json');

$health = [
    'status' => 'healthy',
    'timestamp' => date('c'),
    'version' => '2.0.0',
    'checks' => []
];

// Database check
try {
    require_once 'lib/config.php';
    require_once 'lib/lib.php';
    $pdo = getDatabaseConnection();
    $stmt = $pdo->query('SELECT 1');
    $health['checks']['database'] = 'OK';
} catch (Exception $e) {
    $health['status'] = 'unhealthy';
    $health['checks']['database'] = 'ERROR: ' . $e->getMessage();
}

// File permissions check
$health['checks']['uploads_writable'] = is_writable('uploads/') ? 'OK' : 'ERROR';
$health['checks']['logs_writable'] = is_writable('logs/') ? 'OK' : 'ERROR';
$health['checks']['config_readable'] = is_readable('lib/config.php') ? 'OK' : 'ERROR';

// PHP extensions check
$required_extensions = ['pdo_mysql', 'json', 'mbstring', 'openssl', 'curl'];
foreach ($required_extensions as $ext) {
    $health['checks']["php_$ext"] = extension_loaded($ext) ? 'OK' : 'ERROR';
}

// Disk space check
$disk_free = disk_free_space('.');
$disk_total = disk_total_space('.');
$disk_usage_percent = round(($disk_total - $disk_free) / $disk_total * 100, 2);
$health['checks']['disk_usage'] = $disk_usage_percent < 90 ? "OK ($disk_usage_percent%)" : "WARNING ($disk_usage_percent%)";

// Overall status
$failed_checks = 0;
foreach ($health['checks'] as $check) {
    if (strpos($check, 'ERROR') !== false) {
        $failed_checks++;
    }
}

if ($failed_checks > 0) {
    $health['status'] = 'unhealthy';
    http_response_code(503);
}

echo json_encode($health, JSON_PRETTY_PRINT);
?>
```

### Monitoring Commands
```bash
# Check application health
curl -s http://simfoni.local/health-check.php | jq '.'

# Monitor system resources
htop
df -h
free -h

# Check web server logs
tail -f /var/log/apache2/access.log
tail -f /var/log/apache2/error.log

# Monitor database
mysql -u root -p -e "SHOW PROCESSLIST;"
mysql -u root -p -e "SHOW ENGINE INNODB STATUS\G"

# Check PHP-FPM status (if using Nginx)
systemctl status php8.3-fpm
```

### Performance Monitoring
```bash
# Monitor response times
curl -o /dev/null -s -w "Total time: %{time_total}s\n" http://simfoni.local

# Database performance
mysql -u root -p -e "
SELECT 
    SCHEMA_NAME as 'Database',
    ROUND(SUM(DATA_LENGTH + INDEX_LENGTH) / 1024 / 1024, 2) as 'Size (MB)'
FROM information_schema.SCHEMATA 
LEFT JOIN information_schema.TABLES ON SCHEMATA.SCHEMA_NAME = TABLES.TABLE_SCHEMA 
WHERE SCHEMA_NAME = 'simfoni'
GROUP BY SCHEMA_NAME;
"
```

## �🚀 Going Live Checklist

- [ ] Database backup created and tested
- [ ] HTTPS configured and working  
- [ ] Default passwords changed
- [ ] File permissions secured (644/755 files/dirs, 600 config)
- [ ] Health monitoring endpoint working
- [ ] Backup strategy implemented and tested
- [ ] DNS records configured
- [ ] Firewall rules configured
- [ ] Security headers enabled
- [ ] Error logging configured and working
- [ ] Upload directory secured and functional
- [ ] Email notifications configured (if needed)
- [ ] Performance baseline established
- [ ] User roles and permissions tested
- [ ] All SQL injection points secured with prepared statements
- [ ] Session management properly configured

## 📞 Support & Troubleshooting

### Common Installation Issues

#### 1. Database Connection Errors
```bash
# Test database connectivity
mysql -u simfoni_user -p -e "SELECT 1;"

# Check MySQL service
systemctl status mysql

# Verify user permissions
mysql -u root -p -e "SHOW GRANTS FOR 'simfoni_user'@'localhost';"

# Check MySQL error log
tail -f /var/log/mysql/error.log
```

#### 2. PHP Extension Issues
```bash
# Check installed extensions
php -m

# Install missing extensions (Ubuntu/Debian)
sudo apt-get install php8.3-mysql php8.3-mbstring php8.3-curl php8.3-zip php8.3-gd

# Install missing extensions (CentOS/RHEL)
sudo yum install php-mysql php-mbstring php-curl php-zip php-gd
```

#### 3. Permission Errors
```bash
# Fix ownership
sudo chown -R www-data:www-data /var/www/simfoni/

# Fix permissions
find /var/www/simfoni -type f -exec chmod 644 {} \;
find /var/www/simfoni -type d -exec chmod 755 {} \;
chmod 600 /var/www/simfoni/lib/config.php

# Check SELinux (if applicable)
sudo setsebool -P httpd_can_network_connect 1
sudo restorecon -R /var/www/simfoni/
```

#### 4. Web Server Issues
```bash
# Check Apache configuration
sudo apache2ctl configtest

# Check Nginx configuration
sudo nginx -t

# View web server logs
tail -f /var/log/apache2/error.log
tail -f /var/log/nginx/error.log

# Restart web server
sudo systemctl restart apache2
sudo systemctl restart nginx
```

#### 5. Session Issues
```bash
# Check session directory permissions
ls -la /var/lib/php/sessions/

# Fix session directory permissions
sudo chown root:www-data /var/lib/php/sessions/
sudo chmod 1733 /var/lib/php/sessions/

# Check PHP session configuration
php -i | grep session
```

### Getting Help

Jika mengalami kesulitan dalam instalasi:

1. **📖 Documentation**: 
   - Baca folder `/docs` untuk dokumentasi lengkap
   - Check `CONTRIBUTING.md` untuk development setup
   - Review `README.md` untuk overview

2. **🔍 Self-Diagnosis**:
   - Run health check: `curl http://simfoni.local/health-check.php`
   - Check logs: `tail -f logs/error.log`
   - Verify permissions: `ls -la uploads/ logs/ lib/config.php`

3. **🌐 Community Support**:
   - **GitHub Issues**: Search existing issues dan create new ones
   - **GitHub Discussions**: Untuk general questions
   - **Stack Overflow**: Tag dengan `simfoni` atau `php`

4. **📧 Direct Support**:
   - **Technical Support**: support@simfoni.go.id
   - **Security Issues**: security@simfoni.go.id (untuk vulnerability reports)
   - **Business Inquiries**: info@simfoni.go.id

### Issue Reporting Template

Ketika melaporkan issue, sertakan informasi berikut:

```markdown
**Environment:**
- OS: [e.g., Ubuntu 22.04]
- Web Server: [e.g., Apache 2.4.52]
- PHP Version: [e.g., 8.3.0]
- MySQL Version: [e.g., 8.0.35]
- SIMFONI Version: [e.g., 2.0.0]

**Problem Description:**
[Describe the issue clearly]

**Steps to Reproduce:**
1. [First step]
2. [Second step]
3. [And so on...]

**Error Messages:**
```
[Paste any error messages here]
```

**Expected Behavior:**
[What should happen]

**Additional Context:**
- Recent changes made
- Log files content
- Screenshots (if UI related)
```

### Performance Optimization Tips

```bash
# Enable PHP OPCache
echo "opcache.enable=1" >> /etc/php/8.3/apache2/php.ini

# MySQL query optimization
mysql -u root -p -e "SET GLOBAL slow_query_log = 'ON';"

# Apache optimization
a2enmod deflate expires headers

# Monitor performance
htop
iotop
mysql -u root -p -e "SHOW PROCESSLIST;"
```

---

**Congratulations!** SIMFONI v2.0 sekarang sudah terpasang dan siap digunakan. 🎉
