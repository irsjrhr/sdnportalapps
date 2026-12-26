@if (!empty($dbError))
    <div class="alert alert-danger rounded-4 border-0 shadow-sm fs-7 mb-3">{{ $dbError }}</div>
@endif

{{-- ROW 1: CROSS-MODULE KPI CARDS --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="fs-8 fw-bold text-uppercase text-muted">Network &amp; Domains</span>
                <a href="{{ route('monitoring.domains') }}" class="fs-9 text-decoration-none fw-semibold">Detail &rarr;</a>
            </div>
            <h3 class="h4 fw-extrabold text-dark mb-1">
                {{ (int) ($metrics['onlineDomains'] ?? 0) }}/{{ (int) ($metrics['activeDomains'] ?? 0) }}
                <small class="fs-7 text-muted fw-normal">Online</small>
            </h3>
            <span class="fs-9 text-muted">
                SSL Valid: <strong class="text-success">{{ (int) ($metrics['validSslCount'] ?? 0) }}</strong>
                &bull; Avg Latency: <strong>{{ (int) ($metrics['avgLatencyMs'] ?? 0) }} ms</strong>
            </span>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="fs-8 fw-bold text-uppercase text-muted">Servers &amp; API Traffic</span>
                <a href="{{ route('monitoring.traffic') }}" class="fs-9 text-decoration-none fw-semibold">Detail &rarr;</a>
            </div>
            <h3 class="h4 fw-extrabold text-primary mb-1">
                {{ number_format((int) ($metrics['totalTraffic24h'] ?? 0)) }}
                <small class="fs-7 text-muted fw-normal">req/24h</small>
            </h3>
            <span class="fs-9 text-muted">
                Nodes: <strong>{{ (int) ($metrics['onlineNodes'] ?? 0) }}/{{ (int) ($metrics['totalServers'] ?? 0) }}</strong>
                &bull; API: <strong>{{ (int) ($metrics['totalEndpoints'] ?? 0) }}</strong>
                @if ((int) ($metrics['failingEndpoints'] ?? 0) > 0)
                    (<span class="text-danger fw-bold">{{ (int) $metrics['failingEndpoints'] }} err</span>)
                @endif
            </span>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="fs-8 fw-bold text-uppercase text-muted">Production Databases</span>
                <a href="{{ route('monitoring.database.dashboard') }}" class="fs-9 text-decoration-none fw-semibold">Detail &rarr;</a>
            </div>
            <h3 class="h4 fw-extrabold text-success mb-1">
                {{ number_format((float) ($metrics['dbTotalSpaceGb'] ?? 0), 2) }}
                <small class="fs-7 text-muted fw-normal">GB</small>
            </h3>
            <span class="fs-9 text-muted">
                <strong>{{ number_format((int) ($metrics['monitoredTables'] ?? 0)) }}</strong> Tables
                &bull; <strong>{{ (int) ($metrics['dbSourceCount'] ?? 0) }}</strong> DB
                &bull; <strong>{{ (int) ($metrics['dbServerCount'] ?? 0) }}</strong> Server
            </span>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="fs-8 fw-bold text-uppercase text-muted">System &amp; Auth Logs (24h)</span>
                <a href="{{ route('monitoring.logs.services') }}" class="fs-9 text-decoration-none fw-semibold">Logs &rarr;</a>
            </div>
            <h3 class="h4 fw-extrabold text-dark mb-1">
                {{ number_format((int) ($metrics['serviceExec24h'] ?? 0)) }}
                <small class="fs-7 text-muted fw-normal">Services</small>
            </h3>
            <span class="fs-9 text-muted">
                Errors: <strong class="{{ (int) ($metrics['serviceErrors24h'] ?? 0) > 0 ? 'text-danger' : 'text-success' }}">{{ (int) ($metrics['serviceErrors24h'] ?? 0) }}</strong>
                &bull; Audits: <strong>{{ (int) ($metrics['modelAudits24h'] ?? 0) }}</strong>
                &bull; Login: <strong>{{ (int) ($metrics['logins24h'] ?? 0) }}</strong>
            </span>
        </div>
    </div>
</div>

{{-- ROW 2: CHARTS LINTAS MODUL --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <h6 class="fw-bold fs-7 text-dark mb-0"><i class="fa-solid fa-database text-success me-2"></i>Top Databases by Storage (MB)</h6>
                <a href="{{ route('monitoring.database.dashboard') }}" class="fs-9 text-decoration-none">Capacity Dashboard</a>
            </div>
            <div style="position: relative; height: 230px; width: 100%;"><canvas id="dashTopDbChart"></canvas></div>
        </div>
    </div>
    <div class="col-12 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <h6 class="fw-bold fs-7 text-dark mb-2"><i class="fa-solid fa-globe text-primary me-2"></i>Domain Node Health</h6>
            <div style="position: relative; height: 230px; width: 100%;"><canvas id="dashDomainHealthChart"></canvas></div>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <h6 class="fw-bold fs-7 text-dark mb-0"><i class="fa-solid fa-wave-square text-warning me-2"></i>System Activity Pulse (24h)</h6>
                <a href="{{ route('monitoring.logs.models') }}" class="fs-9 text-decoration-none">Audit Logs</a>
            </div>
            <div style="position: relative; height: 230px; width: 100%;"><canvas id="dashLogsPulseChart"></canvas></div>
        </div>
    </div>
</div>

{{-- ROW 3: LIVE PROJECT DOMAIN TELEMETRY --}}
<div class="card shadow-sm border-0 rounded-4 overflow-hidden bg-white mb-4">
    <div class="card-header bg-white border-bottom p-3 d-flex align-items-center justify-content-between">
        <h2 class="h6 fw-bold mb-0"><i class="fa-solid fa-network-wired text-primary me-2"></i>Live Project Domain Telemetry &amp; Health Matrix</h2>
        <span class="badge bg-success-subtle text-success border border-success-subtle fs-8">Live DB</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 fs-7">
            <thead class="table-light fs-8 text-uppercase text-muted fw-bold">
                <tr>
                    <th class="ps-4">Domain &amp; Project</th>
                    <th>Gateway / WAF</th>
                    <th class="text-center">Nodes / Tables / API</th>
                    <th class="text-center">Latency</th>
                    <th class="text-center">SSL Status</th>
                    <th class="text-center">Node Status</th>
                    <th class="pe-4 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($domains as $dom)
                    <tr>
                        <td class="ps-4 py-3">
                            <div class="fw-bold text-dark">{{ $dom->fqdn }}</div>
                            <div class="fs-8 text-muted">
                                {{ $dom->app_label ?: '-' }}
                                @if ($dom->source_project_code)
                                    &bull; <span class="text-primary font-monospace">{{ $dom->source_project_code }}</span>
                                @endif
                            </div>
                        </td>
                        <td class="fs-8">
                            <div>{{ $dom->gateway_type ?: '-' }}</div>
                            <span class="badge {{ $dom->waf_enabled ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }} fs-9">
                                WAF {{ $dom->waf_enabled ? 'ON' : 'OFF' }}
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border font-monospace">{{ (int) ($dom->servers_count ?? 0) }} node</span>
                            <span class="badge bg-light text-dark border font-monospace">{{ (int) ($dom->databases_count ?? 0) }} tbl</span>
                            <span class="badge bg-light text-dark border font-monospace">{{ (int) ($dom->traffic_endpoints_count ?? 0) }} api</span>
                        </td>
                        <td class="text-center font-monospace fw-semibold">{{ (int) $dom->latency_ms }} ms</td>
                        <td class="text-center">
                            <span class="badge {{ $dom->ssl_status === 'valid' ? 'bg-success-subtle text-success' : ($dom->ssl_status === 'expiring' ? 'bg-warning-subtle text-warning-emphasis' : 'bg-danger-subtle text-danger') }} border">
                                {{ strtoupper($dom->ssl_status) }} ({{ $dom->tls_version }})
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="badge {{ $dom->node_status === 'online' ? 'bg-success-subtle text-success' : ($dom->node_status === 'degraded' ? 'bg-warning-subtle text-warning-emphasis' : 'bg-danger-subtle text-danger') }} border">
                                {{ ucfirst($dom->node_status) }}
                            </span>
                        </td>
                        <td class="pe-4 text-end">
                            <button type="button" class="btn btn-sm btn-outline-primary btn-ping-domain rounded-2 px-2 py-1 fs-8" data-id="{{ $dom->id }}" title="Send Live Ping">
                                <i class="fa-solid fa-satellite-dish me-1"></i> Ping
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">Belum ada data domain monitoring.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ROW 4: DATABASE SYNC & SYSTEM LOGS SNAPSHOT --}}
<div class="row g-3">
    <div class="col-12 col-lg-6">
        <div class="card shadow-sm border-0 rounded-4 overflow-hidden bg-white h-100">
            <div class="card-header bg-white border-bottom p-3 d-flex align-items-center justify-content-between">
                <h2 class="h6 fw-bold mb-0"><i class="fa-solid fa-database text-success me-2"></i>Recent Database Sync Snapshot</h2>
                <a href="{{ route('monitoring.database.sources') }}" class="fs-8 text-decoration-none fw-semibold">Konfig Database &rarr;</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 fs-7">
                    <thead class="table-light fs-8 text-uppercase text-muted fw-bold">
                        <tr>
                            <th class="ps-3">Database</th>
                            <th>Server</th>
                            <th>Status</th>
                            <th class="pe-3 text-end">Last Sync</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse (($dbSources ?? collect()) as $src)
                            <tr>
                                <td class="ps-3 fw-bold font-monospace text-primary">{{ $src->database_name }}</td>
                                <td class="fs-8">{{ $src->server?->name ?? '-' }}</td>
                                <td>
                                    <span class="badge {{ $src->last_sync_status === 'synced' ? 'bg-success-subtle text-success' : ($src->last_sync_status === 'failed' ? 'bg-danger-subtle text-danger' : 'bg-secondary-subtle text-secondary') }} border fs-9">
                                        {{ strtoupper($src->last_sync_status ?? 'pending') }}
                                    </span>
                                </td>
                                <td class="pe-3 text-end fs-8 text-muted">{{ $src->last_synced_at ? $src->last_synced_at->diffForHumans() : '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada database terdaftar.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="card shadow-sm border-0 rounded-4 overflow-hidden bg-white h-100">
            <div class="card-header bg-white border-bottom p-3 d-flex align-items-center justify-content-between">
                <h2 class="h6 fw-bold mb-0"><i class="fa-solid fa-clock-rotate-left text-warning me-2"></i>Recent Service &amp; Login Activity</h2>
                <div class="d-flex gap-2 fs-8">
                    <a href="{{ route('monitoring.logs.services') }}" class="text-decoration-none fw-semibold">Services</a>
                    <span class="text-muted">&bull;</span>
                    <a href="{{ route('monitoring.logs.logins') }}" class="text-decoration-none fw-semibold">Logins</a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 fs-7">
                    <thead class="table-light fs-8 text-uppercase text-muted fw-bold">
                        <tr>
                            <th class="ps-3">Service / Event</th>
                            <th>Status</th>
                            <th class="pe-3 text-end">Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse (($recentServiceLogs ?? collect()) as $log)
                            <tr>
                                <td class="ps-3">
                                    <div class="fw-semibold text-dark fs-8">{{ class_basename((string) $log->service_name) }}::{{ $log->method_active }}</div>
                                    <div class="fs-9 text-muted font-monospace">{{ number_format((float) ($log->execution_time_seconds ?? 0) * 1000, 0) }} ms</div>
                                </td>
                                <td>
                                    <span class="badge {{ $log->status === 'success' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} border fs-9">
                                        {{ strtoupper((string) $log->status) }}
                                    </span>
                                </td>
                                <td class="pe-3 text-end fs-8 text-muted">{{ $log->created_at ? $log->created_at->diffForHumans() : '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center py-4 text-muted">Belum ada log service.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const topDatabases = @json($charts['topDatabases'] ?? []);
    const domainHealth = @json($charts['domainHealth'] ?? []);
    const logsPulse = @json($charts['logsPulse'] ?? []);

    function renderOverviewCharts() {
        if (typeof Chart === 'undefined') return;
        window.__dashCharts = window.__dashCharts || {};
        ['topDb', 'domainHealth', 'logsPulse'].forEach(k => {
            if (window.__dashCharts[k]) {
                try { window.__dashCharts[k].destroy(); } catch (e) {}
                window.__dashCharts[k] = null;
            }
        });

        const elDb = document.getElementById('dashTopDbChart');
        if (elDb) {
            Chart.getChart(elDb)?.destroy();
            window.__dashCharts.topDb = new Chart(elDb, {
                type: 'bar',
                data: {
                    labels: topDatabases.map(d => d.label),
                    datasets: [
                        { label: 'Total (MB)', data: topDatabases.map(d => Number(d.total_space_mb || 0)), backgroundColor: '#1e3a8a', borderRadius: 4 },
                        { label: 'Used (MB)', data: topDatabases.map(d => Number(d.used_space_mb || 0)), backgroundColor: '#10b981', borderRadius: 4 }
                    ]
                },
                options: { responsive: true, maintainAspectRatio: false, animation: false, plugins: { legend: { position: 'bottom' } }, scales: { y: { beginAtZero: true } } }
            });
        }

        const elDom = document.getElementById('dashDomainHealthChart');
        if (elDom) {
            Chart.getChart(elDom)?.destroy();
            window.__dashCharts.domainHealth = new Chart(elDom, {
                type: 'doughnut',
                data: {
                    labels: domainHealth.map(d => d.label),
                    datasets: [{ data: domainHealth.map(d => Number(d.total || 0)), backgroundColor: ['#10b981', '#f59e0b', '#ef4444'] }]
                },
                options: { responsive: true, maintainAspectRatio: false, animation: false, plugins: { legend: { position: 'bottom' } } }
            });
        }

        const elLog = document.getElementById('dashLogsPulseChart');
        if (elLog) {
            Chart.getChart(elLog)?.destroy();
            window.__dashCharts.logsPulse = new Chart(elLog, {
                type: 'bar',
                data: {
                    labels: logsPulse.map(l => l.label),
                    datasets: [{
                        label: 'Events (24h)',
                        data: logsPulse.map(l => Number(l.total || 0)),
                        backgroundColor: ['#10b981', '#ef4444', '#6366f1', '#0ea5e9'],
                        borderRadius: 6
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false, animation: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
            });
        }
    }

    if (typeof requestAnimationFrame === 'function') {
        requestAnimationFrame(renderOverviewCharts);
    } else {
        setTimeout(renderOverviewCharts, 30);
    }
})();
</script>
