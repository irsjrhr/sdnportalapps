<?php

declare(strict_types=1);

namespace App\Observers\Hr;

use App\Models\Hr\BranchRegion;
use App\Traits\Auditable;
use Illuminate\Validation\ValidationException;

class BranchRegionObserver
{
    public function creating(BranchRegion $model): void
    {
        $model->territory_code = strtoupper(trim((string) $model->territory_code));
        if (BranchRegion::where('territory_code', $model->territory_code)->exists()) {
            throw ValidationException::withMessages([
                'territory_code' => ["Kode region '{$model->territory_code}' sudah terdaftar."],
            ]);
        }
    }

    public function created(BranchRegion $model): void
    {
        Auditable::recordModelAudit($model, 'CREATE', null, $model->getAttributes());
    }

    public function updating(BranchRegion $model): void {}

    public function updated(BranchRegion $model): void
    {
        $changes = $model->getChanges();
        $old = array_intersect_key($model->getOriginal(), $changes);
        Auditable::recordModelAudit($model, 'UPDATE', $old, $changes);
    }

    public function deleting(BranchRegion $model): void
    {
        $this->validateDeleteSoft($model);
    }

    public function deleted(BranchRegion $model): void
    {
        Auditable::recordModelAudit($model, 'DELETE', $model->getOriginal(), null);
    }

    public function restoring(BranchRegion $model): void {}

    public function restored(BranchRegion $model): void
    {
        Auditable::recordModelAudit($model, 'RESTORE', null, $model->getAttributes());
    }

    public function forceDeleting(BranchRegion $model): void {}

    public function forceDeleted(BranchRegion $model): void
    {
        Auditable::recordModelAudit($model, 'FORCE_DELETE', $model->getOriginal(), null);
    }

    /**
     * Memvalidasi bahwa branch region tidak lagi digunakan oleh data karyawan sebelum dihapus.
     *
     * @throws ValidationException
     */
    public function validateDeleteSoft(BranchRegion $model): void
    {
        if ($model->karyawans()->exists()) {
            throw ValidationException::withMessages([
                'branch_region' => ["Region '{$model->region}' tidak dapat dihapus karena masih digunakan oleh data karyawan."],
            ]);
        }
    }
}
