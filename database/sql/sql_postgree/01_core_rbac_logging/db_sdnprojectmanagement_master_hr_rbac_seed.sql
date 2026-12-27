-- ============================================================================
-- PostgreSQL (pgsql) Seed — App Master HR Modules & Permissions
-- Database: db_sdnprojectmanagement
-- ============================================================================

DO $$
DECLARE
    v_now            TIMESTAMP(0) := CURRENT_TIMESTAMP;
    v_master_app_id  BIGINT;
    v_super_admin_id BIGINT;
BEGIN
    SELECT id INTO v_master_app_id FROM public.app WHERE slug = 'master' LIMIT 1;

    IF v_master_app_id IS NOT NULL THEN
        INSERT INTO public.module (app_id, name, slug, description, created_at, updated_at)
        SELECT v_master_app_id, m.name, m.slug, m.description, v_now, v_now
        FROM (VALUES
            ('Cabang',     'cabang',     'Master data cabang / lokasi kantor'),
            ('Departemen', 'departemen', 'Master data departemen / divisi'),
            ('Jabatan',    'jabatan',    'Master data jabatan struktural'),
            ('Karyawan',   'karyawan',   'Master data karyawan dan mapping users_karyawan')
        ) AS m(name, slug, description)
        WHERE NOT EXISTS (
            SELECT 1 FROM public.module existing WHERE existing.app_id = v_master_app_id AND existing.slug = m.slug
        );
    END IF;

    INSERT INTO public.permissions (name, guard_name, module_id, created_at, updated_at)
    SELECT p.perm_name, 'web', m.id, v_now, v_now
    FROM (VALUES
        ('master', 'cabang',     'master.cabang.view'),
        ('master', 'cabang',     'master.cabang.create'),
        ('master', 'cabang',     'master.cabang.update'),
        ('master', 'cabang',     'master.cabang.delete'),
        ('master', 'departemen', 'master.departemen.view'),
        ('master', 'departemen', 'master.departemen.create'),
        ('master', 'departemen', 'master.departemen.update'),
        ('master', 'departemen', 'master.departemen.delete'),
        ('master', 'jabatan',    'master.jabatan.view'),
        ('master', 'jabatan',    'master.jabatan.create'),
        ('master', 'jabatan',    'master.jabatan.update'),
        ('master', 'jabatan',    'master.jabatan.delete'),
        ('master', 'karyawan',   'master.karyawan.view'),
        ('master', 'karyawan',   'master.karyawan.create'),
        ('master', 'karyawan',   'master.karyawan.update'),
        ('master', 'karyawan',   'master.karyawan.delete')
    ) AS p(app_slug, mod_slug, perm_name)
    INNER JOIN public.app a ON a.slug = p.app_slug
    INNER JOIN public.module m ON m.app_id = a.id AND m.slug = p.mod_slug
    WHERE NOT EXISTS (
        SELECT 1 FROM public.permissions existing WHERE existing.name = p.perm_name AND existing.guard_name = 'web'
    );

    SELECT id INTO v_super_admin_id FROM public.roles WHERE LOWER(name) = 'super admin' AND guard_name = 'web' LIMIT 1;
    IF v_super_admin_id IS NOT NULL THEN
        INSERT INTO public.role_has_permissions (permission_id, role_id)
        SELECT p.id, v_super_admin_id
        FROM public.permissions p
        WHERE (
            p.name LIKE 'master.cabang.%'
            OR p.name LIKE 'master.departemen.%'
            OR p.name LIKE 'master.jabatan.%'
            OR p.name LIKE 'master.karyawan.%'
        )
          AND NOT EXISTS (
              SELECT 1 FROM public.role_has_permissions rhp
              WHERE rhp.permission_id = p.id AND rhp.role_id = v_super_admin_id
          );
    END IF;
END $$;
