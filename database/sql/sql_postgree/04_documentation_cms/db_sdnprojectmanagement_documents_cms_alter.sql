-- ============================================================================
-- PostgreSQL (pgsql) Alter Script — Hybrid CMS Content & File Mode pada workspace_documents
-- Database: db_sdnprojectmanagement
-- ============================================================================

DO $$
BEGIN
    IF to_regclass('public.workspace_documents') IS NOT NULL THEN
        ALTER TABLE public.workspace_documents
            ADD COLUMN IF NOT EXISTS content_mode VARCHAR(20) NOT NULL DEFAULT 'file';

        ALTER TABLE public.workspace_documents
            ADD COLUMN IF NOT EXISTS content_body TEXT NULL;
    END IF;
END $$;
