<?php

declare(strict_types=1);

namespace App\Observers\Cardstock;

use App\Observers\BaseAuditObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class CardstockKategoriKegiatanRuleObserver extends BaseAuditObserver
{
    public function validateDeleteSoft(Model $model): void
    {
        throw ValidationException::withMessages([
            'kategori_kegiatan_rule' => ['Aturan kombinasi kategori tidak boleh dihapus permanen. Gunakan is_active = false.'],
        ]);
    }
}
