<?php

namespace App\Models\Master;

use App\Models\Setting\SettingsUiTemplate;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class App extends Model
{
    protected $connection = 'pqsql-dbsdnprojectmanagement';

    protected $table = 'app';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function modules(): HasMany
    {
        return $this->hasMany(Module::class, 'app_id');
    }

    public function uiTemplate(): HasOne
    {
        return $this->hasOne(SettingsUiTemplate::class, 'app_id');
    }
}
