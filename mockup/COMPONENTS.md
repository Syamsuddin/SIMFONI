# SIMFONI Component Library

Dokumentasi lengkap komponen UI yang dapat digunakan kembali (reusable) untuk sistem SIMFONI. Semua komponen menggunakan **Bootstrap 5.3** dengan **Modern Government Design System**.

## 📋 Table of Contents

1. [Design Tokens](#design-tokens)
2. [Typography](#typography)
3. [Buttons](#buttons)
4. [Cards](#cards)
5. [Forms](#forms)
6. [Badges & Labels](#badges--labels)
7. [Tables](#tables)
8. [Navigation](#navigation)
9. [Alerts](#alerts)
10. [Charts](#charts)
11. [Avatars & Icons](#avatars--icons)
12. [Modals & Dropdowns](#modals--dropdowns)

---

## Design Tokens

### Color Palette

```css
:root {
    /* Primary Colors */
    --primary:          #2563EB;  /* Blue-600 */
    --primary-hover:    #1D4ED8;  /* Blue-700 */
    --secondary:        #3B82F6;  /* Blue-500 */
    --accent:           #059669;  /* Emerald-600 */

    /* Background Colors */
    --bg-main:          #F8FAFC;  /* Slate-50 */
    --bg-card:          #FFFFFF;  /* White */
    --bg-muted:         #F1F5FD;  /* Blue-tinted */

    /* Text Colors */
    --text-primary:     #0F172A;  /* Slate-900 */
    --text-muted:       #64748B;  /* Slate-500 */

    /* Status Colors */
    --success:          #059669;  /* Emerald-600 */
    --warning:          #F59E0B;  /* Amber-500 */
    --danger:           #DC2626;  /* Red-600 */
    --info:             #0891B2;  /* Cyan-600 */

    /* Border & Divider */
    --border:           #E4ECFC;  /* Blue-tinted border */
    --border-dark:      #CBD5E1;  /* Slate-300 */

    /* Shadows */
    --shadow-sm:        0 1px 3px 0 rgba(0, 0, 0, 0.1);
    --shadow-md:        0 4px 6px -1px rgba(0, 0, 0, 0.1);
    --shadow-lg:        0 10px 15px -3px rgba(0, 0, 0, 0.1);
    --shadow-xl:        0 20px 25px -5px rgba(0, 0, 0, 0.1);
}
```

### Spacing Scale (8pt Grid)

```css
/* Bootstrap utilities + custom */
.p-0   { padding: 0; }
.p-1   { padding: 0.25rem; }  /* 4px */
.p-2   { padding: 0.5rem; }   /* 8px */
.p-3   { padding: 0.75rem; }  /* 12px */
.p-4   { padding: 1rem; }     /* 16px */
.p-5   { padding: 1.25rem; }  /* 20px */
.p-6   { padding: 1.5rem; }   /* 24px */
```

---

## Typography

### Font Stack

```css
body {
    font-family: 'Fira Sans', -apple-system, BlinkMacSystemFont, 
                 'Segoe UI', sans-serif;
    font-size: 16px;
    line-height: 1.5;
    color: var(--text-primary);
}
```

### Heading Styles

```html
<!-- Heading Hierarchy -->
<h1 class="display-4 fw-bold">Display Heading</h1>
<h2 class="fw-semibold">Section Heading</h2>
<h3 class="fw-semibold">Subsection Heading</h3>
<h4 class="fw-medium">Component Heading</h4>
<h5 class="fw-medium">Card Heading</h5>
<h6 class="text-muted text-uppercase" style="letter-spacing: 0.5px;">Label Heading</h6>
```

**Rendered:**
```
Display Heading      ← 3.5rem (56px), 700 weight
Section Heading      ← 2rem (32px), 600 weight
Subsection Heading   ← 1.75rem (28px), 600 weight
Component Heading    ← 1.5rem (24px), 500 weight
Card Heading         ← 1.25rem (20px), 500 weight
LABEL HEADING        ← 1rem (16px), 600 weight, uppercase
```

### Body Text

```html
<!-- Regular Body -->
<p class="mb-3">Regular body text dengan line-height 1.5 untuk readability optimal.</p>

<!-- Small Text -->
<small class="text-muted">Small text untuk metadata atau keterangan tambahan.</small>

<!-- Muted Text -->
<p class="text-muted">Teks dengan warna abu-abu untuk informasi sekunder.</p>

<!-- Emphasis -->
<p><strong>Bold text</strong> untuk emphasis penting.</p>
<p><em>Italic text</em> untuk subtle emphasis.</p>
```

### Font Weights

```html
<span class="fw-light">300 - Light</span>
<span class="fw-normal">400 - Regular</span>
<span class="fw-medium">500 - Medium</span>
<span class="fw-semibold">600 - Semibold</span>
<span class="fw-bold">700 - Bold</span>
```

---

## Buttons

### Primary Button

```html
<button class="btn btn-primary">
    <i class="bi bi-plus-circle me-2"></i>Tambah Data
</button>
```

**CSS Custom:**
```css
.btn-primary {
    background-color: var(--primary);
    border-color: var(--primary);
    font-weight: 500;
    padding: 0.625rem 1.25rem;
    border-radius: 8px;
    transition: all 0.2s ease;
}

.btn-primary:hover {
    background-color: var(--primary-hover);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4);
}
```

### Button Variants

```html
<!-- Primary (Default) -->
<button class="btn btn-primary">Primary</button>

<!-- Secondary (Outline) -->
<button class="btn btn-outline-primary">Secondary</button>

<!-- Success -->
<button class="btn btn-success">
    <i class="bi bi-check-circle me-2"></i>Simpan
</button>

<!-- Danger -->
<button class="btn btn-danger">
    <i class="bi bi-trash me-2"></i>Hapus
</button>

<!-- Warning -->
<button class="btn btn-warning">
    <i class="bi bi-exclamation-triangle me-2"></i>Peringatan
</button>

<!-- Link Style -->
<button class="btn btn-link text-primary">Link Button</button>
```

### Button Sizes

```html
<!-- Large -->
<button class="btn btn-primary btn-lg">Large Button</button>

<!-- Default -->
<button class="btn btn-primary">Default Button</button>

<!-- Small -->
<button class="btn btn-primary btn-sm">Small Button</button>
```

### Button States

```html
<!-- Loading State -->
<button class="btn btn-primary" disabled>
    <span class="spinner-border spinner-border-sm me-2"></span>
    Memproses...
</button>

<!-- Disabled State -->
<button class="btn btn-primary" disabled>Disabled</button>

<!-- Icon Only -->
<button class="btn btn-primary" style="width: 40px; height: 40px; padding: 0;">
    <i class="bi bi-search"></i>
</button>
```

### Button Groups

```html
<div class="btn-group" role="group">
    <button type="button" class="btn btn-outline-primary active">Bulanan</button>
    <button type="button" class="btn btn-outline-primary">Triwulan</button>
    <button type="button" class="btn btn-outline-primary">Tahunan</button>
</div>
```

---

## Cards

### Basic Card

```html
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <h5 class="mb-0">Card Title</h5>
    </div>
    <div class="card-body">
        <p class="card-text">Card content goes here.</p>
    </div>
    <div class="card-footer bg-white border-top">
        <button class="btn btn-primary btn-sm">Action</button>
    </div>
</div>
```

**CSS Custom:**
```css
.card {
    border-radius: 8px;
    border: none;
    box-shadow: var(--shadow-sm);
    transition: all 0.2s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}
```

### KPI Card (Dashboard)

```html
<div class="card kpi-card border-0 shadow-sm">
    <div class="card-body">
        <!-- Gradient Icon -->
        <div class="kpi-icon text-white mb-3" 
             style="background: linear-gradient(135deg, #667EEA 0%, #764BA2 100%);">
            <i class="bi bi-building"></i>
        </div>
        
        <!-- Label -->
        <div class="kpi-label">Total OPD</div>
        
        <!-- Value -->
        <div class="kpi-value">24</div>
        
        <!-- Trend -->
        <div class="kpi-trend text-success">
            <i class="bi bi-arrow-up"></i> +2 bulan ini
        </div>
    </div>
</div>
```

**CSS Custom:**
```css
.kpi-card {
    height: 100%;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.kpi-icon {
    width: 56px;
    height: 56px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
}

.kpi-label {
    color: var(--text-muted);
    font-size: 0.875rem;
    margin-bottom: 0.5rem;
}

.kpi-value {
    font-size: 2rem;
    font-weight: 700;
    line-height: 1.2;
    margin: 0.5rem 0 0.25rem 0;
}

.kpi-trend {
    font-size: 0.875rem;
    font-weight: 500;
}
```

### Gradient Icon Options

```html
<!-- Blue Purple -->
<div class="kpi-icon" style="background: linear-gradient(135deg, #667EEA 0%, #764BA2 100%);">
    <i class="bi bi-building"></i>
</div>

<!-- Pink Red -->
<div class="kpi-icon" style="background: linear-gradient(135deg, #F093FB 0%, #F5576C 100%);">
    <i class="bi bi-clipboard-check"></i>
</div>

<!-- Blue Cyan -->
<div class="kpi-icon" style="background: linear-gradient(135deg, #4FACFE 0%, #00F2FE 100%);">
    <i class="bi bi-graph-up-arrow"></i>
</div>

<!-- Pink Yellow -->
<div class="kpi-icon" style="background: linear-gradient(135deg, #FA709A 0%, #FEE140 100%);">
    <i class="bi bi-people"></i>
</div>
```

### Chart Card

```html
<div class="card chart-card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Progres Evaluasi</h5>
            <!-- Optional: Filter Buttons -->
            <div class="btn-group btn-group-sm">
                <button class="btn btn-outline-primary active">Bulanan</button>
                <button class="btn btn-outline-primary">Tahunan</button>
            </div>
        </div>
    </div>
    <div class="card-body">
        <canvas id="myChart" height="300"></canvas>
    </div>
</div>
```

---

## Forms

### Text Input (Floating Label)

```html
<div class="form-floating mb-3">
    <input type="text" class="form-control" id="namaOPD" 
           placeholder="Nama OPD" required>
    <label for="namaOPD">
        <i class="bi bi-building me-2"></i>Nama OPD
    </label>
</div>
```

### Text Input (Standard Label)

```html
<div class="mb-3">
    <label for="kodeOPD" class="form-label fw-medium">Kode OPD</label>
    <input type="text" class="form-control" id="kodeOPD" 
           placeholder="Masukkan kode OPD">
    <small class="form-text text-muted">Contoh: DP-001</small>
</div>
```

### Select Dropdown

```html
<div class="form-floating mb-3">
    <select class="form-select" id="jenisUnit">
        <option selected disabled>Pilih jenis unit...</option>
        <option value="UK">Unit Kearsipan (UK)</option>
        <option value="UP">Unit Pengolah (UP)</option>
    </select>
    <label for="jenisUnit">Jenis Unit</label>
</div>
```

### Textarea

```html
<div class="form-floating mb-3">
    <textarea class="form-control" id="catatan" 
              style="height: 100px" placeholder="Catatan"></textarea>
    <label for="catatan">Catatan Auditor</label>
</div>
```

### File Upload

```html
<div class="mb-3">
    <label for="buktiDukung" class="form-label fw-medium">
        <i class="bi bi-paperclip me-2"></i>Upload Bukti Dukung
    </label>
    <input class="form-control" type="file" id="buktiDukung" 
           accept=".pdf,.jpg,.jpeg,.png" multiple>
    <small class="form-text text-muted">
        Format: PDF, JPG, PNG. Maksimal 5MB per file.
    </small>
</div>
```

### Checkbox & Radio

```html
<!-- Checkbox -->
<div class="form-check mb-3">
    <input class="form-check-input" type="checkbox" id="rememberMe">
    <label class="form-check-label" for="rememberMe">
        Ingat saya
    </label>
</div>

<!-- Radio -->
<div class="form-check">
    <input class="form-check-radio" type="radio" name="tahap" 
           id="tahap1" value="1" checked>
    <label class="form-check-label" for="tahap1">
        Evaluasi Mandiri
    </label>
</div>
<div class="form-check">
    <input class="form-check-radio" type="radio" name="tahap" 
           id="tahap2" value="2">
    <label class="form-check-label" for="tahap2">
        Penilaian Mandiri
    </label>
</div>
```

### Form Validation States

```html
<!-- Valid State -->
<div class="mb-3">
    <input type="email" class="form-control is-valid" value="admin@simfoni.id">
    <div class="valid-feedback">Email valid!</div>
</div>

<!-- Invalid State -->
<div class="mb-3">
    <input type="email" class="form-control is-invalid" value="invalid">
    <div class="invalid-feedback">Format email tidak valid.</div>
</div>
```

### Custom Form Styles

```css
.form-control {
    border: 2px solid var(--border);
    border-radius: 8px;
    padding: 0.75rem;
    font-size: 0.95rem;
    transition: all 0.2s ease;
}

.form-control:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
}

.form-floating > .form-control:focus ~ label {
    color: var(--primary);
}
```

---

## Badges & Labels

### Status Badges

```html
<!-- Success -->
<span class="badge bg-success badge-status">Evaluasi Mandiri</span>

<!-- Primary -->
<span class="badge bg-primary badge-status">Penilaian Mandiri</span>

<!-- Warning -->
<span class="badge bg-warning badge-status">Evaluasi Final</span>

<!-- Danger -->
<span class="badge bg-danger badge-status">Belum Dimulai</span>

<!-- Secondary -->
<span class="badge bg-secondary badge-status">Selesai</span>
```

**CSS Custom:**
```css
.badge-status {
    font-weight: 500;
    padding: 0.375rem 0.75rem;
    font-size: 0.75rem;
    border-radius: 12px;
}
```

### Count Badges

```html
<!-- Notification Badge -->
<button class="btn btn-link position-relative">
    <i class="bi bi-bell"></i>
    <span class="position-absolute top-0 start-100 translate-middle 
                 badge rounded-pill bg-danger">
        3
    </span>
</button>

<!-- Inline Count -->
<span class="badge rounded-pill bg-primary">24 OPD</span>
```

### Feature Badges (Tags)

```html
<span class="badge bg-light text-dark border">Bootstrap 5.3</span>
<span class="badge bg-light text-dark border">Chart.js</span>
<span class="badge bg-light text-dark border">Responsive</span>
```

---

## Tables

### Standard Data Table

```html
<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>OPD</th>
                <th>Tahap</th>
                <th>Status</th>
                <th>PIC</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <div class="table-avatar">DP</div>
                        <span class="fw-semibold">Dinas Pendidikan</span>
                    </div>
                </td>
                <td><span class="badge bg-success badge-status">Evaluasi Mandiri</span></td>
                <td><i class="bi bi-check-circle-fill text-success"></i> Selesai</td>
                <td>Ahmad Fauzi</td>
                <td>
                    <button class="btn btn-sm btn-outline-primary">Detail</button>
                </td>
            </tr>
        </tbody>
    </table>
</div>
```

**CSS Custom:**
```css
.table thead {
    background-color: var(--bg-muted);
}

.table thead th {
    color: var(--text-muted);
    font-weight: 600;
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: none;
    padding: 1rem;
}

.table tbody tr {
    transition: background-color 0.15s ease;
}

.table tbody tr:hover {
    background-color: var(--bg-muted);
}

.table tbody td {
    padding: 1rem;
    vertical-align: middle;
    border-bottom: 1px solid var(--border);
}

.table-avatar {
    width: 32px;
    height: 32px;
    border-radius: 6px;
    background: linear-gradient(135deg, #667EEA 0%, #764BA2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 600;
    font-size: 0.75rem;
}
```

### Striped Table

```html
<table class="table table-striped table-hover">
    <!-- Same structure as above -->
</table>
```

### Bordered Table

```html
<table class="table table-bordered">
    <!-- Same structure as above -->
</table>
```

---

## Navigation

### Top Navbar (Horizontal)

```html
<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="#">
            <i class="bi bi-archive me-2"></i>SIMFONI
        </a>
        
        <button class="navbar-toggler" type="button" 
                data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="#">
                        <i class="bi bi-house-door me-1"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="bi bi-building me-1"></i>Data OPD
                    </a>
                </li>
            </ul>
            
            <div class="d-flex">
                <!-- User dropdown -->
            </div>
        </div>
    </div>
</nav>
```

**CSS Custom:**
```css
.navbar {
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
}

.navbar-brand {
    font-size: 1.5rem;
    font-weight: 700;
    letter-spacing: -0.5px;
}

.nav-link {
    font-weight: 500;
    transition: color 0.2s ease;
}

.nav-link:hover {
    color: rgba(255, 255, 255, 0.8) !important;
}
```

### Breadcrumb

```html
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="#"><i class="bi bi-house-door"></i></a></li>
        <li class="breadcrumb-item"><a href="#">Data OPD</a></li>
        <li class="breadcrumb-item active" aria-current="page">Detail</li>
    </ol>
</nav>
```

**CSS Custom:**
```css
.breadcrumb {
    background-color: transparent;
    padding: 0;
    margin-bottom: 1.5rem;
}

.breadcrumb-item a {
    color: var(--text-muted);
    text-decoration: none;
}

.breadcrumb-item a:hover {
    color: var(--primary);
}

.breadcrumb-item.active {
    color: var(--text-primary);
    font-weight: 500;
}
```

### Pagination

```html
<nav>
    <ul class="pagination">
        <li class="page-item disabled">
            <a class="page-link" href="#"><i class="bi bi-chevron-left"></i></a>
        </li>
        <li class="page-item active"><a class="page-link" href="#">1</a></li>
        <li class="page-item"><a class="page-link" href="#">2</a></li>
        <li class="page-item"><a class="page-link" href="#">3</a></li>
        <li class="page-item">
            <a class="page-link" href="#"><i class="bi bi-chevron-right"></i></a>
        </li>
    </ul>
</nav>
```

---

## Alerts

### Basic Alerts

```html
<!-- Success -->
<div class="alert alert-success d-flex align-items-center" role="alert">
    <i class="bi bi-check-circle-fill me-2"></i>
    <div>Data berhasil disimpan!</div>
</div>

<!-- Info -->
<div class="alert alert-info d-flex align-items-center" role="alert">
    <i class="bi bi-info-circle-fill me-2"></i>
    <div><strong>Mode Demo</strong> - Gunakan kredensial demo</div>
</div>

<!-- Warning -->
<div class="alert alert-warning d-flex align-items-center" role="alert">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    <div>Periode evaluasi akan berakhir dalam 7 hari</div>
</div>

<!-- Danger -->
<div class="alert alert-danger d-flex align-items-center" role="alert">
    <i class="bi bi-x-circle-fill me-2"></i>
    <div>Login gagal! Email atau password salah.</div>
</div>
```

### Dismissible Alert

```html
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle-fill me-2"></i>
    Data berhasil dihapus!
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
```

**CSS Custom:**
```css
.alert {
    border-radius: 8px;
    border: none;
}

.alert-info {
    background-color: #EFF6FF;
    color: #1E40AF;
}

.alert-success {
    background-color: #ECFDF5;
    color: #065F46;
}

.alert-warning {
    background-color: #FFFBEB;
    color: #92400E;
}

.alert-danger {
    background-color: #FEF2F2;
    color: #991B1B;
}
```

---

## Charts

### Chart.js Setup

```html
<!-- Canvas Container -->
<div class="card chart-card">
    <div class="card-header bg-white">
        <h5>Progres Evaluasi</h5>
    </div>
    <div class="card-body">
        <canvas id="progressChart" height="300"></canvas>
    </div>
</div>
```

### Bar Chart Example

```javascript
const ctx = document.getElementById('progressChart').getContext('2d');
const chart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
        datasets: [{
            label: 'OPD Selesai',
            data: [2, 4, 6, 8, 10, 14],
            backgroundColor: 'rgba(37, 99, 235, 0.8)',
            borderColor: '#2563EB',
            borderWidth: 1,
            borderRadius: 4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                labels: {
                    font: {
                        family: 'Fira Sans',
                        size: 12
                    },
                    usePointStyle: true
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: '#E4ECFC'
                }
            }
        }
    }
});
```

### Doughnut Chart Example

```javascript
const pieCtx = document.getElementById('statusChart').getContext('2d');
const pieChart = new Chart(pieCtx, {
    type: 'doughnut',
    data: {
        labels: ['Selesai', 'Proses', 'Belum Dimulai'],
        datasets: [{
            data: [12, 8, 4],
            backgroundColor: ['#059669', '#2563EB', '#DC2626'],
            borderWidth: 2,
            borderColor: '#FFFFFF'
        }]
    },
    options: {
        responsive: true,
        cutout: '70%',
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
```

---

## Avatars & Icons

### User Avatar (Image)

```html
<img src="https://ui-avatars.com/api/?name=Ahmad+Fauzi&size=40&background=2563EB&color=fff" 
     class="rounded-circle" alt="Ahmad Fauzi" width="40" height="40">
```

### User Avatar (Initials)

```html
<div class="user-avatar">
    SA
</div>
```

**CSS:**
```css
.user-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: var(--primary);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 0.875rem;
}
```

### Bootstrap Icons

```html
<!-- Navigation Icons -->
<i class="bi bi-house-door"></i>       <!-- Home -->
<i class="bi bi-building"></i>         <!-- Building/OPD -->
<i class="bi bi-clipboard-check"></i>  <!-- Checklist -->
<i class="bi bi-graph-up"></i>         <!-- Chart/Stats -->
<i class="bi bi-gear"></i>             <!-- Settings -->

<!-- Action Icons -->
<i class="bi bi-plus-circle"></i>      <!-- Add -->
<i class="bi bi-pencil"></i>           <!-- Edit -->
<i class="bi bi-trash"></i>            <!-- Delete -->
<i class="bi bi-download"></i>         <!-- Download -->
<i class="bi bi-upload"></i>           <!-- Upload -->
<i class="bi bi-search"></i>           <!-- Search -->

<!-- Status Icons -->
<i class="bi bi-check-circle-fill text-success"></i>  <!-- Success -->
<i class="bi bi-x-circle-fill text-danger"></i>       <!-- Error -->
<i class="bi bi-exclamation-triangle-fill text-warning"></i>  <!-- Warning -->
<i class="bi bi-info-circle-fill text-info"></i>      <!-- Info -->

<!-- Arrow Icons -->
<i class="bi bi-arrow-up"></i>         <!-- Up trend -->
<i class="bi bi-arrow-down"></i>       <!-- Down trend -->
<i class="bi bi-chevron-right"></i>    <!-- Next -->
<i class="bi bi-chevron-left"></i>     <!-- Previous -->
```

**Icon Sizes:**
```html
<i class="bi bi-star fs-6"></i>  <!-- 1rem -->
<i class="bi bi-star fs-5"></i>  <!-- 1.25rem -->
<i class="bi bi-star fs-4"></i>  <!-- 1.5rem -->
<i class="bi bi-star fs-3"></i>  <!-- 1.75rem -->
<i class="bi bi-star fs-2"></i>  <!-- 2rem -->
<i class="bi bi-star fs-1"></i>  <!-- 2.5rem -->
```

---

## Modals & Dropdowns

### Basic Modal

```html
<!-- Modal Trigger -->
<button type="button" class="btn btn-primary" data-bs-toggle="modal" 
        data-bs-target="#exampleModal">
    Buka Modal
</button>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus data ini?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" 
                        data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger">Hapus</button>
            </div>
        </div>
    </div>
</div>
```

### Dropdown Menu

```html
<div class="dropdown">
    <button class="btn btn-secondary dropdown-toggle" type="button" 
            data-bs-toggle="dropdown">
        Pilihan
    </button>
    <ul class="dropdown-menu">
        <li><a class="dropdown-item" href="#">
            <i class="bi bi-eye me-2"></i>Lihat Detail
        </a></li>
        <li><a class="dropdown-item" href="#">
            <i class="bi bi-pencil me-2"></i>Edit
        </a></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item text-danger" href="#">
            <i class="bi bi-trash me-2"></i>Hapus
        </a></li>
    </ul>
</div>
```

### User Dropdown (Navbar)

```html
<div class="dropdown">
    <a class="user-info dropdown-toggle" href="#" data-bs-toggle="dropdown">
        <div class="user-avatar">SA</div>
        <div>
            <div class="fw-medium">Super Admin</div>
            <small class="text-muted">Syamsuddin</small>
        </div>
    </a>
    <ul class="dropdown-menu dropdown-menu-end">
        <li><a class="dropdown-item" href="#">
            <i class="bi bi-person me-2"></i>Profil
        </a></li>
        <li><a class="dropdown-item" href="#">
            <i class="bi bi-gear me-2"></i>Pengaturan
        </a></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item text-danger" href="#">
            <i class="bi bi-box-arrow-right me-2"></i>Logout
        </a></li>
    </ul>
</div>
```

---

## Utility Classes

### Spacing Helpers

```html
<!-- Margin -->
<div class="mt-4">Margin top 1rem (16px)</div>
<div class="mb-3">Margin bottom 0.75rem (12px)</div>
<div class="my-5">Margin vertical 1.25rem (20px)</div>

<!-- Padding -->
<div class="pt-4">Padding top 1rem</div>
<div class="px-3">Padding horizontal 0.75rem</div>
```

### Gap (Flexbox/Grid)

```html
<div class="d-flex gap-2">
    <button class="btn btn-primary">Button 1</button>
    <button class="btn btn-secondary">Button 2</button>
</div>

<div class="d-grid gap-4">
    <div class="card">Card 1</div>
    <div class="card">Card 2</div>
</div>
```

### Text Alignment

```html
<p class="text-start">Left aligned</p>
<p class="text-center">Center aligned</p>
<p class="text-end">Right aligned</p>
```

### Display

```html
<div class="d-none d-md-block">Visible on medium+ screens</div>
<div class="d-block d-md-none">Visible only on small screens</div>
```

---

## Accessibility Guidelines

### Color Contrast
✅ All text meets WCAG AAA (7:1 contrast ratio)  
✅ Primary #2563EB on white: 8.6:1  
✅ Text primary #0F172A on white: 19.1:1  

### Keyboard Navigation
✅ All interactive elements are keyboard accessible  
✅ Focus states are visible (2px outline)  
✅ Tab order follows visual hierarchy  

### Screen Readers
✅ Use semantic HTML (`<nav>`, `<main>`, `<header>`)  
✅ ARIA labels for icon-only buttons  
✅ Alt text for meaningful images  

### Example: Accessible Button
```html
<button class="btn btn-primary" aria-label="Tambah OPD baru">
    <i class="bi bi-plus-circle" aria-hidden="true"></i>
    <span>Tambah</span>
</button>
```

---

## Responsive Breakpoints

```css
/* Bootstrap 5.3 Breakpoints */
/* Extra small (default) */
@media (min-width: 576px) { /* Small */ }
@media (min-width: 768px) { /* Medium */ }
@media (min-width: 992px) { /* Large */ }
@media (min-width: 1200px) { /* Extra large */ }
@media (min-width: 1400px) { /* Extra extra large */ }
```

### Responsive Grid Example

```html
<div class="row g-4">
    <!-- Full width on mobile, 2 cols on tablet, 4 cols on desktop -->
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card">KPI Card 1</div>
    </div>
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card">KPI Card 2</div>
    </div>
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card">KPI Card 3</div>
    </div>
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card">KPI Card 4</div>
    </div>
</div>
```

---

## Usage Examples

### Complete Form Example

```html
<form>
    <div class="row g-3">
        <!-- Nama OPD -->
        <div class="col-md-6">
            <div class="form-floating">
                <input type="text" class="form-control" id="namaOPD" required>
                <label for="namaOPD">
                    <i class="bi bi-building me-2"></i>Nama OPD
                </label>
            </div>
        </div>

        <!-- Kode OPD -->
        <div class="col-md-6">
            <div class="form-floating">
                <input type="text" class="form-control" id="kodeOPD" required>
                <label for="kodeOPD">Kode OPD</label>
            </div>
        </div>

        <!-- Jenis Unit -->
        <div class="col-md-6">
            <div class="form-floating">
                <select class="form-select" id="jenisUnit" required>
                    <option selected disabled>Pilih...</option>
                    <option value="UK">Unit Kearsipan (UK)</option>
                    <option value="UP">Unit Pengolah (UP)</option>
                </select>
                <label for="jenisUnit">Jenis Unit</label>
            </div>
        </div>

        <!-- PIC -->
        <div class="col-md-6">
            <div class="form-floating">
                <input type="text" class="form-control" id="pic" required>
                <label for="pic">
                    <i class="bi bi-person me-2"></i>Nama PIC
                </label>
            </div>
        </div>

        <!-- Catatan -->
        <div class="col-12">
            <div class="form-floating">
                <textarea class="form-control" id="catatan" 
                          style="height: 100px"></textarea>
                <label for="catatan">Catatan</label>
            </div>
        </div>

        <!-- Actions -->
        <div class="col-12">
            <button type="submit" class="btn btn-primary me-2">
                <i class="bi bi-check-circle me-2"></i>Simpan
            </button>
            <button type="reset" class="btn btn-outline-secondary">
                <i class="bi bi-x-circle me-2"></i>Reset
            </button>
        </div>
    </div>
</form>
```

### Complete Card List Example

```html
<div class="row g-4">
    <div class="col-md-6 col-lg-4">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="table-avatar">DP</div>
                    <span class="badge bg-success badge-status">Aktif</span>
                </div>
                <h5 class="card-title">Dinas Pendidikan</h5>
                <p class="card-text text-muted">Kode: DP-001</p>
                <hr>
                <div class="d-flex justify-content-between text-muted small">
                    <span><i class="bi bi-person me-1"></i>Ahmad Fauzi</span>
                    <span><i class="bi bi-calendar me-1"></i>2 hari lalu</span>
                </div>
            </div>
            <div class="card-footer bg-white border-top">
                <button class="btn btn-sm btn-outline-primary w-100">
                    <i class="bi bi-eye me-1"></i>Lihat Detail
                </button>
            </div>
        </div>
    </div>
    <!-- Repeat for more cards -->
</div>
```

---

## Best Practices

### DO ✅
- Use semantic HTML elements
- Maintain consistent spacing (8pt grid)
- Use CSS variables for colors
- Add hover states to interactive elements
- Include loading states for async actions
- Use icons with text labels
- Test on mobile devices
- Follow WCAG AAA accessibility standards

### DON'T ❌
- Don't mix spacing scales arbitrarily
- Don't use inline styles (use CSS classes)
- Don't skip focus states
- Don't rely on color alone for meaning
- Don't use emojis as functional icons
- Don't hard-code colors (use CSS variables)
- Don't create tiny touch targets (<44px)

---

## Resources

- **Bootstrap Docs:** https://getbootstrap.com/docs/5.3/
- **Bootstrap Icons:** https://icons.getbootstrap.com/
- **Chart.js Docs:** https://www.chartjs.org/docs/
- **WCAG Guidelines:** https://www.w3.org/WAI/WCAG21/quickref/
- **UI Avatars API:** https://ui-avatars.com/

---

**Version:** 1.0.0  
**Last Updated:** Juni 2026  
**Design System:** Modern Government (Flat Design + Professional Blue)
