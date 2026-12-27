# Panduan Relasi Master HR: Users, Karyawan, Cabang Utama & Multi-Cabang

Dokumen ini menjelaskan arsitektur relasi, aturan bisnis, mekanisme sinkronisasi, serta perilaku UI untuk modul **Master HR & Organisasi** pada `db_sdnprojectmanagement` / `pqsql-dbsdnprojectmanagement`.

---

## 1. Arsitektur & Diagram Relasi

```
+---------+        1 : 1         +----------------+        1 : 1         +----------+
|  users  | <------------------> | users_karyawan | <------------------> | karyawan |
+---------+   UNIQUE(id_user)    +----------------+     UNIQUE(nik)      +----------+
                                                                            |    |
                              Cabang Utama (Wajib 1)                        |    | Akses Multi-Cabang (1 : N)
                              karyawan.kode_cabang                          |    | karyawan_cabang
                                      |                                     |    |
                                      v                                     |    v
                                +------------+                              |  +-----------------+
                                |   cabang   | <----------------------------+  | karyawan_cabang |
                                +------------+    UNIQUE(nik, kode_cabang)     +-----------------+
```

### Tabel Terkait
1. **`cabang`** (`kode_cabang` PK, `nama_cabang`, `alamat_cabang`, `telepon_cabang`, `lat`, `long`, `radius_cabang`)
2. **`departemen`** (`kode_dept` PK, `nama_dept`)
3. **`jabatan`** (`kode_jabatan` PK, `nama_jabatan`)
4. **`karyawan`** (`nik` PK, `kode_cabang` FK -> `cabang`, `kode_dept` FK -> `departemen`, `kode_jabatan` FK -> `jabatan`, `no_ktp`, `nama_karyawan`, `no_hp`, `jenis_kelamin`, `tanggal_masuk`, `status_karyawan`, `status_aktif_karyawan`, dll.)
5. **`karyawan_cabang`** (`id` PK, `nik` FK -> `karyawan`, `kode_cabang` FK -> `cabang`, `UNIQUE(nik, kode_cabang)`)
6. **`users_karyawan`** (`id` PK, `id_user` FK -> `users` `UNIQUE`, `nik` FK -> `karyawan` `UNIQUE`)

---

## 2. Mekanisme Relasi `users` <-> `karyawan` (`1 User = 1 Karyawan`)

Relasi antara akun login (`users`) dan data kepegawaian (`karyawan`) dipisahkan ke tabel pivot `users_karyawan` agar siklus hidup akun login dan data karyawan tetap independen.

### Aturan Bisnis
1. **Kardinalitas Ketat `1 : 1`**:
   - Satu akun `users` hanya dapat terhubung ke **maksimal 1** `karyawan` (`UNIQUE(id_user)`).
   - Satu `karyawan` hanya dapat terhubung ke **maksimal 1** akun `users` (`UNIQUE(nik)`).
   - Validasi duplikasi dan integritas dijaga pada `UserKaryawanObserver` dan `MasterHrService::link_or_create_user_for_karyawan()`.
2. **Pemisahan Form Karyawan & Penautan Akun User**:
   - Modal Tambah/Edit Karyawan (`#karyawanModal`) **tidak** mencampur pembuatan user; penautan user dilakukan melalui tombol khusus pada tabel karyawan (`#createUserKaryawanModal`) yang memiliki 2 tab:
     - **Buat User Baru** *(tab default)*: otomatis mengisi `username = NIK`, `password = NIK`, `email = NIK@sdn.id`, dan role default `karyawan`.
     - **Sambungkan User Ada**: pencarian *live typing* terhadap user yang belum memiliki relasi di `users_karyawan` (`User::whereDoesntHave('userKaryawan')`).
3. **Aturan Lepas Relasi (`unlink-user`)**:
   - Aksi **Lepas User** (`DELETE /master/api-data/karyawan/{nik}/unlink-user`) **hanya menghapus baris relasi di `users_karyawan`**.
   - Akun `users` **tidak ikut terhapus** dan kembali tersedia untuk ditautkan ke karyawan lain bila diperlukan.
4. **Inspeksi Relasi dari Master Users (`#userKaryawanModal`)**:
   - Pada halaman Master Users (`/master/users`), tombol **Relasi Data Karyawan** menampilkan modal detail lengkap berisi:
     - **Card 1 — Detail Akun User**: avatar inisial, nama, `@username`, `ID #`, email, daftar role, tanggal terdaftar, serta status relasi (`Terhubung ke Karyawan` / `Belum Terhubung`).
     - **Card 2 — Profil Karyawan**: NIK, nama lengkap, departemen, jabatan, no. HP, status kerja, jenis kelamin, tanggal masuk, dan status aktif.
     - **Card 3 — Kantor Cabang & Akses Multi-Cabang**: highlight **Cabang Utama** (nama, kode, alamat, koordinat & radius geofence) serta grid daftar **Akses Multi-Cabang**.
     - Jika belum terhubung, modal menampilkan *empty state* tanpa error beserta tautan ke Master Karyawan.
5. **Sinkronisasi ke `/setting/account`**:
   - Halaman **Account Information** (`/setting/account`) membaca data `users` + `users_karyawan` + `karyawan` + `settings_user_profiles`, dan pembaruan profil pada user yang terhubung ke karyawan ikut menyinkronkan data dasar karyawan terkait.

---

## 3. Aturan Relasi Karyawan dengan Cabang Utama & Multi-Cabang

Setiap karyawan memiliki **1 Cabang Utama** (`karyawan.kode_cabang`) dan dapat memiliki **banyak cabang akses** (`karyawan_cabang`).

### Aturan Bisnis & Sinkronisasi
1. **Cabang Utama Wajib Masuk ke `karyawan_cabang`**:
   - Setiap operasi `create_karyawan`, `update_karyawan`, dan `sync_karyawan_cabang` di `MasterHrService` memanggil `syncCabangPivot($nik, array_merge([$karyawan->kode_cabang], $aksesCabang))`.
   - Artinya, kode **Cabang Utama** (`karyawan.kode_cabang`) **wajib selalu ada** di dalam tabel pivot `karyawan_cabang` dan tidak boleh terlepas selama menjadi cabang utama.
2. **UI Terpadu (1 Loop) di Modal Tambah/Edit Karyawan (`#karyawanModal`)**:
   - **Section 3 — Kantor Cabang & Akses Multi-Cabang** hanya melakukan **1 kali loop** `@foreach ($cabangs ?? [] as $c)`:
     - Setiap kartu cabang memiliki **checkbox `akses_cabang[]`** dan **radio `Jadikan Cabang Utama` (`kode_cabang`)**.
     - Memilih radio **Cabang Utama** otomatis mencentang checkbox akses cabang tersebut dan menyorot kartu dengan badge `Utama`.
     - Mencentang checkbox saat belum ada Cabang Utama otomatis menjadikannya Cabang Utama; meng-uncheck checkbox Cabang Utama otomatis memindahkan pilihan Cabang Utama ke cabang tercentang berikutnya.
3. **Modal Set Multi-Cabang + Live Map Preview (`#setCabangKaryawanModal`)**:
   - Diperuntukkan untuk pengaturan cepat akses cabang karyawan beserta opsi mengubah **Cabang Utama** (`kode_cabang`) melalui endpoint `PUT /master/api-data/karyawan/{nik}/cabang`.
   - Dilengkapi **Preview Peta Leaflet** di sebelah kanan yang menampilkan pin marker & lingkaran radius geofence secara *real-time* sesuai checkbox cabang yang dipilih (biru `#0d6efd` untuk **Cabang Utama**, cyan `#0dcaf0` untuk cabang akses lainnya), serta tombol cepat **Semua** dan **Reset** (kembali ke Cabang Utama saja).

---

## 4. Validasi Observer (`validateDeleteSoft`) & Guard Relasi

Seluruh model HR menggunakan Observer di `app/Observers/Master/` yang didaftarkan di `AppServiceProvider::boot()`:
- `CabangObserver`: menolak penghapusan cabang apabila masih digunakan sebagai `kode_cabang` utama pada `karyawan` atau masih terdaftar di `karyawan_cabang`.
- `DepartemenObserver`: menolak penghapusan departemen apabila masih memiliki `karyawan` aktif.
- `JabatanObserver`: menolak penghapusan jabatan apabila masih memiliki `karyawan` aktif.
- `KaryawanObserver`: memvalidasi integritas `kode_cabang`, `kode_dept`, `kode_jabatan` serta menjaga relasi saat penghapusan.
- `KaryawanCabangObserver` & `UserKaryawanObserver`: mencatat audit log (`Auditable`) dan menjaga keunikan relasi pivot.

---

## 5. Referensi File Implementasi

- **Models**: `app/Models/Master/{Cabang,Departemen,Jabatan,Karyawan,KaryawanCabang,UserKaryawan,User}.php`
- **Observers**: `app/Observers/Master/{Cabang,Departemen,Jabatan,Karyawan,KaryawanCabang,UserKaryawan}Observer.php`
- **Service & Facade**: `app/Services/MasterServices/BusinessClass/{MasterHrService,UserService}.php`, `app/Services/MasterServices/FaceCade/{MasterHrFacade,UserFacade}.php`
- **Controllers**: `app/Http/Controllers/Master/{Cabang,Departemen,Jabatan,Karyawan,Users}Controller.php`
- **Views**: `resources/views/master/{cabang,departemen,jabatan,karyawan,users}/{index,index_async}.blade.php`
- **SQL DDL & Seed**:
  - PostgreSQL: `database/sql/sql_postgree/09_master_hr/db_sdnprojectmanagement_master_hr_{ddl,seed}.sql`
  - SQL Server: `database/sql/sql_server/09_master_hr/db_sdnprojectmanagement_master_hr_{ddl,seed}.sql`
  - RBAC Seed: `01_core_rbac_logging/db_sdnprojectmanagement_master_hr_rbac_seed.sql`
