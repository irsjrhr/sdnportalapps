<?php

namespace App\Http\Controllers\Monitoring;

use App\Http\Controllers\Controller;
use App\Services\MonitoringServices\FaceCade\MonitoringArchitectureFacade;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArchitectureController extends Controller
{
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: VIEW / CLIENT FE (Architecture & Database Mapping Documentation)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menampilkan halaman dokumentasi live pemetaan Services, Model, Relasi & Koneksi Database.
     *
     * @route GET /monitoring/architecture (monitoring.architecture)
     */
    public function index(): View
    {
        $allConns = array_keys((array) config('database.connections', []));
        $domainConns = array_values(array_filter($allConns, fn (string $c) => str_starts_with($c, 'db_')));

        return view('monitoring.architecture.index', [
            'connectionsList' => $domainConns,
        ]);
    }

    /**
     * Memuat partial HTML peta koneksi database, model (+ relasi Intra/Cross-DB), dan services secara async.
     *
     * @route GET /monitoring/architecture/async (monitoring.architecture.async)
     */
    public function indexAsync(Request $request): View
    {
        $res = MonitoringArchitectureFacade::execute(
            'get_data',
            $request->only(['connection', 'search']),
            recordLog: false
        );

        return view('monitoring.architecture.index_async', [
            'kpis' => $res['data']['kpis'] ?? [],
            'connections' => $res['data']['connections'] ?? [],
            'models' => $res['data']['models'] ?? [],
            'services' => $res['data']['services'] ?? [],
            'filters' => $res['data']['filters'] ?? [],
            'dbError' => ($res['success'] ?? false) ? null : ($res['message'] ?? 'Gagal memuat peta arsitektur.'),
        ]);
    }
}
