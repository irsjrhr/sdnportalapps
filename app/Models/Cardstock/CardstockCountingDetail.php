<?php

namespace App\Models\Cardstock;

use App\Models\Rbac\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CardstockCountingDetail extends Model
{
    protected $connection = 'pqsql_db_sdnportalapps';

    protected $table = 'cardstock_counting_details';

    protected $dateFormat = 'Y-m-d H:i:sP';

    protected $fillable = [
        'header_id',
        'sku_id',
        'barcode_scanned',
        'input_method',
        'uom_id',
        'uom_level',
        'uom_code_snapshot',
        'uom_name_snapshot',
        'qty_masuk',
        'qty_keluar',
        'conv_to_base_pcs_snapshot',
        'qty_base_pcs',
        'version',
        'is_voided',
        'void_reason',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'uom_level' => 'integer',
        'qty_masuk' => 'decimal:4',
        'qty_keluar' => 'decimal:4',
        'conv_to_base_pcs_snapshot' => 'decimal:6',
        'qty_base_pcs' => 'decimal:6',
        'version' => 'integer',
        'is_voided' => 'boolean',
    ];

    public function header(): BelongsTo
    {
        return $this->belongsTo(CardstockCountingHeader::class, 'header_id');
    }

    public function sku(): BelongsTo
    {
        return $this->belongsTo(CardstockSkuMaster::class, 'sku_id');
    }

    public function uom(): BelongsTo
    {
        return $this->belongsTo(CardstockSkuUom::class, 'uom_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
