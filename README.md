# SIMFONI - Sistem Informasi Manajemen File Organisasi & Arsip Nasional Indonesia

[![PHP Version](https://img.shields.io/badge/PHP-8.3%2B-blue.svg)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.0%2B-orange.svg)](https://mysql.com)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-purple.svg)](https://getbootstrap.com)
[![License](https://img.shields.io/badge/License-Proprietary-red.svg)](#license)
[![Version](https://img.shields.io/badge/Version-2.0.0-green.svg)](#changelog)

> **Sistem Informasi Manajemen File Organisasi & Arsip Nasional Indonesia**  
> Aplikasi web untuk manajemen kearsipan dan audit dokumen pada instansi pemerintah dengan sistem role-based authentication dan multi-organizational support.

## � Table of Contents

- [Overview](#-overview)
- [Features](#-features)
- [Screenshots](#-screenshots)
- [Quick Start](#-quick-start)
- [System Requirements](#-system-requirements)
- [Installation](#-installation)
- [Usage](#-usage)
- [Documentation](#-documentation)
- [Contributing](#-contributing)
- [License](#-license)
- [Support](#-support)

## 🎯 Overview

## 🎯 Overview

SIMFONI adalah solusi digital untuk modernisasi manajemen kearsipan di instansi pemerintah Indonesia. Aplikasi ini menyediakan sistem terintegrasi untuk pengelolaan dokumen, evaluasi mandiri, dan audit kearsipan dengan dukungan multi-organisasi dan role-based access control.

### 🏛️ Target Pengguna
- **Instansi Pemerintah** - Pemda, Kementerian, BUMN
- **Unit Kearsipan** - Penanggung jawab arsip di setiap OPD
- **Unit Pengolah** - Pengelola dokumen operasional
- **Auditor** - Tim audit kearsipan internal dan eksternal

### 🎯 Tujuan Aplikasi
- Meningkatkan kualitas pengelolaan arsip sesuai standar nasional
- Mempermudah proses evaluasi mandiri dan audit kearsipan
- Menyediakan data terpusat untuk pelaporan dan monitoring
- Mendukung digitalisasi proses kearsipan di instansi pemerintah

## ✨ Features

### 🔐 Authentication & Security
- **Role-Based Access Control (RBAC)** dengan hierarki role:
  - `ADMIN` - Super administrator dengan akses penuh
  - `AUDITOR` - Auditor dengan akses multi-OPD
  - `PJ_UK` - Penanggung Jawab Unit Kearsipan
  - `PJ_UP` - Penanggung Jawab Unit Pengolah
- **Multi-factor authentication** dengan session management
- **Security audit logging** untuk compliance tracking
- **CSRF protection** dan input validation

### 🏢 Multi-Organizational Management
- **Context switching** untuk user dengan akses multi-OPD
- **Data isolation** berdasarkan scope organisasi
- **Dynamic menu rendering** sesuai role dan context
- **Centralized user management** dengan distributed access

### 📊 Core Modules
| Module | Description | Target Users |
|--------|-------------|--------------|
| **Master Data** | Manajemen OPD, Unit, Users, Jadwal | Admin |
| **Evaluasi Mandiri** | Self-assessment untuk UK dan UP | PJ_UK, PJ_UP |
| **RHAS System** | Risalah Hasil Audit Sementara | Auditor, Admin |
| **Laporan & Dashboard** | Reporting dan analytics | All Users |
| **Bantuan & Dokumentasi** | User guides dan manuals | All Users |

### � Technical Features
- **Responsive Design** dengan Bootstrap 5.3
- **RESTful API** untuk integrasi sistem
- **File Upload Management** dengan validation
- **Export functionality** (PDF, Excel)
- **Real-time notifications** untuk workflow
- **Database optimization** untuk performa tinggi

## � Screenshots

### Dashboard Overview
![Dashboard](docs/screenshots/dashboard.png)
*Main dashboard showing system overview and quick stats*

### Role Management
![Role Management](docs/screenshots/role-management.png)
*User role assignment and multi-OPD context switching*

### RHAS Module
![RHAS Module](docs/screenshots/rhas-module.png)
*Audit form interface for document evaluation*

> **Note**: Screenshots akan ditambahkan setelah deployment ke production environment.

## � Quick Start

### Option 1: Docker (Recommended)
```bash
# Clone repository
git clone https://github.com/Syamsuddin/simfoni.git
cd simfoni

# Start with Docker
docker-compose up -d

# Access application
open http://localhost:8080
```

### Option 2: Manual Installation
```bash
# Clone repository
git clone https://github.com/Syamsuddin/simfoni.git
cd simfoni

# Run installation script
chmod +x install.sh
./install.sh

# Follow the interactive setup
```

### Default Login
```
Username: admin
Password: admin123
```

**⚠️ Important**: Change default password after first login!

> **Detailed Installation**: See [INSTALL.md](INSTALL.md) for complete installation guide.
## 💻 System Requirements

| Component | Minimum | Recommended |
|-----------|---------|-------------|
| **PHP** | 8.3+ | 8.3+ |
| **Database** | MySQL 8.0+ / MariaDB 10.6+ | MySQL 8.0+ |
| **Web Server** | Apache 2.4+ / Nginx 1.18+ | Nginx 1.20+ |
| **Memory** | 1GB RAM | 2GB+ RAM |
| **Storage** | 500MB | 2GB+ |
| **OS** | Linux/Windows/macOS | Ubuntu 22.04+ |

### Required PHP Extensions
```
✅ pdo_mysql    ✅ json        ✅ mbstring
✅ openssl      ✅ curl        ✅ session
✅ fileinfo     ✅ zip         ✅ filter
```

## 📦 Installation

For detailed installation instructions, please refer to:

📘 **[Complete Installation Guide](INSTALL.md)**
- Step-by-step manual installation
- Docker setup instructions
- Production deployment guide
- Troubleshooting common issues

📘 **[Contributing Guide](CONTRIBUTING.md)**
- Development environment setup
- Code standards and guidelines
- Testing procedures
- Pull request process

## 🎮 Usage

### 1. First Time Setup
1. **Access application**: `http://your-domain.com`
2. **Login** with default credentials
3. **Change password** in user profile
4. **Configure organization data** in Master Data
5. **Create users** and assign appropriate roles

### 2. User Role Workflow

#### Admin Workflow
```mermaid
graph LR
    A[Login as Admin] --> B[Manage OPD]
    B --> C[Create Users]
    C --> D[Assign Roles]
    D --> E[Monitor System]
```

#### Auditor Workflow
```mermaid
graph LR
    A[Login as Auditor] --> B[Select OPD Context]
    B --> C[Create RHAS]
    C --> D[Conduct Audit]
    D --> E[Generate Report]
```

#### PJ_UK/PJ_UP Workflow
```mermaid
graph LR
    A[Login as PJ] --> B[Complete Self Evaluation]
    B --> C[Upload Documents]
    C --> D[Submit for Review]
    D --> E[View Results]
```

### 3. Key Features Usage

| Feature | Access | Description |
|---------|--------|-------------|
| **Context Switching** | Top Navigation | Switch between different OPD contexts |
| **Dashboard** | Main Page | Overview of system metrics and notifications |
| **Master Data** | Admin Menu | Manage organizational structure and users |
| **Evaluasi Mandiri** | UK/UP Menu | Self-assessment forms and document upload |
| **RHAS** | Auditor Menu | Create and manage audit documents |
| **Reports** | All Roles | Generate various reports based on role access |

### 4. Common Tasks

#### Creating New User
1. Navigate to **Master > Master User**
2. Click **"Tambah User Baru"**
3. Fill required information
4. Assign role and OPD scope
5. Save and notify user

#### Conducting Audit (RHAS)
1. Login as **Auditor**
2. Select target **OPD** from context switcher
3. Navigate to **Auditor > RHAS**
4. Create **"RHAS Baru"**
5. Complete audit checklist
6. Generate and download report

## � Documentation

### 📖 User Documentation
- **[User Manual](docs/USER_MANUAL.md)** - Complete user guide for all roles
- **[Admin Guide](docs/ADMIN_GUIDE.md)** - System administration and configuration  
- **[API Documentation](docs/API.md)** - REST API endpoints and usage
- **[FAQ](docs/FAQ.md)** - Frequently asked questions and solutions

### 🛠️ Technical Documentation
- **[Installation Guide](INSTALL.md)** - Detailed installation instructions
- **[Contributing Guide](CONTRIBUTING.md)** - Development and contribution guidelines
- **[Database Schema](docs/DATABASE.md)** - Database structure and relationships
- **[Security Guide](docs/SECURITY.md)** - Security best practices and configuration

### 📊 Business Documentation
- **[Business Rules](docs/BUSINESS_RULES.md)** - Application business logic and rules
- **[Workflow Guide](docs/WORKFLOWS.md)** - Process flows for different user roles
- **[Integration Guide](docs/INTEGRATION.md)** - Third-party system integration

### � Development Resources
- **[Architecture Overview](docs/ARCHITECTURE.md)** - System architecture and design patterns
- **[Coding Standards](docs/CODING_STANDARDS.md)** - PHP coding standards and conventions
- **[Testing Guide](docs/TESTING.md)** - Testing procedures and guidelines## 🤝 Contributing

We welcome contributions from the community! Please read our [Contributing Guide](CONTRIBUTING.md) for detailed information on:

- **🚀 Getting Started** - Development environment setup
- **📝 Code Standards** - PSR-12 compliance and best practices  
- **🧪 Testing** - Unit testing and quality assurance
- **📋 Pull Requests** - Submission process and review guidelines
- **🐛 Bug Reports** - How to report issues effectively
- **💡 Feature Requests** - Proposing new features

### Quick Contributing Steps
1. **Fork** the repository
2. **Create** feature branch: `git checkout -b feature/amazing-feature`
3. **Commit** changes: `git commit -m 'Add amazing feature'`
4. **Push** to branch: `git push origin feature/amazing-feature`
5. **Open** a Pull Request

### Code of Conduct
This project follows a [Code of Conduct](CODE_OF_CONDUCT.md). Please read and follow it in all interactions.

## 📄 License

**Proprietary Software** - All rights reserved.

```
Copyright (c) 2025 Dinas Perpustakaan dan Kearsipan
Pemerintah Kabupaten Hulu Sungai Selatan (HSS)

This software is proprietary and confidential. Unauthorized copying, 
distribution, or use of this software is strictly prohibited.
```

For licensing inquiries, please contact: **legal@simfoni.go.id**

## 👥 Authors & Contributors

### 🏆 Core Team
- **[Syamsuddin](https://github.com/Syamsuddin)** - Project Lead & Original Developer
- **SIMFONI Development Team** - Authentication system and v2.0 enhancements

### 🤝 Contributing Organizations
- **Dinas Perpustakaan dan Kearsipan Pemkab HSS** - Primary sponsor and requirements
- **Open Source Community** - Bug reports, feature requests, and code contributions

### 🙏 Acknowledgments
- Indonesian National Archives (ANRI) for archival standards guidance
- Bootstrap team for responsive UI framework
- PHP community for security best practices

> **Want to contribute?** See our [Contributing Guide](CONTRIBUTING.md) to get started!

## 📞 Support

### 🔧 Technical Support
- **📧 Email**: [support@simfoni.go.id](mailto:support@simfoni.go.id)
- **🐛 Bug Reports**: [GitHub Issues](https://github.com/Syamsuddin/simfoni/issues)
- **💬 Discussions**: [GitHub Discussions](https://github.com/Syamsuddin/simfoni/discussions)
- **📖 Documentation**: [docs/](docs/) folder

### 🔒 Security Issues
- **🚨 Security Reports**: [security@simfoni.go.id](mailto:security@simfoni.go.id)
- **🔐 Vulnerability Disclosure**: Please follow responsible disclosure practices

### 💼 Business Inquiries  
- **📈 Partnership**: [partnership@simfoni.go.id](mailto:partnership@simfoni.go.id)  
- **🏢 Enterprise Support**: [enterprise@simfoni.go.id](mailto:enterprise@simfoni.go.id)
- **📞 Phone**: +62-XXX-XXXX-XXXX (Business hours: 08:00-17:00 WIB)

### 🕐 Response Times
| Type | Target Response Time |
|------|---------------------|
| 🚨 Critical Security Issues | 24 hours |
| 🐛 Bug Reports | 2-3 business days |
| 💡 Feature Requests | 1 week |
| 📋 General Questions | 3-5 business days |

## 🔄 Changelog

### 🚀 Version 2.0.0 (2025-08-04) - Major Release
#### ✨ New Features
- **Role-Based Authentication System** dengan 4 level hierarki
- **Multi-organizational context switching** untuk auditor
- **Dynamic menu rendering** berdasarkan user permissions
- **Enhanced security features** dengan audit logging
- **Responsive UI overhaul** menggunakan Bootstrap 5.3
- **RESTful API endpoints** untuk integrasi sistem

#### 🔧 Improvements  
- **Database schema optimization** untuk better performance
- **Session management enhancement** dengan timeout control
- **File upload security** dengan type validation
- **Error handling** dan logging yang komprehensif

#### 🐛 Bug Fixes
- Fixed session timeout issues pada multi-tab usage
- Resolved permission boundary checks untuk cross-OPD access
- Fixed file upload validation bypass vulnerability
- Corrected responsive layout issues pada mobile devices

#### 🔒 Security Updates
- Implemented **CSRF protection** untuk all forms
- Enhanced **input validation** dan sanitization  
- Added **failed login attempt tracking** dengan lockout
- Updated **password hashing** menggunakan PHP password_hash()

### 📈 Version 1.0.0 (2025-07-12) - Initial Release
#### ✨ Initial Features
- Basic SIMFONI application dengan core functionality
- Master data management untuk OPD dan users
- Simple authentication system
- Core archival modules untuk UK dan UP
- Basic reporting dan dashboard

---

## 🔮 Roadmap

### 📅 Version 2.1.0 (Q1 2025) - Planned
- [ ] **Mobile App** - React Native companion app
- [ ] **Advanced Analytics** - Data visualization dan insights
- [ ] **Workflow Engine** - Automated document approval flows
- [ ] **Integration APIs** - SIAP, e-Office, dan sistem pemerintah lainnya

### 📅 Version 2.2.0 (Q2 2025) - Planned  
- [ ] **AI-Powered Classification** - Automatic document categorization
- [ ] **Digital Signature** - Integration dengan sistem tanda tangan digital
- [ ] **Advanced Search** - Full-text search dengan Elasticsearch
- [ ] **Backup & Restore** - Automated backup dan disaster recovery

### 📅 Version 3.0.0 (Q3 2025) - Vision
- [ ] **Microservices Architecture** - Scalable distributed system
- [ ] **Cloud Native** - Kubernetes deployment support  
- [ ] **Multi-language Support** - Internationalization
- [ ] **Advanced Security** - Zero-trust architecture

---

## ⚠️ Important Notes

### 🔐 Security Recommendations
- **Always use HTTPS** in production environment
- **Change default passwords** immediately after installation
- **Regular security updates** - Monitor untuk security patches
- **Backup strategy** - Implement regular automated backups
- **Access monitoring** - Review audit logs regularly

### 🎯 Best Practices
- **User Training** - Ensure users understand their role permissions
- **Data Validation** - Always validate input data before processing
- **Performance Monitoring** - Monitor system performance and optimize as needed
- **Documentation** - Keep system documentation up to date

### 📊 System Limits
- **Max file upload**: 10MB per file (configurable)
- **Session timeout**: 2 hours (configurable)
- **Concurrent users**: 100+ (depends on server specs)
- **Database size**: Unlimited (with proper maintenance)

---

<div align="center">

**🏛️ SIMFONI v2.0.0**  
*Sistem Informasi Manajemen File Organisasi & Arsip Nasional Indonesia*

[![Made with ❤️ for Indonesian Government](https://img.shields.io/badge/Made%20with%20❤️%20for-Indonesian%20Government-red.svg)]()
[![Powered by PHP](https://img.shields.io/badge/Powered%20by-PHP%208.3-blue.svg)](https://php.net)
[![Bootstrap UI](https://img.shields.io/badge/UI-Bootstrap%205.3-purple.svg)](https://getbootstrap.com)

**Copyright © 2025 Dinas Perpustakaan dan Kearsipan, Pemkab HSS**

</div>
