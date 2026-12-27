<?php

namespace App\Models\Cardstock;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CardstockKategoriKegiatanRule extends Model
{
    protected $connection = 'pqsql_db_sdnportalapps';

    protected $table = 'cardstock_kategori_kegiatan_rules';

    protected $fillable = [
        'kategori_kegiatan_id',
        'tipe_transaksi',
        'lokasi_stok',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function kategoriKegiatan(): BelongsTo
    {
        return $this->belongsTo(CardstockKategoriKegiatan::class, 'kategori_kegiatan_id');
    }
}
