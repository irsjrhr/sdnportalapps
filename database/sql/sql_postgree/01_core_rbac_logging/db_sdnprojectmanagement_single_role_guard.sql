-- ============================================================================
-- PostgreSQL (pgsql) Guard — Penjagaan 1 User = 1 Role (1 Role = Banyak Permission)
-- Database: db_sdnprojectmanagement
-- ============================================================================

CREATE UNIQUE INDEX IF NOT EXISTS uq_model_has_roles_single_role_per_model
    ON public.model_has_roles (model_id, model_type);
