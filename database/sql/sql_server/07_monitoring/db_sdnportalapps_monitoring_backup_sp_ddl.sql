-- =============================================================================
-- SQL Server (sqlsrv) DDL — Monitoring Backup Database SP & Execution Mode
-- Target Database: db_sdn_monitoring (connection: db_monitoring)
-- =============================================================================
-- 1. Tambah kolom execution_mode pada dbo.monitoring_database_sp_templates
IF OBJECT_ID(N'dbo.monitoring_database_sp_templates', N'U') IS NOT NULL
    BEGIN
        IF COL_LENGTH(N'dbo.monitoring_database_sp_templates', N'execution_mode') IS NULL
            BEGIN
                ALTER TABLE dbo.monitoring_database_sp_templates
                    ADD execution_mode NVARCHAR (30) CONSTRAINT DF_mon_sp_tpl_exec_mode DEFAULT N'table_stats' NOT NULL;
            END
    END


GO
-- 2. Stored Procedure Backup Database SQL Server: dbo.SP_Backup_Database
--    Dipanggil melalui: EXEC dbo.SP_Backup_Database @DatabaseName = ?, @BackupDir = ?
CREATE OR ALTER PROCEDURE dbo.SP_Backup_Database
@DatabaseName NVARCHAR (128), @BackupDir NVARCHAR (400)=N'C:\sql_backup'
AS
BEGIN
    SET NOCOUNT ON;
    DECLARE @DbName AS NVARCHAR (128) = LTRIM(RTRIM(ISNULL(@DatabaseName, N'')));
    DECLARE @Dir AS NVARCHAR (400) = LTRIM(RTRIM(ISNULL(@BackupDir, N'C:\sql_backup')));
    DECLARE @Timestamp AS NVARCHAR (32) = REPLACE(REPLACE(REPLACE(CONVERT (NVARCHAR (19), GETDATE(), 120), N'-', N''), N' ', N'_'), N':', N'');
    DECLARE @BackupFile AS NVARCHAR (520);
    DECLARE @Sql AS NVARCHAR (MAX);
    IF @DbName = N''
       OR DB_ID(@DbName) IS NULL
        BEGIN
            SELECT @DbName AS database_name,
                   N'' AS backup_file,
                   N'FAILED' AS status,
                   N'Database tidak ditemukan: ' + @DbName AS message,
                   GETDATE() AS executed_at;
            RETURN;
        END
    IF RIGHT(@Dir, 1) IN (N'\', N'/')
        SET @Dir = LEFT(@Dir, LEN(@Dir) - 1);
    SET @BackupFile = @Dir + N'\' + @DbName + N'_' + @Timestamp + N'.bak';
    BEGIN TRY
        SET @Sql = N'BACKUP DATABASE ' + QUOTENAME(@DbName) + N' TO DISK = N''' + REPLACE(@BackupFile, N'''', N'''''') + N'''' + N' WITH FORMAT, INIT, COMPRESSION, STATS = 10;';
        EXECUTE sys.sp_executesql @Sql;
        SELECT @DbName AS database_name,
               @BackupFile AS backup_file,
               N'SUCCESS' AS status,
               N'Backup database ' + @DbName + N' berhasil dibuat di ' + @BackupFile + N'.' AS message,
               GETDATE() AS executed_at;
    END TRY
    BEGIN CATCH
        SELECT @DbName AS database_name,
               @BackupFile AS backup_file,
               N'FAILED' AS status,
               ERROR_MESSAGE() AS message,
               GETDATE() AS executed_at;
    END CATCH
END


GO
-- 3. Seed Default SP Template Backup Database SQL Server (Idempotent)
IF OBJECT_ID(N'dbo.monitoring_database_sp_templates', N'U') IS NOT NULL
   AND OBJECT_ID(N'dbo.monitoring_database_servers', N'U') IS NOT NULL
    BEGIN
        DECLARE @SqlSrvId AS BIGINT;
        SELECT   TOP 1 @SqlSrvId = id
        FROM     dbo.monitoring_database_servers
        WHERE    LOWER(driver) = N'sqlsrv'
        ORDER BY id ASC;
        IF NOT EXISTS (SELECT 1
                       FROM   dbo.monitoring_database_sp_templates
                       WHERE  code = N'sqlsrv_backup_db')
            BEGIN
                INSERT  INTO dbo.monitoring_database_sp_templates (
                    database_server_id,
                    code,
                    name,
                    driver,
                    sp_database,
                    sp_name,
                    sp_params,
                    exec_template,
                    execution_mode,
                    description,
                    is_active,
                    created_at,
                    updated_at
                )
                VALUES                                            (@SqlSrvId, N'sqlsrv_backup_db', N'SQL Server Backup Database', N'sqlsrv', N'db_sdn_monitoring', N'dbo.SP_Backup_Database', N'DatabaseName, BackupDir', N'EXEC dbo.SP_Backup_Database @DatabaseName = ?, @BackupDir = ?', N'action', N'Backup database SQL Server ke file .bak terkompresi via BACKUP DATABASE ... TO DISK.', 1, GETDATE(), GETDATE());
            END
    END