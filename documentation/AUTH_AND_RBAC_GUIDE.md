# Panduan Autentikasi & Autorisasi (`db_sdnportalapps`)

## 1. Konfigurasi Environment (`.env`)
Pastikan variabel berikut terisi dengan benar pada `.env`:
- `DB_CONNECTION=pqsql_db_sdnportalapps` (PostgreSQL default) atau `sqlsrv_db_sdnportalapps` (SQL Server)
- **PostgreSQL (`pqsql_db_sdnportalapps`)**: `PGSQL_DB_HOST`, `PGSQL_DB_PORT`, `PGSQL_DB_USERNAME`, `PGSQL_DB_PASSWORD`, `PGSQL_DB_CHARSET`, `PGSQL_DB_SCHEMA`, `PGSQL_DB_SSLMODE`, `PGSQL_SDNPORTALAPPS_DB_DATABASE=db_sdnportalapps`
- **SQL Server (`sqlsrv_db_sdnportalapps`)**: `SQLSRV_DB_HOST`, `SQLSRV_DB_PORT`, `SQLSRV_DB_USERNAME`, `SQLSRV_DB_PASSWORD`, `SQLSRV_DB_ENCRYPT`, `SQLSRV_DB_TRUST_SERVER_CERTIFICATE`, `SQLSRV_SDNPORTALAPPS_DB_DATABASE=db_sdnportalapps`
- Opsional LDAP Active Directory: `LDAP_HOST`, `LDAP_PORT`, `LDAP_BASE_DN`, `LDAP_TIMEOUT`, `LDAP_BIND_DN`, `LDAP_BIND_PASSWORD`

## 2. Koneksi & Tabel yang Digunakan
Semua proses autentikasi (`config/auth.php` -> `App\Models\Rbac\User`) dan autorisasi mengarah ke database **`db_sdnportalapps`** melalui koneksi aktif **`pqsql_db_sdnportalapps`** (`config/database.php`, default PostgreSQL; koneksi SQL Server `sqlsrv_db_sdnportalapps` tetap tersedia untuk skrip/migration/seeder `sql_server`) tanpa prefix `spatie_`:
- Tabel user: `users` (`App\Models\Rbac\User`, dengan morph alias `'App\Models\User'` via `Relation::morphMap`)
- Tabel Spatie RBAC (`config/permission.php`):
  - `roles` (`App\Models\Rbac\Role`)
  - `permissions` (`App\Models\Rbac\Permission`)
  - `model_has_permissions`
  - `model_has_roles`
  - `role_has_permissions`
- Skrip DDL autentikasi & RBAC tersedia untuk PostgreSQL di [db_sdnportalapps_auth_rbac_ddl.sql](../database/sql/sql_postgree/01_core_rbac_logging/db_sdnportalapps_auth_rbac_ddl.sql) dan SQL Server di [db_sdnportalapps_auth_rbac_ddl.sql](../database/sql/sql_server/01_core_rbac_logging/db_sdnportalapps_auth_rbac_ddl.sql).
- Skrip SQL RBAC Cardstock (App `cardstock` & Master Cardstock di App `master` + assign `super admin`) tersedia untuk PostgreSQL di [db_sdnportalapps_cardstock_rbac_seed.sql](../database/sql/sql_postgree/01_core_rbac_logging/db_sdnportalapps_cardstock_rbac_seed.sql) dan SQL Server di [db_sdnportalapps_cardstock_rbac_seed.sql](../database/sql/sql_server/01_core_rbac_logging/db_sdnportalapps_cardstock_rbac_seed.sql) (`CardstockRbacSeeder`).
- Skrip SQL RBAC App `setting` (`account`, `account-security`, `ui-templating` + assign `super admin`) tersedia untuk PostgreSQL di [db_sdnportalapps_setting_rbac_seed.sql](../database/sql/sql_postgree/01_core_rbac_logging/db_sdnportalapps_setting_rbac_seed.sql) dan SQL Server di [db_sdnportalapps_setting_rbac_seed.sql](../database/sql/sql_server/01_core_rbac_logging/db_sdnportalapps_setting_rbac_seed.sql) (`SettingRbacSeeder`).
- Skrip SQL RBAC Master HR (`cabang`, `departemen`, `jabatan`, `karyawan` + pivot `users_karyawan` `1 User = 1 Karyawan`) tersedia untuk PostgreSQL di [db_sdnportalapps_master_hr_rbac_seed.sql](../database/sql/sql_postgree/01_core_rbac_logging/db_sdnportalapps_master_hr_rbac_seed.sql) dan SQL Server di [db_sdnportalapps_master_hr_rbac_seed.sql](../database/sql/sql_server/01_core_rbac_logging/db_sdnportalapps_master_hr_rbac_seed.sql) (`MasterHrRbacSeeder`).

## 3. Alur Login & Logout (`AuthFacade` -> `AuthService`)
- **Login Page** (`GET /login`): Menampilkan template **2-Column Split Curtain** (`resources/views/auth/login.blade.php`).
- **Submit Login** (`POST /login`):
  - Diproses melalui **3-Tier Services Pipeline** (`AuthFacade::execute('login', ...)`), sehingga setiap percobaan login (sukses, gagal 401, maupun rate-limit 429) otomatis tercatat ke tabel `log_services` (password disamarkan `***REDACTED***`).
  - Email `@sdn.id`: diverifikasi ke LDAP Active Directory melalui `LdapAuthService`, lalu dicek keberadaannya di `db_sdnportalapps.users`.
  - Non-`@sdn.id`: diverifikasi menggunakan `email` atau `username` + `password` di `db_sdnportalapps.users`.
  - Rate limiting aktif: 5 kali gagal dalam 60 detik akan memblokir sementara.
  - Mendukung request AJAX (`public/assets/js/auth.js`) untuk animasi tirai sebelum redirect.
- **Logout** (`POST /logout`): Diproses melalui `AuthFacade::execute('logout')` (tercatat di `log_services`), mengakhiri sesi, dan mengarahkan kembali ke halaman login.

## 4. Alur Lupa Password & Reset Password (3 Tahap)
Fitur pemulihan kata sandi di [ForgotPasswordController.php](../app/Http/Controllers/Auth/ForgotPasswordController.php) berjalan tanpa tabel database tambahan (OTP disimpan ter-hash di `Cache` selama 10 menit):
1. **Input Email / Username (`GET /forgot-password`, `POST /forgot-password`)**:
   - Mencari user pada `db_sdnportalapps.users` berdasarkan `email` atau `username`.
   - Akun `@sdn.id` tidak diproses secara lokal karena password dikelola melalui Active Directory (`Ctrl + Alt + Del` / IT Administrator).
   - Mengirim OTP 6-digit via `Mail` (fallback dicatat ke `storage/logs/laravel.log` jika mailer gagal).
2. **Verifikasi OTP (`GET /forgot-password/otp`, `POST /forgot-password/otp`, `POST /forgot-password/otp/resend`)**:
   - Input 6-box OTP divalidasi melalui `checked_verifyOTP()` dengan pembatasan percobaan (maks. 5 kali salah per `email|ip`).
   - Tersedia tombol kirim ulang OTP setelah hitung mundur 90 detik di `auth.js`.
3. **Set Password Baru (`GET /reset-password`, `POST /reset-password`)**:
   - Hanya dapat diakses jika `password_reset_email` dan `password_reset_verified` valid di sesi.
   - Memperbarui password user (min. 8 karakter + konfirmasi) di `db_sdnportalapps.users`, lalu menghapus sesi reset dan mengarahkan kembali ke halaman login.

## 5. Penggunaan & Standar Format Autorisasi Aplikasi
- **App Launcher Netral (`GET /` & `GET /applauncher`) & App Entry Points per App (`/master`, `/workspace`, `/cardstock`, `/monitoring`, `/setting`)**:
  Route `applauncher.index` (`AppLauncherController@index`) hanya menggunakan middleware `auth` agar setiap user yang berhasil login selalu memiliki landing page yang aman tanpa terkena `403`. Setiap App memiliki route root entry point sendiri di dalam `Route::prefix('<app>')` (`master.entry`, `workspace.entry`, `cardstock.entry`, `monitoring.entry`, `setting.entry` → `AppLauncherController@appEntry`) yang menyaring section & modul sesuai permission `.view` user melalui `App\Support\Navigation\AppLandingResolver::catalog()`. Bila user hanya memiliki **1 modul** pada App tersebut, sistem langsung mengarahkan (**auto-redirect**) ke modul tersebut; bila **≥ 2 modul**, merender `resources/views/entry/app_entry.blade.php` (dengan label header `AppLauncherController:appEntry`); dan bila **0 modul**, mengembalikan `403 [Autorisasi Aplikasi]`. Seluruh tautan utama App pada `#sidebarRail`, dropdown *Switch Module*, dan kartu `/applauncher` diarahkan langsung ke `AppLandingResolver::entryUrl('<app>')`.
  ```text
  Login
   └─▶ GET / ──(302)──▶ GET /applauncher (AppLauncherController::index, middleware: auth)
         └─▶ Klik App / Akses Langsung GET /<app> (<app>.entry, defaults appKey)
               └─▶ AppLauncherController::appEntry($request, $appKey)
                     ├─ App tidak ada di AppLandingResolver::catalog() ──▶ 404 Not Found
                     ├─ AppLandingResolver::accessibleSectionsFor($user, $appKey)
                     │    (filter per permission `.view` & buang section kosong)
                     ├─ 0 modul terizinkan  ──▶ 403 [Autorisasi Aplikasi]
                     ├─ 1 modul terizinkan  ──▶ 302 Auto-Redirect langsung ke URL modul tersebut
                     └─ ≥2 modul terizinkan ──▶ Render resources/views/entry/app_entry.blade.php
                           └─▶ Klik Kartu Modul ──▶ GET /<app>/<module> (->can('<app>.<module>.view'))
  ```
- **Standar Penjagaan Sidebar Modul Menu & Judul Section (`resources/views/layouts/partials/sidebar.blade.php`)**:
  - Setiap item menu dan anak submenu pada seluruh App (`master`, `workspace`, `cardstock`, `monitoring`, `setting`, serta App baru) **WAJIB** mencantumkan key `'permission' => '<app>.<module>.view'` (kecuali `App Launcher`).
  - **Auto-Hide Judul Section Kosong**: Loop render `$sidebarMenu['sections']` menyaring `$visibleSectionItems` (termasuk anak submenu) melalui `$canAppPerm(...)` sebelum merender `<div class="sidebar-section">`. Jika tidak ada item yang boleh diakses dalam satu section, judul section (`section_title`) otomatis disembunyikan (`@continue(empty($visibleSectionItems))`).
  - **Checklist Penambahan App / Modul Fitur Baru**: (1) Daftarkan izin `.view` di `$appPermissionsMap['<app_slug>']`, (2) Daftarkan metadata App, section, & modul di `AppLandingResolver::catalog()` beserta route `GET /` di dalam `Route::prefix('<app_slug>')` (`<app_slug>.entry` → `AppLauncherController@appEntry`) dan gunakan `AppLandingResolver::entryUrl('<app_slug>')` pada `#sidebarRail`, *Switch Module*, *App Launcher Quick Access*, dan `/applauncher`, (3) Pasang key `'permission'` pada seluruh item & submenu di `case '<app_slug>':` (ikon App baru di `$railMenu` diletakkan di atas `Monitoring`), serta (4) Cocokkan dengan `->can(...)` pada route `[FE - PAGE]` di `routes/web.php`.
- **Route Middleware (`->can('PERMISSION_APPLICATION')`)**:
  Berlaku untuk seluruh App, Module, dan Fitur (lookup ke `users`, `roles`, `permissions`, `model_has_roles`, `role_has_permissions`, `module`, `app`):
  ```php
  Route::get('/master/users', [UsersController::class, 'index'])
      ->can('master.users.view')
      ->name('master.users');
  ```
- **Jenis-Jenis Format Autorisasi Aplikasi**:
  - **Module Action (`<app>.<module>.{action}`)**: `view`, `create`, `update`, `delete`, `manage`, `permission`, `send` (contoh: `workspace.kanban-project.view`, `workspace.kanban-project.create`, `master.users.update`).
  - **Module Feature Action (`<app>.<module>.<feature>.{action}`)**: contoh `workspace.kanban-project.kanban-board.view`, `workspace.kanban-project.calendar-timeline.view`, `workspace.kanban-project.role-permission.manage`, `workspace.documentation.brd.view`.
  - Pada halaman **Master → Permissions** (`resources/views/master/permission/index.blade.php`), modal Add/Edit menyediakan **Permission Format Builder** (toggle mode *Module Action* vs *Feature Action*, dropdown preset action + input custom bebas, normalisasi slug, *live preview*, dan auto-parse saat Edit).
- **Blade Directive**:
  ```blade
  @role('super admin')
      ...
  @endrole

  @can('master.users.view')
      ...
  @endcan
  ```
- Role `'super admin'` otomatis memiliki seluruh permission melalui `Gate::before` di `app/Providers/AppServiceProvider.php`.

## 6. Active Authorization Matrix (`/master/active-authorization`)
- **Controller & Service**: `App\Http\Controllers\Master\ActiveAuthorizationController` -> `ActiveAuthorizationFacade` -> `ActiveAuthorizationService` (`get_filters()`, `get_data()`).
- **Basis Query**: Relasi `users -> model_has_roles (model_type = App\Models\User) -> roles -> role_has_permissions -> permissions -> module -> app (is_active = 1)`, dengan filter **User** (termasuk shortcut *User Saya*), **Role**, **App Aktif**, dan **Search**.
- **Tampilan (`resources/views/master/active-authorization/`)**:
  - 3 summary card distinct (**App Aktif Digunakan**, **Role Aktif Digunakan**, **Permission Aktif Digunakan** terkelompok per prefix).
  - 3 grafik **Chart.js 4.4** (`Permission Aktif per App`, `User & Permission per Role`, `Top 10 Module`).
  - Tabel matriks detail terpaginasi (`User`, `Role`, `App`, `Module`, `Permission`).

## 7. Autorisasi App Master (`master.<module>.<fiture>`)
- **SQL Seed**: `database/sql/sql_postgree/01_core_rbac_logging/db_sdnportalapps_master_modules_permissions_seed.sql` & `database/sql/sql_server/01_core_rbac_logging/db_sdnportalapps_master_modules_permissions_seed.sql` mendaftarkan App `master` beserta module & permission (`view`, `create`, `update`, `delete`, `permission`).
- **Implementasi UI & Route**:
  - Route `[FE - PAGE]` Master di `routes/web.php` dijaga dengan `->can('master.<module>.{view|permission}')`.
  - Menu sidebar Master di `resources/views/layouts/partials/sidebar.blade.php` memakai `'permission' => 'master.<module>.view'`.
  - Tombol aksi **Add**, **Edit**, **Delete**, dan **Permissions** di `resources/views/master/{role,permission,module,app,users}/{index,index_async}.blade.php` dibungkus `@can('master.<module>.{create|update|delete|permission}')`.

## 8. Penanganan Error 403 (`[Autorisasi Aplikasi]`)
- `bootstrap/app.php` mengekstrak permission/role yang dibutuhkan dari `UnauthorizedException` (Spatie) atau middleware route (`can:`, `Authorize:`, `permission:`, `role:`, `role_or_permission:`) dan menyusun pesan:
  `[Autorisasi Aplikasi] Anda tidak memiliki hak akses '<permission>' untuk tindakan ini.`
- Untuk request AJAX/JSON, response 403 menyertakan `auth_scope: 'application'` dan `required_permissions`.
- Untuk request halaman HTML, `resources/views/errors/403.blade.php` menampilkan pesan error serta badge `Izin yang dibutuhkan:` di dalam kotak **Informasi Hak Akses**.

## 9. Contoh Kasus Penggunaan Autorisasi Aplikasi (Global RBAC)
1. **Proteksi Halaman & Section Async di `routes/web.php` (Contoh: Kanban Project)**:
   ```php
   // [FE - PAGE]
   Route::get('/workspace/kanban-project', [KanbanProjectController::class, 'index'])
       ->can('workspace.kanban-project.view')
       ->name('workspace.kanban-project');

   // [FE - ASYNC]
   Route::get('/workspace/kanban-project/kanban-board-async', [KanbanProjectController::class, 'kanbanBoardAsync'])
       ->can('workspace.kanban-project.kanban-board.view')
       ->name('workspace.kanban-project.kanban-board.async');

   Route::get('/workspace/kanban-project/timeline-async', [KanbanProjectController::class, 'timelineAsync'])
       ->can('workspace.kanban-project.calendar-timeline.view')
       ->name('workspace.kanban-project.timeline.async');
   ```
   - **Skenario**: User memiliki role dengan izin `workspace.kanban-project.view` dan `workspace.kanban-project.kanban-board.view`, tetapi **tidak** memiliki `workspace.kanban-project.calendar-timeline.view`.
   - **Hasil**: User tetap dapat membuka `/workspace/kanban-project` dan melihat tab **Kanban Board**, tetapi saat membuka tab **Calendar & Timeline** server mengembalikan status `403` dengan pesan `[Autorisasi Aplikasi] Anda tidak memiliki hak akses 'workspace.kanban-project.calendar-timeline.view' untuk tindakan ini.`.
2. **Proteksi Tombol Aksi di Blade**:
   ```blade
   @can('workspace.kanban-project.create')
       <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProjectModal">Add Project</button>
   @endcan
   ```
