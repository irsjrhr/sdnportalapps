-- ============================================================================
-- PostgreSQL (pgsql) Seed — Project & Tasks:
--   SDN HRIS & Presensi Enterprise (based on C:\xampp\htdocs\My_Script\hris)
-- Database: db_sdnprojectmanagement
-- CATATAN : Hanya file skrip seed (TIDAK dieksekusi otomatis ke server prod).
-- ============================================================================

DO $$
DECLARE
    v_now TIMESTAMP(0) := CURRENT_TIMESTAMP;
    v_defaultUserId BIGINT := (SELECT id FROM public.users ORDER BY id ASC LIMIT 1);
BEGIN


-- ============================================================================
-- 1. Seed Project: SDN HRIS & Presensi Enterprise (public.workspace_projects)
-- ============================================================================
IF NOT EXISTS (SELECT 1 FROM public.workspace_projects WHERE code = 'PRJ-HRIS') THEN
    INSERT INTO public.workspace_projects (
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
    VALUES ('PRJ-HRIS', 'SDN HRIS & Presensi Enterprise', 'hris.sdn.id', 'Sistem Informasi SDM Terintegrasi (Laravel 10 + Sanctum + Spatie RBAC) mencakup Manajemen Karyawan, Presensi Biometrik (Face Recognition & Mesin Fingerprint ADMS/Fingerspot), Cuti/Izin/Lembur, Payroll/BPJS/PPh21, KPI, Pelatihan, Tracking Kunjungan, serta Auto-Updater.', '<h2>Project Overview — SDN HRIS &amp; Presensi Enterprise</h2><p>Platform manajemen SDM dan presensi terpusat berbasis <strong>Laravel 10</strong>, <strong>Laravel Sanctum</strong>, dan <strong>Spatie Permission</strong> dengan integrasi perangkat biometrik dan layanan cloud.</p><ul><li><strong>Core HR &amp; Payroll:</strong> Master cabang/departemen/jabatan, kontrak karyawan, gaji pokok, tunjangan, BPJS Kesehatan/Ketenagakerjaan, PPh21, pinjaman, dan slip gaji reguler/harian.</li><li><strong>Biometric &amp; Attendance:</strong> Face recognition presensi, ADMS <code>/api/iclock/cdata</code> &amp; <code>getrequest</code>, mesin fingerprint (Revo/Fingerspot), tracking GPS kunjungan &amp; presensi.</li><li><strong>Platform Services:</strong> Microsoft OAuth SSO, WhatsApp Gateway, AWS S3 Media Storage, Export Excel/PDF, dan layanan Auto-Updater aplikasi.</li></ul>', 'HRIS & Operasional', 'badge-erp', 'fa-solid fa-users-gear', 'in-progress', 85, 'High', v_defaultUserId, '2026-01-01'::DATE, '2026-12-31'::DATE, v_now, v_now);
END IF;
END $$;

DO $$
DECLARE
    v_now2 TIMESTAMP(0) := CURRENT_TIMESTAMP;
    v_userId BIGINT := (SELECT id FROM public.users ORDER BY id ASC LIMIT 1);
    v_projectId BIGINT;
    v_pmRoleId BIGINT;
BEGIN


v_projectId := (SELECT id FROM public.workspace_projects WHERE code = 'PRJ-HRIS');
v_pmRoleId := (
    SELECT id FROM public.workspace_project_roles
    WHERE LOWER(name) = 'project manager'
    ORDER BY id ASC
);
IF v_pmRoleId IS NULL THEN
    v_pmRoleId := (SELECT id FROM public.workspace_project_roles ORDER BY id ASC LIMIT 1);
END IF;

-- ============================================================================
-- 2. Seed Project Role Assignment (public.workspace_project_model_has_role)
-- ============================================================================
IF v_projectId IS NOT NULL AND v_userId IS NOT NULL AND v_pmRoleId IS NOT NULL
   AND to_regclass('public.workspace_project_model_has_role') IS NOT NULL
   AND NOT EXISTS (
       SELECT 1 FROM public.workspace_project_model_has_role
       WHERE project_id = v_projectId AND model_id = v_userId AND model_type = 'App\Models\User'
   ) THEN
    INSERT INTO public.workspace_project_model_has_role (
        project_role_id, project_id, model_type, model_id, availability_status, created_at, updated_at
    )
    VALUES (v_pmRoleId, v_projectId, 'App\Models\User', v_userId, 'online', v_now2, v_now2);
END IF;
END $$;

DO $$
DECLARE
    v_now3 TIMESTAMP(0) := CURRENT_TIMESTAMP;
    v_projectIdSla BIGINT;
BEGIN
-- 3. Seed SLA Policies (public.workspace_project_sla_tier)
-- ============================================================================

v_projectIdSla := (SELECT id FROM public.workspace_projects WHERE code = 'PRJ-HRIS');
IF v_projectIdSla IS NOT NULL
   AND to_regclass('public.workspace_project_sla_tier') IS NOT NULL THEN
    INSERT INTO public.workspace_project_sla_tier (project_id, priority, target_hours, at_risk_threshold_hours, target_compliance_pct, created_at, updated_at)
    SELECT v_projectIdSla, s.priority, s.target_hours, s.at_risk_hours, s.compliance_pct, v_now3, v_now3
    FROM (VALUES
        ('Urgent', 24,  6,  98.00),
        ('High',   72,  16, 95.00),
        ('Medium', 168, 24, 90.00),
        ('Normal', 336, 48, 85.00)
    ) AS s(priority, target_hours, at_risk_hours, compliance_pct)
    WHERE NOT EXISTS (
        SELECT 1 FROM public.workspace_project_sla_tier p
        WHERE p.project_id = v_projectIdSla AND p.priority = s.priority
    );
END IF;
END $$;

DO $$
DECLARE
    v_now4 TIMESTAMP(0) := CURRENT_TIMESTAMP;
    v_userIdTask BIGINT := (SELECT id FROM public.users ORDER BY id ASC LIMIT 1);
    v_projectIdTask BIGINT;
BEGIN
-- 4. Seed Tasks HRIS (public.workspace_project_tasks)
-- ============================================================================


v_projectIdTask := (SELECT id FROM public.workspace_projects WHERE code = 'PRJ-HRIS');
IF v_projectIdTask IS NOT NULL THEN
    INSERT INTO public.workspace_project_tasks (
        project_id, task_code, title, description, status, priority, assignee_id, estimate_hours, due_date, progress, sort_order, created_at, updated_at
    )
    SELECT v_projectIdTask, t.task_code, t.title, t.description, t.status, t.priority, v_userIdTask, t.est_hours, t.due_date, t.progress, t.sort_order, v_now4, v_now4
    FROM (VALUES
        ('HRIS-01', 'Autentikasi Multi-Channel, Microsoft OAuth SSO & Login Log',
            'Implementasi login desktop/mobile (Jenssegers Agent), MicrosoftOAuthController (/auth/microsoft), UserloginlogController, dan proteksi API via Laravel Sanctum.',
            'completed', 'High', 16.0, '2026-02-15'::DATE, 100, 1),
        ('HRIS-02', 'Manajemen RBAC: Role, Permission & Permission Group',
            'Pengelolaan hak akses granular berbasis Spatie Laravel Permission melalui RoleController, PermissionController, dan Permission_groupController.',
            'completed', 'High', 12.0, '2026-02-28'::DATE, 100, 2),
        ('HRIS-03', 'Master Organisasi: Cabang, Departemen, Jabatan, Grup & Hari Libur',
            'Pengembangan master data CabangController, DepartemenController, JabatanController, GrupController, StatuskaryawanController, StatuskawinController, dan HariliburController.',
            'completed', 'Medium', 18.0, '2026-03-15'::DATE, 100, 3),
        ('HRIS-04', 'Manajemen Karyawan, Kontrak, Approval & Catatan Aktivitas',
            'CRUD data karyawan, kontrak kerja, alur approval karyawan (KaryawanApprovalController), catatan & aktivitas karyawan melalui KaryawanController dan KontrakController.',
            'completed', 'Urgent', 24.0, '2026-04-01'::DATE, 100, 4),
        ('HRIS-05', 'Presensi Face Recognition & Manajemen Foto Wajah',
            'Modul absensi wajah publik (/facerecognition-presensi) via FacerecognitionpresensiController, registrasi wajah FacerecognitionController, dan pembersihan foto BersihkanfotoController.',
            'completed', 'Urgent', 26.0, '2026-04-20'::DATE, 100, 5),
        ('HRIS-06', 'Integrasi Mesin Fingerprint ADMS & Fingerspot Revo',
            'Implementasi endpoint receiver ADMS (/api/iclock/cdata, /api/iclock/getrequest, /api/rawdump) pada AdmsController, /api/presensi/receive-data & /api/presensimachine pada PresensiController, serta MesinFingerprintController & LogmesinController.',
            'completed', 'Urgent', 28.0, '2026-05-15'::DATE, 100, 6),
        ('HRIS-07', 'Operasional Presensi, Shift Jam Kerja, Koreksi & Tracking GPS',
            'Pengaturan jam kerja per departemen (JamkerjaController, JamkerjabydeptController), presensi istirahat, koreksi absensi, DashboardPresensiController, dan TrackingPresensiController.',
            'completed', 'High', 22.0, '2026-06-10'::DATE, 100, 7),
        ('HRIS-08', 'Pengajuan Cuti, Izin (Absen/Cuti/Dinas/Sakit) & Lembur',
            'Workflow pengajuan dan approval cuti, izin absen/cuti/dinas/sakit, serta aturan dan realisasi lembur (LemburController, LemburaturanController).',
            'completed', 'High', 20.0, '2026-07-05'::DATE, 100, 8),
        ('HRIS-09', 'Payroll Enterprise: Gaji, Tunjangan, BPJS, PPh21, Pinjaman & Slip Gaji',
            'Perhitungan gaji pokok, tunjangan, penyesuaian gaji, denda, pinjaman, BPJS Kesehatan & Ketenagakerjaan, PPh21, serta generate SlipgajiController & SlipgajiHarianController.',
            'completed', 'Urgent', 32.0, '2026-08-15'::DATE, 100, 9),
        ('HRIS-10', 'Reimbursement Karyawan & Pelaporan Excel/PDF',
            'Pengajuan & approval reimbursement (ReimbursementController, PengajuanreimbursementController, JenisReimbursementController) dan export laporan via LaporanController (Maatwebsite Excel & DomPDF).',
            'completed', 'Medium', 16.0, '2026-09-10'::DATE, 100, 10),
        ('HRIS-11', 'KPI Karyawan, Pelatihan, Pelanggaran & Tracking Kunjungan',
            'Modul penilaian KPI (KpiPeriodController, KpiIndicatorController, KpiEmployeeController), pelatihan, pelanggaran, dan kunjungan lapangan (KunjunganController, TrackingKunjunganController).',
            'completed', 'Medium', 20.0, '2026-10-15'::DATE, 100, 11),
        ('HRIS-12', 'WhatsApp Gateway, AWS S3 Media Storage & General Settings',
            'Integrasi notifikasi WhatsApp (WagatewayController), penyimpanan media S3 (MediaController, flysystem-aws-s3-v3), PluginsController, ShortcutController, dan GeneralsettingController.',
            'review', 'Medium', 14.0, '2026-12-24'::DATE, 90, 12),
        ('HRIS-13', 'Layanan Auto-Updater Aplikasi & Log Pembaruan Sistem',
            'Finalisasi API auto-updater (/api/update/check, version, list, history, log, status, download, install, update-now) pada UpdateController & UpdateManagementController.',
            'in-progress', 'High', 16.0, '2026-12-28'::DATE, 75, 13),
        ('HRIS-14', 'Monitoring Traffic Endpoint API HRIS pada Network Traffic',
            'Pemetaan dan pemantauan seluruh endpoint routes/api.php HRIS ke public.monitoring_traffic_endpoints untuk observability latensi dan error rate.',
            'in-progress', 'Normal', 8.0, '2026-12-30'::DATE, 50, 14)
    ) AS t(task_code, title, description, status, priority, est_hours, due_date, progress, sort_order)
    WHERE NOT EXISTS (
        SELECT 1 FROM public.workspace_project_tasks existing
        WHERE existing.project_id = v_projectIdTask
          AND existing.task_code = t.task_code
    );
END IF;
END $$;
