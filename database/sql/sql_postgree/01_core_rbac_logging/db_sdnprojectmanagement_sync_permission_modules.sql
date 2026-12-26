-- ============================================================================
-- PostgreSQL (pgsql) Sync Script — Auto-Create Module & Sambungkan Permission
-- Database: db_sdnprojectmanagement
-- ============================================================================

DO $$
DECLARE
    v_now            TIMESTAMP(0) := CURRENT_TIMESTAMP;
    v_default_app_id BIGINT;
BEGIN
    INSERT INTO public.app (name, slug, description, is_active, created_at, updated_at)
    SELECT 'SDN Project Management', 'sdn-project-management', 'Aplikasi internal manajemen proyek SDN', TRUE, v_now, v_now
    WHERE NOT EXISTS (SELECT 1 FROM public.app WHERE slug = 'sdn-project-management');

    SELECT id INTO v_default_app_id FROM public.app WHERE slug = 'sdn-project-management' LIMIT 1;

    IF v_default_app_id IS NOT NULL THEN
        UPDATE public.module
        SET app_id = v_default_app_id,
            updated_at = v_now
        WHERE app_id IS NULL;

        WITH unassigned_prefixes AS (
            SELECT DISTINCT
                LOWER(
                    CASE
                        WHEN POSITION('.' IN TRIM(p.name)) > 1
                            THEN SPLIT_PART(TRIM(p.name), '.', 1)
                        ELSE 'general'
                    END
                ) AS slug
            FROM public.permissions p
            WHERE p.module_id IS NULL
        )
        INSERT INTO public.module (app_id, name, slug, description, created_at, updated_at)
        SELECT
            v_default_app_id,
            INITCAP(up.slug),
            up.slug,
            'Auto-generated module untuk permission prefix ' || up.slug,
            v_now,
            v_now
        FROM unassigned_prefixes up
        WHERE up.slug <> ''
          AND NOT EXISTS (
              SELECT 1 FROM public.module existing WHERE LOWER(existing.slug) = up.slug
          );
    END IF;

    UPDATE public.permissions p
    SET module_id = m.id,
        updated_at = CURRENT_TIMESTAMP
    FROM public.module m
    WHERE p.module_id IS NULL
      AND LOWER(m.slug) = LOWER(
          CASE
              WHEN POSITION('.' IN TRIM(p.name)) > 1
                  THEN SPLIT_PART(TRIM(p.name), '.', 1)
              ELSE 'general'
          END
      );
END $$;
