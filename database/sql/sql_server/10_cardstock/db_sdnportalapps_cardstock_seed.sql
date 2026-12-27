-- ============================================================================
-- SQL Server (sqlsrv) Seed — Cardstock Kategori Kegiatan, Rules, 15 Sample SKU & Saldo Awal
-- Database: db_sdnportalapps
-- ============================================================================

USE [db_sdnportalapps];
GO

DECLARE @now DATETIME2(0) = SYSDATETIME();
DECLARE @periodMonth DATE = DATEFROMPARTS(YEAR(GETDATE()), MONTH(GETDATE()), 1);

-- 1. Seed Default Kategori Kegiatan
INSERT INTO dbo.cardstock_kategori_kegiatan (code, name, is_active, created_at, updated_at)
SELECT k.code, k.name, 1, @now, @now
FROM (VALUES
    (N'KAT-RCV',      N'Penerimaan Supplier'),
    (N'KAT-RTR-TOKO', N'Retur Toko / Cabang'),
    (N'KAT-DSP',      N'Pengiriman / Dispatch'),
    (N'KAT-RTR-SUP',  N'Retur ke Supplier'),
    (N'KAT-ADJ',      N'Stock Adjustment / Koreksi'),
    (N'KAT-TRF',      N'Transfer Antar Cabang')
) AS k(code, name)
WHERE NOT EXISTS (SELECT 1 FROM dbo.cardstock_kategori_kegiatan existing WHERE existing.code = k.code);

-- 2. Seed Default Aturan Kombinasi
INSERT INTO dbo.cardstock_kategori_kegiatan_rules (kategori_kegiatan_id, tipe_transaksi, lokasi_stok, is_active, created_at, updated_at)
SELECT kk.id, r.tipe, r.lokasi, 1, @now, @now
FROM (VALUES
    (N'KAT-RCV',      N'MASUK',  N'GOOD'),
    (N'KAT-RCV',      N'MASUK',  N'BAD'),
    (N'KAT-RTR-TOKO', N'MASUK',  N'GOOD'),
    (N'KAT-RTR-TOKO', N'MASUK',  N'BAD'),
    (N'KAT-DSP',      N'KELUAR', N'GOOD'),
    (N'KAT-RTR-SUP',  N'KELUAR', N'BAD'),
    (N'KAT-RTR-SUP',  N'KELUAR', N'GOOD'),
    (N'KAT-ADJ',      N'MASUK',  N'GOOD'),
    (N'KAT-ADJ',      N'MASUK',  N'BAD'),
    (N'KAT-ADJ',      N'KELUAR', N'GOOD'),
    (N'KAT-ADJ',      N'KELUAR', N'BAD'),
    (N'KAT-TRF',      N'MASUK',  N'GOOD'),
    (N'KAT-TRF',      N'KELUAR', N'GOOD')
) AS r(kat_code, tipe, lokasi)
INNER JOIN dbo.cardstock_kategori_kegiatan kk ON kk.code = r.kat_code
WHERE NOT EXISTS (
    SELECT 1 FROM dbo.cardstock_kategori_kegiatan_rules existing
    WHERE existing.kategori_kegiatan_id = kk.id AND existing.tipe_transaksi = r.tipe AND existing.lokasi_stok = r.lokasi
);

-- 3. Seed 15 Sample SKU Master
INSERT INTO dbo.cardstock_sku_master (sku_code, sku_name, variant_label, is_active, created_at, updated_at)
SELECT s.sku_code, s.sku_name, s.variant_label, 1, @now, @now
FROM (VALUES
    (N'SKU-ULI-001', N'Lifebuoy Bodywash Refill 450ml',   N'Original 450ml'),
    (N'SKU-ULI-002', N'Pepsodent White 190gr',            N'Reguler 190gr'),
    (N'SKU-ULI-003', N'Kecap Bango Manis Pouch 520ml',    N'Pouch 520ml'),
    (N'SKU-ULI-004', N'Rinso Anti Noda Molto 770gr',      N'Molto 770gr'),
    (N'SKU-ULI-005', N'Sunlight Jeruk Nipis 650ml',       N'Refill 650ml'),
    (N'SKU-ULI-006', N'Royco Kaldu Ayam Sachet 8gr',      N'Renceng 12 Sachet'),
    (N'SKU-BRS-010', N'Beras Premium 5Kg',                N'Karung 5 Kg'),
    (N'SKU-BRS-011', N'Gula Pasir Kristal Putih 1Kg',     N'Kemasan 1 Kg'),
    (N'SKU-BRS-012', N'Minyak Goreng Sawit Pouch 2L',     N'Pouch 2 Liter'),
    (N'SKU-MNM-021', N'Minuman Botol 600ml',              N'Original'),
    (N'SKU-MNM-022', N'Minuman Botol 600ml',              N'Less Sugar'),
    (N'SKU-MNM-023', N'Air Mineral Galon & Botol 600ml',  N'Botol 600ml'),
    (N'SKU-SNK-031', N'Keripik Kentang 80gr',             N'BBQ 80gr'),
    (N'SKU-SNK-032', N'Biskuit Cokelat Wafer 140gr',      N'Cokelat 140gr'),
    (N'SKU-KOP-041', N'Kopi Instan Mix 3-in-1 Sachet',    N'Box / Renceng')
) AS s(sku_code, sku_name, variant_label)
WHERE NOT EXISTS (SELECT 1 FROM dbo.cardstock_sku_master existing WHERE existing.sku_code = s.sku_code);

-- 4. Seed Sample Barcodes
INSERT INTO dbo.cardstock_sku_barcodes (barcode, sku_id, is_active, created_at, updated_at)
SELECT b.barcode, sm.id, 1, @now, @now
FROM (VALUES
    (N'8991002101011', N'SKU-ULI-001'),
    (N'8991002101018', N'SKU-ULI-001'),
    (N'8991002102025', N'SKU-ULI-002'),
    (N'8991002103039', N'SKU-ULI-003'),
    (N'8991002103046', N'SKU-ULI-003'),
    (N'8991002104043', N'SKU-ULI-004'),
    (N'8991002105057', N'SKU-ULI-005'),
    (N'8991002106061', N'SKU-ULI-006'),
    (N'8991234567890', N'SKU-BRS-010'),
    (N'8991234567891', N'SKU-BRS-010'),
    (N'8991234567802', N'SKU-BRS-011'),
    (N'8991234567809', N'SKU-BRS-012'),
    (N'8997001000999', N'SKU-MNM-021'),
    (N'8997001000999', N'SKU-MNM-022'),
    (N'8997001000123', N'SKU-MNM-023'),
    (N'8998001000311', N'SKU-SNK-031'),
    (N'8998001000328', N'SKU-SNK-032'),
    (N'8999001000419', N'SKU-KOP-041')
) AS b(barcode, sku_code)
INNER JOIN dbo.cardstock_sku_master sm ON sm.sku_code = b.sku_code
WHERE NOT EXISTS (
    SELECT 1 FROM dbo.cardstock_sku_barcodes existing WHERE existing.barcode = b.barcode AND existing.sku_id = sm.id
);

-- 5. Seed Sample UoM Dinamis
INSERT INTO dbo.cardstock_sku_uoms (sku_id, uom_level, uom_code, uom_name, conv_to_base_pcs, is_active, created_at, updated_at)
SELECT sm.id, u.lvl, u.code, u.name, u.conv, 1, @now, @now
FROM (VALUES
    (N'SKU-ULI-001', 1, N'PCS',  N'Pcs',       1.000000),
    (N'SKU-ULI-001', 2, N'PAK',  N'Pack',      6.000000),
    (N'SKU-ULI-001', 3, N'KAR',  N'Karton',   24.000000),
    (N'SKU-ULI-002', 1, N'PCS',  N'Pcs',       1.000000),
    (N'SKU-ULI-002', 2, N'LSN',  N'Lusin',    12.000000),
    (N'SKU-ULI-002', 3, N'KAR',  N'Karton',   72.000000),
    (N'SKU-ULI-003', 1, N'PCS',  N'Pcs',       1.000000),
    (N'SKU-ULI-003', 2, N'IPAK', N'Inner Pak', 6.000000),
    (N'SKU-ULI-003', 3, N'PAK',  N'Pack',     12.000000),
    (N'SKU-ULI-003', 4, N'KAR',  N'Karton',   48.000000),
    (N'SKU-ULI-004', 1, N'PCS',  N'Pcs',       1.000000),
    (N'SKU-ULI-004', 2, N'PAK',  N'Pack',      6.000000),
    (N'SKU-ULI-004', 3, N'KAR',  N'Karton',   12.000000),
    (N'SKU-ULI-005', 1, N'PCS',  N'Pcs',       1.000000),
    (N'SKU-ULI-005', 2, N'KAR',  N'Karton',   12.000000),
    (N'SKU-ULI-006', 1, N'SCT',  N'Sachet',    1.000000),
    (N'SKU-ULI-006', 2, N'RNC',  N'Renceng',  12.000000),
    (N'SKU-ULI-006', 3, N'BOX',  N'Box',      72.000000),
    (N'SKU-ULI-006', 4, N'KAR',  N'Karton',  288.000000),
    (N'SKU-BRS-010', 1, N'GR',   N'Gram',      1.000000),
    (N'SKU-BRS-010', 2, N'KG',   N'Kilogram', 1000.000000),
    (N'SKU-BRS-011', 1, N'PCS',  N'Pack 1Kg',  1.000000),
    (N'SKU-BRS-011', 2, N'BAL',  N'Bal',      20.000000),
    (N'SKU-BRS-012', 1, N'PCS',  N'Pouch',     1.000000),
    (N'SKU-BRS-012', 2, N'KAR',  N'Karton',    6.000000),
    (N'SKU-MNM-021', 1, N'PCS',  N'Botol',     1.000000),
    (N'SKU-MNM-021', 2, N'KAR',  N'Karton',   24.000000),
    (N'SKU-MNM-022', 1, N'PCS',  N'Botol',     1.000000),
    (N'SKU-MNM-022', 2, N'KAR',  N'Karton',   24.000000),
    (N'SKU-MNM-023', 1, N'PCS',  N'Botol',     1.000000),
    (N'SKU-MNM-023', 2, N'PAK',  N'Pack',      6.000000),
    (N'SKU-MNM-023', 3, N'KAR',  N'Karton',   24.000000),
    (N'SKU-SNK-031', 1, N'PCS',  N'Pcs',       1.000000),
    (N'SKU-SNK-031', 2, N'KAR',  N'Karton',   30.000000),
    (N'SKU-SNK-032', 1, N'PCS',  N'Pcs',       1.000000),
    (N'SKU-SNK-032', 2, N'BOX',  N'Box',      12.000000),
    (N'SKU-SNK-032', 3, N'KAR',  N'Karton',   48.000000),
    (N'SKU-KOP-041', 1, N'SCT',  N'Sachet',    1.000000),
    (N'SKU-KOP-041', 2, N'RNC',  N'Renceng',  10.000000),
    (N'SKU-KOP-041', 3, N'KAR',  N'Karton',  120.000000)
) AS u(sku_code, lvl, code, name, conv)
INNER JOIN dbo.cardstock_sku_master sm ON sm.sku_code = u.sku_code
WHERE NOT EXISTS (
    SELECT 1 FROM dbo.cardstock_sku_uoms existing WHERE existing.sku_id = sm.id AND existing.uom_level = u.lvl
);

-- 6. Seed Sample Saldo Awal Bulan
DECLARE @CabangCode NVARCHAR(10) = (SELECT TOP 1 kode_cabang FROM dbo.cabang WHERE is_active = 1 ORDER BY kode_cabang);
DECLARE @UserId BIGINT = (SELECT TOP 1 id FROM dbo.users ORDER BY id);

IF @CabangCode IS NOT NULL AND @UserId IS NOT NULL
BEGIN
    INSERT INTO dbo.cardstock_opening_balances (
        kode_cabang, period_month, sku_id, lokasi_stok, uom_id, uom_level,
        uom_code_snapshot, opening_qty, conv_to_base_pcs_snapshot, opening_base_pcs,
        source_type, notes, created_by, created_at, updated_at
    )
    SELECT
        @CabangCode,
        @periodMonth,
        sm.id,
        ob.lokasi,
        su.id,
        su.uom_level,
        su.uom_code,
        ob.qty,
        su.conv_to_base_pcs,
        CASE WHEN su.conv_to_base_pcs IS NOT NULL THEN ob.qty * su.conv_to_base_pcs ELSE NULL END,
        N'IMPORT',
        N'Seed saldo awal bulan berjalan',
        @UserId,
        @now,
        @now
    FROM (VALUES
        (N'SKU-ULI-001', N'GOOD', 3, 40.0000),
        (N'SKU-ULI-001', N'BAD',  1,  5.0000),
        (N'SKU-ULI-002', N'GOOD', 3, 25.0000),
        (N'SKU-ULI-003', N'GOOD', 4, 18.0000),
        (N'SKU-BRS-010', N'GOOD', 2, 125.5000),
        (N'SKU-MNM-023', N'GOOD', 3, 60.0000)
    ) AS ob(sku_code, lokasi, uom_lvl, qty)
    INNER JOIN dbo.cardstock_sku_master sm ON sm.sku_code = ob.sku_code
    INNER JOIN dbo.cardstock_sku_uoms su ON su.sku_id = sm.id AND su.uom_level = ob.uom_lvl
    WHERE NOT EXISTS (
        SELECT 1 FROM dbo.cardstock_opening_balances existing
        WHERE existing.kode_cabang = @CabangCode
          AND existing.period_month = @periodMonth
          AND existing.sku_id = sm.id
          AND existing.lokasi_stok = ob.lokasi
          AND existing.uom_id = su.id
    );
END
GO
