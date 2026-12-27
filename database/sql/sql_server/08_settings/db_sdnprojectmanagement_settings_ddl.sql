-- ============================================================================
-- SQL Server (sqlsrv) DDL — Settings UI Templates (Secondary Sidebar)
-- Database: db_sdnprojectmanagement
-- ============================================================================

IF OBJECT_ID(N'dbo.settings_ui_templates', N'U') IS NULL
BEGIN
    CREATE TABLE dbo.settings_ui_templates (
        id                   BIGINT IDENTITY(1,1) NOT NULL,
        app_id               BIGINT NULL,
        template_name        NVARCHAR(100) NOT NULL CONSTRAINT DF_settings_ui_templates_name DEFAULT N'Global Default',
        secondary_sidebar_bg NVARCHAR(20) NOT NULL CONSTRAINT DF_settings_ui_templates_sb2_bg DEFAULT N'#ffffff',
        is_active            BIT NOT NULL CONSTRAINT DF_settings_ui_templates_active DEFAULT 1,
        created_at           DATETIME2(0) NULL,
        updated_at           DATETIME2(0) NULL,

        CONSTRAINT PK_settings_ui_templates PRIMARY KEY CLUSTERED (id)
    );
END;

IF OBJECT_ID(N'dbo.app', N'U') IS NOT NULL
   AND NOT EXISTS (
       SELECT 1 FROM sys.foreign_keys
       WHERE name = N'FK_settings_ui_templates_app_id'
         AND parent_object_id = OBJECT_ID(N'dbo.settings_ui_templates')
   )
BEGIN
    ALTER TABLE dbo.settings_ui_templates
        ADD CONSTRAINT FK_settings_ui_templates_app_id
        FOREIGN KEY (app_id) REFERENCES dbo.app (id) ON DELETE CASCADE;
END;

IF NOT EXISTS (
    SELECT 1 FROM sys.indexes
    WHERE name = N'UQ_settings_ui_templates_app_id'
      AND object_id = OBJECT_ID(N'dbo.settings_ui_templates')
)
BEGIN
    CREATE UNIQUE INDEX UQ_settings_ui_templates_app_id
        ON dbo.settings_ui_templates (app_id)
        WHERE app_id IS NOT NULL;
END;
GO
