<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Services\MasterServices\FaceCade\MasterHrFacade;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DepartemenController extends Controller
{
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: VIEW / CLIENT FE (Halaman & Partial Async Departemen)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menampilkan halaman Master Departemen.
     *
     * @route GET /master/departemen (master.departemen)
     */
    public function index(): View
    {
        return view('master.departemen.index');
    }

    /**
     * Memuat partial tabel Master Departemen secara asynchronous.
     *
     * @route GET /master/departemen/async (master.departemen.async)
     */
    public function indexAsync(Request $request): View
    {
        $res = MasterHrFacade::execute('get_departemens', [
            'search' => $request->query('search', ''),
            'per_page' => $request->query('per_page', 10),
            'page' => $request->query('page', 1),
        ], false, false);

        return view('master.departemen.index_async', $res['data'] ?? []);
    }

    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: SERVICE / SERVER BE (CRUD Departemen)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menyimpan data departemen baru.
     *
     * @route POST /master/api-data/departemen (master.departemen.store)
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kode_dept' => 'required|string|max:10',
            'nama_dept' => 'required|string|max:100',
        ]);

        try {
            $res = MasterHrFacade::execute('create_departemen', $validated);

            return response()->json(['success' => true, 'message' => $res['message']], 201);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => collect($e->errors())->flatten()->first(), 'errors' => $e->errors()], 422);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Memperbarui data departemen.
     *
     * @route PUT /master/api-data/departemen/{kode_dept} (master.departemen.update)
     */
    public function update(Request $request, string $kode_dept): JsonResponse
    {
        $validated = $request->validate([
            'nama_dept' => 'required|string|max:100',
        ]);

        try {
            $res = MasterHrFacade::execute('update_departemen', array_merge($validated, ['kode_dept' => $kode_dept]));

            return response()->json(['success' => true, 'message' => $res['message']]);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => collect($e->errors())->flatten()->first(), 'errors' => $e->errors()], 422);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Menghapus data departemen.
     *
     * @route DELETE /master/api-data/departemen/{kode_dept} (master.departemen.destroy)
     */
    public function destroy(string $kode_dept): JsonResponse
    {
        try {
            $res = MasterHrFacade::execute('delete_departemen', ['kode_dept' => $kode_dept]);

            return response()->json(['success' => true, 'message' => $res['message']]);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => collect($e->errors())->flatten()->first(), 'errors' => $e->errors()], 422);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
