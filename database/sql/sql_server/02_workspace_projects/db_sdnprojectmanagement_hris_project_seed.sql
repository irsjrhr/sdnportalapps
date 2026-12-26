-- ============================================================================
-- SQL Server (sqlsrv) Seed — Project & Tasks:
--   SDN HRIS & Presensi Enterprise (based on C:\xampp\htdocs\My_Script\hris)
-- Database: db_sdnprojectmanagement
-- CATATAN : Hanya file skrip seed (TIDAK dieksekusi otomatis ke server prod).
-- ============================================================================

USE [db_sdnprojectmanagement];
GO

DECLARE @now DATETIME2(0) = SYSDATETIME();
DECLARE @defaultUserId BIGINT = (SELECT TOP 1 id FROM dbo.users ORDER BY id ASC);

-- ============================================================================
-- 1. Seed Project: SDN HRIS & Presensi Enterprise (dbo.workspace_projects)
-- ============================================================================
IF NOT EXISTS (SELECT 1 FROM dbo.workspace_projects WHERE code = N'PRJ-HRIS')
BEGIN
    INSERT INTO dbo.workspace_projects (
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
    VALUES (
        N'PRJ-HRIS',
        N'SDN HRIS & Presensi Enterprise',
        N'hris.sdn.id',
        N'Sistem Informasi SDM Terintegrasi (Laravel 10 + Sanctum + Spatie RBAC) mencakup Manajemen Karyawan, Presensi Biometrik (Face Recognition & Mesin Fingerprint ADMS/Fingerspot), Cuti/Izin/Lembur, Payroll/BPJS/PPh21, KPI, Pelatihan, Tracking Kunjungan, serta Auto-Updater.',
        N'<h2>Project Overview — SDN HRIS &amp; Presensi Enterprise</h2><p>Platform manajemen SDM dan presensi terpusat berbasis <strong>Laravel 10</strong>, <strong>Laravel Sanctum</strong>, dan <strong>Spatie Permission</strong> dengan integrasi perangkat biometrik dan layanan cloud.</p><ul><li><strong>Core HR &amp; Payroll:</strong> Master cabang/departemen/jabatan, kontrak karyawan, gaji pokok, tunjangan, BPJS Kesehatan/Ketenagakerjaan, PPh21, pinjaman, dan slip gaji reguler/harian.</li><li><strong>Biometric &amp; Attendance:</strong> Face recognition presensi, ADMS <code>/api/iclock/cdata</code> &amp; <code>getrequest</code>, mesin fingerprint (Revo/Fingerspot), tracking GPS kunjungan &amp; presensi.</li><li><strong>Platform Services:</strong> Microsoft OAuth SSO, WhatsApp Gateway, AWS S3 Media Storage, Export Excel/PDF, dan layanan Auto-Updater aplikasi.</li></ul>',
        N'HRIS & Operasional',
        N'badge-erp',
        N'fa-solid fa-users-gear',
        N'in-progress',
        85,
        N'High',
        @defaultUserId,
        '2026-01-01',
        '2026-12-31',
        @now,
        @now
    );
END
GO

DECLARE @now2 DATETIME2(0) = SYSDATETIME();
DECLARE @userId BIGINT = (SELECT TOP 1 id FROM dbo.users ORDER BY id ASC);
DECLARE @projectId BIGINT = (SELECT TOP 1 id FROM dbo.workspace_projects WHERE code = N'PRJ-HRIS');
DECLARE @pmRoleId BIGINT = (
    SELECT TOP 1 id FROM dbo.workspace_project_roles
    WHERE LOWER(name) = N'project manager'
    ORDER BY id ASC
);
IF @pmRoleId IS NULL
    SET @pmRoleId = (SELECT TOP 1 id FROM dbo.workspace_project_roles ORDER BY id ASC);

-- ============================================================================
-- 2. Seed Project Role Assignment (dbo.workspace_project_model_has_role)
-- ============================================================================
IF @projectId IS NOT NULL AND @userId IS NOT NULL AND @pmRoleId IS NOT NULL
   AND OBJECT_ID(N'dbo.workspace_project_model_has_role', N'U') IS NOT NULL
   AND NOT EXISTS (
       SELECT 1 FROM dbo.workspace_project_model_has_role
       WHERE project_id = @projectId AND model_id = @userId AND model_type = N'App\Models\User'
   )
BEGIN
    INSERT INTO dbo.workspace_project_model_has_role (
        project_role_id, project_id, model_type, model_id, availability_status, created_at, updated_at
    )
    VALUES (
        @pmRoleId, @projectId, N'App\Models\User', @userId, N'online', @now2, @now2
    );
END
GO

-- ============================================================================
-- 3. Seed SLA Policies (dbo.workspace_project_sla_tier)
-- ============================================================================
DECLARE @now3 DATETIME2(0) = SYSDATETIME();
DECLARE @projectIdSla BIGINT = (SELECT TOP 1 id FROM dbo.workspace_projects WHERE code = N'PRJ-HRIS');

IF @projectIdSla IS NOT NULL
   AND OBJECT_ID(N'dbo.workspace_project_sla_tier', N'U') IS NOT NULL
BEGIN
    INSERT INTO dbo.workspace_project_sla_tier (project_id, priority, target_hours, at_risk_threshold_hours, target_compliance_pct, created_at, updated_at)
    SELECT @projectIdSla, s.priority, s.target_hours, s.at_risk_hours, s.compliance_pct, @now3, @now3
    FROM (VALUES
        (N'Urgent', 24,  6,  98.00),
        (N'High',   72,  16, 95.00),
        (N'Medium', 168, 24, 90.00),
        (N'Normal', 336, 48, 85.00)
    ) AS s(priority, target_hours, at_risk_hours, compliance_pct)
    WHERE NOT EXISTS (
        SELECT 1 FROM dbo.workspace_project_sla_tier p
        WHERE p.project_id = @projectIdSla AND p.priority = s.priority
    );
END
GO

-- ============================================================================
-- 4. Seed Tasks HRIS (dbo.workspace_project_tasks)
-- ============================================================================
DECLARE @now4 DATETIME2(0) = SYSDATETIME();
DECLARE @userIdTask BIGINT = (SELECT TOP 1 id FROM dbo.users ORDER BY id ASC);
DECLARE @projectIdTask BIGINT = (SELECT TOP 1 id FROM dbo.workspace_projects WHERE code = N'PRJ-HRIS');

IF @projectIdTask IS NOT NULL
BEGIN
    INSERT INTO dbo.workspace_project_tasks (
        project_id, task_code, title, description, status, priority, assignee_id, estimate_hours, due_date, progress, sort_order, created_at, updated_at
    )
    SELECT @projectIdTask, t.task_code, t.title, t.description, t.status, t.priority, @userIdTask, t.est_hours, t.due_date, t.progress, t.sort_order, @now4, @now4
    FROM (VALUES
        (N'HRIS-01', N'Autentikasi Multi-Channel, Microsoft OAuth SSO & Login Log',
            N'Implementasi login desktop/mobile (Jenssegers Agent), MicrosoftOAuthController (/auth/microsoft), UserloginlogController, dan proteksi API via Laravel Sanctum.',
            N'completed', N'High', 16.0, '2026-02-15', 100, 1),
        (N'HRIS-02', N'Manajemen RBAC: Role, Permission & Permission Group',
            N'Pengelolaan hak akses granular berbasis Spatie Laravel Permission melalui RoleController, PermissionController, dan Permission_groupController.',
            N'completed', N'High', 12.0, '2026-02-28', 100, 2),
        (N'HRIS-03', N'Master Organisasi: Cabang, Departemen, Jabatan, Grup & Hari Libur',
            N'Pengembangan master data CabangController, DepartemenController, JabatanController, GrupController, StatuskaryawanController, StatuskawinController, dan HariliburController.',
            N'completed', N'Medium', 18.0, '2026-03-15', 100, 3),
        (N'HRIS-04', N'Manajemen Karyawan, Kontrak, Approval & Catatan Aktivitas',
            N'CRUD data karyawan, kontrak kerja, alur approval karyawan (KaryawanApprovalController), catatan & aktivitas karyawan melalui KaryawanController dan KontrakController.',
            N'completed', N'Urgent', 24.0, '2026-04-01', 100, 4),
        (N'HRIS-05', N'Presensi Face Recognition & Manajemen Foto Wajah',
            N'Modul absensi wajah publik (/facerecognition-presensi) via FacerecognitionpresensiController, registrasi wajah FacerecognitionController, dan pembersihan foto BersihkanfotoController.',
            N'completed', N'Urgent', 26.0, '2026-04-20', 100, 5),
        (N'HRIS-06', N'Integrasi Mesin Fingerprint ADMS & Fingerspot Revo',
            N'Implementasi endpoint receiver ADMS (/api/iclock/cdata, /api/iclock/getrequest, /api/rawdump) pada AdmsController, /api/presensi/receive-data & /api/presensimachine pada PresensiController, serta MesinFingerprintController & LogmesinController.',
            N'completed', N'Urgent', 28.0, '2026-05-15', 100, 6),
        (N'HRIS-07', N'Operasional Presensi, Shift Jam Kerja, Koreksi & Tracking GPS',
            N'Pengaturan jam kerja per departemen (JamkerjaController, JamkerjabydeptController), presensi istirahat, koreksi absensi, DashboardPresensiController, dan TrackingPresensiController.',
            N'completed', N'High', 22.0, '2026-06-10', 100, 7),
        (N'HRIS-08', N'Pengajuan Cuti, Izin (Absen/Cuti/Dinas/Sakit) & Lembur',
            N'Workflow pengajuan dan approval cuti, izin absen/cuti/dinas/sakit, serta aturan dan realisasi lembur (LemburController, LemburaturanController).',
            N'completed', N'High', 20.0, '2026-07-05', 100, 8),
        (N'HRIS-09', N'Payroll Enterprise: Gaji, Tunjangan, BPJS, PPh21, Pinjaman & Slip Gaji',
            N'Perhitungan gaji pokok, tunjangan, penyesuaian gaji, denda, pinjaman, BPJS Kesehatan & Ketenagakerjaan, PPh21, serta generate SlipgajiController & SlipgajiHarianController.',
            N'completed', N'Urgent', 32.0, '2026-08-15', 100, 9),
        (N'HRIS-10', N'Reimbursement Karyawan & Pelaporan Excel/PDF',
            N'Pengajuan & approval reimbursement (ReimbursementController, PengajuanreimbursementController, JenisReimbursementController) dan export laporan via LaporanController (Maatwebsite Excel & DomPDF).',
            N'completed', N'Medium', 16.0, '2026-09-10', 100, 10),
        (N'HRIS-11', N'KPI Karyawan, Pelatihan, Pelanggaran & Tracking Kunjungan',
            N'Modul penilaian KPI (KpiPeriodController, KpiIndicatorController, KpiEmployeeController), pelatihan, pelanggaran, dan kunjungan lapangan (KunjunganController, TrackingKunjunganController).',
            N'completed', N'Medium', 20.0, '2026-10-15', 100, 11),
        (N'HRIS-12', N'WhatsApp Gateway, AWS S3 Media Storage & General Settings',
            N'Integrasi notifikasi WhatsApp (WagatewayController), penyimpanan media S3 (MediaController, flysystem-aws-s3-v3), PluginsController, ShortcutController, dan GeneralsettingController.',
            N'review', N'Medium', 14.0, '2026-12-24', 90, 12),
        (N'HRIS-13', N'Layanan Auto-Updater Aplikasi & Log Pembaruan Sistem',
            N'Finalisasi API auto-updater (/api/update/check, version, list, history, log, status, download, install, update-now) pada UpdateController & UpdateManagementController.',
            N'in-progress', N'High', 16.0, '2026-12-28', 75, 13),
        (N'HRIS-14', N'Monitoring Traffic Endpoint API HRIS pada Network Traffic',
            N'Pemetaan dan pemantauan seluruh endpoint routes/api.php HRIS ke dbo.monitoring_traffic_endpoints untuk observability latensi dan error rate.',
            N'in-progress', N'Normal', 8.0, '2026-12-30', 50, 14)
    ) AS t(task_code, title, description, status, priority, est_hours, due_date, progress, sort_order)
    WHERE NOT EXISTS (
        SELECT 1 FROM dbo.workspace_project_tasks existing
        WHERE existing.project_id = @projectIdTask
          AND existing.task_code = t.task_code
    );
END
GO

SELECT
    p.code,
    p.title,
    COUNT(t.id) AS total_tasks
FROM dbo.workspace_projects p
LEFT JOIN dbo.workspace_project_tasks t
    ON t.project_id = p.id
   AND t.deleted_at IS NULL
WHERE p.code = N'PRJ-HRIS'
GROUP BY p.code, p.title;
GO
