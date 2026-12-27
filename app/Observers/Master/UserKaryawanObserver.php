<?php

declare(strict_types=1);

namespace App\Observers\Master;

use App\Models\Master\UserKaryawan;
use App\Traits\Auditable;
use Illuminate\Validation\ValidationException;

class UserKaryawanObserver
{
    public function creating(UserKaryawan $pivot): void
    {
        $this->validateUniquePivot($pivot);
    }

    public function created(UserKaryawan $pivot): void
    {
        Auditable::recordModelAudit($pivot, 'CREATE', null, $pivot->getAttributes());
    }

    public function updating(UserKaryawan $pivot): void
    {
        $this->validateUniquePivot($pivot, $pivot->id);
    }

    public function updated(UserKaryawan $pivot): void
    {
        $changes = $pivot->getChanges();
        $old = array_intersect_key($pivot->getOriginal(), $changes);
        Auditable::recordModelAudit($pivot, 'UPDATE', $old, $changes);
    }

    public function deleting(UserKaryawan $pivot): void
    {
        $this->validateDeleteSoft($pivot);
    }

    public function deleted(UserKaryawan $pivot): void
    {
        Auditable::recordModelAudit($pivot, 'DELETE', $pivot->getOriginal(), null);
    }

    public function restoring(UserKaryawan $pivot): void
    {
        //
    }

    public function restored(UserKaryawan $pivot): void
    {
        Auditable::recordModelAudit($pivot, 'RESTORE', null, $pivot->getAttributes());
    }

    public function forceDeleting(UserKaryawan $pivot): void
    {
        //
    }

    public function forceDeleted(UserKaryawan $pivot): void
    {
        Auditable::recordModelAudit($pivot, 'FORCE_DELETE', $pivot->getOriginal(), null);
    }

    protected function validateUniquePivot(UserKaryawan $pivot, ?int $ignoreId = null): void
    {
        $userDup = UserKaryawan::where('id_user', $pivot->id_user)
            ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists();
        if ($userDup) {
            throw ValidationException::withMessages([
                'id_user' => ['User tersebut sudah terhubung dengan data karyawan lain.'],
            ]);
        }

        $nikDup = UserKaryawan::where('nik', $pivot->nik)
            ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists();
        if ($nikDup) {
            throw ValidationException::withMessages([
                'nik' => ["NIK '{$pivot->nik}' sudah terhubung dengan akun user lain."],
            ]);
        }
    }

    public function validateDeleteSoft(UserKaryawan $pivot): void
    {
        // Relasi pivot users_karyawan dapat dilepas kapan saja
    }
}
