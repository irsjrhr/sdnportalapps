-- ============================================================================
-- PostgreSQL (pgsql) Seed — App, Modules & Permissions: Barcode Warehouse
-- Database: db_sdnprojectmanagement
-- ============================================================================

DO $$
DECLARE
    v_now            TIMESTAMP(0) := CURRENT_TIMESTAMP;
    v_bw_app_id      BIGINT;
    v_master_app_id  BIGINT;
    v_super_admin_id BIGINT;
BEGIN
    -- 1. Pastikan App 'barcode-warehouse' tersedia di public.app
    INSERT INTO public.app (name, slug, description, is_active, created_at, updated_at)
    SELECT 'Barcode Warehouse', 'barcode-warehouse', 'Operasional WMS, Terminal Scanner IN/OUT, dan Monitoring Stok Gudang', TRUE, v_now, v_now
    WHERE NOT EXISTS (SELECT 1 FROM public.app WHERE slug = 'barcode-warehouse');

    SELECT id INTO v_bw_app_id FROM public.app WHERE slug = 'barcode-warehouse' LIMIT 1;
    SELECT id INTO v_master_app_id FROM public.app WHERE slug = 'master' LIMIT 1;

    -- 2. Seed Modules di App 'barcode-warehouse'
    IF v_bw_app_id IS NOT NULL THEN
        INSERT INTO public.module (app_id, name, slug, description, created_at, updated_at)
        SELECT v_bw_app_id, m.name, m.slug, m.description, v_now, v_now
        FROM (VALUES
            ('Scanner (IN / OUT)',  'scanner',   'Terminal Scanner Barcode & Kamera IN/OUT'),
            ('Dashboard Inventory', 'dashboard', 'Ringkasan KPI & mutasi stok per SKU'),
            ('Manage Data Scan',    'scans',     'Manajemen data hasil scan gudang per cabang'),
            ('Log Mutasi Stok',     'mutations', 'Audit trail pergerakan stok gudang')
        ) AS m(name, slug, description)
        WHERE NOT EXISTS (
            SELECT 1 FROM public.module existing WHERE existing.app_id = v_bw_app_id AND existing.slug = m.slug
        );
    END IF;

    -- 3. Seed Modules Master Barcode Warehouse di App 'master'
    IF v_master_app_id IS NOT NULL THEN
        INSERT INTO public.module (app_id, name, slug, description, created_at, updated_at)
        SELECT v_master_app_id, m.name, m.slug, m.description, v_now, v_now
        FROM (VALUES
            ('Master Barang & Barcode', 'barcode-items',      'Master katalog SKU barang, multi-barcode & UOM'),
            ('Kategori Barang',         'barcode-categories', 'Master kategori barang gudang'),
            ('Users & Role Access',     'barcode-users',      'Manajemen user & role operator Barcode Warehouse')
        ) AS m(name, slug, description)
        WHERE NOT EXISTS (
            SELECT 1 FROM public.module existing WHERE existing.app_id = v_master_app_id AND existing.slug = m.slug
        );
    END IF;

    -- 4. Seed Permissions & hubungkan ke module_id
    INSERT INTO public.permissions (name, guard_name, module_id, created_at, updated_at)
    SELECT p.perm_name, 'web', m.id, v_now, v_now
    FROM (VALUES
        ('barcode-warehouse', 'scanner',            'barcode-warehouse.scanner.view'),
        ('barcode-warehouse', 'scanner',            'barcode-warehouse.scanner.create'),
        ('barcode-warehouse', 'dashboard',          'barcode-warehouse.dashboard.view'),
        ('barcode-warehouse', 'scans',              'barcode-warehouse.scans.view'),
        ('barcode-warehouse', 'scans',              'barcode-warehouse.scans.update'),
        ('barcode-warehouse', 'scans',              'barcode-warehouse.scans.delete'),
        ('barcode-warehouse', 'scans',              'barcode-warehouse.scans.restore'),
        ('barcode-warehouse', 'mutations',          'barcode-warehouse.mutations.view'),

        ('master',            'barcode-items',      'master.barcode-items.view'),
        ('master',            'barcode-items',      'master.barcode-items.create'),
        ('master',            'barcode-items',      'master.barcode-items.update'),
        ('master',            'barcode-items',      'master.barcode-items.delete'),
        ('master',            'barcode-items',      'master.barcode-items.restore'),
        ('master',            'barcode-categories', 'master.barcode-categories.view'),
        ('master',            'barcode-categories', 'master.barcode-categories.create'),
        ('master',            'barcode-categories', 'master.barcode-categories.update'),
        ('master',            'barcode-categories', 'master.barcode-categories.delete'),
        ('master',            'barcode-categories', 'master.barcode-categories.restore'),
        ('master',            'barcode-users',      'master.barcode-users.view'),
        ('master',            'barcode-users',      'master.barcode-users.create'),
        ('master',            'barcode-users',      'master.barcode-users.update'),
        ('master',            'barcode-users',      'master.barcode-users.delete'),
        ('master',            'barcode-users',      'master.barcode-users.restore')
    ) AS p(app_slug, mod_slug, perm_name)
    INNER JOIN public.app a ON a.slug = p.app_slug
    INNER JOIN public.module m ON m.app_id = a.id AND m.slug = p.mod_slug
    WHERE NOT EXISTS (
        SELECT 1 FROM public.permissions existing WHERE existing.name = p.perm_name AND existing.guard_name = 'web'
    );

    -- 5. Assign seluruh permissions Barcode Warehouse ke role 'super admin'
    SELECT id INTO v_super_admin_id FROM public.roles WHERE LOWER(name) = 'super admin' AND guard_name = 'web' LIMIT 1;
    IF v_super_admin_id IS NOT NULL THEN
        INSERT INTO public.role_has_permissions (permission_id, role_id)
        SELECT p.id, v_super_admin_id
        FROM public.permissions p
        WHERE (p.name LIKE 'barcode-warehouse.%' OR p.name LIKE 'master.barcode-%')
          AND NOT EXISTS (
              SELECT 1 FROM public.role_has_permissions rhp
              WHERE rhp.permission_id = p.id AND rhp.role_id = v_super_admin_id
          );
    END IF;
END $$;
