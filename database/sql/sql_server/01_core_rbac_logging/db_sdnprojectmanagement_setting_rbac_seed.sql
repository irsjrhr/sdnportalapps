-- ============================================================================
-- SQL Server (sqlsrv) Seed — App, Modules & Permissions: Setting
-- Database: db_sdnprojectmanagement
-- ============================================================================

DECLARE @now DATETIME2(0) = SYSDATETIME();
DECLARE @SettingAppId BIGINT;

-- 1. Pastikan App 'setting' tersedia di dbo.app
IF NOT EXISTS (SELECT 1 FROM dbo.app WHERE slug = N'setting')
BEGIN
    INSERT INTO dbo.app (name, slug, description, is_active, created_at, updated_at)
    VALUES (N'Setting', N'setting', N'Pengaturan akun pribadi dan UI View Templating aplikasi', 1, @now, @now);
END;

SELECT TOP 1 @SettingAppId = id FROM dbo.app WHERE slug = N'setting';

-- 2. Seed Modules di App 'setting'
IF @SettingAppId IS NOT NULL
BEGIN
    INSERT INTO dbo.module (app_id, name, slug, description, created_at, updated_at)
    SELECT @SettingAppId, m.name, m.slug, m.description, @now, @now
    FROM (VALUES
        (N'Account Information', N'account',          N'Pengaturan profil dan informasi akun pengguna'),
        (N'Account Security',    N'account-security', N'Pengaturan kata sandi dan keamanan akun pribadi'),
        (N'UI View Templating',  N'ui-templating',    N'Pengaturan tema warna Secondary Sidebar per App')
    ) AS m(name, slug, description)
    WHERE NOT EXISTS (
        SELECT 1 FROM dbo.module existing WHERE existing.app_id = @SettingAppId AND existing.slug = m.slug
    );
END;

-- 3. Seed Permissions & hubungkan ke module_id
INSERT INTO dbo.permissions (name, guard_name, module_id, created_at, updated_at)
SELECT p.perm_name, N'web', m.id, @now, @now
FROM (VALUES
    (N'setting', N'account',          N'setting.account.view'),
    (N'setting', N'account',          N'setting.account.update'),
    (N'setting', N'account-security', N'setting.account-security.view'),
    (N'setting', N'account-security', N'setting.account-security.update'),
    (N'setting', N'ui-templating',    N'setting.ui-templating.view'),
    (N'setting', N'ui-templating',    N'setting.ui-templating.update')
) AS p(app_slug, mod_slug, perm_name)
INNER JOIN dbo.app a ON a.slug = p.app_slug
INNER JOIN dbo.module m ON m.app_id = a.id AND m.slug = p.mod_slug
WHERE NOT EXISTS (
    SELECT 1 FROM dbo.permissions existing WHERE existing.name = p.perm_name AND existing.guard_name = N'web'
);

-- 4. Assign seluruh permissions Setting ke role 'super admin'
DECLARE @SuperAdminRoleId BIGINT = (SELECT TOP 1 id FROM dbo.roles WHERE LOWER(name) = N'super admin' AND guard_name = N'web');
IF @SuperAdminRoleId IS NOT NULL
BEGIN
    INSERT INTO dbo.role_has_permissions (permission_id, role_id)
    SELECT p.id, @SuperAdminRoleId
    FROM dbo.permissions p
    WHERE p.name IN (
        N'setting.account.view',
        N'setting.account.update',
        N'setting.account-security.view',
        N'setting.account-security.update',
        N'setting.ui-templating.view',
        N'setting.ui-templating.update'
    )
      AND NOT EXISTS (
          SELECT 1 FROM dbo.role_has_permissions rhp
          WHERE rhp.permission_id = p.id AND rhp.role_id = @SuperAdminRoleId
      );
END;
GO
