<?php

declare(strict_types=1);

namespace App\Models\Monitoring;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MonitoringDomain extends Model
{

    protected $connection = 'pqsql-dbsdnprojectmanagement';

    protected $table = 'monitoring_domains';

    protected $fillable = [
        'source_project_code',
        'source_project_title',
        'slug',
        'fqdn',
        'app_label',
        'environment',
        'gateway_type',
        'waf_enabled',
        'tls_version',
        'ssl_issuer',
        'ssl_expires_at',
        'ssl_status',
        'latency_ms',
        'requests_per_day',
        'node_status',
        'last_ping_at',
        'synced_at',
        'is_active',
        'whois_domain',
        'whois_registry_id',
        'whois_registrar',
        'whois_registrar_url',
        'whois_iana_id',
        'whois_abuse_email',
        'whois_abuse_phone',
        'whois_created_at',
        'whois_updated_at',
        'whois_expires_at',
        'whois_status',
        'whois_nameservers',
        'whois_dnssec',
        'whois_raw',
        'whois_synced_at',
    ];

    protected $casts = [
        'waf_enabled' => 'boolean',
        'ssl_expires_at' => 'date',
        'latency_ms' => 'integer',
        'requests_per_day' => 'integer',
        'last_ping_at' => 'datetime',
        'synced_at' => 'datetime',
        'is_active' => 'boolean',
        'whois_created_at' => 'datetime',
        'whois_updated_at' => 'datetime',
        'whois_expires_at' => 'datetime',
        'whois_nameservers' => 'array',
        'whois_synced_at' => 'datetime',
    ];

    public function servers(): HasMany
    {
        return $this->hasMany(MonitoringServer::class, 'domain_id');
    }

    public function databases(): HasMany
    {
        return $this->hasMany(MonitoringDatabase::class, 'domain_id');
    }

    public function trafficEndpoints(): HasMany
    {
        return $this->hasMany(MonitoringTrafficEndpoint::class, 'domain_id');
    }
}
