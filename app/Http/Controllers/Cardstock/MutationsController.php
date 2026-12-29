<?php

declare(strict_types=1);

namespace App\Http\Controllers\Cardstock;

use App\Http\Controllers\Controller;
use App\Services\CardstockServices\FaceCade\CardstockMutationFacade;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller Log Mutasi & Pergerakan Stok Cardstock (/cardstock/mutations).
 * 0-Query HTTP Interface yang mendelegasikan query audit trail ke CardstockMutationFacade.
 */
class MutationsController extends Controller
{
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: VIEW / CLIENT FE (Rendering Shell & Partial Async)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menampilkan halaman shell Log Mutasi Stok Cardstock.
     *
     * @route GET /cardstock/mutations (cardstock.mutations)
     */
    public function index(): View
    {
        $filtersRes = CardstockMutationFacade::execute('get_filters', [], false, false);
        $data = $filtersRes['data'] ?? [];

        return view('cardstock.mutations', [
            'cabangs' => $data['cabangs'] ?? collect(),
            'defaultDate' => $data['default_date'] ?? date('Y-m-d'),
        ]);
    }

    /**
     * Memuat partial tabel log mutasi stok terpaginasi secara asynchronous.
     *
     * @route GET /cardstock/mutations/async (cardstock.mutations.async)
     */
    public function indexAsync(Request $request): View
    {
        $result = CardstockMutationFacade::execute('get_data', [
            'kode_cabang' => $request->query('kode_cabang', ''),
            'action' => $request->query('action', ''),
            'tipe' => $request->query('tipe', ''),
            'date_from' => $request->query('date_from', ''),
            'date_to' => $request->query('date_to', ''),
            'search' => $request->query('search', ''),
            'page' => $request->query('page', 1),
        ], false, false);

        return view('cardstock.mutations_async', [
            'mutations' => $result['data']['mutations'] ?? null,
        ]);
    }
}
