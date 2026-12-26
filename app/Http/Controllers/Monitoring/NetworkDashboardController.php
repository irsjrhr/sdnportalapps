<?php

namespace App\Http\Controllers\Monitoring;

use App\Http\Controllers\Controller;
use App\Services\MonitoringServices\FaceCade\MonitoringNetworkDashboardFacade;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NetworkDashboardController extends Controller
{
    /**
     * Menampilkan halaman Network & Infrastructure Dashboard.
     * @route GET /monitoring/network/dashboard (monitoring.network.dashboard)
     */
    public function index(): View
    {
        $res = MonitoringNetworkDashboardFacade::execute('get_filters', recordLog: false);

        return view('monitoring.network.dashboard.index', [
            'domains' => $res['data']['domains'] ?? collect(),
        ]);
    }

    /**
     * Memuat partial HTML Network Dashboard secara asynchronous.
     * @route GET /monitoring/network/dashboard/async (monitoring.network.dashboard.async)
     */
    public function indexAsync(Request $request): View
    {
        $res = MonitoringNetworkDashboardFacade::execute(
            'get_data',
            $request->only(['domain_slug']),
            recordLog: false
        );

        return view('monitoring.network.dashboard.index_async', [
            'domains' => $res['data']['domains'] ?? collect(),
            'servers' => $res['data']['servers'] ?? collect(),
            'endpoints' => $res['data']['endpoints'] ?? collect(),
            'metrics' => $res['data']['metrics'] ?? [],
            'charts' => $res['data']['charts'] ?? [
                'domainLatency' => [],
                'serverUtilization' => [],
                'topEndpoints' => [],
            ],
            'dbError' => ($res['success'] ?? false) ? null : ($res['message'] ?? 'Gagal memuat data Network Dashboard.'),
        ]);
    }
}
