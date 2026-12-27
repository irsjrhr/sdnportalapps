-- ============================================================================
-- SQL Server (sqlsrv) Seed — App, Modules & Permissions: Cardstock
-- Database: db_sdnportalapps
-- ============================================================================

USE [db_sdnportalapps];
GO

DECLARE @now DATETIME2(0) = SYSDATETIME();

-- 1. Pastikan App 'cardstock' tersedia di dbo.app
IF NOT EXISTS (SELECT 1 FROM dbo.app WHERE slug = N'cardstock')
BEGIN
    INSERT INTO dbo.app (name, slug, description, is_active, created_at, updated_at)
    VALUES (N'Cardstock', N'cardstock', N'Operasional Cardstock, Terminal Scanner IN/OUT, dan Monitoring Stok Gudang', 1, @now, @now);
END
GO

DECLARE @now2 DATETIME2(0) = SYSDATETIME();
DECLARE @CsAppId BIGINT = (SELECT TOP 1 id FROM dbo.app WHERE slug = N'cardstock');
DECLARE @MasterAppId BIGINT = (SELECT TOP 1 id FROM dbo.app WHERE slug = N'master');

-- 2. Seed Modules di App 'cardstock'
IF @CsAppId IS NOT NULL
BEGIN
    INSERT INTO dbo.module (app_id, name, slug, description, created_at, updated_at)
    SELECT @CsAppId, m.name, m.slug, m.description, @now2, @now2
    FROM (VALUES
        (N'Scanner (IN / OUT)',  N'scanner',   N'Terminal Scanner Barcode & Kamera IN/OUT'),
        (N'Dashboard Inventory', N'dashboard', N'Ringkasan KPI & mutasi stok per SKU'),
        (N'Manage Data Scan',    N'scans',     N'Manajemen data hasil scan gudang per cabang'),
        (N'Log Mutasi Stok',     N'mutations', N'Audit trail pergerakan stok gudang')
    ) AS m(name, slug, description)
    WHERE NOT EXISTS (
        SELECT 1 FROM dbo.module existing WHERE existing.app_id = @CsAppId AND existing.slug = m.slug
    );
END

-- 3. Seed Modules Master Cardstock di App 'master'
IF @MasterAppId IS NOT NULL
BEGIN
    INSERT INTO dbo.module (app_id, name, slug, description, created_at, updated_at)
    SELECT @MasterAppId, m.name, m.slug, m.description, @now2, @now2
    FROM (VALUES
        (N'Master Barang & Barcode', N'cardstock-items',      N'Master katalog SKU barang, multi-barcode & UOM'),
        (N'Kategori Barang',         N'cardstock-categories', N'Master kategori barang gudang')
    ) AS m(name, slug, description)
    WHERE NOT EXISTS (
        SELECT 1 FROM dbo.module existing WHERE existing.app_id = @MasterAppId AND existing.slug = m.slug
    );
END

-- 4. Seed Permissions & hubungkan ke module_id
INSERT INTO dbo.permissions (name, guard_name, module_id, created_at, updated_at)
SELECT p.perm_name, N'web', m.id, @now2, @now2
FROM (VALUES
    (N'cardstock', N'scanner',              N'cardstock.scanner.view'),
    (N'cardstock', N'scanner',              N'cardstock.scanner.create'),
    (N'cardstock', N'dashboard',            N'cardstock.dashboard.view'),
    (N'cardstock', N'scans',                N'cardstock.scans.view'),
    (N'cardstock', N'scans',                N'cardstock.scans.update'),
    (N'cardstock', N'scans',                N'cardstock.scans.delete'),
    (N'cardstock', N'scans',                N'cardstock.scans.restore'),
    (N'cardstock', N'mutations',            N'cardstock.mutations.view'),

    (N'master',    N'cardstock-items',      N'master.cardstock-items.view'),
    (N'master',    N'cardstock-items',      N'master.cardstock-items.create'),
    (N'master',    N'cardstock-items',      N'master.cardstock-items.update'),
    (N'master',    N'cardstock-items',      N'master.cardstock-items.delete'),
    (N'master',    N'cardstock-items',      N'master.cardstock-items.restore'),
    (N'master',    N'cardstock-categories', N'master.cardstock-categories.view'),
    (N'master',    N'cardstock-categories', N'master.cardstock-categories.create'),
    (N'master',    N'cardstock-categories', N'master.cardstock-categories.update'),
    (N'master',    N'cardstock-categories', N'master.cardstock-categories.delete'),
    (N'master',    N'cardstock-categories', N'master.cardstock-categories.restore')
) AS p(app_slug, mod_slug, perm_name)
INNER JOIN dbo.app a ON a.slug = p.app_slug
INNER JOIN dbo.module m ON m.app_id = a.id AND m.slug = p.mod_slug
WHERE NOT EXISTS (
    SELECT 1 FROM dbo.permissions existing WHERE existing.name = p.perm_name AND existing.guard_name = N'web'
);

-- 5. Assign seluruh permissions Cardstock ke role 'super admin'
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
