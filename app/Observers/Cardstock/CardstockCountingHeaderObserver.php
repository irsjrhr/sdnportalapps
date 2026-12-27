<?php

declare(strict_types=1);

namespace App\Observers\Cardstock;

use App\Models\Cardstock\CardstockCountingHeader;
use App\Observers\BaseAuditObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class CardstockCountingHeaderObserver extends BaseAuditObserver
{
    public function updating(Model $model): void
    {
        if ($model->getOriginal('status') === CardstockCountingHeader::STATUS_VALIDATED) {
            throw ValidationException::withMessages([
                'status' => ['Header counting yang sudah VALIDATED terkunci permanen dan tidak dapat diubah.'],
            ]);
        }
    }

    public function validateDeleteSoft(Model $model): void
    {
        throw ValidationException::withMessages([
            'counting_header' => ['Transaksi counting tidak boleh dihapus permanen. Gunakan status CANCELLED atau REJECTED.'],
        ]);
    }
}
