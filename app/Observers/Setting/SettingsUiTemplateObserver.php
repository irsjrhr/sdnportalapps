<?php

declare(strict_types=1);

namespace App\Observers\Setting;

use App\Models\Setting\SettingsUiTemplate;
use App\Traits\Auditable;
use Illuminate\Validation\ValidationException;

class SettingsUiTemplateObserver
{
    public function creating(SettingsUiTemplate $template): void
    {
        $this->validateBusinessRules($template);
    }

    public function created(SettingsUiTemplate $template): void
    {
        Auditable::recordModelAudit($template, 'CREATE', null, $template->getAttributes());
    }

    public function updating(SettingsUiTemplate $template): void
    {
        $this->validateBusinessRules($template, $template->id);
    }

    public function updated(SettingsUiTemplate $template): void
    {
        $changes = $template->getChanges();
        $old = array_intersect_key($template->getOriginal(), $changes);
        Auditable::recordModelAudit($template, 'UPDATE', $old, $changes);
    }

    public function deleting(SettingsUiTemplate $template): void
    {
        $this->validateDeleteSoft($template);
    }

    public function deleted(SettingsUiTemplate $template): void
    {
        Auditable::recordModelAudit($template, 'DELETE', $template->getOriginal(), null);
    }

    public function restoring(SettingsUiTemplate $template): void
    {
        //
    }

    public function restored(SettingsUiTemplate $template): void
    {
        Auditable::recordModelAudit($template, 'RESTORE', null, $template->getAttributes());
    }

    public function forceDeleting(SettingsUiTemplate $template): void
    {
        //
    }

    public function forceDeleted(SettingsUiTemplate $template): void
    {
        Auditable::recordModelAudit($template, 'FORCE_DELETE', $template->getOriginal(), null);
    }

    /**
     * Memvalidasi aturan bisnis UI template (format hex color & keunikan per app_id).
     *
     * @throws ValidationException
     */
    protected function validateBusinessRules(SettingsUiTemplate $template, ?int $ignoreId = null): void
    {
        $val = trim((string) ($template->secondary_sidebar_bg ?? ''));
        if (! preg_match('/^#[0-9a-fA-F]{6}$/', $val)) {
            throw ValidationException::withMessages([
                'secondary_sidebar_bg' => ['Format warna secondary_sidebar_bg wajib berupa hex 6 digit (#RRGGBB).'],
            ]);
        }
        $template->secondary_sidebar_bg = strtolower($val);

        $dupQuery = SettingsUiTemplate::query();
        if ($template->app_id === null) {
            $dupQuery->whereNull('app_id');
        } else {
            $dupQuery->where('app_id', $template->app_id);
        }

        if ($ignoreId !== null) {
            $dupQuery->where('id', '!=', $ignoreId);
        }

        if ($dupQuery->exists()) {
            throw ValidationException::withMessages([
                'app_id' => ['Konfigurasi UI template untuk target app ini sudah ada.'],
            ]);
        }
    }

    /**
     * Memvalidasi bahwa konfigurasi Global Default tidak boleh dihapus permanen.
     *
     * @throws ValidationException
     */
    public function validateDeleteSoft(SettingsUiTemplate $template): void
    {
        if ($template->app_id === null) {
            throw ValidationException::withMessages([
                'app_id' => ['Template Global Default tidak dapat dihapus. Gunakan reset untuk mengembalikan nilai standar.'],
            ]);
        }
    }
}
