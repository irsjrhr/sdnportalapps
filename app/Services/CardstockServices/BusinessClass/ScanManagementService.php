<?php

declare(strict_types=1);

namespace App\Services\CardstockServices\BusinessClass;

use App\Models\Cardstock\CardstockCountingAuditTrail;
use App\Models\Cardstock\CardstockCountingDetail;
use App\Models\Cardstock\CardstockKategoriKegiatan;
use App\Models\Cardstock\CardstockSkuUom;
use App\Models\Rbac\User;
use App\Services\CardstockServices\CardstockScopeService;
use App\Services\Core\Pattern\BaseBusinessService;
use App\Services\Core\Pattern\ResponseContract;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Business Service untuk Manage Data Scan (/cardstock/scans — Grouped Per Cabang).
 * Menyediakan pencarian submit-only, filter cabang sesuai scope (anti-IDOR), kalender rentang tanggal,
 * koreksi qty/UoM dengan optimistic locking (version), serta hard delete baris (tanpa SoftDeletes).
 */
class ScanManagementService extends BaseBusinessService
{
    private CardstockScopeService $scopeService;

    public function __construct()
    {
        $this->scopeService = app(CardstockScopeService::class);
    }

    /**
     * Mengambil opsi filter Manage Data Scan (Cabang sesuai scope akses user).
     */
    public function get_filters(): array
    {
        $user = $this->resolveUser();
        $cabangs = $user ? $this->scopeService->getAccessibleCabangs($user) : collect();
        $categories = CardstockKategoriKegiatan::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'code', 'name']);

        return ResponseContract::success_ok('Filter Manage Data Scan dimuat.', [
            'cabangs' => $cabangs,
            'categories' => $categories,
            'default_date' => CarbonImmutable::now(CardstockScopeService::DEFAULT_TIMEZONE)->toDateString(),
        ]);
    }

    /**
     * Mengambil daftar item hasil scan yang dikelompokkan per cabang beserta ringkasan hitungan.
     */
    public function get_data(): array
    {
        $user = $this->resolveUser();
        if (! $user) {
            return ResponseContract::unauthorized('Sesi pengguna tidak ditemukan.');
        }

        $accessibleCodes = $this->scopeService->getAccessibleCabangCodes($user);
        if (empty($accessibleCodes)) {
            return ResponseContract::success_ok('Data scan dimuat (tanpa akses cabang).', [
                'counts' => ['all' => 0, 'active' => 0, 'voided' => 0],
                'groups' => [],
            ]);
        }

        $search = trim((string) $this->getPayloadValue('search', ''));
        $kodeCabang = strtoupper(trim((string) $this->getPayloadValue('kode_cabang', '')));
        $kategoriId = (int) $this->getPayloadValue('kategori_kegiatan_id', 0);
        $lokasi = strtoupper(trim((string) $this->getPayloadValue('lokasi_stok', '')));
        $tipe = strtoupper(trim((string) $this->getPayloadValue('tipe', '')));
        $dateFrom = trim((string) $this->getPayloadValue('date_from', ''));
        $dateTo = trim((string) $this->getPayloadValue('date_to', ''));

        $targetCabangs = $accessibleCodes;
        if ($kodeCabang !== '') {
            $targetCabangs = in_array($kodeCabang, $accessibleCodes, true) ? [$kodeCabang] : [];
        }

        if (empty($targetCabangs)) {
            return ResponseContract::success_ok('Data scan dimuat.', [
                'groups' => [],
            ]);
        }

        $baseQuery = CardstockCountingDetail::query()
            ->whereHas('header', function ($hq) use ($targetCabangs, $kategoriId, $lokasi, $tipe, $dateFrom, $dateTo) {
                $hq->whereIn('kode_cabang', $targetCabangs);

                if ($kategoriId > 0) {
                    $hq->where('kategori_kegiatan_id', $kategoriId);
                }
                if (in_array($lokasi, ['GOOD', 'BAD'], true)) {
                    $hq->where('lokasi_stok', $lokasi);
                }
                if ($tipe === 'IN' || $tipe === 'MASUK') {
                    $hq->where('tipe_transaksi', 'MASUK');
                } elseif ($tipe === 'OUT' || $tipe === 'KELUAR') {
                    $hq->where('tipe_transaksi', 'KELUAR');
                }

                if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom)) {
                    $hq->whereDate('tgl_counting', '>=', $dateFrom);
                }
                if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) {
                    $hq->whereDate('tgl_counting', '<=', $dateTo);
                }
            });

        if ($search !== '') {
            $like = '%' . strtolower($search) . '%';
            $baseQuery->where(function ($q) use ($like) {
                $q->whereRaw('LOWER(COALESCE(barcode_scanned, \'\')) LIKE ?', [$like])
                    ->orWhereHas('sku', function ($sq) use ($like) {
                        $sq->whereRaw('LOWER(sku_code) LIKE ?', [$like])
                            ->orWhereRaw('LOWER(sku_name) LIKE ?', [$like]);
                    })
                    ->orWhereHas('header', function ($hq) use ($like) {
                        $hq->whereRaw('LOWER(session_code) LIKE ?', [$like])
                            ->orWhereHas('picker', fn ($pq) => $pq->whereRaw('LOWER(name) LIKE ?', [$like]));
                    });
            });
        }

        $details = $baseQuery
            ->with([
                'header.cabang:kode_cabang,nama_cabang,timezone',
                'header.kategoriKegiatan:id,code,name',
                'header.picker:id,name',
                'sku:id,sku_code,sku_name,variant_label',
                'sku.uoms' => fn ($uq) => $uq->where('is_active', true)->orderBy('uom_level'),
            ])
            ->orderByDesc('id')
            ->limit(300)
            ->get();

        // Kelompokkan per kode_cabang
        $groups = [];
        foreach ($details->groupBy(fn ($d) => $d->header?->kode_cabang ?? '-') as $cabCode => $items) {
            $firstHeader = $items->first()?->header;
            $cab = $firstHeader?->cabang;
            $tz = $cab?->timezone ?? CardstockScopeService::DEFAULT_TIMEZONE;

            $rows = [];
            $inCount = 0;
            $outCount = 0;

            foreach ($items as $d) {
                $h = $d->header;
                $isOut = ($h?->tipe_transaksi === 'KELUAR');
                $qty = (float) ($isOut ? $d->qty_keluar : $d->qty_masuk);

                if ($isOut) {
                    $outCount++;
                } else {
                    $inCount++;
                }

                $rows[] = [
                    'id' => $d->id,
                    'version' => (int) $d->version,
                    'session_code' => $h?->session_code ?? '-',
                    'barcode' => $d->barcode_scanned ?: 'MANUAL',
                    'sku' => $d->sku?->sku_code ?? '-',
                    'item_name' => $d->sku?->sku_name ?? '-',
                    'category_name' => ($h?->kategoriKegiatan?->name ?? '-') . ' · ' . ($h?->lokasi_stok ?? 'GOOD'),
                    'type' => $isOut ? 'OUT' : 'IN',
                    'qty' => $qty,
                    'qty_display' => $this->formatDisplayQty($qty),
                    'uom_id' => $d->uom_id,
                    'uom' => $d->uom_code_snapshot,
                    'available_uoms' => $d->sku?->uoms?->map(fn ($u) => [
                        'id' => $u->id,
                        'code' => $u->uom_code,
                        'name' => $u->uom_name,
                        'level' => $u->uom_level,
                    ])->values()->all() ?? [],
                    'operator_name' => $h?->picker?->name ?? '-',
                    'scan_date_label' => ($d->created_at?->setTimezone($tz)->translatedFormat('d M Y · H:i')) ?? '-',
                ];
            }

            $groups[] = [
                'branch_code' => $cabCode,
                'branch_name' => $cab?->nama_cabang ?? $cabCode,
                'branch_address' => $tz . ' · Cabang Operasional',
                'in_count' => $inCount,
                'out_count' => $outCount,
                'rows' => $rows,
            ];
        }

        return ResponseContract::success_ok('Data scan berhasil dimuat.', [
            'groups' => $groups,
        ]);
    }

    /**
     * Memperbarui Qty & Satuan (UoM) baris scan oleh Admin/BLC dengan optimistic locking (`version`).
     */
    public function updateItem(): array
    {
        $user = $this->resolveUser();
        if (! $user) {
            return ResponseContract::unauthorized('Sesi pengguna tidak ditemukan.');
        }

        $detailId = (int) $this->getPayloadValue('detail_id', 0);
        $rawQty = $this->getPayloadValue('qty', null);
        $newUomId = (int) $this->getPayloadValue('uom_id', 0);
        $expectedVersion = $this->getPayloadValue('version', null);
        $reason = trim((string) $this->getPayloadValue('reason', 'Koreksi oleh Admin pada Manage Data Scan'));

        $qtyNum = $rawQty !== null && $rawQty !== '' ? round((float) str_replace(',', '.', (string) $rawQty), 4) : 0.0;
        if ($detailId <= 0 || $qtyNum <= 0) {
            return $this->errorStatus(422, 'Qty baru wajib lebih besar dari 0.');
        }

        $detail = CardstockCountingDetail::query()->with(['header', 'sku'])->where('id', $detailId)->first();
        if (! $detail || ! $detail->header) {
            return ResponseContract::not_found('Item scan tidak ditemukan.');
        }

        if (! $this->scopeService->canAccessCabang($user, $detail->header->kode_cabang)) {
            return $this->errorStatus(403, 'Anda tidak memiliki akses cabang untuk mengubah item ini.', 'FORBIDDEN');
        }

        if ($expectedVersion !== null && (int) $expectedVersion !== (int) $detail->version) {
            return $this->errorStatus(409, 'Data item telah diubah oleh pengguna lain. Muat ulang halaman sebelum menyimpan perubahan.', 'CONFLICT');
        }

        $uom = $newUomId > 0
            ? CardstockSkuUom::query()->where('id', $newUomId)->where('sku_id', $detail->sku_id)->where('is_active', true)->first()
            : CardstockSkuUom::query()->where('id', $detail->uom_id)->first();

        if (! $uom) {
            return $this->errorStatus(422, 'Satuan UoM tidak valid untuk SKU ini.');
        }

        DB::connection('pqsql_db_sdnportalapps')->transaction(function () use ($detail, $uom, $qtyNum, $reason, $user) {
            $isMasuk = ($detail->header->tipe_transaksi === 'MASUK');
            $oldQty = (float) ($isMasuk ? $detail->qty_masuk : $detail->qty_keluar);
            $oldUom = $detail->uom_code_snapshot;
            $conv = $uom->conv_to_base_pcs !== null ? (float) $uom->conv_to_base_pcs : null;

            $detail->update([
                'uom_id' => $uom->id,
                'uom_level' => $uom->uom_level,
                'uom_code_snapshot' => $uom->uom_code,
                'uom_name_snapshot' => $uom->uom_name,
                'qty_masuk' => $isMasuk ? $qtyNum : 0.0,
                'qty_keluar' => $isMasuk ? 0.0 : $qtyNum,
                'conv_to_base_pcs_snapshot' => $conv,
                'qty_base_pcs' => $conv !== null ? round($qtyNum * $conv, 6) : null,
                'version' => $detail->version + 1,
                'updated_by' => $user->id,
            ]);

            $this->recordAudit(
                $detail->header_id,
                $detail->id,
                'ITEM_UPDATED',
                $isMasuk ? 'qty_masuk' : 'qty_keluar',
                $this->formatDisplayQty($oldQty) . ' ' . $oldUom,
                $this->formatDisplayQty($qtyNum) . ' ' . $uom->uom_code,
                $reason !== '' ? $reason : 'Koreksi Admin',
                $user->id
            );
        });

        return ResponseContract::success_ok('Perubahan item scan berhasil disimpan.');
    }

    /**
     * Menghapus permanen (Hard Delete) baris item scan tanpa SoftDeletes.
     * Audit trail historis tetap dipertahankan di cardstock_counting_audit_trails & log_models.
     */
    public function deleteItem(): array
    {
        $user = $this->resolveUser();
        if (! $user) {
            return ResponseContract::unauthorized('Sesi pengguna tidak ditemukan.');
        }

        $detailId = (int) $this->getPayloadValue('detail_id', 0);
        $reason = trim((string) $this->getPayloadValue('reason', 'Dihapus permanen oleh Admin pada Manage Data Scan'));

        $detail = CardstockCountingDetail::query()->with(['header', 'sku'])->where('id', $detailId)->first();
        if (! $detail || ! $detail->header) {
            return ResponseContract::not_found('Item scan tidak ditemukan.');
        }

        if (! $this->scopeService->canAccessCabang($user, $detail->header->kode_cabang)) {
            return $this->errorStatus(403, 'Anda tidak memiliki akses cabang untuk menghapus item ini.', 'FORBIDDEN');
        }

        DB::connection('pqsql_db_sdnportalapps')->transaction(function () use ($detail, $reason, $user) {
            $isMasuk = ($detail->header->tipe_transaksi === 'MASUK');
            $oldQty = (float) ($isMasuk ? $detail->qty_masuk : $detail->qty_keluar);
            $snapshot = sprintf('%s (%s %s)', $detail->sku?->sku_code ?? '#', $this->formatDisplayQty($oldQty), $detail->uom_code_snapshot);

            // Lepaskan FK detail_id pada audit trail eksisting agar hard delete lolos constraint ON DELETE RESTRICT
            CardstockCountingAuditTrail::query()
                ->where('detail_id', $detail->id)
                ->update(['detail_id' => null]);

            $this->recordAudit(
                $detail->header_id,
                null,
                'ITEM_DELETED',
                'detail_id',
                $snapshot,
                'DELETED',
                $reason !== '' ? $reason : 'Dihapus permanen oleh Admin',
                $user->id
            );

            $detail->delete();
        });

        return ResponseContract::success_ok('Item scan berhasil dihapus permanen.');
    }

    private function resolveUser(): ?User
    {
        $user = Auth::user();

        return $user instanceof User ? $user : null;
    }

    private function recordAudit(
        int $headerId,
        ?int $detailId,
        string $action,
        ?string $fieldName,
        ?string $oldValue,
        ?string $newValue,
        ?string $reason,
        ?int $changedBy
    ): void {
        CardstockCountingAuditTrail::create([
            'header_id' => $headerId,
            'detail_id' => $detailId,
            'action' => $action,
            'field_name' => $fieldName,
            'old_value' => $oldValue,
            'new_value' => $newValue,
            'reason' => $reason,
            'changed_by' => $changedBy,
            'changed_at' => CarbonImmutable::now('UTC'),
        ]);
    }

    private function formatDisplayQty(float $qty): string
    {
        return rtrim(rtrim(number_format($qty, 4, '.', ''), '0'), '.');
    }

    private function errorStatus(int $httpStatus, string $message, string $errorCode = 'VALIDATION_ERROR', mixed $data = null): array
    {
        return [
            'success' => false,
            'http_status' => $httpStatus,
            'message' => $message,
            'data' => $data,
            'error_code' => $errorCode,
        ];
    }
}
