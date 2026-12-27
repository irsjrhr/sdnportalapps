<?php

declare(strict_types=1);

namespace App\Http\Controllers\Cardstock;

use App\Http\Controllers\Controller;
use App\Services\CardstockServices\FaceCade\CardstockReportFacade;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Controller Dashboard Inventory & Report Analysis Cardstock (/cardstock/dashboard).
 * 0-Query HTTP Interface yang mendelegasikan seluruh agregasi ke CardstockReportFacade.
 */
class DashboardController extends Controller
{
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: VIEW / CLIENT FE (Rendering Shell, Async Partial & Export CSV)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menampilkan shell Dashboard Inventory Cardstock dengan opsi filter sesuai scope cabang user.
     *
     * @route GET /cardstock/dashboard (cardstock.dashboard)
     */
    public function index(Request $request): View
    {
        $filtersRes = CardstockReportFacade::execute('get_filters', [], false, false);
        $filters = $filtersRes['data'] ?? [];

        return view('cardstock.dashboard', [
            'cabangs' => $filters['cabangs'] ?? collect(),
            'categories' => $filters['categories'] ?? collect(),
            'defaultDateFrom' => $filters['default_date_from'] ?? date('Y-m-d'),
            'defaultDateTo' => $filters['default_date_to'] ?? date('Y-m-d'),
        ]);
    }

    /**
     * Memuat partial KPI 2 baris dan tabel Grouped Per SKU secara asynchronous.
     *
     * @route GET /cardstock/dashboard/async (cardstock.dashboard.async)
     */
    public function indexAsync(Request $request): View
    {
        $result = CardstockReportFacade::execute('get_dashboard_data', [
            'kode_cabang' => $request->query('kode_cabang', ''),
            'lokasi_stok' => $request->query('lokasi_stok', ''),
            'kategori_kegiatan_id' => $request->query('kategori_kegiatan_id', 0),
            'tipe_transaksi' => $request->query('tipe_transaksi', ''),
            'date_from' => $request->query('date_from', ''),
            'date_to' => $request->query('date_to', ''),
            'search' => $request->query('search', ''),
        ], false, false);

        $data = $result['data'] ?? [];

        return view('cardstock.dashboard_async', [
            'periodLabel' => $data['period_label'] ?? '-',
            'kpi' => $data['kpi'] ?? [],
            'skuGroups' => $data['sku_groups'] ?? [],
        ]);
    }

    /**
     * Mengekspor data Dashboard Inventory ke CSV dengan sanitasi anti formula-injection.
     *
     * @route GET /cardstock/dashboard/export (cardstock.dashboard.export)
     */
    public function export(Request $request): StreamedResponse
    {
        $result = CardstockReportFacade::execute('get_export_rows', [
            'kode_cabang' => $request->query('kode_cabang', ''),
            'lokasi_stok' => $request->query('lokasi_stok', ''),
            'kategori_kegiatan_id' => $request->query('kategori_kegiatan_id', 0),
            'tipe_transaksi' => $request->query('tipe_transaksi', ''),
            'date_from' => $request->query('date_from', ''),
            'date_to' => $request->query('date_to', ''),
            'search' => $request->query('search', ''),
        ], false, false);

        $period = $result['data']['period_slug'] ?? date('Y-m-d');
        $rows = $result['data']['rows'] ?? [];
        $filename = "cardstock-inventory-{$period}.csv";

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel membaca karakter dengan benar
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                'SKU', 'Nama Barang', 'Kode Sesi', 'Tanggal', 'Keterangan',
                'Barcode', 'Lokasi Cabang', 'Masuk (L1/Kar)', 'Masuk (L2/Pack)', 'Masuk (L3/Pcs)',
                'Keluar (L1/Kar)', 'Keluar (L2/Pack)', 'Keluar (L3/Pcs)', 'Petugas',
            ]);
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
