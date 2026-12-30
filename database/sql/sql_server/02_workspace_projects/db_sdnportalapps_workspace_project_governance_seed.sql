-- =============================================================================
-- SQL Server (sqlsrv) Seed — Backfill 5 Kolom Governance Proyek pada workspace_projects
-- Target Database: db_sdn_workspace (connection: db_workspace)
-- Bersifat idempotent (hanya mengisi kolom yang masih NULL / kosong).
-- =============================================================================

IF OBJECT_ID(N'dbo.workspace_projects', N'U') IS NOT NULL
BEGIN
    UPDATE dbo.workspace_projects
    SET
        affected_team   = COALESCE(NULLIF(LTRIM(RTRIM(affected_team)), N''), N'IT Application, PMO & Seluruh Divisi Internal'),
        pic_user        = COALESCE(NULLIF(LTRIM(RTRIM(pic_user)), N''), N'Head of IT & PMO'),
        workaround      = COALESCE(NULLIF(LTRIM(RTRIM(workaround)), N''), N'Tracking progres proyek dilakukan melalui spreadsheet mingguan dan grup koordinasi internal.'),
        action_plan     = COALESCE(NULLIF(LTRIM(RTRIM(action_plan)), N''), N'1. Finalisasi RBAC & segregasi domain database. 2. Rollout modul Kanban, Documentation CMS, dan Monitoring Architecture. 3. Pelatihan admin & PIC proyek.'),
        historical_data = COALESCE(NULLIF(LTRIM(RTRIM(historical_data)), N''), N'Migrasi data master proyek, dokumen BRD/FSD, dan riwayat task dari sistem lama periode 2024-2026.'),
        updated_at      = GETDATE()
    WHERE code = N'PRJ-KBP';

    UPDATE dbo.workspace_projects
    SET
        affected_team   = COALESCE(NULLIF(LTRIM(RTRIM(affected_team)), N''), N'Finance, Accounting & Procurement'),
        pic_user        = COALESCE(NULLIF(LTRIM(RTRIM(pic_user)), N''), N'Finance & AP Manager'),
        workaround      = COALESCE(NULLIF(LTRIM(RTRIM(workaround)), N''), N'Input dan verifikasi faktur supplier masih dilakukan secara manual pada ERP dengan lampiran PDF.'),
        action_plan     = COALESCE(NULLIF(LTRIM(RTRIM(action_plan)), N''), N'1. Integrasi OCR & ekstraksi AI multi-format invoice. 2. Validasi 3-way matching otomatis PO-GRN-Invoice. 3. UAT bersama tim AP & go-live bertahap.'),
        historical_data = COALESCE(NULLIF(LTRIM(RTRIM(historical_data)), N''), N'Dataset sampel faktur historis 12 bulan terakhir untuk kalibrasi akurasi ekstraksi & validasi pajak.'),
        updated_at      = GETDATE()
    WHERE code = N'PRJ-OMNI';

    UPDATE dbo.workspace_projects
    SET
        affected_team   = COALESCE(NULLIF(LTRIM(RTRIM(affected_team)), N''), N'Logistik, Warehouse, Supply Chain & Finance Inventory'),
        pic_user        = COALESCE(NULLIF(LTRIM(RTRIM(pic_user)), N''), N'Head of Warehouse & Logistics'),
        workaround      = COALESCE(NULLIF(LTRIM(RTRIM(workaround)), N''), N'Rekonsiliasi stok SND vs ZestHub dilakukan manual menggunakan ekspor Excel harian di akhir shift.'),
        action_plan     = COALESCE(NULLIF(LTRIM(RTRIM(action_plan)), N''), N'1. Otomasi penarikan saldo & mutasi dari SND dan ZestHub. 2. Deteksi selisih SKU otomatis per cabang. 3. Dashboard audit variance & alert harian.'),
        historical_data = COALESCE(NULLIF(LTRIM(RTRIM(historical_data)), N''), N'Snapshot saldo stok & riwayat mutasi 6 bulan terakhir dari SDNDWH untuk baseline rekonsiliasi.'),
        updated_at      = GETDATE()
    WHERE code = N'PRJ-RECON';

    UPDATE dbo.workspace_projects
    SET
        affected_team   = COALESCE(NULLIF(LTRIM(RTRIM(affected_team)), N''), N'Human Resources, Payroll & Seluruh Cabang Operasional'),
        pic_user        = COALESCE(NULLIF(LTRIM(RTRIM(pic_user)), N''), N'HR Operations & Payroll Manager'),
        workaround      = COALESCE(NULLIF(LTRIM(RTRIM(workaround)), N''), N'Rekap presensi, cuti, dan perubahan data karyawan dikonsolidasikan manual oleh admin HR cabang.'),
        action_plan     = COALESCE(NULLIF(LTRIM(RTRIM(action_plan)), N''), N'1. Sinkronisasi master karyawan, cabang, departemen, dan jabatan. 2. Integrasi presensi mobile & jadwal shift. 3. Otomasi rekap payroll bulanan.'),
        historical_data = COALESCE(NULLIF(LTRIM(RTRIM(historical_data)), N''), N'Migrasi 451 data induk karyawan aktif, 100 cabang, 8 departemen, 90 jabatan, dan riwayat status kepegawaian.'),
        updated_at      = GETDATE()
    WHERE code = N'PRJ-HRIS';
END;
GO
