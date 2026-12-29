# SDN Portal Apps (`sdnportalapps`)

**SDN Portal Apps** adalah platform portal enterprise terpadu berbasis **Laravel 12** (`PHP ^8.2`) yang menyatukan ekosistem aplikasi internal SDN — mulai dari **Workspace Project & Documentation CMS**, **Master Enterprise (RBAC & HR)**, **Cardstock**, hingga **Infrastructure Monitoring & System Audit Logs** — dalam satu portal autentikasi tunggal dengan dukungan **dual-engine database** (**PostgreSQL** & **SQL Server**) pada database **`db_sdnportalapps`**.

---

## Ringkasan Ekosistem Aplikasi

| App / Modul | Prefix Route | Deskripsi & Fitur Utama |
| :--- | :--- | :--- |
| **App Launcher & App Entry Points** | `/applauncher`, `/master`, `/workspace`, `/cardstock`, `/monitoring`, `/setting` | Pintu masuk utama setelah login (`/applauncher`, bebas autorisasi modul, hanya `auth`) serta **App Entry Point** kanonis per App via `AppLauncherController::appEntry` & `AppLandingResolver::catalog()` (auto-redirect langsung bila user hanya punya 1 modul, render kartu launcher bila ≥ 2 modul, dan `403` bila 0 modul). |
| **Workspace** | `/workspace/*` | Manajemen portofolio proyek & sprint: **Kanban Project** (5 tab async), **Kanban Task** (11 section tab: Board, List, Portofolio Dashboard, Sprint Analytics, Timeline, Documentation, Teams, Whiteboard, Setting, GitHub Stream, Overview), **Calendar & Timeline** (Gantt & Unified Scheduler), **Teams**, **Master SLA Tier**, **Whiteboard**, **Messages**, dan **Documentation Suite & Unified CMS Studio** (`BRD`, `FSD`, `PRD`, `ERD`, `Blueprints`, `Tracking Version`, `Document Templates`, `Comments`). |
| **Master Enterprise** | `/master/*` | Pusat tata kelola **Global RBAC** (`App → Module → Permission`, `Role`, `Users`, `Active Authorization Matrix`), **Master Workspace** (`SLA Tier` & dropdown **Project RBAC**: `Project Role`, `Project Module`, `Project Permission`, `Project Auth Matrix`), **Master HR & Organisasi** (`Cabang` + Geo Map Leaflet, `Departemen`, `Jabatan`, `Karyawan` 29 kolom + DOM search cabang & `1 User = 1 Karyawan` + `Multi-Cabang`, `Status Karyawan`, `Branch Region`, `Status Kawin`), serta **Master Cardstock** (`Items`, `Categories`, `Opening Balances`). |
| **Cardstock** | `/cardstock/*` & `/master/cardstock/*` | Operasional gudang live DB: **Quantum Barcode & Camera Terminal (IN/OUT)** (1× konfirmasi langsung valid + Riwayat Scan Operator Read-Only Hari Ini), **Dashboard Inventory** (6 KPI Horizontal Overflow Slider + Grouped Per SKU `Kar/Pack/Pcs` + Export CSV anti formula-injection), **Manage Data Scan** (Grouped Per Cabang, Edit Qty/UoM optimistic lock `version`, **Hard Delete** permanen tercatat di `cardstock_counting_audit_trails`), **Log Mutasi Stok**, dan **Master Cardstock** (`Items & Multi-Barcode`, `Kategori Kegiatan & Rules`, `Saldo Awal Bulan` dengan Hard Delete penuh tanpa `SoftDeletes`), dengan scope akses cabang via `CardstockScopeService`. |
| **Monitoring & Logs** | `/monitoring/*` | Pemantauan infrastruktur produksi terisolasi (`db_monitoring` & `db_logging`): **Dashboard**, **Architecture & DB Map** (`/monitoring/architecture`, auto-discovery live 5 koneksi domain, Models, Relasi Intra/Cross-DB, & Services Pipeline), **Servers**, **API Traffic Tester**, **Database Explorer** (`SP Collector` multi-DB + export `.xlsx`), **Domains & SSL Scanner**, serta **System Audit Logs** (`Log Model`, `Log Services`, `Log Login` + Chart.js). |
| **Setting** | `/setting/*` | Pengaturan akun & tampilan dinamis: **Account Information** (`username` & `email` read-only, upload avatar ke disk `uploadapp` via `/media/avatar`), **Account Security** (ubah password & riwayat login dari `log_logins`), serta **UI View Templating** (warna latar, font, & warna font Secondary Sidebar per `App`). |

---

## Arsitektur Core Sistem

### 1. 3-Tier Services Pipeline
Seluruh logika bisnis — baik operasi baca (`get_*`) maupun mutasi (`store`, `update`, `destroy`, `login`, `logout`, dll.) — berjalan melalui **3-Tier Services Pipeline**:

```text
Controller (0-Query HTTP Interface)
   └─▶ Tier 1: Facade Pipeline (app/Services/{Domain}Services/FaceCade/*Facade.php)
          └─▶ Tier 2: Processing Pipeline (ProcessSync / ProcessAsync + PipelineContext)
                 └─▶ Tier 3: Business Class (app/Services/{Domain}Services/BusinessClass/*Service.php)
                        └─▶ Model + Mandatory Observer (Dual Audit Logging)
```

- **0-Parameter Business Methods**: Seluruh method bisnis pada Tier 3 tidak menerima parameter langsung; seluruh input diambil lewat `$this->payload()` / `$this->getPayloadValue('key', $default)`.
- **Pemisahan Read vs Mutasi**: Method read-only memakai prefix `get_*` dengan `recordLog: false`, sedangkan method mutasi memakai default `recordLog: true` untuk mencatat `transaction_id`, `service_name` (*Late Static Binding* `static::class`), `method_name`, dan `payload` ke tabel **`log_services`**.

### 2. 0-Query Controller & Pemisahan Route FE vs BE
- Setiap menu memiliki controller modular di `app/Http/Controllers/{App}/{Menu}Controller.php` yang terpisah secara visual antara **`SECTION: VIEW / CLIENT FE`** dan **`SECTION: SERVICE / SERVER BE`**, lengkap dengan PHPDoc & anotasi `@route`.
- Pada `routes/web.php`, routing dipisahkan tanpa `Route::prefix(...)` menjadi:
  - **`SECTION FE`** (`[FE - PAGE]` + `[FE - ASYNC]`): dilindungi `->can('<app>.<module>.<action>')` (Global RBAC) atau `->middleware('project.can:<slug>')` (Per-Project RBAC).
  - **`SECTION BE` (`api-data`)**: endpoint mutasi (`POST`/`PUT`/`PATCH`/`DELETE`) di bawah middleware `auth`.

### 3. Mandatory Model Observer & Dual Audit Logging
- Setiap Model domain (`app/Models/{Cardstock,Hr,Logging,Monitoring,Rbac,Setting,Workspace}/`) wajib memiliki Observer (`app/Observers/{Domain}/{Model}Observer.php`) yang terdaftar di `AppServiceProvider::boot()`.
- Menggunakan trait `App\Traits\Auditable` untuk mencatat perubahan data (`old_values`, `new_values`, `transaction_id`) ke **`log_models`**, melengkapi **`log_services`** dan **`log_logins`**.

### 4. Autentikasi Hybrid & Autorisasi 2 Lapisan
- **Hybrid Auth**: Akun berakhiran `@sdn.id` diautentikasi ke **LDAP Active Directory** (`LdapAuthService`), sedangkan akun non-`@sdn.id` diautentikasi lokal di `db_sdnportalapps.users` (dilengkapi rate limiting 5x/60 detik dan pemulihan password 3 tahap berbasis OTP 6-digit).
- **Lapisan 1 — Autorisasi Aplikasi (Global RBAC)**: Berbasis `spatie/laravel-permission` dengan hierarki **`App → Module → Permission`** (`<app>.<module>.{action}` & `<app>.<module>.<feature>.{action}`) serta aturan **`1 User = 1 Role`**. Role `super admin` mendapat akses penuh via `Gate::before`.
- **Lapisan 2 — Autorisasi Project Workspace (Per-Project RBAC)**: Khusus App Workspace per `project_id` menggunakan `workspace_project_roles`, `workspace_project_module`, `workspace_project_permissions`, `workspace_project_role_has_permission`, dan `workspace_project_model_has_role`, dijaga melalui `ProjectAuthorizationService`, middleware `project.can:...`, serta Blade directive `@canPermissionInProject`.
- **Pemisahan Error 403**: Pesan error 403 dipisahkan tegas antara `[Autorisasi Aplikasi]` dan `[Autorisasi Project]` baik untuk halaman HTML (`resources/views/errors/403.blade.php`) maupun respons AJAX JSON.

### 5. Frontend Async Pattern & UI Standards
- Menggunakan pola shell `index.blade.php` + partial `index_async.blade.php` yang dimuat via helper generik **`AppApi`** (`public/assets/js/api-client.js`: `AppApi.loadHtml`, `AppApi.bindCrud`, `AppApi.get/post/put/delete`).
- Tampilan autentikasi & pemulihan akun memakai template **Enterprise 2-Column Split Curtain** bertema **SDN Portal Apps** (`auth.js`), splash screen tirai (`splash_screen.js`), serta notifikasi & konfirmasi global berbasis **SweetAlert2** (`window.showAppToast`, `window.appConfirm`, `window.appAlert`).

---

## Tech Stack

- **Backend**: PHP `^8.2`, Laravel `^12.0`, Spatie Laravel Permission `^6.25`
- **Database (Dual-Engine)**:
  - **PostgreSQL** (`pqsql_db_sdnportalapps` — koneksi default aktif)
  - **SQL Server** (`sqlsrv_db_sdnportalapps` — terisolasi untuk skrip/migration/seeder `sql_server`)
- **Frontend**: Blade Templates, Bootstrap 5.3, jQuery 3.7, FontAwesome 6, SweetAlert2, Chart.js 4.4, TinyMCE 6 (CMS Studio), Leaflet (Geo Map Cabang), Vite 7 + Tailwind CSS v4

---

## Struktur Direktori Utama

```text
sdnportalapps/
├── .agents/rules/             # Standar aturan pengembangan & arsitektur Agent AI
├── .ai/brain/                 # Catatan pola arsitektur, async view, dan auth/DB
├── app/
│   ├── Console/Commands/PipelineServices/  # CLI generator & runner 3-Tier Pipeline
│   ├── Exports/Monitoring/    # Export native XLSX (MonitoringDatabaseXlsxExport)
│   ├── Http/Controllers/      # Controller modular per App (Auth, Cardstock, Entry, Master, Monitoring, Setting, Workspace)
│   ├── Models/                # Model dikelompokkan per domain data (Cardstock, Hr, Logging, Monitoring, Rbac, Setting, Workspace)
│   ├── Observers/             # Mandatory Observer per domain (Cardstock, Hr, Monitoring, Rbac, Setting, Workspace) + BaseAuditObserver
│   ├── Services/              # Core Pipeline + {Auth,Cardstock,Master,Monitoring,Setting,Workspace}Services
│   ├── Support/               # Database runners, Navigation (AppLandingResolver), & DateTime (AppDateTime)
│   └── Traits/                # Auditable trait untuk log_models
├── config/                    # database.php (dual-engine), app.php (Asia/Jakarta), permission.php, auth.php
├── database/
│   ├── migrations/            # sql_postgree/ & sql_server/
│   ├── seeders/               # sql_postgree/ & sql_server/
│   └── sql/                   # Skrip SQL terstruktur per domain (01_core_rbac_logging s.d. 10_cardstock)
├── documentation/             # BRD, FSD, ERD, Flowchart, Implementation Plans, & Guides
├── public/assets/             # CSS, JS (api-client.js, auth.js), & self-hosted vendor (bootstrap, sweetalert2, flatpickr)
├── resources/views/           # View modular per App/Menu + layouts & auth
└── routes/                    # web.php (SECTION FE & SECTION BE api-data) & auth.php
```

---

## Instalasi & Menjalankan Secara Lokal

### 1. Prasyarat
- PHP `>= 8.2` (ekstensi `pdo_pgsql` dan/atau `pdo_sqlsrv`, `zip`, `ldap` opsional)
- Composer & Node.js / npm
- PostgreSQL dan/atau Microsoft SQL Server dengan database **`db_sdnportalapps`**

### 2. Clone & Install Dependency
```bash
git clone https://github.com/irsjrhr/sdnportalapps.git
cd sdnportalapps
composer install
npm install
```

### 3. Konfigurasi Environment (`.env`)
Salin `.env.example` menjadi `.env`, generate application key, lalu sesuaikan koneksi database:
```bash
cp .env.example .env
php artisan key:generate
```

Contoh konfigurasi inti `.env`:
```env
APP_NAME='SDN Portal Apps'
APP_URL=http://localhost

# Koneksi default (Modular Monolith — 5 Koneksi Domain PostgreSQL)
DB_CONNECTION=db_core

# PostgreSQL
PGSQL_DB_HOST=127.0.0.1
PGSQL_DB_PORT=5432
PGSQL_DB_USERNAME=postgres
PGSQL_DB_PASSWORD=
PGSQL_DB_SCHEMA=public

# 5 Database Domain Terpisah (Database-per-Bounded-Context)
PGSQL_CORE_DB_DATABASE=db_sdnportalapps
PGSQL_CARDSTOCK_DB_DATABASE=db_sdn_cardstock
PGSQL_WORKSPACE_DB_DATABASE=db_sdn_workspace
PGSQL_MONITORING_DB_DATABASE=db_sdn_monitoring
PGSQL_LOGGING_DB_DATABASE=db_sdn_logging
```

### 4. Migrasi & Seeding Database (Dual-Engine)
> Jalankan hanya pada environment yang sesuai dan hindari menjalankan migrasi otomatis ke produksi tanpa review.

- **PostgreSQL (5 Koneksi Domain — `database/sql/sql_postgree/{01_db_core,02_db_workspace,03_db_monitoring,04_db_cardstock,05_db_logging}/`)**:
  ```bash
  php artisan migrate --path=database/migrations/sql_postgree
  php artisan db:seed --class=Database\\Seeders\\sql_postgree\\SqlPostgreeDatabaseSeeder
  ```
- **SQL Server (Dual-Engine)**:
  ```bash
  php artisan migrate --path=database/migrations/sql_server --database=sqlsrv_db_sdnportalapps
  php artisan db:seed --class=Database\\Seeders\\sql_server\\SqlServerDatabaseSeeder
  ```

### 5. Jalankan Aplikasi
```bash
php artisan serve
npm run dev
```

---

## Artisan CLI — 3-Tier Services Pipeline

Generator & runner resmi di `app/Console/Commands/PipelineServices/`:

```bash
# Membuat Facade & Business Service baru
php artisan services:make-facecade-class {domain} {name}
php artisan services:make-business-class {domain} {name}

# Menjalankan Facade / Pipeline worker dari CLI
php artisan services:run-facecade {facade} {method} [--payload=] [--async]
php artisan services:run-pipeline {worker} {method} [--payload=] [--async]
```

---

## Dokumentasi Internal

Dokumentasi lengkap tersedia di direktori proyek:
- [Indeks Dokumentasi Proyek](documentation/README.md)
- [Panduan Autentikasi & RBAC (`db_sdnportalapps`)](documentation/AUTH_AND_RBAC_GUIDE.md)
- [Panduan Project-Level Workspace Authorization](documentation/WORKSPACE_PROJECT_AUTHORIZATION_GUIDE.md)
- [Panduan Relasi Master HR (`users_karyawan` & `karyawan_cabang`)](documentation/MASTER_HR_RELATIONSHIP_GUIDE.md)
- [BRD](documentation/BRD.md) | [FSD](documentation/FSD.md) | [ERD](documentation/ERD.md) | [Flowchart](documentation/FLOWCHART.md)
- [Standar Pengembangan & Rules](.agents/rules/general_standards.md) | [Services Pipeline](.agents/rules/services_pipeline.md) | [Architecture Patterns](.ai/brain/ARCHITECTURE_PATTERNS.md)
