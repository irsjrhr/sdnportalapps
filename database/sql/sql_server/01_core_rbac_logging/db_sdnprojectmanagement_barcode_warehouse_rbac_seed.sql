-- ============================================================================
-- SQL Server (sqlsrv) Seed — App, Modules & Permissions: Barcode Warehouse
-- Database: db_sdnprojectmanagement
-- ============================================================================

USE [db_sdnprojectmanagement];
GO

DECLARE @now DATETIME2(0) = SYSDATETIME();

-- 1. Pastikan App 'barcode-warehouse' tersedia di dbo.app
IF NOT EXISTS (SELECT 1 FROM dbo.app WHERE slug = N'barcode-warehouse')
BEGIN
    INSERT INTO dbo.app (name, slug, description, is_active, created_at, updated_at)
    VALUES (N'Barcode Warehouse', N'barcode-warehouse', N'Operasional WMS, Terminal Scanner IN/OUT, dan Monitoring Stok Gudang', 1, @now, @now);
END
GO

DECLARE @now2 DATETIME2(0) = SYSDATETIME();
DECLARE @BwAppId BIGINT = (SELECT TOP 1 id FROM dbo.app WHERE slug = N'barcode-warehouse');
DECLARE @MasterAppId BIGINT = (SELECT TOP 1 id FROM dbo.app WHERE slug = N'master');

-- 2. Seed Modules di App 'barcode-warehouse'
IF @BwAppId IS NOT NULL
BEGIN
    INSERT INTO dbo.module (app_id, name, slug, description, created_at, updated_at)
    SELECT @BwAppId, m.name, m.slug, m.description, @now2, @now2
    FROM (VALUES
        (N'Scanner (IN / OUT)',  N'scanner',   N'Terminal Scanner Barcode & Kamera IN/OUT'),
        (N'Dashboard Inventory', N'dashboard', N'Ringkasan KPI & mutasi stok per SKU'),
        (N'Manage Data Scan',    N'scans',     N'Manajemen data hasil scan gudang per cabang'),
        (N'Log Mutasi Stok',     N'mutations', N'Audit trail pergerakan stok gudang')
    ) AS m(name, slug, description)
    WHERE NOT EXISTS (
        SELECT 1 FROM dbo.module existing WHERE existing.app_id = @BwAppId AND existing.slug = m.slug
    );
END

-- 3. Seed Modules Master Barcode Warehouse di App 'master'
IF @MasterAppId IS NOT NULL
BEGIN
    INSERT INTO dbo.module (app_id, name, slug, description, created_at, updated_at)
    SELECT @MasterAppId, m.name, m.slug, m.description, @now2, @now2
    FROM (VALUES
        (N'Master Barang & Barcode', N'barcode-items',      N'Master katalog SKU barang, multi-barcode & UOM'),
        (N'Kategori Barang',         N'barcode-categories', N'Master kategori barang gudang'),
        (N'Users & Role Access',     N'barcode-users',      N'Manajemen user & role operator Barcode Warehouse')
    ) AS m(name, slug, description)
    WHERE NOT EXISTS (
        SELECT 1 FROM dbo.module existing WHERE existing.app_id = @MasterAppId AND existing.slug = m.slug
    );
END

-- 4. Seed Permissions & hubungkan ke module_id
INSERT INTO dbo.permissions (name, guard_name, module_id, created_at, updated_at)
SELECT p.perm_name, N'web', m.id, @now2, @now2
FROM (VALUES
    (N'barcode-warehouse', N'scanner',            N'barcode-warehouse.scanner.view'),
    (N'barcode-warehouse', N'scanner',            N'barcode-warehouse.scanner.create'),
    (N'barcode-warehouse', N'dashboard',          N'barcode-warehouse.dashboard.view'),
    (N'barcode-warehouse', N'scans',              N'barcode-warehouse.scans.view'),
    (N'barcode-warehouse', N'scans',              N'barcode-warehouse.scans.update'),
    (N'barcode-warehouse', N'scans',              N'barcode-warehouse.scans.delete'),
    (N'barcode-warehouse', N'scans',              N'barcode-warehouse.scans.restore'),
    (N'barcode-warehouse', N'mutations',          N'barcode-warehouse.mutations.view'),

    (N'master',            N'barcode-items',      N'master.barcode-items.view'),
    (N'master',            N'barcode-items',      N'master.barcode-items.create'),
    (N'master',            N'barcode-items',      N'master.barcode-items.update'),
    (N'master',            N'barcode-items',      N'master.barcode-items.delete'),
    (N'master',            N'barcode-items',      N'master.barcode-items.restore'),
    (N'master',            N'barcode-categories', N'master.barcode-categories.view'),
    (N'master',            N'barcode-categories', N'master.barcode-categories.create'),
    (N'master',            N'barcode-categories', N'master.barcode-categories.update'),
    (N'master',            N'barcode-categories', N'master.barcode-categories.delete'),
    (N'master',            N'barcode-categories', N'master.barcode-categories.restore'),
    (N'master',            N'barcode-users',      N'master.barcode-users.view'),
    (N'master',            N'barcode-users',      N'master.barcode-users.create'),
    (N'master',            N'barcode-users',      N'master.barcode-users.update'),
    (N'master',            N'barcode-users',      N'master.barcode-users.delete'),
    (N'master',            N'barcode-users',      N'master.barcode-users.restore')
) AS p(app_slug, mod_slug, perm_name)
INNER JOIN dbo.app a ON a.slug = p.app_slug
INNER JOIN dbo.module m ON m.app_id = a.id AND m.slug = p.mod_slug
WHERE NOT EXISTS (
    SELECT 1 FROM dbo.permissions existing WHERE existing.name = p.perm_name AND existing.guard_name = N'web'
);

-- 5. Assign seluruh permissions Barcode Warehouse ke role 'super admin'
DECLARE @SuperAdminRoleId BIGINT = (SELECT TOP 1 id FROM dbo.roles WHERE LOWER(name) = N'super admin' AND guard_name = N'web');
IF @SuperAdminRoleId IS NOT NULL
BEGIN
    INSERT INTO dbo.role_has_permissions (permission_id, role_id)
    SELECT p.id, @SuperAdminRoleId
    FROM dbo.permissions p
    WHERE (p.name LIKE N'barcode-warehouse.%' OR p.name LIKE N'master.barcode-%')
      AND NOT EXISTS (
          SELECT 1 FROM dbo.role_has_permissions rhp
          WHERE rhp.permission_id = p.id AND rhp.role_id = @SuperAdminRoleId
      );
END
GO
