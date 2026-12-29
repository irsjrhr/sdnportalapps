<?php

declare(strict_types=1);

namespace App\Http\Controllers\Cardstock;

use App\Http\Controllers\Controller;
use App\Services\CardstockServices\FaceCade\ScanManagementFacade;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller Manage Data Scan Cardstock (/cardstock/scans — Grouped Per Cabang).
 * 0-Query HTTP Interface yang mendelegasikan seluruh logika ke ScanManagementFacade.
 */
class ScansController extends Controller
{
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: VIEW / CLIENT FE (Rendering Shell & Partial Async)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menampilkan halaman shell Manage Data Scan Cardstock.
     *
     * @route GET /cardstock/scans (cardstock.scans)
     */
    public function index(): View
    {
        $filtersRes = ScanManagementFacade::execute('get_filters', [], false, false);
        $data = $filtersRes['data'] ?? [];

        return view('cardstock.scans', [
            'cabangs' => $data['cabangs'] ?? collect(),
            'categories' => $data['categories'] ?? collect(),
            'defaultDate' => $data['default_date'] ?? date('Y-m-d'),
        ]);
    }

    /**
     * Memuat partial daftar data scan yang dikelompokkan per cabang secara asynchronous.
     *
     * @route GET /cardstock/scans/async (cardstock.scans.async)
     */
    public function indexAsync(Request $request): View
    {
        $result = ScanManagementFacade::execute('get_data', [
            'search' => $request->query('search', ''),
            'kode_cabang' => $request->query('kode_cabang', ''),
            'kategori_kegiatan_id' => $request->query('kategori_kegiatan_id', 0),
            'lokasi_stok' => $request->query('lokasi_stok', ''),
            'tipe' => $request->query('tipe', ''),
            'date_from' => $request->query('date_from', ''),
            'date_to' => $request->query('date_to', ''),
            'void_mode' => $request->query('void_mode', ''),
        ], false, false);

        $data = $result['data'] ?? [];

        return view('cardstock.scans_async', [
            'groups' => $data['groups'] ?? [],
        ]);
    }

    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: SERVICE / SERVER BE (Operasi Koreksi Qty/UoM & Hard Delete)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Memperbarui Qty & UoM pada baris item scan dengan optimistic locking (version).
     *
     * @route PUT /cardstock/api-data/scans/items/{detailId} (cardstock.scans.items.update)
     */
    public function updateItem(Request $request, int $detailId): JsonResponse
    {
        $result = ScanManagementFacade::execute('updateItem', [
            'detail_id' => $detailId,
            'qty' => $request->input('qty'),
            'uom_id' => $request->input('uom_id'),
            'version' => $request->input('version'),
            'reason' => $request->input('reason', 'Koreksi oleh Admin pada Manage Data Scan'),
        ]);

        return response()->json($result, (int) ($result['http_status'] ?? 200));
    }

    /**
     * Menghapus permanen (Hard Delete) baris item scan tanpa SoftDeletes.
     *
     * @route DELETE /cardstock/api-data/scans/items/{detailId} (cardstock.scans.items.destroy)
     */
    public function destroyItem(Request $request, int $detailId): JsonResponse
    {
        $result = ScanManagementFacade::execute('deleteItem', [
            'detail_id' => $detailId,
            'reason' => $request->input('reason', 'Dihapus permanen oleh Admin pada Manage Data Scan'),
        ]);

        return response()->json($result, (int) ($result['http_status'] ?? 200));
    }
}
