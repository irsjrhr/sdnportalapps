-- =============================================================================
-- PostgreSQL (pgsql) Migration: Rename tabel workspace_tasks -> workspace_project_tasks
-- =============================================================================

DO $$
BEGIN
    IF to_regclass('public.workspace_tasks') IS NOT NULL
       AND to_regclass('public.workspace_project_tasks') IS NULL THEN
        ALTER TABLE public.workspace_tasks RENAME TO workspace_project_tasks;
    END IF;
END $$;
