<?php

namespace App\Models\Hr;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BranchRegion extends Model
{
    protected $connection = 'db_core';

    protected $table = 'mst_branch_region';

    protected $primaryKey = 'territory_code';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'territory_code',
        'region',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function karyawans(): HasMany
    {
        return $this->hasMany(Karyawan::class, 'kode_region', 'territory_code');
    }
}
