#!/bin/bash

# SIMFONI GitHub Push Script
# Script otomatis untuk push SIMFONI ke GitHub

echo "🚀 SIMFONI GitHub Push Script"
echo "=============================="
echo ""

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

print_success() {
    echo -e "${GREEN}[SUCCESS]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Check if we're in the right directory
if [ ! -f "lib/role_auth.php" ]; then
    print_error "Script harus dijalankan dari root directory SIMFONI"
    exit 1
fi

print_status "Checking Git repository status..."

# Check if Git is initialized
if [ ! -d ".git" ]; then
    print_error "Git repository belum diinisialisasi"
    exit 1
fi

# Check Git status
git_status=$(git status --porcelain)
if [ -n "$git_status" ]; then
    print_warning "Ada perubahan yang belum di-commit:"
    git status --short
    echo ""
    read -p "Commit semua perubahan sekarang? (y/n): " commit_changes
    if [ "$commit_changes" = "y" ] || [ "$commit_changes" = "Y" ]; then
        git add .
        git commit -m "🔄 Update files before GitHub push"
        print_success "Perubahan telah di-commit"
    fi
fi

# Check if remote origin exists
if git remote get-url origin >/dev/null 2>&1; then
    print_warning "Remote 'origin' sudah ada:"
    git remote -v
    echo ""
    read -p "Hapus remote yang ada dan tambah yang baru? (y/n): " replace_remote
    if [ "$replace_remote" = "y" ] || [ "$replace_remote" = "Y" ]; then
        git remote remove origin
        print_success "Remote lama telah dihapus"
    else
        echo ""
        print_status "Melanjutkan dengan remote yang ada..."
        echo ""
        print_status "Pushing ke GitHub..."
        if git push -u origin main; then
            print_success "✅ Push ke GitHub berhasil!"
            echo ""
            print_success "🎉 Repository SIMFONI telah berhasil di-push ke GitHub!"
            echo ""
            print_status "Langkah selanjutnya:"
            echo "1. Buka repository di GitHub untuk memverifikasi"
            echo "2. Setup branch protection rules (opsional)"
            echo "3. Invite collaborators jika diperlukan"
            echo "4. Setup GitHub Pages jika ingin dokumentasi online"
        else
            print_error "❌ Push ke GitHub gagal!"
            echo ""
            print_status "Kemungkinan penyebab:"
            echo "- Kredensial GitHub tidak valid"
            echo "- Repository tidak memiliki akses push"
            echo "- Network connection issues"
            echo ""
            print_status "Solusi:"
            echo "1. Pastikan GitHub credentials sudah benar"
            echo "2. Coba: git push -u origin main --force (hati-hati!)"
            echo "3. Atau hapus dan buat ulang repository di GitHub"
        fi
        exit 0
    fi
fi

# Get GitHub repository URL
echo ""
print_status "Setup GitHub Repository"
echo "----------------------"
echo ""
echo "Silakan buat repository baru di GitHub terlebih dahulu:"
echo "1. Buka https://github.com"
echo "2. Login ke akun Anda"
echo "3. Klik 'New Repository'"
echo "4. Nama: simfoni (atau sesuai keinginan)"
echo "5. JANGAN centang 'Initialize with README'"
echo "6. Klik 'Create Repository'"
echo ""

read -p "Masukkan URL repository GitHub (contoh: https://github.com/username/simfoni.git): " github_url

if [ -z "$github_url" ]; then
    print_error "URL repository tidak boleh kosong"
    exit 1
fi

# Validate URL format
if [[ ! "$github_url" =~ ^https://github\.com/.+/.+\.git$ ]] && [[ ! "$github_url" =~ ^git@github\.com:.+/.+\.git$ ]]; then
    print_warning "Format URL mungkin tidak valid. Lanjutkan anyway? (y/n)"
    read -p "" continue_anyway
    if [ "$continue_anyway" != "y" ] && [ "$continue_anyway" != "Y" ]; then
        print_error "Setup dibatalkan"
        exit 1
    fi
fi

# Add remote origin
print_status "Menambahkan remote origin..."
if git remote add origin "$github_url"; then
    print_success "Remote origin berhasil ditambahkan"
else
    print_error "Gagal menambahkan remote origin"
    exit 1
fi

# Set main branch
print_status "Setting branch utama ke 'main'..."
git branch -M main

# Push to GitHub
print_status "Pushing ke GitHub..."
echo ""
print_warning "Anda mungkin akan diminta memasukkan credentials GitHub"
echo ""

if git push -u origin main; then
    print_success "✅ Push ke GitHub berhasil!"
    echo ""
    print_success "🎉 Repository SIMFONI telah berhasil di-push ke GitHub!"
    echo ""
    
    # Extract repository info
    repo_url=${github_url%.git}
    
    print_status "📋 Informasi Repository:"
    echo "Repository URL: $repo_url"
    echo "Branch utama: main"
    echo "Total commits: $(git rev-list --count HEAD)"
    echo "Total files: $(find . -name '.git' -prune -o -type f -print | wc -l | xargs)"
    echo ""
    
    print_status "🔗 Link penting:"
    echo "- Repository: $repo_url"
    echo "- Issues: $repo_url/issues"
    echo "- Pull Requests: $repo_url/pulls"
    echo "- Settings: $repo_url/settings"
    echo ""
    
    print_status "📚 Langkah selanjutnya:"
    echo "1. Buka repository di GitHub untuk memverifikasi"
    echo "2. Update repository description dan topics"
    echo "3. Setup branch protection rules (recommended)"
    echo "4. Invite collaborators jika diperlukan"
    echo "5. Setup GitHub Actions untuk CI/CD (opsional)"
    echo "6. Enable GitHub Pages untuk dokumentasi (opsional)"
    echo ""
    
    print_success "🚀 SIMFONI v2.0 siap untuk dikembangkan dan di-deploy!"
    
else
    print_error "❌ Push ke GitHub gagal!"
    echo ""
    print_status "🔍 Troubleshooting:"
    echo ""
    echo "1. Credential Issues:"
    echo "   - Pastikan GitHub username/password benar"
    echo "   - Atau setup SSH key jika menggunakan SSH URL"
    echo "   - Untuk HTTPS, mungkin perlu Personal Access Token"
    echo ""
    echo "2. Repository Issues:"
    echo "   - Pastikan repository sudah dibuat di GitHub"
    echo "   - Pastikan URL repository benar"
    echo "   - Pastikan memiliki akses push ke repository"
    echo ""
    echo "3. Network Issues:"
    echo "   - Check koneksi internet"
    echo "   - Coba lagi beberapa saat"
    echo ""
    
    print_status "💡 Manual Commands (jika script gagal):"
    echo "git remote add origin $github_url"
    echo "git branch -M main"
    echo "git push -u origin main"
    echo ""
    
    print_status "🔄 Atau coba force push (hati-hati!):"
    echo "git push -u origin main --force"
    
    exit 1
fi
