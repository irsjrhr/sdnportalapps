-- ============================================================================
-- SQL Server (sqlsrv) DDL — Aplikasi Cardstock (Kartu Stok Flow)
-- Database: db_sdnportalapps
-- ============================================================================

USE [db_sdnportalapps];
GO

-- 0. ALTER dbo.cabang (Master HR eksisting): tambah timezone & is_active
IF OBJECT_ID(N'dbo.cabang', N'U') IS NOT NULL
BEGIN
    IF COL_LENGTH(N'dbo.cabang', N'timezone') IS NULL
    BEGIN
        ALTER TABLE dbo.cabang ADD timezone NVARCHAR(40) NOT NULL CONSTRAINT df_cabang_timezone DEFAULT (N'Asia/Jakarta');
    END

    IF COL_LENGTH(N'dbo.cabang', N'is_active') IS NULL
    BEGIN
        ALTER TABLE dbo.cabang ADD is_active BIT NOT NULL CONSTRAINT df_cabang_is_active DEFAULT (1);
    END

    IF NOT EXISTS (SELECT 1 FROM sys.check_constraints WHERE name = N'chk_cabang_timezone')
    BEGIN
        ALTER TABLE dbo.cabang ADD CONSTRAINT chk_cabang_timezone
            CHECK (timezone IN (N'Asia/Jakarta', N'Asia/Makassar', N'Asia/Jayapura'));
    END
END
GO

-- 1. Master Kategori Kegiatan
IF OBJECT_ID(N'dbo.cardstock_kategori_kegiatan', N'U') IS NULL
BEGIN
    CREATE TABLE dbo.cardstock_kategori_kegiatan (
        id         BIGINT IDENTITY(1,1) NOT NULL,
        code       NVARCHAR(40) NOT NULL,
        name       NVARCHAR(120) NOT NULL,
        is_active  BIT NOT NULL DEFAULT (1),
        created_at DATETIME2(0) NULL DEFAULT (SYSDATETIME()),
        updated_at DATETIME2(0) NULL DEFAULT (SYSDATETIME()),

        CONSTRAINT pk_cardstock_kategori_kegiatan PRIMARY KEY (id),
        CONSTRAINT uq_cardstock_kategori_kegiatan_code UNIQUE (code)
    );
END
GO

-- 2. Aturan Kombinasi Valid Kategori Kegiatan
IF OBJECT_ID(N'dbo.cardstock_kategori_kegiatan_rules', N'U') IS NULL
BEGIN
    CREATE TABLE dbo.cardstock_kategori_kegiatan_rules (
        id                   BIGINT IDENTITY(1,1) NOT NULL,
        kategori_kegiatan_id BIGINT NOT NULL,
        tipe_transaksi       NVARCHAR(10) NOT NULL,
        lokasi_stok          NVARCHAR(10) NOT NULL,
        is_active            BIT NOT NULL DEFAULT (1),
        created_at           DATETIME2(0) NULL DEFAULT (SYSDATETIME()),
        updated_at           DATETIME2(0) NULL DEFAULT (SYSDATETIME()),

        CONSTRAINT pk_cardstock_kategori_kegiatan_rules PRIMARY KEY (id),
        CONSTRAINT fk_cs_kat_rules_kategori FOREIGN KEY (kategori_kegiatan_id) REFERENCES dbo.cardstock_kategori_kegiatan (id),
        CONSTRAINT chk_cs_kat_rules_tipe CHECK (tipe_transaksi IN (N'MASUK', N'KELUAR')),
        CONSTRAINT chk_cs_kat_rules_lokasi CHECK (lokasi_stok IN (N'GOOD', N'BAD')),
        CONSTRAINT uq_cs_kat_rules_combo UNIQUE (kategori_kegiatan_id, tipe_transaksi, lokasi_stok)
    );
    CREATE INDEX ix_cs_kat_rules_active ON dbo.cardstock_kategori_kegiatan_rules (kategori_kegiatan_id, is_active);
END
GO

-- 3. Master SKU Produk
IF OBJECT_ID(N'dbo.cardstock_sku_master', N'U') IS NULL
BEGIN
    CREATE TABLE dbo.cardstock_sku_master (
        id            BIGINT IDENTITY(1,1) NOT NULL,
        sku_code      NVARCHAR(60) NOT NULL,
        sku_name      NVARCHAR(255) NOT NULL,
        variant_label NVARCHAR(120) NULL,
        is_active     BIT NOT NULL DEFAULT (1),
        created_at    DATETIME2(0) NULL DEFAULT (SYSDATETIME()),
        updated_at    DATETIME2(0) NULL DEFAULT (SYSDATETIME()),

        CONSTRAINT pk_cardstock_sku_master PRIMARY KEY (id),
        CONSTRAINT uq_cardstock_sku_master_code UNIQUE (sku_code)
    );
    CREATE INDEX ix_cs_sku_master_name ON dbo.cardstock_sku_master (sku_name);
    CREATE INDEX ix_cs_sku_master_active ON dbo.cardstock_sku_master (is_active);
END
GO

-- 4. Master Barcode SKU (1:N)
IF OBJECT_ID(N'dbo.cardstock_sku_barcodes', N'U') IS NULL
BEGIN
    CREATE TABLE dbo.cardstock_sku_barcodes (
        id         BIGINT IDENTITY(1,1) NOT NULL,
        barcode    NVARCHAR(100) NOT NULL,
        sku_id     BIGINT NOT NULL,
        is_active  BIT NOT NULL DEFAULT (1),
        created_at DATETIME2(0) NULL DEFAULT (SYSDATETIME()),
        updated_at DATETIME2(0) NULL DEFAULT (SYSDATETIME()),

        CONSTRAINT pk_cardstock_sku_barcodes PRIMARY KEY (id),
        CONSTRAINT fk_cs_sku_barcodes_sku FOREIGN KEY (sku_id) REFERENCES dbo.cardstock_sku_master (id),
        CONSTRAINT uq_cs_sku_barcodes_pair UNIQUE (barcode, sku_id)
    );
    CREATE INDEX ix_cs_sku_barcodes_barcode ON dbo.cardstock_sku_barcodes (barcode, is_active);
    CREATE INDEX ix_cs_sku_barcodes_sku ON dbo.cardstock_sku_barcodes (sku_id, is_active);
END
GO

-- 5. Master UoM Dinamis per SKU
IF OBJECT_ID(N'dbo.cardstock_sku_uoms', N'U') IS NULL
BEGIN
    CREATE TABLE dbo.cardstock_sku_uoms (
        id               BIGINT IDENTITY(1,1) NOT NULL,
        sku_id           BIGINT NOT NULL,
        uom_level        SMALLINT NOT NULL,
        uom_code         NVARCHAR(30) NOT NULL,
        uom_name         NVARCHAR(60) NOT NULL,
        conv_to_base_pcs NUMERIC(20, 6) NULL,
        is_active        BIT NOT NULL DEFAULT (1),
        created_at       DATETIME2(0) NULL DEFAULT (SYSDATETIME()),
        updated_at       DATETIME2(0) NULL DEFAULT (SYSDATETIME()),

        CONSTRAINT pk_cardstock_sku_uoms PRIMARY KEY (id),
        CONSTRAINT fk_cs_sku_uoms_sku FOREIGN KEY (sku_id) REFERENCES dbo.cardstock_sku_master (id),
        CONSTRAINT chk_cs_sku_uoms_level CHECK (uom_level >= 1),
        CONSTRAINT chk_cs_sku_uoms_conv CHECK (conv_to_base_pcs IS NULL OR conv_to_base_pcs > 0),
        CONSTRAINT uq_cs_sku_uoms_sku_level UNIQUE (sku_id, uom_level)
    );
    CREATE INDEX ix_cs_sku_uoms_sku_active ON dbo.cardstock_sku_uoms (sku_id, is_active, uom_level);
END
GO

-- 6. Saldo Awal Bulan
IF OBJECT_ID(N'dbo.cardstock_opening_balances', N'U') IS NULL
BEGIN
    CREATE TABLE dbo.cardstock_opening_balances (
        id                        BIGINT IDENTITY(1,1) NOT NULL,
        kode_cabang               NVARCHAR(10) NOT NULL,
        period_month              DATE NOT NULL,
        sku_id                    BIGINT NOT NULL,
        lokasi_stok               NVARCHAR(10) NOT NULL,
        uom_id                    BIGINT NOT NULL,
        uom_level                 SMALLINT NOT NULL,
        uom_code_snapshot         NVARCHAR(30) NOT NULL,
        opening_qty               NUMERIC(18, 4) NOT NULL DEFAULT (0),
        conv_to_base_pcs_snapshot NUMERIC(20, 6) NULL,
        opening_base_pcs          NUMERIC(20, 6) NULL,
        source_type               NVARCHAR(20) NOT NULL DEFAULT (N'MANUAL'),
        notes                     NVARCHAR(MAX) NULL,
        created_by                BIGINT NOT NULL,
        updated_by                BIGINT NULL,
        created_at                DATETIME2(0) NULL DEFAULT (SYSDATETIME()),
        updated_at                DATETIME2(0) NULL DEFAULT (SYSDATETIME()),

        CONSTRAINT pk_cardstock_opening_balances PRIMARY KEY (id),
        CONSTRAINT fk_cs_opening_cabang FOREIGN KEY (kode_cabang) REFERENCES dbo.cabang (kode_cabang),
        CONSTRAINT fk_cs_opening_sku FOREIGN KEY (sku_id) REFERENCES dbo.cardstock_sku_master (id),
        CONSTRAINT fk_cs_opening_uom FOREIGN KEY (uom_id) REFERENCES dbo.cardstock_sku_uoms (id),
        CONSTRAINT fk_cs_opening_created_by FOREIGN KEY (created_by) REFERENCES dbo.users (id),
        CONSTRAINT fk_cs_opening_updated_by FOREIGN KEY (updated_by) REFERENCES dbo.users (id),
        CONSTRAINT chk_cs_opening_period_day1 CHECK (DAY(period_month) = 1),
        CONSTRAINT chk_cs_opening_lokasi CHECK (lokasi_stok IN (N'GOOD', N'BAD')),
        CONSTRAINT chk_cs_opening_uom_level CHECK (uom_level >= 1),
        CONSTRAINT chk_cs_opening_source CHECK (source_type IN (N'MANUAL', N'IMPORT', N'ROLL_FORWARD')),
        CONSTRAINT uq_cs_opening_balance UNIQUE (kode_cabang, period_month, sku_id, lokasi_stok, uom_id)
    );
    CREATE INDEX ix_cs_opening_cabang_period ON dbo.cardstock_opening_balances (kode_cabang, period_month, lokasi_stok);
    CREATE INDEX ix_cs_opening_sku_period ON dbo.cardstock_opening_balances (sku_id, period_month);
END
GO

-- 7. Transaksi Counting — Header
IF OBJECT_ID(N'dbo.cardstock_counting_headers', N'U') IS NULL
BEGIN
    CREATE TABLE dbo.cardstock_counting_headers (
        id                   BIGINT IDENTITY(1,1) NOT NULL,
        session_code         NVARCHAR(40) NOT NULL,
        kode_cabang          NVARCHAR(10) NOT NULL,
        picker_user_id       BIGINT NOT NULL,
        draft_started_at     DATETIME2(0) NOT NULL,
        draft_date_local     DATE NOT NULL,
        tgl_counting         DATE NULL,
        kategori_kegiatan_id BIGINT NOT NULL,
        tipe_transaksi       NVARCHAR(10) NOT NULL,
        lokasi_stok          NVARCHAR(10) NOT NULL,
        status               NVARCHAR(20) NOT NULL DEFAULT (N'DRAFT'),
        version              INT NOT NULL DEFAULT (1),
        submitted_at         DATETIME2(0) NULL,
        force_submitted_by   BIGINT NULL,
        validated_by         BIGINT NULL,
        validated_at         DATETIME2(0) NULL,
        rejected_by          BIGINT NULL,
        rejected_at          DATETIME2(0) NULL,
        cancelled_by         BIGINT NULL,
        cancelled_at         DATETIME2(0) NULL,
        decision_reason      NVARCHAR(MAX) NULL,
        reminded_at          DATETIME2(0) NULL,
        reminded_by          BIGINT NULL,
        created_at           DATETIME2(0) NULL DEFAULT (SYSDATETIME()),
        updated_at           DATETIME2(0) NULL DEFAULT (SYSDATETIME()),

        CONSTRAINT pk_cardstock_counting_headers PRIMARY KEY (id),
        CONSTRAINT uq_cs_counting_headers_code UNIQUE (session_code),
        CONSTRAINT fk_cs_header_cabang FOREIGN KEY (kode_cabang) REFERENCES dbo.cabang (kode_cabang),
        CONSTRAINT fk_cs_header_picker FOREIGN KEY (picker_user_id) REFERENCES dbo.users (id),
        CONSTRAINT fk_cs_header_kategori FOREIGN KEY (kategori_kegiatan_id) REFERENCES dbo.cardstock_kategori_kegiatan (id),
        CONSTRAINT chk_cs_header_tipe CHECK (tipe_transaksi IN (N'MASUK', N'KELUAR')),
        CONSTRAINT chk_cs_header_lokasi CHECK (lokasi_stok IN (N'GOOD', N'BAD')),
        CONSTRAINT chk_cs_header_status CHECK (
            status IN (N'DRAFT', N'DRAFT_LOCKED', N'SUBMITTED', N'VALIDATED', N'REJECTED', N'CANCELLED', N'EXPIRED')
        ),
        CONSTRAINT chk_cs_header_tgl_counting CHECK (
            (status IN (N'DRAFT', N'DRAFT_LOCKED') AND tgl_counting IS NULL)
            OR (status IN (N'SUBMITTED', N'VALIDATED') AND tgl_counting IS NOT NULL)
            OR (status IN (N'REJECTED', N'CANCELLED', N'EXPIRED'))
        )
    );
    CREATE UNIQUE INDEX uq_cardstock_active_draft_per_picker
        ON dbo.cardstock_counting_headers (picker_user_id) WHERE status = N'DRAFT';
    CREATE INDEX ix_cs_header_report ON dbo.cardstock_counting_headers (kode_cabang, tgl_counting, status, lokasi_stok);
    CREATE INDEX ix_cs_header_admin_tabs ON dbo.cardstock_counting_headers (kode_cabang, status, draft_date_local);
END
GO

-- 8. Transaksi Counting — Detail
IF OBJECT_ID(N'dbo.cardstock_counting_details', N'U') IS NULL
BEGIN
    CREATE TABLE dbo.cardstock_counting_details (
        id                        BIGINT IDENTITY(1,1) NOT NULL,
        header_id                 BIGINT NOT NULL,
        sku_id                    BIGINT NOT NULL,
        barcode_scanned           NVARCHAR(100) NULL,
        input_method              NVARCHAR(10) NOT NULL DEFAULT (N'SCAN'),
        uom_id                    BIGINT NOT NULL,
        uom_level                 SMALLINT NOT NULL,
        uom_code_snapshot         NVARCHAR(30) NOT NULL,
        uom_name_snapshot         NVARCHAR(60) NOT NULL,
        qty_masuk                 NUMERIC(18, 4) NOT NULL DEFAULT (0),
        qty_keluar                NUMERIC(18, 4) NOT NULL DEFAULT (0),
        conv_to_base_pcs_snapshot NUMERIC(20, 6) NULL,
        qty_base_pcs              NUMERIC(20, 6) NULL,
        version                   INT NOT NULL DEFAULT (1),
        is_voided                 BIT NOT NULL DEFAULT (0),
        void_reason               NVARCHAR(MAX) NULL,
        created_by                BIGINT NOT NULL,
        updated_by                BIGINT NULL,
        created_at                DATETIME2(0) NULL DEFAULT (SYSDATETIME()),
        updated_at                DATETIME2(0) NULL DEFAULT (SYSDATETIME()),

        CONSTRAINT pk_cardstock_counting_details PRIMARY KEY (id),
        CONSTRAINT fk_cs_detail_header FOREIGN KEY (header_id) REFERENCES dbo.cardstock_counting_headers (id),
        CONSTRAINT fk_cs_detail_sku FOREIGN KEY (sku_id) REFERENCES dbo.cardstock_sku_master (id),
        CONSTRAINT fk_cs_detail_uom FOREIGN KEY (uom_id) REFERENCES dbo.cardstock_sku_uoms (id),
        CONSTRAINT chk_cs_detail_method CHECK (input_method IN (N'SCAN', N'MANUAL')),
        CONSTRAINT chk_cs_detail_uom_level CHECK (uom_level >= 1),
        CONSTRAINT chk_cs_detail_qty_non_negative CHECK (qty_masuk >= 0 AND qty_keluar >= 0),
        CONSTRAINT chk_cs_detail_qty_exclusive CHECK (
            (qty_masuk > 0 AND qty_keluar = 0) OR (qty_keluar > 0 AND qty_masuk = 0)
        )
    );
    CREATE INDEX ix_cs_detail_header_voided ON dbo.cardstock_counting_details (header_id, is_voided);
    CREATE INDEX ix_cs_detail_sku_header ON dbo.cardstock_counting_details (sku_id, header_id);
END
GO

-- 9. Audit Trail Khusus Transaksi Counting
IF OBJECT_ID(N'dbo.cardstock_counting_audit_trails', N'U') IS NULL
BEGIN
    CREATE TABLE dbo.cardstock_counting_audit_trails (
        id         BIGINT IDENTITY(1,1) NOT NULL,
        header_id  BIGINT NOT NULL,
        detail_id  BIGINT NULL,
        action     NVARCHAR(40) NOT NULL,
        field_name NVARCHAR(60) NULL,
        old_value  NVARCHAR(MAX) NULL,
        new_value  NVARCHAR(MAX) NULL,
        reason     NVARCHAR(MAX) NULL,
        changed_by BIGINT NULL,
        changed_at DATETIME2(0) NOT NULL DEFAULT (SYSDATETIME()),

        CONSTRAINT pk_cardstock_counting_audit_trails PRIMARY KEY (id),
        CONSTRAINT fk_cs_audit_header FOREIGN KEY (header_id) REFERENCES dbo.cardstock_counting_headers (id),
        CONSTRAINT fk_cs_audit_detail FOREIGN KEY (detail_id) REFERENCES dbo.cardstock_counting_details (id)
    );
    CREATE INDEX ix_cs_audit_header_changed ON dbo.cardstock_counting_audit_trails (header_id, changed_at DESC);
END
GO

-- 10. Idempotency Keys
IF OBJECT_ID(N'dbo.cardstock_idempotency_keys', N'U') IS NULL
BEGIN
    CREATE TABLE dbo.cardstock_idempotency_keys (
        [key]           NVARCHAR(120) NOT NULL,
        user_id         BIGINT NOT NULL,
        endpoint        NVARCHAR(160) NOT NULL,
        request_hash    CHAR(64) NOT NULL,
        response_status SMALLINT NOT NULL,
        response_body   NVARCHAR(MAX) NOT NULL,
        created_at      DATETIME2(0) NOT NULL DEFAULT (SYSDATETIME()),
        expires_at      DATETIME2(0) NOT NULL,

        CONSTRAINT pk_cardstock_idempotency_keys PRIMARY KEY ([key]),
        CONSTRAINT fk_cs_idempotency_user FOREIGN KEY (user_id) REFERENCES dbo.users (id) ON DELETE CASCADE
    );
    CREATE INDEX ix_cs_idempotency_expires ON dbo.cardstock_idempotency_keys (expires_at);
END
GO
