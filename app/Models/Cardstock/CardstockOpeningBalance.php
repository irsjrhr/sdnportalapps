<?php

namespace App\Models\Cardstock;

use App\Models\Hr\Cabang;
use App\Models\Rbac\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CardstockOpeningBalance extends Model
{
    protected $connection = 'pqsql_db_sdnportalapps';

    protected $table = 'cardstock_opening_balances';

    protected $fillable = [
        'kode_cabang',
        'period_month',
        'sku_id',
        'lokasi_stok',
        'uom_id',
        'uom_level',
        'uom_code_snapshot',
        'opening_qty',
        'conv_to_base_pcs_snapshot',
        'opening_base_pcs',
        'source_type',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'period_month' => 'date',
        'uom_level' => 'integer',
        'opening_qty' => 'decimal:4',
        'conv_to_base_pcs_snapshot' => 'decimal:6',
        'opening_base_pcs' => 'decimal:6',
    ];

    public function cabang(): BelongsTo
    {
        return $this->belongsTo(Cabang::class, 'kode_cabang', 'kode_cabang');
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
