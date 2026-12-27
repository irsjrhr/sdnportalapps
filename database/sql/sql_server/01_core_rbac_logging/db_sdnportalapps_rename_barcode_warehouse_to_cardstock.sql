-- ============================================================================
-- SQL Server (sqlsrv) Script — Rename App & RBAC: Barcode Warehouse -> Cardstock
-- Database: db_sdnportalapps
-- ============================================================================

USE [db_sdnportalapps];
GO

DECLARE @now DATETIME2(0) = SYSDATETIME();
DECLARE @MasterAppId BIGINT = (SELECT TOP 1 id FROM dbo.app WHERE slug = N'master');

-- 1. Rename App 'barcode-warehouse' -> 'cardstock'
IF EXISTS (SELECT 1 FROM dbo.app WHERE slug = N'barcode-warehouse')
   AND NOT EXISTS (SELECT 1 FROM dbo.app WHERE slug = N'cardstock')
BEGIN
    UPDATE dbo.app
    SET name        = N'Cardstock',
        slug        = N'cardstock',
        description = N'Operasional Cardstock, Terminal Scanner IN/OUT, dan Monitoring Stok Gudang',
        updated_at  = @now
    WHERE slug = N'barcode-warehouse';
END

-- 2. Rename Modules di bawah App 'master': barcode-* -> cardstock-*
IF @MasterAppId IS NOT NULL
BEGIN
    IF EXISTS (SELECT 1 FROM dbo.module WHERE app_id = @MasterAppId AND slug = N'barcode-items')
       AND NOT EXISTS (SELECT 1 FROM dbo.module WHERE app_id = @MasterAppId AND slug = N'cardstock-items')
    BEGIN
        UPDATE dbo.module
        SET slug       = N'cardstock-items',
            updated_at = @now
        WHERE app_id = @MasterAppId AND slug = N'barcode-items';
    END

    IF EXISTS (SELECT 1 FROM dbo.module WHERE app_id = @MasterAppId AND slug = N'barcode-categories')
       AND NOT EXISTS (SELECT 1 FROM dbo.module WHERE app_id = @MasterAppId AND slug = N'cardstock-categories')
    BEGIN
        UPDATE dbo.module
        SET slug       = N'cardstock-categories',
            updated_at = @now
        WHERE app_id = @MasterAppId AND slug = N'barcode-categories';
    END

    IF EXISTS (SELECT 1 FROM dbo.module WHERE app_id = @MasterAppId AND slug = N'barcode-users')
       AND NOT EXISTS (SELECT 1 FROM dbo.module WHERE app_id = @MasterAppId AND slug = N'cardstock-users')
    BEGIN
        UPDATE dbo.module
        SET slug       = N'cardstock-users',
            updated_at = @now
        WHERE app_id = @MasterAppId AND slug = N'barcode-users';
    END
END

-- 3. Rename Permissions: barcode-warehouse.* -> cardstock.* & master.barcode-* -> master.cardstock-*
UPDATE p
SET p.name       = N'cardstock.' + SUBSTRING(p.name, LEN(N'barcode-warehouse.') + 1, LEN(p.name)),
    p.updated_at = @now
FROM dbo.permissions p
WHERE p.name LIKE N'barcode-warehouse.%'
  AND NOT EXISTS (
      SELECT 1 FROM dbo.permissions existing
      WHERE existing.name = N'cardstock.' + SUBSTRING(p.name, LEN(N'barcode-warehouse.') + 1, LEN(p.name))
        AND existing.guard_name = p.guard_name
  );

UPDATE p
SET p.name       = N'master.cardstock-' + SUBSTRING(p.name, LEN(N'master.barcode-') + 1, LEN(p.name)),
    p.updated_at = @now
FROM dbo.permissions p
WHERE p.name LIKE N'master.barcode-%'
  AND NOT EXISTS (
      SELECT 1 FROM dbo.permissions existing
      WHERE existing.name = N'master.cardstock-' + SUBSTRING(p.name, LEN(N'master.barcode-') + 1, LEN(p.name))
        AND existing.guard_name = p.guard_name
  );

-- 4. Pastikan seluruh permission Cardstock tetap ter-assign ke role 'super admin'
DECLARE @SuperAdminRoleId BIGINT = (SELECT TOP 1 id FROM dbo.roles WHERE LOWER(name) = N'super admin' AND guard_name = N'web');
IF @SuperAdminRoleId IS NOT NULL
BEGIN
    INSERT INTO dbo.role_has_permissions (permission_id, role_id)
    SELECT p.id, @SuperAdminRoleId
    FROM dbo.permissions p
    WHERE (p.name LIKE N'cardstock.%' OR p.name LIKE N'master.cardstock-%')
      AND NOT EXISTS (
          SELECT 1 FROM dbo.role_has_permissions rhp
          WHERE rhp.permission_id = p.id AND rhp.role_id = @SuperAdminRoleId
      );
END
GO
