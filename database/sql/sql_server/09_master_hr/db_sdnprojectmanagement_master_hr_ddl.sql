-- ============================================================================
-- SQL Server (sqlsrv) DDL — Master HR (cabang, departemen, jabatan, karyawan, users_karyawan)
-- Database: db_sdnprojectmanagement
-- ============================================================================

IF OBJECT_ID(N'dbo.cabang', N'U') IS NULL
BEGIN
    CREATE TABLE dbo.cabang (
        kode_cabang    NVARCHAR(10) NOT NULL,
        nama_cabang    NVARCHAR(100) NOT NULL,
        alamat_cabang  NVARCHAR(255) NULL,
        telepon_cabang NVARCHAR(20) NULL,
        lat            NVARCHAR(30) NULL,
        [long]         NVARCHAR(30) NULL,
        radius_cabang  SMALLINT NOT NULL CONSTRAINT DF_cabang_radius DEFAULT 0,
        created_at     DATETIME2(0) NULL,
        updated_at     DATETIME2(0) NULL,

        CONSTRAINT PK_cabang PRIMARY KEY CLUSTERED (kode_cabang)
    );
END
ELSE
BEGIN
    IF COL_LENGTH(N'dbo.cabang', N'lat') IS NULL
        ALTER TABLE dbo.cabang ADD lat NVARCHAR(30) NULL;
    IF COL_LENGTH(N'dbo.cabang', N'long') IS NULL
        ALTER TABLE dbo.cabang ADD [long] NVARCHAR(30) NULL;
    IF COL_LENGTH(N'dbo.cabang', N'lokasi_cabang') IS NOT NULL
        ALTER TABLE dbo.cabang DROP COLUMN lokasi_cabang;
END;

IF OBJECT_ID(N'dbo.departemen', N'U') IS NULL
BEGIN
    CREATE TABLE dbo.departemen (
        kode_dept  NVARCHAR(10) NOT NULL,
        nama_dept  NVARCHAR(100) NOT NULL,
        created_at DATETIME2(0) NULL,
        updated_at DATETIME2(0) NULL,

        CONSTRAINT PK_departemen PRIMARY KEY CLUSTERED (kode_dept)
    );
END;

IF OBJECT_ID(N'dbo.jabatan', N'U') IS NULL
BEGIN
    CREATE TABLE dbo.jabatan (
        kode_jabatan NVARCHAR(10) NOT NULL,
        nama_jabatan NVARCHAR(100) NOT NULL,
        created_at   DATETIME2(0) NULL,
        updated_at   DATETIME2(0) NULL,

        CONSTRAINT PK_jabatan PRIMARY KEY CLUSTERED (kode_jabatan)
    );
END;

IF OBJECT_ID(N'dbo.karyawan', N'U') IS NULL
BEGIN
    CREATE TABLE dbo.karyawan (
        nik                   NVARCHAR(20) NOT NULL,
        no_ktp                NVARCHAR(20) NULL,
        nama_karyawan         NVARCHAR(120) NOT NULL,
        tempat_lahir          NVARCHAR(60) NULL,
        tanggal_lahir         DATE NULL,
        alamat                NVARCHAR(255) NULL,
        no_hp                 NVARCHAR(20) NULL,
        jenis_kelamin         NCHAR(1) NULL,
        kode_cabang           NVARCHAR(10) NOT NULL,
        kode_dept             NVARCHAR(10) NOT NULL,
        kode_jabatan          NVARCHAR(10) NOT NULL,
        tanggal_masuk         DATE NULL,
        status_karyawan       NCHAR(1) NOT NULL CONSTRAINT DF_karyawan_status DEFAULT N'T',
        foto                  NVARCHAR(255) NULL,
        status_aktif_karyawan NCHAR(1) NOT NULL CONSTRAINT DF_karyawan_aktif DEFAULT N'1',
        created_at            DATETIME2(0) NULL,
        updated_at            DATETIME2(0) NULL,

        CONSTRAINT PK_karyawan PRIMARY KEY CLUSTERED (nik),
        CONSTRAINT FK_karyawan_cabang FOREIGN KEY (kode_cabang) REFERENCES dbo.cabang (kode_cabang) ON UPDATE CASCADE ON DELETE NO ACTION,
        CONSTRAINT FK_karyawan_dept FOREIGN KEY (kode_dept) REFERENCES dbo.departemen (kode_dept) ON UPDATE CASCADE ON DELETE NO ACTION,
        CONSTRAINT FK_karyawan_jabatan FOREIGN KEY (kode_jabatan) REFERENCES dbo.jabatan (kode_jabatan) ON UPDATE CASCADE ON DELETE NO ACTION
    );
END;

IF OBJECT_ID(N'dbo.users_karyawan', N'U') IS NULL
BEGIN
    CREATE TABLE dbo.users_karyawan (
        id         BIGINT IDENTITY(1,1) NOT NULL,
        id_user    BIGINT NOT NULL,
        nik        NVARCHAR(20) NOT NULL,
        created_at DATETIME2(0) NULL,
        updated_at DATETIME2(0) NULL,

        CONSTRAINT PK_users_karyawan PRIMARY KEY CLUSTERED (id),
        CONSTRAINT UQ_users_karyawan_id_user UNIQUE (id_user),
        CONSTRAINT UQ_users_karyawan_nik UNIQUE (nik),
        CONSTRAINT FK_users_karyawan_user FOREIGN KEY (id_user) REFERENCES dbo.users (id) ON DELETE CASCADE,
        CONSTRAINT FK_users_karyawan_nik FOREIGN KEY (nik) REFERENCES dbo.karyawan (nik) ON UPDATE CASCADE ON DELETE NO ACTION
    );
END;

IF OBJECT_ID(N'dbo.karyawan_cabang', N'U') IS NULL
BEGIN
    CREATE TABLE dbo.karyawan_cabang (
        id          BIGINT IDENTITY(1,1) NOT NULL,
        nik         NVARCHAR(20) NOT NULL,
        kode_cabang NVARCHAR(10) NOT NULL,
        created_at  DATETIME2(0) NULL,
        updated_at  DATETIME2(0) NULL,

        CONSTRAINT PK_karyawan_cabang PRIMARY KEY CLUSTERED (id),
        CONSTRAINT UQ_karyawan_cabang_nik_kode UNIQUE (nik, kode_cabang),
        CONSTRAINT FK_karyawan_cabang_nik FOREIGN KEY (nik) REFERENCES dbo.karyawan (nik) ON UPDATE CASCADE ON DELETE CASCADE,
        CONSTRAINT FK_karyawan_cabang_kode FOREIGN KEY (kode_cabang) REFERENCES dbo.cabang (kode_cabang) ON UPDATE NO ACTION ON DELETE NO ACTION
    );
END;
GO
