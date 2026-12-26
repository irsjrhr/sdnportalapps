-- ============================================================================
-- PostgreSQL (pgsql) Rename Script: public.permission_module -> public.module
-- Database: db_sdnprojectmanagement
-- ============================================================================

DO $$
BEGIN
    IF to_regclass('public.permission_module') IS NOT NULL
       AND to_regclass('public.module') IS NULL THEN
        ALTER TABLE public.permission_module RENAME TO module;

        IF EXISTS (SELECT 1 FROM pg_constraint WHERE conname = 'pk_permission_module' AND conrelid = 'public.module'::regclass) THEN
            ALTER TABLE public.module RENAME CONSTRAINT pk_permission_module TO pk_module;
        END IF;

        IF EXISTS (SELECT 1 FROM pg_constraint WHERE conname = 'uq_permission_module_name' AND conrelid = 'public.module'::regclass) THEN
            ALTER TABLE public.module RENAME CONSTRAINT uq_permission_module_name TO uq_module_name;
        END IF;

        IF EXISTS (SELECT 1 FROM pg_constraint WHERE conname = 'uq_permission_module_slug' AND conrelid = 'public.module'::regclass) THEN
            ALTER TABLE public.module RENAME CONSTRAINT uq_permission_module_slug TO uq_module_slug;
        END IF;
    END IF;
END $$;
