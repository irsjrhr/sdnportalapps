<?php

declare(strict_types=1);

namespace App\Observers\Hr;

use App\Models\Hr\StatusKaryawan;
use App\Traits\Auditable;
use Illuminate\Validation\ValidationException;

class StatusKaryawanObserver
{
    public function creating(StatusKaryawan $model): void
    {
        $model->kode_status_karyawan = strtoupper(trim((string) $model->kode_status_karyawan));
        if (StatusKaryawan::where('kode_status_karyawan', $model->kode_status_karyawan)->exists()) {
            throw ValidationException::withMessages([
                'kode_status_karyawan' => ["Kode status karyawan '{$model->kode_status_karyawan}' sudah terdaftar."],
            ]);
        }
    }

    public function created(StatusKaryawan $model): void
    {
        Auditable::recordModelAudit($model, 'CREATE', null, $model->getAttributes());
    }

    public function updating(StatusKaryawan $model): void
    {
        if ($model->isDirty('kode_status_karyawan')) {
            $model->kode_status_karyawan = strtoupper(trim((string) $model->kode_status_karyawan));
            if (StatusKaryawan::where('kode_status_karyawan', $model->kode_status_karyawan)
                ->where('id_mst_status_karyawan', '!=', $model->id_mst_status_karyawan)
                ->exists()) {
                throw ValidationException::withMessages([
                    'kode_status_karyawan' => ["Kode status karyawan '{$model->kode_status_karyawan}' sudah digunakan."],
                ]);
            }
        }
    }

    public function updated(StatusKaryawan $model): void
    {
        $changes = $model->getChanges();
        $old = array_intersect_key($model->getOriginal(), $changes);
        Auditable::recordModelAudit($model, 'UPDATE', $old, $changes);
    }

    public function deleting(StatusKaryawan $model): void
    {
        $this->validateDeleteSoft($model);
    }

    public function deleted(StatusKaryawan $model): void
    {
        Auditable::recordModelAudit($model, 'DELETE', $model->getOriginal(), null);
    }

    public function restoring(StatusKaryawan $model): void {}

    public function restored(StatusKaryawan $model): void
    {
        Auditable::recordModelAudit($model, 'RESTORE', null, $model->getAttributes());
    }

    public function forceDeleting(StatusKaryawan $model): void {}

    public function forceDeleted(StatusKaryawan $model): void
    {
        Auditable::recordModelAudit($model, 'FORCE_DELETE', $model->getOriginal(), null);
    }

    /**
     * Memvalidasi bahwa status karyawan tidak lagi digunakan oleh data karyawan sebelum dihapus.
     *
     * @throws ValidationException
     */
    public function validateDeleteSoft(StatusKaryawan $model): void
    {
        if ($model->karyawans()->exists()) {
            throw ValidationException::withMessages([
                'status_karyawan' => ["Status karyawan '{$model->status_karyawan}' tidak dapat dihapus karena masih digunakan oleh data karyawan."],
            ]);
        }
    }
}
