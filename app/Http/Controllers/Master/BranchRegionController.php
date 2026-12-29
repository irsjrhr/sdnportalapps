<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Services\MasterServices\FaceCade\MasterHrFacade;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BranchRegionController extends Controller
{
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: VIEW / CLIENT FE (Halaman & Partial Async Branch Region)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menampilkan halaman Master Branch Region (mst_branch_region).
     *
     * @route GET /master/branch-region (master.branch-region)
     */
    public function index(): View
    {
        return view('master.branch_region.index');
    }

    /**
     * Memuat partial tabel Master Branch Region secara asynchronous.
     *
     * @route GET /master/branch-region/async (master.branch-region.async)
     */
    public function indexAsync(Request $request): View
    {
        $res = MasterHrFacade::execute('get_branch_regions', [
            'search' => $request->query('search', ''),
            'per_page' => $request->query('per_page', 10),
            'page' => $request->query('page', 1),
        ], false, false);

        return view('master.branch_region.index_async', $res['data'] ?? []);
    }

    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: SERVICE / SERVER BE (CRUD Branch Region)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menyimpan branch region baru.
     *
     * @route POST /master/api-data/branch-region (master.branch-region.store)
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'territory_code' => 'required|string|max:20',
            'region' => 'required|string|max:100',
            'is_active' => 'nullable|boolean',
        ]);

        try {
            $res = MasterHrFacade::execute('create_branch_region', $validated);

            return response()->json(['success' => true, 'message' => $res['message']], 201);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => collect($e->errors())->flatten()->first(), 'errors' => $e->errors()], 422);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Memperbarui branch region.
     *
     * @route PUT /master/api-data/branch-region/{territory_code} (master.branch-region.update)
     */
    public function update(Request $request, string $territory_code): JsonResponse
    {
        $validated = $request->validate([
            'region' => 'required|string|max:100',
            'is_active' => 'nullable|boolean',
        ]);

        try {
            $res = MasterHrFacade::execute('update_branch_region', array_merge($validated, ['territory_code' => $territory_code]));

            return response()->json(['success' => true, 'message' => $res['message']]);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => collect($e->errors())->flatten()->first(), 'errors' => $e->errors()], 422);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Menghapus branch region (dengan validasi relasi karyawan di Observer).
     *
     * @route DELETE /master/api-data/branch-region/{territory_code} (master.branch-region.destroy)
     */
    public function destroy(string $territory_code): JsonResponse
    {
        try {
            $res = MasterHrFacade::execute('delete_branch_region', ['territory_code' => $territory_code]);

            return response()->json(['success' => true, 'message' => $res['message']]);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => collect($e->errors())->flatten()->first(), 'errors' => $e->errors()], 422);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
