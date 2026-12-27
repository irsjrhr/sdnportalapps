-- ============================================================================
-- PostgreSQL (pgsql) Seed — App, Modules & Permissions: Setting
-- Database: db_sdnprojectmanagement
-- ============================================================================

DO $$
DECLARE
    v_now            TIMESTAMP(0) := CURRENT_TIMESTAMP;
    v_setting_app_id BIGINT;
    v_super_admin_id BIGINT;
BEGIN
    -- 1. Pastikan App 'setting' tersedia di public.app
    INSERT INTO public.app (name, slug, description, is_active, created_at, updated_at)
    SELECT 'Setting', 'setting', 'Pengaturan akun pribadi dan UI View Templating aplikasi', TRUE, v_now, v_now
    WHERE NOT EXISTS (SELECT 1 FROM public.app WHERE slug = 'setting');

    SELECT id INTO v_setting_app_id FROM public.app WHERE slug = 'setting' LIMIT 1;

    -- 2. Seed Modules di App 'setting'
    IF v_setting_app_id IS NOT NULL THEN
        INSERT INTO public.module (app_id, name, slug, description, created_at, updated_at)
        SELECT v_setting_app_id, m.name, m.slug, m.description, v_now, v_now
        FROM (VALUES
            ('Account Information', 'account',          'Pengaturan profil dan informasi akun pengguna'),
            ('Account Security',    'account-security', 'Pengaturan kata sandi dan keamanan akun pribadi'),
            ('UI View Templating',  'ui-templating',    'Pengaturan tema warna Secondary Sidebar per App')
        ) AS m(name, slug, description)
        WHERE NOT EXISTS (
            SELECT 1 FROM public.module existing WHERE existing.app_id = v_setting_app_id AND existing.slug = m.slug
        );
    END IF;

    -- 3. Seed Permissions & hubungkan ke module_id
    INSERT INTO public.permissions (name, guard_name, module_id, created_at, updated_at)
    SELECT p.perm_name, 'web', m.id, v_now, v_now
    FROM (VALUES
        ('setting', 'account',          'setting.account.view'),
        ('setting', 'account',          'setting.account.update'),
        ('setting', 'account-security', 'setting.account-security.view'),
        ('setting', 'account-security', 'setting.account-security.update'),
        ('setting', 'ui-templating',    'setting.ui-templating.view'),
        ('setting', 'ui-templating',    'setting.ui-templating.update')
    ) AS p(app_slug, mod_slug, perm_name)
    INNER JOIN public.app a ON a.slug = p.app_slug
    INNER JOIN public.module m ON m.app_id = a.id AND m.slug = p.mod_slug
    WHERE NOT EXISTS (
        SELECT 1 FROM public.permissions existing WHERE existing.name = p.perm_name AND existing.guard_name = 'web'
    );

    -- 4. Assign seluruh permissions Setting ke role 'super admin'
    SELECT id INTO v_super_admin_id FROM public.roles WHERE LOWER(name) = 'super admin' AND guard_name = 'web' LIMIT 1;
    IF v_super_admin_id IS NOT NULL THEN
        INSERT INTO public.role_has_permissions (permission_id, role_id)
        SELECT p.id, v_super_admin_id
        FROM public.permissions p
        WHERE p.name IN (
            'setting.account.view',
            'setting.account.update',
            'setting.account-security.view',
            'setting.account-security.update',
            'setting.ui-templating.view',
            'setting.ui-templating.update'
        )
          AND NOT EXISTS (
              SELECT 1 FROM public.role_has_permissions rhp
              WHERE rhp.permission_id = p.id AND rhp.role_id = v_super_admin_id
          );
    END IF;
END $$;
