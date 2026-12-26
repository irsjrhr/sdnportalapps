<?php

namespace App\Models\Workspace;


use App\Models\Master\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkspaceSetting extends Model
{
    protected $connection = 'pqsql-dbsdnprojectmanagement';

    protected $table = 'workspace_settings';

    protected $fillable = [
        'setting_group',
        'setting_key',
        'setting_value',
        'updated_by',
    ];

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
