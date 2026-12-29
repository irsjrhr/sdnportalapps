-- ============================================================================
-- CARDSTOCK — SIMPLIFY cardstock_counting_headers (PostgreSQL)
-- Menghapus kolom status/draft/validasi yang tidak dipakai karena seluruh
-- transaksi hasil konfirmasi Terminal Scanner langsung dianggap valid.
-- ============================================================================

DO $$
BEGIN
    IF to_regclass('public.cardstock_counting_headers') IS NOT NULL THEN
        -- 1. Drop index & constraint lama terlebih dahulu agar UPDATE tgl_counting tidak terbentur chk_cs_header_tgl_counting
        DROP INDEX IF EXISTS public.uq_cardstock_active_draft_per_picker;
        DROP INDEX IF EXISTS public.ix_cs_header_report;
        DROP INDEX IF EXISTS public.ix_cs_header_admin_tabs;

        ALTER TABLE public.cardstock_counting_headers
            DROP CONSTRAINT IF EXISTS chk_cs_header_status,
            DROP CONSTRAINT IF EXISTS chk_cs_header_tgl_counting,
            DROP CONSTRAINT IF EXISTS fk_cs_header_force_submit,
            DROP CONSTRAINT IF EXISTS fk_cs_header_validated_by,
            DROP CONSTRAINT IF EXISTS fk_cs_header_rejected_by,
            DROP CONSTRAINT IF EXISTS fk_cs_header_cancelled_by,
            DROP CONSTRAINT IF EXISTS fk_cs_header_reminded_by;

        -- 2. Pastikan tgl_counting terisi sebelum kolom draft_date_local dihapus
        IF EXISTS (
            SELECT 1 FROM information_schema.columns
            WHERE table_schema = 'public' AND table_name = 'cardstock_counting_headers' AND column_name = 'draft_date_local'
        ) THEN
            UPDATE public.cardstock_counting_headers
            SET tgl_counting = COALESCE(tgl_counting, draft_date_local, CURRENT_DATE)
            WHERE tgl_counting IS NULL;
        ELSE
            UPDATE public.cardstock_counting_headers
            SET tgl_counting = CURRENT_DATE
            WHERE tgl_counting IS NULL;
        END IF;

        -- 3. Drop kolom status, draft, validasi, reject, cancel, dan remind
        ALTER TABLE public.cardstock_counting_headers
            DROP COLUMN IF EXISTS draft_started_at,
            DROP COLUMN IF EXISTS draft_date_local,
            DROP COLUMN IF EXISTS status,
            DROP COLUMN IF EXISTS force_submitted_by,
            DROP COLUMN IF EXISTS validated_by,
            DROP COLUMN IF EXISTS validated_at,
            DROP COLUMN IF EXISTS rejected_by,
            DROP COLUMN IF EXISTS rejected_at,
            DROP COLUMN IF EXISTS cancelled_by,
            DROP COLUMN IF EXISTS cancelled_at,
            DROP COLUMN IF EXISTS decision_reason,
            DROP COLUMN IF EXISTS reminded_at,
            DROP COLUMN IF EXISTS reminded_by;

        ALTER TABLE public.cardstock_counting_headers
            ALTER COLUMN tgl_counting SET NOT NULL;

        -- Buat ulang index laporan yang bersih tanpa kolom status
        CREATE INDEX IF NOT EXISTS ix_cs_header_report
            ON public.cardstock_counting_headers (kode_cabang, tgl_counting, lokasi_stok);
    END IF;
END $$;
