<?php

declare(strict_types=1);

namespace App\Observers\Master;

use App\Models\Master\Departemen;
use App\Traits\Auditable;
use Illuminate\Validation\ValidationException;

class DepartemenObserver
{
    public function creating(Departemen $departemen): void
    {
        $departemen->kode_dept = strtoupper(trim((string) $departemen->kode_dept));
        if (Departemen::where('kode_dept', $departemen->kode_dept)->exists()) {
            throw ValidationException::withMessages([
                'kode_dept' => ["Kode departemen '{$departemen->kode_dept}' sudah terdaftar."],
            ]);
        }
    }

    public function created(Departemen $departemen): void
    {
        Auditable::recordModelAudit($departemen, 'CREATE', null, $departemen->getAttributes());
    }

    public function updating(Departemen $departemen): void
    {
        //
    }

    public function updated(Departemen $departemen): void
    {
        $changes = $departemen->getChanges();
        $old = array_intersect_key($departemen->getOriginal(), $changes);
        Auditable::recordModelAudit($departemen, 'UPDATE', $old, $changes);
    }

    public function deleting(Departemen $departemen): void
    {
        $this->validateDeleteSoft($departemen);
    }

    public function deleted(Departemen $departemen): void
    {
        Auditable::recordModelAudit($departemen, 'DELETE', $departemen->getOriginal(), null);
    }

    public function restoring(Departemen $departemen): void
    {
        //
    }

    public function restored(Departemen $departemen): void
    {
        Auditable::recordModelAudit($departemen, 'RESTORE', null, $departemen->getAttributes());
    }

    public function forceDeleting(Departemen $departemen): void
    {
        //
    }

    public function forceDeleted(Departemen $departemen): void
    {
        Auditable::recordModelAudit($departemen, 'FORCE_DELETE', $departemen->getOriginal(), null);
    }

    /**
     * Memvalidasi bahwa departemen tidak lagi digunakan oleh data karyawan sebelum dihapus.
     *
     * @throws ValidationException
     */
    public function validateDeleteSoft(Departemen $departemen): void
    {
        if ($departemen->karyawans()->exists()) {
            throw ValidationException::withMessages([
                'departemen' => ["Departemen '{$departemen->nama_dept}' tidak dapat dihapus karena masih digunakan oleh data karyawan."],
            ]);
        }
    }
}
