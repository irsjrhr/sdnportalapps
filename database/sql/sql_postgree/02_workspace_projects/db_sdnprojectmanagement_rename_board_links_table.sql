-- =============================================================================
-- PostgreSQL (pgsql) Migration: Rename tabel workspace_board_links / workspace_project_board -> workspace_project_boards
-- =============================================================================

DO $$
BEGIN
    IF to_regclass('public.workspace_board_links') IS NOT NULL
       AND to_regclass('public.workspace_project_boards') IS NULL THEN
        ALTER TABLE public.workspace_board_links RENAME TO workspace_project_boards;
    END IF;

    IF to_regclass('public.workspace_project_board') IS NOT NULL
       AND to_regclass('public.workspace_project_boards') IS NULL THEN
        ALTER TABLE public.workspace_project_board RENAME TO workspace_project_boards;
    END IF;
END $$;
