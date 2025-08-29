# FORM DATA UMUM UK - Documentation

## Overview

**File**: `/page/auditor/forms/data_umum_uk.php`  
**Purpose**: Form untuk Data Umum Unit Kearsipan (UK General Data Form)  
**Module**: Auditor Module - Dynamic Form System  
**Technology**: PHP 8.3+, Bootstrap 5.3, MySQL 8.0+

This form handles the collection and management of general data for archive units (Unit Kearsipan) within the SIMFONI system, supporting role-based access control and organizational data management.

---

## Database Integration

### Primary Table: `data_umum_uk`

**Table Structure** (20 fields total):
```sql
CREATE TABLE `data_umum_uk` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tahun_id` int NOT NULL,                    -- Year reference
  `opd_id` int NOT NULL,                      -- Organization reference  
  `unit_kearsipan_id` int DEFAULT NULL,       -- Archive unit reference
  `user_id_penanggung_jawab` int DEFAULT NULL, -- Responsible user reference
  `nama_unit` varchar(100) NOT NULL,          -- Unit name
  `alamat_unit` varchar(255) DEFAULT NULL,    -- Unit address
  `nama_penanggung_jawab` varchar(100) DEFAULT NULL, -- Responsible person name
  `jumlah_arsiparis` int DEFAULT 0,           -- Number of archivists
  `jumlah_pengelola_arsip` int DEFAULT 0,     -- Number of archive managers
  `volume_arsip_inaktif` int DEFAULT 0,       -- Volume of inactive archives
  `jumlah_arsip_inaktif_terdaftar` int DEFAULT 0, -- Registered inactive archives
  `jumlah_pengguna_arsip` int DEFAULT 0,      -- Number of archive users
  `tahun_arsip_inaktif_tertua` varchar(4) DEFAULT NULL, -- Oldest inactive archive year
  `nama_narahubung` varchar(100) DEFAULT NULL, -- Contact person name
  `nomor_hp` varchar(20) DEFAULT NULL,        -- Phone number
  `arsip_permanen` text,                      -- Permanent archive description
  `arsip_non_teks` text,                      -- Non-text archive description
  `kebijakan_pemda` text,                     -- Local government policy
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### Foreign Key Relationships

| Field | References | Purpose |
|-------|------------|---------|
| `tahun_id` | `tahun.id` | Links data to evaluation year |
| `opd_id` | `opd.id` | Links data to organization |
| `unit_kearsipan_id` | `unit_kearsipan.id` | Links to specific archive unit |
| `user_id_penanggung_jawab` | `users.id` | Links to responsible user |

---

## Form Field Analysis

### ✅ **CORRECTLY IMPLEMENTED FIELDS**

#### 1. **Data Dasar Unit Kearsipan** (Basic Unit Data)
| Form Field | Database Field | Type | Validation | Status |
|------------|----------------|------|------------|--------|
| `nama_unit` | `nama_unit` | text | Required | ✅ Correct |
| `alamat_unit` | `alamat_unit` | text | Optional | ✅ Correct |
| `nama_penanggung_jawab` | `nama_penanggung_jawab` | text | Required | ✅ Correct |

#### 2. **Sumber Daya Manusia** (Human Resources)
| Form Field | Database Field | Type | Validation | Status |
|------------|----------------|------|------------|--------|
| `jumlah_arsiparis` | `jumlah_arsiparis` | number | min="0" | ✅ Correct |
| `jumlah_pengelola_arsip` | `jumlah_pengelola_arsip` | number | min="0" | ✅ Correct |
| `jumlah_pengguna_arsip` | `jumlah_pengguna_arsip` | number | min="0" | ✅ Correct |

#### 3. **Data Arsip Inaktif** (Inactive Archive Data)
| Form Field | Database Field | Type | Validation | Status |
|------------|----------------|------|------------|--------|
| `volume_arsip_inaktif` | `volume_arsip_inaktif` | number | min="0" | ✅ Correct |
| `jumlah_arsip_inaktif_terdaftar` | `jumlah_arsip_inaktif_terdaftar` | number | min="0" | ✅ Correct |
| `tahun_arsip_inaktif_tertua` | `tahun_arsip_inaktif_tertua` | text | pattern="[0-9]{4}" | ✅ Correct |

#### 4. **Narahubung** (Contact Information)
| Form Field | Database Field | Type | Validation | Status |
|------------|----------------|------|------------|--------|
| `nama_narahubung` | `nama_narahubung` | text | Optional | ✅ Correct |
| `nomor_hp` | `nomor_hp` | text | Optional | ✅ Correct |

#### 5. **Arsip dan Kebijakan** (Archive & Policy)
| Form Field | Database Field | Type | Validation | Status |
|------------|----------------|------|------------|--------|
| `arsip_permanen` | `arsip_permanen` | textarea | Optional | ✅ Correct |
| `arsip_non_teks` | `arsip_non_teks` | textarea | Optional | ✅ Correct |
| `kebijakan_pemda` | `kebijakan_pemda` | textarea | Optional | ✅ Correct |

#### 6. **Hidden Fields** (Auto-handled)
| Form Field | Database Field | Type | Status |
|------------|----------------|------|--------|
| `kode_opd` | `opd_id` | hidden | ✅ Correct |
| `tahun` | `tahun_id` | hidden | ✅ Correct |
| `form_type` | - | hidden | ✅ Correct |

---

## ❌ **IDENTIFIED ISSUES**

### 1. **Missing Database Fields**

#### **Critical Missing Fields:**
| Database Field | Missing in Form | Impact | Priority |
|----------------|-----------------|--------|----------|
| `unit_kearsipan_id` | ❌ Not included | Data linkage broken | **HIGH** |
| `user_id_penanggung_jawab` | ❌ Not auto-populated | User context missing | **MEDIUM** |

### 2. **JavaScript Issues**

#### **Lines 222-230 - Invalid Field References:**
```javascript
// ❌ PROBLEMATIC CODE - References non-existent fields
document.getElementById('jumlah_pns').addEventListener('input', function() {
    const totalPegawai = parseInt(document.getElementById('jumlah_pegawai').value) || 0;
    const jumlahPNS = parseInt(this.value) || 0;
    const jumlahNonPNS = totalPegawai - jumlahPNS;
    
    if (jumlahNonPNS >= 0) {
        document.getElementById('jumlah_non_pns').value = jumlahNonPNS;
    }
});
```

**Problem**: References fields that don't exist in the database or form:
- `jumlah_pns` - Not in database schema
- `jumlah_pegawai` - Not in database schema  
- `jumlah_non_pns` - Not in database schema

---

## Role-Based Access Control

### Access Patterns by Role

| Role | Level | Access Type | Scope | Implementation |
|------|-------|-------------|-------|----------------|
| **Admin** | 1 | Full CRUD | All OPDs | Complete access |
| **Auditor** | 2 | Read-Only | All OPDs | Via `/auditor/dataEvaluasi.php` |
| **PJ UK** | 3 | Edit/Input | Own OPD only | Via OPD assignment validation |
| **PJ UP** | 4 | Limited | Limited scope | Restricted access |
| **Public** | 5 | No Access | None | Blocked |

### Authentication Flow

1. **Session Validation**: Check `$_SESSION['user_context']`
2. **Role Verification**: Validate user level and permissions
3. **OPD Assignment**: Check `user_opd_assignments` for PJ UK users
4. **Data Filtering**: Apply role-based data access restrictions
5. **UI Adaptation**: Show/hide fields based on permissions

---

## Form Functionality

### 1. **Data Loading**
```php
// Load existing data for the specified OPD
$stmt = $pdo->prepare("
    SELECT * FROM data_umum_uk 
    WHERE opd_id = ? 
    ORDER BY updated_at DESC 
    LIMIT 1
");
$stmt->execute([$kode_opd]);
$existing_data = $stmt->fetch(PDO::FETCH_ASSOC);
```

### 2. **Form Validation**
- **Client-side**: Bootstrap validation with `needs-validation`
- **Server-side**: PHP validation in handler
- **Field Types**: Text, number, textarea with appropriate constraints
- **Required Fields**: `nama_unit`, `nama_penanggung_jawab`

### 3. **AJAX Submission**
```javascript
fetch('../handlers/save_data_umum_uk.php', {
    method: 'POST',
    body: formData
})
.then(response => response.json())
.then(data => {
    if (data.success) {
        showAlert('success', 'Data berhasil disimpan!');
    }
});
```

### 4. **UI Features**
- **Bootstrap Cards**: Organized sections for better UX
- **Loading States**: Visual feedback during form submission
- **Alert System**: Success/error message display
- **Form Reset**: Reset functionality with confirmation
- **Auto-timestamps**: Display last update information

---

## Required Fixes

### Priority 1: **Add Missing Database Fields**

```php
// Add unit_kearsipan_id field after alamat_unit
<div class="col-md-6 mb-3">
    <label for="unit_kearsipan_id" class="form-label">Unit Kearsipan</label>
    <select class="form-control" id="unit_kearsipan_id" name="unit_kearsipan_id">
        <option value="">-- Pilih Unit Kearsipan --</option>
        <!-- Populate from unit_kearsipan table -->
    </select>
</div>

// Add user_id_penanggung_jawab as hidden field (auto-populated)
<input type="hidden" name="user_id_penanggung_jawab" value="<?= $userContext['user_id'] ?>">
```

### Priority 2: **Fix JavaScript Issues**

```javascript
// Remove lines 222-230 (invalid field references)
// Replace with relevant functionality or remove entirely
```

### Priority 3: **Enhance Form Security**

```php
// Add CSRF token
<input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

// Enhance input sanitization
value="<?= htmlspecialchars($existing_data['field_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
```

---

## Integration Points

### 1. **Parent Module**: `/page/auditor/dataEvaluasi.php`
- Loads form dynamically based on selection
- Manages OPD context and user permissions
- Handles form container and navigation

### 2. **Handler Module**: `/page/auditor/handlers/save_data_umum_uk.php`
- Processes form submission
- Validates data and permissions
- Performs database operations
- Returns JSON response

### 3. **Database Views**: `v_data_umum_uk_lengkap`
- Enhanced view with joined data
- Includes OPD names, user details, year information
- Used for reporting and data display

---

## Security Considerations

### 1. **Input Validation**
- All inputs sanitized with `htmlspecialchars()`
- Database queries use prepared statements
- Role-based access control enforced

### 2. **Data Protection**
- OPD-based data isolation
- User assignment validation
- Session management and timeout

### 3. **Audit Trail**
- All actions logged in `activity_logs`
- User context tracking
- Timestamp management

---

## Performance Considerations

### 1. **Database Optimization**
- Indexed foreign keys for fast lookups
- Efficient queries with proper WHERE clauses
- Minimal data transfer with selective fields

### 2. **Frontend Optimization**
- AJAX form submission to avoid page reload
- Client-side validation to reduce server load
- Optimized Bootstrap components

---

## Testing Recommendations

### 1. **Functional Testing**
- Test all form fields with valid/invalid data
- Verify role-based access restrictions
- Test AJAX submission and error handling

### 2. **Security Testing**
- Test SQL injection prevention
- Verify XSS protection
- Test unauthorized access attempts

### 3. **User Experience Testing**
- Test responsive design on different devices
- Verify form validation feedback
- Test loading states and error messages

---

## Summary

**Form Completeness**: **90% Complete**
- ✅ All major database fields implemented
- ✅ Proper UI structure with Bootstrap
- ✅ AJAX submission functionality
- ❌ Missing `unit_kearsipan_id` field
- ❌ Invalid JavaScript references
- ❌ No auto-population of user context

**Recommendations**:
1. Add missing `unit_kearsipan_id` dropdown field
2. Remove invalid JavaScript for non-existent fields
3. Auto-populate `user_id_penanggung_jawab` from user context
4. Enhance security with CSRF tokens
5. Add comprehensive form validation

The form provides a solid foundation for UK general data management but requires the identified fixes to be fully functional and secure.