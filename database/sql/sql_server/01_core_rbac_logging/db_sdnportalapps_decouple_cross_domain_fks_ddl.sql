-- ============================================================================
-- SQL Server (sqlsrv) DDL — Pelepasan FK Lintas Domain (Cross-Domain Decoupling)
-- Mempertahankan seluruh FK internal di dalam 1 domain (intra-aggregate),
-- dan melepas 20 FK lintas domain (Cardstock -> Core & Workspace -> Core).
-- ============================================================================

-- 1. Cross-Domain FKs pada Domain Cardstock (9 FK ke users & cabang)
IF OBJECT_ID(N'dbo.fk_cs_audit_changed_by', N'F') IS NOT NULL ALTER TABLE dbo.cardstock_counting_audit_trails DROP CONSTRAINT fk_cs_audit_changed_by;
IF OBJECT_ID(N'dbo.fk_cs_detail_created_by', N'F') IS NOT NULL ALTER TABLE dbo.cardstock_counting_details DROP CONSTRAINT fk_cs_detail_created_by;
IF OBJECT_ID(N'dbo.fk_cs_detail_updated_by', N'F') IS NOT NULL ALTER TABLE dbo.cardstock_counting_details DROP CONSTRAINT fk_cs_detail_updated_by;
IF OBJECT_ID(N'dbo.fk_cs_header_cabang', N'F') IS NOT NULL ALTER TABLE dbo.cardstock_counting_headers DROP CONSTRAINT fk_cs_header_cabang;
IF OBJECT_ID(N'dbo.fk_cs_header_picker', N'F') IS NOT NULL ALTER TABLE dbo.cardstock_counting_headers DROP CONSTRAINT fk_cs_header_picker;
IF OBJECT_ID(N'dbo.fk_cs_idempotency_user', N'F') IS NOT NULL ALTER TABLE dbo.cardstock_idempotency_keys DROP CONSTRAINT fk_cs_idempotency_user;
IF OBJECT_ID(N'dbo.fk_cs_opening_cabang', N'F') IS NOT NULL ALTER TABLE dbo.cardstock_opening_balances DROP CONSTRAINT fk_cs_opening_cabang;
IF OBJECT_ID(N'dbo.fk_cs_opening_created_by', N'F') IS NOT NULL ALTER TABLE dbo.cardstock_opening_balances DROP CONSTRAINT fk_cs_opening_created_by;
IF OBJECT_ID(N'dbo.fk_cs_opening_updated_by', N'F') IS NOT NULL ALTER TABLE dbo.cardstock_opening_balances DROP CONSTRAINT fk_cs_opening_updated_by;

-- 2. Cross-Domain FKs pada Domain Workspace (11 FK ke users)
IF OBJECT_ID(N'dbo.fk_workspace_boards_creator', N'F') IS NOT NULL ALTER TABLE dbo.workspace_boards DROP CONSTRAINT fk_workspace_boards_creator;
IF OBJECT_ID(N'dbo.fk_workspace_doc_comments_resolved_by', N'F') IS NOT NULL ALTER TABLE dbo.workspace_document_comments DROP CONSTRAINT fk_workspace_doc_comments_resolved_by;
IF OBJECT_ID(N'dbo.fk_workspace_doc_comments_user', N'F') IS NOT NULL ALTER TABLE dbo.workspace_document_comments DROP CONSTRAINT fk_workspace_doc_comments_user;
IF OBJECT_ID(N'dbo.fk_workspace_dv_user', N'F') IS NOT NULL ALTER TABLE dbo.workspace_document_versions DROP CONSTRAINT fk_workspace_dv_user;
IF OBJECT_ID(N'dbo.fk_workspace_docs_author', N'F') IS NOT NULL ALTER TABLE dbo.workspace_documents DROP CONSTRAINT fk_workspace_docs_author;
IF OBJECT_ID(N'dbo.fk_workspace_msg_receiver', N'F') IS NOT NULL ALTER TABLE dbo.workspace_messages DROP CONSTRAINT fk_workspace_msg_receiver;
IF OBJECT_ID(N'dbo.fk_workspace_msg_sender', N'F') IS NOT NULL ALTER TABLE dbo.workspace_messages DROP CONSTRAINT fk_workspace_msg_sender;
IF OBJECT_ID(N'dbo.fk_wpgc_updated_by', N'F') IS NOT NULL ALTER TABLE dbo.workspace_project_github_configs DROP CONSTRAINT fk_wpgc_updated_by;
IF OBJECT_ID(N'dbo.fk_workspace_project_tasks_assignee', N'F') IS NOT NULL ALTER TABLE dbo.workspace_project_tasks DROP CONSTRAINT fk_workspace_project_tasks_assignee;
IF OBJECT_ID(N'dbo.fk_workspace_projects_lead', N'F') IS NOT NULL ALTER TABLE dbo.workspace_projects DROP CONSTRAINT fk_workspace_projects_lead;
IF OBJECT_ID(N'dbo.fk_workspace_settings_user', N'F') IS NOT NULL ALTER TABLE dbo.workspace_settings DROP CONSTRAINT fk_workspace_settings_user;
GO
