# Implementation Plan — SDN Portal Apps

Dokumen ini menjadi panduan implementasi bertahap dari kondisi mockup + autentikasi/RBAC saat ini menuju aplikasi produksi penuh dengan **`db_sdnportalapps`** sebagai database utama.

## Ringkasan Status Saat Ini (Baseline)
- **Struktur Modular**: 33 controller terpisah per menu (`Master` + `PermissionModuleController`, `Monitoring`, `Setting`, `Workspace`, `Workspace\Documentation`) + view `index.blade.php` & `index_async.blade.php` pada modul Master.
- **Database Utama**: `db_sdnportalapps` dikonfigurasi melalui koneksi default PostgreSQL `pqsql_db_sdnportalapps` (dan dual-engine SQL Server `sqlsrv_db_sdnportalapps`) di `config/database.php`.
- **Autentikasi & RBAC**: Login (`@sdn.id` LDAP + lokal), Forgot Password 3 tahap (OTP + Reset Password), Spatie RBAC (`roles`, `permissions`, `module`, `model_has_roles` dengan aturan 1 User = 1 Role, `model_has_permissions`, `role_has_permissions`), serta CRUD modul Master (`Dashboard`, `Role` + `createrolepermission`, `Permission`, `Permission Module`, `Users`) sudah terimplementasi.
- **Dokumentasi & Standar AI**: `.agents/rules/`, `.ai/brain/`, dan `documentation/` (BRD, FSD, ERD, Flowchart, Implementation Plan) serta skrip SQL di `database/sql/sql_server/` sudah tersedia.

---

## Fase 1 — Penguatan Fondasi Database & RBAC (Minggu 1)
1. **Eksekusi DDL & Verifikasi Koneksi `db_sdnportalapps`**
   - Jalankan `database/sql/sql_postgree/01_core_rbac_logging/db_sdnportalapps_auth_rbac_ddl.sql` (PostgreSQL) atau `database/sql/sql_server/01_core_rbac_logging/db_sdnportalapps_auth_rbac_ddl.sql` (SQL Server) pada database `db_sdnportalapps`.
   - Set `DB_CONNECTION=db_sdnportalapps` dan `AUTH_DB_DATABASE=db_sdnportalapps` pada `.env` environment target.
2. **Seeding Role & Permission Awal**
   - Definisikan permission per modul/menu (misal: `dashboard.kanban-project.view`, `master.users.manage`, `monitoring.domains.view`, `setting.security.manage`).
   - Terapkan middleware `role` / `permission` pada grup route di `routes/web.php` dan directive `@can` di `sidebar.blade.php`.

## Fase 2 — Modul Master & Setting (Minggu 2)
1. **Master Users, Role & Permission (`app/Http/Controllers/Master/`)**
   - Implementasikan CRUD Users (aktivasi akun, reset password admin, assignment role).
   - Implementasikan CRUD Role & Permission dengan matriks checklist permission.
   - Tambahkan endpoint async/AJAX datatable sesuai kebutuhan modul.
2. **Setting (`app/Http/Controllers/Setting/`)**
   - Buat tabel `app_settings` di `db_sdnportalapps` untuk menyimpan konfigurasi `General`, `Kanban`, `Notifications`, `Integrations` (LDAP/SMTP/GitHub), dan `Security`.
   - Implementasikan update profil & ubah password pribadi di `AccountController` dan `AccountSecurityController`.

## Fase 3 — Modul Workspace Inti & Kanban (Minggu 3–4)
1. **Skema Data Proyek & Task**
   - Buat tabel `projects`, `project_members`, `kanban_tasks`, `task_comments`, dan `sla_policies` di `db_sdnportalapps`.
2. **Kanban Project & Kanban Task**
   - Hubungkan `KanbanProjectController` dan `KanbanTaskController` ke database (CRUD proyek, drag-and-drop status task `To Do` / `In Progress` / `Review` / `Completed`, filter kategori & assignee).
3. **Calendar Timeline, Category Status, Teams & SLA**
   - Hubungkan `CalendarTimelineController` ke `due_date` & milestone proyek.
   - Hubungkan `CategoryStatusController` ke query agregasi status task.
   - Implementasikan perhitungan kepatuhan SLA & alert pada `SlaController`.

## Fase 4 — Sub-Modul Documentation, Board & Messages (Minggu 5)
1. **Documentation (`Workspace\Documentation\*`)**
   - Buat tabel `project_documents` (`BRD`, `FSD`, `PRD`, `ERD`, `BLUEPRINT`) dan `project_versions`.
   - Implementasikan editor/viewer dokumen, riwayat revisi, dan rilis versi pada `TrackingVersionController`.
2. **Kolaborasi (`BoardController` & `MessagesController`)**
   - Simpan payload board kolaboratif ke tabel `boards`.
   - Implementasikan thread pesan antar anggota tim dan notifikasi unread pada `MessagesController`.

## Fase 5 — Modul Monitoring & Telemetri (Minggu 6)
1. **Domain, Server, Traffic & Database Monitoring**
   - Buat tabel `monitored_domains`, `server_nodes`, dan `monitoring_logs`.
   - Bangun Laravel Scheduled Job / Command untuk polling HTTP status, latency ping, dan masa berlaku SSL domain produksi secara berkala.
   - Integrasikan `domain-selector` agar setiap proyek menampilkan telemetri domain dan server terkait secara dinamis.

## Fase 6 — Pengujian, Keamanan & Deployment (Minggu 7)
1. **Testing**
   - Feature test untuk alur Login (lokal & mock LDAP), Forgot Password OTP, RBAC middleware, serta CRUD inti Workspace/Master.
2. **Hardening & Go-Live**
   - Pastikan `APP_DEBUG=false`, SMTP mailer aktif untuk OTP produksi, `SESSION_DRIVER` & `CACHE_STORE` optimal, serta backup terjadwal pada `db_sdnportalapps`.

---

## Pembaruan Terbaru (Desember 2026 — `dev_microservices`)
- **Per-Domain Database Configuration**: Pemisahan variabel `.env` `PGSQL_DB_*_LOCAL` & `PGSQL_DB_*_SERVER`, penerapan ke 5 blok domain (`db_core`, `db_cardstock`, `db_workspace`, `db_monitoring`, `db_logging`), serta penghapusan nested fallback di `config/database.php`.
- **Monitoring Database SP & Backup Engine**:
  - Kolom `sp_exec_syntax` pada `monitoring_database_servers` (`2026_01_01_070003`) & pemilihan koneksi server langsung pada Konfig SP Template.
  - Kolom `execution_mode` (`table_stats` vs `action`) + Dual-Engine Backup SP (`public.sp_backup_pg_database`, `public.sp_backup_pg_schema_snapshot`, `dbo.SP_Backup_Database`, migration `2026_01_01_070004`).
  - SP terpusat `public.sp_get_pg_table_statistics` berbasis `dblink` + Foreign Server `pg_local_monitoring` di `db_sdn_monitoring` (mendukung 1 DB, multi-DB, dan `ALL`) serta fallback eksekusi SP saat `monitoring_database_sources` kosong.
- **Workspace Project Governance & Seeder 83 Aplikasi SDN**:
  - Penambahan 5 kolom governance (`affected_team`, `pic_user`, `workaround`, `action_plan`, `historical_data`) pada `workspace_projects` (`2026_01_01_020004` + `WorkspaceProjectGovernanceSeeder` + integrasi form Tambah/Edit/Project Setting).
  - Dual-Engine seeder `SdnApplicationListProjectSeeder` (83 proyek `SDN-APP-001`..`083` dari `MASTER RAW DATA/ETL PROJECT/SDN_Application_List(Re-develop Portal & db).csv`).
- **Workspace Excel Export & DOM Search UX**:
  - **Export Excel 3-Sheet** per proyek pada header **Kanban Task** (`GET /workspace/kanban-task/export` → `KanbanProjectTaskXlsxExport`) dengan native hyperlink ke halaman viewer dokumentasi.
  - **Export Excel 2-Sheet** portofolio proyek pada header **Kanban Project** (`GET /workspace/kanban-project/export` → `KanbanProjectsListXlsxExport`) dengan native hyperlink ke Kanban Board & dokumentasi.
  - **DOM Search & Filter** pada daftar kartu proyek Kanban Task serta **Sidebar Submenu Search + Compact Layout** di `sidebar.blade.php` & `layout.css`.
