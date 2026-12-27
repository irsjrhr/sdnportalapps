<?php

declare(strict_types=1);

namespace App\Observers\Cardstock;

use App\Observers\BaseAuditObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class CardstockCountingAuditTrailObserver extends BaseAuditObserver
{
    public function validateDeleteSoft(Model $model): void
    {
        throw ValidationException::withMessages([
            'audit_trail' => ['Riwayat audit trail counting bersifat immutable dan tidak dapat dihapus.'],
        ]);
    }
}
