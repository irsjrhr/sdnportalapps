<?php

declare(strict_types=1);

namespace App\Observers\Cardstock;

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
        throw ValidationException::withMessages([
            'uom' => ['UoM SKU tidak boleh dihapus permanen. Gunakan is_active = false.'],
        ]);
    }
}
