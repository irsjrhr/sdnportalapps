-- ============================================================================
-- PostgreSQL (pgsql) Seed — Default Roles & Permissions (db_sdnprojectmanagement)
-- Project: SDN Project Management
-- Aman dijalankan ulang (menggunakan IF NOT EXISTS).
-- ============================================================================

DO $$
DECLARE
    v_now TIMESTAMP(0) := CURRENT_TIMESTAMP;
BEGIN

-- 1. Insert Default Roles
INSERT INTO public.roles (name, guard_name, created_at, updated_at)
SELECT r.name, 'web', v_now, v_now
FROM (VALUES
    ('super admin'),
    ('Project Manager'),
    ('Developer'),
    ('DevOps')
) AS r(name)
WHERE NOT EXISTS (
    SELECT 1 FROM public.roles existing WHERE existing.name = r.name AND existing.guard_name = 'web'
);
END $$;

DO $$
DECLARE
    v_now2 TIMESTAMP(0) := CURRENT_TIMESTAMP;
BEGIN

INSERT INTO public.permissions (name, guard_name, created_at, updated_at)
SELECT p.name, 'web', v_now2, v_now2
FROM (VALUES
    ('dashboard.dashboard.view'),
    ('dashboard.kanban-project.view'),
    ('dashboard.kanban-project.manage'),
    ('dashboard.kanban-task.view'),
    ('dashboard.kanban-task.manage'),
    ('dashboard.calendar-timeline.view'),
    ('dashboard.teams.view'),
    ('dashboard.sla.view'),
    ('dashboard.board.view'),
    ('dashboard.messages.view'),
    ('dashboard.category-status.view'),
    ('dashboard.setting.manage'),
    ('dashboard.documentation.view'),
    ('dashboard.documentation.manage'),
    ('monitoring.dashboard.view'),
    ('monitoring.servers.view'),
    ('monitoring.traffic.view'),
    ('monitoring.database.view'),
    ('monitoring.domains.view'),
    ('master.dashboard.view'),
    ('master.role.manage'),
    ('master.permission.manage'),
    ('master.users.manage'),
    ('setting.general.manage'),
    ('setting.account.manage'),
    ('setting.kanban.manage'),
    ('setting.notifications.manage'),
    ('setting.integrations.manage'),
    ('setting.security.manage')
) AS p(name)
WHERE NOT EXISTS (
    SELECT 1 FROM public.permissions existing WHERE existing.name = p.name AND existing.guard_name = 'web'
);
END $$;

INSERT INTO public.role_has_permissions (permission_id, role_id)
SELECT p.id, r.id
FROM public.permissions p
CROSS JOIN public.roles r
WHERE r.name = 'super admin'
  AND NOT EXISTS (
      SELECT 1 FROM public.role_has_permissions rhp
      WHERE rhp.permission_id = p.id AND rhp.role_id = r.id
  );
