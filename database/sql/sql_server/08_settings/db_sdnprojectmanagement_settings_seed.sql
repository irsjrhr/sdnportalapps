-- ============================================================================
-- SQL Server (sqlsrv) Seed — Settings UI Templates (Global Default)
-- Database: db_sdnprojectmanagement
-- ============================================================================

DECLARE @now DATETIME2(0) = SYSDATETIME();

IF NOT EXISTS (SELECT 1 FROM dbo.settings_ui_templates WHERE app_id IS NULL)
BEGIN
    INSERT INTO dbo.settings_ui_templates (
        app_id,
        template_name,
        secondary_sidebar_bg,
        is_active,
        created_at,
        updated_at
    )
    VALUES (
        NULL,
        N'Global Default',
        N'#ffffff',
        1,
        @now,
        @now
    );
END;
GO
