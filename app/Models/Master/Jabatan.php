<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jabatan extends Model
{
    protected $connection = 'pqsql-dbsdnprojectmanagement';

    protected $table = 'jabatan';

    protected $primaryKey = 'kode_jabatan';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'kode_jabatan',
        'nama_jabatan',
    ];

    public function karyawans(): HasMany
    {
        return $this->hasMany(Karyawan::class, 'kode_jabatan', 'kode_jabatan');
    }
}
