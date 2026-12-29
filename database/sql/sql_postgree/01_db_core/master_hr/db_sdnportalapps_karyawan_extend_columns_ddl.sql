-- ============================================================================
-- PostgreSQL (pgsql) DDL — Extend Kolom Tabel Karyawan (HRIS / Presensi Ready)
-- Database: db_sdnportalapps (Koneksi: db_core)
-- Menambahkan 12 kolom tambahan (idempotent ADD COLUMN IF NOT EXISTS)
-- ============================================================================

ALTER TABLE public.karyawan
    ADD COLUMN IF NOT EXISTS no_bpjs             VARCHAR(30) NULL,
    ADD COLUMN IF NOT EXISTS kode_status_kawin   VARCHAR(10) NULL,
    ADD COLUMN IF NOT EXISTS pendidikan_terakhir VARCHAR(20) NULL,
    ADD COLUMN IF NOT EXISTS kode_region         VARCHAR(10) NULL,
    ADD COLUMN IF NOT EXISTS kode_jadwal         VARCHAR(10) NULL,
    ADD COLUMN IF NOT EXISTS pin                 VARCHAR(20) NULL,
    ADD COLUMN IF NOT EXISTS tanggal_nonaktif    DATE NULL,
    ADD COLUMN IF NOT EXISTS tanggal_off_gaji    DATE NULL,
    ADD COLUMN IF NOT EXISTS lock_location       CHAR(1) NOT NULL DEFAULT '1',
    ADD COLUMN IF NOT EXISTS lock_jam_kerja      CHAR(1) NOT NULL DEFAULT '1',
    ADD COLUMN IF NOT EXISTS password            VARCHAR(255) NULL,
    ADD COLUMN IF NOT EXISTS nik_atasan          VARCHAR(20) NULL;

CREATE INDEX IF NOT EXISTS ix_karyawan_kode_region ON public.karyawan (kode_region);
CREATE INDEX IF NOT EXISTS ix_karyawan_nik_atasan  ON public.karyawan (nik_atasan);
