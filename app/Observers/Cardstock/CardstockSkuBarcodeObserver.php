<?php

declare(strict_types=1);

namespace App\Observers\Cardstock;

use App\Observers\BaseAuditObserver;
use Illuminate\Database\Eloquent\Model;

class CardstockSkuBarcodeObserver extends BaseAuditObserver
{
    public function creating(Model $model): void
    {
        $model->setAttribute('barcode', trim((string) $model->getAttribute('barcode')));
    }

    public function validateDeleteSoft(Model $model): void
    {
        // Cardstock menggunakan Hard Delete tanpa SoftDeletes; tercatat di log_models via Auditable.
    }
}
