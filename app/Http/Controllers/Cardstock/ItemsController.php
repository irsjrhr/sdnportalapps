<?php

namespace App\Http\Controllers\Cardstock;

use App\Http\Controllers\Controller;
use App\Services\CardstockServices\FaceCade\SkuMasterFacade;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ItemsController extends Controller
{
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: VIEW / CLIENT FE (Rendering Shell & Partial HTML Async)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menampilkan halaman Master Product & UoM Dinamis Cardstock (Blank Start).
     *
     * @route GET /master/cardstock/items (cardstock.items)
     */
    public function index(): View
    {
        return view('cardstock.items');
    }

    /**
     * Memuat partial HTML tabel Master Product secara asynchronous (Blank Start min. 3 karakter).
     *
     * @route GET /master/cardstock/items/async (cardstock.items.async)
     */
    public function indexAsync(Request $request): View
    {
        $res = SkuMasterFacade::execute('get_data', $request->only(['search', 'status', 'per_page']), recordLog: false);

        return view('cardstock.items_async', [
            'blankStart' => (bool) ($res['data']['blank_start'] ?? true),
            'search' => (string) ($res['data']['search'] ?? ''),
            'items' => $res['data']['items'] ?? collect(),
            'dbError' => ($res['success'] ?? false) ? null : ($res['message'] ?? 'Gagal memuat Master Product.'),
        ]);
    }

    /**
     * Lookup cepat SKU aktif (min. 3 karakter) untuk dropdown Saldo Awal & Input Manual.
     *
     * @route GET /cardstock/items/quick-lookup (cardstock.items.quick-lookup)
     */
    public function quickLookup(Request $request): JsonResponse
    {
        $res = SkuMasterFacade::execute('get_quick_lookup', ['q' => $request->query('q', '')], recordLog: false);

        return response()->json($res);
    }

    /**
     * Lookup SKU aktif berdasarkan barcode eksak (mendukung 1 barcode -> multi-SKU).
     *
     * @route GET /cardstock/items/by-barcode (cardstock.items.by-barcode)
     */
    public function lookupByBarcode(Request $request): JsonResponse
    {
        $res = SkuMasterFacade::execute('get_by_barcode', ['barcode' => $request->query('barcode', '')], recordLog: false);

        return response()->json($res, ($res['success'] ?? false) ? 200 : 422);
    }

    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: SERVICE / SERVER BE (Mutasi Data via 3-Tier Services Pipeline)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menyimpan Master SKU baru beserta multi-barcode dan UoM dinamis (L1..Ln).
     *
     * @route POST /master/api-data/cardstock/items (cardstock.items.store)
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'sku_code' => 'required|string|max:60',
            'sku_name' => 'required|string|max:255',
            'variant_label' => 'nullable|string|max:120',
            'barcodes' => 'nullable',
            'uoms' => 'required|array|min:1',
            'uoms.*.uom_level' => 'required|integer|min:1',
            'uoms.*.uom_code' => 'required|string|max:30',
            'uoms.*.uom_name' => 'required|string|max:60',
            'uoms.*.conv_to_base_pcs' => 'nullable|numeric|gt:0',
        ]);

        $res = SkuMasterFacade::execute('store', $validated);

        return $this->crudResponse($request, $res, 'cardstock.items', 'Gagal menambah Master SKU.');
    }

    /**
     * Memperbarui Master SKU, barcode, dan UoM dinamis tanpa hard delete.
     *
     * @route PUT /master/api-data/cardstock/items/{id} (cardstock.items.update)
     */
    public function update(Request $request, int $id): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'sku_code' => 'required|string|max:60',
            'sku_name' => 'required|string|max:255',
            'variant_label' => 'nullable|string|max:120',
            'barcodes' => 'nullable',
            'uoms' => 'required|array|min:1',
            'uoms.*.uom_level' => 'required|integer|min:1',
            'uoms.*.uom_code' => 'required|string|max:30',
            'uoms.*.uom_name' => 'required|string|max:60',
            'uoms.*.conv_to_base_pcs' => 'nullable|numeric|gt:0',
        ]);

        $validated['sku_id'] = $id;
        $res = SkuMasterFacade::execute('update', $validated);

        return $this->crudResponse($request, $res, 'cardstock.items', 'Gagal memperbarui Master SKU.');
    }

    /**
     * Mengubah status is_active Master SKU (tanpa hard delete).
     *
     * @route PATCH /master/api-data/cardstock/items/{id}/toggle-active (cardstock.items.toggle-active)
     */
    public function toggleActive(Request $request, int $id): RedirectResponse|JsonResponse
    {
        $res = SkuMasterFacade::execute('toggle_active', ['sku_id' => $id]);

        return $this->crudResponse($request, $res, 'cardstock.items', 'Gagal mengubah status Master SKU.');
    }
}
