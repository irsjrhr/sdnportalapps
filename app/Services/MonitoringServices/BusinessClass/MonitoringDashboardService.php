<?php

declare(strict_types=1);

namespace App\Services\MonitoringServices\BusinessClass;

use App\Models\Logging\LogLogin;
use App\Models\Logging\LogModel;
use App\Models\Logging\LogService;
use App\Models\Monitoring\MonitoringDatabase;
use App\Models\Monitoring\MonitoringDatabaseServer;
use App\Models\Monitoring\MonitoringDatabaseSource;
use App\Models\Monitoring\MonitoringDatabaseSpTemplate;
use App\Models\Monitoring\MonitoringDomain;
use App\Models\Monitoring\MonitoringServer;
use App\Models\Monitoring\MonitoringTrafficEndpoint;
use App\Models\Workspace\WorkspaceProject;
use App\Services\Core\Pattern\BaseBusinessService;
use App\Services\Core\Pattern\ResponseContract;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class MonitoringDashboardService extends BaseBusinessService
{
    /**
     * Mengambil daftar domain aktif untuk context selector Dashboard Monitoring.
     */
    public function get_filters(): array
    {
        if (! Schema::connection('pqsql-dbsdnprojectmanagement')->hasTable('monitoring_domains')) {
            return ResponseContract::success_ok('Tabel monitoring_domains belum tersedia.', [
                'domains' => collect(),
            ]);
        }

        return ResponseContract::success_ok('Filter monitoring dimuat.', [
            'domains' => MonitoringDomain::where('is_active', true)
                ->orderBy('fqdn')
                ->get(),
        ]);
    }

    /**
     * Mengagregasi live KPI dan telemetry matrix dari 4 tabel Monitoring (terisolasi tanpa FK ke Workspace).
     */
    public function get_data(): array
    {
        $schema = Schema::connection('pqsql-dbsdnprojectmanagement');
        if (! $schema->hasTable('monitoring_domains')) {
            return ResponseContract::bad_request('Tabel monitoring_domains belum tersedia di database. Jalankan SQL DDL 07_monitoring terlebih dahulu.');
        }

        $domainSlug = trim((string) $this->getPayloadValue('domain_slug', 'all'));
        $isAllDomains = ($domainSlug === '' || $domainSlug === 'all');

        $domains = MonitoringDomain::withCount(['servers', 'databases', 'trafficEndpoints'])
            ->when(! $isAllDomains, fn ($q) => $q->where('slug', $domainSlug))
            ->where('is_active', true)
            ->orderBy('fqdn')
            ->get();

        $domainIds = $domains->pluck('id')->all();

        // 1. Network & Infrastructure (Servers + Traffic Endpoints)
        $hasServersTable = $schema->hasTable('monitoring_servers');
        $totalServers = $hasServersTable
            ? MonitoringServer::when(! $isAllDomains, fn ($q) => $q->whereIn('domain_id', $domainIds))->count()
            : 0;
        $onlineNodes = $hasServersTable
            ? MonitoringServer::when(! $isAllDomains, fn ($q) => $q->whereIn('domain_id', $domainIds))->where('status', 'online')->count()
            : 0;

        $hasTrafficTable = $schema->hasTable('monitoring_traffic_endpoints');
        $totalEndpoints = $hasTrafficTable
            ? MonitoringTrafficEndpoint::when(! $isAllDomains, fn ($q) => $q->whereIn('domain_id', $domainIds))->count()
            : 0;
        $totalTraffic24h = $hasTrafficTable
            ? (int) MonitoringTrafficEndpoint::when(! $isAllDomains, fn ($q) => $q->whereIn('domain_id', $domainIds))->sum('requests_24h')
            : (int) $domains->sum('requests_per_day');
        $failingEndpoints = ($hasTrafficTable && $schema->hasColumn('monitoring_traffic_endpoints', 'last_status_code'))
            ? MonitoringTrafficEndpoint::when(! $isAllDomains, fn ($q) => $q->whereIn('domain_id', $domainIds))
                ->where('last_status_code', '>=', 400)
                ->count()
            : 0;

        // 2. Production Tables & Database Capacity (Agregasi SQL murni)
        $hasDbTable = $schema->hasTable('monitoring_databases');
        $hasDbSpCols = $hasDbTable && $schema->hasColumns('monitoring_databases', ['database_name', 'total_space_mb', 'used_space_mb']);
        $dbServerCount = $schema->hasTable('monitoring_database_servers') ? MonitoringDatabaseServer::where('is_active', true)->count() : 0;
        $dbSourceCount = $schema->hasTable('monitoring_database_sources')
            ? MonitoringDatabaseSource::where('is_active', true)
                ->when(! $isAllDomains, fn ($q) => $q->whereIn('domain_id', $domainIds))
                ->count()
            : 0;
        $spTemplateCount = $schema->hasTable('monitoring_database_sp_templates') ? MonitoringDatabaseSpTemplate::where('is_active', true)->count() : 0;

        $dbTableCount = 0;
        $dbTotalSpaceMb = 0.0;
        $dbUsedSpaceMb = 0.0;
        $topDatabases = collect();

        if ($hasDbTable) {
            $dbBase = MonitoringDatabase::query()
                ->when(! $isAllDomains, fn ($q) => $q->whereIn('domain_id', $domainIds));

            $totalExpr = $hasDbSpCols
                ? 'COALESCE(SUM(CASE WHEN total_space_mb > 0 THEN total_space_mb ELSE data_size_mb + index_size_mb END), 0)'
                : 'COALESCE(SUM(data_size_mb + index_size_mb), 0)';
            $usedExpr = $hasDbSpCols
                ? 'COALESCE(SUM(CASE WHEN used_space_mb > 0 THEN used_space_mb ELSE data_size_mb + index_size_mb END), 0)'
                : 'COALESCE(SUM(data_size_mb + index_size_mb), 0)';

            $dbAgg = (clone $dbBase)->selectRaw("COUNT(*) as tbl_cnt, {$totalExpr} as total_mb, {$usedExpr} as used_mb")->first();
            $dbTableCount = (int) ($dbAgg->tbl_cnt ?? 0);
            $dbTotalSpaceMb = (float) ($dbAgg->total_mb ?? 0);
            $dbUsedSpaceMb = (float) ($dbAgg->used_mb ?? 0);

            if ($hasDbSpCols) {
                $topDatabases = (clone $dbBase)
                    ->selectRaw("COALESCE(database_name, 'Default') as label, COUNT(*) as table_count, {$totalExpr} as total_space_mb, {$usedExpr} as used_space_mb")
                    ->groupByRaw("COALESCE(database_name, 'Default')")
                    ->orderByDesc('total_space_mb')
                    ->limit(6)
                    ->get()
                    ->map(fn ($r) => [
                        'label' => (string) $r->label,
                        'table_count' => (int) $r->table_count,
                        'total_space_mb' => round((float) $r->total_space_mb, 2),
                        'used_space_mb' => round((float) $r->used_space_mb, 2),
                    ])
                    ->values();
            }
        }

        $dbSources = $schema->hasTable('monitoring_database_sources')
            ? MonitoringDatabaseSource::with($schema->hasTable('monitoring_database_servers') ? ['server:id,name,driver'] : [])
                ->where('is_active', true)
                ->when(! $isAllDomains, fn ($q) => $q->whereIn('domain_id', $domainIds))
                ->orderByDesc('last_synced_at')
                ->limit(6)
                ->get()
            : collect();

        // 3. System & Audit Logs Pulse (24 Jam Terakhir)
        $since24h = now()->subDay();
        $serviceExec24h = $schema->hasTable('log_services') ? LogService::where('created_at', '>=', $since24h)->count() : 0;
        $serviceErrors24h = $schema->hasTable('log_services') ? LogService::where('created_at', '>=', $since24h)->where('status', '!=', 'success')->count() : 0;
        $modelAudits24h = $schema->hasTable('log_models') ? LogModel::where('created_at', '>=', $since24h)->count() : 0;
        $logins24h = $schema->hasTable('log_logins') ? LogLogin::where('created_at', '>=', $since24h)->count() : 0;
        $loginFailed24h = $schema->hasTable('log_logins') ? LogLogin::where('created_at', '>=', $since24h)->where('status', '!=', 'success')->count() : 0;

        $recentServiceLogs = $schema->hasTable('log_services')
            ? LogService::orderByDesc('id')->limit(5)->get(['id', 'service_name', 'method_active', 'status', 'execution_time_seconds', 'created_at'])
            : collect();
        $recentLoginLogs = $schema->hasTable('log_logins')
            ? LogLogin::orderByDesc('id')->limit(5)->get(['id', 'login_identifier', 'status', 'ip_address', 'logged_at', 'created_at'])
            : collect();

        $validSslCount = $domains->where('ssl_status', 'valid')->count();
        $avgLatencyMs = $domains->count() > 0 ? (int) round((float) $domains->avg('latency_ms')) : 0;

        return ResponseContract::success_ok('Data Dashboard Monitoring dimuat.', [
            'domains' => $domains,
            'dbSources' => $dbSources,
            'recentServiceLogs' => $recentServiceLogs,
            'recentLoginLogs' => $recentLoginLogs,
            'metrics' => [
                'activeDomains' => $domains->count(),
                'onlineDomains' => $domains->where('node_status', 'online')->count(),
                'totalTraffic24h' => $totalTraffic24h > 0 ? $totalTraffic24h : (int) $domains->sum('requests_per_day'),
                'validSslCount' => $validSslCount,
                'totalServers' => $totalServers,
                'onlineNodes' => $onlineNodes,
                'totalEndpoints' => $totalEndpoints,
                'failingEndpoints' => $failingEndpoints,
                'dbServerCount' => $dbServerCount,
                'dbSourceCount' => $dbSourceCount,
                'spTemplateCount' => $spTemplateCount,
                'monitoredTables' => $dbTableCount,
                'dbTotalSpaceGb' => round($dbTotalSpaceMb / 1024, 2),
                'dbUsedSpaceMb' => round($dbUsedSpaceMb, 2),
                'avgLatencyMs' => $avgLatencyMs,
                'serviceExec24h' => $serviceExec24h,
                'serviceErrors24h' => $serviceErrors24h,
                'modelAudits24h' => $modelAudits24h,
                'logins24h' => $logins24h,
                'loginFailed24h' => $loginFailed24h,
            ],
            'charts' => [
                'topDatabases' => $topDatabases,
                'domainHealth' => [
                    ['label' => 'Online', 'total' => $domains->where('node_status', 'online')->count()],
                    ['label' => 'Degraded', 'total' => $domains->where('node_status', 'degraded')->count()],
                    ['label' => 'Offline', 'total' => $domains->where('node_status', 'offline')->count()],
                ],
                'logsPulse' => [
                    ['label' => 'Service OK', 'total' => max(0, $serviceExec24h - $serviceErrors24h)],
                    ['label' => 'Service Error', 'total' => $serviceErrors24h],
                    ['label' => 'Model Audit', 'total' => $modelAudits24h],
                    ['label' => 'Login Event', 'total' => $logins24h],
                ],
            ],
        ]);
    }

    /**
     * Dump / sinkronisasi snapshot domain dari workspace_projects ke monitoring_domains tanpa relasi FK.
     */
    public function sync_from_workspace(): array
    {
        if (! Schema::connection('pqsql-dbsdnprojectmanagement')->hasTable('monitoring_domains')) {
            return ResponseContract::bad_request('Tabel monitoring_domains belum tersedia di database.');
        }

        if (! Schema::connection('pqsql-dbsdnprojectmanagement')->hasTable('workspace_projects')) {
            return ResponseContract::bad_request('Tabel sumber workspace_projects tidak ditemukan.');
        }

        $projects = WorkspaceProject::whereNotNull('domain')
            ->where('domain', '!=', '')
            ->get(['code', 'title', 'domain', 'category']);

        $created = 0;
        $updated = 0;
        $now = now();

        foreach ($projects as $proj) {
            $rawDomain = trim((string) $proj->domain);
            $fqdn = strtolower((string) preg_replace('#^https?://#i', '', $rawDomain));
            $fqdn = rtrim(explode('/', $fqdn)[0], '.');
            if ($fqdn === '') {
                continue;
            }

            $slug = Str::slug($fqdn);
            $existing = MonitoringDomain::where('fqdn', $fqdn)
                ->orWhere('slug', $slug)
                ->first();

            if ($existing) {
                $existing->update([
                    'source_project_code' => $proj->code,
                    'source_project_title' => $proj->title,
                    'app_label' => $existing->app_label ?: ($proj->category ?: $proj->title),
                    'synced_at' => $now,
                    'is_active' => true,
                ]);
                $updated++;
            } else {
                MonitoringDomain::create([
                    'source_project_code' => $proj->code,
                    'source_project_title' => $proj->title,
                    'slug' => $slug,
                    'fqdn' => $fqdn,
                    'app_label' => $proj->category ?: $proj->title,
                    'environment' => 'Production',
                    'gateway_type' => 'Nginx Ingress',
                    'waf_enabled' => true,
                    'tls_version' => 'TLS 1.3',
                    'ssl_issuer' => 'SDN Internal CA',
                    'ssl_expires_at' => $now->copy()->addDays(90)->toDateString(),
                    'ssl_status' => 'valid',
                    'latency_ms' => 24,
                    'requests_per_day' => 0,
                    'node_status' => 'online',
                    'last_ping_at' => $now,
                    'synced_at' => $now,
                    'is_active' => true,
                ]);
                $created++;
            }
        }

        return ResponseContract::success_ok(
            "Sinkronisasi selesai: {$created} domain baru ditambahkan, {$updated} domain diperbarui dari Workspace.",
            ['created' => $created, 'updated' => $updated]
        );
    }
}
