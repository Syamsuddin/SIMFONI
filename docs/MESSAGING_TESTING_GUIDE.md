# 🎯 SIMFONI MESSAGING SYSTEM - TESTING GUIDE

## 📋 SAMPLE DATA YANG TELAH DI-SEED

### ✅ **DATA BERHASIL DIBUAT:**
- ✅ **2 Pesan dari Admin** → Dikirim ke user aktif
- ✅ **5 Notifikasi Sistem** → Maintenance schedule untuk semua user
- ✅ **3 Notifikasi Reminder** → Deadline evaluasi untuk PJ UK
- ✅ **1 Notifikasi Alert** → System messaging activation

### 📊 **STATISTIK SEEDER:**
- Total Messages: 3 pesan
- Total Notifications: 10 notifikasi  
- Semua data timestamped dengan interval realistis
- Status: Semua unread (belum dibaca)

---

## 🧪 TESTING SCENARIOS

### **1. Test sebagai Admin (syam)**
**Login dengan username: `syam`**
- ✅ Cek badge notifikasi (harus ada counter)
- ✅ Klik icon notifikasi → Lihat alert messaging system
- ✅ Klik icon pesan → Buka modal messaging
- ✅ Tab "Tulis Pesan" → Dropdown harus tampil semua kategori:
  - 💌 Personal (semua user)
  - 👥 Role-based (Admin, Auditor, PJ UK, PJ UP)

### **2. Test sebagai User Penerima**
**Login dengan username lain (mis: `uk_23`, `uk_24`)**
- ✅ Cek badge notifikasi (harus ada counter)
- ✅ Tab "Kotak Masuk" → Harus ada pesan dari admin
- ✅ Klik tombol "Balas" → Harus auto-fill recipient
- ✅ Tab "Tulis Pesan" → Dropdown sesuai role masing-masing

### **3. Test Role-Based Messaging**
**Login sebagai Auditor/PJ UK/PJ UP:**
- ✅ Dropdown recipient harus berbeda per role
- ✅ PJ UK: Bisa kirim ke PJ UK lain + PJ UP di OPD sama
- ✅ Auditor: Bisa kirim ke auditor lain + staff OPD tugas

---

## 🔍 VERIFICATION QUERIES

```sql
-- Cek messages yang dibuat hari ini
SELECT 
    m.id, 
    u1.nama_lengkap as sender, 
    u2.nama_lengkap as recipient, 
    m.subject, 
    m.created_at 
FROM messages m 
JOIN users u1 ON m.sender_id = u1.id 
JOIN users u2 ON m.recipient_id = u2.id 
WHERE DATE(m.created_at) = CURDATE()
ORDER BY m.created_at DESC;

-- Cek notifications yang dibuat hari ini  
SELECT 
    n.id,
    u.nama_lengkap as recipient, 
    n.type, 
    n.title, 
    n.created_at
FROM notifications n
JOIN users u ON n.user_id = u.id
WHERE DATE(n.created_at) = CURDATE()
ORDER BY n.created_at DESC;

-- Cek unread count per user
SELECT 
    u.nama_lengkap,
    COUNT(m.id) as unread_messages,
    COUNT(n.id) as unread_notifications
FROM users u
LEFT JOIN messages m ON u.id = m.recipient_id AND m.is_read = FALSE
LEFT JOIN notifications n ON u.id = n.user_id AND n.is_read = FALSE
WHERE u.status = 'aktif'
GROUP BY u.id, u.nama_lengkap
HAVING unread_messages > 0 OR unread_notifications > 0;
```

---

## 🎯 TESTING CHECKLIST

### **A. Basic Functionality**
- [ ] Badge counter muncul dengan angka yang benar
- [ ] Dropdown notifikasi menampilkan daftar terbaru
- [ ] Modal messaging dapat dibuka
- [ ] Tab switching (Kotak Masuk ↔ Tulis Pesan) berfungsi
- [ ] Real-time update setiap 15-30 detik

### **B. Messaging Features**
- [ ] Dropdown recipient ter-load dengan kategori yang benar
- [ ] Form pengiriman pesan berfungsi
- [ ] Pesan berhasil terkirim dan muncul di inbox penerima
- [ ] Reply functionality auto-fill recipient
- [ ] Quoted message content dalam reply

### **C. Role-Based Access**
- [ ] Admin: Melihat semua kategori user
- [ ] Auditor: Melihat auditor lain + staff OPD tugas  
- [ ] PJ UK: Melihat PJ UK lain + PJ UP di OPD sama
- [ ] PJ UP: Melihat PJ UP lain + PJ UK di OPD sama

### **D. Notification System**
- [ ] Mark as read functionality
- [ ] Mark all as read functionality  
- [ ] Counter update setelah dibaca
- [ ] Toast notifications untuk feedback

---

## 🚀 EXPECTED RESULTS

### **Badge Counters:**
- **Admin (syam)**: 1 notifikasi alert
- **User penerima pesan**: 1 message + beberapa notifikasi
- **PJ UK users**: Message + system notification + reminder
- **User lain**: System notification saja

### **Dropdown Content:**
- **Notifikasi**: Maintenance, deadlines, alerts
- **Pesan**: Update sistem, reminder evaluasi

### **Role-based Recipients:**
- **Personal category**: Semua user aktif
- **Role category**: Sesuai aturan hierarki per level

---

## 🔧 TROUBLESHOOTING

### **Issue: Badge tidak muncul**
```javascript
// Check di browser console:
updateCounts(); // Manual trigger
console.log('Badge element:', document.getElementById('notification-count'));
```

### **Issue: Dropdown kosong** 
```javascript
// Check di browser console:
loadNotifications(); // Manual trigger
loadUsersList(); // Manual trigger untuk recipients
```

### **Issue: Pesan tidak terkirim**
- Cek browser console untuk error
- Verify recipient_id valid
- Check database untuk message entry

---

## 🧹 CLEANUP SEEDED DATA

```sql
-- Hapus semua test data hari ini
DELETE FROM messages WHERE DATE(created_at) = CURDATE();
DELETE FROM notifications WHERE DATE(created_at) = CURDATE();

-- Atau hapus semua test data dengan subject tertentu
DELETE FROM messages WHERE subject LIKE 'Pengumuman: Update Sistem SIMFONI%';
DELETE FROM notifications WHERE title LIKE '%Maintenance Sistem%';
```

---

## 📞 SUPPORT

**Jika ada issue saat testing:**
1. Check browser developer tools (F12) → Console tab
2. Check network tab untuk AJAX requests  
3. Verify database data dengan queries di atas
4. Check PHP error logs: `/Applications/MAMP/logs/php_error.log`
5. Check messaging API responses: `/simfoni/lib/messaging_api.php`

**Test Environment Ready!** 🎉

---
**📅 Generated:** August 18, 2025  
**🚀 Status:** Ready for Testing  
**🔧 Version:** SIMFONI v2.1 - Role-Based Messaging
