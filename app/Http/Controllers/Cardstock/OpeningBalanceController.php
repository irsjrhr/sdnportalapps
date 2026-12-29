<?php

namespace App\Http\Controllers\Cardstock;

use App\Http\Controllers\Controller;
use App\Services\CardstockServices\FaceCade\OpeningBalanceFacade;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OpeningBalanceController extends Controller
{
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: VIEW / CLIENT FE (Rendering Shell & Partial HTML Async)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menampilkan halaman Saldo Awal Bulan Cardstock.
     *
     * @route GET /master/cardstock/opening-balances (cardstock.opening-balances)
     */
    public function index(): View
    {
        $res = OpeningBalanceFacade::execute('get_filters', [], recordLog: false);

        return view('cardstock.opening_balances', [
            'cabangs' => $res['data']['cabangs'] ?? collect(),
            'defaultPeriod' => $res['data']['default_period'] ?? now()->format('Y-m'),
        ]);
    }

    /**
     * Memuat partial HTML tabel Saldo Awal Bulan secara asynchronous.
     *
     * @route GET /master/cardstock/opening-balances/async (cardstock.opening-balances.async)
     */
    public function indexAsync(Request $request): View
    {
        $res = OpeningBalanceFacade::execute(
            'get_data',
            $request->only(['period_month', 'kode_cabang', 'lokasi_stok', 'search', 'per_page']),
            recordLog: false
        );

        return view('cardstock.opening_balances_async', [
            'balances' => $res['data']['balances'] ?? collect(),
            'dbError' => ($res['success'] ?? false) ? null : ($res['message'] ?? 'Gagal memuat Saldo Awal Bulan.'),
        ]);
    }

    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: SERVICE / SERVER BE (Mutasi Data via 3-Tier Services Pipeline)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menyimpan / memperbarui (upsert) Saldo Awal Bulan secara eksak NUMERIC(18,4).
     *
     * @route POST /master/api-data/cardstock/opening-balances (cardstock.opening-balances.store)
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'kode_cabang' => 'required|string|max:10',
            'period_month' => 'required|string|max:10',
            'sku_id' => 'required|integer|min:1',
            'lokasi_stok' => 'required|string|in:GOOD,BAD',
            'uom_id' => 'required|integer|min:1',
            'opening_qty' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:500',
        ]);

        $res = OpeningBalanceFacade::execute('store', $validated);

        return $this->crudResponse($request, $res, 'cardstock.opening-balances', 'Gagal menyimpan Saldo Awal Bulan.');
    }

    /**
     * Melakukan Roll-Forward saldo akhir bulan sebelumnya menjadi saldo awal bulan target.
     *
     * @route POST /master/api-data/cardstock/opening-balances/roll-forward (cardstock.opening-balances.roll-forward)
     */
    public function rollForward(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'kode_cabang' => 'required|string|max:10',
            'target_period_month' => 'required|string|max:10',
        ]);

        $res = OpeningBalanceFacade::execute('roll_forward', $validated);

        return $this->crudResponse($request, $res, 'cardstock.opening-balances', 'Gagal melakukan Roll-Forward Saldo Awal.');
    }

    /**
     * Menghapus permanen (Hard Delete) satu baris Saldo Awal Bulan.
     *
     * @route DELETE /master/api-data/cardstock/opening-balances/{id} (cardstock.opening-balances.destroy)
     */
    public function destroy(Request $request, int $id): RedirectResponse|JsonResponse
    {
        $res = OpeningBalanceFacade::execute('destroy', ['opening_balance_id' => $id]);

        return $this->crudResponse($request, $res, 'cardstock.opening-balances', 'Gagal menghapus Saldo Awal Bulan.');
    }
}
