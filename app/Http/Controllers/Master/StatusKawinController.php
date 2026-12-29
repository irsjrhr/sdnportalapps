<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Services\MasterServices\FaceCade\MasterHrFacade;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StatusKawinController extends Controller
{
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: VIEW / CLIENT FE (Halaman & Partial Async Status Kawin)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menampilkan halaman Master Status Kawin (status_kawin).
     *
     * @route GET /master/status-kawin (master.status-kawin)
     */
    public function index(): View
    {
        return view('master.status_kawin.index');
    }

    /**
     * Memuat partial tabel Master Status Kawin secara asynchronous.
     *
     * @route GET /master/status-kawin/async (master.status-kawin.async)
     */
    public function indexAsync(Request $request): View
    {
        $res = MasterHrFacade::execute('get_status_kawins', [
            'search' => $request->query('search', ''),
            'per_page' => $request->query('per_page', 10),
            'page' => $request->query('page', 1),
        ], false, false);

        return view('master.status_kawin.index_async', $res['data'] ?? []);
    }

    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: SERVICE / SERVER BE (CRUD Status Kawin)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menyimpan status kawin baru.
     *
     * @route POST /master/api-data/status-kawin (master.status-kawin.store)
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kode_status_kawin' => 'required|string|max:10',
            'status_kawin' => 'required|string|max:100',
        ]);

        try {
            $res = MasterHrFacade::execute('create_status_kawin', $validated);

            return response()->json(['success' => true, 'message' => $res['message']], 201);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => collect($e->errors())->flatten()->first(), 'errors' => $e->errors()], 422);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Memperbarui status kawin.
     *
     * @route PUT /master/api-data/status-kawin/{kode_status_kawin} (master.status-kawin.update)
     */
    public function update(Request $request, string $kode_status_kawin): JsonResponse
    {
        $validated = $request->validate([
            'status_kawin' => 'required|string|max:100',
        ]);

        try {
            $res = MasterHrFacade::execute('update_status_kawin', array_merge($validated, ['kode_status_kawin' => $kode_status_kawin]));

            return response()->json(['success' => true, 'message' => $res['message']]);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => collect($e->errors())->flatten()->first(), 'errors' => $e->errors()], 422);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Menghapus status kawin (dengan validasi relasi karyawan di Observer).
     *
     * @route DELETE /master/api-data/status-kawin/{kode_status_kawin} (master.status-kawin.destroy)
     */
    public function destroy(string $kode_status_kawin): JsonResponse
    {
        try {
            $res = MasterHrFacade::execute('delete_status_kawin', ['kode_status_kawin' => $kode_status_kawin]);

            return response()->json(['success' => true, 'message' => $res['message']]);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => collect($e->errors())->flatten()->first(), 'errors' => $e->errors()], 422);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
