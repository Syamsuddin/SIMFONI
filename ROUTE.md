# SIMFONI System Routing Documentation

## Overview
SIMFONI kini mendukung dua mode routing: (1) routing PHP native modular berbasis path (baru) dan (2) routing token berbasis database (lama) sebagai fallback untuk kompatibilitas.

## Routing Architecture

### Main Entry Point
Entry point `index.php` membaca parameter route modular terlebih dahulu, lalu fallback ke token lama:

```php
// index.php (ringkasan)
$route = $_GET['route'] ?? $_GET['r'] ?? $_GET['path'] ?? null;
$modurl = $route ? resolveRoute($route) : null;
if ($modurl === null) {
  $page = filter_input(INPUT_GET, 'page', FILTER_SANITIZE_SPECIAL_CHARS);
  $token = empty($page) ? 'w3z8rpqd' : $page;
  $resolved = show($token);
  $modurl = $resolved ? (__DIR__ . '/page/' . $resolved) : null;
}
```

### Core Routing Functions
- resolveRoute(route): memetakan path modular ke file PHP di folder ./page dengan validasi keamanan.
- show(token): tetap tersedia untuk mode token lama.

```php
function resolveRoute($route) {
  $route = trim($route ?? '');
  $route = str_replace('..', '', $route);
  $route = trim($route, "/\\");
  $route = preg_replace('/[^A-Za-z0-9_\/\.-]/', '', $route);
  if ($route === '') { $route = 'beranda'; }
  $base = __DIR__ . '/page/';
  $candidates = [
    $base . $route . (substr($route, -4) === '.php' ? '' : '.php'),
    $base . $route . '/index.php',
  ];
  foreach ($candidates as $file) {
    if (file_exists($file)) {
      $real = realpath($file);
      if ($real !== false && strpos($real, realpath($base)) === 0) return $real;
    }
  }
  return null;
}
```

## Route Structure

### Route Format
- Mode modular (baru): `?route=folder/file` atau `?r=folder/file` atau `?path=folder/file`
- Mode token (lama): `?page={token}`
- Semua route dibatasi ke dalam direktori `./page/`

### Route Resolution Process
1. User requests a page with a token parameter
2. System validates the token exists in the `menus` table
3. System retrieves the corresponding file path
4. System constructs the file path: `./page/{url_from_database}`
5. System includes the file if it exists and is valid

## Complete Route Mapping

### Dashboard Routes
| Token | File Path | Menu Label | Access Level |
|-------|-----------|------------|--------------|
| w3z8rpqd | ./page/beranda.php | Beranda | All authenticated users |

### Administrative Routes
| Token | File Path | Menu Label | Access Level |
|-------|-----------|------------|--------------|
| ek8d9s2v | ./page/master/pengaturan.php | Pengaturan | ADMIN |
| d2rbv0kz | ./page/master/masterTahun.php | Master Tahun | ADMIN |
| jx0kw13v | ./page/master/masterOPD.php | Master OPD | ADMIN |
| hij12klm34 | ./page/master/masterOrganisasi.php | Organisasi Kearsipan | ADMIN |
| b0w3cpvm | ./page/master/masterUser.php | Master User | ADMIN |
| a9d2g8qs | ./page/master/masterAuditor.php | Master Auditor | ADMIN |
| n7xv0zpd | ./page/master/masterUK.php | Master Form UK | ADMIN |
| u6p3km2c | ./page/master/masterUP.php | Master Form UP | ADMIN |
| e9p3as2w | ./page/master/masterJadwal.php | Master Jadwal | ADMIN |
| ls7k9m2qp | ./page/master/log.php | Log System | ADMIN |

### Unit Kearsipan (UK) Routes
| Token | File Path | Menu Label | Access Level |
|-------|-----------|------------|--------------|
| q4c8a1vn | ./page/UK/dataUmum.php | Data Umum | ADMIN, AUDITOR, PJ_UK |
| y1v9mtcz | ./page/UK/evaluasiMandiri.php | Evaluasi Mandiri | ADMIN, AUDITOR, PJ_UK |
| f7xw2mzn | ./page/UK/RHAS.php | RHAS | ADMIN, AUDITOR, PJ_UK |
| h4k8p1ds | ./page/UK/evaluasiFinal.php | Evaluasi Final | ADMIN, AUDITOR |
| g1z7b9xu | ./page/UK/LAKI.php | LAKI | ADMIN, AUDITOR |

### Unit Pengolah (UP) Routes
| Token | File Path | Menu Label | Access Level |
|-------|-----------|------------|--------------|
| t19uvm8k | ./page/UP/dataUmum.php | Data Umum | ADMIN, AUDITOR, PJ_UP |
| z2vx7r1p | ./page/UP/evaluasiMandiri.php | Evaluasi Mandiri | ADMIN, AUDITOR, PJ_UP |
| j7q3zmwy | ./page/UP/RHAS.php | RHAS | ADMIN, AUDITOR, PJ_UP |
| x3mb6zwq | ./page/UP/evaluasiFinal.php | Evaluasi Final | ADMIN, AUDITOR |
| m2b5k7pd | ./page/UP/LAKI.php | LAKI | ADMIN, AUDITOR |

### Auditor Routes
| Token | File Path | Menu Label | Access Level |
|-------|-----------|------------|--------------|
| a1p9sd8e | ./page/auditor/dataUmum.php | Data Umum | ADMIN, AUDITOR |
| e5u3vm9s | ./page/auditor/evaluasiMandiri.php | Evaluasi Mandiri | ADMIN, AUDITOR |
| u8k5x2qn | ./page/auditor/RHAS.php | RHAS | ADMIN, AUDITOR |
| q7w1nd3z | ./page/auditor/evaluasiFinal.php | Evaluasi Final | ADMIN, AUDITOR |
| p4n8bx9m | ./page/auditor/LAKI.php | LAKI | ADMIN, AUDITOR |
| hdyj4uh2 | ./page/auditor/rangkuman.php | Rangkuman | ADMIN, AUDITOR |

### Reporting Routes
| Token | File Path | Menu Label | Access Level |
|-------|-----------|------------|--------------|
| k5l3mz9x | ./page/laporan/RHAS.php | RHAS | All authenticated users |
| m8k2w7pd | ./page/laporan/LAKI.php | LAKI | All authenticated users |
| ksduav31 | ./page/laporan/rangkuman.php | Rangkuman | All authenticated users |
| p1hvmz47 | ./page/laporan/BABII.php | BAB II | All authenticated users |
| zo8wrqjp | ./page/laporan/rekapitulasi.php | Rekapitulasi | All authenticated users |

### Help Routes
| Token | File Path | Menu Label | Access Level |
|-------|-----------|------------|--------------|
| f8w2mqzk | ./page/bantuan/manualBook.php | Manual Book | All users |
| nx7k3vua | ./page/bantuan/peraturan.php | Peraturan/Perundangan Kearsipan | All users |

### Authentication Routes
| Token | File Path | Menu Label | Access Level |
|-------|-----------|------------|--------------|
| amavcyil | ./page/auth/login.php | Login | Public |
| wzpraoep | ./page/auth/logout.php | Logout | All authenticated users |
| plhppgnw | ./page/auth/profile.php | Profil | All authenticated users |
| chpwdmnu | ./page/auth/change_password.php | Ubah Password | All authenticated users |

## Security Features

### Route Validation
- All routes are validated against the `menus` table in the database
- Invalid tokens result in 404 page or default page redirection
- File inclusion is restricted to the `./page/` directory only
- Path traversal attacks are prevented by the directory restriction

### Access Control Integration
- Route access is controlled by the `access_rights` table
- Each user role has specific permissions to different routes
- The system checks user permissions before allowing access to routes
- Unauthorized access attempts are logged in activity logs

### Token Security
- Tokens are randomly generated alphanumeric strings (10 characters)
- Tokens are stored in the `menus` table alongside file paths
- Tokens provide an additional layer of security by obfuscating actual file paths
- Tokens are not predictable, preventing unauthorized route discovery

## Route Management

### Adding New Routes
To add a new route to the system:

1. **Create the page file** in the appropriate directory under `./page/`
2. **Insert menu record** into the `menus` table:
   ```sql
   INSERT INTO menus (label, url, token, icon, parent_id, urutan, definisi) 
   VALUES ('Menu Label', 'path/to/file.php', 'randomtoken', 'icon-name', parent_menu_id, display_order, 'description');
   ```
3. **Set access rights** in the `access_rights` table:
   ```sql
   INSERT INTO access_rights (level_id, menu_id) VALUES (role_level_id, menu_id);
   ```

### Route Dependencies
- Routes are dependent on the active year and evaluation phase
- Some routes may be conditionally available based on system context
- Multi-organizational access affects route availability for AUDITOR role
- Role-based access controls determine which routes are visible to users

## Error Handling

### Invalid Routes
- If a token doesn't exist in the database, the system may redirect to a default page or show a 404 error
- The default token `w3z8rpqd` corresponds to the home page
- Invalid route attempts are logged in the system activity logs

### Access Denied
- If a user attempts to access a route without proper permissions, they receive an access denied error
- Unauthorized access attempts are logged in security logs
- Users are redirected to appropriate error pages or their dashboard

## System Context Integration

### Active Year Context
- Routes may behave differently based on the currently active evaluation year
- The system determines the active year from the `tahun` table
- Some routes are only available during specific evaluation years

### Evaluation Phase Context
- Route availability may depend on the current evaluation phase
- Different phases (preparation, self-assessment, review, corrections, final evaluation, LAKI) affect route access
- The system checks the current phase from the `jadwal_evaluasi` table

### Organizational Context
- For multi-organizational users (AUDITOR), routes may need to specify the context organization
- The system manages organizational context switching for users with multiple assignments
- Route parameters may include organization context for proper data isolation

## Performance Considerations

### Database Queries
- Mode modular tidak memerlukan query DB untuk resolve route
- Mode token tetap menggunakan prepared statements

### File Inclusion Security
- All included files are validated to be within the `./page/` directory
- File existence is checked before inclusion
- Output buffering is used to handle header() redirects safely