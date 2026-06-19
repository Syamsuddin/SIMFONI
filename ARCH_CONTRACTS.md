# SIMFONI Rewrite — ARCHITECTURE CONTRACTS (authoritative)

> **Setiap agen WAJIB mematuhi dokumen ini secara harfiah.** Jangan menemukan signature/format lain.
> Target: PHP **8.2** (jangan pakai fitur 8.3+). Namespace root `App\` → `src/`. `declare(strict_types=1);` di setiap file PHP `src/`. PSR-12.
> Project root absolut: `/Users/syams/My App/simfoni` (ada spasi — gunakan path lengkap). Branch: `rewrite/foundation`.
> Struktur baru hidup berdampingan dengan kode lama (`lib/`, `page/`, `inc/`) yang dipakai HANYA sebagai referensi.

---

## 0. Aturan global (keamanan & gaya)

1. **Output escaping:** template echo data dinamis HANYA via `e(...)`. JS yang membangun `innerHTML` HARUS pakai `escapeHtml(...)`.
2. **CSRF:** semua rute POST/PUT/DELETE punya `'csrf'=>true`; form sertakan `<?= csrf_field() ?>`; `fetch` POST kirim header `X-CSRF-Token`.
3. **Prepared statements only.** Tidak pernah menyusun SQL dari input. Jangan menelan exception diam-diam; jangan echo `$e->getMessage()` ke klien — log via `Logger`, balas pesan generik.
4. **Scope dari server:** `opd_id`/`unit_id`/`user_id` selalu dari `UserContext`/sesi, tak pernah dari request mentah.
5. **Tidak ada `die()`/`exit` untuk alur** kecuali di entrypoint. Controller mengembalikan `Response` atau `string`.
6. **Kolom DB otoritatif:** lihat `SCHEMA.sql` di root bila ragu. Ringkasan kolom ada di §9.
7. Semua file ditulis dengan tool **Write** pada path tepat di bawah project root.

---

## 1. Bootstrap & Autoload

### `public/index.php` (Agen A — tulis PERSIS pola ini)
```php
<?php
declare(strict_types=1);

use App\Core\Kernel;
use App\Core\Request;

define('BASE_PATH', dirname(__DIR__));

// Built-in server: serahkan file statis yang benar2 ada ke server
if (PHP_SAPI === 'cli-server') {
    $file = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($file)) { return false; }
}

// Autoload: composer bila ada, jika tidak pakai autoloader manual PSR-4
if (is_file(BASE_PATH . '/vendor/autoload.php')) {
    require BASE_PATH . '/vendor/autoload.php';
} else {
    require BASE_PATH . '/src/Core/autoload.php';
}

$kernel = Kernel::boot(BASE_PATH);
$kernel->run();
```

### `src/Core/autoload.php` (Agen A) — PSR-4 fallback tanpa composer
- Daftarkan `spl_autoload_register` untuk prefix `App\` → `src/`.
- Juga `require_once` `src/Support/helpers.php` (fungsi global).

### `composer.json` (Agen A)
- `"require": {"php":">=8.2","vlucas/phpdotenv":"^5.6"}`, `"require-dev": {"phpunit/phpunit":"^11"}`.
- PSR-4: `"App\\": "src/"`, files autoload: `"src/Support/helpers.php"`.
- scripts: `serve` → `php -S localhost:8000 -t public`, `lint`, `test`.

---

## 2. `App\Core\Kernel` (Agen A) — wiring & facade statis

```php
final class Kernel {
    private static Kernel $instance;
    private function __construct(
        public readonly Config $config,
        public readonly Database $db,
        public readonly Session $session,
        public readonly Csrf $csrf,
        public readonly View $view,
        public readonly Router $router,
        public readonly Logger $logger,
        public readonly AuthService $auth,
    ) {}

    public static function boot(string $basePath): self;  // load Env(.env), Config(config/*), set timezone,
        // register ErrorHandler+Logger, start Session, instantiate Database/Csrf/View/AuthService/Router,
        // set self::$instance, return instance.
    public function handle(Request $request): Response;    // delegate ke Router::dispatch; bungkus error → ErrorHandler
    public function run(): void;                            // $this->handle(Request::capture())->send();

    // Facade statis (dipakai helper global):
    public static function getInstance(): self;
    public static function config(): Config;
    public static function db(): Database;
    public static function session(): Session;
    public static function csrf(): Csrf;
    public static function view(): View;
    public static function logger(): Logger;
    public static function auth(): AuthService;
}
```
`AuthService` butuh repository → Kernel::boot membuat repository yang diperlukan dan menyuntik ke AuthService (lihat §5). Boleh buat helper privat `make()` di Kernel untuk instansiasi repo.

---

## 3. `App\Core\*` — HTTP, DB, View (Agen B kecuali ditandai A)

### `Env` (A)
- `Env::load(string $path): void` — parse `.env` sederhana (KEY=VALUE, abaikan `#`/kosong), set ke `$_ENV`/`putenv`. Aman bila file tak ada.
- helper global `env(string $key, $default=null)`.

### `Config` (A)
- `__construct(string $configDir)` — muat semua `config/*.php` (masing-masing `return array`) ke store keyed by basename.
- `get(string $key, $default=null)` — dot-notation, mis. `get('app.base_url')`, `get('database.host')`.
- `all(): array`.

### `Logger` (A)
- `__construct(string $logDir)`; `log(string $level, string $msg, array $ctx=[])`; shortcut `error/warning/info`. Tulis ke `storage/logs/app-YYYY-MM-DD.log`.

### `ErrorHandler` (A)
- `register(Logger $logger, bool $debug): void` — set_error_handler + set_exception_handler + shutdown. Pada exception: log; jika `debug` tampilkan detail, jika tidak render `errors/500` (HTTP 500) atau JSON `{success:false,error:'Terjadi kesalahan sistem.'}` untuk request AJAX. JANGAN bocorkan trace ke klien saat non-debug.

### `Request` (B)
```php
final class Request {
    public static function capture(): self;
    public function method(): string;     // hormati override _method (POST→PUT/DELETE)
    public function rawMethod(): string;
    public function uri(): string;        // path saja, ternormalisasi, tanpa query, tanpa base-subdir, leading '/'
    public function get(string $k, $d=null);
    public function post(string $k, $d=null);
    public function input(string $k, $d=null);   // post lalu get
    public function all(): array;
    public function only(array $keys): array;
    public function file(string $k): ?array;     // $_FILES[k] atau null
    public function header(string $k): ?string;
    public function isAjax(): bool;       // X-Requested-With: xmlhttprequest ATAU Accept berisi application/json
    public function ip(): string;         // REMOTE_ADDR (fallback 'unknown')
    public function userAgent(): string;
    public function csrfToken(): ?string; // post '_token' atau header 'X-CSRF-Token'
}
```

### `Response` (B)
```php
final class Response {
    public function __construct(string $body='', int $status=200, array $headers=[]);
    public static function html(string $body, int $status=200): self;
    public static function json(array $data, int $status=200): self;
    public static function redirect(string $to, int $status=302): self;
    public function withHeader(string $k, string $v): self;
    public function status(): int;
    public function send(): void;         // kirim status+header+body
}
```

### `Session` (B)
```php
final class Session {
    public function start(array $cfg): void;   // cfg: lifetime, secure(bool), samesite, name. set cookie params lalu session_start; lalu enforceTimeout(lifetime)
    public function get(string $k, $d=null); public function set(string $k,$v): void;
    public function has(string $k): bool; public function remove(string $k): void; public function all(): array;
    public function regenerate(bool $deleteOld=true): void;
    public function flash(string $k, $v): void;        // simpan utk request berikutnya
    public function getFlash(string $k, $d=null);       // ambil & hapus
    public function setOldInput(array $data): void;     // utk old() pada validasi gagal
    public function oldInput(): array;
    public function touch(): void;                       // _last_activity = time()
    public function destroy(): void;                     // unset+destroy+hapus cookie sesi
}
```
Idle-timeout: di `start()`, jika `_last_activity` ada & `time()-_last_activity > lifetime` → `destroy()` lalu mulai sesi baru. Selalu `touch()` di akhir `start()` untuk sesi terautentikasi.

### `Csrf` (B)
```php
final class Csrf {
    public function __construct(Session $s);
    public function token(): string;        // buat & simpan di sesi bila belum ada (random_bytes(32) → hex)
    public function verify(?string $t): bool; // hash_equals
    public function field(): string;        // '<input type="hidden" name="_token" value="...">'
}
```

### `Router` (B)
```php
final class Router {
    public function __construct(array $routes, Kernel $kernel); // routes = config/routes.php
    public function dispatch(Request $req): Response;
}
```
- Tiap route = array asosiatif (lihat §7 format). Cocokkan `method` + `path` (dukung segmen `{param}` → regex; param diteruskan sbg array ke handler).
- Bangun rantai middleware berdasar meta: jika `csrf` → CsrfMiddleware; jika `auth` true ATAU ada `roles` → AuthMiddleware; jika `roles` → RoleMiddleware(roles). Urutan: Csrf → Auth → Role → controller.
- Handler `[Controller::class,'method']`: instansiasi controller (boleh `new` dgn Kernel disuntik via constructor `__construct(Kernel $k)`), panggil `method(Request $req, array $params=[])`. Hasil `Response` dikirim; jika `string` → `Response::html`.
- Tak cocok → render `errors/404` (404). Method tak cocok di path yg ada → 405 (boleh perlakukan sbg 404).

### `View` (B)
```php
final class View {
    public function __construct(string $templateDir);  // templates/
    public function render(string $template, array $data=[], ?string $layout='layouts/app'): string;
        // render templates/{$template}.php dgn extract($data) → $content; lalu render layout dgn $data + $content; return string
    public function partial(string $name, array $data=[]): string;     // render templates/{$name}.php, return string
}
```
Di dalam template tersedia (via helper §6): `e()`, `url()`, `asset()`, `csrf_field()`, `csrf_token()`, `auth()`, `old()`, `partial()`, `component()`, `config()`, `active_menu()`. Layout menerima `$content` (string HTML halaman) + semua `$data`.

### `Validator` (B) — ringan
- `__construct(array $data, array $rules)`; `fails(): bool`; `errors(): array`; `validated(): array`. Rule didukung: `required,email,min:n,max:n,confirmed,in:a,b`. Cukup untuk login/profil/password.

---

## 4. Middleware (`App\Middleware\*`) — Agen C

```php
interface Middleware { public function handle(Request $req, callable $next): Response; }
```
- `AuthMiddleware(Kernel $k)`: jika `!auth()` → AJAX: `Response::json(['success'=>false,'error'=>'Tidak terautentikasi'],401)`; selain itu `Response::redirect(url('/login'))`.
- `RoleMiddleware(Kernel $k, array $roles)`: jika user role (string) tak ada di `$roles` → AJAX json 403; selain itu render `errors/403` status 403.
- `CsrfMiddleware(Kernel $k)`: untuk method state-changing, `!csrf()->verify($req->csrfToken())` → 419 (`errors/419` atau json). GET dilewati.

---

## 5. Auth (`App\Auth\*`) — Agen C

### `Role` enum
```php
enum Role: string {
    case ADMIN='ADMIN'; case AUDITOR='AUDITOR'; case PJ_UK='PJ_UK'; case PJ_UP='PJ_UP'; case PUBLIC='PUBLIC';
    public static function fromLevelId(int $id): self; // 1=ADMIN,2=AUDITOR,3=PJ_UK,4=PJ_UP, else PUBLIC
    public function levelId(): int;
    public function label(): string;  // 'Administrator','Auditor','Penanggung Jawab UK','Penanggung Jawab UP','Publik'
}
```

### `UserContext` (value object, serializable)
```php
final class UserContext {
    public function __construct(
      public readonly int $userId, public readonly string $username,
      public readonly string $namaLengkap, public readonly Role $role, public readonly int $levelId,
      public readonly array $availableOpd=[],   // [['opd_id'=>..,'nama_opd'=>..], ...]
      public readonly ?int $currentOpdId=null, public readonly ?int $unitKearsipanId=null,
      public readonly ?int $unitPengolahId=null, public readonly array $permissions=[],
      public readonly ?string $photoProfile=null,
    ) {}
    public function isAdmin(): bool;
    public function can(string $perm): bool;
    public function availableOpdIds(): array;
    public function toArray(): array;            // utk disimpan di sesi
    public static function fromArray(array $a): self;
}
```

### `AuthService` (Agen C)
```php
final class AuthService {
    public function __construct(Database $db, Session $session, Logger $logger, array $config,
        UserRepository $users, AssignmentRepository $assignments, TahunRepository $tahun,
        LoginAttemptRepository $attempts, LoginLogRepository $loginLogs, ActivityLogRepository $activity);
    public function attempt(string $username, string $password, string $ip, string $ua): array;
        // return ['success'=>bool,'message'=>string]. cek lockout(ip+username, maks 5/15mnt) → verify password_verify
        // → resolveContext → if null: gagal 'role belum valid' → session->regenerate(true) → simpan UserContext ke sesi
        // → clear attempts → log login. Pesan gagal generik 'Username atau password salah.'
    public function check(): bool;               // sesi punya user_context
    public function user(): ?UserContext;        // rekonstruksi dari sesi
    public function logout(string $ip): void;    // log, session->destroy, hapus remember cookie bila ada
    public function resolveContext(int $userId): ?UserContext; // bangun dari users + assignments(tahun aktif)
}
```
- Lockout berbasis `ip+username` (perbaikan M2). Remember-me: OPSIONAL F2 — jika diimplementasikan pakai pola selector+validator (hash di tabel `auth_remember_tokens`), bungkus try/catch agar login tetap jalan bila tabel belum ada (catat di Logger). JANGAN simpan password di cookie.
- resolveContext: ADMIN (level 1) → semua OPD via `OpdRepository`/AssignmentRepository; AUDITOR → daftar OPD dari assignment (role_in_opd='auditor', tahun aktif); PJ_UK/PJ_UP → unit dari assignment. PUBLIC/UNDEFINED → null.

### `Rbac` (Agen C) — filter menu
- `Rbac::menuFor(Role $role): array` — kembalikan tree dari `config/menu.php` yang `roles`-nya memuat `$role->value`.
- `Rbac::roleCanRoute(string $routePath, Role $role): bool` (opsional util).

---

## 6. Helpers global (`src/Support/helpers.php`) — Agen B
Fungsi (semua `function_exists` guard): 
`e($v):string` (htmlspecialchars ENT_QUOTES,'UTF-8') · `url(string $p=''):string` (base_url + p) · `asset(string $p):string` (base_url.'/assets/'.ltrim(p,'/')) · `config(string $k,$d=null)` (Kernel::config()->get) · `session():Session` · `csrf():Csrf` · `csrf_token():string` · `csrf_field():string` · `auth():?UserContext` (Kernel::auth()->user()) · `old(string $k,$d=''):string` · `view(string $t,array $d=[]):Response` (Response::html(Kernel::view()->render(...))) · `partial(string $n,array $d=[]):string` · `component(string $n,array $d=[]):string` (alias partial ke `components/{n}`) · `redirect(string $to):Response` · `active_menu(string $route):string` (kelas 'active' bila uri cocok) · `old_flash()`/`flash_messages()` util flash.

---

## 7. Config

### `config/app.php` (A)
```php
return [
  'name'=>'SIMFONI ARSIP', 'base_url'=>env('BASE_URL','http://localhost:8000'),
  'env'=>env('APP_ENV','production'), 'debug'=>filter_var(env('APP_DEBUG','false'),FILTER_VALIDATE_BOOL),
  'timezone'=>'Asia/Makassar', // WITA
  'session'=>['name'=>'simfoni_session','lifetime'=>(int)env('SESSION_LIFETIME',3600),
              'secure'=>filter_var(env('SESSION_SECURE','false'),FILTER_VALIDATE_BOOL),'samesite'=>'Lax'],
  'uploads'=>['base'=>BASE_PATH.'/storage/uploads'],
];
```
### `config/database.php` (A)
```php
return ['host'=>env('DB_HOST','127.0.0.1'),'port'=>(int)env('DB_PORT',8889),
        'name'=>env('DB_NAME','simfoni'),'user'=>env('DB_USER','root'),
        'pass'=>env('DB_PASS','root'),'charset'=>'utf8mb4'];
```
### `config/routes.php` (Agen E) — format tiap entri:
```php
['method'=>'GET','path'=>'/','handler'=>[\App\Controllers\BerandaController::class,'index'],'name'=>'beranda'],
['method'=>'GET','path'=>'/login','handler'=>[\App\Controllers\AuthController::class,'showLogin'],'name'=>'login.show'],
['method'=>'POST','path'=>'/login','handler'=>[\App\Controllers\AuthController::class,'login'],'csrf'=>true],
['method'=>'POST','path'=>'/logout','handler'=>[\App\Controllers\AuthController::class,'logout'],'auth'=>true,'csrf'=>true],
['method'=>'GET','path'=>'/profil','handler'=>[\App\Controllers\ProfileController::class,'show'],'auth'=>true],
['method'=>'POST','path'=>'/profil','handler'=>[\App\Controllers\ProfileController::class,'update'],'auth'=>true,'csrf'=>true],
['method'=>'GET','path'=>'/ubah-password','handler'=>[\App\Controllers\ProfileController::class,'showChangePassword'],'auth'=>true],
['method'=>'POST','path'=>'/ubah-password','handler'=>[\App\Controllers\ProfileController::class,'changePassword'],'auth'=>true,'csrf'=>true],
// Messaging (JSON, auth):
['method'=>'GET','path'=>'/api/messaging/notifications',[...],'auth'=>true], dst (counts, messages, users)
['method'=>'POST','path'=>'/api/messaging/send',[...],'auth'=>true,'csrf'=>true],
['method'=>'POST','path'=>'/api/messaging/mark-message',[...],'auth'=>true,'csrf'=>true],
['method'=>'POST','path'=>'/api/messaging/mark-notification',[...],'auth'=>true,'csrf'=>true],
['method'=>'POST','path'=>'/api/messaging/mark-all-notifications',[...],'auth'=>true,'csrf'=>true],
// Bantuan (publik):
['method'=>'GET','path'=>'/bantuan/manual',[BantuanController,'manual']],
['method'=>'GET','path'=>'/bantuan/peraturan',[BantuanController,'peraturan']],
// Placeholder untuk semua menu modul yg belum dibangun (master/*, uk/*, up/*, auditor/*, laporan/*) → PlaceholderController@comingSoon dgn meta roles sesuai config/menu.php
```
### `config/rbac.php` (Agen E)
```php
return ['levels'=>[1=>'ADMIN',2=>'AUDITOR',3=>'PJ_UK',4=>'PJ_UP',5=>'PUBLIC']];
```
### `config/menu.php` (Agen E) — sumber tunggal navbar (dari MENU.md). Tiap item:
```php
['label'=>'Beranda','icon'=>'house-fill','route'=>'/','roles'=>['ADMIN','AUDITOR','PJ_UK','PJ_UP','PUBLIC']],
['label'=>'Admin','icon'=>'gear-fill','roles'=>['ADMIN'],'children'=>[
   ['label'=>'Pengaturan','icon'=>'sliders','route'=>'/master/pengaturan','roles'=>['ADMIN']], ...]],
['label'=>'UK','icon'=>'archive-fill','roles'=>['ADMIN','AUDITOR','PJ_UK'],'children'=>[...]],
['label'=>'UP', ...], ['label'=>'Auditor', ...], ['label'=>'Laporan', ...], ['label'=>'Bantuan','roles'=>[...,'PUBLIC'],...],
['label'=>'User','icon'=>'person-circle','roles'=>[...],'children'=>[Login(PUBLIC)/Logout/Profil/Ubah Password]],
```
Petakan SELURUH menu MENU.md dengan label/icon yang sama + route bersih (mis. `master/masterUser.php`→`/master/user`, `UK/evaluasiMandiri.php`→`/uk/evaluasi-mandiri`).

---

## 8. Repositories (`App\Repositories\*`) — Agen D. Semua `__construct(Database $db)`, prepared statements, kembalikan array/`null`/int.
- `UserRepository`: `findByUsername(string):?array`, `findById(int):?array`, `findActiveByUsername(string):?array`, `updateProfile(int $id, array $fields):int`, `updatePassword(int $id, string $hash):int`, `getPhoto(int $id):?string`, `setPhoto(int $id, ?string $file):int`.
- `AssignmentRepository`: `forUser(int $userId, int $tahunId):array` (rows user_opd_assignments + join opd nama), `opdIdsForUser(int,int):array`.
- `TahunRepository`: `active():?array` (row tahun aktif), `activeId():?int`.
- `OpdRepository`: `all():array` (id, nama_opd, singkatan).
- `LevelRepository`: `all():array`, `nameById(int):?string`.
- `LoginAttemptRepository`: `countRecent(string $u,string $ip,int $sec):int`, `record(string $u,string $ip,string $ua):void`, `clear(string $u,string $ip):void`.
- `LoginLogRepository`: `recordLogin(int $uid,string $u,string $ip,string $ua):void`, `recordLogout(int $uid):void`.
- `ActivityLogRepository`: `log(int $uid,string $u,?string $path,string $ip,string $ua,string $sid):void`.
- `PengumumanRepository`: `activeMarquee():array` (judul,konten aktif tampil_marquee, urut prioritas) — query persis seperti `page/footer.php`.
- `MessageRepository`: `inbox(int $uid,int $limit=20):array`, `unreadCount(int $uid):int`, `find(int $id,int $uid):?array`, `markRead(int $id,int $uid):int`, `send(int $from,int $to,string $subj,string $content):int`.
- `NotificationRepository`: `recent(int $uid,int $limit=20):array`, `unreadCount(int $uid):int`, `markRead(int $id,int $uid):int`, `markAllRead(int $uid):int`.

---

## 9. Skema DB yang dipakai (verifikasi ke SCHEMA.sql bila ragu)
- `users`(id, username, password_hash, nama_lengkap, level_id, status['aktif'], photo_profile)
- `levels`(id, nama_level)
- `opd`(id, nama_opd, singkatan, alamat)
- `tahun`(id, nama_tahun, aktif)
- `user_opd_assignments`(id, user_id, opd_id, role_in_opd['auditor'|'penanggungjawab_uk'|'penanggungjawab_up'], up_id, tahun_id)
- `login_attempts`(username, ip_address, user_agent, attempt_time)
- `login_logs`(user_id, username, login_time, logout_time, ip_address, user_agent, status, message)
- `activity_logs`(user_id, username, menu_token, menu_label, module_path, ip_address, user_agent, session_id, access_time)
- `security_logs`(user_id, event_type, event_details, ip_address, user_agent, created_at)
- `pengumuman`(id, judul, konten, status, tampil_marquee, tanggal_mulai, tanggal_selesai, prioritas, created_at)
- `messages`(id, sender_id, recipient_id, subject, content, is_read, created_at) — sender nama via join users
- `notifications`(id, user_id, title, content, is_read, created_at)

---

## 10. Controllers F2 (`App\Controllers\*`) — Agen F. `__construct(Kernel $k)`; method `(Request $req, array $params=[]): Response|string`.
- `AuthController`: `showLogin` (jika sudah login → redirect '/'; render `auth/login`), `login` (validasi, `auth->attempt`, sukses→redirect '/', gagal→flash error+old username→redirect '/login'), `logout` (`auth->logout`, redirect '/login').
- `BerandaController`: `index` (render `beranda/index` dgn data: is_authenticated, user(UserContext), tahun/tahapan aktif via TahunRepository + system context, data peringkat — boleh statik/contoh seperti lama bila sumber DB belum ada, tandai TODO).
- `ProfileController`: `show` (render `auth/profile` data user), `update` (validasi nama/foto; foto via UploadService aman §11; redirect dgn flash), `showChangePassword` (render `auth/change_password`), `changePassword` (validasi current via password_verify, baru min 8 + complexity server-side + confirmed, `users->updatePassword`).
- `MessagingController`: JSON. `notifications`,`messages`,`counts`,`users` (GET); `send`,`markMessage`,`markNotification`,`markAllNotifications` (POST). Owner-scoped queries; sanitasi subject/content saat kirim (strip_tags + trim). Balas `['success'=>bool,...]`.
- `BantuanController`: `manual`,`peraturan` (render statis).
- `PlaceholderController`: `comingSoon` (render `errors/coming_soon` atau halaman sederhana “Modul dalam pengembangan”).

### `UploadService` (`App\Services\UploadService`) — Agen F (dipakai ProfileController)
- `storeProfilePhoto(array $file, int $userId): string` — validasi tipe via `getimagesize`/`finfo` (BUKAN MIME klien); whitelist jpg/png/gif; **selalu re-encode via GD**; nama acak `random_bytes`; simpan ke `config('app.uploads.base').'/profile_photos'`; kembalikan nama file. Throw `RuntimeException` pesan generik bila gagal. (Foto disajikan via FileController di fase berikut; untuk F2 boleh symlink/baca dari storage; cukup simpan dengan aman.)

---

## 11. UI / Templates — Agen H. Aset — Agen G.

### Sumber kebenaran tampilan (BACA file lama ini, tiru persis):
`page/header.php` (shell head+navbar+modal pesan+JS), `page/footer.php` (marquee+footer), `page/beranda.php` (dashboard), `inc/css/simfoni.css` (token+komponen). Lihat juga `UI_BLUEPRINT.md`.

### Agen G — Ekstrak aset (tampilan IDENTIK):
- `public/assets/css/`: `layout.css` (dari `<style>` inline header + bagian layout simfoni.css: wrapper, navbar, header-image, footer, dropdown), `components.css` (avatar system, message items, activity-log, tabs, modal-header gradient, badges), `login.css` (blok login simfoni.css), `dashboard.css` (style inline beranda: hero, simfoni-box, info-card, quickinfo), `marquee.css` (style inline footer), `rhas.css` (blok RHAS simfoni.css). Salin juga `inc/css/simfoni.css`→ boleh dipertahankan utuh sebagai `simfoni.css` dan file lain meng-override; pilih pendekatan paling rapi (hapus duplikasi & path hardcoded). Ganti `url("../../img/..")` → `url("../img/..")` sesuai lokasi baru (`public/assets/css` → `../img`).
- `public/assets/js/`: `clock.js` (jam WITA), `session.js` (countdown sesi — terima nilai awal dari `window.SIMFONI.sessionRemaining`), `messaging.js` (semua fungsi pesan/notifikasi dari header.php — TAPI semua `innerHTML` WAJIB pakai `escapeHtml`, dan `fetch` POST kirim header `X-CSRF-Token: window.SIMFONI.csrf`; endpoint pakai `window.SIMFONI.baseUrl + '/api/messaging/...'`), `dashboard.js` (jam beranda), `app.js` (init umum + definisikan `window.SIMFONI = {baseUrl, csrf, sessionRemaining, isAuth}` di-set dari layout). Hilangkan path `/simfoni/` hardcoded → gunakan `window.SIMFONI.baseUrl`.
- Pastikan tidak ada `<style>`/`<script>` inline tersisa di template (kecuali blok kecil `window.SIMFONI={...}` di layout).

### Agen H — Template:
- `templates/layouts/app.php`: `<!doctype>`…`<head>` (meta, Bootstrap 5.3.3 CSS CDN, Bootstrap Icons **1.11.3**, Roboto, Material Icons, lalu `asset('css/...')` kita), buka `.wrapper` → `<header>` (banner `asset('img/header.jpg')` + `partial('partials/navbar')`) → `<div class="container-fluid"><?= $content ?></div>` → `partial('partials/marquee')` → `partial('partials/footer')`, lalu `partial('partials/messages_modal')` (jika auth), `partial('partials/toast')`, script Bootstrap bundle + `asset('js/app.js')` dll. Definisikan inline kecil `window.SIMFONI={baseUrl:'<?= e(url()) ?>',csrf:'<?= csrf_token() ?>',isAuth:<?= auth()?'true':'false' ?>,sessionRemaining:<?= ... ?>}`. JANGAN sertakan jQuery kecuali terbukti dibutuhkan (bstreeview butuh jQuery → muat HANYA di halaman yang memakainya, bukan global).
- `templates/partials/navbar.php`: render menu dari `Rbac::menuFor(role)` (atau `config('menu')` difilter), tiru markup navbar lama (navbar-dark, dropdown), + ikon pesan/notifikasi (badge) bila auth + info user (avatar/nama, `#session-countdown`, `#tanggal-jam-indo`). href pakai `url($item['route'])`. Escape semua label.
- `templates/partials/marquee.php`: terima `$announcementText` (disuplai layout via PengumumanRepository melalui View global data — atau panggil repo di partial via Kernel). Tiru markup marquee lama, `e()`.
- `templates/partials/footer.php`: copyright + tahun `date('Y')`.
- `templates/partials/messages_modal.php`: modal pesan (tab inbox/compose) seperti header.php.
- `templates/partials/toast.php`: container toast.
- `templates/partials/flash.php`: render `session()->getFlash('error'/'success')` sebagai alert.
- `templates/components/avatar.php`: avatar user (foto atau inisial placeholder), terima nama/foto/ukuran.
- `templates/pages/auth/login.php`: kartu login glassmorphism (tiru `page/auth/login.php` lama bila ada referensi; jika tidak, bangun dari class `.login-*` di simfoni.css), form username/password + `csrf_field()` + `old('username')` + flash error. (Halaman login TIDAK memakai layout app penuh? — di lama login adalah halaman publik. Gunakan layout app tetapi konten = kartu login. Boleh.)
- `templates/pages/auth/profile.php`, `change_password.php`: form aman + csrf + flash.
- `templates/pages/beranda/index.php`: dashboard — varian publik (hero, quickinfo, tabel peringkat contoh, chart) & varian terautentikasi (welcome card, kartu tahun/tahapan, aksi cepat) — tiru `page/beranda.php`, pindahkan `<style>`→dashboard.css & `<script>`→dashboard.js, escape data.
- `templates/pages/errors/{404,403,419,500,coming_soon}.php`: halaman error sederhana berlayout (atau minimal), bahasa Indonesia.
- `templates/pages/bantuan/{manual,peraturan}.php`: statis sederhana.

---

## 12. Definition of Done (diverifikasi fase Verify)
- `php -l` lulus untuk SEMUA file `.php`.
- `php -S` boot tanpa fatal; `GET /` (publik) menghasilkan HTML berisi `.wrapper`+navbar+marquee+footer; `GET /login` menampilkan kartu login; rute terproteksi tanpa sesi → redirect `/login`; POST tanpa CSRF → ditolak.
- Tidak ada `$e->getMessage()` ke klien; tidak ada `<style>`/`<script>` inline besar di template; tidak ada `/simfoni/` hardcoded di aset/template.
- Semua simbol yang dirujuk (kelas/method/helper) terdefinisi (tanpa undefined).
