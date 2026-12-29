<?php

declare(strict_types=1);

namespace App\Observers\Cardstock;

use App\Observers\BaseAuditObserver;
use Illuminate\Database\Eloquent\Model;

class CardstockKategoriKegiatanRuleObserver extends BaseAuditObserver
{
    public function validateDeleteSoft(Model $model): void
    {
        // Cardstock menggunakan Hard Delete tanpa SoftDeletes; tercatat di log_models via Auditable.
    }
}
