<?php

declare(strict_types=1);

namespace App\Observers\Cardstock;

use App\Models\Cardstock\CardstockCountingDetail;
use App\Models\Cardstock\CardstockOpeningBalance;
use App\Observers\BaseAuditObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class CardstockSkuUomObserver extends BaseAuditObserver
{
    public function creating(Model $model): void
    {
        $model->setAttribute('uom_code', strtoupper(trim((string) $model->getAttribute('uom_code'))));
    }

    public function validateDeleteSoft(Model $model): void
    {
        $uomId = (int) $model->getKey();

        if (CardstockCountingDetail::where('uom_id', $uomId)->exists()) {
            throw ValidationException::withMessages([
                'uom' => ['UoM SKU tidak dapat dihapus karena masih digunakan pada riwayat transaksi scan.'],
            ]);
        }

        if (CardstockOpeningBalance::where('uom_id', $uomId)->exists()) {
            throw ValidationException::withMessages([
                'uom' => ['UoM SKU tidak dapat dihapus karena masih digunakan pada data Saldo Awal Bulan.'],
            ]);
        }
    }
}
