<?php

namespace App\Models\Hr;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cabang extends Model
{
    protected $connection = 'pqsql_db_sdnportalapps';

    protected $table = 'cabang';

    protected $primaryKey = 'kode_cabang';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'kode_cabang',
        'nama_cabang',
        'alamat_cabang',
        'telepon_cabang',
        'lat',
        'long',
        'radius_cabang',
        'timezone',
        'is_active',
    ];

    protected $casts = [
        'radius_cabang' => 'integer',
        'is_active' => 'boolean',
    ];

    public function karyawans(): HasMany
    {
        return $this->hasMany(Karyawan::class, 'kode_cabang', 'kode_cabang');
    }

    public function karyawanCabangs(): HasMany
    {
        return $this->hasMany(KaryawanCabang::class, 'kode_cabang', 'kode_cabang');
    }
}
