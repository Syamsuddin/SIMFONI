# Dokumentasi Hidden Form Menus

Dokumen ini menjelaskan tentang keberadaan dan fungsi dari "hidden form menus" di dalam aplikasi SIMFONI. Menu-menu ini sengaja tidak ditampilkan di navigasi utama untuk menjaga antarmuka tetap bersih, namun dapat dipanggil dari modul atau laman lain.

## Konsep Dasar

Menu-menu ini ada di dalam tabel `menus` di database, namun memiliki atribut `ishow` yang diatur ke `'n'` (no).

Fungsi `MenuRenderer` telah dimodifikasi untuk membaca atribut ini dan secara otomatis menyembunyikan menu apa pun yang memiliki flag `ishow = 'n'` dari bilah navigasi.

**Keuntungan dari pendekatan ini adalah:**
- **Keamanan Terjaga:** Hak akses untuk menu-menu ini tetap diatur secara terpusat melalui tabel `access_rights`.
- **Manajemen Terpusat:** Semua rute, baik yang terlihat maupun tersembunyi, tetap dikelola dalam tabel `menus`.
- **URL Bersih:** Tetap menggunakan sistem routing berbasis token yang sudah ada.

## Cara Penggunaan

Untuk memanggil atau membuat tautan ke salah satu form ini dari modul lain, gunakan URL dengan parameter `page` yang diisi dengan token yang sesuai.

**Contoh:**
```html
<a href="?page=qtaablsq" class="btn btn-primary">Buka Form Data Umum UK</a>
```

## Daftar Hidden Form Menus

Berikut adalah daftar menu dan submenu yang telah ditambahkan dengan `ishow = 'n'`.

| Label Menu        | File Path                  | Token      | Parent Menu |
|-------------------|----------------------------|------------|-------------|
| **Form**          | -                          | `4new40j7` | (Root)      |
| Data Umum UK      | `form/fDataUmumUK.php`     | `qtaablsq` | Form        |
| Data Umum UP      | `form/fDataUmumUP.php`     | `8ct38vhw` | Form        |
| ASKI UK           | `form/fASKIUK.php`         | `oad1vupx` | Form        |
| ASKI UP           | `form/fASKIUP.php`         | `jpmj3mfb` | Form        |
| RHAS UK           | `form/fRHASUK.php`         | `dpas9nnb` | Form        |
| RHAS UP           | `form/fRHASUP.php`         | `i3lxerdk` | Form        |

## Hak Akses

Semua menu dan submenu yang tercantum di atas telah diberikan hak akses kepada level pengguna berikut:

- **admin** (level_id: 1)
- **auditor** (level_id: 2)
- **penanggungjawab_uk** (level_id: 3)
- **penanggungjawab_up** (level_id: 4)

Ini memastikan bahwa hanya pengguna yang berwenang yang dapat mengakses form-form ini, bahkan jika mereka mengetahui URL/token-nya.
