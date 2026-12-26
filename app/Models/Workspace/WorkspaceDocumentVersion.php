<?php

namespace App\Models\Workspace;


use App\Models\Master\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkspaceDocumentVersion extends Model
{
    protected $connection = 'pqsql-dbsdnprojectmanagement';

    protected $table = 'workspace_document_versions';

    protected $fillable = [
        'document_id',
        'version',
        'changelog',
        'snapshot_json',
        'released_by',
        'released_at',
    ];

    protected $casts = [
        'snapshot_json' => 'array',
        'released_at' => 'datetime',
    ];

    public function document(): BelongsTo
    {
        return $this->belongsTo(WorkspaceDocument::class, 'document_id');
    }

    public function releaser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'released_by');
    }
}
