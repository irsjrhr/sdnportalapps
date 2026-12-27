<?php

declare(strict_types=1);

namespace App\Services\CardstockServices\BusinessClass;

use App\Models\Cardstock\CardstockCountingAuditTrail;
use App\Models\Cardstock\CardstockCountingDetail;
use App\Models\Cardstock\CardstockCountingHeader;
use App\Models\Cardstock\CardstockKategoriKegiatan;
use App\Models\Cardstock\CardstockKategoriKegiatanRule;
use App\Models\Cardstock\CardstockSkuMaster;
use App\Models\Cardstock\CardstockSkuUom;
use App\Models\Rbac\User;
use App\Services\CardstockServices\CardstockScopeService;
use App\Services\Core\Pattern\BaseBusinessService;
use App\Services\Core\Pattern\ResponseContract;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Business Service untuk Terminal Scanner Cardstock (/cardstock/scanner).
 * Alur 1x konfirmasi langsung tersimpan valid ke database & tampil Read-Only pada Riwayat Scan Operator.
 */
class CountingPickerService extends BaseBusinessService
{
    private CardstockScopeService $scopeService;

    public function __construct()
    {
        $this->scopeService = app(CardstockScopeService::class);
    }

    /**
     * Mengambil opsi konteks Terminal Scanner: cabang aktif sesuai scope user
     * dan kategori kegiatan aktif beserta aturan valid (MASUK/KELUAR x GOOD/BAD).
     */
    public function get_context_options(): array
    {
        $user = $this->resolveUser();
        if (! $user) {
            return ResponseContract::unauthorized('Sesi pengguna tidak ditemukan.');
        }

        $cabangs = $this->scopeService->getAccessibleCabangs($user)->map(function ($cabang) {
            $tz = $this->scopeService->getCabangTimezone($cabang->kode_cabang);
            $localNow = CarbonImmutable::now($tz);

            return [
                'kode_cabang' => $cabang->kode_cabang,
                'nama_cabang' => $cabang->nama_cabang,
                'timezone' => $tz,
                'local_date' => $localNow->toDateString(),
                'local_date_formatted' => $localNow->translatedFormat('d M Y'),
                'local_time' => $localNow->format('H:i'),
            ];
        })->values()->all();

        $categories = CardstockKategoriKegiatan::query()
            ->where('is_active', true)
            ->with(['rules' => fn ($q) => $q->where('is_active', true)->orderBy('tipe_transaksi')->orderBy('lokasi_stok')])
            ->orderBy('name')
            ->get()
            ->map(function (CardstockKategoriKegiatan $cat) {
                return [
                    'id' => $cat->id,
                    'kode_kategori' => $cat->code,
                    'nama_kategori' => $cat->name,
                    'rules' => $cat->rules->map(fn ($r) => [
                        'tipe_transaksi' => $r->tipe_transaksi,
                        'lokasi_stok' => $r->lokasi_stok,
                    ])->values()->all(),
                ];
            })->values()->all();

        return ResponseContract::success_ok('Konteks terminal scanner dimuat.', [
            'cabangs' => $cabangs,
            'categories' => $categories,
            'has_all_cabang_access' => $this->scopeService->hasAllCabangAccess($user),
        ]);
    }

    /**
     * Mengambil daftar baris item hasil scan milik operator (Read-Only, dikelompokkan per cabang).
     */
    public function get_operator_logs(): array
    {
        $user = $this->resolveUser();
        if (! $user) {
            return ResponseContract::unauthorized('Sesi pengguna tidak ditemukan.');
        }

        $today = CarbonImmutable::now(CardstockScopeService::DEFAULT_TIMEZONE)->toDateString();

        $details = CardstockCountingDetail::query()
            ->where('is_voided', false)
            ->whereHas('header', function ($q) use ($user, $today) {
                $q->where('picker_user_id', $user->id)
                    ->whereDate('tgl_counting', $today);
            })
            ->with([
                'header.cabang:kode_cabang,nama_cabang,timezone',
                'header.kategoriKegiatan:id,code,name',
                'sku:id,sku_code,sku_name,variant_label',
            ])
            ->orderByDesc('id')
            ->limit(200)
            ->get()
            ->map(function (CardstockCountingDetail $d) {
                $h = $d->header;
                $tz = $h?->cabang?->timezone ?? CardstockScopeService::DEFAULT_TIMEZONE;
                $isOut = ($h?->tipe_transaksi === 'KELUAR');
                $qty = (float) ($isOut ? $d->qty_keluar : $d->qty_masuk);

                return [
                    'id' => $d->id,
                    'header_id' => $d->header_id,
                    'session_code' => $h?->session_code ?? '-',
                    'barcode' => $d->barcode_scanned ?: 'MANUAL',
                    'sku' => $d->sku?->sku_code ?? '-',
                    'name' => $d->sku?->sku_name ?? '-',
                    'variant' => $d->sku?->variant_label,
                    'kategori' => $h?->kategoriKegiatan?->name ?? '-',
                    'lokasi' => $h?->lokasi_stok ?? 'GOOD',
                    'mode' => $isOut ? 'out' : 'in',
                    'kode_cabang' => $h?->kode_cabang ?? '-',
                    'branch' => ($h?->kode_cabang ?? '-') . ' · ' . ($h?->cabang?->nama_cabang ?? ''),
                    'qty' => $qty,
                    'qty_display' => $this->formatDisplayQty($qty),
                    'uom' => $d->uom_code_snapshot,
                    'time' => $d->created_at?->setTimezone($tz)->format('H:i') . ' ' . ($tz === 'Asia/Makassar' ? 'WITA' : ($tz === 'Asia/Jayapura' ? 'WIT' : 'WIB')),
                ];
            })
            ->values()
            ->all();

        return ResponseContract::success_ok('Riwayat scan operator dimuat.', [
            'logs' => $details,
        ]);
    }

    /**
     * Quick Commit (1x Konfirmasi Picker -> Langsung Tersimpan Valid di DB):
     * Menerima konteks (Cabang, Kategori, Tipe MASUK/KELUAR, Lokasi GOOD/BAD) beserta
     * 1 atau lebih entry SKU + multi-UoM, lalu menyimpan secara atomik ke database.
     */
    public function quickCommit(): array
    {
        $user = $this->resolveUser();
        if (! $user) {
            return ResponseContract::unauthorized('Sesi pengguna tidak ditemukan.');
        }

        $kodeCabang = strtoupper(trim((string) $this->getPayloadValue('kode_cabang', '')));
        $kategoriId = (int) $this->getPayloadValue('kategori_kegiatan_id', 0);
        $tipe = strtoupper(trim((string) $this->getPayloadValue('tipe_transaksi', '')));
        $lokasi = strtoupper(trim((string) $this->getPayloadValue('lokasi_stok', '')));
        $entries = $this->getPayloadValue('entries', []);

        if ($kodeCabang === '' || $kategoriId <= 0 || ! in_array($tipe, ['MASUK', 'KELUAR'], true) || ! in_array($lokasi, ['GOOD', 'BAD'], true)) {
            return $this->errorStatus(422, 'Cabang, Kategori Kegiatan, Tipe Transaksi (MASUK/KELUAR), dan Lokasi Stok (GOOD/BAD) wajib dipilih.');
        }

        if (! $this->scopeService->canAccessCabang($user, $kodeCabang)) {
            return $this->errorStatus(403, "Anda tidak memiliki akses operasional pada cabang '{$kodeCabang}'.", 'FORBIDDEN');
        }

        $ruleValid = CardstockKategoriKegiatanRule::query()
            ->where('kategori_kegiatan_id', $kategoriId)
            ->where('tipe_transaksi', $tipe)
            ->where('lokasi_stok', $lokasi)
            ->where('is_active', true)
            ->whereHas('kategoriKegiatan', fn ($q) => $q->where('is_active', true))
            ->exists();

        if (! $ruleValid) {
            return $this->errorStatus(422, "Kombinasi Kategori Kegiatan, Tipe '{$tipe}', dan Lokasi '{$lokasi}' tidak diizinkan oleh aturan master.");
        }

        if (! is_array($entries) || empty($entries)) {
            return $this->errorStatus(422, 'Minimal 1 item SKU wajib dikonfirmasi.');
        }

        $preparedLines = [];
        foreach ($entries as $entry) {
            $skuId = (int) ($entry['sku_id'] ?? 0);
            $barcode = trim((string) ($entry['barcode_scanned'] ?? ''));
            $method = strtoupper(trim((string) ($entry['input_method'] ?? 'SCAN')));
            $method = in_array($method, ['SCAN', 'MANUAL'], true) ? $method : 'SCAN';
            $uomItems = $entry['items'] ?? [];

            if ($skuId <= 0 || ! is_array($uomItems)) {
                continue;
            }

            $sku = CardstockSkuMaster::query()
                ->where('id', $skuId)
                ->where('is_active', true)
                ->with(['uoms' => fn ($q) => $q->where('is_active', true)])
                ->first();

            if (! $sku) {
                return ResponseContract::not_found("SKU #{$skuId} tidak ditemukan atau sedang nonaktif.");
            }

            $uomsById = $sku->uoms->keyBy('id');
            foreach ($uomItems as $row) {
                $uomId = (int) ($row['uom_id'] ?? 0);
                $rawQty = $row['qty'] ?? null;
                if ($rawQty === null || $rawQty === '') {
                    continue;
                }
                $qtyNum = round((float) str_replace(',', '.', (string) $rawQty), 4);
                if ($qtyNum <= 0) {
                    continue;
                }
                if (! $uomsById->has($uomId)) {
                    return $this->errorStatus(422, "Satuan UoM tidak valid untuk SKU {$sku->sku_code}.");
                }
                $preparedLines[] = [
                    'sku' => $sku,
                    'uom' => $uomsById->get($uomId),
                    'qty' => $qtyNum,
                    'barcode' => $barcode,
                    'method' => $method,
                ];
            }
        }

        if (empty($preparedLines)) {
            return $this->errorStatus(422, 'Minimal 1 box UoM harus memiliki Qty > 0.');
        }

        $tz = $this->scopeService->getCabangTimezone($kodeCabang);
        $localNow = CarbonImmutable::now($tz);
        $utcNow = CarbonImmutable::now('UTC');
        $todayLocal = $localNow->toDateString();
        $sessionCode = sprintf('CS-%s-%s-%s', $kodeCabang, $localNow->format('Ymd'), strtoupper(Str::random(4)));

        $resultData = DB::connection('pqsql_db_sdnportalapps')->transaction(function () use ($sessionCode, $kodeCabang, $user, $utcNow, $todayLocal, $kategoriId, $tipe, $lokasi, $preparedLines) {
            $header = CardstockCountingHeader::create([
                'session_code' => $sessionCode,
                'kode_cabang' => $kodeCabang,
                'picker_user_id' => $user->id,
                'tgl_counting' => $todayLocal,
                'kategori_kegiatan_id' => $kategoriId,
                'tipe_transaksi' => $tipe,
                'lokasi_stok' => $lokasi,
                'version' => 1,
                'submitted_at' => $utcNow,
            ]);

            $this->recordAudit($header->id, null, 'HEADER_CREATED', 'session_code', null, $sessionCode, 'Konfirmasi langsung dari Terminal Scanner', $user->id);

            $lastDetailId = null;
            foreach ($preparedLines as $line) {
                /** @var CardstockSkuMaster $sku */
                $sku = $line['sku'];
                /** @var CardstockSkuUom $uom */
                $uom = $line['uom'];
                $qty = $line['qty'];

                $qtyMasuk = $tipe === 'MASUK' ? $qty : 0.0;
                $qtyKeluar = $tipe === 'KELUAR' ? $qty : 0.0;
                $conv = $uom->conv_to_base_pcs !== null ? (float) $uom->conv_to_base_pcs : null;
                $qtyBasePcs = $conv !== null ? round($qty * $conv, 6) : null;

                $detail = CardstockCountingDetail::create([
                    'header_id' => $header->id,
                    'sku_id' => $sku->id,
                    'barcode_scanned' => $line['barcode'] !== '' ? $line['barcode'] : null,
                    'input_method' => $line['method'],
                    'uom_id' => $uom->id,
                    'uom_level' => $uom->uom_level,
                    'uom_code_snapshot' => $uom->uom_code,
                    'uom_name_snapshot' => $uom->uom_name,
                    'qty_masuk' => $qtyMasuk,
                    'qty_keluar' => $qtyKeluar,
                    'conv_to_base_pcs_snapshot' => $conv,
                    'qty_base_pcs' => $qtyBasePcs,
                    'version' => 1,
                    'is_voided' => false,
                    'created_by' => $user->id,
                    'updated_by' => $user->id,
                ]);

                $lastDetailId = $detail->id;
                $this->recordAudit(
                    $header->id,
                    $detail->id,
                    'ITEM_ADDED',
                    $tipe === 'MASUK' ? 'qty_masuk' : 'qty_keluar',
                    null,
                    sprintf('%s (%s %s)', $sku->sku_code, $this->formatDisplayQty($qty), $uom->uom_code),
                    "Input via {$line['method']}",
                    $user->id
                );
            }

            return [
                'header_id' => $header->id,
                'session_code' => $header->session_code,
                'added_count' => count($preparedLines),
                'last_detail_id' => $lastDetailId,
            ];
        });

        $logsRes = $this->get_operator_logs();

        return ResponseContract::created("{$resultData['added_count']} item berhasil dikonfirmasi ({$resultData['session_code']}).", [
            'session_code' => $resultData['session_code'],
            'added_count' => $resultData['added_count'],
            'last_detail_id' => $resultData['last_detail_id'],
            'logs' => $logsRes['data']['logs'] ?? [],
        ]);
    }

    // =========================================================================
    // INTERNAL HELPERS
    // =========================================================================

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
