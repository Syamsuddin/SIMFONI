# SIMFONI — UI Design Blueprint

> Blueprint desain yang **diekstrak dari aplikasi lama** untuk dipertahankan apa adanya secara visual.
> Tujuan: jadi acuan baku saat membangun ulang UI di kode baru (PHP modern terstruktur).
> Prinsip: **tampilan identik**, tetapi aset dirapikan (inline CSS/JS diekstrak, path direlatifkan, versi library diseragamkan).
> Sumber: `page/header.php`, `page/footer.php`, `page/beranda.php`, `inc/css/simfoni.css`, `inc/js/*`.

---

## 1. Arsitektur Tampilan (sistem Head / Content / Footer)

```
<body> (bg cyan #e0f7fa + img/bg-simfoni.jpg)
 └── .wrapper                 ← kartu utama: max 1600px, rounded 15px, border navy 20%, gradient putih, shadow besar, flex-column
      ├── <header>            ← [HEAD]
      │    ├── .header-image  ← banner img/header.jpg (max-height 150px, cover, rounded atas)
      │    └── nav.navbar.navbar-dark (#012238)
      │         ├── menu kiri (dinamis dari DB, per-role)         renderMenu(left)
      │         ├── menu kanan: 📧 Pesan ▾ · 🔔 Notifikasi ▾       (badge merah berdenyut)
      │         └── info user: avatar/nama · ⏱ countdown sesi · 🗓 jam WITA real-time
      ├── .container-fluid     ← [CONTENT]  ← halaman modul di-render di sini
      │    └── (mis. .dashboard-simfoni → hero, info-card, simfoni-box, tabel, chart …)
      ├── .marquee-container   ← [FOOTER-1] ticker pengumuman kuning berjalan (icon campaign)
      └── <footer>.bg-dark     ← [FOOTER-2] copyright "SIMFONI ARSIP © {Y} - Dispersip HSS"
 + Modal Pesan (tab: Kotak Masuk / Tulis Pesan)   ← hanya saat login
 + Toast container (notifikasi pojok kanan-atas)
```

**Catatan kontrak layout:** `header.php` membuka `.wrapper` + `.container-fluid`; `footer.php` menutup keduanya. Di kode baru ini menjadi **satu file layout** (`templates/layouts/app.php`) dengan slot `content`, sehingga tag pembuka/penutup tidak lagi terpisah di dua file (sumber bug lama).

---

## 2. Design Tokens (variabel yang harus diadopsi sebagai `:root`)

```css
:root {
  /* Brand & domain */
  --c-navy:        #012238;  /* navbar, teks utama gelap */
  --c-navy-text:   #1e3a8a;  /* teks navy (dropdown item) */
  --c-biru:        #3491fa;  /* aksen utama / UK */
  --c-biru-deep:   #1e40af;  /* UK gradient end */
  --c-hijau:       #30b99a;  /* sukses / UP */
  --c-hijau-deep:  #15803d;  /* UP gradient end */
  --c-kuning:      #ffb94a;  /* highlight / warning */
  --c-merah:       #fa6053;  /* bahaya */
  --c-ungu:        #764ba2;  /* aksen modal/tab/avatar */
  --c-ungu-biru-1: #667eea;  /* gradient ungu start (modal header, tab aktif) */
  --c-bg:          #f7fbff;  /* bg konten terang */
  --c-bg-body:     #e0f7fa;  /* bg body cyan */
  --c-dropdown-bg: #e0f2ff;  /* bg dropdown menu */
  --c-marquee:     #fff9c4;  /* bg marquee kuning lembut */

  /* Radius & shadow */
  --radius-card:   16px;
  --radius-wrap:   15px;
  --shadow-card:   0 3px 12px rgba(189,214,250,.20);
  --shadow-wrap:   0 12px 32px rgba(0,0,0,.20), 0 8px 16px rgba(0,0,0,.10);
}
```

**Gradien khas (dipertahankan):**
- Login header (Google-style): `linear-gradient(135deg, #4285f4 0%, #34a853 50%, #ea4335 100%)`
- Modal header / tab aktif / avatar placeholder: `linear-gradient(135deg, #667eea 0%, #764ba2 100%)`
- Hero dashboard: `linear-gradient(120deg, #3491fa 0%, #764ba2 100%)`
- **Kode warna domain — WAJIB dipertahankan:** **UK = biru** (`#3b82f6→#1e40af`), **UP = hijau** (`#16a34a→#15803d`). Dipakai konsisten di RHAS, statistik-box, aspek-header.

**Tipografi:** Roboto (400/500/700/800). Heading tebal (700–800), letter-spacing tipis.

---

## 3. Dependensi UI (target: lokal/di-pin, bukan CDN acak)

| Library | Versi lama | Aksi di kode baru |
|---|---|---|
| Bootstrap | 5.3.3 (CSS+JS bundle) | Pertahankan 5.3.x, host lokal di `assets/vendor/` |
| Bootstrap Icons | 1.11.3 **dan** 1.10.5 (tak konsisten) | Seragamkan ke **1.11.3**, lokal |
| Material Icons | Google Fonts | Pertahankan (dipakai di pesan/notifikasi/modal) — boleh tetap CDN font atau lokal |
| Roboto | Google Fonts | Pertahankan |
| jQuery | 3.7.1 | **Dilepas** bila tak ada dependensi nyata (cek pemakaian; mayoritas sudah vanilla `fetch`) |
| Chart.js | 4.4.1 | Pertahankan, lokal (dipakai dashboard) |
| bstreeview | lokal (`inc/js/bstreeview.js`) | Pertahankan (treeview Data Umum) |

---

## 4. Inventaris Komponen (yang harus tersedia sebagai partial/komponen reusable)

| Komponen | Asal | Catatan desain |
|---|---|---|
| **Navbar** | header.php | `navbar-dark` #012238, menu dinamis per-role, dropdown pesan/notifikasi, info user+sesi+jam |
| **Banner header** | header.php | gambar `header.jpg`, max-height 150px |
| **Dropdown Pesan & Notifikasi** | header.php | lebar 320px, item unread (bg biru muda + border kiri), badge berdenyut |
| **Modal Pesan** | header.php | tab Inbox/Compose, header gradient ungu, select penerima ber-optgroup per role |
| **Toast** | header.php (`showToast`) | fixed kanan-atas, auto-dismiss 5s, varian success/info/warning/danger |
| **Marquee pengumuman** | footer.php | kuning, scroll 20s, shimmer, pause saat hover, responsive |
| **Footer** | footer.php | `bg-dark`, copyright + tahun dinamis |
| **Login card** | simfoni.css | glassmorphism (blur, rounded 20px), form-floating + ikon, tombol gradient ber-ripple, animasi slideInUp |
| **Hero dashboard** | beranda.php | `.simfoni-hero` gradient, ikon besar transparan |
| **Stat/Info card** | beranda.php | `.simfoni-box` (hover lift), `.info-card`, `.simfoni-badge` |
| **Kartu konteks sistem** | beranda.php | Tahun aktif & Tahapan (border kiri warna, badge status) |
| **Tabel data** | beranda.php | `table table-hover table-striped table-sm`, `table-responsive` |
| **Sistem Avatar** | simfoni.css | 5 ukuran (tiny→xlarge), placeholder gradient inisial, grup bertumpuk, tooltip |
| **Layout RHAS** | simfoni.css | container, header, `statistik-box.uk/.up`, `aspek-header`, `sub-aspek-header`, `instrumen-row` |
| **Badge level 0–5** | simfoni.css | `.level-0`..`.level-5` warna berbeda |
| **Status warna** | simfoni.css | draft (amber) / submitted (biru) / reviewed (hijau) |
| **Activity-log item** | simfoni.css | border-kiri berkode warna per aksi (login/logout/update) |
| **Treeview** | bstreeview | struktur Data Umum (OPD > UK > UP) |
| **Print style RHAS** | simfoni.css | `@media print` + util `.no-print` |

---

## 5. Pola Interaksi JS (dipertahankan, dirapikan ke modul)

- **AJAX:** `fetch()` + `FormData` ke endpoint JSON (pola sudah modern). Di kode baru → semua via `assets/js/api.js` tunggal yang menyisipkan **header CSRF** otomatis.
- **Bootstrap JS:** Modal, Dropdown, Collapse, Tab, Alert.
- **Real-time:** jam WITA tiap 1s; countdown sesi tiap 1s; polling pesan/notifikasi tiap 15–30s.
- **Helper:** `escapeHtml()` sudah ada → **wajib dipakai di SEMUA render `innerHTML`** (di lama tidak konsisten → sumber XSS, lihat CODE_REVIEW.md C5).
- **Toast & format waktu** (`formatTime`, "x menit lalu") dipertahankan.

---

## 6. "Rapikan Aset" — daftar kerja saat porting UI (tampilan tetap identik)

1. **Ekstrak semua `<style>` inline** (header.php ~150 baris, footer.php marquee, beranda.php) → `assets/css/` (`layout.css`, `components.css`, `dashboard.css`, `login.css`, `rhas.css`, `marquee.css`).
2. **Ekstrak semua `<script>` inline** (header.php ~900 baris messaging/sesi/jam) → `assets/js/` (`messaging.js`, `session.js`, `clock.js`, `dashboard.js`).
3. **Hapus path hardcoded `/simfoni/...`** (51 titik) → gunakan helper `asset()` / `url()` berbasis `BASE_URL` dari config.
4. **Seragamkan versi** Bootstrap Icons (→1.11.3); hapus duplikat include (beranda meng-include ulang Bootstrap Icons & CSS).
5. **Konsolidasi token warna** ke satu `:root` (saat ini tersebar sebagai literal & ada `:root` lokal di beranda).
6. **Eskaping wajib** di setiap output dinamis (server: helper `e()`; client: `escapeHtml()`).
7. **Satu layout** head+content+footer (hindari tag pembuka/penutup terpisah antar file).
8. **Lepas jQuery** bila tidak ada ketergantungan nyata; pertahankan Chart.js & bstreeview.

> Hasil: byte-for-byte tampilan sama, tetapi tanpa CSS/JS inline, tanpa path hardcoded, satu sumber token, dan aman dari XSS.

---

## 7. Aset Statis yang Dibawa

`img/` (header.jpg, bg-simfoni.jpg, bg-footer.jpg, favicon), `inc/css/{simfoni.css, bstreeview.css, pdf-style.css}`, `inc/js/{bstreeview.js, beranda_chart.js, masterTahun.js}`, foto profil di `uploads/profile_photos/` (di kode baru → `storage/` di luar docroot, diakses via endpoint terkontrol).
