<?php

declare(strict_types=1);

namespace App\Services\MasterServices\BusinessClass;

use App\Models\Hr\BranchRegion;
use App\Models\Hr\Cabang;
use App\Models\Hr\Departemen;
use App\Models\Hr\Jabatan;
use App\Models\Hr\Karyawan;
use App\Models\Hr\KaryawanCabang;
use App\Models\Hr\StatusKaryawan;
use App\Models\Hr\StatusKawin;
use App\Models\Hr\UserKaryawan;
use App\Models\Rbac\Role;
use App\Models\Rbac\User;
use App\Services\Core\Pattern\BaseBusinessService;
use App\Services\Core\Pattern\ResponseContract;

class MasterHrService extends BaseBusinessService
{
    // -------------------------------------------------------------------------
    // CABANG
    // -------------------------------------------------------------------------

    public function get_cabangs(): array
    {
        $search = trim((string) $this->getPayloadValue('search', ''));
        $perPage = $this->resolvePerPage();
        $page = max(1, (int) $this->getPayloadValue('page', 1));

        $query = Cabang::withCount('karyawans')->orderBy('nama_cabang');
        if ($search !== '') {
            $like = '%' . strtolower($search) . '%';
            $query->where(function ($q) use ($like) {
                $q->whereRaw('LOWER(kode_cabang) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(nama_cabang) LIKE ?', [$like])
                    ->orWhereRaw("LOWER(COALESCE(alamat_cabang, '')) LIKE ?", [$like]);
            });
        }

        return ResponseContract::success_ok('Data cabang dimuat.', [
            'cabangs' => $query->paginate($perPage, ['*'], 'page', $page)->withQueryString(),
        ]);
    }

    public function create_cabang(): array
    {
        $cabang = Cabang::create([
            'kode_cabang' => strtoupper(trim((string) $this->getPayloadValue('kode_cabang'))),
            'nama_cabang' => trim((string) $this->getPayloadValue('nama_cabang')),
            'alamat_cabang' => $this->getPayloadValue('alamat_cabang'),
            'telepon_cabang' => $this->getPayloadValue('telepon_cabang'),
            'lat' => $this->getPayloadValue('lat'),
            'long' => $this->getPayloadValue('long'),
            'radius_cabang' => (int) $this->getPayloadValue('radius_cabang', 0),
        ]);

        return ResponseContract::success_created('Cabang berhasil ditambahkan.', ['cabang' => $cabang]);
    }

    public function update_cabang(): array
    {
        $cabang = Cabang::findOrFail((string) $this->getPayloadValue('kode_cabang'));
        $cabang->update([
            'nama_cabang' => trim((string) $this->getPayloadValue('nama_cabang')),
            'alamat_cabang' => $this->getPayloadValue('alamat_cabang'),
            'telepon_cabang' => $this->getPayloadValue('telepon_cabang'),
            'lat' => $this->getPayloadValue('lat'),
            'long' => $this->getPayloadValue('long'),
            'radius_cabang' => (int) $this->getPayloadValue('radius_cabang', 0),
        ]);

        return ResponseContract::success_ok('Cabang berhasil diperbarui.', ['cabang' => $cabang]);
    }

    public function delete_cabang(): array
    {
        $cabang = Cabang::findOrFail((string) $this->getPayloadValue('kode_cabang'));
        $cabang->delete();

        return ResponseContract::success_ok('Cabang berhasil dihapus.');
    }

    // -------------------------------------------------------------------------
    // DEPARTEMEN
    // -------------------------------------------------------------------------

    public function get_departemens(): array
    {
        $search = trim((string) $this->getPayloadValue('search', ''));
        $perPage = $this->resolvePerPage();
        $page = max(1, (int) $this->getPayloadValue('page', 1));

        $query = Departemen::withCount('karyawans')->orderBy('nama_dept');
        if ($search !== '') {
            $like = '%' . strtolower($search) . '%';
            $query->where(function ($q) use ($like) {
                $q->whereRaw('LOWER(kode_dept) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(nama_dept) LIKE ?', [$like]);
            });
        }

        return ResponseContract::success_ok('Data departemen dimuat.', [
            'departemens' => $query->paginate($perPage, ['*'], 'page', $page)->withQueryString(),
        ]);
    }

    public function create_departemen(): array
    {
        $dept = Departemen::create([
            'kode_dept' => strtoupper(trim((string) $this->getPayloadValue('kode_dept'))),
            'nama_dept' => trim((string) $this->getPayloadValue('nama_dept')),
        ]);

        return ResponseContract::success_created('Departemen berhasil ditambahkan.', ['departemen' => $dept]);
    }

    public function update_departemen(): array
    {
        $dept = Departemen::findOrFail((string) $this->getPayloadValue('kode_dept'));
        $dept->update([
            'nama_dept' => trim((string) $this->getPayloadValue('nama_dept')),
        ]);

        return ResponseContract::success_ok('Departemen berhasil diperbarui.', ['departemen' => $dept]);
    }

    public function delete_departemen(): array
    {
        $dept = Departemen::findOrFail((string) $this->getPayloadValue('kode_dept'));
        $dept->delete();

        return ResponseContract::success_ok('Departemen berhasil dihapus.');
    }

    // -------------------------------------------------------------------------
    // JABATAN
    // -------------------------------------------------------------------------

    public function get_jabatans(): array
    {
        $search = trim((string) $this->getPayloadValue('search', ''));
        $perPage = $this->resolvePerPage();
        $page = max(1, (int) $this->getPayloadValue('page', 1));

        $query = Jabatan::withCount('karyawans')->orderBy('nama_jabatan');
        if ($search !== '') {
            $like = '%' . strtolower($search) . '%';
            $query->where(function ($q) use ($like) {
                $q->whereRaw('LOWER(kode_jabatan) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(nama_jabatan) LIKE ?', [$like]);
            });
        }

        return ResponseContract::success_ok('Data jabatan dimuat.', [
            'jabatans' => $query->paginate($perPage, ['*'], 'page', $page)->withQueryString(),
        ]);
    }

    public function create_jabatan(): array
    {
        $jabatan = Jabatan::create([
            'kode_jabatan' => strtoupper(trim((string) $this->getPayloadValue('kode_jabatan'))),
            'nama_jabatan' => trim((string) $this->getPayloadValue('nama_jabatan')),
        ]);

        return ResponseContract::success_created('Jabatan berhasil ditambahkan.', ['jabatan' => $jabatan]);
    }

    public function update_jabatan(): array
    {
        $jabatan = Jabatan::findOrFail((string) $this->getPayloadValue('kode_jabatan'));
        $jabatan->update([
            'nama_jabatan' => trim((string) $this->getPayloadValue('nama_jabatan')),
        ]);

        return ResponseContract::success_ok('Jabatan berhasil diperbarui.', ['jabatan' => $jabatan]);
    }

    public function delete_jabatan(): array
    {
        $jabatan = Jabatan::findOrFail((string) $this->getPayloadValue('kode_jabatan'));
        $jabatan->delete();

        return ResponseContract::success_ok('Jabatan berhasil dihapus.');
    }

    // -------------------------------------------------------------------------
    // KARYAWAN & PIVOT USERS_KARYAWAN
    // -------------------------------------------------------------------------

    public function get_karyawans(): array
    {
        $search = trim((string) $this->getPayloadValue('search', ''));
        $kodeCabang = trim((string) $this->getPayloadValue('kode_cabang', ''));
        $kodeDept = trim((string) $this->getPayloadValue('kode_dept', ''));
        $kodeJabatan = trim((string) $this->getPayloadValue('kode_jabatan', ''));
        $perPage = $this->resolvePerPage();
        $page = max(1, (int) $this->getPayloadValue('page', 1));

        $query = Karyawan::with([
            'cabang:kode_cabang,nama_cabang,alamat_cabang,lat,long',
            'cabangs:kode_cabang,nama_cabang,alamat_cabang',
            'departemen:kode_dept,nama_dept',
            'jabatan:kode_jabatan,nama_jabatan',
            'statusKaryawanRel:kode_status_karyawan,status_karyawan',
            'branchRegion:territory_code,region',
            'statusKawinRel:kode_status_kawin,status_kawin',
            'atasan:nik,nama_karyawan',
            'userKaryawan.user:id,name,username,email',
        ])->orderBy('nama_karyawan');

        if ($search !== '') {
            $like = '%' . strtolower($search) . '%';
            $query->where(function ($q) use ($like) {
                $q->whereRaw('LOWER(nik) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(nama_karyawan) LIKE ?', [$like])
                    ->orWhereRaw("LOWER(COALESCE(no_hp, '')) LIKE ?", [$like]);
            });
        }
        if ($kodeCabang !== '') {
            $query->where(function ($q) use ($kodeCabang) {
                $q->where('kode_cabang', $kodeCabang)
                    ->orWhereHas('cabangs', fn($sq) => $sq->where('cabang.kode_cabang', $kodeCabang));
            });
        }
        if ($kodeDept !== '') {
            $query->where('kode_dept', $kodeDept);
        }
        if ($kodeJabatan !== '') {
            $query->where('kode_jabatan', $kodeJabatan);
        }

        return ResponseContract::success_ok('Data karyawan dimuat.', [
            'karyawans' => $query->paginate($perPage, ['*'], 'page', $page)->withQueryString(),
            'cabangs' => Cabang::orderBy('nama_cabang')->get(['kode_cabang', 'nama_cabang', 'alamat_cabang', 'lat', 'long', 'radius_cabang']),
            'departemens' => Departemen::orderBy('nama_dept')->get(['kode_dept', 'nama_dept']),
            'jabatans' => Jabatan::orderBy('nama_jabatan')->get(['kode_jabatan', 'nama_jabatan']),
            'users' => User::whereDoesntHave('userKaryawan')->orderBy('name')->get(['id', 'name', 'username', 'email']),
            'unlinkedUsers' => User::whereDoesntHave('userKaryawan')->orderBy('name')->get(['id', 'name', 'username', 'email']),
        ]);
    }

    public function get_karyawan_options(): array
    {
        return ResponseContract::success_ok('Opsi master HR dimuat.', [
            'cabangs' => Cabang::orderBy('nama_cabang')->get(['kode_cabang', 'nama_cabang', 'alamat_cabang', 'lat', 'long', 'radius_cabang']),
            'departemens' => Departemen::orderBy('nama_dept')->get(['kode_dept', 'nama_dept']),
            'jabatans' => Jabatan::orderBy('nama_jabatan')->get(['kode_jabatan', 'nama_jabatan']),
            'statusKaryawans' => StatusKaryawan::orderBy('kode_status_karyawan')->get(['kode_status_karyawan', 'status_karyawan']),
            'branchRegions' => BranchRegion::where('is_active', true)->orderBy('territory_code')->get(['territory_code', 'region']),
            'statusKawins' => StatusKawin::orderBy('kode_status_kawin')->get(['kode_status_kawin', 'status_kawin']),
            'atasans' => Karyawan::where('status_aktif_karyawan', '1')->orderBy('nama_karyawan')->get(['nik', 'nama_karyawan']),
            'users' => User::whereDoesntHave('userKaryawan')->orderBy('name')->get(['id', 'name', 'username', 'email']),
            'roles' => Role::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function create_karyawan(): array
    {
        $karyawan = Karyawan::create([
            'nik' => trim((string) $this->getPayloadValue('nik')),
            'no_bpjs' => $this->getPayloadValue('no_bpjs') ?: null,
            'no_ktp' => $this->getPayloadValue('no_ktp') ?: null,
            'nama_karyawan' => trim((string) $this->getPayloadValue('nama_karyawan')),
            'tempat_lahir' => $this->getPayloadValue('tempat_lahir') ?: null,
            'tanggal_lahir' => $this->getPayloadValue('tanggal_lahir') ?: null,
            'alamat' => $this->getPayloadValue('alamat') ?: null,
            'no_hp' => $this->getPayloadValue('no_hp') ?: null,
            'jenis_kelamin' => $this->getPayloadValue('jenis_kelamin', 'L'),
            'kode_status_kawin' => $this->getPayloadValue('kode_status_kawin') ?: null,
            'pendidikan_terakhir' => $this->getPayloadValue('pendidikan_terakhir') ?: null,
            'kode_cabang' => (string) $this->getPayloadValue('kode_cabang'),
            'kode_dept' => (string) $this->getPayloadValue('kode_dept'),
            'kode_jabatan' => (string) $this->getPayloadValue('kode_jabatan'),
            'kode_region' => $this->getPayloadValue('kode_region') ?: null,
            'tanggal_masuk' => $this->getPayloadValue('tanggal_masuk') ?: null,
            'status_karyawan' => (string) $this->getPayloadValue('status_karyawan', 'T'),
            'kode_jadwal' => $this->getPayloadValue('kode_jadwal') ?: null,
            'pin' => $this->getPayloadValue('pin') ?: null,
            'tanggal_nonaktif' => $this->getPayloadValue('tanggal_nonaktif') ?: null,
            'tanggal_off_gaji' => $this->getPayloadValue('tanggal_off_gaji') ?: null,
            'lock_location' => (string) $this->getPayloadValue('lock_location', '1'),
            'lock_jam_kerja' => (string) $this->getPayloadValue('lock_jam_kerja', '1'),
            'status_aktif_karyawan' => (string) $this->getPayloadValue('status_aktif_karyawan', '1'),
            'nik_atasan' => $this->getPayloadValue('nik_atasan') ?: null,
        ]);

        $aksesCabang = (array) $this->getPayloadValue('akses_cabang', []);
        $this->syncCabangPivot($karyawan->nik, array_merge([$karyawan->kode_cabang], $aksesCabang));

        $userId = $this->getPayloadValue('id_user');
        if ($userId) {
            UserKaryawan::create([
                'id_user' => (int) $userId,
                'nik' => $karyawan->nik,
            ]);
        }

        return ResponseContract::success_created('Karyawan berhasil ditambahkan.', ['karyawan' => $karyawan]);
    }

    public function update_karyawan(): array
    {
        $karyawan = Karyawan::findOrFail((string) $this->getPayloadValue('nik'));
        $karyawan->update([
            'no_bpjs' => $this->getPayloadValue('no_bpjs') ?: null,
            'no_ktp' => $this->getPayloadValue('no_ktp') ?: null,
            'nama_karyawan' => trim((string) $this->getPayloadValue('nama_karyawan')),
            'tempat_lahir' => $this->getPayloadValue('tempat_lahir') ?: null,
            'tanggal_lahir' => $this->getPayloadValue('tanggal_lahir') ?: null,
            'alamat' => $this->getPayloadValue('alamat') ?: null,
            'no_hp' => $this->getPayloadValue('no_hp') ?: null,
            'jenis_kelamin' => $this->getPayloadValue('jenis_kelamin', 'L'),
            'kode_status_kawin' => $this->getPayloadValue('kode_status_kawin') ?: null,
            'pendidikan_terakhir' => $this->getPayloadValue('pendidikan_terakhir') ?: null,
            'kode_cabang' => (string) $this->getPayloadValue('kode_cabang'),
            'kode_dept' => (string) $this->getPayloadValue('kode_dept'),
            'kode_jabatan' => (string) $this->getPayloadValue('kode_jabatan'),
            'kode_region' => $this->getPayloadValue('kode_region') ?: null,
            'tanggal_masuk' => $this->getPayloadValue('tanggal_masuk') ?: null,
            'status_karyawan' => (string) $this->getPayloadValue('status_karyawan', 'T'),
            'kode_jadwal' => $this->getPayloadValue('kode_jadwal') ?: null,
            'pin' => $this->getPayloadValue('pin') ?: null,
            'tanggal_nonaktif' => $this->getPayloadValue('tanggal_nonaktif') ?: null,
            'tanggal_off_gaji' => $this->getPayloadValue('tanggal_off_gaji') ?: null,
            'lock_location' => (string) $this->getPayloadValue('lock_location', '1'),
            'lock_jam_kerja' => (string) $this->getPayloadValue('lock_jam_kerja', '1'),
            'status_aktif_karyawan' => (string) $this->getPayloadValue('status_aktif_karyawan', '1'),
            'nik_atasan' => $this->getPayloadValue('nik_atasan') ?: null,
        ]);

        if ($this->payloadHas('akses_cabang')) {
            $aksesCabang = (array) $this->getPayloadValue('akses_cabang', []);
            $this->syncCabangPivot($karyawan->nik, array_merge([$karyawan->kode_cabang], $aksesCabang));
        }

        if ($this->payloadHas('id_user')) {
            $aksesCabang = (array) $this->getPayloadValue('akses_cabang', []);
            $this->syncCabangPivot($karyawan->nik, array_merge([$karyawan->kode_cabang], $aksesCabang));

            $userId = $this->getPayloadValue('id_user');
            $existingPivot = UserKaryawan::where('nik', $karyawan->nik)->first();

            if (! $userId) {
                $existingPivot?->delete();
            } elseif ($existingPivot) {
                if ((int) $existingPivot->id_user !== (int) $userId) {
                    $existingPivot->update(['id_user' => (int) $userId]);
                }
            } else {
                UserKaryawan::create([
                    'id_user' => (int) $userId,
                    'nik' => $karyawan->nik,
                ]);
            }
        }

        return ResponseContract::success_ok('Data karyawan berhasil diperbarui.', ['karyawan' => $karyawan]);
    }

    public function delete_karyawan(): array
    {
        $karyawan = Karyawan::findOrFail((string) $this->getPayloadValue('nik'));
        $karyawan->delete();

        return ResponseContract::success_ok('Data karyawan berhasil dihapus.');
    }

    /**
     * Memperbarui daftar akses multi-cabang milik karyawan pada pivot karyawan_cabang.
     */
    public function sync_karyawan_cabang(): array
    {
        $nik = (string) $this->getPayloadValue('nik');
        $karyawan = Karyawan::findOrFail($nik);
        $kodeCabangUtama = strtoupper(trim((string) $this->getPayloadValue('kode_cabang', '')));
        $aksesCabang = (array) $this->getPayloadValue('akses_cabang', []);

        if ($kodeCabangUtama !== '' && $kodeCabangUtama !== $karyawan->kode_cabang) {
            $karyawan->update(['kode_cabang' => $kodeCabangUtama]);
        }

        $this->syncCabangPivot($karyawan->nik, array_merge([$karyawan->kode_cabang], $aksesCabang));

        return ResponseContract::success_ok("Akses cabang untuk {$karyawan->nama_karyawan} berhasil diperbarui.");
    }

    private function syncCabangPivot(string $nik, array $kodeCabangs): void
    {
        $targetCodes = array_values(array_unique(array_filter(array_map(
            fn($c) => strtoupper(trim((string) $c)),
            $kodeCabangs
        ))));

        $existing = KaryawanCabang::where('nik', $nik)->get();
        foreach ($existing as $pivot) {
            if (! in_array($pivot->kode_cabang, $targetCodes, true)) {
                $pivot->delete();
            }
        }

        $existingCodes = $existing->pluck('kode_cabang')->all();
        foreach ($targetCodes as $code) {
            if (! in_array($code, $existingCodes, true)) {
                KaryawanCabang::create([
                    'nik' => $nik,
                    'kode_cabang' => $code,
                ]);
            }
        }
    }

    /**
     * Menautkan User existing atau membuat akun User baru (1 User = 1 Karyawan) di users_karyawan.
     */
    public function link_or_create_user_for_karyawan(): array
    {
        $nik = (string) $this->getPayloadValue('nik');
        $karyawan = Karyawan::findOrFail($nik);

        if (UserKaryawan::where('nik', $nik)->exists()) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'nik' => ["Karyawan '{$karyawan->nama_karyawan}' sudah memiliki akun user (1 User = 1 Karyawan)."],
            ]);
        }

        $existingUserId = $this->getPayloadValue('id_user');
        if ($existingUserId) {
            $user = User::findOrFail((int) $existingUserId);
            UserKaryawan::create([
                'id_user' => $user->id,
                'nik' => $karyawan->nik,
            ]);

            return ResponseContract::success_created("Akun user '{$user->username}' berhasil ditautkan ke {$karyawan->nama_karyawan}.", [
                'user' => $user,
            ]);
        }

        $username = trim((string) $this->getPayloadValue('username', '')) ?: $karyawan->nik;
        $email = trim((string) $this->getPayloadValue('email', '')) ?: "{$karyawan->nik}@sdn.id";
        $password = (string) $this->getPayloadValue('password', '');
        if ($password === '') {
            $password = $karyawan->nik;
        }
        $roleName = trim((string) $this->getPayloadValue('role', ''));
        if ($roleName === '') {
            $roleName = 'karyawan';
        }

        if (User::where('username', $username)->exists()) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'username' => ["Username '{$username}' sudah digunakan."],
            ]);
        }
        if (User::where('email', $email)->exists()) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'email' => ["Email '{$email}' sudah digunakan."],
            ]);
        }

        $user = User::create([
            'name' => $karyawan->nama_karyawan,
            'username' => $username,
            'email' => $email,
            'password' => $password,
        ]);

        $role = Role::whereRaw('LOWER(name) = ?', [strtolower($roleName)])->first()
            ?? Role::create(['name' => $roleName, 'guard_name' => 'web']);
        $user->syncRoles([$role->name]);

        UserKaryawan::create([
            'id_user' => $user->id,
            'nik' => $karyawan->nik,
        ]);

        return ResponseContract::success_created("Akun user '{$username}' berhasil dibuat dan ditautkan ke {$karyawan->nama_karyawan}.", [
            'user' => $user,
        ]);
    }

    /**
     * Menghapus relasi pivot users_karyawan saja tanpa menghapus akun User.
     */
    public function unlink_user_for_karyawan(): array
    {
        $nik = (string) $this->getPayloadValue('nik');
        $pivot = UserKaryawan::where('nik', $nik)->first();

        if (! $pivot) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'nik' => ['Karyawan ini tidak memiliki akun user yang terhubung.'],
            ]);
        }

        $pivot->delete();

        return ResponseContract::success_ok('Relasi user pada karyawan berhasil dilepas (akun User tetap tersimpan).');
    }

    // -------------------------------------------------------------------------
    // MASTER STATUS KARYAWAN (mst_status_karyawan)
    // -------------------------------------------------------------------------

    public function get_status_karyawans(): array
    {
        $search = trim((string) $this->getPayloadValue('search', ''));
        $perPage = $this->resolvePerPage();
        $page = max(1, (int) $this->getPayloadValue('page', 1));

        $query = StatusKaryawan::withCount('karyawans')->orderBy('kode_status_karyawan');
        if ($search !== '') {
            $like = '%' . strtolower($search) . '%';
            $query->where(function ($q) use ($like) {
                $q->whereRaw('LOWER(kode_status_karyawan) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(status_karyawan) LIKE ?', [$like]);
            });
        }

        return ResponseContract::success_ok('Data status karyawan dimuat.', [
            'statusKaryawans' => $query->paginate($perPage, ['*'], 'page', $page)->withQueryString(),
        ]);
    }

    public function create_status_karyawan(): array
    {
        $row = StatusKaryawan::create([
            'kode_status_karyawan' => strtoupper(trim((string) $this->getPayloadValue('kode_status_karyawan'))),
            'status_karyawan' => trim((string) $this->getPayloadValue('status_karyawan')),
        ]);

        return ResponseContract::success_created('Status karyawan berhasil ditambahkan.', ['status_karyawan' => $row]);
    }

    public function update_status_karyawan(): array
    {
        $kode = strtoupper(trim((string) $this->getPayloadValue('kode_status_karyawan')));
        $row = StatusKaryawan::where('kode_status_karyawan', $kode)->firstOrFail();
        $row->update([
            'status_karyawan' => trim((string) $this->getPayloadValue('status_karyawan')),
        ]);

        return ResponseContract::success_ok('Status karyawan berhasil diperbarui.', ['status_karyawan' => $row]);
    }

    public function delete_status_karyawan(): array
    {
        $kode = strtoupper(trim((string) $this->getPayloadValue('kode_status_karyawan')));
        $row = StatusKaryawan::where('kode_status_karyawan', $kode)->firstOrFail();
        $row->delete();

        return ResponseContract::success_ok('Status karyawan berhasil dihapus.');
    }

    // -------------------------------------------------------------------------
    // MASTER BRANCH REGION (mst_branch_region)
    // -------------------------------------------------------------------------

    public function get_branch_regions(): array
    {
        $search = trim((string) $this->getPayloadValue('search', ''));
        $perPage = $this->resolvePerPage();
        $page = max(1, (int) $this->getPayloadValue('page', 1));

        $query = BranchRegion::withCount('karyawans')->orderBy('territory_code');
        if ($search !== '') {
            $like = '%' . strtolower($search) . '%';
            $query->where(function ($q) use ($like) {
                $q->whereRaw('LOWER(territory_code) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(region) LIKE ?', [$like]);
            });
        }

        return ResponseContract::success_ok('Data branch region dimuat.', [
            'branchRegions' => $query->paginate($perPage, ['*'], 'page', $page)->withQueryString(),
        ]);
    }

    public function create_branch_region(): array
    {
        $row = BranchRegion::create([
            'territory_code' => strtoupper(trim((string) $this->getPayloadValue('territory_code'))),
            'region' => trim((string) $this->getPayloadValue('region')),
            'is_active' => (bool) $this->getPayloadValue('is_active', true),
        ]);

        return ResponseContract::success_created('Branch region berhasil ditambahkan.', ['branch_region' => $row]);
    }

    public function update_branch_region(): array
    {
        $code = strtoupper(trim((string) $this->getPayloadValue('territory_code')));
        $row = BranchRegion::findOrFail($code);
        $row->update([
            'region' => trim((string) $this->getPayloadValue('region')),
            'is_active' => (bool) $this->getPayloadValue('is_active', true),
        ]);

        return ResponseContract::success_ok('Branch region berhasil diperbarui.', ['branch_region' => $row]);
    }

    public function delete_branch_region(): array
    {
        $code = strtoupper(trim((string) $this->getPayloadValue('territory_code')));
        $row = BranchRegion::findOrFail($code);
        $row->delete();

        return ResponseContract::success_ok('Branch region berhasil dihapus.');
    }

    // -------------------------------------------------------------------------
    // MASTER STATUS KAWIN (status_kawin)
    // -------------------------------------------------------------------------

    public function get_status_kawins(): array
    {
        $search = trim((string) $this->getPayloadValue('search', ''));
        $perPage = $this->resolvePerPage();
        $page = max(1, (int) $this->getPayloadValue('page', 1));

        $query = StatusKawin::withCount('karyawans')->orderBy('kode_status_kawin');
        if ($search !== '') {
            $like = '%' . strtolower($search) . '%';
            $query->where(function ($q) use ($like) {
                $q->whereRaw('LOWER(kode_status_kawin) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(status_kawin) LIKE ?', [$like]);
            });
        }

        return ResponseContract::success_ok('Data status kawin dimuat.', [
            'statusKawins' => $query->paginate($perPage, ['*'], 'page', $page)->withQueryString(),
        ]);
    }

    public function create_status_kawin(): array
    {
        $row = StatusKawin::create([
            'kode_status_kawin' => strtoupper(trim((string) $this->getPayloadValue('kode_status_kawin'))),
            'status_kawin' => trim((string) $this->getPayloadValue('status_kawin')),
        ]);

        return ResponseContract::success_created('Status kawin berhasil ditambahkan.', ['status_kawin' => $row]);
    }

    public function update_status_kawin(): array
    {
        $kode = strtoupper(trim((string) $this->getPayloadValue('kode_status_kawin')));
        $row = StatusKawin::findOrFail($kode);
        $row->update([
            'status_kawin' => trim((string) $this->getPayloadValue('status_kawin')),
        ]);

        return ResponseContract::success_ok('Status kawin berhasil diperbarui.', ['status_kawin' => $row]);
    }

    public function delete_status_kawin(): array
    {
        $kode = strtoupper(trim((string) $this->getPayloadValue('kode_status_kawin')));
        $row = StatusKawin::findOrFail($kode);
        $row->delete();

        return ResponseContract::success_ok('Status kawin berhasil dihapus.');
    }

    private function resolvePerPage(): int
    {
        $perPage = (int) $this->getPayloadValue('per_page', 10);

        return in_array($perPage, [10, 25, 50, 100], true) ? $perPage : 10;
    }
}
