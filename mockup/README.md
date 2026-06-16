# SIMFONI UI Mockup - Proposal 2: Modern Government

Mockup HTML untuk sistem SIMFONI menggunakan desain **Modern Government** (Flat Design + Professional Blue).

## 📁 File yang Tersedia

- `index.html` - Katalog/indeks semua mockup pages
- `login.html` - Halaman login dengan demo credentials
- `dashboard.html` - Dashboard utama dengan KPI, charts, dan aktivitas terkini
- `components-showcase.html` - Interactive component gallery dengan code examples
- `COMPONENTS.md` - Dokumentasi lengkap component library
- `README.md` - File ini

## 🎨 Spesifikasi Desain

### Color Palette
```css
--primary:      #2563EB  /* Blue-600 - biru pemerintah klasik */
--secondary:    #3B82F6  /* Blue-500 */
--accent:       #059669  /* Emerald-600 - hijau sukses */
--bg-main:      #F8FAFC  /* Slate-50 */
--text-primary: #0F172A  /* Slate-900 */
--border:       #E4ECFC  /* Blue-tinted border */
```

### Typography
- **Font Family:** Fira Sans (Google Fonts)
- **Heading:** 500-700 weight
- **Body:** 400-500 weight

### Framework
- **Bootstrap:** 5.3.0
- **Icons:** Bootstrap Icons 1.11.0
- **Charts:** Chart.js 4.4.0

## 🚀 Cara Menggunakan

### 1. Buka File Langsung di Browser

File HTML sudah standalone dan bisa dibuka langsung:

```bash
# Di macOS
open mockup/dashboard.html

# Di Linux
xdg-open mockup/dashboard.html

# Di Windows
start mockup/dashboard.html
```

### 2. Jalankan dengan Local Server (Recommended)

Untuk menghindari CORS issues dan testing yang lebih baik:

**Dengan Python:**
```bash
cd mockup
python3 -m http.server 8000
# Buka http://localhost:8000/dashboard.html
```

**Dengan PHP:**
```bash
cd mockup
php -S localhost:8000
# Buka http://localhost:8000/dashboard.html
```

**Dengan npx (Node.js):**
```bash
cd mockup
npx serve
# Buka URL yang ditampilkan
```

## 📊 Fitur yang Sudah Diimplementasi

### ✅ Dashboard Overview
- [x] Top navigation horizontal dengan menu role-based
- [x] Dropdown notifikasi (3 notif dummy)
- [x] User profile dropdown
- [x] Breadcrumb navigation
- [x] 4 KPI cards dengan gradient icons
- [x] Bar chart progres evaluasi bulanan (Chart.js)
- [x] Status list per tahap evaluasi
- [x] Doughnut chart status (pie chart)
- [x] Table aktivitas terkini dengan 5 entries
- [x] Footer copyright

### 🎯 Interaktivitas
- [x] Responsive design (mobile-first)
- [x] Hover effects pada cards dan table rows
- [x] Dropdown menus (Bootstrap JS)
- [x] Animated charts (Chart.js)
- [x] Button groups untuk filter

## 📱 Responsive Breakpoints

- **Mobile:** < 768px (1 column KPI cards, collapsed nav)
- **Tablet:** 768px - 1023px (2 column KPI cards)
- **Desktop:** ≥ 1024px (4 column KPI cards, full layout)

## 🔄 Customization Points

### Ubah Warna Utama
Edit di bagian `:root` CSS variables:
```css
:root {
    --primary: #2563EB;  /* Ganti dengan warna pilihan */
}
```

### Ubah Data Chart
Edit di script section (line ~700+):
```javascript
const progressChart = new Chart(progressCtx, {
    data: {
        labels: ['Jan', 'Feb', ...],
        datasets: [{
            data: [2, 4, 6, ...],  /* Ubah angka di sini */
        }]
    }
});
```

### Tambah Menu Items
Edit di navbar section:
```html
<li class="nav-item">
    <a class="nav-link" href="#">
        <i class="bi bi-icon-name me-1"></i>Menu Baru
    </a>
</li>
```

## 🎨 Icon Library

Menggunakan Bootstrap Icons. Lihat semua icon di: https://icons.getbootstrap.com/

Contoh penggunaan:
```html
<i class="bi bi-house-door"></i>      <!-- Home icon -->
<i class="bi bi-building"></i>         <!-- Building icon -->
<i class="bi bi-clipboard-check"></i>  <!-- Clipboard icon -->
```

## 📝 Role-Based Menu (untuk Implementasi)

Menu yang ditampilkan sesuai role user:

### Super Admin
- ✓ Dashboard
- ✓ Data OPD
- ✓ Evaluasi
- ✓ Instrumen ASKI
- ✓ Laporan
- ✓ Pengaturan (Manajemen User, Periode, Konfigurasi)

### Auditor
- ✓ Dashboard
- ✓ Data OPD
- ✓ Evaluasi (review & catatan)
- ✓ Laporan
- - Pengaturan (terbatas)

### Operator OPD
- ✓ Dashboard (terbatas, hanya data OPD sendiri)
- ✓ Evaluasi (isi & upload bukti)
- ✓ Laporan (hanya OPD sendiri)

### Viewer/Pimpinan
- ✓ Dashboard (read-only)
- ✓ Laporan (semua)

## 🔜 Next Steps untuk Development

1. **Integrasi dengan Laravel Backend**
   - Convert static HTML ke Blade templates
   - Implementasi authentication & authorization
   - Dynamic data dari database

2. **Halaman Tambahan**
   - Login page
   - Data OPD (CRUD)
   - Form evaluasi
   - Upload bukti dukung
   - Laporan/cetak RHAS

3. **Advanced Features**
   - Real-time notifications (WebSocket/Pusher)
   - Export PDF/Excel
   - Advanced filtering & search
   - Role-based access control (RBAC)

4. **Optimization**
   - Minify CSS/JS
   - Image optimization
   - Lazy loading
   - Service Worker (PWA)

## 📚 Resources

### Dokumentasi Internal
- **Component Library:** `COMPONENTS.md` - Dokumentasi lengkap semua komponen
- **Component Showcase:** `components-showcase.html` - Interactive demo dengan code examples

### External Resources
- **Bootstrap Docs:** https://getbootstrap.com/docs/5.3/
- **Bootstrap Icons:** https://icons.getbootstrap.com/
- **Chart.js Docs:** https://www.chartjs.org/docs/
- **Fira Sans Font:** https://fonts.google.com/specimen/Fira+Sans
- **UI Avatars API:** https://ui-avatars.com/

## 🤝 Feedback & Iteration

Mockup ini adalah prototype visual. Untuk penyesuaian:

1. **Warna:** Edit CSS variables di `:root`
2. **Layout:** Adjust Bootstrap grid classes (`col-md-*`, `col-lg-*`)
3. **Typography:** Change font weights & sizes
4. **Components:** Add/remove Bootstrap components sesuai kebutuhan

---

**Created with:** Bootstrap 5.3 + Chart.js + Modern Government Design System  
**Date:** Juni 2026  
**Version:** 1.0.0
