# Implementation Plan — Aplikasi Cardstock (Kartu Stok Flow)

> **Referensi Spesifikasi**: `documentation/Dokumen-Lengkap-Aplikasi-Kartu-Stok-v1.2 2.pdf` (Baseline v1.2)
> **Penyesuaian Arsitektur**: **SDN Portal Apps (`sdnportalapps`)** — Laravel 12, Blade + Bootstrap 5 + jQuery (`AppApi`), 3-Tier Services Pipeline, 0-Query Controller, Mandatory Model Observer + Dual Audit Logging, Dual-Engine Database (`pqsql_db_sdnportalapps` & `sqlsrv_db_sdnportalapps`), serta integrasi langsung dengan **Master HR** dan **Global Spatie RBAC** eksisting.

---

## 1. Ruang Lingkup Ekstraksi (Card Stocking Flow Only)

Dokumen ini mengekstrak **hanya** bagian yang berhubungan langsung dengan **Card Stocking Flow** dari Spesifikasi v1.2 dan membuang/mengadaptasi komponen standalone yang sudah ditangani oleh core **SDN Portal Apps**:

| Komponen di PDF v1.2 | Keputusan di `sdnportalapps` | Alasan Penyesuaian |
| :--- | :--- | :--- |
| Stack Inertia React/TS + Docker standalone | **Adaptasi ke Stack `sdnportalapps`** (Blade + Bootstrap 5 + jQuery `AppApi` + 3-Tier Services Pipeline + Observer) | Menjaga konsistensi arsitektur monolith portal & 1 codebase UI/AJAX. |
| Tabel `users`, `roles`, `permissions`, `user_roles`, `role_permissions`, `audit_logs` | **REUSE eksisting** (`users`, `roles`, `permissions`, `app`, `module`, `model_has_roles`, `role_has_permissions`, `log_services`, `log_models`, `log_logins`) | Global RBAC (`App → Module → Permission`, `1 User = 1 Role`) dan Dual Logging sudah aktif di `db_sdnportalapps`. |
| Tabel `cabang` & `user_org_scope` | **REUSE + EXTEND Master HR eksisting** (`cabang`, `karyawan`, `users_karyawan`, `karyawan_cabang`) | `1 User = 1 Karyawan` & `1 Karyawan : Banyak Cabang` sudah tersedia; cukup tambah kolom `timezone` & `is_active` pada `cabang`. |
| Fitur, filter, role, & tabel lintas **Business Unit (BU) & Region** (`business_unit`, `region`, `bu_region_cabang_mapping`, `user_bu`, `user_region`) | **OUT-OF-SCOPE (Ditunda)** | Tidak dibuat dulu pada fase ini; cakupan akses dan filter laporan fokus murni pada level **Cabang** (`cabang.kode_cabang`) & **HO_ALL**. |
| Master Produk (`sku_master`, `sku_barcode`, `sku_uom_master`), Kategori Kegiatan (`kategori_kegiatan`, `kategori_kegiatan_rules`) | **ADOPSI PENUH** (prefix tabel `cardstock_*`, Blank Start min. 3 karakter, UoM dinamis `L1..Ln` mendukung `L4+`, tanpa hard delete) | Inti katalog barang & validasi konteks counting. |
| Saldo Awal Bulan (`stock_opening_balance`) | **ADOPSI PENUH** (`cardstock_opening_balances`, `NUMERIC(18,4)` & konversi `NUMERIC(20,6)`, Manual/Import/Roll-Forward) | Pondasi rumus `Saldo Akhir = Saldo Awal + Masuk (VALIDATED) - Keluar (VALIDATED)`. |
| Counting Picker (3 Layar Bertahap), Hasil Counting & Validasi (3 Tab, State Machine 7 Status, Timezone Cut-Off H/H-1, Optimistic Locking, Idempotency), Report Analysis & Drill-Down | **ADOPSI PENUH** dengan Controller, 3-Tier Service, Observer, dan Route `[FE]` / `[BE - SERVICE]` (`api-data`) | Core business flow aplikasi Cardstock. |

---

## 2. Penyesuaian Master Data & Organisasi (Integrasi Master HR)

### 2.1 Reuse & Ekstensi Tabel `cabang` (Master HR)
Alih-alih membuat tabel `cabang` baru, gunakan `public.cabang` / `dbo.cabang` eksisting (`kode_cabang VARCHAR(10) PK`) dengan **ALTER non-destruktif**:
- Tambah kolom `timezone VARCHAR(40) NOT NULL DEFAULT 'Asia/Jakarta'` dengan `CHECK (timezone IN ('Asia/Jakarta', 'Asia/Makassar', 'Asia/Jayapura'))`.
- Tambah kolom `is_active BOOLEAN NOT NULL DEFAULT TRUE` (SQL Server: `BIT NOT NULL DEFAULT 1`).
- Seluruh FK cabang di tabel Cardstock merujuk ke **`cabang.kode_cabang VARCHAR(10)`**.

### 2.2 Scope Akses Cabang Berbasis `users_karyawan` & `karyawan_cabang`
Cakupan akses data Cardstock otomatis membaca relasi Master HR eksisting melalui service helper `CardstockScopeService::getAccessibleCabangCodes(User $user)` *(tanpa hirarki/tabel BU & Region)*:
- **`super admin` / role dengan permission `cardstock.scope.all` (`user_ho`)**: akses seluruh cabang aktif (`HO_ALL`).
- **User Cabang (`picker`, `admin_gudang`, `blc`)**: otomatis dibatasi pada gabungan `karyawan.kode_cabang` (cabang utama) + `karyawan_cabang.kode_cabang` (multi-cabang) milik `users_karyawan` user terkait.

> **Out-of-Scope Fase Ini**: Tabel, fitur, role, maupun filter lintas **Business Unit (BU)** dan **Region** (`business_unit`, `region`, `bu_region_cabang_mapping`, `user_bu`, `user_region`) **tidak dibuat** dulu; seluruh filter organisasi pada transaksi maupun Report Analysis cukup menggunakan filter **Cabang** (`kode_cabang`).

---

## 3. Penyesuaian RBAC (`App → Module → Permission`)

Seluruh otorisasi Cardstock menggunakan Global Spatie RBAC eksisting (`db_sdnportalapps`) tanpa tabel RBAC tambahan. Pengaturan per role dilakukan dinamis di `/master/role/{id}/createrolepermission`.

### 3.1 Struktur App, Module & Permission

| App (`slug`) | Module (`slug`) | Permission (`<app>.<module>.{action}`) | Fungsi |
| :--- | :--- | :--- | :--- |
| **`master`** *(Section: Master Cardstock)* | `cardstock-items` | `master.cardstock-items.{view,create,update,delete,import}` | Master SKU, Barcode (1:N), UoM Dinamis (`L1..Ln`), Blank Start min. 3 karakter (`is_active`, tanpa hard delete). |
| **`master`** *(Section: Master Cardstock)* | `cardstock-categories` | `master.cardstock-categories.{view,create,update,delete}` | Master Kategori Kegiatan & Matriks Rules (`tipe_transaksi × lokasi_stok`). |
| **`master`** *(Section: Master Cardstock)* | `cardstock-opening-balance` | `master.cardstock-opening-balance.{view,create,update,import,roll-forward}` | Pengelolaan Saldo Awal Bulan per `(kode_cabang, period_month, sku_id, lokasi_stok, uom_id)`. |
| **`cardstock`** | `scanner` | `cardstock.scanner.{view,create,update,delete,submit}` | Modul Counting Picker 3 Layar (Konteks → Scan/Manual & UoM → History H), 1 `DRAFT` aktif, void baris, submit konfirmasi. |
| **`cardstock`** | `scans` *(Hasil Counting)* | `cardstock.scans.{view,remind,update,validate,reject,force-submit,cancel}` | Tab `Belum Submit` (+ Remind manual), `Siap Validasi` (edit qty/line + Validate/Reject Header), `Terkunci`, dan keputusan `DRAFT_LOCKED` H-1. |
| **`cardstock`** | `dashboard` *(Report Analysis)* | `cardstock.dashboard.{view,export}` | Report Kartu Stok (`Saldo Awal`, `Masuk`, `Keluar`, `Saldo Akhir` `VALIDATED` saja), drill-down SKU, export CSV/XLSX anti formula-injection. |
| **`cardstock`** | `mutations` *(Audit Trail)* | `cardstock.mutations.view` | Riwayat lengkap `cardstock_counting_audit_trails` & log mutasi stok per sesi/SKU. |

### 3.2 Matriks Pemetaan Role Bisnis (Konfigurasi Dinamis di Master Role)
- **`picker`**: `master.cardstock-items.view` (read-only cari SKU), `cardstock.scanner.{view,create,update,delete,submit}`. Scope: cabang sendiri (`karyawan_cabang`).
- **`admin_gudang`**: `master.cardstock-items.view`, `cardstock.scans.{view,remind,update,validate,reject,force-submit,cancel}`, `cardstock.dashboard.{view,export}`, `cardstock.mutations.view`. Scope: cabang sendiri.
- **`blc`**: Hak akses sama dengan `admin_gudang` (1-level validation, dapat dipisahkan kapan saja via `/master/role/{id}/createrolepermission`). Scope: cabang sendiri.
- **`user_ho` / `super admin`**: Akses penuh seluruh Master Cardstock, Saldo Awal, Monitoring Hasil Counting, Report Analysis seluruh cabang (`HO_ALL`), dan Manajemen User/RBAC pusat.

---

## 4. Desain Database Card Stocking Flow (Dual-Engine: PostgreSQL & SQL Server)

Seluruh skrip dibuatkan versi **PostgreSQL (`database/sql/sql_postgree/10_cardstock/`)** dan **SQL Server (`database/sql/sql_server/10_cardstock/`)** beserta migration & seeder-nya.

### 4.1 Daftar Tabel Baru (`10_cardstock/`)

| No | Nama Tabel | Kolom & Constraint Kritis |
| :--- | :--- | :--- |
| 1 | `cardstock_kategori_kegiatan` | `id`, `code` (UQ), `name`, `is_active`, `created_at`, `updated_at` |
| 2 | `cardstock_kategori_kegiatan_rules` | `id`, `kategori_kegiatan_id` (FK), `tipe_transaksi` (`MASUK`/`KELUAR`), `lokasi_stok` (`GOOD`/`BAD`), `is_active`, `UQ(kategori_kegiatan_id, tipe_transaksi, lokasi_stok)` |
| 3 | `cardstock_sku_master` | `id`, `sku_code` (UQ), `sku_name`, `variant_label` (NULL), `is_active`, indeks trigram `pg_trgm` (PostgreSQL) / B-Tree (SQL Server) untuk pencarian min. 3 karakter `< 500 ms` |
| 4 | `cardstock_sku_barcodes` | `id`, `barcode` (`VARCHAR(100)`), `sku_id` (FK), `is_active`, `UQ(barcode, sku_id)` (1 barcode boleh multi-SKU) |
| 5 | `cardstock_sku_uoms` | `id`, `sku_id` (FK), `uom_level` (`SMALLINT CHECK >= 1`, `L1` = satuan terkecil/base, mendukung `L4+`), `uom_code` (`VARCHAR(30)`), `uom_name` (`VARCHAR(60)`), `conv_to_base_pcs` (`NUMERIC(20,6) NULL CHECK > 0`), `is_active`, `UQ(sku_id, uom_level)` |
| 6 | `cardstock_opening_balances` | `id`, `kode_cabang` (FK `cabang`), `period_month` (`DATE`, tgl 1), `sku_id` (FK), `lokasi_stok` (`GOOD`/`BAD`), `uom_id` (FK), `uom_level`, `uom_code_snapshot`, `opening_qty` (`NUMERIC(18,4)`), `conv_to_base_pcs_snapshot` (`NUMERIC(20,6) NULL`), `opening_base_pcs` (`NUMERIC(20,6) NULL`), `source_type` (`MANUAL`/`IMPORT`/`ROLL_FORWARD`), `notes`, `created_by`, `updated_by`, `UQ(kode_cabang, period_month, sku_id, lokasi_stok, uom_id)` |
| 7 | `cardstock_counting_headers` | `id`, `session_code` (UQ), `kode_cabang` (FK `cabang`), `picker_user_id` (FK `users`), `draft_started_at` (UTC), `draft_date_local` (`DATE`), `tgl_counting` (`DATE NULL` saat `DRAFT`/`DRAFT_LOCKED`, wajib saat `SUBMITTED`/`VALIDATED`), `kategori_kegiatan_id` (FK), `tipe_transaksi`, `lokasi_stok`, `status` (7 status: `DRAFT`, `DRAFT_LOCKED`, `SUBMITTED`, `VALIDATED`, `REJECTED`, `CANCELLED`, `EXPIRED`), `version` (`INT DEFAULT 1`, optimistic locking), `submitted_at`, `force_submitted_by`, `validated_by`, `validated_at`, `rejected_by`, `rejected_at`, `cancelled_by`, `cancelled_at`, `decision_reason`, `reminded_at`, `reminded_by`. **Partial Unique Index**: 1 `DRAFT` aktif per `picker_user_id` (`WHERE status = 'DRAFT'`). |
| 8 | `cardstock_counting_details` | `id`, `header_id` (FK), `sku_id` (FK), `barcode_scanned` (NULL), `input_method` (`SCAN`/`MANUAL`), `uom_id` (FK), `uom_level`, `uom_code_snapshot`, `uom_name_snapshot`, `qty_masuk` (`NUMERIC(18,4)`), `qty_keluar` (`NUMERIC(18,4)`), `conv_to_base_pcs_snapshot` (`NUMERIC(20,6) NULL`), `qty_base_pcs` (`NUMERIC(20,6) NULL`), `version` (`INT DEFAULT 1`), `is_voided` (`BOOLEAN DEFAULT FALSE`), `void_reason`, `created_by`, `updated_by`. **CHECK**: `(qty_masuk > 0 AND qty_keluar = 0) OR (qty_keluar > 0 AND qty_masuk = 0)`. **Tanpa** `UNIQUE(header_id, sku_id, uom_id)` agar scan ulang menambah baris baru. |
| 9 | `cardstock_counting_audit_trails` | `id`, `header_id` (FK), `detail_id` (FK NULL), `action` (`HEADER_CREATED`, `ITEM_ADDED`, `ITEM_UPDATED`, `ITEM_VOIDED`, `SUBMITTED`, `FORCE_SUBMITTED_VALIDATED`, `VALIDATED`, `REJECTED`, `CANCELLED`, `EXPIRED`, `REMINDED`), `field_name`, `old_value`, `new_value`, `reason`, `changed_by` (NULL jika scheduler), `changed_at` (UTC) |
| 10 | `cardstock_idempotency_keys` | `key` (`VARCHAR(120) PK`), `user_id` (FK), `endpoint`, `request_hash` (`CHAR(64)`), `response_status`, `response_body` (`JSONB`/`NVARCHAR(MAX)`), `created_at`, `expires_at` |

> **Aturan Presisi & Integritas Data**:
> - **Tanpa `SoftDeletes` (`deleted_at` / `withTrashed` / `restore`)**: Seluruh 10 tabel & model `Cardstock*` tidak menggunakan `SoftDeletes` maupun kolom `deleted_at`. Status aktif/nonaktif master dikelola via `is_active` (atau hard delete bila belum terpakai di transaksi), baris draft memakai `is_voided = true`, dan header counting memakai status final (`CANCELLED`/`REJECTED`/`EXPIRED`), seluruhnya tercatat di `log_models` & `cardstock_counting_audit_trails`.
> - `qty_masuk`, `qty_keluar`, `opening_qty` disimpan eksak `NUMERIC(18,4)`; konversi disimpan `NUMERIC(20,6)`; pembulatan *half up* maks. 2 desimal (tanpa trailing zero) **hanya saat format tampilan laporan**.

---

## 5. State Machine, Timezone & Cut-Off Rules

```text
[DRAFT] (Hari H, tgl_counting = NULL, maks. 1 aktif per picker)
  ├── Picker Batal (khusus 0 item aktif) ─────────────────────────▶ [CANCELLED] (Final)
  ├── Picker Submit ("Yes" + Idempotency-Key, min. 1 item aktif) ─▶ [SUBMITTED] (tgl_counting = H cabang)
  │     ├── Admin/BLC Edit Qty per line (version optimistic lock + counting_audit_trail)
  │     ├── Admin/BLC Validate Header (real-time cek H-1) ────────▶ [VALIDATED] (Final, Kunci Permanen, Masuk Laporan)
  │     ├── Admin/BLC Reject Header (wajib reason) ───────────────▶ [REJECTED] (Final, Picker Count Ulang)
  │     └── Lewat 23:59:59 H+1 lokal cabang ──────────────────────▶ [EXPIRED] (Final, Arsip)
  └── Lewat 23:59:59 H lokal cabang (Scheduler / Real-time) ──────▶ [DRAFT_LOCKED] (H-1, Picker bebas buka draft baru)
        ├── Admin/BLC Force Submit & Validate (wajib reason, tgl = H-1) ▶ [VALIDATED]
        ├── Admin/BLC Reject / Cancel Draft (wajib reason) ───────▶ [CANCELLED]
        └── Lewat 23:59:59 H+1 lokal cabang ──────────────────────▶ [EXPIRED]
```

- **Defense-in-Depth Cut-Off**:
  1. **Scheduler (`app/Console/Commands/Cardstock/EvaluateCutoffCommand.php`)** dijadwalkan setiap menit (`Schedule::command('cardstock:evaluate-cutoff')->everyMinute()`) untuk mengevaluasi `CarbonImmutable::now($cabang->timezone)` per cabang (`WIB` / `WITA` / `WIT`).
  2. **Validasi Real-Time di Service**: Setiap aksi `submit`, `updateItem`, `validate`, `reject`, `forceSubmitValidate`, `cancelDraft` memeriksa ulang cut-off waktu lokal cabang di dalam DB transaction agar bebas *race condition* tengah malam.

---

## 6. Arsitektur Kode (`sdnportalapps` Standard)

### 6.1 Models & Mandatory Observers
- **Models**: `app/Models/Cardstock/` (`CardstockKategoriKegiatan`, `CardstockKategoriKegiatanRule`, `CardstockSkuMaster`, `CardstockSkuBarcode`, `CardstockSkuUom`, `CardstockOpeningBalance`, `CardstockCountingHeader`, `CardstockCountingDetail`, `CardstockCountingAuditTrail`, `CardstockIdempotencyKey`).
- **Observers**: `app/Observers/Cardstock/*Observer.php` (didaftarkan di `AppServiceProvider::boot()`), menerapkan `Auditable::recordModelAudit()` (`log_models`) dan larangan hard delete pada `deleting()`.

### 6.2 3-Tier Services Pipeline (`app/Services/CardstockServices/`)
- `CardstockScopeService` (helper otorisasi cakupan cabang dari `users_karyawan` + `karyawan_cabang` + anti-IDOR).
- `SkuMasterFacade` / `SkuMasterService` (`get_search_products` Blank Start ≥ 3 karakter, `get_by_barcode` 1:N + UoM dinamis, `store`, `update`, `toggleActive`, `import`).
- `KategoriKegiatanFacade` / `KategoriKegiatanService` (`get_data`, `get_active_rules`, `store`, `update`, `toggleActive`).
- `OpeningBalanceFacade` / `OpeningBalanceService` (`get_filters`, `get_data`, `store`, `import`, `rollForward`).
- `CountingPickerFacade` / `CountingPickerService` (`get_active_draft`, `get_today_history`, `startSession`, `cancelEmptyDraft`, `addItems`, `updateDraftItem`, `voidDraftItem`, `submitSession`).
- `CountingValidationFacade` / `CountingValidationService` (`get_sessions_by_tab`, `get_session_detail`, `get_audit_trail`, `remindPicker`, `updateSubmittedItem`, `validateHeader`, `rejectHeader`, `forceSubmitValidate`, `cancelLockedDraft`).
- `CardstockReportFacade` / `CardstockReportService` (`get_filters`, `get_analysis`, `get_sku_drilldown`, `exportCsvXlsx` dengan sanitasi anti formula-injection `= + - @ \t \r`).

### 6.3 Controllers & Routing (`routes/web.php` — SECTION FE vs SECTION BE `api-data`)
- **Controller (`app/Http/Controllers/Cardstock/`)**: 0-Query HTTP Interface, pemisahan `SECTION: VIEW / CLIENT FE` dan `SECTION: SERVICE / SERVER BE`, PHPDoc + `@route`:
  - `ItemsController` (Master Product & UoM Dinamis — `/cardstock/items`, `/cardstock/items/async`, `/cardstock/api-data/items/*`)
  - `CategoriesController` (Master Kategori Kegiatan & Rules — `/cardstock/categories`, `/cardstock/categories/async`, `/cardstock/api-data/categories/*`)
  - `OpeningBalanceController` (Saldo Awal Bulan — `/cardstock/opening-balances`, `/cardstock/opening-balances/async`, `/cardstock/api-data/opening-balances/*`)
  - `ScannerController` (Counting Picker 3 Layar — `/cardstock/scanner`, `/cardstock/scanner/active-draft`, `/cardstock/scanner/history-today`, `/cardstock/api-data/counting/*`)
  - `ScansController` (Hasil Counting 3 Tab Admin/BLC — `/cardstock/scans`, `/cardstock/scans/async`, `/cardstock/scans/{id}/detail`, `/cardstock/api-data/scans/*`)
  - `DashboardController` (Report Analysis & Drill-Down — `/cardstock/dashboard`, `/cardstock/dashboard/async`, `/cardstock/dashboard/drilldown/{sku}`, `/cardstock/dashboard/export`)
  - `MutationsController` (Audit Trail Mutasi — `/cardstock/mutations`, `/cardstock/mutations/async`)

---

## 7. Rencana Eksekusi Bertahap (Waves)

| Wave | Fokus & Deliverable | Kriteria Selesai (DoD) |
| :--- | :--- | :--- |
| **Wave 1 — Fondasi Data, Master HR Timezone & RBAC** | 1. Alter `cabang` (`timezone`, `is_active`) dual-engine (`sql_postgree` & `sql_server`) + update form Master Cabang.<br>2. DDL 10 tabel `cardstock_*` + partial unique index + `pg_trgm` index.<br>3. Seed `CardstockRbacSeeder` (tambah `cardstock-opening-balance` + granular permission `cardstock.scans.*` / `cardstock.scanner.*`) + seed default `kategori_kegiatan` & `rules`.<br>4. 10 Model + 10 Observer + `CardstockScopeService`. | Migrasi jalan bersih di PostgreSQL (`pqsql_db_sdnportalapps`), semua permission muncul di `/master/role/{id}/createrolepermission`, dan scope cabang terbaca dari `users_karyawan` / `karyawan_cabang`. |
| **Wave 2 — Master Product (Blank Start), Kategori & Saldo Awal** | 1. Dinamisasi `/cardstock/items` (`SkuMasterFacade/Service`, pencarian Blank Start min. 3 karakter `< 500 ms`, multi-barcode 1:N, UoM dinamis `L1..Ln`, toggle `is_active`, import CSV/XLSX).<br>2. Dinamisasi `/cardstock/categories` (CRUD Kategori Kegiatan + matriks valid `MASUK/KELUAR × GOOD/BAD`).<br>3. Modul baru `/cardstock/opening-balances` (input manual, import, dan `Roll-Forward` bulan lalu). | TC-05 lulus (query `< 3` karakter tidak full scan), CRUD & import tercatat di `log_services` & `log_models`, saldo awal menyimpan `NUMERIC(18,4)` eksak. |
| **Wave 3 — Counting Flow Picker (3 Layar + Kamera Barcode)** | 1. Refactor `/cardstock/scanner` menjadi 3 layar bertahap responsif mobile/desktop:<br>&nbsp;&nbsp;- **Layar 1**: Konteks (`Kategori`, `Tipe`, `Lokasi` terfilter rules, tgl H lokal terkunci, auto-resume 1 `DRAFT` aktif, tombol Batal Draft 0 item).<br>&nbsp;&nbsp;- **Layar 2**: Kamera barcode (`html5-qrcode` / `@zxing/browser`, HTTPS) + fallback manual, bottom-sheet 1 barcode Multi-SKU, input UoM dinamis (`qty > 0`, desimal OK), scan ulang tambah baris baru, banner Remind in-app, Save Draft & Submit `"Yes"` + `Idempotency-Key`.<br>&nbsp;&nbsp;- **Layar 3**: History Hari H Read-Only + Back ke Layar 1. | TC-06 s/d TC-13, TC-23 lulus; 1 picker tidak bisa punya 2 `DRAFT` aktif; double-tap Submit aman via `Idempotency-Key`. |
| **Wave 4 — Hasil Counting (3 Tab), Validasi & Scheduler Timezone** | 1. Dinamisasi `/cardstock/scans` dengan 3 Tab Async (`Belum Submit`, `Siap Validasi`, `Terkunci`).<br>2. Fitur `Remind` manual (in-app banner + salin pesan / `wa.me`), `Force Submit & Validate` / `Reject/Cancel` untuk `DRAFT_LOCKED` H-1 (wajib reason).<br>3. Edit qty per baris saat `SUBMITTED` (optimistic locking `version` 409 Conflict + badge `"SKU ganda di sesi ini"` + `cardstock_counting_audit_trails`), `Validate Header` (kunci permanen), `Reject Header` (wajib reason).<br>4. Scheduler `cardstock:evaluate-cutoff` per menit sesuai `cabang.timezone` (WIB/WITA/WIT) + real-time cut-off guard. | TC-14 s/d TC-19, TC-24 lulus; header `VALIDATED` immutable; edit paralel Admin & BLC ditolak `409 Conflict`. |
| **Wave 5 — Report Analysis, Drill-Down, Export & Audit Mutations** | 1. Dinamisasi `/cardstock/dashboard` sebagai **Report Analysis / Kartu Stok**: filter **Cabang** (multi-select sesuai scope `karyawan_cabang` / `HO_ALL`, tanpa filter BU/Region), Lokasi `GOOD/BAD`, Kategori Kegiatan, Tipe Transaksi, SKU, Periode Bulan/Tahun; rumus `Saldo Awal + Masuk (VALIDATED) - Keluar (VALIDATED)` dengan rounding display *half up* maks. 2 desimal.<br>2. Drill-down per SKU (daftar sesi `VALIDATED`, picker, validator, waktu, lokasi/kategori).<br>3. Export CSV & XLSX native dengan sanitasi anti formula-injection (`=`, `+`, `-`, `@`).<br>4. Dinamisasi `/cardstock/mutations` untuk riwayat `cardstock_counting_audit_trails`. | TC-21 & TC-22 lulus; angka laporan hanya berasal dari `VALIDATED` sesuai scope cabang; export aman dari formula injection. |
| **Wave 6 — QA, Security & UAT Lapangan** | 1. Feature & Integration Test (PHPUnit) mencakup skenario kritis (anti-IDOR lintas cabang, partial unique index, optimistic locking, idempotency, cut-off WIB/WITA/WIT, kalkulasi saldo & filter lokasi `GOOD/BAD`, export safety).<br>2. Uji kamera barcode pada perangkat HP nyata via HTTPS.<br>3. Update `.agents/rules/`, `.ai/brain/`, dan `documentation/README.md`. | 100% test hijau pada DB test PostgreSQL, uji kamera HTTPS sukses, zero temuan High/Critical. |

---

## 8. Daftar Skenario Uji Kritis yang Diadopsi (Card Stocking Flow)

Fokus pengujian otomatis & UAT mencakup skenario inti dari PDF v1.2 yang relevan dengan Card Stocking Flow (tanpa BU/Region):
- **Anti-IDOR & Scope Cabang**: Picker/Admin/BLC cabang A tidak bisa mengakses atau memutasi sesi cabang B (`403/404`).
- **Master Blank Start & UoM Dinamis**: Query `< 3` karakter mengembalikan kosong; SKU dengan UoM `L1..L4+` hanya menyimpan UoM dengan `qty > 0` (`NUMERIC(18,4)`).
- **1 Draft Aktif & Idempotency**: Partial unique index menolak draft ke-2 (`409`); double-tap `Submit` dengan `Idempotency-Key` sama tidak menduplikasi transaksi.
- **Scan Berulang & Audit**: Scan barcode sama 2× menambah baris baru + menampilkan badge `"SKU ganda di sesi ini"` di layar Admin/BLC.
- **Timezone WIB/WITA/WIT & Cut-Off H-1**: Pergantian hari di WITA mengunci draft WITA ke `DRAFT_LOCKED` tanpa mengganggu WIB; lewat 23:59:59 H+1 mengubah ke `EXPIRED`.
- **Optimistic Locking & Immutability**: Edit paralel dengan `version` lama ditolak `409 Conflict`; header `VALIDATED` tidak bisa diedit/ditolak oleh role mana pun.
- **Report Akurasi & Export Safety**: Hanya transaksi `VALIDATED` yang dihitung per cabang & lokasi `GOOD/BAD`; sel berawalan `= + - @` disanitasi saat ekspor CSV/XLSX.
