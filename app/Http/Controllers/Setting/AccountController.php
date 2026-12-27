<?php

namespace App\Http\Controllers\Setting;

use App\Http\Controllers\Controller;
use App\Services\SettingServices\FaceCade\AccountFacade;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AccountController extends Controller
{
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: VIEW / CLIENT FE (Halaman & Partial Async Account Information)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menampilkan shell halaman pengaturan profil akun pengguna.
     *
     * @route GET /setting/account (setting.account)
     */
    public function index(): View
    {
        return view('setting.account.index');
    }

    /**
     * Memuat partial form Account Information secara asynchronous dari users, users_karyawan & settings_user_profiles.
     *
     * @route GET /setting/account/async (setting.account.async)
     */
    public function indexAsync(Request $request): View
    {
        $res = AccountFacade::execute('get_account_profile', [
            'user_id' => $request->user()?->id,
        ], false, false);

        return view('setting.account.index_async', $res['data'] ?? []);
    }

    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: SERVICE / SERVER BE (Update Profil & Avatar Akun)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Memperbarui informasi akun, kontak karyawan terkait, dan preferensi user.
     *
     * @route PUT /setting/api-data/account (setting.account.update)
     */
    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:250',
            'skills' => 'nullable',
            'language' => 'required|in:id,en,ja',
            'timezone' => 'required|in:wib,wita,wit,utc',
            'date_format' => 'required|in:dd-mm-yyyy,yyyy-mm-dd,mm-dd-yyyy',
            'theme_mode' => 'required|in:light,dark,auto',
        ]);

        try {
            $res = AccountFacade::execute('update_account_profile', array_merge($validated, [
                'user_id' => $request->user()?->id,
            ]));

            return response()->json([
                'success' => $res['success'] ?? true,
                'message' => $res['message'] ?? 'Profil akun berhasil diperbarui.',
                'data' => $res['data'] ?? [],
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => collect($e->errors())->flatten()->first() ?? $e->getMessage(),
                'errors' => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Mengunggah foto profil akun pengguna.
     *
     * @route POST /setting/api-data/account/avatar (setting.account.avatar.upload)
     */
    public function uploadAvatar(Request $request): JsonResponse
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:3072',
        ]);

        try {
            $res = AccountFacade::execute('upload_avatar', [
                'user_id' => $request->user()?->id,
                'avatar' => $request->file('avatar'),
            ]);

            return response()->json([
                'success' => true,
                'message' => $res['message'] ?? 'Foto profil berhasil diperbarui.',
                'data' => $res['data'] ?? [],
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => collect($e->errors())->flatten()->first() ?? $e->getMessage(),
                'errors' => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Menghapus foto profil akun pengguna.
     *
     * @route DELETE /setting/api-data/account/avatar (setting.account.avatar.remove)
     */
    public function removeAvatar(Request $request): JsonResponse
    {
        try {
            $res = AccountFacade::execute('remove_avatar', [
                'user_id' => $request->user()?->id,
            ]);

            return response()->json([
                'success' => true,
                'message' => $res['message'] ?? 'Foto profil berhasil dihapus.',
            ]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
