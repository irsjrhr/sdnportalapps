<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Departemen extends Model
{
    protected $connection = 'pqsql-dbsdnprojectmanagement';

    protected $table = 'departemen';

    protected $primaryKey = 'kode_dept';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'kode_dept',
        'nama_dept',
    ];

    public function karyawans(): HasMany
    {
        return $this->hasMany(Karyawan::class, 'kode_dept', 'kode_dept');
    }
}
