<?php

declare(strict_types=1);

namespace App\Observers\Setting;

use App\Models\Setting\SettingsUserProfile;
use App\Traits\Auditable;
use Illuminate\Validation\ValidationException;

class SettingsUserProfileObserver
{
    public function creating(SettingsUserProfile $profile): void
    {
        $this->sanitizeAndValidate($profile);
    }

    public function created(SettingsUserProfile $profile): void
    {
        Auditable::recordModelAudit($profile, 'CREATE', null, $profile->getAttributes());
    }

    public function updating(SettingsUserProfile $profile): void
    {
        $this->sanitizeAndValidate($profile, $profile->id);
    }

    public function updated(SettingsUserProfile $profile): void
    {
        $changes = $profile->getChanges();
        $old = array_intersect_key($profile->getOriginal(), $changes);
        Auditable::recordModelAudit($profile, 'UPDATE', $old, $changes);
    }

    public function deleting(SettingsUserProfile $profile): void
    {
        $this->validateDeleteSoft($profile);
    }

    public function deleted(SettingsUserProfile $profile): void
    {
        Auditable::recordModelAudit($profile, 'DELETE', $profile->getOriginal(), null);
    }

    public function restoring(SettingsUserProfile $profile): void
    {
        //
    }

    public function restored(SettingsUserProfile $profile): void
    {
        Auditable::recordModelAudit($profile, 'RESTORE', null, $profile->getAttributes());
    }

    public function forceDeleting(SettingsUserProfile $profile): void
    {
        //
    }

    public function forceDeleted(SettingsUserProfile $profile): void
    {
        Auditable::recordModelAudit($profile, 'FORCE_DELETE', $profile->getOriginal(), null);
    }

    protected function sanitizeAndValidate(SettingsUserProfile $profile, ?int $ignoreId = null): void
    {
        if (mb_strlen((string) ($profile->bio ?? '')) > 250) {
            throw ValidationException::withMessages([
                'bio' => ['Biografi maksimal 250 karakter.'],
            ]);
        }

        if (is_array($profile->skills)) {
            $clean = array_values(array_unique(array_filter(array_map(
                fn ($s) => trim((string) $s),
                $profile->skills
            ))));
            if (count($clean) > 20) {
                throw ValidationException::withMessages([
                    'skills' => ['Maksimal 20 tag keahlian yang dapat disimpan.'],
                ]);
            }
            $profile->skills = $clean;
        }

        $dup = SettingsUserProfile::where('user_id', $profile->user_id)
            ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists();
        if ($dup) {
            throw ValidationException::withMessages([
                'user_id' => ['Profil akun untuk user ini sudah ada.'],
            ]);
        }
    }

    public function validateDeleteSoft(SettingsUserProfile $profile): void
    {
        //
    }
}
