<?php

namespace App\Models\Cardstock;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CardstockSkuBarcode extends Model
{
    protected $connection = 'pqsql_db_sdnportalapps';

    protected $table = 'cardstock_sku_barcodes';

    protected $fillable = [
        'barcode',
        'sku_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function sku(): BelongsTo
    {
        return $this->belongsTo(CardstockSkuMaster::class, 'sku_id');
    }
}
