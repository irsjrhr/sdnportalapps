# Dokumentasi SDN Portal Apps (`sdnportalapps`)

> **Repository**: `https://github.com/irsjrhr/sdnportalapps.git` | **Folder**: `sdnportalapps` | **Arsitektur DB**: Modular Monolith 5 Koneksi Domain (`db_core` → `db_sdnportalapps`, `db_cardstock` → `db_sdn_cardstock`, `db_workspace` → `db_sdn_workspace`, `db_monitoring` → `db_sdn_monitoring`, `db_logging` → `db_sdn_logging`) | **Segregasi SQL PostgreSQL**: `database/sql/sql_postgree/{01_db_core,02_db_workspace,03_db_monitoring,04_db_cardstock,05_db_logging}/`

Aplikasi portal & manajemen proyek internal SDN berbasis Laravel 12 dengan arsitektur modular per menu, database utama **`db_sdnportalapps`**, serta autentikasi LDAP `@sdn.id`/lokal dan RBAC Spatie.

## Daftar Modul & Menu
0. **App Launcher, App Entry Points & Auth Portal** (`/login`, `/applauncher`, `/master`, `/workspace`, `/cardstock`, `/monitoring`, `/setting`)
   - Halaman login & pemulihan akun (`forgot-password`, `otp`, `reset-password`) menggunakan template **2-Column Split Curtain** bertema **SDN Portal Apps** dengan 4 slide showcase ekosistem portal (App Launcher & Master HR/RBAC, Workspace & Documentation CMS, Cardstock Terminal, serta Infrastructure Monitoring & Audit Logs), metadata HTML/OpenGraph terpadu, serta splash screen `SDN PORTAL APPS`.
   - Pintu masuk utama aplikasi (`applauncher.index`, `/applauncher`) bebas dari autorisasi modul (`auth` saja) sebagai tujuan default setelah login; menampilkan card & quick-links aplikasi yang difilter sesuai hak akses user.
   - Setiap App memiliki **App Entry Point** kanonis (`GET /master`, `/workspace`, `/cardstock`, `/monitoring`, `/setting` → `AppLauncherController::appEntry`) yang menyaring section & modul sesuai permission `.view` user via `AppLandingResolver::catalog()` (**0 modul** → `403`, **1 modul** → auto-redirect langsung ke modul tersebut, **≥ 2 modul** → render `resources/views/entry/app_entry.blade.php` dengan badge `AppLauncherController:appEntry`), selaras dengan auto-hide section header pada `sidebar.blade.php`.
1. **Workspace** (`/workspace/*`)
   - `dashboard`, `kanban-project` (tab: `Kanban Board`, `Board & List View`, `Portofolio Dashboard`, `Calendar & Timeline`, `Role & Permission Project`), `kanban-task` (tab: `Kanban Board`, `Board & List View`, `Portofolio Dashboard`, `Sprint Analytics`, `Calendar & Timeline`, `Documentation`, `Teams`, `Board (Whiteboard)`, `Setting`, `GitHub Stream`, `Overview`), `calendar-timeline` (`timeline` redirect; tab: `Calendar & Timeline`, `Delivery Roadmap & Milestones`, `Lifecycle & Milestone Config`), `teams`, `sla`, `board`, `messages`, `category-status`, `setting`
   - **Documentation** (`/workspace/documentation/*`): `brd`, `fsd`, `prd`, `erd`, `blueprints`, `tracking-version`
2. **Monitoring** (`/monitoring/*`)
   - `dashboard` (agregasi live + **Sync dari Workspace** tanpa FK), `architecture` (**Architecture & DB Map** — dokumentasi live auto-discovery 5 koneksi domain, 54 Eloquent Models + relasi Intra/Cross-DB, dan 45 Services Pipeline), `servers`, `traffic`, `database`, `domains` (Live Ping, Scan All SSL, `#deleteDomainImpactModal` + Cascade Hard Delete), serta **System & Audit Logs**: `logs/models` (`log_models`), `logs/services` (`log_services`), `logs/logins` (`log_logins`) lengkap dengan grafik Chart.js.
3. **Master** (`/master/*`)
   - `dashboard` (Analytics Dashboard dengan **3 Section Tabs**: `RBAC & App Access`, `Master HR & Organisasi`, dan `Workspace & Project RBAC` berbasis Chart.js), `role`, `permission`, `module`, `app`, `users` (dilengkapi modal **Detail User & Relasi Karyawan**), `active-authorization`, **Master Workspace** (`sla-tier` & dropdown **Project RBAC**: `project-role`, `project-module`, `project-permission`, `project-active-authorization`), **Master Cardstock** (`cardstock-items`, `cardstock-categories`, `cardstock-opening-balances`), serta **Master HR & Organisasi** (`cabang` dengan `lat`/`long` & Leaflet Geo Map, `departemen`, `jabatan`, `karyawan` lengkap 29 kolom + overflow vertikal & DOM search pemilihan cabang + modal **Set Multi-Cabang** dengan **Live Map Preview** + pivot `users_karyawan` `1 User = 1 Karyawan`, serta 3 master referensi baru: `status-karyawan` [`mst_status_karyawan`], `branch-region` [`mst_branch_region`], dan `status-kawin` [`status_kawin`])
   - Pemisahan route di `routes/web.php`:
     - `[FE]` View Halaman & Partial Async (`/master/{menu}`, `/master/{menu}/async`)
     - `[BE - SERVICE]` Mutasi Data (`/master/api-data/{menu}...`) via Full AJAX CRUD (`AppApi.bindCrud` & `Controller::crudResponse`)
4. **Setting** (`/setting/*`)
   - `account` (Account Information dinamis berbasis `users` + `users_karyawan` + `settings_user_profiles`, `username` & `email` read-only, upload/hapus avatar ke `storage/app/uploadapp/{nama_users}/` dengan hapus foto lama otomatis & endpoint `GET /media/avatar`), `account-security` (Account Security dinamis: pembaruan password `users` & riwayat aktivitas login dari `log_logins`), dan `ui-templating` (UI View Templating dinamis warna latar, jenis font, & warna font Secondary Sidebar per `app` pada tabel `settings_ui_templates` via `UiTemplatingFacade`/`Service` & `SettingsUiTemplateObserver`), dilindungi RBAC `setting.*` (`SettingRbacSeeder`).
5. **Cardstock — Live DB** (`/cardstock/*` & `/master/cardstock/*`)
   - **Master Cardstock** di bawah App Master (`/master/cardstock/{items,categories,opening-balances}`): pengelolaan SKU & multi-barcode (`1:N`), UoM dinamis (`L1..Ln`), matriks aturan Kategori Kegiatan (`MASUK/KELUAR × GOOD/BAD`), serta Saldo Awal Bulan + Roll-Forward (**Hard Delete penuh tanpa SoftDeletes** dengan penjagaan relasi transaksi aktif di Observer, filter submit-only).
   - **Operasional Cardstock**: `scanner` (Quantum Barcode & Camera Terminal IN/OUT dengan 1× Konfirmasi langsung valid ke DB + Riwayat Scan Operator Read-Only khusus Hari Ini), `dashboard` (6 KPI Horizontal Overflow Slider: `Stock Awal`, `Stock In`, `Stock Out`, `Saldo Akhir`, `Total SKU Barang`, `Total Transaksi Scan` + tabel Grouped Per SKU `Kar/Pack/Pcs` + Flatpickr Calendar default Hari Ini + Export CSV anti formula-injection), `scans` (Manage Data Scan Grouped Per Cabang dengan 6 filter submit-only identik Dashboard, Edit Qty/UoM optimistic locking `version`, & **Hard Delete** permanen tercatat di `cardstock_counting_audit_trails`), serta `mutations` (Log Mutasi Stok), terhubung dengan `CardstockScopeService` (berbasis `users_karyawan` / `karyawan_cabang` & `cardstock.scope.all`) dan RBAC `cardstock.*`.
   - **Raw Data Seeders (Dual-Engine)**: `MstBranchesSeeder` (`100` cabang), `MasterHrRawSeeder` (`100` cabang, `8` departemen, `90` jabatan, `451` karyawan + `karyawan_cabang` & auto-link `users_karyawan`), dan `CardstockSkuRawSeeder` (`19.692` SKU, `43.949` UoM, `8.435` barcode).

## Blueprint Standar Fitur Baru
Setiap pembuatan fitur, method, controller, service, model, dan view baru wajib mengikuti standar berikut:
1. **Model & Observer**: Model + `{Model}Observer` (didaftarkan di `AppServiceProvider::boot()`), `Auditable::recordModelAudit()` (`log_models`), dan `validateDeleteSoft()`.
2. **3-Tier Services Pipeline**: `{Name}Facade::execute($method, $payload = [], $async = false, $recordLog = true)` -> `ProcessSync`/`ProcessAsync` -> `{Name}Service` (0-parameter).
   - Operasi read-only memakai prefix **`get_*`** dengan `recordLog: false`.
   - Operasi mutasi memakai default `recordLog: true` dan tercatat di `log_services.payload`.
3. **Controller (0-Query HTTP Interface)**: Dikelompokkan dalam folder per App (`app/Http/Controllers/{AppLauncher,Auth,Cardstock,Master,Monitoring,Setting,Workspace}/` — tidak diletakkan langsung di root `app/Http/Controllers/`), bebas query Eloquent langsung, terpisah antara `SECTION: VIEW / CLIENT FE` dan `SECTION: SERVICE / SERVER BE`, memiliki komentar fungsional PHPDoc pada setiap method, serta anotasi `@route <HTTP_METHOD> <URL> (<route.name>)` pada setiap method yang memiliki route URL.
4. **View Async & FE JS**: Shell `index.blade.php` + partial `index_async.blade.php` via `AppApi.loadHtml(...)`, **filtering tabel WAJIB berbasis submit tombol `Cari` / `Reset` (dilarang menembak AJAX saat mengetik `input`/`keyup` atau `change` dropdown)**, action form edit mengarah ke prefix `api-data`, serta notifikasi/konfirmasi global berbasis **SweetAlert2** (`window.showAppToast`, `window.appConfirm`, `window.appAlert`).

## Indeks Dokumentasi
- [Aturan Services Pipeline, Controller & Observer](../.agents/rules/services_pipeline.md)
- [Architecture Patterns](../.ai/brain/ARCHITECTURE_PATTERNS.md)
- [Pattern View Async & Dashboard Grafik](../.ai/brain/ASYNC_VIEW_PATTERN.md)
- [Business Requirements Document (BRD)](BRD.md)
- [Functional Specification Document (FSD)](FSD.md)
- [Entity Relationship Diagram (ERD)](ERD.md)
- [ERD & Daftar Constraint Relasi 20 Tabel Aktif Workspace](WORKSPACE_DATABASE_ERD_AND_CONSTRAINTS.md)
- [Flowchart Sistem](FLOWCHART.md)
- [Implementation Plan](IMPLEMENTATION_PLAN.md)
- [Implementation Plan Fase 2 — Modul Workspace (ERD, FSD, Flowchart)](WORKSPACE_PHASE2_IMPLEMENTATION_PLAN.md)
- [Implementation Plan — Documentation Suite (BRD, FSD, PRD, ERD, Blueprints, Tracking Version)](DOCUMENTATION_SUITE_IMPLEMENTATION_PLAN.md)
- [Implementation Plan — Services Pipeline & Observer](SERVICES_AND_OBSERVER_IMPLEMENTATION_PLAN.md)
- [Panduan Autentikasi & RBAC (`db_sdnportalapps`)](AUTH_AND_RBAC_GUIDE.md)
- [Materi Lengkap: Autorisasi Role & Permission Project Workspace](WORKSPACE_PROJECT_AUTHORIZATION_GUIDE.md)
- [Implementation Plan — Project-Level Workspace Authorization](PROJECT_AUTHORIZATION_IMPLEMENTATION_PLAN.md)
- [Implementation Plan — Aplikasi Cardstock (Kartu Stok Flow)](CARDSTOCK_IMPLEMENTATION_PLAN.md)
- [Indeks Skrip SQL Server (`database/sql/sql_server`)](../database/sql/sql_server/README.md)
- [SQL DDL Project-Level Workspace Authorization](../database/sql/sql_server/03_project_authorization/db_sdnportalapps_project_auth_ddl.sql)
- [SQL Seed Project-Level Workspace Authorization (11 Modules & Permissions)](../database/sql/sql_server/03_project_authorization/db_sdnportalapps_project_auth_seed.sql)
- [SQL Seed Module & Permission Master Project RBAC (`master.project-*`)](../database/sql/sql_server/01_core_rbac_logging/db_sdnportalapps_master_project_rbac_seed.sql)
- [SQL Rename `workspace_role_has_permission` -> `workspace_project_role_has_permission`](../database/sql/sql_server/03_project_authorization/db_sdnportalapps_rename_role_has_permission_ddl.sql)
- [SQL Konsolidasi `workspace_project_members` -> `workspace_project_model_has_role`](../database/sql/sql_server/03_project_authorization/db_sdnportalapps_consolidate_members_to_model_has_role_ddl.sql)
- [SQL DDL Master `workspace_document_type`, `workspace_cms_templates` & M2M Pivot](../database/sql/sql_server/04_documentation_cms/db_sdnportalapps_cms_templates_doctype_ddl.sql)
- [SQL DDL Project Overview CMS & GitHub Stream Config](../database/sql/sql_server/02_workspace_projects/db_sdnportalapps_project_overview_cms_ddl.sql)
- [SQL DDL Autentikasi & RBAC (`db_sdnportalapps`)](../database/sql/sql_server/01_core_rbac_logging/db_sdnportalapps_auth_rbac_ddl.sql)
- [SQL DDL Service & Model Audit Logs (`db_sdnportalapps`)](../database/sql/sql_server/01_core_rbac_logging/db_sdnportalapps_logging_ddl.sql)
- [SQL DDL Master App & Relasi `module.app_id`](../database/sql/sql_server/01_core_rbac_logging/db_sdnportalapps_app_ddl.sql)
- [SQL Alter Composite Unique Module per App (`UQ_module_app_name`, `UQ_module_app_slug`)](../database/sql/sql_server/01_core_rbac_logging/db_sdnportalapps_module_unique_per_app.sql)
- [SQL Update Concat `app.slug` ke `permissions.name` (`app.module.fiture`)](../database/sql/sql_server/01_core_rbac_logging/db_sdnportalapps_concat_app_slug_permissions.sql)
- [SQL Seed Module & Permission App Workspace](../database/sql/sql_server/01_core_rbac_logging/db_sdnportalapps_workspace_modules_permissions_seed.sql)
- [SQL DDL & Seed Master SLA Tier (`workspace_sla_tiers`) & `workspace_project_sla_tier`](../database/sql/sql_server/06_master_sla/db_sdnportalapps_sla_ddl.sql)
- [SQL DDL & Seed App Monitoring (`monitoring_*` & `log_logins`)](../database/sql/sql_server/07_monitoring/db_sdnportalapps_monitoring_ddl.sql)
- [SQL Seed CMS Templates Matrix (`BRD/FSD/PRD/ERD/Blueprint`)](../database/sql/sql_server/05_cms_templates_seed/db_sdnportalapps_recon_suite_templates_seed.sql)
- [SQL Rename `workspace_project_tasks` & `workspace_project_boards`](../database/sql/sql_server/02_workspace_projects/db_sdnportalapps_rename_tasks_table.sql)
- [SQL Alter Subtasks, Start Date & Tags pada `workspace_project_tasks`](../database/sql/sql_server/02_workspace_projects/db_sdnportalapps_task_subtasks_alter.sql)
- [SQL Seed Project & Tasks: Rekonsiliasi SND vs ZestHub (`PRJ-RECON`)](../database/sql/sql_server/02_workspace_projects/db_sdnportalapps_recon_snd_zh_project_seed.sql)
- [SQL Seed Project & Tasks: SDN Portal Apps (`PRJ-KBP`)](../database/sql/sql_server/02_workspace_projects/db_sdnportalapps_kanban_project_seed.sql)
- [SQL Seed Project & Tasks: SDN HRIS & Presensi Enterprise (`PRJ-HRIS`)](../database/sql/sql_server/02_workspace_projects/db_sdnportalapps_hris_project_seed.sql)
- [SQL Seed Traffic Endpoints SDN-MIDDLEWARE-API](../database/sql/sql_server/07_monitoring/seed_sdn_middleware_traffic_endpoints.sql)
- [SQL Seed Traffic Endpoints HRIS](../database/sql/sql_server/07_monitoring/seed_hris_traffic_endpoints.sql)
- [Migrations & Seeders SQL Server (`db_sdnportalapps`)](../database/migrations/sql_server) / [Seeders](../database/seeders/sql_server)
- [Migrations & Seeders PostgreSQL (`pqsql_db_sdnportalapps`)](../database/migrations/sql_postgree) / [Seeders](../database/seeders/sql_postgree)
- [SQL Seed RBAC App & Module Cardstock (`cardstock.*`, `master.cardstock-*`) — PostgreSQL](../database/sql/sql_postgree/01_core_rbac_logging/db_sdnportalapps_cardstock_rbac_seed.sql) / [SQL Server](../database/sql/sql_server/01_core_rbac_logging/db_sdnportalapps_cardstock_rbac_seed.sql)
- [SQL Seed RBAC App Setting (`setting.*`) — PostgreSQL](../database/sql/sql_postgree/01_core_rbac_logging/db_sdnportalapps_setting_rbac_seed.sql) / [SQL Server](../database/sql/sql_server/01_core_rbac_logging/db_sdnportalapps_setting_rbac_seed.sql)
- [SQL DDL & Seed `settings_ui_templates` (UI View Templating Sidebar per App) — PostgreSQL](../database/sql/sql_postgree/08_settings/db_sdnportalapps_settings_ddl.sql) / [SQL Server](../database/sql/sql_server/08_settings/db_sdnportalapps_settings_ddl.sql)
- [SQL DDL `settings_user_profiles` (Dynamic Account Settings) — PostgreSQL](../database/sql/sql_postgree/08_settings/db_sdnportalapps_settings_account_ddl.sql) / [SQL Server](../database/sql/sql_server/08_settings/db_sdnportalapps_settings_account_ddl.sql)
- [SQL DDL, Seed & RBAC Master HR (`cabang`, `departemen`, `jabatan`, `karyawan`, `users_karyawan`) — PostgreSQL](../database/sql/sql_postgree/09_master_hr/db_sdnportalapps_master_hr_ddl.sql) / [SQL Server](../database/sql/sql_server/09_master_hr/db_sdnportalapps_master_hr_ddl.sql)
- [Panduan Relasi Master HR: Users, Karyawan, Cabang Utama & Multi-Cabang](MASTER_HR_RELATIONSHIP_GUIDE.md)
- [SQL Seed Data Dummy Repository Dokumentasi (`project_id = 4`)](../database/sql/sql_server/04_documentation_cms/db_sdnportalapps_documents_seed.sql)
- [SQL DDL & Seed Master `workspace_project_roles`](../database/sql/sql_server/03_project_authorization/db_sdnportalapps_project_roles_ddl.sql)
- [SQL Query Pengecekan Hierarki RBAC User](../database/sql/sql_server/01_core_rbac_logging/db_sdnportalapps_check_user_rbac_hierarchy.sql)
- [Catatan Tanya-Jawab: Late Static Binding (`static::class`) di Service Pipeline](notes/catatan_late_static_binding_service_pipeline.txt)

## Pattern Arsitektural Tabel & Database (`db_sdnportalapps`)
- **Autorisasi Aplikasi**: `users`, `roles`, `model_has_roles`, `role_has_permissions` (+ `app`, `module`, `permissions`)
- **Autorisasi Project**: `workspace_project_roles`, `workspace_project_permissions`, `workspace_project_module`, `workspace_project_role_has_permission`, `workspace_project_model_has_role`
- **Workspace Project & Task Kanban Board**: `workspace_projects`, `workspace_project_tasks`, `workspace_project_github_configs`
- **Workspace Documents**: `workspace_documents` (`project_id = NULL` = `Workspace Global (Tidak Terikat Project)`, ditempatkan di bagian akhir daftar grouping), `workspace_document_type`, `workspace_documenttype_has_template` *(catatan: saat ini M2M ke `workspace_cms_templates`; jika relasinya 1:1 dengan `workspace_document_type`, konten CMS dapat ditaruh langsung pada kolom `workspace_document_type`)*, `workspace_document_versions`, `workspace_document_comments`
- **Workspace SLA**: `workspace_sla_tiers` (Master SLA Tier global/template), `workspace_project_sla_tier` (pivot override per `project_id` + `sla_tier_id`)
- **Workspace Setting**: `workspace_settings`
- **Workspace CMS**: `workspace_cms_templates`
- **Workspace Whiteboard**: `workspace_boards`, `workspace_project_boards`
- **App Monitoring & Logs (`07_monitoring/`)**: `monitoring_domains`, `monitoring_servers`, `monitoring_database_servers` (Konfig Koneksi), `monitoring_database_sources` (Konfig Database & bulk multi-database import tanpa SP/Sync), `monitoring_database_sp_templates` (Konfig SP dengan `database_source_id`, `sp_params` karakter biasa, dan `description`), `monitoring_databases` (Monitoring Dashboard dengan `SP Collector` + modal `#runSpModal` live SQL preview & argumen multi-database berseparator `,` di luar `#section_tabDatabase`, serta 2 tab lazy-async **Database Overview** berbasis SQL `GROUP BY` dan **Table Explorer** bercontainer chart & tabel terpisah dengan filter **Apply** & **Export** kontekstual `.xlsx`), `monitoring_traffic_endpoints` (beserta snapshot `last_request_*` / `last_response_*` / `last_tested_at`), `log_models`, `log_services`, `log_logins`.
- **Catatan Tabel Lama**: `workspace_project_role_has_permissions` (dengan `s`), `workspace_project_members`, `workspace_documents_template`, `workspace_tasks`, `workspace_sla_policies`, dan `workspace_board_links` sudah digantikan oleh tabel di atas dan tidak dipakai lagi oleh aplikasi.
