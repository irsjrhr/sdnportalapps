<?php

declare(strict_types=1);

namespace App\Services\SettingServices\BusinessClass;

use App\Models\Master\User;
use App\Models\Setting\SettingsUserProfile;
use App\Services\Core\Pattern\BaseBusinessService;
use App\Services\Core\Pattern\ResponseContract;
use Illuminate\Http\UploadedFile;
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
            if (Schema::connection('pqsql-dbsdnprojectmanagement')->hasTable('users_karyawan')) {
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
            if (Schema::connection('pqsql-dbsdnprojectmanagement')->hasTable('settings_user_profiles')) {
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
        $username = trim((string) $this->getPayloadValue('username', ''));
        $email = trim((string) $this->getPayloadValue('email'));

        if ($username !== '' && User::where('username', $username)->where('id', '!=', $user->id)->exists()) {
            throw ValidationException::withMessages(['username' => ['Username sudah digunakan oleh akun lain.']]);
        }
        if (User::where('email', $email)->where('id', '!=', $user->id)->exists()) {
            throw ValidationException::withMessages(['email' => ['Email sudah digunakan oleh akun lain.']]);
        }

        $user->update([
            'name' => $name,
            'username' => $username !== '' ? $username : null,
            'email' => $email,
        ]);

        // Sinkronisasi no_hp & alamat ke tabel karyawan jika user terhubung via users_karyawan
        if (Schema::connection('pqsql-dbsdnprojectmanagement')->hasTable('users_karyawan')) {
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

        $skills = $this->getPayloadValue('skills', []);
        if (is_string($skills)) {
            $decoded = json_decode($skills, true);
            $skills = is_array($decoded) ? $decoded : array_filter(array_map('trim', explode(',', $skills)));
        }

        $profileAttrs = [
            'bio' => trim((string) $this->getPayloadValue('bio', '')) ?: null,
            'skills' => is_array($skills) ? $skills : [],
            'language' => (string) $this->getPayloadValue('language', 'id'),
            'timezone' => (string) $this->getPayloadValue('timezone', 'wib'),
            'date_format' => (string) $this->getPayloadValue('date_format', 'dd-mm-yyyy'),
            'theme_mode' => (string) $this->getPayloadValue('theme_mode', 'light'),
        ];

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
     * Mengunggah dan mengganti foto profil akun pada storage/app/public/avatars.
     */
    public function upload_avatar(): array
    {
        $userId = (int) $this->getPayloadValue('user_id');
        /** @var UploadedFile|null $file */
        $file = $this->getPayloadValue('avatar');
        if (! $file instanceof UploadedFile) {
            throw ValidationException::withMessages(['avatar' => ['File foto profil wajib dipilih.']]);
        }

        $profile = SettingsUserProfile::where('user_id', $userId)->first();
        if ($profile && $profile->avatar_path && Storage::disk('public')->exists($profile->avatar_path)) {
            Storage::disk('public')->delete($profile->avatar_path);
        }

        $path = $file->store('avatars', 'public');

        if ($profile) {
            $profile->update(['avatar_path' => $path]);
        } else {
            $profile = SettingsUserProfile::create([
                'user_id' => $userId,
                'avatar_path' => $path,
            ]);
        }

        return ResponseContract::success_ok('Foto profil berhasil diperbarui.', [
            'avatar_url' => asset('storage/' . $path),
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
            if (Storage::disk('public')->exists($profile->avatar_path)) {
                Storage::disk('public')->delete($profile->avatar_path);
            }
            $profile->update(['avatar_path' => null]);
        }

        return ResponseContract::success_ok('Foto profil berhasil dihapus.');
    }
}
