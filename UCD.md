# Use Case Diagram (UCD) - SIMFONI System

## 1. Introduction

This document describes the use cases for SIMFONI (Sistem Informasi Monitoring dan Evaluasi Kearsipan Online), a web-based application for managing and monitoring archival processes in Indonesian government institutions. The use cases represent the interactions between different user roles and the system functionality.

## 2. System Overview

SIMFONI is a role-based system that supports:
- Master data management for government organizations
- Self-assessment processes for archival units
- Audit management and reporting
- Multi-organizational access with proper data isolation

## 3. Actors

### 3.1 Primary Actors
- **System Administrator (ADMIN)**: Has full system access and manages master data
- **Auditor**: Conducts evaluations and reviews self-assessments for assigned organizations
- **Unit Kearsipan Manager (PJ_UK)**: Manages archival unit data and conducts self-assessments
- **Unit Pengolah Manager (PJ_UP)**: Manages operational unit data and conducts self-assessments
- **Public User**: Accesses help and informational content

### 3.2 Secondary Actors
- **Database**: Stores all system data
- **File Storage System**: Manages document uploads
- **External Authentication System**: Handles user credentials verification

## 4. Use Cases

### 4.1 Authentication Use Cases

#### UC-001: Login to System
- **Actor**: All users
- **Description**: User authenticates to access the system
- **Precondition**: User has valid credentials
- **Main Flow**:
  1. User enters username and password
  2. System validates credentials
  3. System determines user role and context
  4. System redirects to appropriate dashboard
- **Postcondition**: User is authenticated and can access authorized functions
- **Alternative Flow**: Invalid credentials result in account lockout after 3 attempts

#### UC-002: Logout from System
- **Actor**: Authenticated users
- **Description**: User securely logs out of the system
- **Precondition**: User is logged in
- **Main Flow**:
  1. User selects logout option
  2. System invalidates session
  3. System redirects to login page
- **Postcondition**: User session is terminated

#### UC-003: Change Password
- **Actor**: Authenticated users
- **Description**: User updates their password
- **Precondition**: User is logged in
- **Main Flow**:
  1. User navigates to profile/password section
  2. User enters current and new passwords
  3. System validates password requirements
  4. System updates password hash
- **Postcondition**: User password is updated

### 4.2 Master Data Management Use Cases

#### UC-004: Manage Evaluation Years
- **Actor**: System Administrator
- **Description**: Admin manages evaluation years and active status
- **Precondition**: User is logged in as ADMIN
- **Main Flow**:
  1. Admin navigates to master tahun page
  2. Admin can add, edit, or activate years
  3. System validates and updates year data
- **Postcondition**: Year data is updated in the system
- **Includes**: UC-005 (Activate Year)

#### UC-005: Activate Evaluation Year
- **Actor**: System Administrator
- **Description**: Admin sets a specific year as active for evaluations
- **Precondition**: Multiple years exist in system
- **Main Flow**:
  1. Admin selects year to activate
  2. System deactivates all other years
  3. System activates selected year
- **Postcondition**: Only one year is active at a time

#### UC-006: Manage Organizations (OPD)
- **Actor**: System Administrator
- **Description**: Admin manages organizational data
- **Precondition**: User is logged in as ADMIN
- **Main Flow**:
  1. Admin navigates to master OPD page
  2. Admin can add, edit, or delete organizations
  3. System validates and updates organization data
- **Postcondition**: Organization data is updated

#### UC-007: Manage Users
- **Actor**: System Administrator
- **Description**: Admin manages user accounts and roles
- **Precondition**: User is logged in as ADMIN
- **Main Flow**:
  1. Admin navigates to master user page
  2. Admin can add, edit, or disable users
  3. Admin assigns roles to users
  4. System validates and updates user data
- **Postcondition**: User accounts and roles are updated

#### UC-008: Manage User Assignments
- **Actor**: System Administrator
- **Description**: Admin assigns users to organizations with specific roles
- **Precondition**: Users and organizations exist in system
- **Main Flow**:
  1. Admin navigates to assignment management
  2. Admin selects user and organization
  3. Admin assigns role (auditor, PJ_UK, PJ_UP)
  4. System creates assignment record
- **Postcondition**: User is assigned to organization with specified role

#### UC-009: Manage Evaluation Instruments
- **Actor**: System Administrator
- **Description**: Admin manages evaluation instruments for UK and UP
- **Precondition**: User is logged in as ADMIN
- **Main Flow**:
  1. Admin navigates to master instrument pages
  2. Admin can add, edit, or configure instruments
  3. System validates and updates instrument data
- **Postcondition**: Evaluation instruments are updated

#### UC-010: Manage Evaluation Schedules
- **Actor**: System Administrator
- **Description**: Admin manages evaluation phases and schedules
- **Precondition**: User is logged in as ADMIN
- **Main Flow**:
  1. Admin navigates to master jadwal page
  2. Admin can add, edit, or configure evaluation phases
  3. System validates and updates schedule data
- **Postcondition**: Evaluation schedules are updated

### 4.3 Unit Kearsipan (UK) Management Use Cases

#### UC-011: Input General Data (UK)
- **Actor**: Unit Kearsipan Manager (PJ_UK)
- **Description**: UK manager inputs general organizational data
- **Precondition**: User is logged in as PJ_UK with assigned UK
- **Main Flow**:
  1. UK manager navigates to data umum page
  2. Manager fills in organizational information
  3. Manager saves data
  4. System validates and updates data
- **Postcondition**: General data for UK is updated

#### UC-012: Perform Self-Assessment (UK)
- **Actor**: Unit Kearsipan Manager (PJ_UK)
- **Description**: UK manager completes self-assessment using 19 instruments
- **Precondition**: User is logged in as PJ_UK during evaluation phase
- **Main Flow**:
  1. UK manager navigates to evaluasi mandiri page
  2. Manager selects instrument to evaluate
  3. Manager provides scores and supporting information
  4. Manager uploads supporting documents if required
  5. Manager saves evaluation
  6. System validates and stores evaluation data
- **Postcondition**: Self-assessment data is recorded

#### UC-013: Submit RHAS (UK)
- **Actor**: Unit Kearsipan Manager (PJ_UK)
- **Description**: UK manager submits preliminary audit report
- **Precondition**: Self-assessment is completed
- **Main Flow**:
  1. UK manager navigates to RHAS page
  2. Manager adds comments to RHAS
  3. Manager submits RHAS
  4. System updates status to submitted
- **Postcondition**: RHAS is submitted for auditor review

#### UC-014: Review Auditor Feedback (UK)
- **Actor**: Unit Kearsipan Manager (PJ_UK)
- **Description**: UK manager reviews feedback from auditors
- **Precondition**: Auditor has provided feedback
- **Main Flow**:
  1. UK manager navigates to review section
  2. Manager views auditor comments and scores
  3. Manager can make corrections if in correction phase
- **Postcondition**: Manager is aware of audit findings

#### UC-015: Make Corrections (UK)
- **Actor**: Unit Kearsipan Manager (PJ_UK)
- **Description**: UK manager makes corrections based on auditor feedback
- **Precondition**: In correction phase with feedback received
- **Main Flow**:
  1. UK manager navigates to correction section
  2. Manager updates responses as needed
  3. Manager uploads new supporting documents
  4. Manager saves corrections
- **Postcondition**: Corrections are recorded in system

### 4.4 Unit Pengolah (UP) Management Use Cases

#### UC-016: Input General Data (UP)
- **Actor**: Unit Pengolah Manager (PJ_UP)
- **Description**: UP manager inputs general organizational data
- **Precondition**: User is logged in as PJ_UP with assigned UP
- **Main Flow**:
  1. UP manager navigates to data umum page
  2. Manager fills in organizational information
  3. Manager saves data
  4. System validates and updates data
- **Postcondition**: General data for UP is updated

#### UC-017: Perform Self-Assessment (UP)
- **Actor**: Unit Pengolah Manager (PJ_UP)
- **Description**: UP manager completes self-assessment using 27 instruments
- **Precondition**: User is logged in as PJ_UP during evaluation phase
- **Main Flow**:
  1. UP manager navigates to evaluasi mandiri page
  2. Manager selects instrument to evaluate
  3. Manager provides scores and supporting information
  4. Manager uploads supporting documents if required
  5. Manager saves evaluation
  6. System validates and stores evaluation data
- **Postcondition**: Self-assessment data is recorded

#### UC-018: Submit RHAS (UP)
- **Actor**: Unit Pengolah Manager (PJ_UP)
- **Description**: UP manager submits preliminary audit report
- **Precondition**: Self-assessment is completed
- **Main Flow**:
  1. UP manager navigates to RHAS page
  2. Manager adds comments to RHAS
  3. Manager submits RHAS
  4. System updates status to submitted
- **Postcondition**: RHAS is submitted for auditor review

#### UC-019: Review Auditor Feedback (UP)
- **Actor**: Unit Pengolah Manager (PJ_UP)
- **Description**: UP manager reviews feedback from auditors
- **Precondition**: Auditor has provided feedback
- **Main Flow**:
  1. UP manager navigates to review section
  2. Manager views auditor comments and scores
  3. Manager can make corrections if in correction phase
- **Postcondition**: Manager is aware of audit findings

#### UC-020: Make Corrections (UP)
- **Actor**: Unit Pengolah Manager (PJ_UP)
- **Description**: UP manager makes corrections based on auditor feedback
- **Precondition**: In correction phase with feedback received
- **Main Flow**:
  1. UP manager navigates to correction section
  2. Manager updates responses as needed
  3. Manager uploads new supporting documents
  4. Manager saves corrections
- **Postcondition**: Corrections are recorded in system

### 4.5 Audit Management Use Cases

#### UC-021: Review Self-Assessment (Auditor)
- **Actor**: Auditor
- **Description**: Auditor reviews self-assessment submissions
- **Precondition**: User is logged in as auditor with assigned organizations
- **Main Flow**:
  1. Auditor navigates to assigned organization
  2. Auditor reviews UK and UP self-assessments
  3. Auditor can add comments and scores
  4. Auditor saves review
- **Postcondition**: Auditor review is recorded

#### UC-022: Generate RHAS (Auditor)
- **Actor**: Auditor
- **Description**: Auditor generates preliminary audit report
- **Precondition**: Self-assessment review is completed
- **Main Flow**:
  1. Auditor navigates to RHAS generation page
  2. Auditor adds findings and recommendations
  3. Auditor submits RHAS
  4. System updates status
- **Postcondition**: RHAS is generated and submitted

#### UC-023: Conduct Final Evaluation (Auditor)
- **Actor**: Auditor
- **Description**: Auditor performs final evaluation after corrections
- **Precondition**: Corrections phase is completed
- **Main Flow**:
  1. Auditor reviews corrections made
  2. Auditor provides final scores and comments
  3. Auditor submits final evaluation
- **Postcondition**: Final evaluation is recorded

#### UC-024: Submit LAKI (Auditor)
- **Actor**: Auditor
- **Description**: Auditor submits final archival report
- **Precondition**: Final evaluation is completed
- **Main Flow**:
  1. Auditor navigates to LAKI submission page
  2. Auditor completes final report
  3. Auditor submits LAKI
  4. System updates evaluation status
- **Postcondition**: LAKI is submitted and evaluation cycle completed

### 4.6 Reporting Use Cases

#### UC-025: Generate RHAS Report
- **Actor**: All authorized users
- **Description**: Generate preliminary audit report
- **Precondition**: Evaluation data exists
- **Main Flow**:
  1. User navigates to report section
  2. User selects RHAS report type
  3. System generates report
  4. User can view or download report
- **Postcondition**: RHAS report is available

#### UC-026: Generate LAKI Report
- **Actor**: All authorized users
- **Description**: Generate final archival report
- **Precondition**: Final evaluation data exists
- **Main Flow**:
  1. User navigates to report section
  2. User selects LAKI report type
  3. System generates report
  4. User can view or download report
- **Postcondition**: LAKI report is available

#### UC-027: Generate Summary Reports
- **Actor**: All authorized users
- **Description**: Generate summary and statistical reports
- **Precondition**: Evaluation data exists
- **Main Flow**:
  1. User navigates to report section
  2. User selects summary report type
  3. System generates report with statistics
  4. User can view or download report
- **Postcondition**: Summary report is available

#### UC-028: Generate Rekapitulasi Reports
- **Actor**: All authorized users
- **Description**: Generate comprehensive summary reports
- **Precondition**: Evaluation data exists
- **Main Flow**:
  1. User navigates to report section
  2. User selects rekapitulasi report type
  3. System generates comprehensive report
  4. User can view or download report
- **Postcondition**: Rekapitulasi report is available

### 4.7 File Management Use Cases

#### UC-029: Upload Supporting Documents
- **Actor**: All authorized users
- **Description**: Upload documents to support evaluations
- **Precondition**: User has appropriate permissions
- **Main Flow**:
  1. User navigates to upload section
  2. User selects file to upload
  3. System validates file type and size
  4. System stores file securely
  5. System updates metadata
- **Postcondition**: File is uploaded and available for reference

#### UC-030: Download Documents
- **Actor**: All authorized users
- **Description**: Download previously uploaded documents
- **Precondition**: User has access permissions to the document
- **Main Flow**:
  1. User navigates to document section
  2. User selects document to download
  3. System validates access permissions
  4. System provides file download
- **Postcondition**: File is downloaded to user device

### 4.8 System Administration Use Cases

#### UC-031: View System Logs
- **Actor**: System Administrator
- **Description**: Admin views system activity logs
- **Precondition**: User is logged in as ADMIN
- **Main Flow**:
  1. Admin navigates to log system page
  2. System displays activity logs
  3. Admin can filter and search logs
- **Postcondition**: Admin can monitor system activity

#### UC-032: Manage System Configuration
- **Actor**: System Administrator
- **Description**: Admin manages system settings
- **Precondition**: User is logged in as ADMIN
- **Main Flow**:
  1. Admin navigates to system settings
  2. Admin updates configuration parameters
  3. System validates and saves changes
- **Postcondition**: System configuration is updated

## 5. Use Case Diagram Description

The use case diagram for SIMFONI shows the following relationships:

### 5.1 Actor Relationships
- **System Administrator** has the most extensive access, able to perform all administrative functions
- **Auditor** can access assigned organizations and perform audit-related functions
- **Unit Kearsipan Manager** and **Unit Pengolah Manager** have access limited to their assigned units
- **Public User** has limited access to help and informational content only

### 5.2 Use Case Relationships
- **Include Relationships**: Authentication functions are included in all other use cases requiring login
- **Extend Relationships**: Correction capabilities extend from basic evaluation functions during specific phases
- **Generalization**: Similar functions exist for UK and UP (e.g., UC-011/UC-016, UC-012/UC-017)

### 5.3 System Boundaries
- Core system includes authentication, master data management, evaluation functions, and reporting
- External systems include database storage, file storage, and potentially external authentication systems

## 6. Assumptions and Dependencies

- Users have basic computer literacy and web navigation skills
- Internet connectivity is available for system access
- Government organizational structures remain stable during evaluation periods
- Users will follow defined security procedures and data handling protocols

## 7. Constraints

- All data must be stored within Indonesian territory
- System must maintain data isolation between different organizations
- User sessions must be properly managed for security
- Audit trails must be maintained for all user activities
- File uploads must be validated for security and format compliance