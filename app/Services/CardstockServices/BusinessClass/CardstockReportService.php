<?php

declare(strict_types=1);

namespace App\Services\CardstockServices\BusinessClass;

use App\Models\Cardstock\CardstockCountingDetail;
use App\Models\Cardstock\CardstockCountingHeader;
use App\Models\Cardstock\CardstockKategoriKegiatan;
use App\Models\Cardstock\CardstockOpeningBalance;
use App\Models\Cardstock\CardstockSkuMaster;
use App\Models\Rbac\User;
use App\Services\CardstockServices\CardstockScopeService;
use App\Services\Core\Pattern\BaseBusinessService;
use App\Services\Core\Pattern\ResponseContract;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Auth;

/**
 * Business Service untuk Dashboard Inventory & Report Analysis Cardstock (/cardstock/dashboard).
 * Fokus pada level Cabang (berbasis CardstockScopeService, tanpa BU/Region),
 * kalkulasi Saldo Awal + Masuk - Keluar (rounding display half-up maks. 2 desimal),
 * grouping transaksi per SKU sesuai mockup UI, serta sanitasi anti formula-injection saat export.
 */
class CardstockReportService extends BaseBusinessService
{
    private CardstockScopeService $scopeService;

    public function __construct()
    {
        $this->scopeService = app(CardstockScopeService::class);
    }

    /**
     * Mengambil opsi filter Dashboard: Cabang sesuai scope user, Kategori Kegiatan aktif, & rentang tanggal default bulan berjalan.
     */
    public function get_filters(): array
    {
        $user = $this->resolveUser();
        $cabangs = $user ? $this->scopeService->getAccessibleCabangs($user) : collect();
        $categories = CardstockKategoriKegiatan::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'code', 'name']);

        $today = CarbonImmutable::now(CardstockScopeService::DEFAULT_TIMEZONE)->toDateString();

        return ResponseContract::success_ok('Filter dashboard dimuat.', [
            'cabangs' => $cabangs,
            'categories' => $categories,
            'default_date_from' => $today,
            'default_date_to' => $today,
        ]);
    }

    /**
     * Mengambil data KPI 2 baris (Total SKU, Scan IN, Scan OUT, Total Transaksi,
     * Stock Awal, Stock In, Stock Out, Saldo Akhir) dan tabel transaksi Grouped Per SKU.
     * Seluruh hasil scan yang terkonfirmasi langsung dianggap valid.
     */
    public function get_dashboard_data(): array
    {
        $user = $this->resolveUser();
        if (! $user) {
            return ResponseContract::unauthorized('Sesi pengguna tidak ditemukan.');
        }

        $accessibleCodes = $this->scopeService->getAccessibleCabangCodes($user);

        $kodeCabang = strtoupper(trim((string) $this->getPayloadValue('kode_cabang', '')));
        $lokasi = strtoupper(trim((string) $this->getPayloadValue('lokasi_stok', '')));
        $kategoriId = (int) $this->getPayloadValue('kategori_kegiatan_id', 0);
        $tipe = strtoupper(trim((string) $this->getPayloadValue('tipe_transaksi', '')));
        $dateFromRaw = trim((string) $this->getPayloadValue('date_from', ''));
        $dateToRaw = trim((string) $this->getPayloadValue('date_to', ''));
        $search = trim((string) $this->getPayloadValue('search', ''));

        $today = CarbonImmutable::now(CardstockScopeService::DEFAULT_TIMEZONE)->toDateString();
        $dateFrom = preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFromRaw)
            ? $dateFromRaw
            : $today;
        $dateTo = preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateToRaw)
            ? $dateToRaw
            : $today;

        if ($dateFrom > $dateTo) {
            [$dateFrom, $dateTo] = [$dateTo, $dateFrom];
        }

        $periodMonthStart = CarbonImmutable::parse($dateFrom)->startOfMonth()->toDateString();
        $periodLabel = CarbonImmutable::parse($dateFrom)->translatedFormat('d M Y')
            . ' – ' . CarbonImmutable::parse($dateTo)->translatedFormat('d M Y');

        // Filter cabang wajib tetap berada dalam cakupan akses user (anti-IDOR)
        $targetCabangs = $accessibleCodes;
        if ($kodeCabang !== '') {
            $targetCabangs = in_array($kodeCabang, $accessibleCodes, true) ? [$kodeCabang] : [];
        }

        $totalSku = CardstockSkuMaster::query()->where('is_active', true)->count();

        if (empty($targetCabangs)) {
            return ResponseContract::success_ok('Data dashboard dimuat (tanpa akses cabang).', [
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
                'period_label' => $periodLabel,
                'kpi' => [
                    'total_sku' => $totalSku,
                    'stock_awal' => '0',
                    'stock_in' => '0',
                    'stock_out' => '0',
                    'saldo_akhir' => '0',
                    'total_transactions' => 0,
                ],
                'sku_groups' => [],
            ]);
        }

        // 1. Hitung Stock Awal dari cardstock_opening_balances pada bulan date_from
        $openingQuery = CardstockOpeningBalance::query()
            ->whereIn('kode_cabang', $targetCabangs)
            ->whereDate('period_month', $periodMonthStart);

        if (in_array($lokasi, ['GOOD', 'BAD'], true)) {
            $openingQuery->where('lokasi_stok', $lokasi);
        }

        if ($search !== '') {
            $like = '%' . strtolower($search) . '%';
            $openingQuery->whereHas('sku', function ($sq) use ($like) {
                $sq->whereRaw('LOWER(sku_code) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(sku_name) LIKE ?', [$like]);
            });
        }

        $stockAwal = (float) $openingQuery->sum('opening_qty');

        // 2. Ambil seluruh baris transaksi aktif (semua hasil scan langsung dianggap valid)
        $detailQuery = CardstockCountingDetail::query()
            ->where('is_voided', false)
            ->whereHas('header', function ($hq) use ($targetCabangs, $dateFrom, $dateTo, $lokasi, $kategoriId, $tipe) {
                $hq->whereIn('kode_cabang', $targetCabangs)
                    ->whereBetween('tgl_counting', [$dateFrom, $dateTo]);

                if (in_array($lokasi, ['GOOD', 'BAD'], true)) {
                    $hq->where('lokasi_stok', $lokasi);
                }
                if ($kategoriId > 0) {
                    $hq->where('kategori_kegiatan_id', $kategoriId);
                }
                if (in_array($tipe, ['MASUK', 'KELUAR'], true)) {
                    $hq->where('tipe_transaksi', $tipe);
                }
            })
            ->with([
                'header.cabang:kode_cabang,nama_cabang,timezone',
                'header.kategoriKegiatan:id,code,name',
                'header.picker:id,name',
                'sku:id,sku_code,sku_name,variant_label',
            ]);

        if ($search !== '') {
            $like = '%' . strtolower($search) . '%';
            $detailQuery->where(function ($q) use ($like) {
                $q->whereRaw('LOWER(COALESCE(barcode_scanned, \'\')) LIKE ?', [$like])
                    ->orWhereHas('sku', function ($sq) use ($like) {
                        $sq->whereRaw('LOWER(sku_code) LIKE ?', [$like])
                            ->orWhereRaw('LOWER(sku_name) LIKE ?', [$like]);
                    });
            });
        }

        $details = $detailQuery->orderByDesc('id')->limit(500)->get();

        $stockIn = (float) $details->sum('qty_masuk');
        $stockOut = (float) $details->sum('qty_keluar');
        $saldoAkhir = $stockAwal + $stockIn - $stockOut;
        $totalTransactions = $details->count();

        // 3. Kelompokkan transaksi per SKU (format persis mockup: Kar / Pack / Pcs per level UoM)
        $skuGroups = [];
        foreach ($details->groupBy('sku_id') as $skuId => $items) {
            $firstSku = $items->first()?->sku;
            $skuCode = $firstSku?->sku_code ?? ('SKU-' . $skuId);
            $skuName = $firstSku?->sku_name ?? '-';
            $variant = $firstSku?->variant_label ?: 'Master SKU';

            $rows = [];
            foreach ($items as $d) {
                $h = $d->header;
                $tz = $h?->cabang?->timezone ?? CardstockScopeService::DEFAULT_TIMEZONE;
                $level = (int) $d->uom_level;
                $qIn = (float) $d->qty_masuk;
                $qOut = (float) $d->qty_keluar;

                $rows[] = [
                    'detail_id' => $d->id,
                    'session_code' => $h?->session_code ?? '-',
                    'tanggal' => ($d->created_at?->setTimezone($tz)->translatedFormat('d M Y H:i')) ?? '-',
                    'keterangan' => ($h?->kategoriKegiatan?->name ?? '-') . ' (' . ($h?->lokasi_stok ?? 'GOOD') . ')',
                    'barcode' => $d->barcode_scanned ?: 'MANUAL',
                    'uom_code' => $d->uom_code_snapshot,
                    'lokasi' => ($h?->kode_cabang ?? '-') . ' · ' . ($h?->cabang?->nama_cabang ?? ''),
                    'in_l1' => $level === 1 ? $qIn : 0.0,
                    'in_l2' => $level === 2 ? $qIn : 0.0,
                    'in_l3' => $level >= 3 ? $qIn : 0.0,
                    'out_l1' => $level === 1 ? $qOut : 0.0,
                    'out_l2' => $level === 2 ? $qOut : 0.0,
                    'out_l3' => $level >= 3 ? $qOut : 0.0,
                    'petugas' => $h?->picker?->name ?? '-',
                ];
            }

            $colRows = collect($rows);
            $skuGroups[] = [
                'id' => 'sku-grp-' . $skuId,
                'sku' => $skuCode,
                'name' => $skuName,
                'cat' => $variant,
                'rows' => $rows,
                'totals' => [
                    'in_l1' => $this->formatHalfUp($colRows->sum('in_l1')),
                    'in_l2' => $this->formatHalfUp($colRows->sum('in_l2')),
                    'in_l3' => $this->formatHalfUp($colRows->sum('in_l3')),
                    'out_l1' => $this->formatHalfUp($colRows->sum('out_l1')),
                    'out_l2' => $this->formatHalfUp($colRows->sum('out_l2')),
                    'out_l3' => $this->formatHalfUp($colRows->sum('out_l3')),
                ],
            ];
        }

        return ResponseContract::success_ok('Data dashboard inventory dimuat.', [
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'period_label' => $periodLabel,
            'kpi' => [
                'total_sku' => $totalSku,
                'stock_awal' => $this->formatHalfUp($stockAwal),
                'stock_in' => $this->formatHalfUp($stockIn),
                'stock_out' => $this->formatHalfUp($stockOut),
                'saldo_akhir' => $this->formatHalfUp($saldoAkhir),
                'total_transactions' => $totalTransactions,
            ],
            'sku_groups' => $skuGroups,
        ]);
    }

    /**
     * Menghasilkan baris CSV ter-sanitasi anti formula-injection (=, +, -, @, \t, \r).
     */
    public function get_export_rows(): array
    {
        $res = $this->get_dashboard_data();
        if (! ($res['success'] ?? false)) {
            return $res;
        }

        $csvRows = [];
        foreach ($res['data']['sku_groups'] ?? [] as $grp) {
            foreach ($grp['rows'] ?? [] as $row) {
                $csvRows[] = [
                    $this->sanitizeCsvCell($grp['sku']),
                    $this->sanitizeCsvCell($grp['name']),
                    $this->sanitizeCsvCell($row['session_code']),
                    $this->sanitizeCsvCell($row['tanggal']),
                    $this->sanitizeCsvCell($row['keterangan']),
                    $this->sanitizeCsvCell($row['barcode']),
                    $this->sanitizeCsvCell($row['lokasi']),
                    $this->formatHalfUp($row['in_l1']),
                    $this->formatHalfUp($row['in_l2']),
                    $this->formatHalfUp($row['in_l3']),
                    $this->formatHalfUp($row['out_l1']),
                    $this->formatHalfUp($row['out_l2']),
                    $this->formatHalfUp($row['out_l3']),
                    $this->sanitizeCsvCell($row['petugas']),
                ];
            }
        }

        $dateFrom = $res['data']['date_from'] ?? date('Y-m-d');
        $dateTo = $res['data']['date_to'] ?? date('Y-m-d');

        return ResponseContract::success_ok('Export rows siap.', [
            'period_slug' => "{$dateFrom}_sd_{$dateTo}",
            'rows' => $csvRows,
        ]);
    }

    private function resolveUser(): ?User
    {
        $user = Auth::user();

        return $user instanceof User ? $user : null;
    }

    /**
     * Pembulatan half-up maks. 2 desimal tanpa trailing zero (sesuai aturan tampilan laporan).
     */
    private function formatHalfUp(float $val): string
    {
        $rounded = round($val, 2, PHP_ROUND_HALF_UP);
        $formatted = number_format($rounded, 2, '.', '');

        return rtrim(rtrim($formatted, '0'), '.');
    }

    /**
     * Sanitasi sel CSV/Excel agar aman dari Formula Injection (=, +, -, @, tab, CR).
     */
    private function sanitizeCsvCell(mixed $value): string
    {
        $str = (string) ($value ?? '');
        if ($str !== '' && preg_match('/^[=+\-@\t\r]/', $str)) {
            return "'" . $str;
        }

        return $str;
    }
}
