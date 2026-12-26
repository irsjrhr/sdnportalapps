-- ============================================================================
-- PostgreSQL (pgsql) Alter Script — Kolom File pada workspace_documents
-- Database: db_sdnprojectmanagement
-- ============================================================================

DO $$
BEGIN
    IF to_regclass('public.workspace_documents') IS NOT NULL THEN
        ALTER TABLE public.workspace_documents ADD COLUMN IF NOT EXISTS filename VARCHAR(255) NULL;
        ALTER TABLE public.workspace_documents ADD COLUMN IF NOT EXISTS file_path VARCHAR(500) NULL;
        ALTER TABLE public.workspace_documents ADD COLUMN IF NOT EXISTS size_bytes BIGINT NULL;
        ALTER TABLE public.workspace_documents ADD COLUMN IF NOT EXISTS size_label VARCHAR(50) NULL;

        UPDATE public.workspace_documents
        SET
            filename   = COALESCE(filename, content_json::jsonb ->> 'filename'),
            file_path  = COALESCE(file_path, content_json::jsonb ->> 'file_path'),
            size_bytes = COALESCE(size_bytes, NULLIF(content_json::jsonb ->> 'size_bytes', '')::BIGINT),
            size_label = COALESCE(size_label, content_json::jsonb ->> 'size_label')
        WHERE content_json IS NOT NULL
          AND TRIM(content_json) LIKE '{%}'
          AND (filename IS NULL OR file_path IS NULL OR size_bytes IS NULL OR size_label IS NULL);
    END IF;
END $$;
