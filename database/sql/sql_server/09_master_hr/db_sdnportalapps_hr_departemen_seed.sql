-- ============================================================================
-- SQL Server (sqlsrv) Seed — Master Departemen dari KARYAWAN REQUEST EXPORT.xlsx
-- Database: db_sdnportalapps | Total Baris: 8 departemen (Idempotent MERGE)
-- ============================================================================

DECLARE @v_now DATETIME2(0) = SYSDATETIME();

MERGE dbo.departemen AS target
USING (VALUES
    (N'BOD', N'Board of Director'),
    (N'FIN', N'Finance'),
    (N'ITD', N'Information Technology'),
    (N'LOG', N'Logistic Operations'),
    (N'OEX', N'Operations Excellence'),
    (N'POD', N'People Operations Distribution'),
    (N'SLS', N'Sales Operation'),
    (N'STP', N'Strategic Partnership')
) AS src (kode_dept, nama_dept)
ON target.kode_dept = src.kode_dept
WHEN MATCHED THEN
    UPDATE SET target.nama_dept = src.nama_dept, target.updated_at = @v_now
WHEN NOT MATCHED THEN
    INSERT (kode_dept, nama_dept, created_at, updated_at)
    VALUES (src.kode_dept, src.nama_dept, @v_now, @v_now);
GO
