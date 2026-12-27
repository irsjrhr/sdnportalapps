<?php

declare(strict_types=1);

namespace App\Observers\Master;

use App\Models\Master\KaryawanCabang;
use App\Traits\Auditable;
use Illuminate\Validation\ValidationException;

class KaryawanCabangObserver
{
    public function creating(KaryawanCabang $pivot): void
    {
        $pivot->nik = trim((string) $pivot->nik);
        $pivot->kode_cabang = strtoupper(trim((string) $pivot->kode_cabang));

        if (KaryawanCabang::where('nik', $pivot->nik)->where('kode_cabang', $pivot->kode_cabang)->exists()) {
            throw ValidationException::withMessages([
                'kode_cabang' => ["Cabang '{$pivot->kode_cabang}' sudah terhubung dengan karyawan '{$pivot->nik}'."],
            ]);
        }
    }

    public function created(KaryawanCabang $pivot): void
    {
        Auditable::recordModelAudit($pivot, 'CREATE', null, $pivot->getAttributes());
    }

    public function updating(KaryawanCabang $pivot): void
    {
        //
    }

    public function updated(KaryawanCabang $pivot): void
    {
        $changes = $pivot->getChanges();
        $old = array_intersect_key($pivot->getOriginal(), $changes);
        Auditable::recordModelAudit($pivot, 'UPDATE', $old, $changes);
    }

    public function deleting(KaryawanCabang $pivot): void
    {
        $this->validateDeleteSoft($pivot);
    }

    public function deleted(KaryawanCabang $pivot): void
    {
        Auditable::recordModelAudit($pivot, 'DELETE', $pivot->getOriginal(), null);
    }

    public function restoring(KaryawanCabang $pivot): void
    {
        //
    }

    public function restored(KaryawanCabang $pivot): void
    {
        Auditable::recordModelAudit($pivot, 'RESTORE', null, $pivot->getAttributes());
    }

    public function forceDeleting(KaryawanCabang $pivot): void
    {
        //
    }

    public function forceDeleted(KaryawanCabang $pivot): void
    {
        Auditable::recordModelAudit($pivot, 'FORCE_DELETE', $pivot->getOriginal(), null);
    }

    public function validateDeleteSoft(KaryawanCabang $pivot): void
    {
        // Akses multi-cabang dapat dilepas kapan saja
    }
}
