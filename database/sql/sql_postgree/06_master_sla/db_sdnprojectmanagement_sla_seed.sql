-- =============================================================================
-- PostgreSQL (pgsql) Seed & Backfill: Master SLA Tiers, Policy/Task Backfill, & RBAC Master SLA
-- =============================================================================

-- 1. Seed 4 Master SLA Tiers Standar (Independen / Global)
INSERT INTO public.workspace_sla_tiers (
    code, name, color_hex, badge_class, default_target_hours, default_at_risk_hours,
    default_compliance_pct, sort_order, is_active, created_at, updated_at
)
SELECT src.code, src.name, src.color_hex, src.badge_class, src.default_target_hours,
       src.default_at_risk_hours, src.default_compliance_pct, src.sort_order,
       TRUE, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP
FROM (VALUES
    ('URGENT', 'Urgent', '#dc2626', 'bg-danger-subtle text-danger border border-danger-subtle',       24,  6,  98.00, 1),
    ('HIGH',   'High',   '#ea580c', 'bg-warning-subtle text-warning border border-warning-subtle',    72,  16, 95.00, 2),
    ('MEDIUM', 'Medium', '#2563eb', 'bg-info-subtle text-info border border-info-subtle',             168, 24, 90.00, 3),
    ('NORMAL', 'Normal', '#64748b', 'bg-secondary-subtle text-secondary border border-secondary-subtle', 336, 48, 85.00, 4)
) AS src(code, name, color_hex, badge_class, default_target_hours, default_at_risk_hours, default_compliance_pct, sort_order)
WHERE NOT EXISTS (
    SELECT 1 FROM public.workspace_sla_tiers target
    WHERE target.code = src.code AND target.deleted_at IS NULL
);

-- 2. Backfill sla_tier_id pada public.workspace_project_sla_tier
UPDATE public.workspace_project_sla_tier p
SET sla_tier_id = t.id
FROM public.workspace_sla_tiers t
WHERE LOWER(TRIM(p.priority)) = LOWER(t.name)
  AND t.deleted_at IS NULL
  AND p.sla_tier_id IS NULL;

DO $$
DECLARE
    v_normal_tier_id BIGINT;
BEGIN
    SELECT id INTO v_normal_tier_id
    FROM public.workspace_sla_tiers
    WHERE code = 'NORMAL' AND deleted_at IS NULL
    LIMIT 1;

    IF v_normal_tier_id IS NOT NULL THEN
        UPDATE public.workspace_project_sla_tier
        SET sla_tier_id = v_normal_tier_id
        WHERE sla_tier_id IS NULL;
    END IF;
END $$;

CREATE UNIQUE INDEX IF NOT EXISTS uq_workspace_sla_proj_tier_active
    ON public.workspace_project_sla_tier (project_id, sla_tier_id)
    WHERE deleted_at IS NULL AND sla_tier_id IS NOT NULL;

-- 3. Backfill sla_tier_id pada public.workspace_project_tasks
UPDATE public.workspace_project_tasks wt
SET sla_tier_id = t.id
FROM public.workspace_sla_tiers t
WHERE LOWER(TRIM(wt.priority)) = LOWER(t.name)
  AND t.deleted_at IS NULL
  AND wt.sla_tier_id IS NULL;

-- 4. Seed RBAC Module & Permissions untuk Master SLA Tier
DO $$
DECLARE
    v_master_app_id BIGINT;
    v_mod_sla_tier  BIGINT;
    v_super_admin   BIGINT;
BEGIN
    SELECT id INTO v_master_app_id FROM public.app WHERE slug = 'master' LIMIT 1;

    IF v_master_app_id IS NOT NULL THEN
        INSERT INTO public.module (app_id, name, slug, description, created_at, updated_at)
        SELECT src.app_id, src.name, src.slug, src.description, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP
        FROM (VALUES
            (v_master_app_id, 'sla-tier', 'Master SLA Tier', 'Manajemen tingkat prioritas dan standar SLA global')
        ) AS src(app_id, slug, name, description)
        WHERE NOT EXISTS (
            SELECT 1 FROM public.module t WHERE t.app_id = src.app_id AND t.slug = src.slug
        );

        SELECT id INTO v_mod_sla_tier FROM public.module WHERE app_id = v_master_app_id AND slug = 'sla-tier' LIMIT 1;

        IF v_mod_sla_tier IS NOT NULL THEN
            INSERT INTO public.permissions (name, guard_name, module_id, created_at, updated_at)
            SELECT src.name, 'web', src.module_id, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP
            FROM (VALUES
                (v_mod_sla_tier, 'master.sla-tier.view'),
                (v_mod_sla_tier, 'master.sla-tier.create'),
                (v_mod_sla_tier, 'master.sla-tier.update'),
                (v_mod_sla_tier, 'master.sla-tier.delete'),
                (v_mod_sla_tier, 'master.sla-tier.restore')
            ) AS src(module_id, name)
            WHERE NOT EXISTS (
                SELECT 1 FROM public.permissions t WHERE t.name = src.name
            );
        END IF;

        SELECT id INTO v_super_admin FROM public.roles WHERE LOWER(name) = 'super admin' LIMIT 1;
        IF v_super_admin IS NOT NULL THEN
            INSERT INTO public.role_has_permissions (permission_id, role_id)
            SELECT p.id, v_super_admin
            FROM public.permissions p
            WHERE p.name LIKE 'master.sla-tier.%'
              AND NOT EXISTS (
                  SELECT 1 FROM public.role_has_permissions rhp
                  WHERE rhp.permission_id = p.id AND rhp.role_id = v_super_admin
              );
        END IF;
    END IF;
END $$;
