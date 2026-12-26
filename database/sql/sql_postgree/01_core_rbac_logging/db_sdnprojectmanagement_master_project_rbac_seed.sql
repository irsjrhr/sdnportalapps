-- =============================================================================
-- PostgreSQL (pgsql) Seed: Module & Permission untuk RBAC Workspace Project di App Master
-- =============================================================================

DO $$
DECLARE
    v_master_app_id BIGINT;
    v_mod_prj_role  BIGINT;
    v_mod_prj_mod   BIGINT;
    v_mod_prj_perm  BIGINT;
    v_mod_prj_auth  BIGINT;
    v_super_admin   BIGINT;
BEGIN
    SELECT id INTO v_master_app_id FROM public.app WHERE slug = 'master' LIMIT 1;

    IF v_master_app_id IS NOT NULL THEN
        INSERT INTO public.module (app_id, name, slug, description, created_at, updated_at)
        SELECT src.app_id, src.name, src.slug, src.description, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP
        FROM (VALUES
            (v_master_app_id, 'project-role',                 'Project Role',        'Manajemen role proyek workspace dan permission per modul proyek'),
            (v_master_app_id, 'project-module',               'Project Module',      'Manajemen daftar modul pada lingkup Workspace Project'),
            (v_master_app_id, 'project-permission',           'Project Permission',  'Manajemen daftar izin aksi per modul Workspace Project'),
            (v_master_app_id, 'project-active-authorization', 'Project Auth Matrix', 'Matriks otorisasi aktif proyek per user, role, dan modul')
        ) AS src(app_id, slug, name, description)
        WHERE NOT EXISTS (
            SELECT 1 FROM public.module t WHERE t.app_id = src.app_id AND t.slug = src.slug
        );

        SELECT id INTO v_mod_prj_role FROM public.module WHERE app_id = v_master_app_id AND slug = 'project-role' LIMIT 1;
        SELECT id INTO v_mod_prj_mod  FROM public.module WHERE app_id = v_master_app_id AND slug = 'project-module' LIMIT 1;
        SELECT id INTO v_mod_prj_perm FROM public.module WHERE app_id = v_master_app_id AND slug = 'project-permission' LIMIT 1;
        SELECT id INTO v_mod_prj_auth FROM public.module WHERE app_id = v_master_app_id AND slug = 'project-active-authorization' LIMIT 1;

        INSERT INTO public.permissions (name, guard_name, module_id, created_at, updated_at)
        SELECT src.name, 'web', src.module_id, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP
        FROM (VALUES
            (v_mod_prj_role, 'master.project-role.view'),
            (v_mod_prj_role, 'master.project-role.create'),
            (v_mod_prj_role, 'master.project-role.update'),
            (v_mod_prj_role, 'master.project-role.delete'),
            (v_mod_prj_role, 'master.project-role.permission'),

            (v_mod_prj_mod,  'master.project-module.view'),
            (v_mod_prj_mod,  'master.project-module.create'),
            (v_mod_prj_mod,  'master.project-module.update'),
            (v_mod_prj_mod,  'master.project-module.delete'),

            (v_mod_prj_perm, 'master.project-permission.view'),
            (v_mod_prj_perm, 'master.project-permission.create'),
            (v_mod_prj_perm, 'master.project-permission.update'),
            (v_mod_prj_perm, 'master.project-permission.delete'),

            (v_mod_prj_auth, 'master.project-active-authorization.view')
        ) AS src(module_id, name)
        WHERE src.module_id IS NOT NULL
          AND NOT EXISTS (
              SELECT 1 FROM public.permissions t WHERE t.name = src.name
          );

        SELECT id INTO v_super_admin FROM public.roles WHERE LOWER(name) = 'super admin' LIMIT 1;
        IF v_super_admin IS NOT NULL THEN
            INSERT INTO public.role_has_permissions (permission_id, role_id)
            SELECT p.id, v_super_admin
            FROM public.permissions p
            WHERE p.name LIKE 'master.project-%'
              AND NOT EXISTS (
                  SELECT 1 FROM public.role_has_permissions rhp
                  WHERE rhp.permission_id = p.id AND rhp.role_id = v_super_admin
              );
        END IF;
    END IF;
END $$;
