<?php

declare(strict_types=1);

namespace App\Observers\Cardstock;

use App\Models\Cardstock\CardstockCountingHeader;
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
        $katId = (int) $model->getKey();

        if (CardstockCountingHeader::where('kategori_kegiatan_id', $katId)->exists()) {
            throw ValidationException::withMessages([
                'kategori_kegiatan' => ['Kategori kegiatan tidak dapat dihapus karena masih digunakan pada transaksi scan.'],
            ]);
        }
    }
}
