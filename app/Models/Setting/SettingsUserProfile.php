<?php

namespace App\Models\Setting;

use App\Models\Master\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SettingsUserProfile extends Model
{
    protected $connection = 'pqsql-dbsdnprojectmanagement';

    protected $table = 'settings_user_profiles';

    protected $fillable = [
        'user_id',
        'avatar_path',
        'bio',
        'skills',
        'language',
        'timezone',
        'date_format',
        'theme_mode',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'skills' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
