-- ============================================================================
-- PostgreSQL (pgsql) Seed — App, Modules & Permissions: Cardstock
-- Database: db_sdnportalapps
-- ============================================================================

DO $$
DECLARE
    v_now            TIMESTAMP(0) := CURRENT_TIMESTAMP;
    v_cs_app_id      BIGINT;
    v_master_app_id  BIGINT;
    v_super_admin_id BIGINT;
BEGIN
    -- 1. Pastikan App 'cardstock' tersedia di public.app
    INSERT INTO public.app (name, slug, description, is_active, created_at, updated_at)
    SELECT 'Cardstock', 'cardstock', 'Operasional Cardstock, Terminal Scanner IN/OUT, dan Monitoring Stok Gudang', TRUE, v_now, v_now
    WHERE NOT EXISTS (SELECT 1 FROM public.app WHERE slug = 'cardstock');

    SELECT id INTO v_cs_app_id FROM public.app WHERE slug = 'cardstock' LIMIT 1;
    SELECT id INTO v_master_app_id FROM public.app WHERE slug = 'master' LIMIT 1;

    -- 2. Seed Modules di App 'cardstock'
    IF v_cs_app_id IS NOT NULL THEN
        INSERT INTO public.module (app_id, name, slug, description, created_at, updated_at)
        SELECT v_cs_app_id, m.name, m.slug, m.description, v_now, v_now
        FROM (VALUES
            ('Scanner (IN / OUT)',  'scanner',   'Terminal Scanner Barcode & Kamera IN/OUT'),
            ('Dashboard Inventory', 'dashboard', 'Ringkasan KPI & mutasi stok per SKU'),
            ('Manage Data Scan',    'scans',     'Manajemen data hasil scan gudang per cabang'),
            ('Log Mutasi Stok',     'mutations', 'Audit trail pergerakan stok gudang')
        ) AS m(name, slug, description)
        WHERE NOT EXISTS (
            SELECT 1 FROM public.module existing WHERE existing.app_id = v_cs_app_id AND existing.slug = m.slug
        );
    END IF;

    -- 3. Seed Modules Master Cardstock di App 'master'
    IF v_master_app_id IS NOT NULL THEN
        INSERT INTO public.module (app_id, name, slug, description, created_at, updated_at)
        SELECT v_master_app_id, m.name, m.slug, m.description, v_now, v_now
        FROM (VALUES
            ('Master Barang & Barcode', 'cardstock-items',      'Master katalog SKU barang, multi-barcode & UOM'),
            ('Kategori Barang',         'cardstock-categories', 'Master kategori barang gudang')
        ) AS m(name, slug, description)
        WHERE NOT EXISTS (
            SELECT 1 FROM public.module existing WHERE existing.app_id = v_master_app_id AND existing.slug = m.slug
        );
    END IF;

    -- 4. Seed Permissions & hubungkan ke module_id
    INSERT INTO public.permissions (name, guard_name, module_id, created_at, updated_at)
    SELECT p.perm_name, 'web', m.id, v_now, v_now
    FROM (VALUES
        ('cardstock', 'scanner',              'cardstock.scanner.view'),
        ('cardstock', 'scanner',              'cardstock.scanner.create'),
        ('cardstock', 'dashboard',            'cardstock.dashboard.view'),
        ('cardstock', 'scans',                'cardstock.scans.view'),
        ('cardstock', 'scans',                'cardstock.scans.update'),
        ('cardstock', 'scans',                'cardstock.scans.delete'),
        ('cardstock', 'scans',                'cardstock.scans.restore'),
        ('cardstock', 'mutations',            'cardstock.mutations.view'),

        ('master',    'cardstock-items',      'master.cardstock-items.view'),
        ('master',    'cardstock-items',      'master.cardstock-items.create'),
        ('master',    'cardstock-items',      'master.cardstock-items.update'),
        ('master',    'cardstock-items',      'master.cardstock-items.delete'),
        ('master',    'cardstock-items',      'master.cardstock-items.restore'),
        ('master',    'cardstock-categories', 'master.cardstock-categories.view'),
        ('master',    'cardstock-categories', 'master.cardstock-categories.create'),
        ('master',    'cardstock-categories', 'master.cardstock-categories.update'),
        ('master',    'cardstock-categories', 'master.cardstock-categories.delete'),
        ('master',    'cardstock-categories', 'master.cardstock-categories.restore')
    ) AS p(app_slug, mod_slug, perm_name)
    INNER JOIN public.app a ON a.slug = p.app_slug
    INNER JOIN public.module m ON m.app_id = a.id AND m.slug = p.mod_slug
    WHERE NOT EXISTS (
        SELECT 1 FROM public.permissions existing WHERE existing.name = p.perm_name AND existing.guard_name = 'web'
    );

    -- 5. Assign seluruh permissions Cardstock ke role 'super admin'
    SELECT id INTO v_super_admin_id FROM public.roles WHERE LOWER(name) = 'super admin' AND guard_name = 'web' LIMIT 1;
    IF v_super_admin_id IS NOT NULL THEN
        INSERT INTO public.role_has_permissions (permission_id, role_id)
        SELECT p.id, v_super_admin_id
        FROM public.permissions p
        WHERE (p.name LIKE 'cardstock.%' OR p.name LIKE 'master.cardstock-%')
          AND NOT EXISTS (
              SELECT 1 FROM public.role_has_permissions rhp
              WHERE rhp.permission_id = p.id AND rhp.role_id = v_super_admin_id
          );
    END IF;
END $$;
