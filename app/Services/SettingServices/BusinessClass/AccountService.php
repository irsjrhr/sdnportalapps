<?php

declare(strict_types=1);

namespace App\Services\SettingServices\BusinessClass;

use App\Models\Logging\LogLogin;
use App\Models\Master\User;
use App\Models\Setting\SettingsUserProfile;
use App\Services\Core\Pattern\BaseBusinessService;
use App\Services\Core\Pattern\ResponseContract;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AccountService extends BaseBusinessService
{
    /**
     * Mengambil data profil akun user login beserta data kepegawaian (users_karyawan -> karyawan -> cabang/departemen/jabatan)
     * dan preferensi akun (settings_user_profiles).
     */
    public function get_account_profile(): array
    {
        $userId = (int) $this->getPayloadValue('user_id');
        $user = User::with('roles:id,name')->findOrFail($userId);

        $karyawan = null;
        try {
            if (Schema::connection('pqsql_db_sdnportalapps')->hasTable('users_karyawan')) {
                $user->load([
                    'userKaryawan.karyawan.cabang:kode_cabang,nama_cabang',
                    'userKaryawan.karyawan.departemen:kode_dept,nama_dept',
                    'userKaryawan.karyawan.jabatan:kode_jabatan,nama_jabatan',
                ]);
                $karyawan = $user->userKaryawan?->karyawan;
            }
        } catch (\Throwable $e) {
            $karyawan = null;
        }

        $profile = null;
        try {
            if (Schema::connection('pqsql_db_sdnportalapps')->hasTable('settings_user_profiles')) {
                $profile = SettingsUserProfile::where('user_id', $user->id)->first();
            }
        } catch (\Throwable $e) {
            $profile = null;
        }

        return ResponseContract::success_ok('Data profil akun dimuat.', [
            'user' => $user,
            'karyawan' => $karyawan,
            'profile' => $profile,
            'role_names' => $user->getRoleNames()->implode(', ') ?: 'User',
        ]);
    }

    /**
     * Memperbarui identitas user, kontak karyawan (jika terhubung via users_karyawan), dan preferensi settings_user_profiles.
     */
    public function update_account_profile(): array
    {
        $userId = (int) $this->getPayloadValue('user_id');
        $user = User::findOrFail($userId);

        $name = trim((string) $this->getPayloadValue('name'));

        $user->update([
            'name' => $name,
        ]);

        // Sinkronisasi no_hp & alamat ke tabel karyawan jika user terhubung via users_karyawan
        if (Schema::connection('pqsql_db_sdnportalapps')->hasTable('users_karyawan')) {
            $user->load('userKaryawan.karyawan');
            $karyawan = $user->userKaryawan?->karyawan;
            if ($karyawan) {
                $karyawanData = [];
                if ($this->payloadHas('no_hp')) {
                    $karyawanData['no_hp'] = trim((string) $this->getPayloadValue('no_hp')) ?: null;
                }
                if ($this->payloadHas('alamat')) {
                    $karyawanData['alamat'] = trim((string) $this->getPayloadValue('alamat')) ?: null;
                }
                if (! empty($karyawanData)) {
                    $karyawan->update($karyawanData);
                }
            }
        }

        $profileAttrs = [
            'bio' => trim((string) $this->getPayloadValue('bio', '')) ?: null,
        ];
        if ($this->payloadHas('skills')) {
            $skills = $this->getPayloadValue('skills', []);
            if (is_string($skills)) {
                $decoded = json_decode($skills, true);
                $skills = is_array($decoded) ? $decoded : array_filter(array_map('trim', explode(',', $skills)));
            }
            $profileAttrs['skills'] = is_array($skills) ? $skills : [];
        }
        foreach (['language', 'timezone', 'date_format', 'theme_mode'] as $prefField) {
            if ($this->payloadHas($prefField)) {
                $profileAttrs[$prefField] = (string) $this->getPayloadValue($prefField);
            }
        }

        $profile = SettingsUserProfile::where('user_id', $user->id)->first();
        if ($profile) {
            $profile->update($profileAttrs);
        } else {
            $profile = SettingsUserProfile::create(array_merge(['user_id' => $user->id], $profileAttrs));
        }

        return ResponseContract::success_ok('Profil & preferensi akun berhasil diperbarui.', [
            'user' => $user->fresh(),
            'profile' => $profile->fresh(),
        ]);
    }

    /**
     * Mengunggah dan mengganti foto profil akun pada storage/app/uploadapp/{nama_users}/
     * dengan terlebih dahulu menghapus foto lama milik user.
     */
    public function upload_avatar(): array
    {
        $userId = (int) $this->getPayloadValue('user_id');
        $user = User::findOrFail($userId);

        /** @var UploadedFile|null $file */
        $file = $this->getPayloadValue('avatar');
        if (! $file instanceof UploadedFile) {
            throw ValidationException::withMessages(['avatar' => ['File foto profil wajib dipilih.']]);
        }

        $rawName = trim((string) ($user->username ?: $user->name ?: ('user_' . $user->id)));
        $userFolder = trim((string) preg_replace('/[^a-zA-Z0-9._-]+/', '_', strtolower($rawName)), '._-') ?: ('user_' . $user->id);

        $profile = SettingsUserProfile::where('user_id', $userId)->first();
        $this->deleteStoredAvatar($profile?->avatar_path, $userFolder);

        $path = $file->store($userFolder, 'uploadapp');

        if ($profile) {
            $profile->update(['avatar_path' => $path]);
        } else {
            $profile = SettingsUserProfile::create([
                'user_id' => $userId,
                'avatar_path' => $path,
            ]);
        }

        return ResponseContract::success_ok('Foto profil berhasil diperbarui.', [
            'avatar_url' => SettingsUserProfile::resolveAvatarUrl($path, $user->name ?? 'User'),
            'avatar_path' => $path,
        ]);
    }

    /**
     * Menghapus foto profil akun dari storage dan database.
     */
    public function remove_avatar(): array
    {
        $userId = (int) $this->getPayloadValue('user_id');
        $profile = SettingsUserProfile::where('user_id', $userId)->first();

        if ($profile && $profile->avatar_path) {
            $this->deleteStoredAvatar($profile->avatar_path);
            $profile->update(['avatar_path' => null]);
        }

        return ResponseContract::success_ok('Foto profil berhasil dihapus.');
    }

    /**
     * Mengambil data keamanan akun dinamis (informasi user & riwayat log_logins terbaru).
     */
    public function get_account_security(): array
    {
        $userId = (int) $this->getPayloadValue('user_id');
        $user = User::findOrFail($userId);

        $loginLogs = collect();
        try {
            if (Schema::connection('pqsql_db_sdnportalapps')->hasTable('log_logins')) {
                $loginLogs = LogLogin::where('user_id', $user->id)
                    ->orderByDesc('logged_at')
                    ->limit(8)
                    ->get(['id', 'auth_provider', 'event', 'status', 'ip_address', 'user_agent', 'message', 'logged_at']);
            }
        } catch (\Throwable $e) {
            $loginLogs = collect();
        }

        return ResponseContract::success_ok('Data keamanan akun dimuat.', [
            'user' => $user,
            'loginLogs' => $loginLogs,
        ]);
    }

    /**
     * Memperbarui kata sandi akun login user dengan verifikasi password saat ini.
     */
    public function update_account_password(): array
    {
        $userId = (int) $this->getPayloadValue('user_id');
        $user = User::findOrFail($userId);

        $currentPassword = (string) $this->getPayloadValue('current_password', '');
        $newPassword = (string) $this->getPayloadValue('password', '');

        if (! Hash::check($currentPassword, (string) $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => ['Password saat ini tidak sesuai.'],
            ]);
        }

        $user->update([
            'password' => Hash::make($newPassword),
        ]);

        return ResponseContract::success_ok('Password akun berhasil diperbarui.');
    }

    /**
     * Menghapus file foto profil lama dari disk uploadapp/public serta membersihkan file sisa pada folder user.
     */
    private function deleteStoredAvatar(?string $avatarPath, ?string $userFolder = null): void
    {
        if ($avatarPath) {
            foreach (['uploadapp', 'public'] as $disk) {
                if (Storage::disk($disk)->exists($avatarPath)) {
                    Storage::disk($disk)->delete($avatarPath);
                }
            }
            $legacyImgApp = storage_path('app/imgapp/' . ltrim($avatarPath, '/'));
            if (is_file($legacyImgApp)) {
                @unlink($legacyImgApp);
            }
        }

        if ($userFolder && Storage::disk('uploadapp')->exists($userFolder)) {
            $existingFiles = Storage::disk('uploadapp')->files($userFolder);
            if (! empty($existingFiles)) {
                Storage::disk('uploadapp')->delete($existingFiles);
            }
        }
    }
}
