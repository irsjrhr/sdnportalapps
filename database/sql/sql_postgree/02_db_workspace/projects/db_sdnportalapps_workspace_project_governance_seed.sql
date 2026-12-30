-- =============================================================================
-- PostgreSQL (pgsql) Seed — Backfill 5 Kolom Governance Proyek pada workspace_projects
-- Target Database: db_sdn_workspace (connection: db_workspace)
-- Bersifat idempotent (hanya mengisi kolom yang masih NULL / kosong).
-- =============================================================================

DO $$
BEGIN
    IF to_regclass('public.workspace_projects') IS NOT NULL THEN
        UPDATE public.workspace_projects
        SET
            affected_team   = COALESCE(NULLIF(TRIM(affected_team), ''), 'IT Application, PMO & Seluruh Divisi Internal'),
            pic_user        = COALESCE(NULLIF(TRIM(pic_user), ''), 'Head of IT & PMO'),
            workaround      = COALESCE(NULLIF(TRIM(workaround), ''), 'Tracking progres proyek dilakukan melalui spreadsheet mingguan dan grup koordinasi internal.'),
            action_plan     = COALESCE(NULLIF(TRIM(action_plan), ''), '1. Finalisasi RBAC & segregasi domain database. 2. Rollout modul Kanban, Documentation CMS, dan Monitoring Architecture. 3. Pelatihan admin & PIC proyek.'),
            historical_data = COALESCE(NULLIF(TRIM(historical_data), ''), 'Migrasi data master proyek, dokumen BRD/FSD, dan riwayat task dari sistem lama periode 2024-2026.'),
            updated_at      = CURRENT_TIMESTAMP
        WHERE code = 'PRJ-KBP';

        UPDATE public.workspace_projects
        SET
            affected_team   = COALESCE(NULLIF(TRIM(affected_team), ''), 'Finance, Accounting & Procurement'),
            pic_user        = COALESCE(NULLIF(TRIM(pic_user), ''), 'Finance & AP Manager'),
            workaround      = COALESCE(NULLIF(TRIM(workaround), ''), 'Input dan verifikasi faktur supplier masih dilakukan secara manual pada ERP dengan lampiran PDF.'),
            action_plan     = COALESCE(NULLIF(TRIM(action_plan), ''), '1. Integrasi OCR & ekstraksi AI multi-format invoice. 2. Validasi 3-way matching otomatis PO-GRN-Invoice. 3. UAT bersama tim AP & go-live bertahap.'),
            historical_data = COALESCE(NULLIF(TRIM(historical_data), ''), 'Dataset sampel faktur historis 12 bulan terakhir untuk kalibrasi akurasi ekstraksi & validasi pajak.'),
            updated_at      = CURRENT_TIMESTAMP
        WHERE code = 'PRJ-OMNI';

        UPDATE public.workspace_projects
        SET
            affected_team   = COALESCE(NULLIF(TRIM(affected_team), ''), 'Logistik, Warehouse, Supply Chain & Finance Inventory'),
            pic_user        = COALESCE(NULLIF(TRIM(pic_user), ''), 'Head of Warehouse & Logistics'),
            workaround      = COALESCE(NULLIF(TRIM(workaround), ''), 'Rekonsiliasi stok SND vs ZestHub dilakukan manual menggunakan ekspor Excel harian di akhir shift.'),
            action_plan     = COALESCE(NULLIF(TRIM(action_plan), ''), '1. Otomasi penarikan saldo & mutasi dari SND dan ZestHub. 2. Deteksi selisih SKU otomatis per cabang. 3. Dashboard audit variance & alert harian.'),
            historical_data = COALESCE(NULLIF(TRIM(historical_data), ''), 'Snapshot saldo stok & riwayat mutasi 6 bulan terakhir dari SDNDWH untuk baseline rekonsiliasi.'),
            updated_at      = CURRENT_TIMESTAMP
        WHERE code = 'PRJ-RECON';

        UPDATE public.workspace_projects
        SET
            affected_team   = COALESCE(NULLIF(TRIM(affected_team), ''), 'Human Resources, Payroll & Seluruh Cabang Operasional'),
            pic_user        = COALESCE(NULLIF(TRIM(pic_user), ''), 'HR Operations & Payroll Manager'),
            workaround      = COALESCE(NULLIF(TRIM(workaround), ''), 'Rekap presensi, cuti, dan perubahan data karyawan dikonsolidasikan manual oleh admin HR cabang.'),
            action_plan     = COALESCE(NULLIF(TRIM(action_plan), ''), '1. Sinkronisasi master karyawan, cabang, departemen, dan jabatan. 2. Integrasi presensi mobile & jadwal shift. 3. Otomasi rekap payroll bulanan.'),
            historical_data = COALESCE(NULLIF(TRIM(historical_data), ''), 'Migrasi 451 data induk karyawan aktif, 100 cabang, 8 departemen, 90 jabatan, dan riwayat status kepegawaian.'),
            updated_at      = CURRENT_TIMESTAMP
        WHERE code = 'PRJ-HRIS';
    END IF;
END $$;
