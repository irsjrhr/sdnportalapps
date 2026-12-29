<?php

declare(strict_types=1);

namespace App\Observers\Cardstock;

use App\Models\Cardstock\CardstockCountingDetail;
use App\Models\Cardstock\CardstockOpeningBalance;
use App\Observers\BaseAuditObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class CardstockSkuMasterObserver extends BaseAuditObserver
{
    public function creating(Model $model): void
    {
        $model->setAttribute('sku_code', strtoupper(trim((string) $model->getAttribute('sku_code'))));
    }

    public function validateDeleteSoft(Model $model): void
    {
        $skuId = (int) $model->getKey();

        if (CardstockCountingDetail::where('sku_id', $skuId)->exists()) {
            throw ValidationException::withMessages([
                'sku' => ['Master SKU tidak dapat dihapus karena masih digunakan pada riwayat transaksi scan.'],
            ]);
        }

        if (CardstockOpeningBalance::where('sku_id', $skuId)->exists()) {
            throw ValidationException::withMessages([
                'sku' => ['Master SKU tidak dapat dihapus karena masih memiliki data Saldo Awal Bulan.'],
            ]);
        }
    }
}
