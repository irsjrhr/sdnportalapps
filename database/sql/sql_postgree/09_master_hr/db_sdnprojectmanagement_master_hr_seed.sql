-- ============================================================================
-- PostgreSQL (pgsql) Seed — Master HR (cabang, departemen, jabatan, karyawan, users_karyawan)
-- Database: db_sdnprojectmanagement
-- ============================================================================

DO $$
DECLARE
    v_now     TIMESTAMP(0) := CURRENT_TIMESTAMP;
    v_user_id BIGINT;
BEGIN
    -- 1. Cabang
    INSERT INTO public.cabang (kode_cabang, nama_cabang, alamat_cabang, telepon_cabang, lat, "long", radius_cabang, created_at, updated_at)
    SELECT c.kode_cabang, c.nama_cabang, c.alamat_cabang, c.telepon_cabang, c.lat, c."long", c.radius_cabang, v_now, v_now
    FROM (VALUES
        ('PST', 'Kantor Pusat (HO)',     'Jl. Raya Utama No. 1, Jakarta',      '021-5550100', '-6.200000', '106.816666', 100),
        ('BDG', 'Cabang Bandung',        'Jl. Soekarno Hatta No. 102, Bandung', '022-7501234', '-6.917464', '107.619123', 100),
        ('SBY', 'Cabang Surabaya',       'Jl. Ahmad Yani No. 88, Surabaya',     '031-8281234', '-7.257472', '112.752088', 100)
    ) AS c(kode_cabang, nama_cabang, alamat_cabang, telepon_cabang, lat, "long", radius_cabang)
    WHERE NOT EXISTS (SELECT 1 FROM public.cabang x WHERE x.kode_cabang = c.kode_cabang);

    -- 2. Departemen
    INSERT INTO public.departemen (kode_dept, nama_dept, created_at, updated_at)
    SELECT d.kode_dept, d.nama_dept, v_now, v_now
    FROM (VALUES
        ('ITD', 'IT & Software Engineering'),
        ('HRD', 'Human Resources & GA'),
        ('FIN', 'Finance & Accounting'),
        ('OPS', 'Operations & Warehouse')
    ) AS d(kode_dept, nama_dept)
    WHERE NOT EXISTS (SELECT 1 FROM public.departemen x WHERE x.kode_dept = d.kode_dept);

    -- 3. Jabatan
    INSERT INTO public.jabatan (kode_jabatan, nama_jabatan, created_at, updated_at)
    SELECT j.kode_jabatan, j.nama_jabatan, v_now, v_now
    FROM (VALUES
        ('TL',  'Tech Lead'),
        ('ENG', 'Software Engineer'),
        ('PM',  'Project Manager'),
        ('ADM', 'System Administrator'),
        ('SPV', 'Supervisor')
    ) AS j(kode_jabatan, nama_jabatan)
    WHERE NOT EXISTS (SELECT 1 FROM public.jabatan x WHERE x.kode_jabatan = j.kode_jabatan);

    -- 4. Karyawan
    INSERT INTO public.karyawan (
        nik, no_ktp, nama_karyawan, tempat_lahir, tanggal_lahir, alamat, no_hp,
        jenis_kelamin, kode_cabang, kode_dept, kode_jabatan, tanggal_masuk,
        status_karyawan, status_aktif_karyawan, created_at, updated_at
    )
    SELECT
        '202400001', '3201010101950001', 'Irshandy Juniar Hardadi', 'Jakarta', DATE '1995-06-15',
        'Jakarta Selatan, DKI Jakarta', '+62 812-3456-7890', 'L',
        'PST', 'ITD', 'TL', DATE '2022-01-10', 'T', '1', v_now, v_now
    WHERE NOT EXISTS (SELECT 1 FROM public.karyawan WHERE nik = '202400001');

    -- 5. Pivot users_karyawan untuk akun super admin / irshandy.hardadi jika ada
    SELECT id INTO v_user_id
    FROM public.users
    WHERE username IN ('irshandy.hardadi', 'admin')
    ORDER BY CASE WHEN username = 'irshandy.hardadi' THEN 0 ELSE 1 END
    LIMIT 1;

    IF v_user_id IS NOT NULL THEN
        INSERT INTO public.users_karyawan (id_user, nik, created_at, updated_at)
        SELECT v_user_id, '202400001', v_now, v_now
        WHERE NOT EXISTS (
            SELECT 1 FROM public.users_karyawan WHERE id_user = v_user_id OR nik = '202400001'
        );
    END IF;

    -- 6. Pivot karyawan_cabang (1 Karyawan punya banyak Cabang)
    INSERT INTO public.karyawan_cabang (nik, kode_cabang, created_at, updated_at)
    SELECT kc.nik, kc.kode_cabang, v_now, v_now
    FROM (VALUES
        ('202400001', 'PST'),
        ('202400001', 'BDG')
    ) AS kc(nik, kode_cabang)
    WHERE EXISTS (SELECT 1 FROM public.karyawan k WHERE k.nik = kc.nik)
      AND EXISTS (SELECT 1 FROM public.cabang c WHERE c.kode_cabang = kc.kode_cabang)
      AND NOT EXISTS (
          SELECT 1 FROM public.karyawan_cabang x WHERE x.nik = kc.nik AND x.kode_cabang = kc.kode_cabang
      );
END $$;
