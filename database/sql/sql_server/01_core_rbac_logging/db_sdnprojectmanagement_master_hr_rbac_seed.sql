-- ============================================================================
-- SQL Server (sqlsrv) Seed — App Master HR Modules & Permissions
-- Database: db_sdnprojectmanagement
-- ============================================================================

DECLARE @now DATETIME2(0) = SYSDATETIME();
DECLARE @MasterAppId BIGINT = (SELECT TOP 1 id FROM dbo.app WHERE slug = N'master');

IF @MasterAppId IS NOT NULL
BEGIN
    INSERT INTO dbo.module (app_id, name, slug, description, created_at, updated_at)
    SELECT @MasterAppId, m.name, m.slug, m.description, @now, @now
    FROM (VALUES
        (N'Cabang',     N'cabang',     N'Master data cabang / lokasi kantor'),
        (N'Departemen', N'departemen', N'Master data departemen / divisi'),
        (N'Jabatan',    N'jabatan',    N'Master data jabatan struktural'),
        (N'Karyawan',   N'karyawan',   N'Master data karyawan dan mapping users_karyawan')
    ) AS m(name, slug, description)
    WHERE NOT EXISTS (
        SELECT 1 FROM dbo.module existing WHERE existing.app_id = @MasterAppId AND existing.slug = m.slug
    );
END;

INSERT INTO dbo.permissions (name, guard_name, module_id, created_at, updated_at)
SELECT p.perm_name, N'web', m.id, @now, @now
FROM (VALUES
    (N'master', N'cabang',     N'master.cabang.view'),
    (N'master', N'cabang',     N'master.cabang.create'),
    (N'master', N'cabang',     N'master.cabang.update'),
    (N'master', N'cabang',     N'master.cabang.delete'),
    (N'master', N'departemen', N'master.departemen.view'),
    (N'master', N'departemen', N'master.departemen.create'),
    (N'master', N'departemen', N'master.departemen.update'),
    (N'master', N'departemen', N'master.departemen.delete'),
    (N'master', N'jabatan',    N'master.jabatan.view'),
    (N'master', N'jabatan',    N'master.jabatan.create'),
    (N'master', N'jabatan',    N'master.jabatan.update'),
    (N'master', N'jabatan',    N'master.jabatan.delete'),
    (N'master', N'karyawan',   N'master.karyawan.view'),
    (N'master', N'karyawan',   N'master.karyawan.create'),
    (N'master', N'karyawan',   N'master.karyawan.update'),
    (N'master', N'karyawan',   N'master.karyawan.delete')
) AS p(app_slug, mod_slug, perm_name)
INNER JOIN dbo.app a ON a.slug = p.app_slug
INNER JOIN dbo.module m ON m.app_id = a.id AND m.slug = p.mod_slug
WHERE NOT EXISTS (
    SELECT 1 FROM dbo.permissions existing WHERE existing.name = p.perm_name AND existing.guard_name = N'web'
);

DECLARE @SuperAdminRoleId BIGINT = (SELECT TOP 1 id FROM dbo.roles WHERE LOWER(name) = N'super admin' AND guard_name = N'web');
IF @SuperAdminRoleId IS NOT NULL
BEGIN
    INSERT INTO dbo.role_has_permissions (permission_id, role_id)
    SELECT p.id, @SuperAdminRoleId
    FROM dbo.permissions p
    WHERE (
        p.name LIKE N'master.cabang.%'
        OR p.name LIKE N'master.departemen.%'
        OR p.name LIKE N'master.jabatan.%'
        OR p.name LIKE N'master.karyawan.%'
    )
      AND NOT EXISTS (
          SELECT 1 FROM dbo.role_has_permissions rhp
          WHERE rhp.permission_id = p.id AND rhp.role_id = @SuperAdminRoleId
      );
END;
GO
