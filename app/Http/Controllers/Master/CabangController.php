<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Services\MasterServices\FaceCade\MasterHrFacade;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CabangController extends Controller
{
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: VIEW / CLIENT FE (Halaman & Partial Async Cabang)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menampilkan halaman Master Cabang.
     *
     * @route GET /master/cabang (master.cabang)
     */
    public function index(): View
    {
        return view('master.cabang.index');
    }

    /**
     * Memuat partial tabel Master Cabang secara asynchronous.
     *
     * @route GET /master/cabang/async (master.cabang.async)
     */
    public function indexAsync(Request $request): View
    {
        $res = MasterHrFacade::execute('get_cabangs', [
            'search' => $request->query('search', ''),
            'per_page' => $request->query('per_page', 10),
            'page' => $request->query('page', 1),
        ], false, false);

        return view('master.cabang.index_async', $res['data'] ?? []);
    }

    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: SERVICE / SERVER BE (CRUD Cabang)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menyimpan data cabang baru.
     *
     * @route POST /master/api-data/cabang (master.cabang.store)
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kode_cabang' => 'required|string|max:10',
            'nama_cabang' => 'required|string|max:100',
            'alamat_cabang' => 'nullable|string|max:255',
            'telepon_cabang' => 'nullable|string|max:20',
            'lat' => 'nullable|string|max:30',
            'long' => 'nullable|string|max:30',
            'radius_cabang' => 'nullable|integer|min:0|max:32767',
        ]);

        try {
            $res = MasterHrFacade::execute('create_cabang', $validated);

            return response()->json(['success' => true, 'message' => $res['message']], 201);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => collect($e->errors())->flatten()->first(), 'errors' => $e->errors()], 422);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Memperbarui data cabang.
     *
     * @route PUT /master/api-data/cabang/{kode_cabang} (master.cabang.update)
     */
    public function update(Request $request, string $kode_cabang): JsonResponse
    {
        $validated = $request->validate([
            'nama_cabang' => 'required|string|max:100',
            'alamat_cabang' => 'nullable|string|max:255',
            'telepon_cabang' => 'nullable|string|max:20',
            'lat' => 'nullable|string|max:30',
            'long' => 'nullable|string|max:30',
            'radius_cabang' => 'nullable|integer|min:0|max:32767',
        ]);

        try {
            $res = MasterHrFacade::execute('update_cabang', array_merge($validated, ['kode_cabang' => $kode_cabang]));

            return response()->json(['success' => true, 'message' => $res['message']]);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => collect($e->errors())->flatten()->first(), 'errors' => $e->errors()], 422);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Menghapus data cabang.
     *
     * @route DELETE /master/api-data/cabang/{kode_cabang} (master.cabang.destroy)
     */
    public function destroy(string $kode_cabang): JsonResponse
    {
        try {
            $res = MasterHrFacade::execute('delete_cabang', ['kode_cabang' => $kode_cabang]);

            return response()->json(['success' => true, 'message' => $res['message']]);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => collect($e->errors())->flatten()->first(), 'errors' => $e->errors()], 422);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
