-- ============================================================================
-- SQL Server (sqlsrv) DDL — Extend Kolom Tabel Karyawan (HRIS / Presensi Ready)
-- Database: db_sdnportalapps (Koneksi: db_core)
-- Menambahkan 12 kolom tambahan (idempotent COL_LENGTH guard)
-- ============================================================================

IF COL_LENGTH(N'dbo.karyawan', N'no_bpjs') IS NULL
    ALTER TABLE dbo.karyawan ADD no_bpjs NVARCHAR(30) NULL;

IF COL_LENGTH(N'dbo.karyawan', N'kode_status_kawin') IS NULL
    ALTER TABLE dbo.karyawan ADD kode_status_kawin NVARCHAR(10) NULL;

IF COL_LENGTH(N'dbo.karyawan', N'pendidikan_terakhir') IS NULL
    ALTER TABLE dbo.karyawan ADD pendidikan_terakhir NVARCHAR(20) NULL;

IF COL_LENGTH(N'dbo.karyawan', N'kode_region') IS NULL
    ALTER TABLE dbo.karyawan ADD kode_region NVARCHAR(10) NULL;

IF COL_LENGTH(N'dbo.karyawan', N'kode_jadwal') IS NULL
    ALTER TABLE dbo.karyawan ADD kode_jadwal NVARCHAR(10) NULL;

IF COL_LENGTH(N'dbo.karyawan', N'pin') IS NULL
    ALTER TABLE dbo.karyawan ADD pin NVARCHAR(20) NULL;

IF COL_LENGTH(N'dbo.karyawan', N'tanggal_nonaktif') IS NULL
    ALTER TABLE dbo.karyawan ADD tanggal_nonaktif DATE NULL;

IF COL_LENGTH(N'dbo.karyawan', N'tanggal_off_gaji') IS NULL
    ALTER TABLE dbo.karyawan ADD tanggal_off_gaji DATE NULL;

IF COL_LENGTH(N'dbo.karyawan', N'lock_location') IS NULL
    ALTER TABLE dbo.karyawan ADD lock_location NCHAR(1) NOT NULL CONSTRAINT DF_karyawan_lock_location DEFAULT N'1';

IF COL_LENGTH(N'dbo.karyawan', N'lock_jam_kerja') IS NULL
    ALTER TABLE dbo.karyawan ADD lock_jam_kerja NCHAR(1) NOT NULL CONSTRAINT DF_karyawan_lock_jam_kerja DEFAULT N'1';

IF COL_LENGTH(N'dbo.karyawan', N'password') IS NULL
    ALTER TABLE dbo.karyawan ADD [password] NVARCHAR(255) NULL;

IF COL_LENGTH(N'dbo.karyawan', N'nik_atasan') IS NULL
    ALTER TABLE dbo.karyawan ADD nik_atasan NVARCHAR(20) NULL;

IF NOT EXISTS (SELECT 1 FROM sys.indexes WHERE name = N'IX_karyawan_kode_region' AND object_id = OBJECT_ID(N'dbo.karyawan'))
    CREATE INDEX IX_karyawan_kode_region ON dbo.karyawan (kode_region);

IF NOT EXISTS (SELECT 1 FROM sys.indexes WHERE name = N'IX_karyawan_nik_atasan' AND object_id = OBJECT_ID(N'dbo.karyawan'))
    CREATE INDEX IX_karyawan_nik_atasan ON dbo.karyawan (nik_atasan);
GO
