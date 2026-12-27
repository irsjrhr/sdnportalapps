<?php

declare(strict_types=1);

namespace App\Observers\Master;

use App\Models\Master\Cabang;
use App\Traits\Auditable;
use Illuminate\Validation\ValidationException;

class CabangObserver
{
    public function creating(Cabang $cabang): void
    {
        $cabang->kode_cabang = strtoupper(trim((string) $cabang->kode_cabang));
        if (Cabang::where('kode_cabang', $cabang->kode_cabang)->exists()) {
            throw ValidationException::withMessages([
                'kode_cabang' => ["Kode cabang '{$cabang->kode_cabang}' sudah terdaftar."],
            ]);
        }
    }

    public function created(Cabang $cabang): void
    {
        Auditable::recordModelAudit($cabang, 'CREATE', null, $cabang->getAttributes());
    }

    public function updating(Cabang $cabang): void
    {
        //
    }

    public function updated(Cabang $cabang): void
    {
        $changes = $cabang->getChanges();
        $old = array_intersect_key($cabang->getOriginal(), $changes);
        Auditable::recordModelAudit($cabang, 'UPDATE', $old, $changes);
    }

    public function deleting(Cabang $cabang): void
    {
        $this->validateDeleteSoft($cabang);
    }

    public function deleted(Cabang $cabang): void
    {
        Auditable::recordModelAudit($cabang, 'DELETE', $cabang->getOriginal(), null);
    }

    public function restoring(Cabang $cabang): void
    {
        //
    }

    public function restored(Cabang $cabang): void
    {
        Auditable::recordModelAudit($cabang, 'RESTORE', null, $cabang->getAttributes());
    }

    public function forceDeleting(Cabang $cabang): void
    {
        //
    }

    public function forceDeleted(Cabang $cabang): void
    {
        Auditable::recordModelAudit($cabang, 'FORCE_DELETE', $cabang->getOriginal(), null);
    }

    /**
     * Memvalidasi bahwa cabang tidak lagi digunakan oleh data karyawan aktif sebelum dihapus.
     *
     * @throws ValidationException
     */
    public function validateDeleteSoft(Cabang $cabang): void
    {
        if ($cabang->karyawans()->exists() || $cabang->karyawanCabangs()->exists()) {
            throw ValidationException::withMessages([
                'cabang' => ["Cabang '{$cabang->nama_cabang}' tidak dapat dihapus karena masih digunakan oleh data karyawan."],
            ]);
        }
    }
}
