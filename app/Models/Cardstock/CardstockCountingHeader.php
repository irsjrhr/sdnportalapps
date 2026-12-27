<?php

namespace App\Models\Cardstock;

use App\Models\Hr\Cabang;
use App\Models\Rbac\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CardstockCountingHeader extends Model
{
    public const STATUS_DRAFT = 'DRAFT';
    public const STATUS_DRAFT_LOCKED = 'DRAFT_LOCKED';
    public const STATUS_SUBMITTED = 'SUBMITTED';
    public const STATUS_VALIDATED = 'VALIDATED';
    public const STATUS_REJECTED = 'REJECTED';
    public const STATUS_CANCELLED = 'CANCELLED';
    public const STATUS_EXPIRED = 'EXPIRED';

    protected $connection = 'pqsql_db_sdnportalapps';

    protected $table = 'cardstock_counting_headers';

    protected $fillable = [
        'session_code',
        'kode_cabang',
        'picker_user_id',
        'draft_started_at',
        'draft_date_local',
        'tgl_counting',
        'kategori_kegiatan_id',
        'tipe_transaksi',
        'lokasi_stok',
        'status',
        'version',
        'submitted_at',
        'force_submitted_by',
        'validated_by',
        'validated_at',
        'rejected_by',
        'rejected_at',
        'cancelled_by',
        'cancelled_at',
        'decision_reason',
        'reminded_at',
        'reminded_by',
    ];

    protected $casts = [
        'draft_started_at' => 'datetime',
        'draft_date_local' => 'date',
        'tgl_counting' => 'date',
        'version' => 'integer',
        'submitted_at' => 'datetime',
        'validated_at' => 'datetime',
        'rejected_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'reminded_at' => 'datetime',
    ];

    public function cabang(): BelongsTo
    {
        return $this->belongsTo(Cabang::class, 'kode_cabang', 'kode_cabang');
    }

    public function picker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'picker_user_id');
    }

    public function kategoriKegiatan(): BelongsTo
    {
        return $this->belongsTo(CardstockKategoriKegiatan::class, 'kategori_kegiatan_id');
    }

    public function validator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function forceSubmitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'force_submitted_by');
    }

    public function rejecter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    public function canceller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function reminderBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reminded_by');
    }

    public function details(): HasMany
    {
        return $this->hasMany(CardstockCountingDetail::class, 'header_id');
    }

    public function activeDetails(): HasMany
    {
        return $this->hasMany(CardstockCountingDetail::class, 'header_id')->where('is_voided', false);
    }

    public function auditTrails(): HasMany
    {
        return $this->hasMany(CardstockCountingAuditTrail::class, 'header_id');
    }
}
