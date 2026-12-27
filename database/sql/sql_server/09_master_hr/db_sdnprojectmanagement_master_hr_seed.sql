-- ============================================================================
-- SQL Server (sqlsrv) Seed — Master HR (cabang, departemen, jabatan, karyawan, users_karyawan)
-- Database: db_sdnprojectmanagement
-- ============================================================================

DECLARE @now DATETIME2(0) = SYSDATETIME();
DECLARE @UserId BIGINT;

-- 1. Cabang
INSERT INTO dbo.cabang (kode_cabang, nama_cabang, alamat_cabang, telepon_cabang, lat, [long], radius_cabang, created_at, updated_at)
SELECT c.kode_cabang, c.nama_cabang, c.alamat_cabang, c.telepon_cabang, c.lat, c.[long], c.radius_cabang, @now, @now
FROM (VALUES
    (N'PST', N'Kantor Pusat (HO)',     N'Jl. Raya Utama No. 1, Jakarta',      N'021-5550100', N'-6.200000', N'106.816666', 100),
    (N'BDG', N'Cabang Bandung',        N'Jl. Soekarno Hatta No. 102, Bandung', N'022-7501234', N'-6.917464', N'107.619123', 100),
    (N'SBY', N'Cabang Surabaya',       N'Jl. Ahmad Yani No. 88, Surabaya',     N'031-8281234', N'-7.257472', N'112.752088', 100)
) AS c(kode_cabang, nama_cabang, alamat_cabang, telepon_cabang, lat, [long], radius_cabang)
WHERE NOT EXISTS (SELECT 1 FROM dbo.cabang x WHERE x.kode_cabang = c.kode_cabang);

-- 2. Departemen
INSERT INTO dbo.departemen (kode_dept, nama_dept, created_at, updated_at)
SELECT d.kode_dept, d.nama_dept, @now, @now
FROM (VALUES
    (N'ITD', N'IT & Software Engineering'),
    (N'HRD', N'Human Resources & GA'),
    (N'FIN', N'Finance & Accounting'),
    (N'OPS', N'Operations & Warehouse')
) AS d(kode_dept, nama_dept)
WHERE NOT EXISTS (SELECT 1 FROM dbo.departemen x WHERE x.kode_dept = d.kode_dept);

-- 3. Jabatan
INSERT INTO dbo.jabatan (kode_jabatan, nama_jabatan, created_at, updated_at)
SELECT j.kode_jabatan, j.nama_jabatan, @now, @now
FROM (VALUES
    (N'TL',  N'Tech Lead'),
    (N'ENG', N'Software Engineer'),
    (N'PM',  N'Project Manager'),
    (N'ADM', N'System Administrator'),
    (N'SPV', N'Supervisor')
) AS j(kode_jabatan, nama_jabatan)
WHERE NOT EXISTS (SELECT 1 FROM dbo.jabatan x WHERE x.kode_jabatan = j.kode_jabatan);

-- 4. Karyawan
IF NOT EXISTS (SELECT 1 FROM dbo.karyawan WHERE nik = N'202400001')
BEGIN
    INSERT INTO dbo.karyawan (
        nik, no_ktp, nama_karyawan, tempat_lahir, tanggal_lahir, alamat, no_hp,
        jenis_kelamin, kode_cabang, kode_dept, kode_jabatan, tanggal_masuk,
        status_karyawan, status_aktif_karyawan, created_at, updated_at
    )
    VALUES (
        N'202400001', N'3201010101950001', N'Irshandy Juniar Hardadi', N'Jakarta', '1995-06-15',
        N'Jakarta Selatan, DKI Jakarta', N'+62 812-3456-7890', N'L',
        N'PST', N'ITD', N'TL', '2022-01-10', N'T', N'1', @now, @now
    );
END;

-- 5. Pivot users_karyawan
SELECT TOP 1 @UserId = id
FROM dbo.users
WHERE username IN (N'irshandy.hardadi', N'admin')
ORDER BY CASE WHEN username = N'irshandy.hardadi' THEN 0 ELSE 1 END;

IF @UserId IS NOT NULL
   AND NOT EXISTS (SELECT 1 FROM dbo.users_karyawan WHERE id_user = @UserId OR nik = N'202400001')
BEGIN
    INSERT INTO dbo.users_karyawan (id_user, nik, created_at, updated_at)
    VALUES (@UserId, N'202400001', @now, @now);
END;

-- 6. Pivot karyawan_cabang (1 Karyawan punya banyak Cabang)
INSERT INTO dbo.karyawan_cabang (nik, kode_cabang, created_at, updated_at)
SELECT kc.nik, kc.kode_cabang, @now, @now
FROM (VALUES
    (N'202400001', N'PST'),
    (N'202400001', N'BDG')
) AS kc(nik, kode_cabang)
WHERE EXISTS (SELECT 1 FROM dbo.karyawan k WHERE k.nik = kc.nik)
  AND EXISTS (SELECT 1 FROM dbo.cabang c WHERE c.kode_cabang = kc.kode_cabang)
  AND NOT EXISTS (
      SELECT 1 FROM dbo.karyawan_cabang x WHERE x.nik = kc.nik AND x.kode_cabang = kc.kode_cabang
  );
GO
