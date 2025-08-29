# Contributing to SIMFONI

Terima kasih atas minat Anda untuk berkontribusi pada SIMFONI! Berikut adalah panduan untuk membantu Anda memulai.

## � Code of Conduct

Proyek ini mengikuti standar perilaku yang profesional dan inklusif. Dengan berpartisipasi, Anda diharapkan untuk:
- Menggunakan bahasa yang ramah dan inklusif
- Menghormati pandangan dan pengalaman yang berbeda
- Menerima kritik konstruktif dengan baik
- Fokus pada apa yang terbaik untuk komunitas
- Menunjukkan empati terhadap anggota komunitas lain

Pelanggaran dapat dilaporkan ke tim maintainer melalui email.

## �🚀 Getting Started

### Prerequisites
- PHP 8.3+
- MySQL 8.0+
- Git
- Composer (optional)

### Development Setup
```bash
# Fork repository di GitHub
# Clone fork Anda
git clone https://github.com/YOUR_USERNAME/simfoni.git
cd simfoni

# Setup database
mysql -u root -p -e "CREATE DATABASE simfoni_dev;"
mysql -u root -p simfoni_dev < db/simfoni.sql
mysql -u root -p simfoni_dev < db/auth_schema.sql

# Copy dan edit config
cp lib/config.example.php lib/config.php
# Edit sesuai dengan setup development Anda

# Setup environment variables (jika menggunakan .env)
cp .env.example .env
# Edit .env dengan konfigurasi lokal Anda

# Setup permissions
chmod 755 uploads/ logs/

# Install dependencies (jika menggunakan Composer)
composer install

# Verify setup
php -S localhost:8000 -t .
# Akses http://localhost:8000 untuk testing
```

### Environment Variables
Buat file `.env` berdasarkan `.env.example` dan sesuaikan dengan environment lokal:
```env
DB_HOST=localhost
DB_NAME=simfoni_dev
DB_USER=root
DB_PASS=your_password
APP_ENV=development
LOG_LEVEL=debug
```

## 📋 How to Contribute

### 1. Issues
- Laporkan bugs via GitHub Issues
- Gunakan template yang tersedia (lihat `.github/ISSUE_TEMPLATE/`)
- Sertakan informasi berikut:
  - Versi PHP dan MySQL yang digunakan
  - Browser dan versi (untuk UI issues)
  - Steps to reproduce
  - Expected vs actual behavior
  - Screenshots jika memungkinkan
- Tag dengan label yang sesuai

#### Bug Report Template
```markdown
**Describe the bug**
A clear and concise description of what the bug is.

**To Reproduce**
Steps to reproduce the behavior:
1. Go to '...'
2. Click on '....'
3. Scroll down to '....'
4. See error

**Expected behavior**
A clear and concise description of what you expected to happen.

**Environment:**
- PHP Version: [e.g. 8.3.0]
- MySQL Version: [e.g. 8.0.35]
- Browser: [e.g. Chrome 120.0]
- User Role: [e.g. Admin, Auditor, UK, UP]

**Additional context**
Add any other context about the problem here.
```

### 2. Feature Requests
- Gunakan GitHub Discussions untuk ide baru
- Jelaskan use case dan manfaatnya
- Diskusikan implementasi sebelum coding

### 3. Pull Requests
- Fork repository dan buat branch baru
- Pastikan code mengikuti coding standards
- Tulis commit messages yang jelas
- Update dokumentasi jika diperlukan
- Tambahkan tests untuk fitur baru

## 🔧 Development Guidelines

### Coding Standards
- Follow PSR-12
- Use meaningful variable names
- Add PHPDoc comments
- Validate all inputs
- Use prepared statements

### Database Changes
- Buat migration files terpisah
- Update schema documentation
- Test dengan data sample
- Backward compatibility jika memungkinkan

### Security
- Never commit passwords atau API keys
- Use environment variables untuk sensitive data
- Validate dan sanitize semua inputs
- Follow OWASP guidelines

## 🧪 Testing

### Automated Testing
```bash
# Run PHP syntax check
find . -name "*.php" -not -path "./vendor/*" -exec php -l {} \;

# Run PHPUnit tests (jika tersedia)
./vendor/bin/phpunit tests/

# Run PHP CodeSniffer untuk style check
./vendor/bin/phpcs --standard=PSR12 --exclude=Generic.Files.LineLength lib/ page/

# Security scan dengan PHP Security Checker
composer audit
```

### Manual Testing
- Test semua role scenarios (Admin, Auditor, UK, UP)
- Verify permission boundaries untuk setiap role
- Check responsive design di berbagai device
- Test error conditions dan edge cases
- Verify data validation dan sanitization
- Test file upload functionality
- Check audit trail dan logging

### Testing Checklist
- [ ] Login/logout functionality
- [ ] Role-based access control
- [ ] CRUD operations untuk setiap modul
- [ ] File upload dan download
- [ ] Report generation
- [ ] Data export/import
- [ ] Error handling
- [ ] Mobile responsiveness
- [ ] Cross-browser compatibility

### Code Quality
```bash
# PHP Syntax check
find . -name "*.php" -not -path "./vendor/*" -exec php -l {} \;

# Code style check
./vendor/bin/phpcs --standard=PSR12 lib/ page/

# Static analysis (jika menggunakan PHPStan)
./vendor/bin/phpstan analyse lib/ page/

# Security scan
composer audit

# Check for unused dependencies
composer unused

# Measure test coverage (jika ada PHPUnit)
./vendor/bin/phpunit --coverage-html coverage/
```

### Performance Testing
- Monitor query performance dengan MySQL slow query log
- Test dengan data volume besar
- Check memory usage untuk file uploads
- Verify response time untuk reports generation

## 📝 Commit Guidelines

### Format
```
<type>(<scope>): <subject>

<body>

<footer>
```

### Types
- `feat`: New feature
- `fix`: Bug fix
- `docs`: Documentation
- `style`: Formatting
- `refactor`: Code restructuring
- `test`: Testing
- `chore`: Maintenance

### Examples
```bash
feat(auth): add multi-factor authentication support

- Implement TOTP support with Google Authenticator
- Add backup codes for account recovery
- Update user settings page with MFA options

Closes #123
```

## 🚀 Release Process

### Versioning
Proyek ini mengikuti [Semantic Versioning](https://semver.org/):
- `MAJOR.MINOR.PATCH` (e.g., 2.1.0)
- **MAJOR**: Breaking changes
- **MINOR**: New features (backward compatible)
- **PATCH**: Bug fixes (backward compatible)

### Release Workflow
1. Create release branch dari `main`
2. Update `CHANGELOG.md` dengan perubahan terbaru
3. Bump version di file-file yang relevan
4. Test release candidate secara menyeluruh
5. Create pull request ke `main`
6. After merge, create GitHub release dengan tag
7. Deploy ke production environment

### Changelog Format
```markdown
## [2.1.0] - 2025-01-15

### Added
- Multi-factor authentication support
- Export data to Excel functionality
- Audit trail untuk semua CRUD operations

### Changed
- Improved responsive design untuk mobile devices
- Updated user interface dengan Bootstrap 5

### Fixed
- Fixed permission check untuk laporan RHAS
- Resolved file upload size limitation issue

### Security
- Enhanced input validation dan sanitization
- Updated dependencies dengan security patches
```

## 📚 Documentation

### API Documentation
Jika menambah atau mengubah API endpoints:
- Update dokumentasi di `docs/API.md`
- Sertakan contoh request/response
- Dokumentasikan error codes dan messages
- Update Postman collection jika ada

### Database Schema
Untuk perubahan database:
- Update ER diagram di `docs/database/`
- Dokumentasikan perubahan di `CHANGELOG.md`
- Buat migration script yang reversible
- Update seed data jika diperlukan
## 🏷️ Branch Naming
- `feature/description` - New features
- `bugfix/description` - Bug fixes
- `hotfix/description` - Critical fixes
- `docs/description` - Documentation updates
- `refactor/description` - Code refactoring
- `test/description` - Adding tests
- `chore/description` - Maintenance tasks

### Examples
```bash
feature/multi-factor-authentication
bugfix/rhas-permission-check
hotfix/critical-sql-injection
docs/api-documentation-update
refactor/auth-system-cleanup
```

## 📊 Pull Request Process

1. **Create Issue** (jika belum ada)
2. **Fork & Branch** dari main branch
3. **Develop & Test** fitur Anda
4. **Update Documentation** jika diperlukan
5. **Submit PR** dengan deskripsi yang jelas
6. **Address Review** feedback
7. **Merge** setelah approved

### PR Template
```markdown
## Description
Brief description of changes made

## Related Issue
Fixes #(issue number)
Closes #(issue number)
Related to #(issue number)

## Type of Change
- [ ] Bug fix (non-breaking change which fixes an issue)
- [ ] New feature (non-breaking change which adds functionality)
- [ ] Breaking change (fix or feature that would cause existing functionality to not work as expected)
- [ ] Documentation update
- [ ] Performance improvement
- [ ] Code refactoring

## How Has This Been Tested?
- [ ] Unit tests
- [ ] Integration tests
- [ ] Manual testing
- [ ] Cross-browser testing
- [ ] Mobile device testing

## Testing Details
Describe the tests that you ran to verify your changes:
- Test environment: [e.g., PHP 8.3, MySQL 8.0]
- Browser tested: [e.g., Chrome, Firefox, Safari]
- User roles tested: [e.g., Admin, Auditor, UK, UP]

## Checklist
- [ ] My code follows the style guidelines of this project
- [ ] I have performed a self-review of my own code
- [ ] I have commented my code, particularly in hard-to-understand areas
- [ ] I have made corresponding changes to the documentation
- [ ] My changes generate no new warnings
- [ ] I have added tests that prove my fix is effective or that my feature works
- [ ] New and existing unit tests pass locally with my changes
- [ ] Any dependent changes have been merged and published
- [ ] I have checked my code and corrected any misspellings
- [ ] No sensitive data (passwords, API keys) exposed
- [ ] Database changes are backward compatible or migration provided

## Screenshots (if applicable)
Add screenshots to help explain your changes

## Additional Notes
Add any other context about the PR here
```

## 🚫 What NOT to Contribute

- Code yang melanggar license terms
- Backdoors atau malicious code
- Unoptimized queries yang bisa cause performance issues
- Features tanpa proper authentication checks
- Code dengan hardcoded credentials
- Breaking changes tanpa backward compatibility plan

## 🆘 Getting Help

- **GitHub Discussions** - General questions dan diskusi komunitas
- **GitHub Issues** - Bug reports dan feature requests
- **Documentation** - Check `/docs` folder untuk dokumentasi lengkap
- **Wiki** - GitHub Wiki untuk panduan setup dan troubleshooting
- **Email** - security@simfoni.go.id khusus untuk security issues
- **Stack Overflow** - Tag dengan `simfoni` untuk pertanyaan teknis

### Response Time
- **Bug reports**: 2-3 hari kerja
- **Feature requests**: 1 minggu
- **Security issues**: 24 jam
- **General questions**: 3-5 hari kerja

### Before Asking for Help
1. Search existing issues dan discussions
2. Check documentation di `/docs`
3. Review error logs di `/logs`
4. Try debugging dengan PHP error reporting enabled
5. Provide complete information (environment, steps, error messages)

## 🏆 Recognition

Contributors akan diakui dalam:
- `CHANGELOG.md` untuk setiap release
- `README.md` contributors section
- GitHub contributors graph
- Annual contributor spotlight di README
- Special mentions untuk significant contributions

### Contributor Levels
- **🌟 Core Contributor**: 10+ merged PRs
- **🚀 Active Contributor**: 5+ merged PRs
- **💡 Feature Contributor**: Major feature implementation
- **🐛 Bug Hunter**: 5+ bug fixes
- **📝 Documentation Hero**: Significant documentation improvements

## 🔒 Security

### Reporting Security Issues
**JANGAN** laporkan security vulnerabilities melalui public GitHub issues.

Kirim email ke: **security@simfoni.go.id** dengan informasi:
- Deskripsi vulnerability
- Steps to reproduce
- Potential impact
- Suggested fix (jika ada)

### Security Response
1. **Acknowledgment**: Dalam 24 jam
2. **Initial Assessment**: 2-3 hari kerja
3. **Fix Development**: Bergantung pada severity
4. **Disclosure**: Setelah fix tersedia

### Security Best Practices
- Gunakan HTTPS untuk semua communications
- Validate dan sanitize semua inputs
- Use prepared statements untuk database queries
- Implement proper session management
- Regular security audits dan penetration testing

## 📄 License Agreement

Dengan berkontribusi, Anda setuju bahwa kontribusi Anda akan dilicensed under the same license sebagai project ini.

---

**Terima kasih atas kontribusi Anda untuk membuat SIMFONI lebih baik!** 🙏
