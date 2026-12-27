<?php

namespace App\Models\Cardstock;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CardstockSkuUom extends Model
{
    protected $connection = 'pqsql_db_sdnportalapps';

    protected $table = 'cardstock_sku_uoms';

    protected $fillable = [
        'sku_id',
        'uom_level',
        'uom_code',
        'uom_name',
        'conv_to_base_pcs',
        'is_active',
    ];

    protected $casts = [
        'uom_level' => 'integer',
        'conv_to_base_pcs' => 'decimal:6',
        'is_active' => 'boolean',
    ];

    public function sku(): BelongsTo
    {
        return $this->belongsTo(CardstockSkuMaster::class, 'sku_id');
    }
}
