<?php

declare(strict_types=1);

namespace App\Services\CardstockServices\BusinessClass;

use App\Models\Cardstock\CardstockSkuBarcode;
use App\Models\Cardstock\CardstockSkuMaster;
use App\Models\Cardstock\CardstockSkuUom;
use App\Services\Core\Pattern\BaseBusinessService;
use App\Services\Core\Pattern\ResponseContract;
use Illuminate\Support\Facades\DB;

class SkuMasterService extends BaseBusinessService
{
    /**
     * Mengambil daftar Master Product terpaginasi dengan filter pencarian SKU/Barcode/Nama & status.
     */
    public function get_data(): array
    {
        $search = trim((string) $this->getPayloadValue('search', ''));
        $status = trim((string) $this->getPayloadValue('status', ''));
        $perPage = (int) $this->getPayloadValue('per_page', 10);
        $perPage = in_array($perPage, [10, 25, 50, 100], true) ? $perPage : 10;

        $query = CardstockSkuMaster::query()
            ->with([
                'barcodes' => fn ($q) => $q->orderByDesc('is_active')->orderBy('barcode'),
                'uoms' => fn ($q) => $q->orderBy('uom_level'),
            ]);

        if ($search !== '') {
            $like = '%' . strtolower($search) . '%';
            $query->where(function ($q) use ($like) {
                $q->whereRaw('LOWER(sku_code) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(sku_name) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(COALESCE(variant_label, \'\')) LIKE ?', [$like])
                    ->orWhereHas('barcodes', fn ($bq) => $bq->whereRaw('LOWER(barcode) LIKE ?', [$like]));
            });
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $items = $query->orderBy('sku_code')->paginate($perPage)->withQueryString();

        return ResponseContract::success_ok('Data Master Product dimuat.', [
            'blank_start' => false,
            'search' => $search,
            'items' => $items,
        ]);
    }

    /**
     * Lookup SKU aktif berdasarkan barcode eksak (1:N multi-SKU) + UoM dinamis aktif.
     */
    public function get_by_barcode(): array
    {
        $barcode = trim((string) $this->getPayloadValue('barcode', ''));
        if ($barcode === '') {
            return ResponseContract::error_validation('Barcode wajib diisi.');
        }

        $skus = CardstockSkuMaster::query()
            ->where('is_active', true)
            ->whereHas('barcodes', fn ($q) => $q->where('barcode', $barcode)->where('is_active', true))
            ->with([
                'uoms' => fn ($q) => $q->where('is_active', true)->orderBy('uom_level'),
                'barcodes' => fn ($q) => $q->where('is_active', true),
            ])
            ->orderBy('sku_code')
            ->get();

        return ResponseContract::success_ok('Lookup barcode selesai.', [
            'barcode' => $barcode,
            'skus' => $skus,
        ]);
    }

    /**
     * Lookup SKU aktif cepat (min. 3 karakter) untuk dropdown/select Saldo Awal & Input Manual.
     */
    public function get_quick_lookup(): array
    {
        $q = trim((string) $this->getPayloadValue('q', ''));
        if (mb_strlen($q) < 3) {
            return ResponseContract::success_ok('Minimal 3 karakter.', ['skus' => []]);
        }

        $like = '%' . strtolower($q) . '%';
        $skus = CardstockSkuMaster::query()
            ->where('is_active', true)
            ->where(function ($sub) use ($like) {
                $sub->whereRaw('LOWER(sku_code) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(sku_name) LIKE ?', [$like])
                    ->orWhereHas('barcodes', fn ($bq) => $bq->where('is_active', true)->whereRaw('LOWER(barcode) LIKE ?', [$like]));
            })
            ->with(['uoms' => fn ($uq) => $uq->where('is_active', true)->orderBy('uom_level')])
            ->orderBy('sku_code')
            ->limit(25)
            ->get();

        return ResponseContract::success_ok('SKU lookup berhasil.', ['skus' => $skus]);
    }

    /**
     * Menyimpan SKU Master baru beserta barcode (1:N) dan UoM dinamis (L1..Ln).
     */
    public function store(): array
    {
        $skuCode = strtoupper(trim((string) $this->getPayloadValue('sku_code', '')));
        $skuName = trim((string) $this->getPayloadValue('sku_name', ''));
        $variantLabel = trim((string) $this->getPayloadValue('variant_label', ''));
        $barcodesRaw = $this->getPayloadValue('barcodes', []);
        $uomsRaw = $this->getPayloadValue('uoms', []);

        if ($skuCode === '' || $skuName === '') {
            return ResponseContract::error_validation('Kode SKU dan Nama Produk wajib diisi.');
        }

        if (CardstockSkuMaster::whereRaw('LOWER(sku_code) = ?', [strtolower($skuCode)])->exists()) {
            return ResponseContract::error_validation("Kode SKU '{$skuCode}' sudah terdaftar.");
        }

        $uoms = $this->normalizeUoms($uomsRaw);
        if (empty($uoms)) {
            return ResponseContract::error_validation('Minimal 1 konfigurasi UoM aktif (L1) wajib diisi.');
        }

        $barcodes = $this->normalizeBarcodes($barcodesRaw);

        $sku = DB::connection('pqsql_db_sdnportalapps')->transaction(function () use ($skuCode, $skuName, $variantLabel, $barcodes, $uoms) {
            $sku = CardstockSkuMaster::create([
                'sku_code' => $skuCode,
                'sku_name' => $skuName,
                'variant_label' => $variantLabel !== '' ? $variantLabel : null,
                'is_active' => true,
            ]);

            foreach ($barcodes as $code) {
                CardstockSkuBarcode::create([
                    'sku_id' => $sku->id,
                    'barcode' => $code,
                    'is_active' => true,
                ]);
            }

            foreach ($uoms as $u) {
                CardstockSkuUom::create([
                    'sku_id' => $sku->id,
                    'uom_level' => $u['uom_level'],
                    'uom_code' => $u['uom_code'],
                    'uom_name' => $u['uom_name'],
                    'conv_to_base_pcs' => $u['conv_to_base_pcs'],
                    'is_active' => true,
                ]);
            }

            return $sku->load(['barcodes', 'uoms']);
        });

        return ResponseContract::success_created("SKU '{$sku->sku_code}' berhasil ditambahkan.", ['sku' => $sku]);
    }

    /**
     * Memperbarui SKU Master beserta barcode & UoM dinamis (Hard Delete untuk item yang dihapus).
     */
    public function update(): array
    {
        $skuId = (int) $this->getPayloadValue('sku_id', 0);
        $sku = CardstockSkuMaster::find($skuId);
        if (! $sku) {
            return ResponseContract::error_not_found('Master SKU tidak ditemukan.');
        }

        $skuCode = strtoupper(trim((string) $this->getPayloadValue('sku_code', $sku->sku_code)));
        $skuName = trim((string) $this->getPayloadValue('sku_name', $sku->sku_name));
        $variantLabel = trim((string) $this->getPayloadValue('variant_label', ''));
        $barcodesRaw = $this->getPayloadValue('barcodes', []);
        $uomsRaw = $this->getPayloadValue('uoms', []);

        if (CardstockSkuMaster::whereRaw('LOWER(sku_code) = ?', [strtolower($skuCode)])->where('id', '!=', $sku->id)->exists()) {
            return ResponseContract::error_validation("Kode SKU '{$skuCode}' sudah digunakan SKU lain.");
        }

        $uoms = $this->normalizeUoms($uomsRaw);
        if (empty($uoms)) {
            return ResponseContract::error_validation('Minimal 1 konfigurasi UoM aktif wajib diisi.');
        }

        $barcodes = $this->normalizeBarcodes($barcodesRaw);

        DB::connection('pqsql_db_sdnportalapps')->transaction(function () use ($sku, $skuCode, $skuName, $variantLabel, $barcodes, $uoms) {
            $sku->update([
                'sku_code' => $skuCode,
                'sku_name' => $skuName,
                'variant_label' => $variantLabel !== '' ? $variantLabel : null,
            ]);

            // Sinkronkan barcodes (Hard Delete barcode yang dihapus dari daftar)
            $existingBarcodes = CardstockSkuBarcode::where('sku_id', $sku->id)->get()->keyBy('barcode');
            foreach ($existingBarcodes as $code => $model) {
                if (! in_array($code, $barcodes, true)) {
                    $model->delete();
                } elseif (! $model->is_active) {
                    $model->update(['is_active' => true]);
                }
            }
            foreach ($barcodes as $code) {
                if (! $existingBarcodes->has($code)) {
                    CardstockSkuBarcode::create([
                        'sku_id' => $sku->id,
                        'barcode' => $code,
                        'is_active' => true,
                    ]);
                }
            }

            // Sinkronkan UoM dinamis (Hard Delete level yang dihapus jika tidak dipakai transaksi)
            $existingUoms = CardstockSkuUom::where('sku_id', $sku->id)->get()->keyBy('uom_level');
            $incomingLevels = array_column($uoms, 'uom_level');

            foreach ($existingUoms as $lvl => $model) {
                if (! in_array((int) $lvl, $incomingLevels, true)) {
                    $model->delete();
                }
            }

            foreach ($uoms as $u) {
                $lvl = $u['uom_level'];
                if ($existingUoms->has($lvl)) {
                    $existingUoms->get($lvl)->update([
                        'uom_code' => $u['uom_code'],
                        'uom_name' => $u['uom_name'],
                        'conv_to_base_pcs' => $u['conv_to_base_pcs'],
                        'is_active' => true,
                    ]);
                } else {
                    CardstockSkuUom::create([
                        'sku_id' => $sku->id,
                        'uom_level' => $lvl,
                        'uom_code' => $u['uom_code'],
                        'uom_name' => $u['uom_name'],
                        'conv_to_base_pcs' => $u['conv_to_base_pcs'],
                        'is_active' => true,
                    ]);
                }
            }
        });

        return ResponseContract::success_ok("SKU '{$skuCode}' berhasil diperbarui.");
    }

    /**
     * Menghapus permanen (Hard Delete) SKU Master beserta barcode & UoM terkait.
     */
    public function destroy(): array
    {
        $skuId = (int) $this->getPayloadValue('sku_id', 0);
        $sku = CardstockSkuMaster::find($skuId);
        if (! $sku) {
            return ResponseContract::error_not_found('Master SKU tidak ditemukan.');
        }

        $skuCode = $sku->sku_code;

        DB::connection('pqsql_db_sdnportalapps')->transaction(function () use ($sku) {
            CardstockSkuBarcode::where('sku_id', $sku->id)->get()->each->delete();
            CardstockSkuUom::where('sku_id', $sku->id)->get()->each->delete();
            $sku->delete();
        });

        return ResponseContract::success_ok("SKU '{$skuCode}' berhasil dihapus permanen.");
    }

    /**
     * @param  mixed  $raw
     * @return array<int, string>
     */
    private function normalizeBarcodes(mixed $raw): array
    {
        if (is_string($raw)) {
            $raw = preg_split('/[\r\n,;]+/', $raw) ?: [];
        }
        if (! is_array($raw)) {
            return [];
        }

        return array_values(array_unique(array_filter(array_map(fn ($v) => trim((string) $v), $raw))));
    }

    /**
     * @param  mixed  $raw
     * @return array<int, array{uom_level: int, uom_code: string, uom_name: string, conv_to_base_pcs: ?string}>
     */
    private function normalizeUoms(mixed $raw): array
    {
        if (! is_array($raw)) {
            return [];
        }

        $result = [];
        $usedLevels = [];

        foreach ($raw as $idx => $row) {
            if (! is_array($row)) {
                continue;
            }
            $code = strtoupper(trim((string) ($row['uom_code'] ?? '')));
            $name = trim((string) ($row['uom_name'] ?? ''));
            if ($code === '' && $name === '') {
                continue;
            }
            if ($code === '') {
                $code = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $name), 0, 10));
            }
            if ($name === '') {
                $name = $code;
            }

            $level = max(1, (int) ($row['uom_level'] ?? ($idx + 1)));
            if (in_array($level, $usedLevels, true)) {
                continue;
            }
            $usedLevels[] = $level;

            $convRaw = $row['conv_to_base_pcs'] ?? null;
            $conv = null;
            if ($convRaw !== null && trim((string) $convRaw) !== '' && (float) $convRaw > 0) {
                $conv = number_format((float) $convRaw, 6, '.', '');
            } elseif ($level === 1) {
                $conv = '1.000000';
            }

            $result[] = [
                'uom_level' => $level,
                'uom_code' => $code,
                'uom_name' => $name,
                'conv_to_base_pcs' => $conv,
            ];
        }

        usort($result, fn ($a, $b) => $a['uom_level'] <=> $b['uom_level']);

        return $result;
    }
}
