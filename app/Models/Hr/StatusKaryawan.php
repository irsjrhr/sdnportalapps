<?php

namespace App\Models\Hr;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StatusKaryawan extends Model
{
    protected $connection = 'db_core';

    protected $table = 'mst_status_karyawan';

    protected $primaryKey = 'id_mst_status_karyawan';

    protected $fillable = [
        'kode_status_karyawan',
        'status_karyawan',
    ];

    public function karyawans(): HasMany
    {
        return $this->hasMany(Karyawan::class, 'status_karyawan', 'kode_status_karyawan');
    }
}
