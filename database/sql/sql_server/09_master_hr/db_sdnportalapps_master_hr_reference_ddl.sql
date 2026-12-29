-- ============================================================================
-- SQL Server (sqlsrv) DDL — Master HR Referensi:
--   1. mst_status_karyawan (status_karyawan -> kode_status_karyawan)
--   2. mst_branch_region   (kode_region -> territory_code)
--   3. status_kawin        (kode_status_kawin -> kode_status_kawin)
-- Database: db_sdnportalapps (Koneksi: db_core)
-- ============================================================================

IF OBJECT_ID(N'dbo.mst_status_karyawan', N'U') IS NULL
BEGIN
    CREATE TABLE dbo.mst_status_karyawan (
        id_mst_status_karyawan BIGINT IDENTITY(1,1) NOT NULL,
        kode_status_karyawan   NVARCHAR(10) NOT NULL,
        status_karyawan        NVARCHAR(100) NOT NULL,
        created_at             DATETIME2(0) NULL,
        updated_at             DATETIME2(0) NULL,

        CONSTRAINT PK_mst_status_karyawan PRIMARY KEY CLUSTERED (id_mst_status_karyawan),
        CONSTRAINT UQ_mst_status_karyawan_kode UNIQUE (kode_status_karyawan)
    );
END;

IF OBJECT_ID(N'dbo.mst_branch_region', N'U') IS NULL
BEGIN
    CREATE TABLE dbo.mst_branch_region (
        territory_code NVARCHAR(20) NOT NULL,
        region         NVARCHAR(100) NOT NULL,
        is_active      BIT NOT NULL CONSTRAINT DF_mst_branch_region_active DEFAULT 1,
        created_at     DATETIME2(0) NULL,
        updated_at     DATETIME2(0) NULL,

        CONSTRAINT PK_mst_branch_region PRIMARY KEY CLUSTERED (territory_code)
    );
END;

IF OBJECT_ID(N'dbo.status_kawin', N'U') IS NULL
BEGIN
    CREATE TABLE dbo.status_kawin (
        kode_status_kawin NVARCHAR(10) NOT NULL,
        status_kawin      NVARCHAR(100) NOT NULL,
        created_at        DATETIME2(0) NULL,
        updated_at        DATETIME2(0) NULL,

        CONSTRAINT PK_status_kawin PRIMARY KEY CLUSTERED (kode_status_kawin)
    );
END;

DECLARE @v_now DATETIME2(0) = SYSDATETIME();

MERGE dbo.mst_status_karyawan AS t
USING (VALUES
    (N'T', N'Tetap'), (N'K', N'Kontrak'), (N'M', N'Magang'),
    (N'H', N'Harian'), (N'O', N'Outsourcing'), (N'P', N'Probation')
) AS s(kode_status_karyawan, status_karyawan)
ON t.kode_status_karyawan = s.kode_status_karyawan
WHEN MATCHED THEN UPDATE SET t.status_karyawan = s.status_karyawan, t.updated_at = @v_now
WHEN NOT MATCHED THEN INSERT (kode_status_karyawan, status_karyawan, created_at, updated_at) VALUES (s.kode_status_karyawan, s.status_karyawan, @v_now, @v_now);

MERGE dbo.status_kawin AS t
USING (VALUES
    (N'TK', N'Tidak Kawin'),
    (N'K0', N'Kawin Belum Punya Tanggungan'),
    (N'K1', N'Kawin Punya Tanggungan 1'),
    (N'K2', N'Kawin Punya Tanggungan 2'),
    (N'K3', N'Kawin Punya Tanggungan 3'),
    (N'HB', N'Telah Berpisah Secara Hukum / Janda / Duda')
) AS s(kode_status_kawin, status_kawin)
ON t.kode_status_kawin = s.kode_status_kawin
WHEN MATCHED THEN UPDATE SET t.status_kawin = s.status_kawin, t.updated_at = @v_now
WHEN NOT MATCHED THEN INSERT (kode_status_kawin, status_kawin, created_at, updated_at) VALUES (s.kode_status_kawin, s.status_kawin, @v_now, @v_now);

MERGE dbo.mst_branch_region AS t
USING (VALUES
    (N'HO', N'Head Office', 1),
    (N'REG-1', N'Region 1 — Sumatera', 1),
    (N'REG-2', N'Region 2 — Jabodetabek & Banten', 1),
    (N'REG-3', N'Region 3 — Jawa Barat', 1),
    (N'REG-4', N'Region 4 — Jawa Tengah & DIY', 1),
    (N'REG-5', N'Region 5 — Jawa Timur & Bali', 1),
    (N'REG-6', N'Region 6 — Kalimantan & Sulawesi', 1)
) AS s(territory_code, region, is_active)
ON t.territory_code = s.territory_code
WHEN MATCHED THEN UPDATE SET t.region = s.region, t.is_active = s.is_active, t.updated_at = @v_now
WHEN NOT MATCHED THEN INSERT (territory_code, region, is_active, created_at, updated_at) VALUES (s.territory_code, s.region, s.is_active, @v_now, @v_now);
GO
