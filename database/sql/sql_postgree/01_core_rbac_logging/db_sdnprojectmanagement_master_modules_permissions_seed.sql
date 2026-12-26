-- ============================================================================
-- PostgreSQL (pgsql) Seed — App Master, Modules & Permissions
-- Database: db_sdnprojectmanagement
-- Format  : <app.slug>.<module.slug>.<fiture>
-- Sumber  : Seluruh fitur pada routes/web.php grup /master/*
-- Aman dijalankan ulang (idempotent).
-- ============================================================================

DO $$
DECLARE
    v_now TIMESTAMP(0) := CURRENT_TIMESTAMP;
    v_masterAppId BIGINT;
    v_superAdminRoleId BIGINT;
BEGIN

-- 1. Pastikan App 'Master' (slug: master) tersedia di public.app
INSERT INTO public.app (name, slug, description, is_active, created_at, updated_at)
SELECT 'Master', 'master', 'Aplikasi manajemen master data RBAC (Dashboard, Role, Permission, Module, App, Users, dan Active Auth Matrix)', TRUE, v_now, v_now
WHERE NOT EXISTS (
    SELECT 1 FROM public.app WHERE LOWER(slug) = 'master'
);
v_masterAppId := (
    SELECT id FROM public.app WHERE LOWER(slug) = 'master'
);
-- 2. Insert seluruh Module fitur Master di bawah App Master
INSERT INTO public.module (app_id, name, slug, description, created_at, updated_at)
SELECT v_masterAppId, m.name, m.slug, m.description, v_now, v_now
FROM (VALUES
    ('Dashboard Master',            'dashboard',            'Dashboard ringkasan statistik App, Module, Permission, Role, dan Users'),
    ('Role Management',             'role',                 'Manajemen role global dan matriks hak akses role'),
    ('Permission Management',       'permission',           'Manajemen daftar permission aplikasi'),
    ('Module Management',           'module',               'Manajemen module per aplikasi pada hierarki RBAC'),
    ('App Management',              'app',                  'Manajemen daftar aplikasi pada hierarki RBAC'),
    ('Users List',                  'users',                'Manajemen pengguna dan penetapan role tunggal'),
    ('Active Authorization Matrix', 'active-authorization', 'Matriks App, Role, dan Permission aktif berdasarkan user')
) AS m(name, slug, description)
WHERE v_masterAppId IS NOT NULL
  AND NOT EXISTS (
      SELECT 1 FROM public.module existing
      WHERE existing.app_id = v_masterAppId
        AND LOWER(existing.slug) = LOWER(m.slug)
  );

-- 3. Insert seluruh Permission (format: master.<module.slug>.<fiture>) + relasi module_id
INSERT INTO public.permissions (name, guard_name, module_id, created_at, updated_at)
SELECT
    'master.' || p.module_slug || '.' || p.fiture, 'web', m.id, v_now, v_now
FROM (VALUES
    -- Dashboard Master
    ('dashboard',            'view'),

    -- Role Management
    ('role',                 'view'),
    ('role',                 'create'),
    ('role',                 'update'),
    ('role',                 'delete'),
    ('role',                 'permission'),

    -- Permission Management
    ('permission',           'view'),
    ('permission',           'create'),
    ('permission',           'update'),
    ('permission',           'delete'),

    -- Module Management
    ('module',               'view'),
    ('module',               'create'),
    ('module',               'update'),
    ('module',               'delete'),

    -- App Management
    ('app',                  'view'),
    ('app',                  'create'),
    ('app',                  'update'),
    ('app',                  'delete'),

    -- Users List
    ('users',                'view'),
    ('users',                'create'),
    ('users',                'update'),
    ('users',                'delete'),

    -- Active Authorization Matrix
    ('active-authorization', 'view')
) AS p(module_slug, fiture)
INNER JOIN public.module m
    ON m.app_id = v_masterAppId
   AND LOWER(m.slug) = LOWER(p.module_slug)
WHERE NOT EXISTS (
    SELECT 1 FROM public.permissions existing
    WHERE existing.name = 'master.' || p.module_slug || '.' || p.fiture
      AND existing.guard_name = 'web'
);

-- 4. Pastikan seluruh permission Master terhubung ke module_id yang sesuai jika sudah ada sebelumnya
UPDATE public.permissions existing
SET module_id = m.id,
    updated_at = v_now
FROM public.module m
WHERE m.app_id = v_masterAppId
  AND existing.name LIKE 'master.' || m.slug || '.%'
  AND (existing.module_id IS NULL OR existing.module_id <> m.id);

-- 5. Sinkronkan seluruh permission Master ke role 'super admin'
v_superAdminRoleId := (
    SELECT id FROM public.roles WHERE LOWER(name) = 'super admin' AND guard_name = 'web'
);
IF v_superAdminRoleId IS NOT NULL THEN
    INSERT INTO public.role_has_permissions (permission_id, role_id)
    SELECT p.id, v_superAdminRoleId
    FROM public.permissions p
    INNER JOIN public.module m ON m.id = p.module_id
    WHERE m.app_id = v_masterAppId
      AND NOT EXISTS (
          SELECT 1 FROM public.role_has_permissions rhp
          WHERE rhp.permission_id = p.id
            AND rhp.role_id = v_superAdminRoleId
      );
END IF;
END $$;
