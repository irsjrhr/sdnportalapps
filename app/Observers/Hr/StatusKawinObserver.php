<?php

declare(strict_types=1);

namespace App\Observers\Hr;

use App\Models\Hr\StatusKawin;
use App\Traits\Auditable;
use Illuminate\Validation\ValidationException;

class StatusKawinObserver
{
    public function creating(StatusKawin $model): void
    {
        $model->kode_status_kawin = strtoupper(trim((string) $model->kode_status_kawin));
        if (StatusKawin::where('kode_status_kawin', $model->kode_status_kawin)->exists()) {
            throw ValidationException::withMessages([
                'kode_status_kawin' => ["Kode status kawin '{$model->kode_status_kawin}' sudah terdaftar."],
            ]);
        }
    }

    public function created(StatusKawin $model): void
    {
        Auditable::recordModelAudit($model, 'CREATE', null, $model->getAttributes());
    }

    public function updating(StatusKawin $model): void {}

    public function updated(StatusKawin $model): void
    {
        $changes = $model->getChanges();
        $old = array_intersect_key($model->getOriginal(), $changes);
        Auditable::recordModelAudit($model, 'UPDATE', $old, $changes);
    }

    public function deleting(StatusKawin $model): void
    {
        $this->validateDeleteSoft($model);
    }

    public function deleted(StatusKawin $model): void
    {
        Auditable::recordModelAudit($model, 'DELETE', $model->getOriginal(), null);
    }

    public function restoring(StatusKawin $model): void {}

    public function restored(StatusKawin $model): void
    {
        Auditable::recordModelAudit($model, 'RESTORE', null, $model->getAttributes());
    }

    public function forceDeleting(StatusKawin $model): void {}

    public function forceDeleted(StatusKawin $model): void
    {
        Auditable::recordModelAudit($model, 'FORCE_DELETE', $model->getOriginal(), null);
    }

    /**
     * Memvalidasi bahwa status kawin tidak lagi digunakan oleh data karyawan sebelum dihapus.
     *
     * @throws ValidationException
     */
    public function validateDeleteSoft(StatusKawin $model): void
    {
        if ($model->karyawans()->exists()) {
            throw ValidationException::withMessages([
                'status_kawin' => ["Status kawin '{$model->status_kawin}' tidak dapat dihapus karena masih digunakan oleh data karyawan."],
            ]);
        }
    }
}
