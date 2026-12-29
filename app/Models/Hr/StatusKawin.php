<?php

namespace App\Models\Hr;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StatusKawin extends Model
{
    protected $connection = 'db_core';

    protected $table = 'status_kawin';

    protected $primaryKey = 'kode_status_kawin';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'kode_status_kawin',
        'status_kawin',
    ];

    public function karyawans(): HasMany
    {
        return $this->hasMany(Karyawan::class, 'kode_status_kawin', 'kode_status_kawin');
    }
}
