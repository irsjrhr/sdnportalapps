<?php

declare(strict_types=1);

namespace App\Observers\Cardstock;

use App\Observers\BaseAuditObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class CardstockSkuBarcodeObserver extends BaseAuditObserver
{
    public function creating(Model $model): void
    {
        $model->setAttribute('barcode', trim((string) $model->getAttribute('barcode')));
    }

    public function validateDeleteSoft(Model $model): void
    {
        throw ValidationException::withMessages([
            'barcode' => ['Barcode SKU tidak boleh dihapus permanen. Gunakan is_active = false.'],
        ]);
    }
}
