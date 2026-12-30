-- ============================================================================
-- PostgreSQL (pgsql) DDL — Tambah Kolom sp_exec_syntax pada monitoring_database_servers
-- Database: db_sdn_monitoring (Koneksi: db_monitoring)
-- Menyimpan template syntax eksekusi SP per koneksi server ({sp_name}, {params}).
-- ============================================================================

ALTER TABLE public.monitoring_database_servers
    ADD COLUMN IF NOT EXISTS sp_exec_syntax VARCHAR(255) NULL;

UPDATE public.monitoring_database_servers
SET sp_exec_syntax = CASE LOWER(COALESCE(driver, 'sqlsrv'))
    WHEN 'pgsql' THEN 'SELECT * FROM {sp_name}({params})'
    WHEN 'mysql' THEN 'CALL {sp_name}({params})'
    ELSE 'EXEC {sp_name} {params}'
END
WHERE sp_exec_syntax IS NULL OR TRIM(sp_exec_syntax) = '';
