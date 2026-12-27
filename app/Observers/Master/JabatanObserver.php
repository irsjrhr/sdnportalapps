<?php

declare(strict_types=1);

namespace App\Observers\Master;

use App\Models\Master\Jabatan;
use App\Traits\Auditable;
use Illuminate\Validation\ValidationException;

class JabatanObserver
{
    public function creating(Jabatan $jabatan): void
    {
        $jabatan->kode_jabatan = strtoupper(trim((string) $jabatan->kode_jabatan));
        if (Jabatan::where('kode_jabatan', $jabatan->kode_jabatan)->exists()) {
            throw ValidationException::withMessages([
                'kode_jabatan' => ["Kode jabatan '{$jabatan->kode_jabatan}' sudah terdaftar."],
            ]);
        }
    }

    public function created(Jabatan $jabatan): void
    {
        Auditable::recordModelAudit($jabatan, 'CREATE', null, $jabatan->getAttributes());
    }

    public function updating(Jabatan $jabatan): void
    {
        //
    }

    public function updated(Jabatan $jabatan): void
    {
        $changes = $jabatan->getChanges();
        $old = array_intersect_key($jabatan->getOriginal(), $changes);
        Auditable::recordModelAudit($jabatan, 'UPDATE', $old, $changes);
    }

    public function deleting(Jabatan $jabatan): void
    {
        $this->validateDeleteSoft($jabatan);
    }

    public function deleted(Jabatan $jabatan): void
    {
        Auditable::recordModelAudit($jabatan, 'DELETE', $jabatan->getOriginal(), null);
    }

    public function restoring(Jabatan $jabatan): void
    {
        //
    }

    public function restored(Jabatan $jabatan): void
    {
        Auditable::recordModelAudit($jabatan, 'RESTORE', null, $jabatan->getAttributes());
    }

    public function forceDeleting(Jabatan $jabatan): void
    {
        //
    }

    public function forceDeleted(Jabatan $jabatan): void
    {
        Auditable::recordModelAudit($jabatan, 'FORCE_DELETE', $jabatan->getOriginal(), null);
    }

    /**
     * Memvalidasi bahwa jabatan tidak lagi digunakan oleh data karyawan sebelum dihapus.
     *
     * @throws ValidationException
     */
    public function validateDeleteSoft(Jabatan $jabatan): void
    {
        if ($jabatan->karyawans()->exists()) {
            throw ValidationException::withMessages([
                'jabatan' => ["Jabatan '{$jabatan->nama_jabatan}' tidak dapat dihapus karena masih digunakan oleh data karyawan."],
            ]);
        }
    }
}
