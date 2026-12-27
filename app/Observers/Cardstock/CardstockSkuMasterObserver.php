<?php

declare(strict_types=1);

namespace App\Observers\Cardstock;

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
        throw ValidationException::withMessages([
            'sku' => ['Master SKU tidak boleh dihapus permanen. Nonaktifkan SKU melalui status is_active = false.'],
        ]);
    }
}
