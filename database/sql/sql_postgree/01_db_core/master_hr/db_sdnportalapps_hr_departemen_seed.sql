-- ============================================================================
-- PostgreSQL (pgsql) Seed — Master Departemen dari KARYAWAN REQUEST EXPORT.xlsx
-- Database: db_sdnportalapps | Total Baris: 8 departemen (Idempotent Upsert)
-- ============================================================================

DO $$
DECLARE
    v_now TIMESTAMP(0) := CURRENT_TIMESTAMP;
BEGIN
    INSERT INTO public.departemen (kode_dept, nama_dept, created_at, updated_at)
    SELECT d.kode_dept, d.nama_dept, v_now, v_now
    FROM (VALUES
        ('BOD', 'Board of Director'),
        ('FIN', 'Finance'),
        ('ITD', 'Information Technology'),
        ('LOG', 'Logistic Operations'),
        ('OEX', 'Operations Excellence'),
        ('POD', 'People Operations Distribution'),
        ('SLS', 'Sales Operation'),
        ('STP', 'Strategic Partnership')
    ) AS d(kode_dept, nama_dept)
    ON CONFLICT (kode_dept) DO UPDATE SET
        nama_dept  = EXCLUDED.nama_dept,
        updated_at = v_now;
END $$;
