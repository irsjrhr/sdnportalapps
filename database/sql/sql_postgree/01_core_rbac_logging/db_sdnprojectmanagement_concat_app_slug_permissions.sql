-- ============================================================================
-- PostgreSQL (pgsql) Update Script — Concat App & Module Slug ke Permission
-- Database: db_sdnprojectmanagement
-- ============================================================================

UPDATE public.permissions p
SET name = CASE
        WHEN LOWER(p.name) LIKE LOWER(m.slug || '.%')
            THEN LOWER(a.slug) || '.' || p.name
        ELSE LOWER(a.slug) || '.' || LOWER(m.slug) || '.' || p.name
    END,
    updated_at = CURRENT_TIMESTAMP
FROM public.module m
INNER JOIN public.app a ON a.id = m.app_id
WHERE p.module_id = m.id
  AND LOWER(p.name) NOT LIKE LOWER(a.slug || '.' || m.slug || '.%')
  AND NOT EXISTS (
      SELECT 1
      FROM public.permissions existing
      WHERE existing.id <> p.id
        AND existing.guard_name = p.guard_name
        AND LOWER(existing.name) = LOWER(
            CASE
                WHEN LOWER(p.name) LIKE LOWER(m.slug || '.%')
                    THEN LOWER(a.slug) || '.' || p.name
                ELSE LOWER(a.slug) || '.' || LOWER(m.slug) || '.' || p.name
            END
        )
  );
