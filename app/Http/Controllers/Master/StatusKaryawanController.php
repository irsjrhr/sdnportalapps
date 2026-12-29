<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Services\MasterServices\FaceCade\MasterHrFacade;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StatusKaryawanController extends Controller
{
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: VIEW / CLIENT FE (Halaman & Partial Async Status Karyawan)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menampilkan halaman Master Status Karyawan (mst_status_karyawan).
     *
     * @route GET /master/status-karyawan (master.status-karyawan)
     */
    public function index(): View
    {
        return view('master.status_karyawan.index');
    }

    /**
     * Memuat partial tabel Master Status Karyawan secara asynchronous.
     *
     * @route GET /master/status-karyawan/async (master.status-karyawan.async)
     */
    public function indexAsync(Request $request): View
    {
        $res = MasterHrFacade::execute('get_status_karyawans', [
            'search' => $request->query('search', ''),
            'per_page' => $request->query('per_page', 10),
            'page' => $request->query('page', 1),
        ], false, false);

        return view('master.status_karyawan.index_async', $res['data'] ?? []);
    }

    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: SERVICE / SERVER BE (CRUD Status Karyawan)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menyimpan status karyawan baru.
     *
     * @route POST /master/api-data/status-karyawan (master.status-karyawan.store)
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kode_status_karyawan' => 'required|string|max:10',
            'status_karyawan' => 'required|string|max:100',
        ]);

        try {
            $res = MasterHrFacade::execute('create_status_karyawan', $validated);

            return response()->json(['success' => true, 'message' => $res['message']], 201);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => collect($e->errors())->flatten()->first(), 'errors' => $e->errors()], 422);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Memperbarui status karyawan.
     *
     * @route PUT /master/api-data/status-karyawan/{kode_status_karyawan} (master.status-karyawan.update)
     */
    public function update(Request $request, string $kode_status_karyawan): JsonResponse
    {
        $validated = $request->validate([
            'status_karyawan' => 'required|string|max:100',
        ]);

        try {
            $res = MasterHrFacade::execute('update_status_karyawan', array_merge($validated, ['kode_status_karyawan' => $kode_status_karyawan]));

            return response()->json(['success' => true, 'message' => $res['message']]);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => collect($e->errors())->flatten()->first(), 'errors' => $e->errors()], 422);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Menghapus status karyawan (dengan validasi relasi karyawan di Observer).
     *
     * @route DELETE /master/api-data/status-karyawan/{kode_status_karyawan} (master.status-karyawan.destroy)
     */
    public function destroy(string $kode_status_karyawan): JsonResponse
    {
        try {
            $res = MasterHrFacade::execute('delete_status_karyawan', ['kode_status_karyawan' => $kode_status_karyawan]);

            return response()->json(['success' => true, 'message' => $res['message']]);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => collect($e->errors())->flatten()->first(), 'errors' => $e->errors()], 422);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
