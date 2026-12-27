-- ============================================================================
-- PostgreSQL (pgsql) Seed — Settings UI Templates (Global Default)
-- Database: db_sdnprojectmanagement
-- ============================================================================

DO $$
DECLARE
    v_now TIMESTAMP(0) := CURRENT_TIMESTAMP;
BEGIN
    INSERT INTO public.settings_ui_templates (
        app_id,
        template_name,
        secondary_sidebar_bg,
        is_active,
        created_at,
        updated_at
    )
    SELECT
        NULL,
        'Global Default',
        '#ffffff',
        TRUE,
        v_now,
        v_now
    WHERE NOT EXISTS (
        SELECT 1 FROM public.settings_ui_templates WHERE app_id IS NULL
    );
END $$;
