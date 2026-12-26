-- =============================================================================
-- PostgreSQL (pgsql) DDL: Project Overview CMS Column & Permission
-- =============================================================================

-- 1. Tambah kolom overview_body pada public.workspace_projects
ALTER TABLE public.workspace_projects
    ADD COLUMN IF NOT EXISTS overview_body TEXT NULL;

-- 2. Tambah permission overview.manage pada public.workspace_project_permissions jika tabel sudah ada
DO $$
DECLARE
    v_overview_module_id BIGINT;
BEGIN
    IF to_regclass('public.workspace_project_permissions') IS NOT NULL THEN
        IF NOT EXISTS (
            SELECT 1 FROM public.workspace_project_permissions WHERE slug = 'overview.manage'
        ) THEN
            SELECT project_module_id
            INTO v_overview_module_id
            FROM public.workspace_project_permissions
            WHERE slug = 'overview.view'
            LIMIT 1;

            INSERT INTO public.workspace_project_permissions (
                project_module_id,
                slug,
                name,
                group_name,
                description,
                created_at,
                updated_at
            )
            VALUES (
                v_overview_module_id,
                'overview.manage',
                'Kelola Overview Proyek (CMS)',
                'Overview',
                'Mengubah konten rich-text CMS pada tab Overview proyek.',
                CURRENT_TIMESTAMP,
                CURRENT_TIMESTAMP
            );
        END IF;
    END IF;
END $$;
