<?php

namespace App\Models\Setting;

use App\Models\Master\App;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SettingsUiTemplate extends Model
{
    protected $connection = 'pqsql-dbsdnprojectmanagement';

    protected $table = 'settings_ui_templates';

    protected $fillable = [
        'app_id',
        'template_name',
        'secondary_sidebar_bg',
        'is_active',
    ];

    protected $casts = [
        'app_id' => 'integer',
        'is_active' => 'boolean',
    ];

    public function app(): BelongsTo
    {
        return $this->belongsTo(App::class, 'app_id');
    }
}
