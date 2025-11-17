# SIMFONI System Menus Documentation

## Overview
This document provides a comprehensive list of all menus available in the SIMFONI (Sistem Informasi Monitoring dan Evaluasi Kearsipan Online) system. The menus are organized hierarchically and are accessible based on user roles and permissions.

## Menu Structure

### 1. Beranda (Home)
- **Token**: `w3z8rpqd`
- **File**: `beranda.php`
- **Icon**: `house-fill`
- **Description**: Main dashboard and system overview
- **Access**: All authenticated users

### 2. Admin (Administration)
- **Token**: None (Parent menu)
- **Icon**: `gear-fill`
- **Description**: Administrative functions and system management
- **Access**: ADMIN role only

#### 2.1 Pengaturan (Settings)
- **Token**: `ek8d9s2v`
- **File**: `master/pengaturan.php`
- **Icon**: `sliders`
- **Description**: System configuration and settings
- **Access**: ADMIN role only

#### 2.2 Master Tahun (Year Management)
- **Token**: `d2rbv0kz`
- **File**: `master/masterTahun.php`
- **Icon**: `calendar3`
- **Description**: Manage evaluation years and active status
- **Access**: ADMIN role only

#### 2.3 Master OPD (Organizational Management)
- **Token**: `jx0kw13v`
- **File**: `master/masterOPD.php`
- **Icon**: `building`
- **Description**: Manage organizational units (OPD)
- **Access**: ADMIN role only

#### 2.4 Organisasi Kearsipan (Archival Organization)
- **Token**: `hij12klm34`
- **File**: `master/masterOrganisasi.php`
- **Icon**: `diagram-3-fill`
- **Description**: Manage archival organizational structure (OPD > Unit Kearsipan > Unit Pengolah)
- **Access**: ADMIN role only

#### 2.5 Master User (User Management)
- **Token**: `b0w3cpvm`
- **File**: `master/masterUser.php`
- **Icon**: `people-fill`
- **Description**: Manage user accounts and permissions
- **Access**: ADMIN role only

#### 2.6 Master Auditor (Auditor Management)
- **Token**: `a9d2g8qs`
- **File**: `master/masterAuditor.php`
- **Icon**: `person-check-fill`
- **Description**: Manage auditor assignments and permissions
- **Access**: ADMIN role only

#### 2.7 Master Form UK (UK Instrument Management)
- **Token**: `n7xv0zpd`
- **File**: `master/masterUK.php`
- **Icon**: `archive`
- **Description**: Manage evaluation instruments for Unit Kearsipan
- **Access**: ADMIN role only

#### 2.8 Master Form UP (UP Instrument Management)
- **Token**: `u6p3km2c`
- **File**: `master/masterUP.php`
- **Icon**: `folder`
- **Description**: Manage evaluation instruments for Unit Pengolah
- **Access**: ADMIN role only

#### 2.9 Master Jadwal (Schedule Management)
- **Token**: `e9p3as2w`
- **File**: `master/masterJadwal.php`
- **Icon**: `calendar-event`
- **Description**: Manage evaluation schedules and phases
- **Access**: ADMIN role only

#### 2.10 Log System (System Logging)
- **Token**: `ls7k9m2qp`
- **File**: `master/log.php`
- **Icon**: `activity`
- **Description**: Monitor system activities and login logs
- **Access**: ADMIN role only

### 3. UK (Unit Kearsipan)
- **Token**: None (Parent menu)
- **Icon**: `archive-fill`
- **Description**: Functions for Archival Units
- **Access**: ADMIN, AUDITOR, and PJ_UK roles

#### 3.1 Data Umum (General Data)
- **Token**: `q4c8a1vn`
- **File**: `UK/dataUmum.php`
- **Icon**: `info-circle`
- **Description**: Input and manage general organizational data for UK
- **Access**: ADMIN, AUDITOR, and PJ_UK roles

#### 3.2 Evaluasi Mandiri (Self-Assessment)
- **Token**: `y1v9mtcz`
- **File**: `UK/evaluasiMandiri.php`
- **Icon**: `clipboard-data`
- **Description**: Perform self-assessment using 19 evaluation instruments
- **Access**: ADMIN, AUDITOR, and PJ_UK roles

#### 3.3 RHAS (Preliminary Audit Report)
- **Token**: `f7xw2mzn`
- **File**: `UK/RHAS.php`
- **Icon**: `file-earmark-text`
- **Description**: Generate and manage preliminary audit reports
- **Access**: ADMIN, AUDITOR, and PJ_UK roles

#### 3.4 Evaluasi Final (Final Evaluation)
- **Token**: `h4k8p1ds`
- **File**: `UK/evaluasiFinal.php`
- **Icon**: `check-circle`
- **Description**: Final evaluation and scoring
- **Access**: ADMIN, AUDITOR roles

#### 3.5 LAKI (Final Internal Archival Report)
- **Token**: `g1z7b9xu`
- **File**: `UK/LAKI.php`
- **Icon**: `award`
- **Description**: Generate final archival reports
- **Access**: ADMIN, AUDITOR roles

### 4. UP (Unit Pengolah)
- **Token**: None (Parent menu)
- **Icon**: `folder2-open`
- **Description**: Functions for Operational Units
- **Access**: ADMIN, AUDITOR, and PJ_UP roles

#### 4.1 Data Umum (General Data)
- **Token**: `t19uvm8k`
- **File**: `UP/dataUmum.php`
- **Icon**: `info-circle`
- **Description**: Input and manage general organizational data for UP
- **Access**: ADMIN, AUDITOR, and PJ_UP roles

#### 4.2 Evaluasi Mandiri (Self-Assessment)
- **Token**: `z2vx7r1p`
- **File**: `UP/evaluasiMandiri.php`
- **Icon**: `clipboard-data`
- **Description**: Perform self-assessment using 27 evaluation instruments
- **Access**: ADMIN, AUDITOR, and PJ_UP roles

#### 4.3 RHAS (Preliminary Audit Report)
- **Token**: `j7q3zmwy`
- **File**: `UP/RHAS.php`
- **Icon**: `file-earmark-text`
- **Description**: Generate and manage preliminary audit reports
- **Access**: ADMIN, AUDITOR, and PJ_UP roles

#### 4.4 Evaluasi Final (Final Evaluation)
- **Token**: `x3mb6zwq`
- **File**: `UP/evaluasiFinal.php`
- **Icon**: `check-circle`
- **Description**: Final evaluation and scoring
- **Access**: ADMIN, AUDITOR roles

#### 4.5 LAKI (Final Internal Archival Report)
- **Token**: `m2b5k7pd`
- **File**: `UP/LAKI.php`
- **Icon**: `award`
- **Description**: Generate final archival reports
- **Access**: ADMIN, AUDITOR roles

### 5. Auditor
- **Token**: None (Parent menu)
- **Icon**: `clipboard-check-fill`
- **Description**: Functions for auditors
- **Access**: ADMIN and AUDITOR roles

#### 5.1 Data Umum (General Data)
- **Token**: `a1p9sd8e`
- **File**: `auditor/dataUmum.php`
- **Icon**: `info-circle`
- **Description**: View general data for assigned organizations
- **Access**: ADMIN and AUDITOR roles

#### 5.2 Evaluasi Mandiri (Self-Assessment Review)
- **Token**: `e5u3vm9s`
- **File**: `auditor/evaluasiMandiri.php`
- **Icon**: `clipboard-data`
- **Description**: Review self-assessment submissions
- **Access**: ADMIN and AUDITOR roles

#### 5.3 RHAS (Preliminary Audit Report)
- **Token**: `u8k5x2qn`
- **File**: `auditor/RHAS.php`
- **Icon**: `file-earmark-text`
- **Description**: Generate preliminary audit reports
- **Access**: ADMIN and AUDITOR roles

#### 5.4 Evaluasi Final (Final Evaluation)
- **Token**: `q7w1nd3z`
- **File**: `auditor/evaluasiFinal.php`
- **Icon**: `check-circle`
- **Description**: Conduct final evaluations
- **Access**: ADMIN and AUDITOR roles

#### 5.5 LAKI (Final Internal Archival Report)
- **Token**: `p4n8bx9m`
- **File**: `auditor/LAKI.php`
- **Icon**: `award`
- **Description**: Generate final archival reports
- **Access**: ADMIN and AUDITOR roles

#### 5.6 Rangkuman (Summary)
- **Token**: `hdyj4uh2`
- **File**: `auditor/rangkuman.php`
- **Icon**: `graph-up`
- **Description**: View summary reports and statistics
- **Access**: ADMIN and AUDITOR roles

### 6. Laporan (Reports)
- **Token**: None (Parent menu)
- **Icon**: `file-text-fill`
- **Description**: Reporting functions
- **Access**: All authenticated users

#### 6.1 RHAS (Preliminary Audit Report)
- **Token**: `k5l3mz9x`
- **File**: `laporan/RHAS.php`
- **Icon**: `file-earmark-text`
- **Description**: Generate RHAS reports
- **Access**: All authenticated users

#### 6.2 LAKI (Final Internal Archival Report)
- **Token**: `m8k2w7pd`
- **File**: `laporan/LAKI.php`
- **Icon**: `award`
- **Description**: Generate LAKI reports
- **Access**: All authenticated users

#### 6.3 Rangkuman (Summary)
- **Token**: `ksduav31`
- **File**: `laporan/rangkuman.php`
- **Icon**: `graph-up`
- **Description**: Generate summary reports
- **Access**: All authenticated users

#### 6.4 BAB II
- **Token**: `p1hvmz47`
- **File**: `laporan/BABII.php`
- **Icon**: `book`
- **Description**: Generate chapter II reports
- **Access**: All authenticated users

#### 6.5 Rekapitulasi (Compilation)
- **Token**: `zo8wrqjp`
- **File**: `laporan/rekapitulasi.php`
- **Icon**: `table`
- **Description**: Generate compilation reports
- **Access**: All authenticated users

### 7. Bantuan (Help)
- **Token**: None (Parent menu)
- **Icon**: `question-circle-fill`
- **Description**: Help and documentation
- **Access**: All users (including public)

#### 7.1 Manual Book
- **Token**: `f8w2mqzk`
- **File**: `bantuan/manualBook.php`
- **Icon**: `book-half`
- **Description**: User manual and system documentation
- **Access**: All users

#### 7.2 Peraturan/Perundangan Kearsipan (Archival Regulations)
- **Token**: `nx7k3vua`
- **File**: `bantuan/peraturan.php`
- **Icon**: `journal-text`
- **Description**: Archival regulations and legal framework
- **Access**: All users

### 8. User
- **Token**: None (Parent menu)
- **Icon**: `person-circle`
- **Description**: User account functions
- **Access**: All authenticated users

#### 8.1 Login
- **Token**: `amavcyil`
- **File**: `auth/login.php`
- **Icon**: `box-arrow-in-right`
- **Description**: User login page
- **Access**: Public (non-authenticated users)

#### 8.2 Logout
- **Token**: `wzpraoep`
- **File**: `auth/logout.php`
- **Icon**: `box-arrow-right`
- **Description**: User logout function
- **Access**: All authenticated users

#### 8.3 Profil (Profile)
- **Token**: `plhppgnw`
- **File**: `auth/profile.php`
- **Icon**: `person-vcard-fill`
- **Description**: User profile management
- **Access**: All authenticated users

#### 8.4 Ubah Password (Change Password)
- **Token**: `chpwdmnu`
- **File**: `auth/change_password.php`
- **Icon**: `key`
- **Description**: Password change functionality
- **Access**: All authenticated users

## Role-Based Access Summary

### ADMIN Role Access
- All system functions and administrative capabilities
- Full access to all modules and reports
- User management and system configuration

### AUDITOR Role Access
- Access to assigned organizations
- Review and evaluation functions
- Report generation capabilities
- Audit management tools

### PJ_UK (Unit Kearsipan Manager) Role Access
- Access to assigned UK data
- Self-assessment functions for UK
- RHAS generation for UK
- General data management for UK

### PJ_UP (Unit Pengolah Manager) Role Access
- Access to assigned UP data
- Self-assessment functions for UP
- RHAS generation for UP
- General data management for UP

### Public Access
- Help and documentation sections
- Login page
- System information (if configured)

## Menu Navigation Notes

1. The system uses token-based navigation for security
2. Menu access is controlled through the `access_rights` table
3. Each role (level) has specific permissions to different menus
4. The system context (active year, evaluation phase) affects menu availability
5. Some menus may be conditionally available based on system state or user assignments