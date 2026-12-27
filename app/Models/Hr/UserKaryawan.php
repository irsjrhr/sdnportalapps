<?php

namespace App\Models\Hr;

use App\Models\Rbac\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserKaryawan extends Model
{
    protected $connection = 'pqsql_db_sdnportalapps';

    protected $table = 'users_karyawan';

    protected $fillable = [
        'id_user',
        'nik',
    ];

    protected $casts = [
        'id_user' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class, 'nik', 'nik');
    }
}
