-- ============================================================================
-- PostgreSQL (pgsql) Seed — Project, Tasks & Documentation:
--   SDN Project Management & Workspace Suite (based on TO DO KANBAN BOARD PROJECT.txt)
-- Database: db_sdnprojectmanagement
-- CATATAN : Hanya file skrip seed (TIDAK dieksekusi otomatis ke server prod).
-- ============================================================================

DO $$
DECLARE
    v_now TIMESTAMP(0) := CURRENT_TIMESTAMP;
    v_defaultUserId BIGINT;
BEGIN
v_defaultUserId := (SELECT id
                                    FROM     public.users
                                    ORDER BY id ASC LIMIT 1);
-- ============================================================================
-- 1. Seed Project: SDN Project Management (public.workspace_projects)
-- ============================================================================
IF NOT EXISTS (SELECT 1
               FROM   public.workspace_projects
               WHERE  code = 'PRJ-KBP') THEN
        INSERT  INTO public.workspace_projects (
            code,
            title,
            domain,
            description,
            overview_body,
            category,
            badge_class,
            icon,
            status,
            progress,
            priority,
            lead_user_id,
            start_date,
            due_date,
            created_at,
            updated_at
        )
        VALUES                              ('PRJ-KBP', 'SDN Project Management & Workspace Suite', 'sdnprojectmanagement.sdn.internal', 'Aplikasi manajemen proyek internal SDN berbasis Laravel 12 dengan 3-Tier Services Pipeline, Dual-Layer RBAC (App + Per-Project), Unified CMS Studio, Documentation Suite, SLA, Whiteboard, dan Dynamic GitHub Stream.', '<h2>Project Overview — SDN Project Management &amp; Workspace Suite</h2><p>Platform manajemen proyek &amp; dokumentasi internal dengan standar arsitektur <strong>ARXINO DMS</strong> (3-Tier Services Pipeline, Mandatory Observer + Auditable, dan Partial Async Views).</p><ul><li><strong>Dual-Layer Authorization:</strong> App RBAC (Spatie) + Per-Project RBAC (<code>workspace_project_model_has_role</code>, <code>workspace_project_role_has_permission</code>).</li><li><strong>Documentation &amp; Unified CMS Studio:</strong> BRD, PRD, FSD, ERD, Blueprints, Project Overview CMS, Threaded Comments, dan M2M Templates.</li><li><strong>Collaboration &amp; DevOps:</strong> Kanban Board, Timeline/Gantt, SLA Watchlist, Whiteboard, Optimistic Messages, dan Dynamic GitHub Stream.</li></ul>', 'Platform & Internal Tools', 'badge-portal', 'fa-solid fa-diagram-project', 'in-progress', 92, 'High', v_defaultUserId, '2026-08-01'::DATE, '2026-12-31'::DATE, v_now, v_now);
END IF;
END $$;

DO $$
DECLARE
    v_now2 TIMESTAMP(0) := CURRENT_TIMESTAMP;
    v_userId BIGINT;
    v_projectId BIGINT;
    v_pmRoleId BIGINT;
BEGIN
v_userId := (SELECT id
                             FROM     public.users
                             ORDER BY id ASC LIMIT 1);v_projectId := (SELECT id
                                FROM   public.workspace_projects
                                WHERE  code = 'PRJ-KBP');v_pmRoleId := (SELECT id
                               FROM     public.workspace_project_roles
                               WHERE    LOWER(name) = 'project manager'
                               ORDER BY id ASC);
IF v_pmRoleId IS NULL THEN
    v_pmRoleId := (SELECT id
                   FROM public.workspace_project_roles
                   ORDER BY id ASC
                   LIMIT 1);
END IF;

-- ============================================================================
-- 2. Seed Project Role Assignment (public.workspace_project_model_has_role)
-- ============================================================================
IF v_projectId IS NOT NULL
   AND v_userId IS NOT NULL
   AND v_pmRoleId IS NOT NULL
   AND to_regclass('public.workspace_project_model_has_role') IS NOT NULL
   AND NOT EXISTS (SELECT 1
                   FROM   public.workspace_project_model_has_role
                   WHERE  project_id = v_projectId
                          AND model_id = v_userId
                          AND model_type = 'App\Models\User') THEN
        INSERT  INTO public.workspace_project_model_has_role (
            project_role_id,
            project_id,
            model_type,
            model_id,
            availability_status,
            created_at,
            updated_at
        )
        VALUES                                            (v_pmRoleId, v_projectId, 'App\Models\User', v_userId, 'online', v_now2, v_now2);
END IF;
END $$;

DO $$
DECLARE
    v_now3 TIMESTAMP(0) := CURRENT_TIMESTAMP;
    v_projectIdSla BIGINT;
BEGIN
-- 3. Seed SLA Policies (public.workspace_project_sla_tier)
-- ============================================================================
v_projectIdSla := (SELECT id
                                   FROM   public.workspace_projects
                                   WHERE  code = 'PRJ-KBP');
IF v_projectIdSla IS NOT NULL THEN
        INSERT INTO public.workspace_project_sla_tier (
            project_id,
            priority,
            target_hours,
            at_risk_threshold_hours,
            target_compliance_pct,
            created_at,
            updated_at
        )
        SELECT v_projectIdSla, s.priority, s.target_hours, s.at_risk_threshold_hours, s.compliance_pct, v_now3, v_now3
        FROM   (VALUES ('Urgent', 24, 6, 98.00), ('High', 72, 16, 95.00), ('Medium', 168, 24, 90.00), ('Normal', 336, 48, 85.00)) AS s(priority, target_hours, at_risk_threshold_hours, compliance_pct)
        WHERE  NOT EXISTS (SELECT 1
                           FROM   public.workspace_project_sla_tier AS p
                           WHERE  p.project_id = v_projectIdSla
                                  AND p.priority = s.priority);
END IF;
END $$;

DO $$
DECLARE
    v_now4 TIMESTAMP(0) := CURRENT_TIMESTAMP;
    v_userIdTask BIGINT;
    v_projectIdTask BIGINT;
BEGIN
-- 4. Seed Tasks dari TO DO KANBAN BOARD PROJECT (public.workspace_project_tasks)
-- ============================================================================
v_userIdTask := (SELECT id
                                 FROM     public.users
                                 ORDER BY id ASC LIMIT 1);v_projectIdTask := (SELECT id
                                    FROM   public.workspace_projects
                                    WHERE  code = 'PRJ-KBP');
IF v_projectIdTask IS NOT NULL THEN
        INSERT INTO public.workspace_project_tasks (
            project_id,
            task_code,
            title,
            description,
            status,
            priority,
            assignee_id,
            estimate_hours,
            due_date,
            progress,
            sort_order,
            created_at,
            updated_at
        )
        SELECT v_projectIdTask, t.task_code, t.title, t.description, t.status, t.priority, v_userIdTask, t.est_hours, t.due_date, t.progress, t.sort_order, v_now4, v_now4
        FROM   (VALUES ('KBP-01', 'Unified Layouts Sidebar, Splash Screen & Modular CSS', 'Menyatukan sidebar/navigasi ke layouts/partials, splash screen animasi tirai + stuck fallback, ikon sdn.png, dan pemisahan style.css menjadi parsial.', 'completed', 'Medium', 12.0, '2026-08-20'::DATE, 100, 1), ('KBP-02', 'Authentication Suite (Login Tirai, OTP, Lupa Password & LDAP)', 'Implementasi Login, OTP Verification, Forgot Password 3 tahap dengan animasi tirai dan integrasi Active Directory v_sdn.id.', 'completed', 'High', 16.0, '2026-09-01'::DATE, 100, 2), ('KBP-03', 'Kanban Project, Kanban Task, Calendar/Gantt Drilldown & Category Status', 'Pengelolaan proyek & task, modal breakdown calendar/timeline, scroll horizontal toolbar, category status, serta pemisahan tab async dengan URL sync.', 'completed', 'High', 24.0, '2026-09-20'::DATE, 100, 3), ('KBP-04', 'Module SLA Policies, Optimistic Messages & Whiteboard (workspace_boards)', 'Implementasi dashboard & policy SLA per proyek/prioritas, fitur Messages antar anggota, dan papan tulis Whiteboard dengan tautan proyek/task.', 'completed', 'High', 22.0, '2026-10-05'::DATE, 100, 4), ('KBP-05', 'Documentation Suite (BRD, FSD, PRD, ERD, Blueprints & Tracking Version)', 'Repository dokumen kategori terstruktur, tracking revisi semantik (Matrix & Tree), serta pemisahan view & edit dokumen.', 'completed', 'High', 20.0, '2026-10-20'::DATE, 100, 5), ('KBP-06', 'Dynamic GitHub Stream & Konfigurasi Repo per Proyek', 'Integrasi GitHub REST API v3 (commits, branches, events, compare diff, contributors), caching, dan konfigurasi terenkripsi workspace_project_github_configs.', 'completed', 'High', 18.0, '2026-11-05'::DATE, 100, 6), ('KBP-07', 'Dual-Layer RBAC (App Spatie + Per-Project RBAC & Active Auth Matrix)', 'Implementasi v_canPermissionInProject, middleware project.can, pemisahan pesan 403 [Autorisasi Aplikasi] vs [Autorisasi Project], serta Active Auth Matrix.', 'completed', 'Urgent', 28.0, '2026-11-20'::DATE, 100, 7), ('KBP-08', 'Unified CMS Studio, M2M Templates & FK doc_type', 'Pembuatan Unified CMS Studio (/workspace/cms/{doc_source}/{doc_type}), relasi M2M workspace_document_type <-> workspace_cms_templates, dan konversi doc_type FK.', 'completed', 'Urgent', 24.0, '2026-12-05'::DATE, 100, 8), ('KBP-09', 'Project Overview CMS & Global Threaded Document Comments', 'Integrasi tab Overview proyek ke Unified CMS Studio (/workspace/cms/projects/overview) serta sidebar komentar global bertingkat (async per box).', 'completed', 'High', 16.0, '2026-12-12'::DATE, 100, 9), ('KBP-10', 'Konsolidasi workspace_project_model_has_role & 2-Gate Doc Auth', 'Konsolidasi workspace_project_members ke workspace_project_model_has_role, standarisasi workspace_project_role_has_permission, dan grouping project di Documentation.', 'completed', 'Urgent', 18.0, '2026-12-16'::DATE, 100, 10), ('KBP-11', 'Master Project RBAC Suite di App Master', 'Pembuatan menu & CRUD Master Project Role (+ createrolepermission per card), Project Module, Project Permission (Format Builder), dan Project Auth Matrix.', 'completed', 'High', 20.0, '2026-12-17'::DATE, 100, 11), ('KBP-12', 'Modal Analisis Dampak Hapus Proyek & Cascade Observer', 'Menampilkan modal ringkasan dampak CASCADE & SET NULL sebelum hapus proyek serta pelepasan FK workspace_project_boards & workspace_messages di WorkspaceProjectObserver.', 'completed', 'High', 10.0, '2026-12-17'::DATE, 100, 12), ('KBP-13', 'Eksekusi DDL/Seed di SQL Server & Verifikasi UAT End-to-End', 'Menjalankan seluruh skrip DDL/Seed terurut di database/sql/sql_server/01..05 secara manual dan menguji alur 2-Gate Authorization pada role non-admin.', 'review', 'Urgent', 8.0, '2026-12-22'::DATE, 80, 13), ('KBP-14', 'Cleanup Tabel Legacy Pasca Migrasi Database', 'Drop tabel lama workspace_project_members, workspace_documents_template, dan workspace_project_role_has_permissions setelah seluruh data dipastikan termigrasi.', 'todo', 'Medium', 4.0, '2026-12-28'::DATE, 0, 14)) AS t(task_code, title, description, status, priority, est_hours, due_date, progress, sort_order)
        WHERE  NOT EXISTS (SELECT 1
                           FROM   public.workspace_project_tasks AS existing
                           WHERE  existing.task_code = t.task_code);
END IF;
END $$;

DO $$
DECLARE
    v_now5 TIMESTAMP(0) := CURRENT_TIMESTAMP;
    v_userIdDoc BIGINT;
    v_projectIdDoc BIGINT;
    v_brdTypeId BIGINT;
    v_fsdTypeId BIGINT;
BEGIN
-- 5. Seed Documentation (public.workspace_documents & workspace_document_versions)
-- ============================================================================
v_userIdDoc := (SELECT id
                                FROM     public.users
                                ORDER BY id ASC LIMIT 1);v_projectIdDoc := (SELECT id
                                   FROM   public.workspace_projects
                                   WHERE  code = 'PRJ-KBP');v_brdTypeId := (SELECT id
                                FROM   public.workspace_document_type
                                WHERE  slug = 'brd');v_fsdTypeId := (SELECT id
                                FROM   public.workspace_document_type
                                WHERE  slug = 'fsd');
IF v_projectIdDoc IS NOT NULL
   AND v_brdTypeId IS NOT NULL
   AND NOT EXISTS (SELECT 1
                   FROM   public.workspace_documents
                   WHERE  doc_code = 'BRD-KBP-01') THEN
        INSERT  INTO public.workspace_documents (
            project_id,
            doc_type,
            doc_code,
            title,
            latest_version,
            status,
            content_mode,
            content_body,
            author_id,
            created_at,
            updated_at
        )
        VALUES                               (v_projectIdDoc, v_brdTypeId, 'BRD-KBP-01', 'BRD SDN Project Management, Dual-Layer RBAC & Documentation Suite', 'v1.0.0', 'Published', 'cms', '<h1>BRD SDN Project Management</h1><p>Dokumen kebutuhan bisnis untuk pengelolaan proyek, task Kanban, SLA, Whiteboard, GitHub Stream, serta tata kelola akses 2-Gate (App RBAC + Project RBAC).</p>', v_userIdDoc, v_now5, v_now5);
END IF;
IF v_projectIdDoc IS NOT NULL
   AND v_fsdTypeId IS NOT NULL
   AND NOT EXISTS (SELECT 1
                   FROM   public.workspace_documents
                   WHERE  doc_code = 'FSD-KBP-01') THEN
        INSERT  INTO public.workspace_documents (
            project_id,
            doc_type,
            doc_code,
            title,
            latest_version,
            status,
            content_mode,
            content_body,
            author_id,
            created_at,
            updated_at
        )
        VALUES                               (v_projectIdDoc, v_fsdTypeId, 'FSD-KBP-01', 'FSD Arsitektur 19 Tabel Workspace, Unified CMS & Master Project RBAC', 'v1.0.0', 'Published', 'cms', '<h1>FSD Arsitektur Workspace</h1><p>Spesifikasi teknis 19 tabel aktif Workspace, 3-Tier Services Pipeline, Observer + Auditable, M2M CMS Templates, dan Master Project RBAC.</p>', v_userIdDoc, v_now5, v_now5);
END IF;
INSERT INTO public.workspace_document_versions (
    document_id,
    version,
    changelog,
    released_by,
    released_at
)
SELECT d.id, d.latest_version, 'Initial release dokumentasi proyek SDN Project Management.', v_userIdDoc, v_now5
FROM   public.workspace_documents AS d
WHERE  d.doc_code IN ('BRD-KBP-01', 'FSD-KBP-01')
       AND NOT EXISTS (SELECT 1
                       FROM   public.workspace_document_versions AS v
                       WHERE  v.document_id = d.id
                              AND v.version = d.latest_version);
END $$;
