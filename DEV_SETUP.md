# 🚀 SIMFONI Development Setup

## PHP Built-in Server Support

SIMFONI sekarang mendukung PHP built-in development server sebagai alternatif dari MAMP/XAMPP.

---

## 📋 Prerequisites

- **PHP 7.4+** dengan ekstensi:
  - PDO MySQL
  - Session
  - JSON
- **MySQL/MariaDB** server running
- **Git** (optional)

---

## 🎯 Quick Start

### 1. **Clone/Download Project**
```bash
# Jika menggunakan git
git clone <repository-url> simfoni
cd simfoni

# Atau extract ZIP ke folder simfoni
```

### 2. **Setup Database**
```sql
-- Create database
CREATE DATABASE simfoni CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Import schema
mysql -u root -p simfoni < db/simfoni.sql
```

### 3. **Start Development Server**

#### **Linux/macOS:**
```bash
./start-dev-server.sh
```

#### **Windows:**
```cmd
start-dev-server.bat
```

#### **Manual Start:**
```bash
php -S localhost:8000 -t . server.php
```

### 4. **Access Application**
- **Main Application**: http://localhost:8000
- **Debug Info**: http://localhost:8000?debug

---

## ⚙️ Configuration

### **Environment Detection**
SIMFONI auto-detects running environment:

| Environment | Detection | Configuration |
|-------------|-----------|---------------|
| **Development** | `php_sapi_name() === 'cli-server'` | `config.dev.php` |
| **MAMP** | Port 8888 detection | `config.php` (existing) |
| **Production** | Other servers | `config.php` (fallback) |

### **Database Configuration**

#### **Development (Built-in Server)**
```php
$db_host = "127.0.0.1";
$db_port = 3306;        // Standard MySQL
$db_user = "root";
$db_pass = "";          // No password
```

#### **MAMP (Existing)**
```php
$db_host = "127.0.0.1";
$db_port = 8889;        // MAMP MySQL port
$db_user = "root";
$db_pass = "root";      // MAMP default
```

### **Manual Environment Override**
```bash
# Set environment variable
export SIMFONI_ENV=development

# Or add ?dev parameter
http://localhost:8000?dev
```

---

## 📁 File Structure

```
simfoni/
├── server.php              # Built-in server router
├── start-dev-server.sh     # Linux/macOS startup script
├── start-dev-server.bat    # Windows startup script
├── .env.example            # Environment template
├── lib/
│   ├── config.php          # Main configuration (auto-detection)
│   └── config.dev.php      # Development configuration
├── inc/                    # Static assets (CSS, JS)
├── uploads/                # Upload directory
└── page/                   # Application pages
```

---

## 🔧 Static File Handling

Built-in server router (`server.php`) handles:

### **Supported Static Files:**
- **Styles**: `.css`
- **Scripts**: `.js`
- **Images**: `.png`, `.jpg`, `.jpeg`, `.gif`, `.ico`, `.svg`
- **Fonts**: `.woff`, `.woff2`, `.ttf`, `.eot`
- **Documents**: `.pdf`, `.txt`, `.zip`

### **Security Features:**
- ✅ MIME type detection
- ✅ Cache headers untuk static assets
- ✅ Upload directory access control
- ✅ File extension validation

---

## 🛠️ Development Features

### **Debug Mode**
Access `http://localhost:8000?debug` untuk melihat:
- Environment information
- Database connection status
- Configuration values
- Server details

### **Hot Reload**
PHP built-in server automatically reloads:
- ✅ PHP files
- ✅ Configuration changes
- ⚠️ Static files (may need browser refresh)

### **Error Reporting**
Development mode enables:
- ✅ Detailed error messages
- ✅ Database connection debugging
- ✅ Session information

---

## 🔄 Switching Between Environments

### **Development → MAMP**
1. Stop development server (Ctrl+C)
2. Start MAMP
3. Access: http://localhost:8888/simfoni

### **MAMP → Development**
1. Stop MAMP (optional)
2. Run: `./start-dev-server.sh`
3. Access: http://localhost:8000

### **Manual Override**
```php
// Force development mode
$_GET['dev'] = true;

// Force MAMP mode  
unset($_GET['dev']);
```

---

## 🚨 Troubleshooting

### **Port Already in Use**
```bash
# Check what's using port 8000
lsof -i :8000

# Use different port
php -S localhost:8001 -t . server.php
```

### **Database Connection Error**
1. Check MySQL/MariaDB is running
2. Verify database exists: `simfoni`
3. Check credentials in `config.dev.php`
4. Test connection: http://localhost:8000?debug

### **Static Files Not Loading**
1. Check file permissions
2. Verify file paths in browser console
3. Clear browser cache
4. Check `server.php` routing

### **Session Issues**
```bash
# Check PHP session directory
php -r "echo session_save_path();"

# Verify directory is writable
ls -la /tmp
```

---

## 💡 Tips & Best Practices

### **Performance**
- Use built-in server untuk development only
- For production, use Apache/Nginx
- Enable caching untuk static assets

### **Security**
- Never use built-in server in production
- Always validate uploaded files
- Use HTTPS in production

### **Development Workflow**
1. Start development server
2. Make changes to PHP files
3. Refresh browser (auto-reload)
4. Check debug info jika ada masalah
5. Test on MAMP before deployment

---

## 📝 Environment Variables

Create `.env` file from `.env.example`:

```bash
cp .env.example .env
```

Edit values sesuai setup lokal Anda.

---

**🎉 Happy Coding with SIMFONI!**

Sekarang Anda bisa develop SIMFONI tanpa dependency MAMP/XAMPP sambil tetap maintain compatibility dengan production setup.
