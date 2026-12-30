-- =============================================================================
-- SQL Server (sqlsrv) DDL — Tambah 5 Kolom Governance Proyek pada workspace_projects
-- Target Database: db_sdn_workspace (connection: db_workspace)
-- Kolom baru: affected_team, pic_user, workaround, action_plan, historical_data
-- =============================================================================

IF OBJECT_ID(N'dbo.workspace_projects', N'U') IS NOT NULL
BEGIN
    IF COL_LENGTH(N'dbo.workspace_projects', N'affected_team') IS NULL
        ALTER TABLE dbo.workspace_projects ADD affected_team NVARCHAR(255) NULL;

    IF COL_LENGTH(N'dbo.workspace_projects', N'pic_user') IS NULL
        ALTER TABLE dbo.workspace_projects ADD pic_user NVARCHAR(150) NULL;

    IF COL_LENGTH(N'dbo.workspace_projects', N'workaround') IS NULL
        ALTER TABLE dbo.workspace_projects ADD workaround NVARCHAR(MAX) NULL;

    IF COL_LENGTH(N'dbo.workspace_projects', N'action_plan') IS NULL
        ALTER TABLE dbo.workspace_projects ADD action_plan NVARCHAR(MAX) NULL;

    IF COL_LENGTH(N'dbo.workspace_projects', N'historical_data') IS NULL
        ALTER TABLE dbo.workspace_projects ADD historical_data NVARCHAR(MAX) NULL;
END;
GO
