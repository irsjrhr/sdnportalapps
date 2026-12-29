<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Services\MasterServices\FaceCade\MasterHrFacade;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class KaryawanController extends Controller
{
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: VIEW / CLIENT FE (Halaman & Partial Async Karyawan)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menampilkan halaman Master Karyawan & mapping pivot users_karyawan.
     *
     * @route GET /master/karyawan (master.karyawan)
     */
    public function index(): View
    {
        $res = MasterHrFacade::execute('get_karyawan_options', [], false, false);

        return view('master.karyawan.index', $res['data'] ?? []);
    }

    /**
     * Memuat partial tabel Master Karyawan secara asynchronous.
     *
     * @route GET /master/karyawan/async (master.karyawan.async)
     */
    public function indexAsync(Request $request): View
    {
        $res = MasterHrFacade::execute('get_karyawans', [
            'search' => $request->query('search', ''),
            'kode_cabang' => $request->query('kode_cabang', ''),
            'kode_dept' => $request->query('kode_dept', ''),
            'kode_jabatan' => $request->query('kode_jabatan', ''),
            'per_page' => $request->query('per_page', 10),
            'page' => $request->query('page', 1),
        ], false, false);

        return view('master.karyawan.index_async', $res['data'] ?? []);
    }

    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: SERVICE / SERVER BE (CRUD Karyawan & Pivot users_karyawan)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menyimpan data karyawan baru beserta opsional relasi users_karyawan.
     *
     * @route POST /master/api-data/karyawan (master.karyawan.store)
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nik' => 'required|string|max:20',
            'no_bpjs' => 'nullable|string|max:30',
            'no_ktp' => 'nullable|string|max:20',
            'nama_karyawan' => 'required|string|max:120',
            'tempat_lahir' => 'nullable|string|max:60',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string|max:255',
            'no_hp' => 'nullable|string|max:20',
            'jenis_kelamin' => 'nullable|in:L,P',
            'kode_status_kawin' => 'nullable|string|max:10|exists:db_core.status_kawin,kode_status_kawin',
            'pendidikan_terakhir' => 'nullable|string|max:20',
            'kode_cabang' => 'required|string|max:10',
            'kode_dept' => 'required|string|max:10',
            'kode_jabatan' => 'required|string|max:10',
            'kode_region' => 'nullable|string|max:20|exists:db_core.mst_branch_region,territory_code',
            'tanggal_masuk' => 'nullable|date',
            'status_karyawan' => 'nullable|string|max:10|exists:db_core.mst_status_karyawan,kode_status_karyawan',
            'kode_jadwal' => 'nullable|string|max:10',
            'pin' => 'nullable|string|max:20',
            'tanggal_nonaktif' => 'nullable|date',
            'tanggal_off_gaji' => 'nullable|date',
            'lock_location' => 'nullable|in:0,1',
            'lock_jam_kerja' => 'nullable|in:0,1',
            'status_aktif_karyawan' => 'nullable|in:0,1',
            'nik_atasan' => 'nullable|string|max:20',
            'id_user' => 'nullable|integer',
            'akses_cabang' => 'nullable|array',
            'akses_cabang.*' => 'string|max:10',
        ]);

        try {
            $res = MasterHrFacade::execute('create_karyawan', $validated);

            return response()->json(['success' => true, 'message' => $res['message']], 201);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => collect($e->errors())->flatten()->first(), 'errors' => $e->errors()], 422);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Memperbarui data karyawan dan relasi pivot users_karyawan.
     *
     * @route PUT /master/api-data/karyawan/{nik} (master.karyawan.update)
     */
    public function update(Request $request, string $nik): JsonResponse
    {
        $validated = $request->validate([
            'no_bpjs' => 'nullable|string|max:30',
            'no_ktp' => 'nullable|string|max:20',
            'nama_karyawan' => 'required|string|max:120',
            'tempat_lahir' => 'nullable|string|max:60',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string|max:255',
            'no_hp' => 'nullable|string|max:20',
            'jenis_kelamin' => 'nullable|in:L,P',
            'kode_status_kawin' => 'nullable|string|max:10|exists:db_core.status_kawin,kode_status_kawin',
            'pendidikan_terakhir' => 'nullable|string|max:20',
            'kode_cabang' => 'required|string|max:10',
            'kode_dept' => 'required|string|max:10',
            'kode_jabatan' => 'required|string|max:10',
            'kode_region' => 'nullable|string|max:20|exists:db_core.mst_branch_region,territory_code',
            'tanggal_masuk' => 'nullable|date',
            'status_karyawan' => 'nullable|string|max:10|exists:db_core.mst_status_karyawan,kode_status_karyawan',
            'kode_jadwal' => 'nullable|string|max:10',
            'pin' => 'nullable|string|max:20',
            'tanggal_nonaktif' => 'nullable|date',
            'tanggal_off_gaji' => 'nullable|date',
            'lock_location' => 'nullable|in:0,1',
            'lock_jam_kerja' => 'nullable|in:0,1',
            'status_aktif_karyawan' => 'nullable|in:0,1',
            'nik_atasan' => 'nullable|string|max:20',
            'id_user' => 'nullable|integer',
            'akses_cabang' => 'nullable|array',
            'akses_cabang.*' => 'string|max:10',
        ]);

        try {
            $res = MasterHrFacade::execute('update_karyawan', array_merge($validated, ['nik' => $nik]));

            return response()->json(['success' => true, 'message' => $res['message']]);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => collect($e->errors())->flatten()->first(), 'errors' => $e->errors()], 422);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Menghapus data karyawan.
     *
     * @route DELETE /master/api-data/karyawan/{nik} (master.karyawan.destroy)
     */
    public function destroy(string $nik): JsonResponse
    {
        try {
            $res = MasterHrFacade::execute('delete_karyawan', ['nik' => $nik]);

            return response()->json(['success' => true, 'message' => $res['message']]);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => collect($e->errors())->flatten()->first(), 'errors' => $e->errors()], 422);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Menautkan User existing atau membuat akun User baru untuk karyawan (1 User = 1 Karyawan) via pivot users_karyawan.
     *
     * @route POST /master/api-data/karyawan/{nik}/link-user (master.karyawan.link-user)
     */
    public function linkUser(Request $request, string $nik): JsonResponse
    {
        $validated = $request->validate([
            'id_user' => 'nullable|integer',
            'username' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'password' => 'nullable|string|min:3|max:255',
            'role' => 'nullable|string|max:100',
        ]);

        try {
            $res = MasterHrFacade::execute('link_or_create_user_for_karyawan', array_merge($validated, ['nik' => $nik]));

            return response()->json(['success' => true, 'message' => $res['message']], 201);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => collect($e->errors())->flatten()->first(), 'errors' => $e->errors()], 422);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Melepas relasi pivot users_karyawan milik karyawan (tanpa menghapus akun User).
     *
     * @route DELETE /master/api-data/karyawan/{nik}/unlink-user (master.karyawan.unlink-user)
     */
    public function unlinkUser(string $nik): JsonResponse
    {
        try {
            $res = MasterHrFacade::execute('unlink_user_for_karyawan', ['nik' => $nik]);

            return response()->json(['success' => true, 'message' => $res['message']]);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => collect($e->errors())->flatten()->first(), 'errors' => $e->errors()], 422);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Memperbarui akses multi-cabang karyawan pada pivot karyawan_cabang.
     *
     * @route PUT /master/api-data/karyawan/{nik}/cabang (master.karyawan.sync-cabang)
     */
    public function syncCabang(Request $request, string $nik): JsonResponse
    {
        $validated = $request->validate([
            'kode_cabang' => 'nullable|string|max:10',
            'akses_cabang' => 'nullable|array',
            'akses_cabang.*' => 'string|max:10',
        ]);

        try {
            $res = MasterHrFacade::execute('sync_karyawan_cabang', [
                'nik' => $nik,
                'kode_cabang' => $validated['kode_cabang'] ?? null,
                'akses_cabang' => $validated['akses_cabang'] ?? [],
            ]);

            return response()->json(['success' => true, 'message' => $res['message']]);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => collect($e->errors())->flatten()->first(), 'errors' => $e->errors()], 422);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
