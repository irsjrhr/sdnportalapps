-- ============================================================================
-- PostgreSQL (pgsql) Alter Script — Composite Unique Module per App
-- Database: db_sdnprojectmanagement
-- ============================================================================

DO $$
DECLARE
    r RECORD;
BEGIN
    -- 1. Hapus unique constraint lama pada kolom name / slug selain uq_module_app_*
    FOR r IN
        SELECT c.conname
        FROM pg_constraint c
        JOIN pg_attribute a ON a.attrelid = c.conrelid AND a.attnum = ANY(c.conkey)
        WHERE c.conrelid = 'public.module'::regclass
          AND c.contype = 'u'
          AND c.conname NOT IN ('uq_module_app_name', 'uq_module_app_slug')
          AND a.attname IN ('name', 'slug')
        GROUP BY c.conname
    LOOP
        EXECUTE format('ALTER TABLE public.module DROP CONSTRAINT IF EXISTS %I', r.conname);
    END LOOP;

    -- 2. Tambahkan composite UNIQUE (app_id, name) & (app_id, slug)
    IF NOT EXISTS (
        SELECT 1 FROM pg_constraint
        WHERE conname = 'uq_module_app_name'
          AND conrelid = 'public.module'::regclass
    ) THEN
        ALTER TABLE public.module ADD CONSTRAINT uq_module_app_name UNIQUE (app_id, name);
    END IF;

    IF NOT EXISTS (
        SELECT 1 FROM pg_constraint
        WHERE conname = 'uq_module_app_slug'
          AND conrelid = 'public.module'::regclass
    ) THEN
        ALTER TABLE public.module ADD CONSTRAINT uq_module_app_slug UNIQUE (app_id, slug);
    END IF;
END $$;
