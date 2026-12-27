<?php

namespace App\Models\Cardstock;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CardstockKategoriKegiatan extends Model
{
    protected $connection = 'pqsql_db_sdnportalapps';

    protected $table = 'cardstock_kategori_kegiatan';

    protected $fillable = [
        'code',
        'name',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function rules(): HasMany
    {
        return $this->hasMany(CardstockKategoriKegiatanRule::class, 'kategori_kegiatan_id');
    }

    public function countingHeaders(): HasMany
    {
        return $this->hasMany(CardstockCountingHeader::class, 'kategori_kegiatan_id');
    }
}
