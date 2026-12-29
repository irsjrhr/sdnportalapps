-- =============================================================================
-- PostgreSQL (pgsql) DDL: Rename workspace_model_has_role -> workspace_project_model_has_role
-- =============================================================================

DO $$
BEGIN
    IF to_regclass('public.workspace_model_has_role') IS NOT NULL
       AND to_regclass('public.workspace_project_model_has_role') IS NULL THEN
        ALTER TABLE public.workspace_model_has_role RENAME TO workspace_project_model_has_role;

        IF EXISTS (
            SELECT 1 FROM pg_constraint
            WHERE conname = 'pk_workspace_model_has_role'
              AND conrelid = 'public.workspace_project_model_has_role'::regclass
        ) THEN
            ALTER TABLE public.workspace_project_model_has_role
                RENAME CONSTRAINT pk_workspace_model_has_role TO pk_workspace_project_model_has_role;
        END IF;
    END IF;
END $$;
