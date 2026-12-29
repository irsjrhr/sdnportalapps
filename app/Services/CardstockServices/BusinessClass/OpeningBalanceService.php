<?php

declare(strict_types=1);

namespace App\Services\CardstockServices\BusinessClass;

use App\Models\Cardstock\CardstockCountingDetail;
use App\Models\Cardstock\CardstockCountingHeader;
use App\Models\Cardstock\CardstockOpeningBalance;
use App\Models\Cardstock\CardstockSkuMaster;
use App\Models\Cardstock\CardstockSkuUom;
use App\Models\Rbac\User;
use App\Services\CardstockServices\CardstockScopeService;
use App\Services\Core\Pattern\BaseBusinessService;
use App\Services\Core\Pattern\ResponseContract;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OpeningBalanceService extends BaseBusinessService
{
    public function __construct(
        private readonly CardstockScopeService $scopeService
    ) {}

    /**
     * Mengambil data filter (daftar cabang sesuai scope user + periode default bulan berjalan).
     */
    public function get_filters(): array
    {
        /** @var User|null $user */
        $user = Auth::user();
        $cabangs = $this->scopeService->getAccessibleCabangs($user);

        return ResponseContract::success_ok('Filter Saldo Awal dimuat.', [
            'cabangs' => $cabangs,
            'default_period' => now()->format('Y-m'),
        ]);
    }

    /**
     * Mengambil daftar Saldo Awal Bulan terpaginasi sesuai cakupan cabang user.
     */
    public function get_data(): array
    {
        /** @var User|null $user */
        $user = Auth::user();
        $allowedCabangs = $this->scopeService->getAccessibleCabangCodes($user);

        if (empty($allowedCabangs)) {
            return ResponseContract::success_ok('User belum terhubung ke cabang aktif.', [
                'balances' => collect(),
            ]);
        }

        $periodInput = trim((string) $this->getPayloadValue('period_month', now()->format('Y-m')));
        $periodDate = $this->normalizePeriodMonth($periodInput);
        $kodeCabang = strtoupper(trim((string) $this->getPayloadValue('kode_cabang', '')));
        $lokasiStok = strtoupper(trim((string) $this->getPayloadValue('lokasi_stok', '')));
        $search = trim((string) $this->getPayloadValue('search', ''));
        $perPage = (int) $this->getPayloadValue('per_page', 10);
        $perPage = in_array($perPage, [10, 25, 50, 100], true) ? $perPage : 10;

        $query = CardstockOpeningBalance::query()
            ->with(['cabang', 'sku', 'uom', 'creator'])
            ->whereIn('kode_cabang', $allowedCabangs)
            ->whereDate('period_month', $periodDate);

        if ($kodeCabang !== '' && in_array($kodeCabang, $allowedCabangs, true)) {
            $query->where('kode_cabang', $kodeCabang);
        }

        if (in_array($lokasiStok, ['GOOD', 'BAD'], true)) {
            $query->where('lokasi_stok', $lokasiStok);
        }

        if ($search !== '') {
            $like = '%' . strtolower($search) . '%';
            $query->whereHas('sku', function ($sq) use ($like) {
                $sq->whereRaw('LOWER(sku_code) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(sku_name) LIKE ?', [$like]);
            });
        }

        $balances = $query
            ->orderBy('kode_cabang')
            ->orderBy('sku_id')
            ->orderBy('lokasi_stok')
            ->orderBy('uom_level')
            ->paginate($perPage)
            ->withQueryString();

        return ResponseContract::success_ok('Data Saldo Awal Bulan dimuat.', [
            'balances' => $balances,
            'period_month' => substr($periodDate, 0, 7),
        ]);
    }

    /**
     * Menyimpan / memperbarui (upsert) Saldo Awal Bulan secara eksak NUMERIC(18,4).
     */
    public function store(): array
    {
        /** @var User|null $user */
        $user = Auth::user();
        if (! $user) {
            return ResponseContract::error_unauthorized('Sesi pengguna tidak ditemukan.');
        }

        $kodeCabang = strtoupper(trim((string) $this->getPayloadValue('kode_cabang', '')));
        $periodDate = $this->normalizePeriodMonth((string) $this->getPayloadValue('period_month', ''));
        $skuId = (int) $this->getPayloadValue('sku_id', 0);
        $lokasiStok = strtoupper(trim((string) $this->getPayloadValue('lokasi_stok', 'GOOD')));
        $uomId = (int) $this->getPayloadValue('uom_id', 0);
        $openingQtyRaw = $this->getPayloadValue('opening_qty', 0);
        $notes = trim((string) $this->getPayloadValue('notes', ''));

        if (! $this->scopeService->canAccessCabang($user, $kodeCabang)) {
            return ResponseContract::error_forbidden("Anda tidak memiliki akses ke cabang '{$kodeCabang}'.");
        }

        if (! in_array($lokasiStok, ['GOOD', 'BAD'], true)) {
            return ResponseContract::error_validation('Lokasi stok wajib GOOD atau BAD.');
        }

        if (! is_numeric($openingQtyRaw) || (float) $openingQtyRaw < 0) {
            return ResponseContract::error_validation('Opening qty harus berupa angka >= 0.');
        }

        $sku = CardstockSkuMaster::where('id', $skuId)->where('is_active', true)->first();
        if (! $sku) {
            return ResponseContract::error_validation('SKU aktif tidak ditemukan.');
        }

        $uom = CardstockSkuUom::where('id', $uomId)->where('sku_id', $sku->id)->where('is_active', true)->first();
        if (! $uom) {
            return ResponseContract::error_validation('UoM aktif untuk SKU tersebut tidak ditemukan.');
        }

        $qtyFormatted = number_format((float) $openingQtyRaw, 4, '.', '');
        $convSnapshot = $uom->conv_to_base_pcs !== null ? number_format((float) $uom->conv_to_base_pcs, 6, '.', '') : null;
        $basePcs = $convSnapshot !== null ? number_format((float) $qtyFormatted * (float) $convSnapshot, 6, '.', '') : null;

        $existing = CardstockOpeningBalance::where([
            'kode_cabang' => $kodeCabang,
            'period_month' => $periodDate,
            'sku_id' => $sku->id,
            'lokasi_stok' => $lokasiStok,
            'uom_id' => $uom->id,
        ])->first();

        if ($existing) {
            $existing->update([
                'uom_level' => $uom->uom_level,
                'uom_code_snapshot' => $uom->uom_code,
                'opening_qty' => $qtyFormatted,
                'conv_to_base_pcs_snapshot' => $convSnapshot,
                'opening_base_pcs' => $basePcs,
                'source_type' => 'MANUAL',
                'notes' => $notes !== '' ? $notes : $existing->notes,
                'updated_by' => $user->id,
            ]);

            return ResponseContract::success_ok("Saldo awal {$sku->sku_code} ({$uom->uom_code}) berhasil diperbarui.");
        }

        CardstockOpeningBalance::create([
            'kode_cabang' => $kodeCabang,
            'period_month' => $periodDate,
            'sku_id' => $sku->id,
            'lokasi_stok' => $lokasiStok,
            'uom_id' => $uom->id,
            'uom_level' => $uom->uom_level,
            'uom_code_snapshot' => $uom->uom_code,
            'opening_qty' => $qtyFormatted,
            'conv_to_base_pcs_snapshot' => $convSnapshot,
            'opening_base_pcs' => $basePcs,
            'source_type' => 'MANUAL',
            'notes' => $notes !== '' ? $notes : null,
            'created_by' => $user->id,
        ]);

        return ResponseContract::success_created("Saldo awal {$sku->sku_code} ({$uom->uom_code}) berhasil disimpan.");
    }

    /**
     * Roll-Forward: menghitung saldo akhir bulan sebelumnya (Opening + VALIDATED Masuk - VALIDATED Keluar)
     * dan menyimpannya sebagai saldo awal bulan target (source_type = ROLL_FORWARD).
     */
    public function roll_forward(): array
    {
        /** @var User|null $user */
        $user = Auth::user();
        if (! $user) {
            return ResponseContract::error_unauthorized('Sesi pengguna tidak ditemukan.');
        }

        $kodeCabang = strtoupper(trim((string) $this->getPayloadValue('kode_cabang', '')));
        $targetPeriod = $this->normalizePeriodMonth((string) $this->getPayloadValue('target_period_month', now()->format('Y-m')));

        if (! $this->scopeService->canAccessCabang($user, $kodeCabang)) {
            return ResponseContract::error_forbidden("Anda tidak memiliki akses ke cabang '{$kodeCabang}'.");
        }

        $targetCarbon = CarbonImmutable::parse($targetPeriod);
        $prevStart = $targetCarbon->subMonth()->startOfMonth()->toDateString();
        $prevEndExclusive = $targetCarbon->startOfMonth()->toDateString();

        $openingRows = CardstockOpeningBalance::query()
            ->where('kode_cabang', $kodeCabang)
            ->whereDate('period_month', $prevStart)
            ->get();

        $mutationRows = CardstockCountingDetail::query()
            ->select([
                'cardstock_counting_details.sku_id',
                'cardstock_counting_headers.lokasi_stok',
                'cardstock_counting_details.uom_id',
                DB::raw('SUM(cardstock_counting_details.qty_masuk) as total_masuk'),
                DB::raw('SUM(cardstock_counting_details.qty_keluar) as total_keluar'),
            ])
            ->join('cardstock_counting_headers', 'cardstock_counting_headers.id', '=', 'cardstock_counting_details.header_id')
            ->where('cardstock_counting_headers.kode_cabang', $kodeCabang)
            ->where('cardstock_counting_headers.tgl_counting', '>=', $prevStart)
            ->where('cardstock_counting_headers.tgl_counting', '<', $prevEndExclusive)
            ->where('cardstock_counting_details.is_voided', false)
            ->groupBy([
                'cardstock_counting_details.sku_id',
                'cardstock_counting_headers.lokasi_stok',
                'cardstock_counting_details.uom_id',
            ])
            ->get();

        // Gabungkan key (sku_id|lokasi_stok|uom_id)
        $bucket = [];
        foreach ($openingRows as $row) {
            $k = "{$row->sku_id}|{$row->lokasi_stok}|{$row->uom_id}";
            $bucket[$k] = [
                'sku_id' => (int) $row->sku_id,
                'lokasi_stok' => (string) $row->lokasi_stok,
                'uom_id' => (int) $row->uom_id,
                'closing_qty' => (float) $row->opening_qty,
            ];
        }

        foreach ($mutationRows as $m) {
            $k = "{$m->sku_id}|{$m->lokasi_stok}|{$m->uom_id}";
            if (! isset($bucket[$k])) {
                $bucket[$k] = [
                    'sku_id' => (int) $m->sku_id,
                    'lokasi_stok' => (string) $m->lokasi_stok,
                    'uom_id' => (int) $m->uom_id,
                    'closing_qty' => 0.0,
                ];
            }
            $bucket[$k]['closing_qty'] += ((float) $m->total_masuk - (float) $m->total_keluar);
        }

        if (empty($bucket)) {
            return ResponseContract::error_validation("Tidak ada data saldo awal maupun mutasi scan pada bulan {$prevStart} untuk cabang {$kodeCabang}.");
        }

        $uomIds = array_values(array_unique(array_column($bucket, 'uom_id')));
        $uoms = CardstockSkuUom::whereIn('id', $uomIds)->get()->keyBy('id');

        $processed = 0;
        DB::connection('pqsql_db_sdnportalapps')->transaction(function () use ($bucket, $uoms, $kodeCabang, $targetPeriod, $prevStart, $user, &$processed) {
            foreach ($bucket as $item) {
                $uom = $uoms->get($item['uom_id']);
                if (! $uom) {
                    continue;
                }

                $qtyFormatted = number_format((float) $item['closing_qty'], 4, '.', '');
                $convSnapshot = $uom->conv_to_base_pcs !== null ? number_format((float) $uom->conv_to_base_pcs, 6, '.', '') : null;
                $basePcs = $convSnapshot !== null ? number_format((float) $qtyFormatted * (float) $convSnapshot, 6, '.', '') : null;

                $existing = CardstockOpeningBalance::where([
                    'kode_cabang' => $kodeCabang,
                    'period_month' => $targetPeriod,
                    'sku_id' => $item['sku_id'],
                    'lokasi_stok' => $item['lokasi_stok'],
                    'uom_id' => $uom->id,
                ])->first();

                $payload = [
                    'uom_level' => $uom->uom_level,
                    'uom_code_snapshot' => $uom->uom_code,
                    'opening_qty' => $qtyFormatted,
                    'conv_to_base_pcs_snapshot' => $convSnapshot,
                    'opening_base_pcs' => $basePcs,
                    'source_type' => 'ROLL_FORWARD',
                    'notes' => "Roll-forward otomatis dari saldo akhir periode {$prevStart}",
                ];

                if ($existing) {
                    $existing->update(array_merge($payload, ['updated_by' => $user->id]));
                } else {
                    CardstockOpeningBalance::create(array_merge($payload, [
                        'kode_cabang' => $kodeCabang,
                        'period_month' => $targetPeriod,
                        'sku_id' => $item['sku_id'],
                        'lokasi_stok' => $item['lokasi_stok'],
                        'uom_id' => $uom->id,
                        'created_by' => $user->id,
                    ]));
                }
                $processed++;
            }
        });

        return ResponseContract::success_ok("Roll-forward berhasil memproses {$processed} baris saldo awal untuk periode " . substr($targetPeriod, 0, 7) . '.');
    }

    /**
     * Menghapus permanen (Hard Delete) satu baris Saldo Awal Bulan.
     */
    public function destroy(): array
    {
        /** @var User|null $user */
        $user = Auth::user();
        if (! $user) {
            return ResponseContract::error_unauthorized('Sesi pengguna tidak ditemukan.');
        }

        $id = (int) $this->getPayloadValue('opening_balance_id', 0);
        $row = CardstockOpeningBalance::with('sku')->find($id);
        if (! $row) {
            return ResponseContract::error_not_found('Data Saldo Awal Bulan tidak ditemukan.');
        }

        if (! $this->scopeService->canAccessCabang($user, (string) $row->kode_cabang)) {
            return ResponseContract::error_forbidden("Anda tidak memiliki akses ke cabang '{$row->kode_cabang}'.");
        }

        $label = ($row->sku?->sku_code ?? 'SKU') . ' (' . $row->uom_code_snapshot . ')';
        $row->delete();

        return ResponseContract::success_ok("Saldo awal {$label} berhasil dihapus permanen.");
    }

    private function normalizePeriodMonth(string $input): string
    {
        $clean = trim($input);
        if (preg_match('/^\d{4}-\d{2}$/', $clean)) {
            return $clean . '-01';
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $clean)) {
            return substr($clean, 0, 7) . '-01';
        }

        return now()->startOfMonth()->toDateString();
    }
}
