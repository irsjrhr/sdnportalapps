-- ============================================================================
-- SQL Server (sqlsrv) DDL — Settings User Profiles (settings_user_profiles)
-- Database: db_sdnprojectmanagement
-- ============================================================================

IF OBJECT_ID(N'dbo.settings_user_profiles', N'U') IS NULL
BEGIN
    CREATE TABLE dbo.settings_user_profiles (
        id          BIGINT IDENTITY(1,1) NOT NULL,
        user_id     BIGINT NOT NULL,
        avatar_path NVARCHAR(255) NULL,
        bio         NVARCHAR(250) NULL,
        skills      NVARCHAR(MAX) NULL,
        language    NVARCHAR(10) NOT NULL CONSTRAINT DF_settings_up_lang DEFAULT N'id',
        timezone    NVARCHAR(30) NOT NULL CONSTRAINT DF_settings_up_tz DEFAULT N'wib',
        date_format NVARCHAR(20) NOT NULL CONSTRAINT DF_settings_up_df DEFAULT N'dd-mm-yyyy',
        theme_mode  NVARCHAR(20) NOT NULL CONSTRAINT DF_settings_up_theme DEFAULT N'light',
        created_at  DATETIME2(0) NULL,
        updated_at  DATETIME2(0) NULL,

        CONSTRAINT PK_settings_user_profiles PRIMARY KEY CLUSTERED (id),
        CONSTRAINT UQ_settings_user_profiles_user_id UNIQUE (user_id),
        CONSTRAINT FK_settings_user_profiles_user_id FOREIGN KEY (user_id) REFERENCES dbo.users (id) ON DELETE CASCADE
    );
END;
GO
