-- ============================================================================
-- PostgreSQL (pgsql) Seed — Data Dummy Repository Dokumentasi (project_id = 4)
-- Database: db_sdnprojectmanagement
-- CATATAN : Hanya file skrip seed (TIDAK dieksekusi otomatis ke server).
--           Jalankan manual di SSMS pada database db_sdnprojectmanagement.
-- ============================================================================

DO $$
DECLARE
    v_now TIMESTAMP(0) := CURRENT_TIMESTAMP;
    v_targetProjectId BIGINT := 4;
    v_defaultUserId BIGINT := (SELECT id FROM public.users ORDER BY id ASC LIMIT 1);
BEGIN



IF NOT EXISTS (SELECT 1 FROM public.workspace_projects WHERE id = v_targetProjectId) THEN
v_targetProjectId := (SELECT id FROM public.workspace_projects ORDER BY id ASC LIMIT 1);
END IF;
-- 1. Seed Master Dokumen untuk project_id = 4 (7 Kategori lengkap + >5 item di BRD & FSD untuk uji paginasi)
INSERT INTO public.workspace_documents (
    project_id,
    doc_type,
    doc_code,
    title,
    latest_version,
    status,
    content_json,
    author_id,
    created_at,
    updated_at
)
SELECT
    v_targetProjectId, dt.id, d.doc_code, d.title, d.latest_version, d.status, d.content_json, v_defaultUserId, v_now, v_now
FROM (VALUES
    -- BRD (7 items -> paginasi halaman 1 & 2 pada 5/hal)
    ('brd', 'DOC-P4-BRD-001', 'Core Architecture & API Gateway Specifications', 'v2.4.0', 'Published',
        '{"filename":"BRD_Middleware_Gateway_v2.4.pdf","file_path":null,"size_bytes":2516582,"size_label":"2.4 MB","mime_type":"application/pdf","notes":"Spesifikasi kebutuhan bisnis utama untuk API Gateway dan layanan middleware."}'),
    ('brd', 'DOC-P4-BRD-002', 'Payment Gateway Integration & Settlement Flow', 'v1.1.0', 'Published',
        '{"filename":"BRD_Payment_Integration_v1.1.docx","file_path":null,"size_bytes":1887436,"size_label":"1.8 MB","mime_type":"application/vnd.openxmlformats-officedocument.wordprocessingml.document","notes":"Alur integrasi pembayaran dan rekonsiliasi settlement."}'),
    ('brd', 'DOC-P4-BRD-003', 'User Auth & Role-Based Access Control (RBAC) Requirements', 'v1.2.0', 'Published',
        '{"filename":"BRD_User_Authentication_Flow.pdf","file_path":null,"size_bytes":1468006,"size_label":"1.4 MB","mime_type":"application/pdf","notes":"Persyaratan autentikasi LDAP v_sdn.id, OTP, dan hierarki RBAC."}'),
    ('brd', 'DOC-P4-BRD-004', 'Initial Requirements Scope & Compliance Baseline', 'v0.9.0', 'Draft',
        '{"filename":"BRD_Draft_Scope_Compliance.docx","file_path":null,"size_bytes":942080,"size_label":"920 KB","mime_type":"application/vnd.openxmlformats-officedocument.wordprocessingml.document","notes":"Draf awal ruang lingkup kepatuhan keamanan enterprise."}'),
    ('brd', 'DOC-P4-BRD-005', 'Vendor & Third-Party API Onboarding Governance', 'v1.0.0', 'Published',
        '{"filename":"BRD_Vendor_API_Onboarding.pdf","file_path":null,"size_bytes":1363148,"size_label":"1.3 MB","mime_type":"application/pdf","notes":"Standar onboarding mitra eksternal dan SLA API."}'),
    ('brd', 'DOC-P4-BRD-006', 'Audit Trail & Regulatory Reporting Retention Policy', 'v1.3.0', 'Published',
        '{"filename":"BRD_Audit_Retention_Policy.pdf","file_path":null,"size_bytes":1153433,"size_label":"1.1 MB","mime_type":"application/pdf","notes":"Kebijakan retensi log transaksi dan audit model."}'),
    ('brd', 'DOC-P4-BRD-007', 'Multi-Region Failover & Business Continuity Plan', 'v1.0.0', 'Published',
        '{"filename":"BRD_BCP_Failover_Plan.docx","file_path":null,"size_bytes":2097152,"size_label":"2.0 MB","mime_type":"application/vnd.openxmlformats-officedocument.wordprocessingml.document","notes":"Rencana pemulihan bencana dan target RTO/RPO."}'),

    -- FSD (6 items -> paginasi halaman 1 & 2 pada 5/hal)
    ('fsd', 'DOC-P4-FSD-001', 'Task Management & State Machine Engine', 'v1.3.0', 'Published',
        '{"filename":"FSD_Task_Management_Module.pdf","file_path":null,"size_bytes":1992294,"size_label":"1.9 MB","mime_type":"application/pdf","notes":"Spesifikasi logika state machine perpindahan status Kanban dan kalkulasi progress."}'),
    ('fsd', 'DOC-P4-FSD-002', 'JWT Authentication & Role-Based Access Control (RBAC)', 'v2.1.0', 'Published',
        '{"filename":"FSD_JWT_RBAC_Specification.pdf","file_path":null,"size_bytes":2202009,"size_label":"2.1 MB","mime_type":"application/pdf","notes":"Detail teknis 3-Tier Services Pipeline dan Dual Audit Logging."}'),
    ('fsd', 'DOC-P4-FSD-003', 'Webhook Dispatcher & Exponential Backoff Engine', 'v1.0.0', 'Published',
        '{"filename":"FSD_Webhook_Dispatcher.pdf","file_path":null,"size_bytes":1258291,"size_label":"1.2 MB","mime_type":"application/pdf","notes":"Desain antrean async dan retry policy untuk webhook eksternal."}'),
    ('fsd', 'DOC-P4-FSD-004', 'SLA Escalation Scheduler & Notification Trigger', 'v1.1.0', 'Published',
        '{"filename":"FSD_SLA_Escalation_Engine.pdf","file_path":null,"size_bytes":1572864,"size_label":"1.5 MB","mime_type":"application/pdf","notes":"Aturan evaluasi deadline task dan eskalasi otomatis."}'),
    ('fsd', 'DOC-P4-FSD-005', 'Rate Limiter & API Throttling Middleware', 'v1.4.0', 'Published',
        '{"filename":"FSD_Rate_Limiter_Middleware.pdf","file_path":null,"size_bytes":983040,"size_label":"960 KB","mime_type":"application/pdf","notes":"Konfigurasi sliding window rate limiter per client key."}'),
    ('fsd', 'DOC-P4-FSD-006', 'Async Partial View & AppApi Client Specification', 'v1.0.0', 'Published',
        '{"filename":"FSD_Async_View_Pattern.md","file_path":null,"size_bytes":655360,"size_label":"640 KB","mime_type":"text/markdown","notes":"Standar rendering partial Blade async dan toast feedback."}'),

    -- PRD (3 items)
    ('prd', 'DOC-P4-PRD-001', 'Real-time Collaborative Kanban & Sprint Planning Board', 'v2.0.0', 'Published',
        '{"filename":"PRD_Syncboard_Kanban_v2.0.pdf","file_path":null,"size_bytes":3250585,"size_label":"3.1 MB","mime_type":"application/pdf","notes":"Acceptance criteria papan Kanban, Board & List View, dan Sprint Analytics."}'),
    ('prd', 'DOC-P4-PRD-002', 'Project Documentation & Asset Repository Hub', 'v1.2.0', 'Published',
        '{"filename":"PRD_Documentation_Hub_v1.2.docx","file_path":null,"size_bytes":1677721,"size_label":"1.6 MB","mime_type":"application/vnd.openxmlformats-officedocument.wordprocessingml.document","notes":"User journey unggah dokumen, filter kategori, dan tracking versi."}'),
    ('prd', 'DOC-P4-PRD-003', 'Executive Portfolio Dashboard & SLA Reporting', 'v1.0.0', 'Published',
        '{"filename":"PRD_Portfolio_Analytics.pdf","file_path":null,"size_bytes":1468006,"size_label":"1.4 MB","mime_type":"application/pdf","notes":"Kebutuhan metrik KPI dan grafik Chart.js untuk manajemen."}'),

    -- ERD (2 items)
    ('erd', 'DOC-P4-ERD-001', 'Master SQL Server Schema, Partitioning & Foreign Keys', 'v3.0.1', 'Published',
        '{"filename":"ERD_SQLServer_Schema_v3.0.1.svg","file_path":null,"size_bytes":860160,"size_label":"840 KB","mime_type":"image/svg+xml","notes":"Skema relasi tabel utama db_sdnprojectmanagement termasuk RBAC dan Workspace."}'),
    ('erd', 'DOC-P4-ERD-002', 'Analytics Data Warehouse & Audit Log Tables', 'v1.2.0', 'Published',
        '{"filename":"ERD_Analytics_Audit_Schema.png","file_path":null,"size_bytes":1153433,"size_label":"1.1 MB","mime_type":"image/png","notes":"Struktur tabel log_services, log_models, dan metrik SLA."}'),

    -- Blueprint (2 items)
    ('blueprint', 'DOC-P4-BLU-001', 'Cloud Infrastructure, Multi-AZ Kubernetes & VPC Topology', 'v1.1.0', 'Published',
        '{"filename":"Blueprint_Cloud_MultiAZ.drawio.pdf","file_path":null,"size_bytes":4404019,"size_label":"4.2 MB","mime_type":"application/pdf","notes":"Diagram infrastruktur produksi, load balancer, dan topologi jaringan internal."}'),
    ('blueprint', 'DOC-P4-BLU-002', 'CI/CD Automated Deployment & Blue-Green Rollout', 'v1.0.0', 'Published',
        '{"filename":"Blueprint_CICD_Pipeline.drawio","file_path":null,"size_bytes":1887436,"size_label":"1.8 MB","mime_type":"application/octet-stream","notes":"Alur build, automated test, dan zero-downtime deployment."}'),

    -- Assets (2 items)
    ('assets', 'DOC-P4-AST-001', 'UI/UX Design System & Component Tokens', 'v1.0.0', 'Published',
        '{"filename":"Syncboard_UI_Kit_v1.0.zip","file_path":null,"size_bytes":13107200,"size_label":"12.5 MB","mime_type":"application/zip","notes":"Paket aset desain Bootstrap 5, palet warna, dan ikonografi standar Syncboard."}'),
    ('assets', 'DOC-P4-AST-002', 'Brand Icons, Badges & Kanban Illustrations Pack', 'v1.1.0', 'Published',
        '{"filename":"Syncboard_Icons_SVG_Pack.zip","file_path":null,"size_bytes":4718592,"size_label":"4.5 MB","mime_type":"application/zip","notes":"Kumpulan aset vektor SVG untuk dashboard dan modul workspace."}'),

    -- Other (2 items)
    ('other', 'DOC-P4-OTH-001', 'Release Launch Checklist & QA Sign-off Sheet', 'v1.0.0', 'Published',
        '{"filename":"QA_Launch_Checklist.xlsx","file_path":null,"size_bytes":524288,"size_label":"512 KB","mime_type":"application/vnd.openxmlformats-officedocument.spreadsheetml.sheet","notes":"Daftar periksa kesiapan rilis dan verifikasi QA."}'),
    ('other', 'DOC-P4-OTH-002', 'SOP Incident Response & Production Runbook', 'v1.0.0', 'Published',
        '{"filename":"SOP_Incident_Runbook.docx","file_path":null,"size_bytes":786432,"size_label":"768 KB","mime_type":"application/vnd.openxmlformats-officedocument.wordprocessingml.document","notes":"Panduan penanganan insiden produksi dan eskalasi tim on-call."}')
) AS d(doc_type, doc_code, title, latest_version, status, content_json)
INNER JOIN public.workspace_document_type dt ON dt.slug = d.doc_type
WHERE NOT EXISTS (
    SELECT 1 FROM public.workspace_documents existing WHERE existing.doc_code = d.doc_code
);
END $$;

DO $$
DECLARE
    v_nowVer TIMESTAMP(0) := CURRENT_TIMESTAMP;
    v_verUserId BIGINT := (SELECT id FROM public.users ORDER BY id ASC LIMIT 1);
BEGIN


INSERT INTO public.workspace_document_versions (
    document_id,
    version,
    changelog,
    snapshot_json,
    released_by,
    released_at,
    created_at,
    updated_at
)
SELECT
    doc.id, doc.latest_version, 'Initial baseline document seeded for project_id = 4.', doc.content_json, v_verUserId, v_nowVer, v_nowVer, v_nowVer
FROM public.workspace_documents doc
WHERE doc.doc_code LIKE 'DOC-P4-%'
  AND NOT EXISTS (
    SELECT 1
    FROM public.workspace_document_versions v
    WHERE v.document_id = doc.id
      AND v.version = doc.latest_version
);
END $$;
