<?php

namespace App\Models\Cardstock;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CardstockSkuMaster extends Model
{
    protected $connection = 'pqsql_db_sdnportalapps';

    protected $table = 'cardstock_sku_master';

    protected $fillable = [
        'sku_code',
        'sku_name',
        'variant_label',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function barcodes(): HasMany
    {
        return $this->hasMany(CardstockSkuBarcode::class, 'sku_id');
    }

    public function uoms(): HasMany
    {
        return $this->hasMany(CardstockSkuUom::class, 'sku_id')->orderBy('uom_level');
    }

    public function openingBalances(): HasMany
    {
        return $this->hasMany(CardstockOpeningBalance::class, 'sku_id');
    }

    public function countingDetails(): HasMany
    {
        return $this->hasMany(CardstockCountingDetail::class, 'sku_id');
    }
}
