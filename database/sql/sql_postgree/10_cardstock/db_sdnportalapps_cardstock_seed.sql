-- ============================================================================
-- PostgreSQL (pgsql) Seed — Cardstock Kategori Kegiatan, Rules, 15 Sample SKU & Saldo Awal
-- Database: db_sdnportalapps
-- ============================================================================

DO $$
DECLARE
    v_now          TIMESTAMP(0) := CURRENT_TIMESTAMP;
    v_period_month DATE := DATE_TRUNC('month', CURRENT_DATE)::DATE;
    v_cabang_code  VARCHAR(10);
    v_user_id      BIGINT;
BEGIN
    -- 1. Seed Default Kategori Kegiatan
    INSERT INTO public.cardstock_kategori_kegiatan (code, name, is_active, created_at, updated_at)
    SELECT k.code, k.name, TRUE, v_now, v_now
    FROM (VALUES
        ('KAT-RCV',      'Penerimaan Supplier'),
        ('KAT-RTR-TOKO', 'Retur Toko / Cabang'),
        ('KAT-DSP',      'Pengiriman / Dispatch'),
        ('KAT-RTR-SUP',  'Retur ke Supplier'),
        ('KAT-ADJ',      'Stock Adjustment / Koreksi'),
        ('KAT-TRF',      'Transfer Antar Cabang')
    ) AS k(code, name)
    WHERE NOT EXISTS (
        SELECT 1 FROM public.cardstock_kategori_kegiatan existing WHERE existing.code = k.code
    );

    -- 2. Seed Default Aturan Kombinasi (tipe_transaksi x lokasi_stok)
    INSERT INTO public.cardstock_kategori_kegiatan_rules (kategori_kegiatan_id, tipe_transaksi, lokasi_stok, is_active, created_at, updated_at)
    SELECT kk.id, r.tipe, r.lokasi, TRUE, v_now, v_now
    FROM (VALUES
        ('KAT-RCV',      'MASUK',  'GOOD'),
        ('KAT-RCV',      'MASUK',  'BAD'),
        ('KAT-RTR-TOKO', 'MASUK',  'GOOD'),
        ('KAT-RTR-TOKO', 'MASUK',  'BAD'),
        ('KAT-DSP',      'KELUAR', 'GOOD'),
        ('KAT-RTR-SUP',  'KELUAR', 'BAD'),
        ('KAT-RTR-SUP',  'KELUAR', 'GOOD'),
        ('KAT-ADJ',      'MASUK',  'GOOD'),
        ('KAT-ADJ',      'MASUK',  'BAD'),
        ('KAT-ADJ',      'KELUAR', 'GOOD'),
        ('KAT-ADJ',      'KELUAR', 'BAD'),
        ('KAT-TRF',      'MASUK',  'GOOD'),
        ('KAT-TRF',      'KELUAR', 'GOOD')
    ) AS r(kat_code, tipe, lokasi)
    INNER JOIN public.cardstock_kategori_kegiatan kk ON kk.code = r.kat_code
    WHERE NOT EXISTS (
        SELECT 1 FROM public.cardstock_kategori_kegiatan_rules existing
        WHERE existing.kategori_kegiatan_id = kk.id
          AND existing.tipe_transaksi = r.tipe
          AND existing.lokasi_stok = r.lokasi
    );

    -- 3. Seed 15 Sample SKU Master (FMCG & Retail, mendukung 1 barcode multi-SKU & UoM L1..L4)
    INSERT INTO public.cardstock_sku_master (sku_code, sku_name, variant_label, is_active, created_at, updated_at)
    SELECT s.sku_code, s.sku_name, s.variant_label, TRUE, v_now, v_now
    FROM (VALUES
        ('SKU-ULI-001', 'Lifebuoy Bodywash Refill 450ml',   'Original 450ml'),
        ('SKU-ULI-002', 'Pepsodent White 190gr',            'Reguler 190gr'),
        ('SKU-ULI-003', 'Kecap Bango Manis Pouch 520ml',    'Pouch 520ml'),
        ('SKU-ULI-004', 'Rinso Anti Noda Molto 770gr',      'Molto 770gr'),
        ('SKU-ULI-005', 'Sunlight Jeruk Nipis 650ml',       'Refill 650ml'),
        ('SKU-ULI-006', 'Royco Kaldu Ayam Sachet 8gr',      'Renceng 12 Sachet'),
        ('SKU-BRS-010', 'Beras Premium 5Kg',                'Karung 5 Kg'),
        ('SKU-BRS-011', 'Gula Pasir Kristal Putih 1Kg',     'Kemasan 1 Kg'),
        ('SKU-BRS-012', 'Minyak Goreng Sawit Pouch 2L',     'Pouch 2 Liter'),
        ('SKU-MNM-021', 'Minuman Botol 600ml',              'Original'),
        ('SKU-MNM-022', 'Minuman Botol 600ml',              'Less Sugar'),
        ('SKU-MNM-023', 'Air Mineral Galon & Botol 600ml',  'Botol 600ml'),
        ('SKU-SNK-031', 'Keripik Kentang 80gr',             'BBQ 80gr'),
        ('SKU-SNK-032', 'Biskuit Cokelat Wafer 140gr',      'Cokelat 140gr'),
        ('SKU-KOP-041', 'Kopi Instan Mix 3-in-1 Sachet',    'Box / Renceng')
    ) AS s(sku_code, sku_name, variant_label)
    WHERE NOT EXISTS (
        SELECT 1 FROM public.cardstock_sku_master existing WHERE existing.sku_code = s.sku_code
    );

    -- 4. Seed Sample Barcodes (1:N multi-barcode & 1 barcode -> 2 SKU)
    INSERT INTO public.cardstock_sku_barcodes (barcode, sku_id, is_active, created_at, updated_at)
    SELECT b.barcode, sm.id, TRUE, v_now, v_now
    FROM (VALUES
        ('8991002101011', 'SKU-ULI-001'),
        ('8991002101018', 'SKU-ULI-001'),
        ('8991002102025', 'SKU-ULI-002'),
        ('8991002103039', 'SKU-ULI-003'),
        ('8991002103046', 'SKU-ULI-003'),
        ('8991002104043', 'SKU-ULI-004'),
        ('8991002105057', 'SKU-ULI-005'),
        ('8991002106061', 'SKU-ULI-006'),
        ('8991234567890', 'SKU-BRS-010'),
        ('8991234567891', 'SKU-BRS-010'),
        ('8991234567802', 'SKU-BRS-011'),
        ('8991234567809', 'SKU-BRS-012'),
        ('8997001000999', 'SKU-MNM-021'),
        ('8997001000999', 'SKU-MNM-022'),
        ('8997001000123', 'SKU-MNM-023'),
        ('8998001000311', 'SKU-SNK-031'),
        ('8998001000328', 'SKU-SNK-032'),
        ('8999001000419', 'SKU-KOP-041')
    ) AS b(barcode, sku_code)
    INNER JOIN public.cardstock_sku_master sm ON sm.sku_code = b.sku_code
    WHERE NOT EXISTS (
        SELECT 1 FROM public.cardstock_sku_barcodes existing
        WHERE existing.barcode = b.barcode AND existing.sku_id = sm.id
    );

    -- 5. Seed Sample UoM Dinamis (L1 = satuan terkecil/base -> L2 -> L3 -> L4)
    INSERT INTO public.cardstock_sku_uoms (sku_id, uom_level, uom_code, uom_name, conv_to_base_pcs, is_active, created_at, updated_at)
    SELECT sm.id, u.lvl, u.code, u.name, u.conv, TRUE, v_now, v_now
    FROM (VALUES
        ('SKU-ULI-001', 1, 'PCS',  'Pcs',       1.000000),
        ('SKU-ULI-001', 2, 'PAK',  'Pack',      6.000000),
        ('SKU-ULI-001', 3, 'KAR',  'Karton',   24.000000),
        ('SKU-ULI-002', 1, 'PCS',  'Pcs',       1.000000),
        ('SKU-ULI-002', 2, 'LSN',  'Lusin',    12.000000),
        ('SKU-ULI-002', 3, 'KAR',  'Karton',   72.000000),
        ('SKU-ULI-003', 1, 'PCS',  'Pcs',       1.000000),
        ('SKU-ULI-003', 2, 'IPAK', 'Inner Pak', 6.000000),
        ('SKU-ULI-003', 3, 'PAK',  'Pack',     12.000000),
        ('SKU-ULI-003', 4, 'KAR',  'Karton',   48.000000),
        ('SKU-ULI-004', 1, 'PCS',  'Pcs',       1.000000),
        ('SKU-ULI-004', 2, 'PAK',  'Pack',      6.000000),
        ('SKU-ULI-004', 3, 'KAR',  'Karton',   12.000000),
        ('SKU-ULI-005', 1, 'PCS',  'Pcs',       1.000000),
        ('SKU-ULI-005', 2, 'KAR',  'Karton',   12.000000),
        ('SKU-ULI-006', 1, 'SCT',  'Sachet',    1.000000),
        ('SKU-ULI-006', 2, 'RNC',  'Renceng',  12.000000),
        ('SKU-ULI-006', 3, 'BOX',  'Box',      72.000000),
        ('SKU-ULI-006', 4, 'KAR',  'Karton',  288.000000),
        ('SKU-BRS-010', 1, 'GR',   'Gram',      1.000000),
        ('SKU-BRS-010', 2, 'KG',   'Kilogram', 1000.000000),
        ('SKU-BRS-011', 1, 'PCS',  'Pack 1Kg',  1.000000),
        ('SKU-BRS-011', 2, 'BAL',  'Bal',      20.000000),
        ('SKU-BRS-012', 1, 'PCS',  'Pouch',     1.000000),
        ('SKU-BRS-012', 2, 'KAR',  'Karton',    6.000000),
        ('SKU-MNM-021', 1, 'PCS',  'Botol',     1.000000),
        ('SKU-MNM-021', 2, 'KAR',  'Karton',   24.000000),
        ('SKU-MNM-022', 1, 'PCS',  'Botol',     1.000000),
        ('SKU-MNM-022', 2, 'KAR',  'Karton',   24.000000),
        ('SKU-MNM-023', 1, 'PCS',  'Botol',     1.000000),
        ('SKU-MNM-023', 2, 'PAK',  'Pack',      6.000000),
        ('SKU-MNM-023', 3, 'KAR',  'Karton',   24.000000),
        ('SKU-SNK-031', 1, 'PCS',  'Pcs',       1.000000),
        ('SKU-SNK-031', 2, 'KAR',  'Karton',   30.000000),
        ('SKU-SNK-032', 1, 'PCS',  'Pcs',       1.000000),
        ('SKU-SNK-032', 2, 'BOX',  'Box',      12.000000),
        ('SKU-SNK-032', 3, 'KAR',  'Karton',   48.000000),
        ('SKU-KOP-041', 1, 'SCT',  'Sachet',    1.000000),
        ('SKU-KOP-041', 2, 'RNC',  'Renceng',  10.000000),
        ('SKU-KOP-041', 3, 'KAR',  'Karton',  120.000000)
    ) AS u(sku_code, lvl, code, name, conv)
    INNER JOIN public.cardstock_sku_master sm ON sm.sku_code = u.sku_code
    WHERE NOT EXISTS (
        SELECT 1 FROM public.cardstock_sku_uoms existing
        WHERE existing.sku_id = sm.id AND existing.uom_level = u.lvl
    );

    -- 6. Seed Sample Saldo Awal Bulan (bulan berjalan) jika ada cabang & user aktif
    SELECT kode_cabang INTO v_cabang_code FROM public.cabang WHERE is_active = TRUE ORDER BY kode_cabang LIMIT 1;
    SELECT id INTO v_user_id FROM public.users ORDER BY id LIMIT 1;

    IF v_cabang_code IS NOT NULL AND v_user_id IS NOT NULL THEN
        INSERT INTO public.cardstock_opening_balances (
            kode_cabang, period_month, sku_id, lokasi_stok, uom_id, uom_level,
            uom_code_snapshot, opening_qty, conv_to_base_pcs_snapshot, opening_base_pcs,
            source_type, notes, created_by, created_at, updated_at
        )
        SELECT
            v_cabang_code,
            v_period_month,
            sm.id,
            ob.lokasi,
            su.id,
            su.uom_level,
            su.uom_code,
            ob.qty,
            su.conv_to_base_pcs,
            CASE WHEN su.conv_to_base_pcs IS NOT NULL THEN ob.qty * su.conv_to_base_pcs ELSE NULL END,
            'IMPORT',
            'Seed saldo awal bulan berjalan',
            v_user_id,
            v_now,
            v_now
        FROM (VALUES
            ('SKU-ULI-001', 'GOOD', 3, 40.0000),
            ('SKU-ULI-001', 'BAD',  1,  5.0000),
            ('SKU-ULI-002', 'GOOD', 3, 25.0000),
            ('SKU-ULI-003', 'GOOD', 4, 18.0000),
            ('SKU-BRS-010', 'GOOD', 2, 125.5000),
            ('SKU-MNM-023', 'GOOD', 3, 60.0000)
        ) AS ob(sku_code, lokasi, uom_lvl, qty)
        INNER JOIN public.cardstock_sku_master sm ON sm.sku_code = ob.sku_code
        INNER JOIN public.cardstock_sku_uoms su ON su.sku_id = sm.id AND su.uom_level = ob.uom_lvl
        WHERE NOT EXISTS (
            SELECT 1 FROM public.cardstock_opening_balances existing
            WHERE existing.kode_cabang = v_cabang_code
              AND existing.period_month = v_period_month
              AND existing.sku_id = sm.id
              AND existing.lokasi_stok = ob.lokasi
              AND existing.uom_id = su.id
        );
    END IF;
END $$;
