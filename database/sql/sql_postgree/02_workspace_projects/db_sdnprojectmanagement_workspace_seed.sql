-- ============================================================================
-- PostgreSQL (pgsql) Seed — Data Awal Proyek & Task Workspace (Wave 2B)
-- Database: db_sdnprojectmanagement
-- CATATAN : Hanya file skrip seed (TIDAK dieksekusi otomatis ke server).
--           Jalankan manual di SSMS setelah db_sdnprojectmanagement_workspace_ddl.sql.
-- ============================================================================

DO $$
DECLARE
    v_now TIMESTAMP(0) := CURRENT_TIMESTAMP;
    v_defaultUserId BIGINT := (SELECT id FROM public.users ORDER BY id ASC LIMIT 1);
BEGIN


-- 1. Seed Proyek Awal (mengacu pada mockup DEFAULT_PROJECTS)
INSERT INTO public.workspace_projects (code, title, domain, description, category, badge_class, icon, status, progress, priority, lead_user_id, start_date, due_date, created_at, updated_at)
SELECT p.code, p.title, p.domain, p.description, p.category, p.badge_class, p.icon, p.status, p.progress, p.priority, v_defaultUserId, p.start_date, p.due_date, v_now, v_now
FROM (VALUES
    ('PRJ-MID', 'Middleware Project',      'api.sdn-middleware.internal',  'Core RESTful API architecture, authorization gate, dan microservices.',         'E-Commerce / API',    'badge-ecommerce', 'fa-solid fa-bag-shopping',  'in-progress', 50, 'High',   '2026-09-05'::DATE, '2026-11-15'::DATE),
    ('PRJ-MOB', 'Mobile CRM Application',  'api-mobile.enterprise.internal', 'Aplikasi mobile Flutter untuk tim lapangan dengan sinkronisasi offline.',         'Mobile Application',  'badge-company',   'fa-solid fa-mobile-screen', 'todo',        33, 'High',   '2026-09-01'::DATE, '2027-01-15'::DATE),
    ('PRJ-LND', 'Landing Page Campaign',   'promo.campaign.io',            'Halaman landing promosi Q4 dengan lead capture dan analytics tracking.',         'Marketing Campaign',  'badge-landing',   'fa-solid fa-bullhorn',      'review',      75, 'Medium', '2026-09-10'::DATE, '2026-10-30'::DATE),
    ('PRJ-CMP', 'Company Website',         'www.sdn-enterprise.id',        'Redesign portal korporat, design system token, dan halaman investor relations.',   'Corporate Web',       'badge-company',   'fa-solid fa-globe',         'completed',  100, 'Normal', '2026-08-01'::DATE, '2026-09-25'::DATE),
    ('PRJ-ANL', 'Internal Analytics Tool', 'telemetry.sdn.internal',       'Dashboard pemantauan metrik server, traffic API, dan audit log terpusat.',       'DevOps & Data',       'badge-ecommerce', 'fa-solid fa-chart-line',    'in-progress', 60, 'Urgent', '2026-09-15'::DATE, '2026-12-01'::DATE)
) AS p(code, title, domain, description, category, badge_class, icon, status, progress, priority, start_date, due_date)
WHERE NOT EXISTS (
    SELECT 1 FROM public.workspace_projects existing WHERE existing.code = p.code
);
END $$;

DO $$
DECLARE
    v_now2 TIMESTAMP(0) := CURRENT_TIMESTAMP;
    v_userId BIGINT := (SELECT id FROM public.users ORDER BY id ASC LIMIT 1);
BEGIN


INSERT INTO public.workspace_project_tasks (project_id, task_code, title, description, status, priority, assignee_id, estimate_hours, due_date, progress, sort_order, created_at, updated_at)
SELECT prj.id, t.task_code, t.title, t.description, t.status, t.priority, v_userId, t.estimate_hours, t.due_date, t.progress, t.sort_order, v_now2, v_now2
FROM (VALUES
    ('PRJ-MID', 'MID-101', 'Setup Microservices API Gateway Router', 'Reverse proxy, circuit breaker, dan routing dinamis.',     'completed',   'High',   16.0, '2026-10-10'::DATE, 100, 1),
    ('PRJ-MID', 'MID-102', 'OAuth2 & JWT Authorization Module',      'RBAC token signing dan rotasi refresh token.',           'completed',   'Urgent', 24.0, '2026-10-15'::DATE, 100, 2),
    ('PRJ-MID', 'MID-103', 'Live Telemetry & Log Ingestion',         'Stream processing untuk metrik dan audit log pipeline.',   'in-progress', 'High',   32.0, '2026-11-12'::DATE,  65, 3),
    ('PRJ-MID', 'MID-104', 'Redis Cache & Rate Limiting Engine',     'Sliding window rate limiter pada API gateway.',          'review',      'Medium', 18.0, '2026-11-20'::DATE,  90, 4),
    ('PRJ-MOB', 'MOB-201', 'Flutter Core Engine & State Setup',      'Inisialisasi arsitektur state dan base routing mobile.', 'completed',   'High',   20.0, '2026-10-10'::DATE, 100, 1),
    ('PRJ-MOB', 'MOB-202', 'Biometric Auth Gate (FaceID)',           'Integrasi keamanan biometrik lokal untuk akses agen.',   'in-progress', 'Urgent', 28.0, '2026-11-05'::DATE,  50, 2),
    ('PRJ-MOB', 'MOB-203', 'Offline SQLite Sync Engine',             'Antrean sinkronisasi delta saat perangkat kembali online.', 'todo',       'High',   35.0, '2026-12-12'::DATE,   0, 3),
    ('PRJ-LND', 'LND-301', 'Hero Banner & Lead Capture Form',        'Optimasi konversi form dan integrasi CRM webhook.',      'review',      'Medium', 14.0, '2026-10-25'::DATE,  85, 1),
    ('PRJ-CMP', 'CMP-401', 'Design System & Token Architecture',     'Standarisasi palet warna, tipografi, dan komponen UI.',  'completed',   'Normal', 16.0, '2026-09-20'::DATE, 100, 1),
    ('PRJ-ANL', 'ANL-501', 'Telemetry Alerting & SLA Threshold',     'Deteksi anomali latency server dan notifikasi darurat.', 'in-progress', 'Urgent', 24.0, '2026-11-28'::DATE,  60, 1)
) AS t(proj_code, task_code, title, description, status, priority, estimate_hours, due_date, progress, sort_order)
INNER JOIN public.workspace_projects prj ON prj.code = t.proj_code
WHERE NOT EXISTS (
    SELECT 1 FROM public.workspace_project_tasks existing WHERE existing.task_code = t.task_code
);
END $$;
