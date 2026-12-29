-- =============================================================================
-- PostgreSQL (pgsql) DDL: Rename workspace_role_has_permission -> workspace_project_role_has_permission
-- =============================================================================

DO $$
BEGIN
    IF to_regclass('public.workspace_role_has_permission') IS NOT NULL
       AND to_regclass('public.workspace_project_role_has_permission') IS NULL THEN
        ALTER TABLE public.workspace_role_has_permission RENAME TO workspace_project_role_has_permission;

        IF EXISTS (
            SELECT 1 FROM pg_constraint
            WHERE conname = 'pk_workspace_role_has_permission'
              AND conrelid = 'public.workspace_project_role_has_permission'::regclass
        ) THEN
            ALTER TABLE public.workspace_project_role_has_permission
                RENAME CONSTRAINT pk_workspace_role_has_permission TO pk_workspace_project_role_has_permission;
        END IF;
    END IF;
END $$;
