<?php

declare(strict_types=1);

namespace App\Observers\Cardstock;

use App\Observers\BaseAuditObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class CardstockCountingDetailObserver extends BaseAuditObserver
{
    public function creating(Model $model): void
    {
        $this->validateQuantities($model);
    }

    public function updating(Model $model): void
    {
        $this->validateQuantities($model);
    }

    public function validateDeleteSoft(Model $model): void
    {
        throw ValidationException::withMessages([
            'counting_detail' => ['Baris detail counting tidak boleh dihapus permanen. Gunakan is_voided = true saat status DRAFT.'],
        ]);
    }

    protected function validateQuantities(Model $model): void
    {
        $qtyMasuk = (float) $model->getAttribute('qty_masuk');
        $qtyKeluar = (float) $model->getAttribute('qty_keluar');

        $validMasuk = $qtyMasuk > 0 && $qtyKeluar == 0.0;
        $validKeluar = $qtyKeluar > 0 && $qtyMasuk == 0.0;

        if (! $validMasuk && ! $validKeluar) {
            throw ValidationException::withMessages([
                'qty' => ['Nilai qty harus > 0 dan hanya salah satu antara qty_masuk atau qty_keluar yang boleh terisi.'],
            ]);
        }
    }
}
