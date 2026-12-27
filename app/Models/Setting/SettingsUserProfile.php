<?php

namespace App\Models\Setting;

use App\Models\Master\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SettingsUserProfile extends Model
{
    protected $connection = 'pqsql_db_sdnportalapps';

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

    public static function resolveAvatarUrl(?string $avatarPath, string $displayName = 'User'): string
    {
        if (! $avatarPath) {
            return 'https://ui-avatars.com/api/?name=' . urlencode($displayName) . '&background=0d6efd&color=ffffff&size=150&bold=true';
        }

        return route('setting.account.avatar.show', ['path' => $avatarPath]);
    }
}
