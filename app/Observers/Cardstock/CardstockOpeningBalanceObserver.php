<?php

declare(strict_types=1);

namespace App\Observers\Cardstock;

use App\Observers\BaseAuditObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class CardstockOpeningBalanceObserver extends BaseAuditObserver
{
    public function validateDeleteSoft(Model $model): void
    {
        throw ValidationException::withMessages([
            'opening_balance' => ['Saldo awal bulan tidak boleh dihapus permanen. Lakukan pembaruan nilai untuk jejak audit.'],
        ]);
    }
}
