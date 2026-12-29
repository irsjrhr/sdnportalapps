-- ============================================================================
-- PostgreSQL (pgsql) DDL — Pelepasan FK Lintas Domain (Cross-Domain Decoupling)
-- Mempertahankan seluruh FK internal di dalam 1 domain (intra-aggregate),
-- dan melepas 20 FK lintas domain (Cardstock -> Core & Workspace -> Core)
-- agar setiap domain dapat beroperasi pada database terpisah:
--   db_core (db_sdnportalapps) | db_cardstock (db_sdn_cardstock)
--   db_workspace (db_sdn_workspace) | db_monitoring (db_sdn_monitoring)
--   db_logging (db_sdn_logging)
-- ============================================================================

-- 1. Cross-Domain FKs pada Domain Cardstock (9 FK ke users & cabang)
ALTER TABLE IF EXISTS public.cardstock_counting_audit_trails DROP CONSTRAINT IF EXISTS fk_cs_audit_changed_by;
ALTER TABLE IF EXISTS public.cardstock_counting_details      DROP CONSTRAINT IF EXISTS fk_cs_detail_created_by;
ALTER TABLE IF EXISTS public.cardstock_counting_details      DROP CONSTRAINT IF EXISTS fk_cs_detail_updated_by;
ALTER TABLE IF EXISTS public.cardstock_counting_headers      DROP CONSTRAINT IF EXISTS fk_cs_header_cabang;
ALTER TABLE IF EXISTS public.cardstock_counting_headers      DROP CONSTRAINT IF EXISTS fk_cs_header_picker;
ALTER TABLE IF EXISTS public.cardstock_idempotency_keys      DROP CONSTRAINT IF EXISTS fk_cs_idempotency_user;
ALTER TABLE IF EXISTS public.cardstock_opening_balances      DROP CONSTRAINT IF EXISTS fk_cs_opening_cabang;
ALTER TABLE IF EXISTS public.cardstock_opening_balances      DROP CONSTRAINT IF EXISTS fk_cs_opening_created_by;
ALTER TABLE IF EXISTS public.cardstock_opening_balances      DROP CONSTRAINT IF EXISTS fk_cs_opening_updated_by;

-- 2. Cross-Domain FKs pada Domain Workspace (11 FK ke users)
ALTER TABLE IF EXISTS public.workspace_boards                 DROP CONSTRAINT IF EXISTS fk_workspace_boards_creator;
ALTER TABLE IF EXISTS public.workspace_document_comments      DROP CONSTRAINT IF EXISTS fk_workspace_doc_comments_resolved_by;
ALTER TABLE IF EXISTS public.workspace_document_comments      DROP CONSTRAINT IF EXISTS fk_workspace_doc_comments_user;
ALTER TABLE IF EXISTS public.workspace_document_versions      DROP CONSTRAINT IF EXISTS fk_workspace_dv_user;
ALTER TABLE IF EXISTS public.workspace_documents              DROP CONSTRAINT IF EXISTS fk_workspace_docs_author;
ALTER TABLE IF EXISTS public.workspace_messages               DROP CONSTRAINT IF EXISTS fk_workspace_msg_receiver;
ALTER TABLE IF EXISTS public.workspace_messages               DROP CONSTRAINT IF EXISTS fk_workspace_msg_sender;
ALTER TABLE IF EXISTS public.workspace_project_github_configs DROP CONSTRAINT IF EXISTS fk_wpgc_updated_by;
ALTER TABLE IF EXISTS public.workspace_project_tasks          DROP CONSTRAINT IF EXISTS fk_workspace_project_tasks_assignee;
ALTER TABLE IF EXISTS public.workspace_projects               DROP CONSTRAINT IF EXISTS fk_workspace_projects_lead;
ALTER TABLE IF EXISTS public.workspace_settings               DROP CONSTRAINT IF EXISTS fk_workspace_settings_user;
