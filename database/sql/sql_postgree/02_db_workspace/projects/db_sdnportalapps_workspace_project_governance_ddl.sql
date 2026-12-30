-- =============================================================================
-- PostgreSQL (pgsql) DDL — Tambah 5 Kolom Governance Proyek pada workspace_projects
-- Target Database: db_sdn_workspace (connection: db_workspace)
-- Kolom baru: affected_team, pic_user, workaround, action_plan, historical_data
-- =============================================================================

DO $$
BEGIN
    IF to_regclass('public.workspace_projects') IS NOT NULL THEN
        IF NOT EXISTS (
            SELECT 1 FROM information_schema.columns
            WHERE table_schema = 'public' AND table_name = 'workspace_projects' AND column_name = 'affected_team'
        ) THEN
            ALTER TABLE public.workspace_projects ADD COLUMN affected_team VARCHAR(255) NULL;
        END IF;

        IF NOT EXISTS (
            SELECT 1 FROM information_schema.columns
            WHERE table_schema = 'public' AND table_name = 'workspace_projects' AND column_name = 'pic_user'
        ) THEN
            ALTER TABLE public.workspace_projects ADD COLUMN pic_user VARCHAR(150) NULL;
        END IF;

        IF NOT EXISTS (
            SELECT 1 FROM information_schema.columns
            WHERE table_schema = 'public' AND table_name = 'workspace_projects' AND column_name = 'workaround'
        ) THEN
            ALTER TABLE public.workspace_projects ADD COLUMN workaround TEXT NULL;
        END IF;

        IF NOT EXISTS (
            SELECT 1 FROM information_schema.columns
            WHERE table_schema = 'public' AND table_name = 'workspace_projects' AND column_name = 'action_plan'
        ) THEN
            ALTER TABLE public.workspace_projects ADD COLUMN action_plan TEXT NULL;
        END IF;

        IF NOT EXISTS (
            SELECT 1 FROM information_schema.columns
            WHERE table_schema = 'public' AND table_name = 'workspace_projects' AND column_name = 'historical_data'
        ) THEN
            ALTER TABLE public.workspace_projects ADD COLUMN historical_data TEXT NULL;
        END IF;
    END IF;
END $$;
