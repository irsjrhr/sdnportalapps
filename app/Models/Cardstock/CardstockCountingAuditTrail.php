<?php

namespace App\Models\Cardstock;

use App\Models\Rbac\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CardstockCountingAuditTrail extends Model
{
    public $timestamps = false;

    protected $connection = 'pqsql_db_sdnportalapps';

    protected $table = 'cardstock_counting_audit_trails';

    protected $dateFormat = 'Y-m-d H:i:sP';

    protected $fillable = [
        'header_id',
        'detail_id',
        'action',
        'field_name',
        'old_value',
        'new_value',
        'reason',
        'changed_by',
        'changed_at',
    ];

    protected $casts = [
        'changed_at' => 'datetime',
    ];

    public function header(): BelongsTo
    {
        return $this->belongsTo(CardstockCountingHeader::class, 'header_id');
    }

    public function detail(): BelongsTo
    {
        return $this->belongsTo(CardstockCountingDetail::class, 'detail_id');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
