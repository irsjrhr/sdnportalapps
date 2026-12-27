-- ============================================================================
-- CARDSTOCK — SIMPLIFY cardstock_counting_headers (SQL Server)
-- Menghapus kolom status/draft/validasi yang tidak dipakai karena seluruh
-- transaksi hasil konfirmasi Terminal Scanner langsung dianggap valid.
-- ============================================================================

IF OBJECT_ID('dbo.cardstock_counting_headers', 'U') IS NOT NULL
BEGIN
    IF EXISTS (SELECT 1 FROM sys.indexes WHERE name = 'uq_cardstock_active_draft_per_picker' AND object_id = OBJECT_ID('dbo.cardstock_counting_headers'))
        DROP INDEX uq_cardstock_active_draft_per_picker ON dbo.cardstock_counting_headers;
    IF EXISTS (SELECT 1 FROM sys.indexes WHERE name = 'ix_cs_header_report' AND object_id = OBJECT_ID('dbo.cardstock_counting_headers'))
        DROP INDEX ix_cs_header_report ON dbo.cardstock_counting_headers;
    IF EXISTS (SELECT 1 FROM sys.indexes WHERE name = 'ix_cs_header_admin_tabs' AND object_id = OBJECT_ID('dbo.cardstock_counting_headers'))
        DROP INDEX ix_cs_header_admin_tabs ON dbo.cardstock_counting_headers;

    DECLARE @sql NVARCHAR(MAX) = N'';
    SELECT @sql += N'ALTER TABLE dbo.cardstock_counting_headers DROP CONSTRAINT ' + QUOTENAME(name) + N';'
    FROM sys.check_constraints
    WHERE parent_object_id = OBJECT_ID('dbo.cardstock_counting_headers')
      AND name IN ('chk_cs_header_status', 'chk_cs_header_tgl_counting');
    SELECT @sql += N'ALTER TABLE dbo.cardstock_counting_headers DROP CONSTRAINT ' + QUOTENAME(name) + N';'
    FROM sys.foreign_keys
    WHERE parent_object_id = OBJECT_ID('dbo.cardstock_counting_headers')
      AND name IN ('fk_cs_header_force_submit', 'fk_cs_header_validated_by', 'fk_cs_header_rejected_by', 'fk_cs_header_cancelled_by', 'fk_cs_header_reminded_by');
    SELECT @sql += N'ALTER TABLE dbo.cardstock_counting_headers DROP CONSTRAINT ' + QUOTENAME(dc.name) + N';'
    FROM sys.default_constraints dc
    JOIN sys.columns c ON c.object_id = dc.parent_object_id AND c.column_id = dc.parent_column_id
    WHERE dc.parent_object_id = OBJECT_ID('dbo.cardstock_counting_headers') AND c.name = 'status';
    IF LEN(@sql) > 0 EXEC sp_executesql @sql;

    IF COL_LENGTH('dbo.cardstock_counting_headers', 'draft_date_local') IS NOT NULL
        UPDATE dbo.cardstock_counting_headers SET tgl_counting = ISNULL(tgl_counting, draft_date_local) WHERE tgl_counting IS NULL;
    ELSE
        UPDATE dbo.cardstock_counting_headers SET tgl_counting = CAST(GETDATE() AS DATE) WHERE tgl_counting IS NULL;

    DECLARE @dropCols NVARCHAR(MAX) = N'';
    IF COL_LENGTH('dbo.cardstock_counting_headers', 'draft_started_at') IS NOT NULL SET @dropCols += N'draft_started_at,';
    IF COL_LENGTH('dbo.cardstock_counting_headers', 'draft_date_local') IS NOT NULL SET @dropCols += N'draft_date_local,';
    IF COL_LENGTH('dbo.cardstock_counting_headers', 'status') IS NOT NULL SET @dropCols += N'status,';
    IF COL_LENGTH('dbo.cardstock_counting_headers', 'force_submitted_by') IS NOT NULL SET @dropCols += N'force_submitted_by,';
    IF COL_LENGTH('dbo.cardstock_counting_headers', 'validated_by') IS NOT NULL SET @dropCols += N'validated_by,';
    IF COL_LENGTH('dbo.cardstock_counting_headers', 'validated_at') IS NOT NULL SET @dropCols += N'validated_at,';
    IF COL_LENGTH('dbo.cardstock_counting_headers', 'rejected_by') IS NOT NULL SET @dropCols += N'rejected_by,';
    IF COL_LENGTH('dbo.cardstock_counting_headers', 'rejected_at') IS NOT NULL SET @dropCols += N'rejected_at,';
    IF COL_LENGTH('dbo.cardstock_counting_headers', 'cancelled_by') IS NOT NULL SET @dropCols += N'cancelled_by,';
    IF COL_LENGTH('dbo.cardstock_counting_headers', 'cancelled_at') IS NOT NULL SET @dropCols += N'cancelled_at,';
    IF COL_LENGTH('dbo.cardstock_counting_headers', 'decision_reason') IS NOT NULL SET @dropCols += N'decision_reason,';
    IF COL_LENGTH('dbo.cardstock_counting_headers', 'reminded_at') IS NOT NULL SET @dropCols += N'reminded_at,';
    IF COL_LENGTH('dbo.cardstock_counting_headers', 'reminded_by') IS NOT NULL SET @dropCols += N'reminded_by,';

    IF LEN(@dropCols) > 0
    BEGIN
        SET @dropCols = LEFT(@dropCols, LEN(@dropCols) - 1);
        EXEC(N'ALTER TABLE dbo.cardstock_counting_headers DROP COLUMN ' + @dropCols);
    END

    ALTER TABLE dbo.cardstock_counting_headers ALTER COLUMN tgl_counting DATE NOT NULL;

    CREATE INDEX ix_cs_header_report
        ON dbo.cardstock_counting_headers (kode_cabang, tgl_counting, lokasi_stok);
END;
GO
