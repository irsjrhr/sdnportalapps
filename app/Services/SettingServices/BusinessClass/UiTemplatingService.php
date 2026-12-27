<?php

declare(strict_types=1);

namespace App\Services\SettingServices\BusinessClass;

use App\Models\Master\App;
use App\Models\Setting\SettingsUiTemplate;
use App\Services\Core\Pattern\BaseBusinessService;
use App\Services\Core\Pattern\ResponseContract;
use Illuminate\Support\Facades\Schema;

class UiTemplatingService extends BaseBusinessService
{
    /**
     * Mengambil daftar app aktif beserta konfigurasi warna Secondary Sidebar (Global Default & per App).
     */
    public function get_templates(): array
    {
        $selectedAppId = $this->getPayloadValue('app_id');
        $selectedAppId = ($selectedAppId === null || $selectedAppId === '' || $selectedAppId === 'global')
            ? null
            : (int) $selectedAppId;

        $defaults = $this->defaultAttributes();

        try {
            $apps = App::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'slug', 'description']);

            $tableReady = Schema::connection('pqsql_db_sdnportalapps')->hasTable('settings_ui_templates');
            $templates = $tableReady
                ? SettingsUiTemplate::with('app:id,name,slug')->get()->keyBy(fn ($t) => $t->app_id === null ? 'global' : (string) $t->app_id)
                : collect();
        } catch (\Throwable $e) {
            return ResponseContract::success_ok('Tabel settings_ui_templates belum dimigrasi; menggunakan nilai default.', [
                'table_ready' => false,
                'apps' => collect(),
                'templates' => collect(),
                'selected_app_id' => $selectedAppId,
                'active_template' => $defaults,
                'is_override' => false,
                'defaults' => $defaults,
            ]);
        }

        $globalRecord = $templates->get('global');
        $selectedKey = $selectedAppId === null ? 'global' : (string) $selectedAppId;
        $selectedRecord = $templates->get($selectedKey);
        $isOverride = $selectedAppId !== null && $selectedRecord !== null;

        $activeTemplate = array_merge(
            $defaults,
            $globalRecord ? $this->extractUiAttributes($globalRecord) : [],
            $selectedRecord ? $this->extractUiAttributes($selectedRecord) : []
        );

        if ($selectedAppId !== null && ! $isOverride) {
            $appObj = $apps->firstWhere('id', $selectedAppId);
            $activeTemplate['template_name'] = $appObj ? "{$appObj->name} (Mengikuti Global)" : 'Mengikuti Global';
        }

        return ResponseContract::success_ok('Data UI View Templating dimuat.', [
            'table_ready' => $tableReady,
            'apps' => $apps,
            'templates' => $templates,
            'selected_app_id' => $selectedAppId,
            'active_template' => $activeTemplate,
            'is_override' => $isOverride,
            'defaults' => $defaults,
        ]);
    }

    /**
     * Me-resolve warna Secondary Sidebar aktif berdasarkan app.slug ($currentModule),
     * dengan fallback otomatis ke Global Default (app_id IS NULL) jika belum ada override.
     */
    public function get_resolved_template_by_app(): array
    {
        $appSlug = strtolower(trim((string) $this->getPayloadValue('app_slug', '')));
        $defaults = $this->defaultAttributes();

        try {
            if (! Schema::connection('pqsql_db_sdnportalapps')->hasTable('settings_ui_templates')) {
                return ResponseContract::success_ok('Default template.', $defaults);
            }

            $globalRecord = SettingsUiTemplate::query()
                ->whereNull('app_id')
                ->where('is_active', true)
                ->first();

            $appRecord = null;
            if ($appSlug !== '') {
                $appId = App::query()->where('slug', $appSlug)->value('id');
                if ($appId) {
                    $appRecord = SettingsUiTemplate::query()
                        ->where('app_id', $appId)
                        ->where('is_active', true)
                        ->first();
                }
            }

            $resolved = array_merge(
                $defaults,
                $globalRecord ? $this->extractUiAttributes($globalRecord) : [],
                $appRecord ? $this->extractUiAttributes($appRecord) : []
            );

            return ResponseContract::success_ok('Resolved template.', $resolved);
        } catch (\Throwable $e) {
            return ResponseContract::success_ok('Fallback default template.', $defaults);
        }
    }

    /**
     * Menyimpan atau memperbarui warna Secondary Sidebar untuk Global Default atau App tertentu.
     */
    public function save_template(): array
    {
        $rawAppId = $this->getPayloadValue('app_id');
        $appId = ($rawAppId === null || $rawAppId === '' || $rawAppId === 'global')
            ? null
            : (int) $rawAppId;

        $templateName = trim((string) $this->getPayloadValue('template_name', ''));
        if ($templateName === '') {
            if ($appId === null) {
                $templateName = 'Global Default';
            } else {
                $appName = App::query()->where('id', $appId)->value('name') ?? 'App';
                $templateName = "{$appName} Sidebar";
            }
        }

        $attributes = [
            'template_name' => $templateName,
            'secondary_sidebar_bg' => (string) $this->getPayloadValue('secondary_sidebar_bg', '#ffffff'),
            'is_active' => true,
        ];

        if (Schema::connection('pqsql_db_sdnportalapps')->hasColumn('settings_ui_templates', 'secondary_sidebar_font')) {
            $font = trim((string) $this->getPayloadValue('secondary_sidebar_font', 'Plus Jakarta Sans'));
            $attributes['secondary_sidebar_font'] = $font !== '' ? $font : 'Plus Jakarta Sans';
        }
        if (Schema::connection('pqsql_db_sdnportalapps')->hasColumn('settings_ui_templates', 'secondary_sidebar_font_color')) {
            $fontColor = trim((string) $this->getPayloadValue('secondary_sidebar_font_color', 'auto'));
            $attributes['secondary_sidebar_font_color'] = $fontColor !== '' ? $fontColor : 'auto';
        }

        $existing = $appId === null
            ? SettingsUiTemplate::query()->whereNull('app_id')->first()
            : SettingsUiTemplate::query()->where('app_id', $appId)->first();

        if ($existing) {
            $existing->update($attributes);
            $record = $existing->fresh('app:id,name,slug');
        } else {
            $record = SettingsUiTemplate::create(array_merge(['app_id' => $appId], $attributes));
            $record->load('app:id,name,slug');
        }

        return ResponseContract::success_ok('Warna Secondary Sidebar berhasil disimpan.', [
            'template' => $record,
        ]);
    }

    /**
     * Mereset warna Secondary Sidebar untuk Global Default atau menghapus override App.
     */
    public function reset_template(): array
    {
        $rawAppId = $this->getPayloadValue('app_id');
        $appId = ($rawAppId === null || $rawAppId === '' || $rawAppId === 'global')
            ? null
            : (int) $rawAppId;

        if ($appId !== null) {
            $override = SettingsUiTemplate::query()->where('app_id', $appId)->first();
            if ($override) {
                $override->delete();
            }

            return ResponseContract::success_ok('Override App dihapus; sidebar kembali mengikuti Global Default.');
        }

        $defaults = $this->defaultAttributes();
        $global = SettingsUiTemplate::query()->whereNull('app_id')->first();
        if ($global) {
            $global->update($defaults);
        } else {
            SettingsUiTemplate::create(array_merge(['app_id' => null], $defaults));
        }

        return ResponseContract::success_ok('Warna Secondary Sidebar Global Default berhasil direset.');
    }

    private function extractUiAttributes(SettingsUiTemplate $record): array
    {
        return [
            'template_name' => $record->template_name,
            'secondary_sidebar_bg' => $record->secondary_sidebar_bg,
            'secondary_sidebar_font' => $record->secondary_sidebar_font ?? 'Plus Jakarta Sans',
            'secondary_sidebar_font_color' => $record->secondary_sidebar_font_color ?? 'auto',
        ];
    }

    private function defaultAttributes(): array
    {
        return [
            'template_name' => 'Global Default',
            'secondary_sidebar_bg' => '#ffffff',
            'secondary_sidebar_font' => 'Plus Jakarta Sans',
            'secondary_sidebar_font_color' => 'auto',
        ];
    }
}
