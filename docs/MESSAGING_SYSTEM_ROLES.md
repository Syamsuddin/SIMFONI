# 📬 SISTEM PESAN SIMFONI - IMPLEMENTASI ROLE-BASED MESSAGING

## 📋 OVERVIEW

Sistem pesan SIMFONI telah diperbarui dengan implementasi **Role-Based Messaging** yang mengatur siapa yang dapat mengirim pesan ke siapa berdasarkan hierarki dan assignment organisasi.

**Tanggal Implementasi:** 18 Agustus 2025  
**Versi:** 1.1 - Role-Based Messaging

---

## 🎯 ATURAN PENGIRIMAN PESAN

### **1. PERSONAL MESSAGING (💌)**
**Semua user dapat saling mengirim pesan personal ke semua user aktif lainnya.**

- ✅ Tidak ada batasan role untuk pesan personal
- ✅ Berlaku untuk semua level user (Admin, Auditor, PJ UK, PJ UP, Publik)
- 📋 Ditampilkan dalam dropdown dengan prefix "📤"

### **2. ROLE-BASED MESSAGING (👥)**

#### **🔧 ADMIN (Level 1)**
**Akses penuh - dapat mengirim ke semua kategori:**
- ✅ **Ke Admin lain**: Semua admin dalam sistem
- ✅ **Ke Auditor**: Semua auditor dalam sistem  
- ✅ **Ke PJ UK**: Semua Penanggungjawab Unit Kearsipan
- ✅ **Ke PJ UP**: Semua Penanggungjawab Unit Pengolah

#### **🔍 AUDITOR (Level 2)**
**Akses berdasarkan assignment OPD:**
- ✅ **Ke Auditor lain**: Semua auditor dalam sistem
- ✅ **Ke PJ UK & PJ UP**: Hanya dalam OPD yang ditugaskan
- 🔒 **Batasan**: Berdasarkan tabel `user_opd_assignments` dengan `role_in_opd = 'auditor'`

#### **📁 PENANGGUNGJAWAB UK (Level 3)**
**Akses terbatas pada lingkup organisasi:**
- ✅ **Ke PJ UK lain**: Semua Penanggungjawab UK
- ✅ **Ke PJ UP**: Hanya dalam OPD yang sama
- 🔒 **Batasan**: Berdasarkan assignment OPD di `user_opd_assignments`

#### **📋 PENANGGUNGJAWAB UP (Level 4)**  
**Akses terbatas pada lingkup organisasi:**
- ✅ **Ke PJ UP lain**: Semua Penanggungjawab UP
- ✅ **Ke PJ UK**: Hanya dalam OPD yang sama
- 🔒 **Batasan**: Berdasarkan assignment OPD di `user_opd_assignments`

#### **🌐 PUBLIK (Level 5)**
**Akses sangat terbatas:**
- ✅ **Ke Admin saja**: Hanya untuk keperluan administrasi
- 🔒 **Tidak dapat mengirim ke**: Auditor, PJ UK, PJ UP

---

## 🛠 IMPLEMENTASI TEKNIS

### **A. Backend Implementation**

#### **1. API Endpoint: `getUsers()`**
```php
// Struktur response baru:
{
  "success": true,
  "data": {
    "personal": [...],      // Semua user untuk pesan personal
    "role_based": {         // User berdasarkan role dan aturan
      "admins": [...],
      "auditors": [...],
      "pj_uk": [...],
      "pj_up": [...],
      "opd_staff": [...],   // Untuk auditor
      "pj_up_same_opd": [...], // Untuk PJ UK
      "pj_uk_same_opd": [...]  // Untuk PJ UP
    }
  }
}
```

#### **2. Validasi Pengiriman: `canSendMessageTo()`**
- ✅ Validasi role sender dan recipient
- ✅ Cek assignment OPD untuk auditor, PJ UK, PJ UP
- ✅ Enforce business rules berdasarkan hierarki

#### **3. Helper Functions**
- `getAdminRecipients()` - Ambil semua kategori untuk admin
- `getAuditorRecipients()` - Ambil auditor lain + staff OPD tugas
- `getPJUKRecipients()` - Ambil PJ UK lain + PJ UP dalam OPD
- `getPJUPRecipients()` - Ambil PJ UP lain + PJ UK dalam OPD
- `isInSameOPDAssignment()` - Validasi assignment OPD yang sama

### **B. Frontend Implementation**

#### **1. Dropdown Kategorisasi**
```javascript
// Struktur dropdown baru dengan optgroup:
- 💌 Pesan Personal (Semua User)
  - 📤 User Name (Role)
- 👥 Pesan Berdasarkan Role
  - 🔧 Admin
  - 🔍 Auditor  
  - 📁 Penanggungjawab UK
  - 📋 Penanggungjawab UP
  - 🏢 Staff OPD Tugas (untuk Auditor)
  - 📋 PJ UP - OPD Yang Sama (untuk PJ UK)
  - 📁 PJ UK - OPD Yang Sama (untuk PJ UP)
```

#### **2. Interface Enhancements**
- ✅ Info banner dengan penjelasan aturan
- ✅ Icons untuk kategorisasi visual
- ✅ Fallback handling untuk reply messages
- ✅ Improved error handling dan feedback

---

## 📊 DATABASE SCHEMA

### **Messages Table** (tidak berubah)
```sql
CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    recipient_id INT NOT NULL,
    subject VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    read_at TIMESTAMP NULL
);
```

### **Key Dependencies**
- `users` table dengan `level_id` (1=Admin, 2=Auditor, 3=PJ_UK, 4=PJ_UP, 5=Publik)
- `user_opd_assignments` table untuk assignment role per OPD per tahun
- `opd` table untuk informasi Organisasi Perangkat Daerah

---

## 🚀 FITUR TAMBAHAN

### **1. Security & Validation**
- ✅ Role-based access control untuk pengiriman pesan
- ✅ Validasi recipient berdasarkan business rules
- ✅ Logging aktivitas pengiriman pesan
- ✅ XSS protection dan input sanitization

### **2. User Experience**
- ✅ Visual indicators (icons) untuk kategori pesan
- ✅ Informative error messages
- ✅ Auto-recipient selection untuk reply
- ✅ Real-time notifications dan counter updates

### **3. Reply Functionality**
- ✅ Auto-fill recipient dengan pengirim asli
- ✅ Quoted message content dengan metadata
- ✅ Subject prefix "Re:" handling
- ✅ Fallback mechanism jika recipient tidak di dropdown

---

## 📈 MONITORING & LOGS

### **Error Logging**
```php
error_log("SIMFONI Message: User $sender_id sent message to User $recipient_id - Subject: $subject");
error_log("SIMFONI Message Error: " . $e->getMessage());
```

### **Frontend Console Logs**
- Users data loading: `📊 Role-based users loaded`
- Recipient selection: `✅ Recipient set to: UserName (ID: X)`
- Dropdown updates: `📋 Users dropdown updated with X recipients`

---

## 🔄 MIGRATION & UPGRADE

### **Backward Compatibility**
- ✅ Existing messages tetap dapat dibaca
- ✅ Reply functionality bekerja dengan pesan lama
- ✅ Fallback mechanisms untuk edge cases

### **Database Migrations**
- Tidak ada perubahan schema database
- Hanya update business logic di application layer
- Compatible dengan existing data

---

## 📝 TESTING SCENARIOS

### **Test Cases yang Harus Diverifikasi:**

1. **Admin Access**
   - [ ] Admin dapat melihat semua kategori recipients
   - [ ] Admin dapat mengirim ke semua user
   
2. **Auditor Access**  
   - [ ] Auditor melihat auditor lain + staff OPD tugas
   - [ ] Auditor tidak dapat mengirim ke staff OPD non-tugas
   
3. **PJ UK Access**
   - [ ] PJ UK melihat PJ UK lain + PJ UP dalam OPD
   - [ ] PJ UK tidak dapat mengirim ke PJ UP luar OPD
   
4. **PJ UP Access**
   - [ ] PJ UP melihat PJ UP lain + PJ UK dalam OPD  
   - [ ] PJ UP tidak dapat mengirim ke PJ UK luar OPD
   
5. **Personal Messaging**
   - [ ] Semua user dapat mengirim personal ke semua user
   - [ ] Personal messages berhasil terkirim tanpa batasan role

6. **Reply Functionality**
   - [ ] Reply auto-select pengirim sebagai recipient
   - [ ] Reply bekerja bahkan jika pengirim tidak ada di dropdown role-based

---

## ⚡ PERFORMANCE CONSIDERATIONS

### **Optimizations Implemented**
- ✅ Separate queries per role untuk efficiency
- ✅ Limited result sets (LIMIT clauses)
- ✅ Indexed database queries pada user_id dan opd_id
- ✅ Client-side caching dengan `window.simfoniUsers`

### **Scalability Notes**
- Sistem dapat handle hingga 100+ users per kategori
- Database queries optimized untuk OPD-based filtering
- Frontend dropdown responsive untuk large datasets

---

## 📞 SUPPORT & TROUBLESHOOTING

### **Common Issues**

**Issue: Dropdown kosong**
- Check user authentication dan level_id
- Verify user_opd_assignments data
- Check browser console untuk error logs

**Issue: Cannot send message**  
- Verify recipient validation rules
- Check sender dan recipient level compatibility
- Review assignment OPD untuk auditor/PJ UK/PJ UP

**Issue: Reply tidak berfungsi**
- Check message.sender_id availability  
- Verify recipient dropdown population
- Review fallback mechanism activation

---

**📧 Developed by SIMFONI Development Team**  
**📅 Last Updated: August 18, 2025**  
**🔧 Version: 1.1 - Role-Based Messaging**
