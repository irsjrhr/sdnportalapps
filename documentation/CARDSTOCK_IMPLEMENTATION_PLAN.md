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

## 5. Alur Transaksi Aktual (Simplified 1-Click Direct Commit — Tanpa Draft/Status)

> **Penyesuaian Operasional (Final)**: Mengikuti alur mockup Quantum Scanner & kebutuhan gudang, proses **Draft / Submit bertahap / Validasi terpisah ditiadakan**. Seluruh transaksi yang dikonfirmasi di Terminal Scanner langsung tercatat valid di database (`cardstock_counting_headers` telah disederhanakan melalui migrasi dual-engine `2026_01_01_100002_simplify_cardstock_counting_headers` tanpa kolom `status`, `draft_*`, `validated_*`, `rejected_*`, `cancelled_*`, `reminded_*`).

```text
[Terminal Scanner (/cardstock/scanner)]
  └── Operator pilih Mode (IN/OUT), Cabang, Kategori Kegiatan, Lokasi (GOOD/BAD)
        └── Scan Barcode (Kamera Live / USB Gun) atau Cari SKU Manual (submit-only min. 3 huruf)
              └── Atur Qty Multi-UoM (NUMERIC(18,4)) di Box Pending
                    └── Klik 1x "Konfirm Item" / "Konfirm Semua" (CountingPickerService::quickCommit)
                          ├── Langsung tersimpan valid ke cardstock_counting_headers + cardstock_counting_details
                          ├── Tercatat ke cardstock_counting_audit_trails (HEADER_CREATED, ITEM_ADDED)
                          ├── Langsung tampil Read-Only di "Riwayat Scan Operator" (khusus Hari Ini)
                          ├── Langsung tampil di "Manage Data Scan" (/cardstock/scans — Admin koreksi Qty/UoM optimistic lock `version` atau Void/Aktifkan)
                          └── Langsung terhitung real-time di "Dashboard Inventory" (/cardstock/dashboard — Stock Awal + In − Out)
```

- **Standarisasi Timezone & Carbon (`AppDateTime`)**:
  - `config/app.php` memakai `timezone = env('APP_TIMEZONE', 'Asia/Jakarta')` dan helper global `App\Support\DateTime\AppDateTime` (`WIB` / `WITA` / `WIT`).
  - Model `CardstockCountingHeader`, `CardstockCountingDetail`, dan `CardstockCountingAuditTrail` memakai `protected $dateFormat = 'Y-m-d H:i:sP';` agar PostgreSQL `TIMESTAMPTZ` selalu menyimpan offset timezone eksplisit.

---

## 6. Arsitektur Kode (`sdnportalapps` Standard)

### 6.1 Models & Mandatory Observers
- **Models**: `app/Models/Cardstock/` (`CardstockKategoriKegiatan`, `CardstockKategoriKegiatanRule`, `CardstockSkuMaster`, `CardstockSkuBarcode`, `CardstockSkuUom`, `CardstockOpeningBalance`, `CardstockCountingHeader`, `CardstockCountingDetail`, `CardstockCountingAuditTrail`, `CardstockIdempotencyKey`). Tanpa `SoftDeletes`.
- **Observers**: `app/Observers/Cardstock/*Observer.php` (didaftarkan di `AppServiceProvider::boot()`), menerapkan `Auditable::recordModelAudit()` (`log_models`).

### 6.2 3-Tier Services Pipeline (`app/Services/CardstockServices/`)
- `CardstockScopeService` — helper otorisasi cakupan cabang dari `users_karyawan` + `karyawan_cabang` + `cardstock.scope.all` (`HO_ALL`) + anti-IDOR.
- `SkuMasterFacade` / `SkuMasterService` — CRUD Master Barang & Barcode 1:N, UoM dinamis `L1..Ln`, `get_by_barcode`, `get_quick_lookup`.
- `KategoriKegiatanFacade` / `KategoriKegiatanService` — CRUD Kategori Kegiatan + matriks aturan valid `MASUK/KELUAR × GOOD/BAD`.
- `OpeningBalanceFacade` / `OpeningBalanceService` — CRUD Saldo Awal Bulan & `rollForward`.
- `CountingPickerFacade` / `CountingPickerService` — `get_context_options`, `get_operator_logs` (khusus Hari Ini, Read-Only), `quickCommit` (1× konfirmasi langsung valid).
- `ScanManagementFacade` / `ScanManagementService` — `get_filters`, `get_data` (Grouped Per Cabang, 6 filter identik dengan Dashboard), `updateItem` (optimistic locking `version` 409 Conflict), `voidItem` (`is_voided = true`), `restoreVoidItem`.
- `CardstockReportFacade` / `CardstockReportService` — `get_filters`, `get_dashboard_data` (6 KPI Horizontal Slider + Grouped Per SKU `Kar/Pack/Pcs` + rounding *half-up* maks. 2 desimal), `get_export_rows` (CSV anti formula-injection).

### 6.3 Controllers & Routing (`routes/web.php` — SECTION FE vs SECTION BE `api-data`)
- **Master Cardstock (`/master/cardstock/*`)**:
  - `ItemsController` (`/master/cardstock/items`, `/async`, `/master/api-data/cardstock/items/*`, `/cardstock/items/{quick-lookup,by-barcode}`)
  - `CategoriesController` (`/master/cardstock/categories`, `/async`, `/master/api-data/cardstock/categories/*`)
  - `OpeningBalanceController` (`/master/cardstock/opening-balances`, `/async`, `/master/api-data/cardstock/opening-balances/*`)
- **Operasional Cardstock (`/cardstock/*`)**:
  - `ScannerController` (`/cardstock/scanner`, `/cardstock/scanner/operator-logs`, `/cardstock/api-data/counting/quick-commit`)
  - `ScansController` (`/cardstock/scans`, `/cardstock/scans/async`, `/cardstock/api-data/scans/items/{detailId}`, `/void`, `/restore`)
  - `DashboardController` (`/cardstock/dashboard`, `/cardstock/dashboard/async`, `/cardstock/dashboard/export`)
  - `MutationsController` (`/cardstock/mutations`, `/cardstock/mutations/async` — *Wave 6*)

---

## 7. Status Eksekusi Bertahap (Waves)

| Wave | Status | Fokus & Deliverable |
| :--- | :---: | :--- |
| **Wave 1 — Fondasi Data, Timezone & RBAC** | **SELESAI** | Alter `cabang` (`timezone`, `is_active`), DDL & Seeder dual-engine (`sql_postgree` & `sql_server`), 10 Model + 10 Observer (tanpa `SoftDeletes`), `CardstockScopeService`, `CardstockRbacSeeder`. |
| **Wave 2 — Master Cardstock (`/master/cardstock/*`)** | **SELESAI** | CRUD async penuh + modal interaktif & filter submit-only untuk `items` (multi-barcode + UoM dinamis, paginasi langsung 10/halaman), `categories` (rules matrix), dan `opening-balances` (manual + roll-forward). |
| **Wave 3 — Terminal Scanner (`/cardstock/scanner`)** | **SELESAI** | Mempertahankan 100% mockup **Quantum Barcode & Camera Terminal** (`scanner.css`), lookup DB barcode 1:N Multi-SKU + cari SKU manual (submit-only), 1× klik **Konfirm Item / Konfirm Semua** langsung tersimpan valid (`quickCommit`), dan **Riwayat Scan Operator** Read-Only khusus Hari Ini. |
| **Wave 4 — Manage Data Scan (`/cardstock/scans`) & Simplify DB** | **SELESAI** | Migrasi dual-engine `2026_01_01_100002_simplify_cardstock_counting_headers` (hapus kolom `status`/draft/validasi), dinamisasi `/cardstock/scans` Grouped Per Cabang dengan 6 filter submit-only identik Dashboard + self-hosted **Flatpickr Calendar** default Hari Ini, Edit Qty/UoM (optimistic lock `version` 409) & Void/Aktifkan (`is_voided`). |
| **Wave 5 — Dashboard Inventory (`/cardstock/dashboard`)** | **SELESAI** | Mempertahankan mockup `warehouse.css`: **6 KPI Horizontal Overflow Slider** (`Stock Awal`, `Stock In`, `Stock Out`, `Saldo Akhir`, `Total SKU Barang`, `Total Transaksi Scan`), tabel **Grouped Per SKU (`Kar/Pack/Pcs`)**, Flatpickr Calendar default Hari Ini, 6 filter submit-only, dan Export CSV anti formula-injection. |
| **Wave 6 — Log Mutasi (`/cardstock/mutations`) & QA/UAT** | **BERIKUTNYA** | Dinamisasi `/cardstock/mutations` untuk menampilkan riwayat `cardstock_counting_audit_trails`, pengujian kamera HTTPS di perangkat mobile, dan Feature Test otomatis. |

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
