<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Karyawan extends Model
{
    protected $connection = 'pqsql-dbsdnprojectmanagement';

    protected $table = 'karyawan';

    protected $primaryKey = 'nik';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'nik',
        'no_ktp',
        'nama_karyawan',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'no_hp',
        'jenis_kelamin',
        'kode_cabang',
        'kode_dept',
        'kode_jabatan',
        'tanggal_masuk',
        'status_karyawan',
        'foto',
        'status_aktif_karyawan',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date:Y-m-d',
        'tanggal_masuk' => 'date:Y-m-d',
    ];

    public function cabang(): BelongsTo
    {
        return $this->belongsTo(Cabang::class, 'kode_cabang', 'kode_cabang');
    }

    public function departemen(): BelongsTo
    {
        return $this->belongsTo(Departemen::class, 'kode_dept', 'kode_dept');
    }

    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class, 'kode_jabatan', 'kode_jabatan');
    }

    public function userKaryawan(): HasOne
    {
        return $this->hasOne(UserKaryawan::class, 'nik', 'nik');
    }

    public function karyawanCabangs(): HasMany
    {
        return $this->hasMany(KaryawanCabang::class, 'nik', 'nik');
    }

    public function cabangs(): BelongsToMany
    {
        return $this->belongsToMany(Cabang::class, 'karyawan_cabang', 'nik', 'kode_cabang', 'nik', 'kode_cabang')
            ->withTimestamps();
    }
}
