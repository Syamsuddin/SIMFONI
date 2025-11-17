# SIMFONI System Roles Documentation

## Overview
SIMFONI implements a role-based access control (RBAC) system with four distinct user roles designed to support the archival evaluation process in Indonesian government institutions. Each role has specific permissions and responsibilities within the system.

## System Roles

### 1. ADMIN (Administrator)
- **Level ID**: 1
- **Level Name**: admin
- **Description**: Full system access with complete administrative capabilities
- **Permissions**: 
  - Full access to all master data management
  - User account creation, modification, and deletion
  - System configuration and settings
  - All evaluation modules and reports
  - User assignment management
  - System logging and monitoring
  - All organizational data access
  - Manage evaluation years and schedules

#### ADMIN Capabilities
- **Master Data**: Complete CRUD operations on all master data (years, OPD, users, auditors, instruments, schedules)
- **User Management**: Create, update, disable users; assign roles and organizational access
- **System Configuration**: Configure system settings, manage system logs
- **Evaluation Access**: Access to all evaluation data across all organizations
- **Reporting**: Generate all reports for all organizations
- **Security**: Monitor system security, manage login attempts and logs

### 2. AUDITOR
- **Level ID**: 2
- **Level Name**: auditor
- **Description**: Evaluation specialist with access to assigned organizations
- **Permissions**:
  - Access to assigned organizations only
  - Review self-assessment submissions
  - Conduct final evaluations
  - Generate RHAS and LAKI reports for assigned organizations
  - Add evaluation notes and comments
  - Access to UK and UP data for assigned organizations
  - File upload capabilities for evaluation support

#### AUDITOR Capabilities
- **Assigned Organizations**: Access only to organizations they are assigned to via `user_opd_assignments` table
  - Can be assigned to multiple organizations
  - Can switch between assigned organizations (if multi-assignment exists)
- **Evaluation Review**: 
  - Review UK and UP self-assessments
  - Provide scores and feedback
  - Conduct final evaluations
- **Report Generation**:
  - Generate RHAS (Preliminary Audit Reports)
  - Generate LAKI (Final Internal Archival Reports)
  - Access summary reports for assigned organizations
- **Multi-Context Support**: Can work with multiple assigned organizations in a single session

### 3. PJ_UK (Unit Kearsipan Manager)
- **Level ID**: 3
- **Level Name**: penanggungjawab_uk
- **Description**: Manager of archival units (Unit Kearsipan) responsible for self-assessment
- **Permissions**:
  - Access only to assigned UK
  - Input and update general organizational data
  - Perform self-assessment for assigned UK
  - Upload supporting documents
  - Generate RHAS for assigned UK
  - Access to assigned organization's data only

#### PJ_UK Capabilities
- **Assigned Unit**: Access only to the specific Unit Kearsipan they are assigned to
  - One-to-one relationship with a UK unit
  - Cannot access other UK units
- **Data Management**:
  - Input and update general organizational data (address, contact info, staff numbers, etc.)
  - Perform self-assessment using 19 evaluation instruments
  - Upload supporting documents for evaluation items
- **Evaluation Process**:
  - Complete self-assessment forms
  - Submit RHAS for organizational review
  - Review auditor feedback and make corrections during correction phase
- **Document Management**: Upload and manage supporting documents for evaluations

### 4. PJ_UP (Unit Pengolah Manager)
- **Level ID**: 4
- **Level Name**: penanggungjawab_up
- **Description**: Manager of operational units (Unit Pengolah) responsible for self-assessment
- **Permissions**:
  - Access only to assigned UP
  - Input and update general organizational data
  - Perform self-assessment for assigned UP
  - Upload supporting documents
  - Generate RHAS for assigned UP
  - Access to assigned organization's data only

#### PJ_UP Capabilities
- **Assigned Unit**: Access only to the specific Unit Pengolah they are assigned to
  - One-to-one relationship with a UP unit
  - Cannot access other UP units
- **Data Management**:
  - Input and update general organizational data (address, contact info, staff numbers, etc.)
  - Perform self-assessment using 27 evaluation instruments
  - Upload supporting documents for evaluation items
- **Evaluation Process**:
  - Complete self-assessment forms
  - Submit RHAS for organizational review
  - Review auditor feedback and make corrections during correction phase
- **Document Management**: Upload and manage supporting documents for evaluations

### 5. Public (Unauthenticated)
- **Level ID**: 5
- **Level Name**: Publik
- **Description**: Unauthenticated users with limited access
- **Permissions**:
  - Access to help and documentation sections
  - Login page access
  - System information (if configured)

## Role Assignment System

### User-Organization Assignment
The system uses the `user_opd_assignments` table to manage user assignments to organizations:

```sql
CREATE TABLE `user_opd_assignments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL COMMENT 'Reference to users table',
  `opd_id` int NOT NULL COMMENT 'Reference to opd table',
  `role_in_opd` enum('auditor','penanggungjawab_uk','penanggungjawab_up') NOT NULL COMMENT 'Role in the organization',
  `up_id` int DEFAULT NULL COMMENT 'Only filled for penanggungjawab_up role',
  `tahun_id` int NOT NULL COMMENT 'Reference to tahun table',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
)
```

### Assignment Rules
1. **ADMIN users**: Not assigned via this table; have system-wide access by level_id
2. **AUDITOR users**: Can be assigned to multiple OPDs as 'auditor' role
3. **PJ_UK users**: Assigned to one UK unit per organization as 'penanggungjawab_uk' role
4. **PJ_UP users**: Assigned to one UP unit per organization as 'penanggungjawab_up' role

### Context Resolution
The system uses the `v_user_context_resolution` view to determine user context:

```sql
SELECT 
  -- User information
  `u`.`id` AS `user_id`,
  `u`.`username` AS `username`,
  `u`.`nama_lengkap` AS `nama_lengkap`,
  `u`.`level_id` AS `level_id`,
  
  -- Primary role determination
  (CASE 
    WHEN `u`.`level_id` = 1 THEN 'ADMIN' 
    WHEN EXISTS (SELECT 1 FROM `user_opd_assignments` `uoa` 
                WHERE `uoa`.`user_id` = `u`.`id` 
                    AND `uoa`.`role_in_opd` = 'auditor' 
                    AND `uoa`.`tahun_id` = (SELECT `tahun`.`id` FROM `tahun` WHERE `tahun`.`aktif` = 1 LIMIT 1)) 
        THEN 'AUDITOR' 
    WHEN EXISTS (SELECT 1 FROM `user_opd_assignments` `uoa` 
                WHERE `uoa`.`user_id` = `u`.`id` 
                    AND `uoa`.`role_in_opd` = 'penanggungjawab_uk' 
                    AND `uoa`.`tahun_id` = (SELECT `tahun`.`id` FROM `tahun` WHERE `tahun`.`aktif` = 1 LIMIT 1)) 
        THEN 'PJ_UK' 
    WHEN EXISTS (SELECT 1 FROM `user_opd_assignments` `uoa` 
                WHERE `uoa`.`user_id` = `u`.`id` 
                    AND `uoa`.`role_in_opd` = 'penanggungjawab_up' 
                    AND `uoa`.`tahun_id` = (SELECT `tahun`.`id` FROM `tahun` WHERE `tahun`.`aktif` = 1 LIMIT 1)) 
        THEN 'PJ_UP' 
    ELSE 'UNDEFINED' 
  END) AS `primary_role`,
  
  -- Context-specific information based on role
  -- ...
```

## Access Control Implementation

### Menu Access Control
Access to system menus is controlled through the `access_rights` table:

```sql
CREATE TABLE `access_rights` (
  `id` int NOT NULL AUTO_INCREMENT,
  `level_id` int NOT NULL COMMENT 'Reference to levels table',
  `menu_id` int NOT NULL COMMENT 'Reference to menus table',
  PRIMARY KEY (`id`)
)
```

### Access Rights Mapping
- **ADMIN (Level 1)**: Access to all menus (menu IDs 1-48)
- **AUDITOR (Level 2)**: Access to specific menus (IDs 1-7, 29-34, 35-39, 40-45)
- **PJ_UK (Level 3)**: Access to specific menus (IDs 1-3, 6-7, 19-23, 35-39, 40-45)
- **PJ_UP (Level 4)**: Access to specific menus (IDs 1-2, 4-7, 24-28, 35-39, 40-45)
- **Public (Level 5)**: Limited access to help and login (IDs 7, 40-41, 43)

## Security Features

### Session Management
- Each user role has specific session context based on assignments
- Session timeout after 1 hour of inactivity
- Automatic logout after timeout
- Session security with HTTPOnly, Secure, and SameSite cookies

### Data Isolation
- Users can only access data for their assigned organizations/units
- ADMIN role has system-wide access
- AUDITOR role has access only to assigned organizations
- PJ_UK/PJ_UP roles have access only to their assigned units

### Audit Trail
- All role-based actions are logged in `activity_logs` table
- Login/logout activities tracked in `login_logs` table
- Security events logged in `security_logs` table
- Menu access activities recorded with user context

## Workflow Integration

### Evaluation Phases Access
Different roles have access to different evaluation phases:
- **Preparation Phase**: UK/UP managers input general data
- **Self-Assessment Phase**: UK/UP managers complete evaluations
- **Review Phase**: Auditors review submissions
- **Correction Phase**: UK/UP managers make corrections based on feedback
- **Final Evaluation Phase**: Auditors complete final assessments
- **LAKI Phase**: Auditors submit final reports

### Phase-Based Permissions
- Access to evaluation functions depends on current system phase
- Users can only modify data during appropriate phases
- System enforces workflow sequence through role and phase permissions

## Role Management

### User Creation Process
1. Create user account with username and password
2. Assign appropriate level (role)
3. For non-ADMIN users, create assignments in `user_opd_assignments`
4. Set active status for the user account

### Role Changes
- Role changes involve updating the `level_id` in the `users` table
- For role changes affecting organizational access, update `user_opd_assignments`
- System context automatically updates based on new role assignments

### Assignment Management
- ADMIN users manage assignments through master assignment interface
- Assignments are annual and tied to specific evaluation years
- Multiple assignments possible for AUDITOR role
- Single assignment for PJ_UK/PJ_UP roles per organization