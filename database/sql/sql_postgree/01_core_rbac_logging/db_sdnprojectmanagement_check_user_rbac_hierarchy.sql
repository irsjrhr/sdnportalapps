-- ============================================================================
-- PostgreSQL (pgsql) Query Pengecekan — Hierarki RBAC User
-- Database: db_sdnprojectmanagement
-- Relasi  :
--   - role   [1] -> [N] permission  (role_has_permissions)
--   - module [1] -> [N] permission  (permissions.module_id)
--   - app    [1] -> [N] module      (module.app_id)
-- ============================================================================

DO $$
DECLARE
    v_username VARCHAR(100);
BEGIN
v_username := '21008640';
END $$;

-- permission : id | module_id
-- module     : id | app_id
-- app        : id
--
-- Jenis Relasi:
-- role   1 - n permission
-- module 1 - n permission
-- app    1 - n module
