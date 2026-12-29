<?php

namespace App\Models\Hr;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Karyawan extends Model
{
    protected $connection = 'db_core';

    protected $table = 'karyawan';

    protected $primaryKey = 'nik';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'nik',
        'no_bpjs',
        'no_ktp',
        'nama_karyawan',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'no_hp',
        'jenis_kelamin',
        'kode_status_kawin',
        'pendidikan_terakhir',
        'kode_cabang',
        'kode_dept',
        'kode_jabatan',
        'kode_region',
        'tanggal_masuk',
        'status_karyawan',
        'foto',
        'kode_jadwal',
        'pin',
        'tanggal_nonaktif',
        'tanggal_off_gaji',
        'lock_location',
        'lock_jam_kerja',
        'status_aktif_karyawan',
        'password',
        'nik_atasan',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date:Y-m-d',
        'tanggal_masuk' => 'date:Y-m-d',
        'tanggal_nonaktif' => 'date:Y-m-d',
        'tanggal_off_gaji' => 'date:Y-m-d',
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

    public function atasan(): BelongsTo
    {
        return $this->belongsTo(self::class, 'nik_atasan', 'nik');
    }

    public function statusKaryawanRel(): BelongsTo
    {
        return $this->belongsTo(StatusKaryawan::class, 'status_karyawan', 'kode_status_karyawan');
    }

    public function branchRegion(): BelongsTo
    {
        return $this->belongsTo(BranchRegion::class, 'kode_region', 'territory_code');
    }

    public function statusKawinRel(): BelongsTo
    {
        return $this->belongsTo(StatusKawin::class, 'kode_status_kawin', 'kode_status_kawin');
    }
}
