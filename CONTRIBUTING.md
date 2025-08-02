# Contributing to SIMFONI

Terima kasih atas minat Anda untuk berkontribusi pada SIMFONI! Berikut adalah panduan untuk membantu Anda memulai.

## 🚀 Getting Started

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

# Setup permissions
chmod 755 uploads/ logs/
```

## 📋 How to Contribute

### 1. Issues
- Laporkan bugs via GitHub Issues
- Gunakan template yang tersedia
- Sertakan screenshots jika memungkinkan
- Tag dengan label yang sesuai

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

### Manual Testing
- Test semua role scenarios
- Verify permission boundaries
- Check responsive design
- Test error conditions

### Code Quality
```bash
# PHP Syntax check
find . -name "*.php" -exec php -l {} \;

# Security scan (jika ada tools tersedia)
# Run dengan OWASP ZAP atau similar tools
```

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

## 🏷️ Branch Naming
- `feature/description` - New features
- `bugfix/description` - Bug fixes
- `hotfix/description` - Critical fixes
- `docs/description` - Documentation updates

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
Brief description of changes

## Type of Change
- [ ] Bug fix
- [ ] New feature
- [ ] Breaking change
- [ ] Documentation update

## Testing
- [ ] Unit tests pass
- [ ] Manual testing completed
- [ ] All roles tested

## Checklist
- [ ] Code follows style guidelines
- [ ] Self-review completed
- [ ] Documentation updated
- [ ] No sensitive data exposed
```

## 🚫 What NOT to Contribute

- Code yang melanggar license terms
- Backdoors atau malicious code
- Unoptimized queries yang bisa cause performance issues
- Features tanpa proper authentication checks
- Code dengan hardcoded credentials
- Breaking changes tanpa backward compatibility plan

## 🆘 Getting Help

- **GitHub Discussions** - General questions
- **GitHub Issues** - Bug reports
- **Email** - security@simfoni.go.id untuk security issues
- **Documentation** - Check `/docs` folder

## 🏆 Recognition

Contributors akan diakui dalam:
- CHANGELOG.md untuk setiap release
- README.md contributors section
- GitHub contributors graph

## 📄 License Agreement

Dengan berkontribusi, Anda setuju bahwa kontribusi Anda akan dilicensed under the same license sebagai project ini.

---

**Terima kasih atas kontribusi Anda untuk membuat SIMFONI lebih baik!** 🙏
