<?php

declare(strict_types=1);

namespace App\Services\MonitoringServices\BusinessClass;

use App\Models\Monitoring\MonitoringDomain;
use App\Models\Monitoring\MonitoringServer;
use App\Models\Monitoring\MonitoringTrafficEndpoint;
use App\Services\Core\Pattern\BaseBusinessService;
use App\Services\Core\Pattern\ResponseContract;
use Illuminate\Support\Facades\Schema;

class MonitoringNetworkDashboardService extends BaseBusinessService
{
    public function get_filters(): array
    {
        $domains = Schema::connection('pqsql-dbsdnprojectmanagement')->hasTable('monitoring_domains')
            ? MonitoringDomain::where('is_active', true)->orderBy('fqdn')->get(['id', 'slug', 'fqdn', 'app_label'])
            : collect();

        return ResponseContract::success_ok('Filter Network Dashboard dimuat.', [
            'domains' => $domains,
        ]);
    }

    public function get_data(): array
    {
        $schema = Schema::connection('pqsql-dbsdnprojectmanagement');
        if (! $schema->hasTable('monitoring_domains')) {
            return ResponseContract::bad_request('Tabel monitoring_domains belum tersedia di database. Jalankan SQL DDL 07_monitoring terlebih dahulu.');
        }

        $domainSlug = trim((string) $this->getPayloadValue('domain_slug', 'all'));
        $isAll = ($domainSlug === '' || $domainSlug === 'all');

        $domains = MonitoringDomain::query()
            ->when(! $isAll, fn ($q) => $q->where('slug', $domainSlug))
            ->where('is_active', true)
            ->orderBy('fqdn')
            ->get();

        $domainIds = $domains->pluck('id')->all();

        $servers = $schema->hasTable('monitoring_servers')
            ? MonitoringServer::with('domain:id,fqdn')
                ->when(! $isAll, fn ($q) => $q->whereIn('domain_id', $domainIds))
                ->orderByDesc('cpu_usage_pct')
                ->get()
            : collect();

        $endpoints = $schema->hasTable('monitoring_traffic_endpoints')
            ? MonitoringTrafficEndpoint::with('domain:id,fqdn')
                ->when(! $isAll, fn ($q) => $q->whereIn('domain_id', $domainIds))
                ->orderByDesc('requests_24h')
                ->get()
            : collect();

        $hasWhoisExp = $schema->hasColumn('monitoring_domains', 'whois_expires_at');
        $nearestDomainDays = $hasWhoisExp
            ? ($domains->filter(fn (MonitoringDomain $d) => $d->whois_expires_at !== null)
                ->map(fn (MonitoringDomain $d) => max(0, (int) now()->diffInDays($d->whois_expires_at, false)))
                ->min() ?? 0)
            : 0;

        $failingEndpoints = $schema->hasColumn('monitoring_traffic_endpoints', 'last_status_code')
            ? $endpoints->filter(fn ($ep) => (int) ($ep->last_status_code ?? 0) >= 400)->count()
            : 0;

        return ResponseContract::success_ok('Data Network Dashboard dimuat.', [
            'domains' => $domains->take(8)->values(),
            'servers' => $servers->take(6)->values(),
            'endpoints' => $endpoints->take(6)->values(),
            'metrics' => [
                'activeDomains' => $domains->count(),
                'onlineDomains' => $domains->where('node_status', 'online')->count(),
                'validSslCount' => $domains->where('ssl_status', 'valid')->count(),
                'expiringSslCount' => $domains->where('ssl_status', 'expiring')->count(),
                'wafEnabledCount' => $domains->where('waf_enabled', true)->count(),
                'avgLatencyMs' => $domains->count() > 0 ? (int) round((float) $domains->avg('latency_ms')) : 0,
                'nearestDomainDays' => $nearestDomainDays,
                'totalServers' => $servers->count(),
                'onlineNodes' => $servers->where('status', 'online')->count(),
                'totalVcpu' => (int) $servers->sum('vcpu'),
                'totalRamGb' => (int) $servers->sum('ram_gb'),
                'avgCpuPct' => $servers->count() > 0 ? round((float) $servers->avg('cpu_usage_pct'), 1) : 0.0,
                'totalEndpoints' => $endpoints->count(),
                'failingEndpoints' => $failingEndpoints,
                'totalTraffic24h' => (int) $endpoints->sum('requests_24h'),
                'bandwidthGb24h' => round((float) $endpoints->sum('bandwidth_gb_24h'), 2),
            ],
            'charts' => [
                'domainLatency' => $domains->sortByDesc('latency_ms')->take(8)->values()->map(fn ($d) => [
                    'label' => $d->fqdn,
                    'latency_ms' => (int) $d->latency_ms,
                    'node_status' => (string) $d->node_status,
                ]),
                'serverUtilization' => $servers->take(8)->values()->map(fn ($s) => [
                    'label' => $s->node_name,
                    'cpu' => round((float) $s->cpu_usage_pct, 1),
                    'ram' => round((float) $s->ram_usage_pct, 1),
                ]),
                'topEndpoints' => $endpoints->take(8)->values()->map(fn ($ep) => [
                    'label' => strtoupper((string) $ep->method) . ' ' . $ep->endpoint_path,
                    'requests_24h' => (int) $ep->requests_24h,
                ]),
            ],
        ]);
    }
}
