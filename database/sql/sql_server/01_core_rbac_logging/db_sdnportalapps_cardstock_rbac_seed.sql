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
        (N'Scanner (IN / OUT)',  N'scanner',   N'Terminal Counting Picker 3 Layar & Kamera Barcode IN/OUT'),
        (N'Dashboard Inventory', N'dashboard', N'Report Analysis Kartu Stok, Drill-Down SKU & Export'),
        (N'Hasil Counting',      N'scans',     N'Monitoring & Validasi Hasil Counting (Belum Submit, Siap Validasi, Terkunci)'),
        (N'Log Mutasi Stok',     N'mutations', N'Audit trail pergerakan & koreksi kartu stok gudang'),
        (N'Scope Akses Cabang',  N'scope',     N'Pengaturan cakupan akses seluruh cabang (HO_ALL)')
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
        (N'Master Barang & Barcode', N'cardstock-items',           N'Master katalog SKU barang, multi-barcode 1:N & UoM dinamis (L1..Ln)'),
        (N'Kategori Kegiatan',       N'cardstock-categories',      N'Master kategori kegiatan & aturan kombinasi tipe x lokasi stok'),
        (N'Saldo Awal Bulan',        N'cardstock-opening-balance', N'Pengelolaan saldo awal bulan per cabang/SKU/lokasi/UoM & Roll-Forward')
    ) AS m(name, slug, description)
    WHERE NOT EXISTS (
        SELECT 1 FROM dbo.module existing WHERE existing.app_id = @MasterAppId AND existing.slug = m.slug
    );
END

-- 4. Seed Permissions & hubungkan ke module_id
INSERT INTO dbo.permissions (name, guard_name, module_id, created_at, updated_at)
SELECT p.perm_name, N'web', m.id, @now2, @now2
FROM (VALUES
    (N'cardstock', N'scanner',                   N'cardstock.scanner.view'),
    (N'cardstock', N'scanner',                   N'cardstock.scanner.create'),
    (N'cardstock', N'scanner',                   N'cardstock.scanner.update'),
    (N'cardstock', N'scanner',                   N'cardstock.scanner.delete'),
    (N'cardstock', N'scanner',                   N'cardstock.scanner.submit'),
    (N'cardstock', N'dashboard',                 N'cardstock.dashboard.view'),
    (N'cardstock', N'dashboard',                 N'cardstock.dashboard.export'),
    (N'cardstock', N'scans',                     N'cardstock.scans.view'),
    (N'cardstock', N'scans',                     N'cardstock.scans.remind'),
    (N'cardstock', N'scans',                     N'cardstock.scans.update'),
    (N'cardstock', N'scans',                     N'cardstock.scans.validate'),
    (N'cardstock', N'scans',                     N'cardstock.scans.reject'),
    (N'cardstock', N'scans',                     N'cardstock.scans.force-submit'),
    (N'cardstock', N'scans',                     N'cardstock.scans.cancel'),
    (N'cardstock', N'mutations',                 N'cardstock.mutations.view'),
    (N'cardstock', N'scope',                     N'cardstock.scope.all'),

    (N'master',    N'cardstock-items',           N'master.cardstock-items.view'),
    (N'master',    N'cardstock-items',           N'master.cardstock-items.create'),
    (N'master',    N'cardstock-items',           N'master.cardstock-items.update'),
    (N'master',    N'cardstock-items',           N'master.cardstock-items.delete'),
    (N'master',    N'cardstock-items',           N'master.cardstock-items.import'),
    (N'master',    N'cardstock-categories',      N'master.cardstock-categories.view'),
    (N'master',    N'cardstock-categories',      N'master.cardstock-categories.create'),
    (N'master',    N'cardstock-categories',      N'master.cardstock-categories.update'),
    (N'master',    N'cardstock-categories',      N'master.cardstock-categories.delete'),
    (N'master',    N'cardstock-opening-balance', N'master.cardstock-opening-balance.view'),
    (N'master',    N'cardstock-opening-balance', N'master.cardstock-opening-balance.create'),
    (N'master',    N'cardstock-opening-balance', N'master.cardstock-opening-balance.update'),
    (N'master',    N'cardstock-opening-balance', N'master.cardstock-opening-balance.import'),
    (N'master',    N'cardstock-opening-balance', N'master.cardstock-opening-balance.roll-forward')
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
