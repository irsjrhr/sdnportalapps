-- ============================================================================
-- SQL Server (sqlsrv) DDL — Tambah Kolom sp_exec_syntax pada monitoring_database_servers
-- Database: db_sdn_monitoring (Koneksi: db_monitoring)
-- Menyimpan template syntax eksekusi SP per koneksi server ({sp_name}, {params}).
-- ============================================================================

IF COL_LENGTH(N'dbo.monitoring_database_servers', N'sp_exec_syntax') IS NULL
    ALTER TABLE dbo.monitoring_database_servers ADD sp_exec_syntax NVARCHAR(255) NULL;
GO

UPDATE dbo.monitoring_database_servers
SET sp_exec_syntax = CASE LOWER(ISNULL(driver, N'sqlsrv'))
    WHEN N'pgsql' THEN N'SELECT * FROM {sp_name}({params})'
    WHEN N'mysql' THEN N'CALL {sp_name}({params})'
    ELSE N'EXEC {sp_name} {params}'
END
WHERE sp_exec_syntax IS NULL OR LTRIM(RTRIM(sp_exec_syntax)) = N'';
GO
