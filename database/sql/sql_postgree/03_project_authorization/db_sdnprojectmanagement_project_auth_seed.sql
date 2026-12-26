-- ============================================================================
-- PostgreSQL (pgsql) Seed — Project-Level Workspace Authorization (11 Modules)
-- Database: db_sdnprojectmanagement
-- CATATAN : Hanya file skrip SQL (TIDAK dieksekusi otomatis ke server).
--           Jalankan manual di SSMS setelah db_sdnprojectmanagement_project_auth_ddl.sql.
-- ============================================================================

DO $$
DECLARE
    v_now TIMESTAMP(0) := CURRENT_TIMESTAMP;
BEGIN

-- 1. Seed 11 Master Project Modules (sesuai tab navigasi Kanban Task)
INSERT INTO public.workspace_project_module (slug, name, icon, description, sort_order, is_active, created_at, updated_at)
SELECT m.slug, m.name, m.icon, m.description, m.sort_order, TRUE, v_now, v_now
FROM (VALUES
    ('kanban-board',         'Kanban Board',         'fa-solid fa-table-columns text-primary',  'Papan Kanban utama untuk pengelolaan task proyek.',               1),
    ('board-list-view',      'Board & List View',    'fa-solid fa-list-check text-info',        'Tampilan grid kartu & tabel terstruktur daftar task.',          2),
    ('portofolio-dashboard', 'Portofolio Dashboard', 'fa-solid fa-chart-pie text-primary',      'Ringkasan metrik dan analitik portofolio proyek.',              3),
    ('sprint-analytics',     'Sprint Analytics',     'fa-solid fa-gauge-high text-success',     'Grafik effort, velocity, dan beban kerja assignee.',            4),
    ('calendar-timeline',    'Calendar & Timeline',  'fa-regular fa-calendar-days text-info',   'Kalender jadwal dan timeline Gantt proyek.',                    5),
    ('documentation',        'Documentation',        'fa-regular fa-folder-open text-warning',  'Repositori dokumen BRD, FSD, PRD, ERD, dan Blueprint proyek.',  6),
    ('teams',                'Teams',                'fa-solid fa-users text-primary',          'Manajemen anggota tim dan peran di dalam proyek.',              7),
    ('board-whiteboard',     'Board Whiteboard',     'fa-solid fa-chalkboard-user text-primary','Kanvas whiteboard kolaboratif dan daftar board proyek.',        8),
    ('setting',              'Setting',              'fa-solid fa-gear text-secondary',         'Informasi konfigurasi dan pengaturan proyek.',                    9),
    ('github-stream',        'GitHub Stream',        'fa-brands fa-github text-dark',           'Stream aktivitas commit, branch, dan sinkronisasi GitHub.',    10),
    ('overview',             'Overview',             'fa-solid fa-circle-info text-warning',    'Ringkasan umum informasi dan progres proyek.',                 11)
) AS m(slug, name, icon, description, sort_order)
WHERE NOT EXISTS (
    SELECT 1 FROM public.workspace_project_module existing WHERE existing.slug = m.slug
);
END $$;

DO $$
DECLARE
    v_now2 TIMESTAMP(0) := CURRENT_TIMESTAMP;
BEGIN

-- 2. Seed Master Project Permissions per Module
INSERT INTO public.workspace_project_permissions (project_module_id, slug, name, group_name, description, created_at, updated_at)
SELECT mod.id, p.slug, p.name, mod.name, p.description, v_now2, v_now2
FROM (VALUES
    ('kanban-board',         'kanban-board.view',         'Lihat Kanban Board',             'Melihat papan Kanban task proyek.'),
    ('kanban-board',         'kanban-board.create',       'Buat Task Baru',                 'Menambahkan task baru di Kanban Board.'),
    ('kanban-board',         'kanban-board.update',       'Ubah Detail Task',               'Mengubah informasi, prioritas, assignee, dan checklist task.'),
    ('kanban-board',         'kanban-board.move_status',  'Pindah Status Task',             'Memindahkan status task (Drag & Drop / Dropdown status).'),
    ('kanban-board',         'kanban-board.delete',       'Hapus Task',                     'Menghapus task dari proyek.'),
    ('board-list-view',      'board-list.view',           'Lihat Board & List View',        'Mengakses tab Board & List View pada proyek.'),
    ('portofolio-dashboard', 'dashboard.view',            'Lihat Portofolio Dashboard',     'Mengakses tab Portofolio Dashboard proyek.'),
    ('sprint-analytics',     'sprint-analytics.view',     'Lihat Sprint Analytics',         'Mengakses tab Sprint Analytics proyek.'),
    ('calendar-timeline',    'calendar-timeline.view',    'Lihat Calendar & Timeline',      'Mengakses tab Calendar & Timeline proyek.'),
    ('calendar-timeline',    'calendar-timeline.schedule','Ubah Jadwal / Timeline Task',    'Mengubah tanggal mulai, tenggat, atau prioritas di Timeline.'),
    ('documentation',        'documentation.view',        'Lihat Dokumen Proyek',           'Mengakses tab Documentation dan mengunduh dokumen.'),
    ('documentation',        'documentation.upload',      'Upload / Edit Dokumen',          'Mengunggah dan memperbarui dokumen proyek (BRD, FSD, PRD, ERD, Blueprint).'),
    ('documentation',        'documentation.delete',      'Hapus Dokumen',                  'Menghapus dokumen dari repositori proyek.'),
    ('documentation',        'documentation.comment.view',   'Lihat Komentar Dokumen',        'Melihat diskusi dan komentar pada dokumen proyek.'),
    ('documentation',        'documentation.comment.create', 'Tambah Komentar Dokumen',       'Menulis dan membalas komentar pada dokumen proyek.'),
    ('documentation',        'documentation.comment.manage', 'Kelola Komentar Dokumen',       'Menandai resolved/reopen atau memoderasi komentar dokumen.'),
    ('teams',                'teams.view',                'Lihat Anggota Tim',              'Mengakses tab Teams dan melihat daftar anggota proyek.'),
    ('teams',                'teams.manage',              'Kelola Anggota Tim',             'Menambah, mengubah role, atau menghapus anggota tim proyek.'),
    ('board-whiteboard',     'board-whiteboard.view',     'Lihat Board Whiteboard',         'Mengakses tab Board (Whiteboard) dan membuka board proyek.'),
    ('board-whiteboard',     'board-whiteboard.manage',   'Kelola Whiteboard',              'Membuat, menggambar, menyimpan, dan menghapus whiteboard proyek.'),
    ('setting',              'setting.view',              'Lihat Setting Proyek',           'Mengakses tab Setting proyek.'),
    ('setting',              'setting.manage',            'Kelola Setting Proyek',          'Mengubah konfigurasi dan pengaturan proyek.'),
    ('github-stream',        'github-stream.view',        'Lihat GitHub Stream',            'Mengakses tab GitHub Stream proyek.'),
    ('github-stream',        'github-stream.sync',        'Sinkronisasi GitHub Stream',     'Melakukan sinkronisasi stream repository GitHub proyek.'),
    ('overview',             'overview.view',             'Lihat Overview Proyek',          'Mengakses tab Overview ringkasan proyek.')
) AS p(mod_slug, slug, name, description)
INNER JOIN public.workspace_project_module mod ON mod.slug = p.mod_slug
WHERE NOT EXISTS (
    SELECT 1 FROM public.workspace_project_permissions existing WHERE existing.slug = p.slug
);
END $$;

-- Project Lead & Project Manager: Semua izin
INSERT INTO public.workspace_project_role_has_permission (project_role_id, project_permission_id)
SELECT r.id, p.id
FROM public.workspace_project_roles r
CROSS JOIN public.workspace_project_permissions p
WHERE r.name IN ('Project Lead', 'Project Manager')
  AND NOT EXISTS (
      SELECT 1 FROM public.workspace_project_role_has_permission x
      WHERE x.project_role_id = r.id AND x.project_permission_id = p.id
  );

INSERT INTO public.workspace_project_role_has_permission (project_role_id, project_permission_id)
SELECT r.id, p.id
FROM public.workspace_project_roles r
INNER JOIN public.workspace_project_permissions p
    ON p.slug IN (
        'kanban-board.view', 'kanban-board.create', 'kanban-board.update', 'kanban-board.move_status',
        'board-list.view', 'dashboard.view', 'sprint-analytics.view',
        'calendar-timeline.view', 'calendar-timeline.schedule',
        'documentation.view', 'documentation.upload', 'documentation.comment.view', 'documentation.comment.create',
        'teams.view',
        'board-whiteboard.view', 'board-whiteboard.manage',
        'setting.view',
        'github-stream.view', 'github-stream.sync',
        'overview.view'
    )
WHERE r.name IN ('Lead Backend', 'Frontend Developer', 'Fullstack Developer', 'UI/UX Designer', 'DevOps Engineer')
  AND NOT EXISTS (
      SELECT 1 FROM public.workspace_project_role_has_permission x
      WHERE x.project_role_id = r.id AND x.project_permission_id = p.id
  );

INSERT INTO public.workspace_project_role_has_permission (project_role_id, project_permission_id)
SELECT r.id, p.id
FROM public.workspace_project_roles r
INNER JOIN public.workspace_project_permissions p
    ON p.slug IN (
        'kanban-board.view', 'kanban-board.create', 'kanban-board.update', 'kanban-board.move_status',
        'board-list.view', 'dashboard.view', 'sprint-analytics.view',
        'calendar-timeline.view',
        'documentation.view', 'documentation.upload', 'documentation.comment.view', 'documentation.comment.create',
        'teams.view', 'board-whiteboard.view', 'setting.view', 'github-stream.view', 'overview.view'
    )
WHERE r.name = 'QA Engineer'
  AND NOT EXISTS (
      SELECT 1 FROM public.workspace_project_role_has_permission x
      WHERE x.project_role_id = r.id AND x.project_permission_id = p.id
  );

DO $$
BEGIN
IF to_regclass('public.workspace_project_members') IS NOT NULL THEN
    IF EXISTS (SELECT 1 FROM information_schema.columns WHERE table_schema = 'public' AND table_name = 'workspace_project_members' AND column_name = 'project_role_id') THEN
        UPDATE m
        SET m.project_role_id = r.id
        FROM public.workspace_project_members m
        INNER JOIN public.workspace_project_roles r
            ON LOWER(LTRIM(RTRIM(m.project_role))) = LOWER(LTRIM(RTRIM(r.name)))
        WHERE m.project_role_id IS NULL;
END IF;
    INSERT INTO public.workspace_project_model_has_role (project_role_id, project_id, model_type, model_id, availability_status, created_at, updated_at)
    SELECT
        r.id, m.project_id, 'App\Models\User', m.user_id, COALESCE(NULLIF(LTRIM(RTRIM(m.availability_status)), ''), 'Available'), COALESCE(m.created_at, CURRENT_TIMESTAMP), COALESCE(m.updated_at, CURRENT_TIMESTAMP)
    FROM public.workspace_project_members m
    INNER JOIN public.workspace_project_roles r
        ON (EXISTS (SELECT 1 FROM information_schema.columns WHERE table_schema = 'public' AND table_name = 'workspace_project_members' AND column_name = 'project_role_id') AND m.project_role_id = r.id)
        OR LOWER(LTRIM(RTRIM(m.project_role))) = LOWER(LTRIM(RTRIM(r.name)))
    WHERE m.project_id IS NOT NULL
      AND m.user_id IS NOT NULL
      AND NOT EXISTS (
          SELECT 1 FROM public.workspace_project_model_has_role mhr
          WHERE mhr.project_id = m.project_id
            AND mhr.model_id = m.user_id
            AND mhr.model_type = 'App\Models\User'
      );
END IF;
END $$;
