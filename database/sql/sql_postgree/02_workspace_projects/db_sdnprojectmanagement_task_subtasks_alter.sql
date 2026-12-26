-- ============================================================================
-- PostgreSQL (pgsql) Alter Script — Subtasks, Start Date & Tags pada Tasks
-- Database: db_sdnprojectmanagement
-- ============================================================================

DO $$
BEGIN
    IF to_regclass('public.workspace_project_tasks') IS NOT NULL THEN
        ALTER TABLE public.workspace_project_tasks ADD COLUMN IF NOT EXISTS start_date DATE NULL;
        ALTER TABLE public.workspace_project_tasks ADD COLUMN IF NOT EXISTS tags VARCHAR(255) NULL;
        ALTER TABLE public.workspace_project_tasks ADD COLUMN IF NOT EXISTS subtasks_json TEXT NULL;
    END IF;
END $$;
