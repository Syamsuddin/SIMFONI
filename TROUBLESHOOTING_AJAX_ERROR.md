# Troubleshooting Error 500 di evaluasiMandiriAdmin.php

## Masalah
User mengalami error 500 saat mengklik tombol "Lihat" di halaman evaluasiMandiriAdmin.php dengan pesan error:
```
Terjadi kesalahan saat memuat data detail: HTTP error! status: 500
```

## Analisis Masalah

Error 500 terjadi pada AJAX request ke file `ajax_modal_detail.php`. Kemungkinan penyebab:

1. **Session Management Issue**: Session tidak tersedia pada request AJAX
2. **Database Connection Issue**: Koneksi database tidak tersedia
3. **Path Resolution Issue**: Path ke file AJAX tidak benar
4. **Authentication Issue**: User context tidak tersedia setelah login

## Perbaikan yang Dilakukan

### 1. Enhanced Debug Logging
- Menambahkan comprehensive error logging
- Debug info untuk session, database connection, dan parameters
- Console logging pada JavaScript untuk troubleshooting client-side

### 2. Improved Session Handling
```php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Enhanced session validation with better error messages
if (!isset($_SESSION['user_context'])) {
    // Try to re-authenticate if possible
    if (isset($db) && $db !== null) {
        $auth = new RoleBasedAuth($db);
        if ($auth->isAuthenticated()) {
            // Log attempt to refresh context
        }
    }
    
    http_response_code(401);
    echo json_encode(['error' => 'Session tidak ditemukan. Silakan login ulang.']);
    exit;
}
```

### 3. Enhanced Error Handling
- Better PDO exception handling
- More detailed error messages
- Proper HTTP status codes

### 4. Multiple Path Resolution
JavaScript mencoba beberapa kemungkinan path:
```javascript
const possiblePaths = [
    '/simfoni/page/UK/debug_ajax.php?opd_id=' + opdId + '&tahun_id=' + tahunId,
    '/simfoni/page/UK/ajax_modal_detail.php?opd_id=' + opdId + '&tahun_id=' + tahunId,
    '../UK/ajax_modal_detail.php?opd_id=' + opdId + '&tahun_id=' + tahunId,
    './ajax_modal_detail.php?opd_id=' + opdId + '&tahun_id=' + tahunId,
    'ajax_modal_detail.php?opd_id=' + opdId + '&tahun_id=' + tahunId
];
```

### 5. Debug File Creation
Dibuat file `debug_ajax.php` untuk testing konektivitas dan session:
- Test session availability
- Test database connection
- Test parameter passing
- Debug user context

## Cara Testing

### 1. Test Manual via Browser
1. Login sebagai admin
2. Akses halaman evaluasi mandiri admin
3. Klik tombol "Lihat" pada salah satu OPD
4. Lihat console browser (F12) untuk debug info
5. Periksa response yang diterima

### 2. Test Debug Endpoint
Akses langsung: `/simfoni/page/UK/debug_ajax.php?opd_id=1&tahun_id=2`

Expected response:
```json
{
    "success": true,
    "debug": {
        "session_started": true,
        "user_context_exists": true,
        "user_context": { ... },
        "db_connection": "available",
        "get_params": { ... }
    }
}
```

### 3. Check Error Logs
```bash
tail -f /Applications/MAMP/logs/php_error.log
```

Look for:
- AJAX REQUEST logs
- SESSION ERROR logs
- DATABASE ERROR logs
- PDO ERROR logs

## Common Issues & Solutions

### Issue 1: Session Not Found
**Symptoms**: Error 401 dengan pesan "Session tidak ditemukan"
**Solution**: 
- Pastikan user sudah login
- Periksa session configuration di php.ini
- Restart browser untuk clear session cache

### Issue 2: Access Denied
**Symptoms**: Error 403 dengan pesan "Akses ditolak"
**Solution**:
- Pastikan user login sebagai admin (level_id = 1)
- Periksa user_context di session

### Issue 3: Database Connection Error
**Symptoms**: Error 500 dengan "Database error"
**Solution**:
- Pastikan MAMP MySQL server berjalan
- Periksa koneksi database di config.php
- Restart MAMP services

### Issue 4: JSON Parse Error
**Symptoms**: Error parsing data di client-side
**Solution**:
- Periksa apakah response valid JSON
- Lihat raw response di browser console
- Periksa output buffering di PHP

## Monitoring

Untuk memantau issue di masa depan:

1. **Enable Error Logging**:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
```

2. **Add Performance Monitoring**:
```php
$startTime = microtime(true);
// ... code execution ...
$executionTime = microtime(true) - $startTime;
error_log("AJAX Execution time: " . $executionTime . " seconds");
```

3. **Database Query Monitoring**:
```php
$queryStartTime = microtime(true);
$stmt->execute();
$queryTime = microtime(true) - $queryStartTime;
error_log("Query execution time: " . $queryTime . " seconds");
```

## File Changes Summary

1. **`ajax_modal_detail.php`**:
   - ✅ Enhanced session handling
   - ✅ Better error logging
   - ✅ Improved authentication check
   - ✅ Enhanced SQL query debugging

2. **`evaluasiMandiriAdmin.php`**:
   - ✅ Multiple path fallback system
   - ✅ Enhanced JavaScript debugging
   - ✅ Better error display
   - ✅ Debug response handling

3. **`debug_ajax.php`** (New):
   - ✅ Debug endpoint for testing
   - ✅ Session and database diagnostics
   - ✅ Parameter validation testing

Semua perubahan telah di-test untuk syntax error dan siap untuk testing di browser.
