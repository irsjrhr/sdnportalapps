-- =============================================================================
-- PostgreSQL (pgsql) DDL — Monitoring Backup Database SP & Execution Mode
-- Target Database: db_sdn_monitoring (connection: db_monitoring)
-- =============================================================================

-- 1. Tambah kolom execution_mode pada public.monitoring_database_sp_templates
--    Nilai: 'table_stats' (default, menyimpan snapshot ke monitoring_databases)
--           'action'      (menjalankan SP aksi/backup tanpa menimpa monitoring_databases)
DO $$
BEGIN
    IF to_regclass('public.monitoring_database_sp_templates') IS NOT NULL THEN
        IF NOT EXISTS (
            SELECT 1
            FROM information_schema.columns
            WHERE table_schema = 'public'
              AND table_name   = 'monitoring_database_sp_templates'
              AND column_name  = 'execution_mode'
        ) THEN
            ALTER TABLE public.monitoring_database_sp_templates
                ADD COLUMN execution_mode VARCHAR(30) NOT NULL DEFAULT 'table_stats';
        END IF;
    END IF;
END $$;

-- 2. Opsi 1 (Rekomendasi): Backup file .backup (custom compressed) via pg_dump
--    Dipanggil melalui: SELECT * FROM public.sp_backup_pg_database(?, ?)
--    Prasyarat: role DB memiliki SUPERUSER atau pg_execute_server_program,
--               pg_dump tersedia di PATH, dan folder tujuan writable oleh service PostgreSQL.
CREATE OR REPLACE FUNCTION public.sp_backup_pg_database(
    p_database_name TEXT DEFAULT NULL,
    p_backup_dir    TEXT DEFAULT 'C:/pg_backup'
)
RETURNS TABLE (
    database_name TEXT,
    backup_file   TEXT,
    status        TEXT,
    message       TEXT,
    executed_at   TIMESTAMP(0)
)
LANGUAGE plpgsql
SECURITY DEFINER
AS $$
DECLARE
    v_db_name     TEXT;
    v_dir         TEXT;
    v_timestamp   TEXT;
    v_backup_file TEXT;
    v_cmd         TEXT;
BEGIN
    v_db_name := COALESCE(NULLIF(TRIM(p_database_name), ''), current_database()::TEXT);
    v_dir     := RTRIM(COALESCE(NULLIF(TRIM(p_backup_dir), ''), 'C:/pg_backup'), '/\');

    IF v_db_name !~ '^[a-zA-Z0-9_]+$' THEN
        RAISE EXCEPTION 'Nama database tidak valid: %', v_db_name;
    END IF;

    IF NOT EXISTS (SELECT 1 FROM pg_database WHERE datname = v_db_name) THEN
        RAISE EXCEPTION 'Database tidak ditemukan: %', v_db_name;
    END IF;

    IF v_dir !~ '^[a-zA-Z0-9_:/\\.-]+$' THEN
        RAISE EXCEPTION 'Path direktori backup tidak valid: %', v_dir;
    END IF;

    v_timestamp   := TO_CHAR(CLOCK_TIMESTAMP(), 'YYYYMMDD_HH24MISS');
    v_backup_file := v_dir || '/' || v_db_name || '_' || v_timestamp || '.backup';
    v_cmd         := FORMAT('pg_dump -U postgres -F c -b -f "%s" %s', v_backup_file, v_db_name);

    EXECUTE FORMAT('COPY (SELECT 1) TO PROGRAM %L', v_cmd);

    RETURN QUERY
    SELECT
        v_db_name,
        v_backup_file,
        'SUCCESS'::TEXT,
        FORMAT('Backup database %s berhasil dibuat di %s.', v_db_name, v_backup_file)::TEXT,
        CLOCK_TIMESTAMP()::TIMESTAMP(0);

EXCEPTION WHEN OTHERS THEN
    RETURN QUERY
    SELECT
        COALESCE(v_db_name, ''),
        COALESCE(v_backup_file, ''),
        'FAILED'::TEXT,
        SQLERRM::TEXT,
        CLOCK_TIMESTAMP()::TIMESTAMP(0);
END;
$$;

-- 3. Opsi 2 (Cloud / Tanpa Akses OS): Backup Snapshot Schema di dalam Database
--    Dipanggil melalui: SELECT * FROM public.sp_backup_pg_schema_snapshot(?)
CREATE OR REPLACE FUNCTION public.sp_backup_pg_schema_snapshot(
    p_source_schema TEXT DEFAULT 'public'
)
RETURNS TABLE (
    database_name TEXT,
    backup_schema TEXT,
    table_count   INT,
    status        TEXT,
    message       TEXT,
    executed_at   TIMESTAMP(0)
)
LANGUAGE plpgsql
AS $$
DECLARE
    v_src_schema TEXT := COALESCE(NULLIF(TRIM(p_source_schema), ''), 'public');
    v_bkp_schema TEXT := 'backup_' || v_src_schema || '_' || TO_CHAR(CLOCK_TIMESTAMP(), 'YYYYMMDD_HH24MISS');
    v_tbl        RECORD;
    v_count      INT := 0;
BEGIN
    IF v_src_schema !~ '^[a-zA-Z0-9_]+$' THEN
        RAISE EXCEPTION 'Nama schema sumber tidak valid: %', v_src_schema;
    END IF;

    EXECUTE FORMAT('CREATE SCHEMA %I', v_bkp_schema);

    FOR v_tbl IN
        SELECT tablename
        FROM pg_tables
        WHERE schemaname = v_src_schema
    LOOP
        EXECUTE FORMAT(
            'CREATE TABLE %I.%I AS TABLE %I.%I',
            v_bkp_schema, v_tbl.tablename, v_src_schema, v_tbl.tablename
        );
        v_count := v_count + 1;
    END LOOP;

    RETURN QUERY
    SELECT
        current_database()::TEXT,
        v_bkp_schema,
        v_count,
        'SUCCESS'::TEXT,
        FORMAT('Snapshot schema %s (%s tabel) berhasil dibuat ke %s.', v_src_schema, v_count, v_bkp_schema)::TEXT,
        CLOCK_TIMESTAMP()::TIMESTAMP(0);

EXCEPTION WHEN OTHERS THEN
    RETURN QUERY
    SELECT
        current_database()::TEXT,
        COALESCE(v_bkp_schema, ''),
        v_count,
        'FAILED'::TEXT,
        SQLERRM::TEXT,
        CLOCK_TIMESTAMP()::TIMESTAMP(0);
END;
$$;

-- 4. Seed Default SP Template Backup Database PostgreSQL (Idempotent)
DO $$
DECLARE
    v_pg_server_id BIGINT;
    v_now          TIMESTAMP(0) := CURRENT_TIMESTAMP;
BEGIN
    IF to_regclass('public.monitoring_database_sp_templates') IS NOT NULL
       AND to_regclass('public.monitoring_database_servers') IS NOT NULL THEN

        SELECT id INTO v_pg_server_id
        FROM public.monitoring_database_servers
        WHERE LOWER(driver) = 'pgsql'
        ORDER BY id ASC
        LIMIT 1;

        IF NOT EXISTS (
            SELECT 1 FROM public.monitoring_database_sp_templates WHERE code = 'pgsql_backup_db'
        ) THEN
            INSERT INTO public.monitoring_database_sp_templates (
                database_server_id, code, name, driver, sp_database, sp_name, sp_params,
                exec_template, execution_mode, description, is_active, created_at, updated_at
            )
            VALUES (
                v_pg_server_id,
                'pgsql_backup_db',
                'PostgreSQL Backup Database',
                'pgsql',
                'db_sdn_monitoring',
                'public.sp_backup_pg_database',
                'p_database_name, p_backup_dir',
                'SELECT * FROM public.sp_backup_pg_database(?, ?)',
                'action',
                'Backup database PostgreSQL ke file .backup terkompresi via pg_dump (COPY TO PROGRAM).',
                TRUE,
                v_now,
                v_now
            );
        END IF;
    END IF;
END $$;
