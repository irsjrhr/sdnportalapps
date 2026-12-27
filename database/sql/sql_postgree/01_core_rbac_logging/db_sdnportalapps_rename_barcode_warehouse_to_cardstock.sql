-- ============================================================================
-- PostgreSQL (pgsql) Script — Rename App & RBAC: Barcode Warehouse -> Cardstock
-- Database: db_sdnportalapps
-- ============================================================================

DO $$
DECLARE
    v_now            TIMESTAMP(0) := CURRENT_TIMESTAMP;
    v_master_app_id  BIGINT;
    v_super_admin_id BIGINT;
BEGIN
    -- 1. Rename App 'barcode-warehouse' -> 'cardstock' (jika belum ada 'cardstock')
    IF EXISTS (SELECT 1 FROM public.app WHERE slug = 'barcode-warehouse')
       AND NOT EXISTS (SELECT 1 FROM public.app WHERE slug = 'cardstock') THEN
        UPDATE public.app
        SET name        = 'Cardstock',
            slug        = 'cardstock',
            description = 'Operasional Cardstock, Terminal Scanner IN/OUT, dan Monitoring Stok Gudang',
            updated_at  = v_now
        WHERE slug = 'barcode-warehouse';
    END IF;

    -- 2. Rename Modules di bawah App 'master': barcode-* -> cardstock-*
    SELECT id INTO v_master_app_id FROM public.app WHERE slug = 'master' LIMIT 1;

    IF v_master_app_id IS NOT NULL THEN
        IF EXISTS (SELECT 1 FROM public.module WHERE app_id = v_master_app_id AND slug = 'barcode-items')
           AND NOT EXISTS (SELECT 1 FROM public.module WHERE app_id = v_master_app_id AND slug = 'cardstock-items') THEN
            UPDATE public.module
            SET slug       = 'cardstock-items',
                updated_at = v_now
            WHERE app_id = v_master_app_id AND slug = 'barcode-items';
        END IF;

        IF EXISTS (SELECT 1 FROM public.module WHERE app_id = v_master_app_id AND slug = 'barcode-categories')
           AND NOT EXISTS (SELECT 1 FROM public.module WHERE app_id = v_master_app_id AND slug = 'cardstock-categories') THEN
            UPDATE public.module
            SET slug       = 'cardstock-categories',
                updated_at = v_now
            WHERE app_id = v_master_app_id AND slug = 'barcode-categories';
        END IF;

        IF EXISTS (SELECT 1 FROM public.module WHERE app_id = v_master_app_id AND slug = 'barcode-users')
           AND NOT EXISTS (SELECT 1 FROM public.module WHERE app_id = v_master_app_id AND slug = 'cardstock-users') THEN
            UPDATE public.module
            SET slug       = 'cardstock-users',
                updated_at = v_now
            WHERE app_id = v_master_app_id AND slug = 'barcode-users';
        END IF;
    END IF;

    -- 3. Rename Permissions: barcode-warehouse.* -> cardstock.* & master.barcode-* -> master.cardstock-*
    UPDATE public.permissions p
    SET name       = REGEXP_REPLACE(p.name, '^barcode-warehouse\.', 'cardstock.'),
        updated_at = v_now
    WHERE p.name LIKE 'barcode-warehouse.%'
      AND NOT EXISTS (
          SELECT 1 FROM public.permissions existing
          WHERE existing.name = REGEXP_REPLACE(p.name, '^barcode-warehouse\.', 'cardstock.')
            AND existing.guard_name = p.guard_name
      );

    UPDATE public.permissions p
    SET name       = REGEXP_REPLACE(p.name, '^master\.barcode-', 'master.cardstock-'),
        updated_at = v_now
    WHERE p.name LIKE 'master.barcode-%'
      AND NOT EXISTS (
          SELECT 1 FROM public.permissions existing
          WHERE existing.name = REGEXP_REPLACE(p.name, '^master\.barcode-', 'master.cardstock-')
            AND existing.guard_name = p.guard_name
      );

    -- 4. Pastikan seluruh permission Cardstock tetap ter-assign ke role 'super admin'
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
