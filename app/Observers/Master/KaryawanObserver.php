<?php

declare(strict_types=1);

namespace App\Observers\Master;

use App\Models\Master\Karyawan;
use App\Traits\Auditable;
use Illuminate\Validation\ValidationException;

class KaryawanObserver
{
    public function creating(Karyawan $karyawan): void
    {
        $karyawan->nik = trim((string) $karyawan->nik);
        if (Karyawan::where('nik', $karyawan->nik)->exists()) {
            throw ValidationException::withMessages([
                'nik' => ["NIK '{$karyawan->nik}' sudah terdaftar."],
            ]);
        }
    }

    public function created(Karyawan $karyawan): void
    {
        Auditable::recordModelAudit($karyawan, 'CREATE', null, $karyawan->getAttributes());
    }

    public function updating(Karyawan $karyawan): void
    {
        //
    }

    public function updated(Karyawan $karyawan): void
    {
        $changes = $karyawan->getChanges();
        $old = array_intersect_key($karyawan->getOriginal(), $changes);
        Auditable::recordModelAudit($karyawan, 'UPDATE', $old, $changes);
    }

    public function deleting(Karyawan $karyawan): void
    {
        $this->validateDeleteSoft($karyawan);
    }

    public function deleted(Karyawan $karyawan): void
    {
        Auditable::recordModelAudit($karyawan, 'DELETE', $karyawan->getOriginal(), null);
    }

    public function restoring(Karyawan $karyawan): void
    {
        //
    }

    public function restored(Karyawan $karyawan): void
    {
        Auditable::recordModelAudit($karyawan, 'RESTORE', null, $karyawan->getAttributes());
    }

    public function forceDeleting(Karyawan $karyawan): void
    {
        //
    }

    public function forceDeleted(Karyawan $karyawan): void
    {
        Auditable::recordModelAudit($karyawan, 'FORCE_DELETE', $karyawan->getOriginal(), null);
    }

    /**
     * Memvalidasi bahwa karyawan tidak sedang terhubung ke akun user di users_karyawan sebelum dihapus.
     *
     * @throws ValidationException
     */
    public function validateDeleteSoft(Karyawan $karyawan): void
    {
        if ($karyawan->userKaryawan()->exists()) {
            throw ValidationException::withMessages([
                'karyawan' => ["Karyawan '{$karyawan->nama_karyawan}' masih terhubung dengan akun User di users_karyawan. Lepas tautan user terlebih dahulu."],
            ]);
        }
    }
}
