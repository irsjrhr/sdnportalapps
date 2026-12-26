-- ============================================================================
-- PostgreSQL (pgsql) Seed — App Workspace, Modules & Permissions
-- Database: db_sdnprojectmanagement
-- Format  : <app.slug>.<module.slug>.<fiture>
-- Sumber  : Seluruh fitur pada routes/web.php grup /workspace/*
-- Aman dijalankan ulang (idempotent).
-- ============================================================================

DO $$
DECLARE
    v_now TIMESTAMP(0) := CURRENT_TIMESTAMP;
    v_workspaceAppId BIGINT;
BEGIN

-- 1. Pastikan App 'Workspace' (slug: workspace) tersedia di public.app
INSERT INTO public.app (
    name,
    slug,
    description,
    is_active,
    created_at,
    updated_at
)
SELECT 'Workspace', 'workspace', 'Aplikasi manajemen proyek, kanban, timeline, SLA, board, dan dokumentasi', TRUE, v_now, v_now
WHERE  NOT EXISTS (SELECT 1
                   FROM   public.app
                   WHERE  LOWER(slug) = 'workspace');
v_workspaceAppId := (SELECT id
                                     FROM   public.app
                                     WHERE  LOWER(slug) = 'workspace');
-- 2. Insert seluruh Module fitur Workspace di bawah App Workspace
INSERT INTO public.module (
    app_id,
    name,
    slug,
    description,
    created_at,
    updated_at
)
SELECT v_workspaceAppId, m.name, m.slug, m.description, v_now, v_now
FROM   (VALUES ('Dashboard', 'dashboard', 'Dashboard ringkasan proyek dan progres workspace'), ('Kanban Project', 'kanban-project', 'Manajemen daftar dan papan Kanban proyek'), ('Kanban Task', 'kanban-task', 'Manajemen tugas Kanban per proyek'), ('Calendar & Timeline', 'calendar-timeline', 'Kalender jadwal dan linimasa proyek'), ('Teams', 'teams', 'Manajemen anggota tim workspace'), ('SLA', 'sla', 'Pemantauan dan konfigurasi Service Level Agreement'), ('Board', 'board', 'Papan kerja dan kolaborasi visual proyek'), ('Messages', 'messages', 'Pesan dan diskusi tim pada workspace'), ('Category Status', 'category-status', 'Manajemen kategori dan status tugas proyek'), ('Setting', 'setting', 'Pengaturan khusus workspace'), ('Documentation', 'documentation', 'Dokumentasi proyek (BRD, FSD, PRD, ERD, Blueprints, Tracking Version)')) AS m(name, slug, description)
WHERE  v_workspaceAppId IS NOT NULL
       AND NOT EXISTS (SELECT 1
                       FROM   public.module AS existing
                       WHERE  existing.app_id = v_workspaceAppId
                              AND LOWER(existing.slug) = LOWER(m.slug));

-- 3. Insert seluruh Permission (format: workspace.<module.slug>.<fiture>) + relasi module_id
INSERT INTO public.permissions (
    name,
    guard_name,
    module_id,
    created_at,
    updated_at
)
SELECT 'workspace.' || p.module_slug || '.' || p.fiture, 'web', m.id, v_now, v_now
FROM   (VALUES -- Dashboard
       ('dashboard', 'view'), -- Kanban Project
       ('kanban-project', 'view'), ('kanban-project', 'create'), ('kanban-project', 'update'), ('kanban-project', 'delete'), ('kanban-project', 'kanban-board.view'), ('kanban-project', 'board-list.view'), ('kanban-project', 'dashboard.view'), ('kanban-project', 'calendar-timeline.view'), ('kanban-project', 'role-permission.view'), ('kanban-project', 'role-permission.manage'), -- Kanban Task
       ('kanban-task', 'view'), ('kanban-task', 'create'), ('kanban-task', 'update'), ('kanban-task', 'delete'), -- Calendar & Timeline
       ('calendar-timeline', 'view'), ('calendar-timeline', 'manage'), -- Teams
       ('teams', 'view'), ('teams', 'manage'), -- SLA
       ('sla', 'view'), ('sla', 'manage'), -- Board
       ('board', 'view'), ('board', 'manage'), -- Messages
       ('messages', 'view'), ('messages', 'send'), -- Category Status
       ('category-status', 'view'), ('category-status', 'manage'), -- Setting
       ('setting', 'view'), ('setting', 'manage'), -- Documentation (BRD, FSD, PRD, ERD, Blueprints, Tracking Version)
       ('documentation', 'brd.view'), ('documentation', 'brd.manage'), ('documentation', 'fsd.view'), ('documentation', 'fsd.manage'), ('documentation', 'prd.view'), ('documentation', 'prd.manage'), ('documentation', 'erd.view'), ('documentation', 'erd.manage'), ('documentation', 'blueprints.view'), ('documentation', 'blueprints.manage'), ('documentation', 'tracking-version.view'), ('documentation', 'tracking-version.manage'), ('documentation', 'templates.view'), ('documentation', 'templates.manage'), ('documentation', 'comments.view'), ('documentation', 'comments.create'), ('documentation', 'comments.manage')) AS p(module_slug, fiture)
       INNER JOIN
       public.module AS m
       ON m.app_id = v_workspaceAppId
          AND LOWER(m.slug) = LOWER(p.module_slug)
WHERE  NOT EXISTS (SELECT 1
                   FROM   public.permissions AS existing
                   WHERE  LOWER(existing.name) = LOWER('workspace.' || p.module_slug || '.' || p.fiture)
                          AND existing.guard_name = 'web');

-- 4. Grant seluruh permission Workspace ke role 'super admin'
INSERT INTO public.role_has_permissions (
    permission_id,
    role_id
)
SELECT p.id, r.id
FROM   public.permissions AS p
       INNER JOIN
       public.module AS m
       ON p.module_id = m.id
       CROSS JOIN public.roles AS r
WHERE  m.app_id = v_workspaceAppId
       AND LOWER(r.name) = 'super admin'
       AND NOT EXISTS (SELECT 1
                       FROM   public.role_has_permissions AS rhp
                       WHERE  rhp.permission_id = p.id
                              AND rhp.role_id = r.id);
END $$;
