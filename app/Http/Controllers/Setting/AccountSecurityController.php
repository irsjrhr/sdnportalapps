<?php

namespace App\Http\Controllers\Setting;

use App\Http\Controllers\Controller;
use App\Services\SettingServices\FaceCade\AccountFacade;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AccountSecurityController extends Controller
{
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: VIEW / CLIENT FE (Halaman & Partial Async Account Security)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menampilkan shell halaman pengaturan keamanan akun pribadi (password & riwayat login).
     *
     * @route GET /setting/account-security (setting.account-security)
     */
    public function index(): View
    {
        return view('setting.account-security.index');
    }

    /**
     * Memuat partial keamanan akun dinamis (info password & log_logins) secara asynchronous.
     *
     * @route GET /setting/account-security/async (setting.account-security.async)
     */
    public function indexAsync(Request $request): View
    {
        $res = AccountFacade::execute('get_account_security', [
            'user_id' => $request->user()?->id,
        ], false, false);

        return view('setting.account-security.index_async', $res['data'] ?? []);
    }

    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: SERVICE / SERVER BE (Pembaruan Kata Sandi Akun)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Memperbarui kata sandi akun pengguna yang sedang login.
     *
     * @route PUT /setting/api-data/account-security/password (setting.account-security.password)
     */
    public function updatePassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        try {
            $res = AccountFacade::execute('update_account_password', array_merge($validated, [
                'user_id' => $request->user()?->id,
            ]));

            return response()->json([
                'success' => $res['success'] ?? true,
                'message' => $res['message'] ?? 'Password akun berhasil diperbarui.',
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
}
