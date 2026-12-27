<?php

namespace App\Http\Controllers\Setting;

use App\Http\Controllers\Controller;
use App\Services\SettingServices\FaceCade\UiTemplatingFacade;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UiTemplatingController extends Controller
{
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: VIEW / CLIENT FE (Pengaturan UI View Templating Sidebar)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menampilkan shell halaman konfigurasi UI View Templating Sidebar pada General Settings.
     *
     * @route GET /setting/ui-templating (setting.ui-templating)
     */
    public function index(): View
    {
        return view('setting.ui-templating.index');
    }

    /**
     * Memuat partial form konfigurasi warna Secondary Sidebar secara asynchronous per App.
     *
     * @route GET /setting/ui-templating/async (setting.ui-templating.async)
     */
    public function indexAsync(Request $request): View
    {
        $res = UiTemplatingFacade::execute('get_templates', [
            'app_id' => $request->query('app_id'),
        ], false, false);

        return view('setting.ui-templating.index_async', $res['data'] ?? []);
    }

    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: SERVICE / SERVER BE (Simpan & Reset Warna Secondary Sidebar)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menyimpan konfigurasi warna Secondary Sidebar (Global Default atau override per App) ke database.
     *
     * @route POST /setting/api-data/ui-templating (setting.ui-templating.save)
     */
    public function save(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'app_id' => 'nullable|string',
            'template_name' => 'nullable|string|max:100',
            'secondary_sidebar_bg' => 'required|string|max:20',
            'secondary_sidebar_font' => 'nullable|string|max:80',
            'secondary_sidebar_font_color' => 'nullable|string|max:20',
        ]);

        try {
            $res = UiTemplatingFacade::execute('save_template', [
                'app_id' => $validated['app_id'] ?? null,
                'template_name' => $validated['template_name'] ?? '',
                'secondary_sidebar_bg' => $validated['secondary_sidebar_bg'],
                'secondary_sidebar_font' => $validated['secondary_sidebar_font'] ?? 'Plus Jakarta Sans',
                'secondary_sidebar_font_color' => $validated['secondary_sidebar_font_color'] ?? 'auto',
            ]);

            return response()->json([
                'success' => $res['success'] ?? true,
                'message' => $res['message'] ?? 'Warna Secondary Sidebar berhasil disimpan.',
                'data' => $res['data'] ?? [],
            ], $res['http_status'] ?? 200);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => collect($e->errors())->flatten()->first() ?? $e->getMessage(),
                'errors' => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Mereset warna Secondary Sidebar Global Default atau menghapus override App.
     *
     * @route POST /setting/api-data/ui-templating/reset (setting.ui-templating.reset)
     */
    public function reset(Request $request): JsonResponse
    {
        try {
            $res = UiTemplatingFacade::execute('reset_template', [
                'app_id' => $request->input('app_id'),
            ]);

            return response()->json([
                'success' => $res['success'] ?? true,
                'message' => $res['message'] ?? 'Warna Secondary Sidebar berhasil direset.',
            ], $res['http_status'] ?? 200);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => collect($e->errors())->flatten()->first() ?? $e->getMessage(),
                'errors' => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
