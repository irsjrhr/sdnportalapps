-- ============================================================================
-- PostgreSQL (pgsql) Seed & Mapping — public.module -> public.permissions
-- Database: db_sdnprojectmanagement
-- ============================================================================

INSERT INTO public.module (name, slug, description, created_at, updated_at)
SELECT m.name, m.slug, m.description, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP
FROM (VALUES
    ('Workspace',  'workspace',  'Modul manajemen proyek, kanban, timeline, SLA, board, dan dokumentasi'),
    ('Monitoring', 'monitoring', 'Modul pemantauan server, traffic, database, dan domain/SSL'),
    ('Master',     'master',     'Modul administrasi master users, roles, dan permissions'),
    ('Setting',    'setting',    'Modul pengaturan umum, akun, notifikasi, integrasi, dan keamanan')
) AS m(name, slug, description)
WHERE NOT EXISTS (
    SELECT 1 FROM public.module existing WHERE existing.slug = m.slug
);

UPDATE public.permissions p
SET module_id = pm.id
FROM public.module pm
WHERE p.name LIKE pm.slug || '.%'
  AND p.module_id IS NULL;
