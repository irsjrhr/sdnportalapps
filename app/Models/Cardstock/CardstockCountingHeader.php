<?php

namespace App\Models\Cardstock;

use App\Models\Hr\Cabang;
use App\Models\Rbac\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CardstockCountingHeader extends Model
{
    protected $connection = 'pqsql_db_sdnportalapps';

    protected $table = 'cardstock_counting_headers';

    protected $dateFormat = 'Y-m-d H:i:sP';

    protected $fillable = [
        'session_code',
        'kode_cabang',
        'picker_user_id',
        'tgl_counting',
        'kategori_kegiatan_id',
        'tipe_transaksi',
        'lokasi_stok',
        'version',
        'submitted_at',
    ];

    protected $casts = [
        'tgl_counting' => 'date',
        'version' => 'integer',
        'submitted_at' => 'datetime',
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
