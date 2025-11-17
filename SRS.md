# Software Requirements Specification (SRS) - SIMFONI

## 1. Introduction

### 1.1 Purpose
This document specifies the requirements for SIMFONI (Sistem Informasi Monitoring dan Evaluasi Kearsipan Online), an enterprise-level web application for managing and monitoring archival processes in Indonesian government institutions. The system provides comprehensive functionality for document management, self-assessment, audit processes, and reporting with role-based access control.

### 1.2 Document Conventions
- RFC 2119 keywords (MUST, MUST NOT, REQUIRED, SHALL, SHALL NOT, SHOULD, SHOULD NOT, RECOMMENDED, MAY, OPTIONAL) are used as appropriate
- Technical terms are defined in Section 1.3
- All requirements are numbered for traceability

### 1.3 Intended Audience and Reading Suggestions
This document is intended for:
- System architects and developers
- Project managers
- Quality assurance teams
- Business stakeholders
- End users (for understanding system capabilities)

### 1.4 Product Scope
SIMFONI is a web-based enterprise application that streamlines archival management processes for Indonesian government agencies. It replaces manual processes with digital workflows, enabling efficient monitoring, evaluation, and reporting of archival compliance. The system supports multiple organizational units, evaluation cycles, and role-based access to ensure appropriate data isolation and security.

### 1.5 References
- RFC 2119: Key words for use in RFCs to Indicate Requirement Levels
- ISO 27001: Information security management
- Indonesian archival regulations and standards
- PHP 8.3+ documentation
- MySQL 8.0+ documentation
- Bootstrap 5.3+ documentation

## 2. Overall Description

### 2.1 Product Perspective
SIMFONI is a standalone web application that may integrate with external systems such as SRIKANDI (for document creation), electronic signature systems, and government information systems. The application serves as the central hub for archival evaluation and monitoring processes.

### 2.2 Product Functions
- Master data management (organizations, users, evaluation periods)
- Self-assessment modules for Unit Kearsipan (UK) and Unit Pengolah (UP)
- Audit management and reporting
- Role-based access control with multi-organizational support
- File upload and document management
- Comprehensive reporting and analytics
- Workflow management for evaluation processes

### 2.3 User Classes and Characteristics
- **System Administrators**: Full system access, manage master data, user accounts, and system configuration
- **Auditors**: Access assigned organizations, conduct evaluations, generate RHAS (Risalah Hasil Audit Sementara)
- **Unit Kearsipan (UK) Managers**: Manage archival unit data, conduct self-assessments, respond to audit findings
- **Unit Pengolah (UP) Managers**: Manage operational unit data, conduct self-assessments, respond to audit findings
- **Public Users**: Limited access to help and informational content

### 2.4 Operating Environment
- Web server: Apache 2.4+ or Nginx 1.18+
- PHP 8.3+ with required extensions (pdo_mysql, json, mbstring, openssl, curl, zip, fileinfo, session, filter)
- MySQL 8.0+ or MariaDB 10.6+
- Modern web browsers (Chrome, Firefox, Safari, Edge)
- Responsive design supporting mobile and desktop devices

### 2.5 Design and Implementation Constraints
- Must comply with Indonesian government IT security standards
- All data must be stored in Indonesian territory
- System must support multi-organizational access with proper data isolation
- Passwords must be hashed using bcrypt
- Session management with security best practices
- Audit trails for all user activities

### 2.6 Assumptions and Dependencies
- Users have basic computer literacy
- Internet connectivity is available
- Government organizational structures remain stable during implementation
- Users will follow defined security procedures
- External systems (like SRIKANDI) maintain their API contracts

## 3. External Interface Requirements

### 3.1 User Interfaces
- Responsive web interface using Bootstrap 5.3
- Role-based menu rendering
- Form-based data entry with validation
- Dashboard with charts and statistics
- File upload interfaces with drag-and-drop support
- Search and filtering capabilities

### 3.2 Hardware Interfaces
- Standard web server hardware requirements
- File storage for document uploads
- Network infrastructure for web access

### 3.3 Software Interfaces
- Database interface: MySQL via PDO
- File system interface for uploads and logs
- Session management interface
- Security logging interface

### 3.4 Communication Interfaces
- HTTP/HTTPS for web interface
- Session-based authentication
- File upload via multipart form data
- Database connection via standard MySQL protocols

## 4. System Features

### 4.1 User Authentication and Authorization
#### 4.1.1 Description
The system provides secure user authentication with role-based access control and comprehensive session management.

#### 4.1.2 Functional Requirements
- **FR-1.1**: The system SHALL provide secure login functionality with username and password validation
- **FR-1.2**: The system SHALL implement password hashing using bcrypt with salt
- **FR-1.3**: The system SHALL enforce password complexity requirements (minimum 8 characters, special characters if configured)
- **FR-1.4**: The system SHALL implement account lockout after 3 failed login attempts for 15 minutes
- **FR-1.5**: The system SHALL provide role-based access control with 4 distinct roles: ADMIN, AUDITOR, PJ_UK (Unit Kearsipan Manager), PJ_UP (Unit Pengolah Manager)
- **FR-1.6**: The system SHALL maintain user sessions with 1-hour timeout and automatic logout
- **FR-1.7**: The system SHALL log all authentication events (login, logout, failed attempts) with IP address and user agent

#### 4.1.3 Non-Functional Requirements
- **NFR-1.1**: Authentication process SHALL complete within 2 seconds under normal load
- **NFR-1.2**: System SHALL support concurrent 100+ user sessions
- **NFR-1.3**: Password reset functionality SHALL be available through administrative interface

### 4.2 Master Data Management
#### 4.2.1 Description
The system provides comprehensive management of master data including organizations, users, evaluation periods, and scheduling information.

#### 4.2.2 Functional Requirements
- **FR-2.1**: The system SHALL manage organizational data (Organisasi Perangkat Daerah - OPD) with name, abbreviation, address
- **FR-2.2**: The system SHALL manage user accounts with username, full name, role assignment, and status
- **FR-2.3**: The system SHALL manage evaluation years with active/inactive status
- **FR-2.4**: The system SHALL manage evaluation schedules with start/end dates and phase information
- **FR-2.5**: The system SHALL assign users to organizations with specific roles (auditor, UK manager, UP manager)
- **FR-2.6**: The system SHALL maintain audit trails for all master data changes
- **FR-2.7**: The system SHALL validate data integrity constraints (e.g., unique usernames, valid email formats)

#### 4.2.3 Non-Functional Requirements
- **NFR-2.1**: Master data operations SHALL complete within 3 seconds
- **NFR-2.2**: System SHALL support 50+ organizations with 200+ users
- **NFR-2.3**: Master data backup SHALL be performed daily with 30-day retention

### 4.3 Unit Kearsipan (UK) Management
#### 4.3.1 Description
The system supports Unit Kearsipan (archival units) in managing their organizational data and conducting self-assessments.

#### 4.3.2 Functional Requirements
- **FR-3.1**: The system SHALL allow UK managers to input and update general organizational data (unit name, address, contact information)
- **FR-3.2**: The system SHALL provide self-assessment functionality with 19 evaluation instruments for UK units
- **FR-3.2.1**: Each instrument SHALL have scoring options from 1-5 based on compliance level
- **FR-3.2.2**: The system SHALL provide detailed definitions and requirements for each evaluation instrument
- **FR-3.3**: The system SHALL allow UK managers to upload supporting documents for evaluation items
- **FR-3.4**: The system SHALL generate RHAS (Risalah Hasil Audit Sementara) for UK units
- **FR-3.5**: The system SHALL track evaluation progress with visual indicators
- **FR-3.6**: The system SHALL support evaluation workflow through multiple phases (preparation, self-assessment, auditor review, corrections, final evaluation, LAKI submission)

#### 4.3.3 Non-Functional Requirements
- **NFR-3.1**: UK data entry forms SHALL be responsive and work on mobile devices
- **NFR-3.2**: File uploads SHALL support PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, PNG formats up to 10MB
- **NFR-3.3**: System SHALL maintain data isolation between different UK units

### 4.4 Unit Pengolah (UP) Management
#### 4.4.1 Description
The system supports Unit Pengolah (operational units) in managing their organizational data and conducting self-assessments.

#### 4.4.2 Functional Requirements
- **FR-4.1**: The system SHALL allow UP managers to input and update general organizational data
- **FR-4.2**: The system SHALL provide self-assessment functionality with 27 evaluation instruments for UP units
- **FR-4.2.1**: Each instrument SHALL have scoring options from 1-5 based on compliance level
- **FR-4.2.2**: The system SHALL provide detailed definitions and requirements for each evaluation instrument
- **FR-4.3**: The system SHALL allow UP managers to upload supporting documents for evaluation items
- **FR-4.4**: The system SHALL generate RHAS for UP units
- **FR-4.5**: The system SHALL track evaluation progress with visual indicators
- **FR-4.6**: The system SHALL support evaluation workflow through multiple phases

#### 4.4.3 Non-Functional Requirements
- **NFR-4.1**: UP data entry forms SHALL be responsive and work on mobile devices
- **NFR-4.2**: File uploads SHALL support PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, PNG formats up to 10MB
- **NFR-4.3**: System SHALL maintain data isolation between different UP units

### 4.5 Audit Management
#### 4.5.1 Description
The system supports auditors in conducting evaluations, reviewing self-assessments, and generating reports.

#### 4.5.2 Functional Requirements
- **FR-5.1**: The system SHALL assign auditors to specific organizations for evaluation
- **FR-5.2**: The system SHALL allow auditors to review self-assessment results and provide scores
- **FR-5.3**: The system SHALL support multi-organizational context switching for auditors
- **FR-5.4**: The system SHALL allow auditors to add notes and comments during review process
- **FR-5.5**: The system SHALL generate comprehensive audit reports and RHAS
- **FR-5.6**: The system SHALL track audit progress and completion status
- **FR-5.7**: The system SHALL support evaluation workflow with review and correction phases

#### 4.5.3 Non-Functional Requirements
- **NFR-5.1**: Auditor interface SHALL support efficient navigation between multiple organizations
- **NFR-5.2**: System SHALL maintain clear audit trails for all auditor actions
- **NFR-5.3**: Performance SHALL remain consistent when auditors access multiple organizations

### 4.6 Reporting and Analytics
#### 4.6.1 Description
The system provides comprehensive reporting and analytics capabilities for all user roles.

#### 4.6.2 Functional Requirements
- **FR-6.1**: The system SHALL generate RHAS (Risalah Hasil Audit Sementara) reports
- **FR-6.2**: The system SHALL generate LAKI (Laporan Akhir Kearsipan Internal) reports
- **FR-6.3**: The system SHALL provide summary dashboards with key metrics
- **FR-6.4**: The system SHALL generate rekapitulasi (summary) reports across organizations
- **FR-6.5**: The system SHALL provide export functionality for reports in PDF and Excel formats
- **FR-6.6**: The system SHALL track evaluation progress and completion rates
- **FR-6.7**: The system SHALL provide historical data comparison capabilities

#### 4.6.3 Non-Functional Requirements
- **NFR-6.1**: Report generation SHALL complete within 10 seconds for standard reports
- **NFR-6.2**: Export functionality SHALL support multiple file formats
- **NFR-6.3**: Dashboard performance SHALL remain under 3 seconds load time

### 4.7 File Management
#### 4.7.1 Description
The system provides secure file upload and management capabilities for supporting documents.

#### 4.7.2 Functional Requirements
- **FR-7.1**: The system SHALL support file uploads with type and size validation
- **FR-7.2**: The system SHALL organize files in structured directories by year and organization
- **FR-7.3**: The system SHALL maintain file metadata including uploader, timestamp, and description
- **FR-7.4**: The system SHALL prevent unauthorized access to uploaded files
- **FR-7.5**: The system SHALL support file deletion with proper authorization checks
- **FR-7.6**: The system SHALL maintain file upload logs for audit purposes

#### 4.7.3 Non-Functional Requirements
- **NFR-7.1**: File uploads SHALL support up to 10MB per file
- **NFR-7.2**: System SHALL support PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, PNG file types
- **NFR-7.3**: File storage SHALL be organized by year/organization/unit structure

### 4.8 System Administration
#### 4.8.1 Description
The system provides administrative capabilities for system configuration and maintenance.

#### 4.8.2 Functional Requirements
- **FR-8.1**: The system SHALL provide administrative dashboard with system statistics
- **FR-8.2**: The system SHALL support user account management (create, update, disable)
- **FR-8.3**: The system SHALL provide activity logging and monitoring capabilities
- **FR-8.4**: The system SHALL support system configuration settings
- **FR-8.5**: The system SHALL provide backup and recovery functionality
- **FR-8.6**: The system SHALL provide security event monitoring and alerts

#### 4.8.3 Non-Functional Requirements
- **NFR-8.1**: Administrative functions SHALL be accessible only to ADMIN role users
- **NFR-8.2**: System logs SHALL be retained for minimum 30 days
- **NFR-8.3**: Administrative actions SHALL be logged with full audit trails

## 5. Other Non-Functional Requirements

### 5.1 Performance Requirements
- **PERF-1**: System SHALL support 100+ concurrent users
- **PERF-2**: Page load times SHALL not exceed 5 seconds under normal conditions
- **PERF-3**: Database queries SHALL execute within 2 seconds for standard operations
- **PERF-4**: File uploads SHALL complete within 30 seconds for 10MB files

### 5.2 Safety Requirements
- **SAFETY-1**: All user inputs SHALL be validated and sanitized to prevent injection attacks
- **SAFETY-2**: File uploads SHALL be scanned for malicious content
- **SAFETY-3**: System SHALL implement proper error handling without exposing sensitive information

### 5.3 Security Requirements
- **SEC-1**: All passwords SHALL be hashed using bcrypt with salt
- **SEC-2**: Session management SHALL implement secure cookie settings (HTTPOnly, Secure, SameSite)
- **SEC-3**: System SHALL implement CSRF protection for all forms
- **SEC-4**: SQL queries SHALL use prepared statements to prevent injection
- **SEC-5**: File access SHALL be restricted through proper authentication and authorization
- **SEC-6**: All sensitive data SHALL be logged with appropriate security measures
- **SEC-7**: System SHALL implement IP-based access controls where appropriate

### 5.4 Software Quality Attributes
- **QUAL-1**: System SHALL be maintainable with clear code documentation
- **QUAL-2**: System SHALL be scalable to support additional organizations and users
- **QUAL-3**: System SHALL be reliable with 99% uptime during business hours
- **QUAL-4**: System SHALL be portable across different server environments
- **QUAL-5**: System SHALL be usable with intuitive interfaces and clear navigation

### 5.5 Business Rules
- **BR-1**: Each organization can have only one active Unit Kearsipan and multiple Unit Pengolah
- **BR-2**: Evaluation cycles are annual with specific start and end dates
- **BR-3**: Users can only access data for their assigned organizations and roles
- **BR-4**: Self-assessment scores can only be modified during designated evaluation phases
- **BR-5**: Auditor assignments are annual and tied to specific evaluation periods

## 6. Other Requirements

### 6.1 Database Requirements
- **DB-1**: Database SHALL support UTF-8 character encoding for Indonesian language support
- **DB-2**: Database SHALL implement proper indexing for performance optimization
- **DB-3**: Database SHALL maintain referential integrity with foreign key constraints
- **DB-4**: Database backup SHALL be performed regularly with automated scheduling

### 6.2 Compliance Requirements
- **COMPLIANCE-1**: System SHALL comply with Indonesian government data protection regulations
- **COMPLIANCE-2**: System SHALL maintain audit trails for all user activities as required by regulations
- **COMPLIANCE-3**: System SHALL support data export for regulatory reporting requirements

### 6.3 Internationalization Requirements
- **INT-1**: System SHALL support Indonesian language as primary language
- **INT-2**: System SHALL use UTF-8 encoding for all text data
- **INT-3**: Date and number formats SHALL follow Indonesian standards

## Appendices

### Appendix A: Glossary
- **SIMFONI**: Sistem Informasi Monitoring dan Evaluasi Kearsipan Online
- **UK**: Unit Kearsipan (Archival Unit)
- **UP**: Unit Pengolah (Operational Unit)
- **RHAS**: Risalah Hasil Audit Sementara (Preliminary Audit Report)
- **LAKI**: Laporan Akhir Kearsipan Internal (Final Internal Archival Report)
- **OPD**: Organisasi Perangkat Daerah (Regional Work Unit)
- **PJ_UK**: Penanggungjawab Unit Kearsipan (Unit Kearsipan Manager)
- **PJ_UP**: Penanggungjawab Unit Pengolah (Unit Pengolah Manager)

### Appendix B: Analysis Models
[To be completed with system architecture diagrams, data flow diagrams, and use case diagrams]

### Appendix C: To Be Determined List
- Integration details with external systems like SRIKANDI
- Specific performance benchmarks under load testing
- Detailed security penetration testing results
- User acceptance testing criteria