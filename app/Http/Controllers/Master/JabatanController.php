<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Services\MasterServices\FaceCade\MasterHrFacade;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class JabatanController extends Controller
{
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: VIEW / CLIENT FE (Halaman & Partial Async Jabatan)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menampilkan halaman Master Jabatan.
     *
     * @route GET /master/jabatan (master.jabatan)
     */
    public function index(): View
    {
        return view('master.jabatan.index');
    }

    /**
     * Memuat partial tabel Master Jabatan secara asynchronous.
     *
     * @route GET /master/jabatan/async (master.jabatan.async)
     */
    public function indexAsync(Request $request): View
    {
        $res = MasterHrFacade::execute('get_jabatans', [
            'search' => $request->query('search', ''),
            'per_page' => $request->query('per_page', 10),
            'page' => $request->query('page', 1),
        ], false, false);

        return view('master.jabatan.index_async', $res['data'] ?? []);
    }

    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: SERVICE / SERVER BE (CRUD Jabatan)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menyimpan data jabatan baru.
     *
     * @route POST /master/api-data/jabatan (master.jabatan.store)
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kode_jabatan' => 'required|string|max:10',
            'nama_jabatan' => 'required|string|max:100',
        ]);

        try {
            $res = MasterHrFacade::execute('create_jabatan', $validated);

            return response()->json(['success' => true, 'message' => $res['message']], 201);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => collect($e->errors())->flatten()->first(), 'errors' => $e->errors()], 422);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Memperbarui data jabatan.
     *
     * @route PUT /master/api-data/jabatan/{kode_jabatan} (master.jabatan.update)
     */
    public function update(Request $request, string $kode_jabatan): JsonResponse
    {
        $validated = $request->validate([
            'nama_jabatan' => 'required|string|max:100',
        ]);

        try {
            $res = MasterHrFacade::execute('update_jabatan', array_merge($validated, ['kode_jabatan' => $kode_jabatan]));

            return response()->json(['success' => true, 'message' => $res['message']]);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => collect($e->errors())->flatten()->first(), 'errors' => $e->errors()], 422);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Menghapus data jabatan.
     *
     * @route DELETE /master/api-data/jabatan/{kode_jabatan} (master.jabatan.destroy)
     */
    public function destroy(string $kode_jabatan): JsonResponse
    {
        try {
            $res = MasterHrFacade::execute('delete_jabatan', ['kode_jabatan' => $kode_jabatan]);

            return response()->json(['success' => true, 'message' => $res['message']]);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => collect($e->errors())->flatten()->first(), 'errors' => $e->errors()], 422);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
