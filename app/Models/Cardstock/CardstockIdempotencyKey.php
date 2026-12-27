<?php

namespace App\Models\Cardstock;

use App\Models\Rbac\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CardstockIdempotencyKey extends Model
{
    public $timestamps = false;

    protected $connection = 'pqsql_db_sdnportalapps';

    protected $table = 'cardstock_idempotency_keys';

    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'key',
        'user_id',
        'endpoint',
        'request_hash',
        'response_status',
        'response_body',
        'created_at',
        'expires_at',
    ];

    protected $casts = [
        'response_status' => 'integer',
        'response_body' => 'array',
        'created_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
