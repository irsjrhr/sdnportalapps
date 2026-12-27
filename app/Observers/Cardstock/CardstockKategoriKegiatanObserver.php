<?php

declare(strict_types=1);

namespace App\Observers\Cardstock;

use App\Observers\BaseAuditObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class CardstockKategoriKegiatanObserver extends BaseAuditObserver
{
    public function creating(Model $model): void
    {
        $model->setAttribute('code', strtoupper(trim((string) $model->getAttribute('code'))));
    }

    public function validateDeleteSoft(Model $model): void
    {
        throw ValidationException::withMessages([
            'kategori_kegiatan' => ['Kategori kegiatan tidak boleh dihapus permanen. Gunakan nonaktifkan (is_active = false).'],
        ]);
    }
}
