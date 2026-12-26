@if (!empty($dbError))
    <div class="alert alert-danger rounded-4 border-0 shadow-sm fs-7 mb-3">{{ $dbError }}</div>
@endif

{{-- ROW 1: KPI NETWORK & INFRASTRUCTURE --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="fs-8 fw-bold text-uppercase text-muted">Domains Online</span>
                <a href="{{ route('monitoring.domains') }}" class="fs-9 text-decoration-none fw-semibold">Detail &rarr;</a>
            </div>
            <h3 class="fw-bold my-1 text-dark">{{ (int) ($metrics['onlineDomains'] ?? 0) }}/{{ (int) ($metrics['activeDomains'] ?? 0) }}</h3>
            <span class="fs-8 text-muted">Avg Latency: <strong>{{ (int) ($metrics['avgLatencyMs'] ?? 0) }} ms</strong></span>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="fs-8 fw-bold text-uppercase text-muted">Server Nodes</span>
                <a href="{{ route('monitoring.servers') }}" class="fs-9 text-decoration-none fw-semibold">Detail &rarr;</a>
            </div>
            <h3 class="fw-bold my-1 text-info">{{ (int) ($metrics['onlineNodes'] ?? 0) }}/{{ (int) ($metrics['totalServers'] ?? 0) }} Online</h3>
            <span class="fs-8 text-muted">{{ (int) ($metrics['totalVcpu'] ?? 0) }} vCPU &bull; {{ (int) ($metrics['totalRamGb'] ?? 0) }} GB &bull; Avg CPU <strong>{{ number_format((float) ($metrics['avgCpuPct'] ?? 0), 1) }}%</strong></span>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="fs-8 fw-bold text-uppercase text-muted">API Traffic (24h)</span>
                <a href="{{ route('monitoring.traffic') }}" class="fs-9 text-decoration-none fw-semibold">Detail &rarr;</a>
            </div>
            <h3 class="fw-bold my-1 text-primary">{{ number_format((int) ($metrics['totalTraffic24h'] ?? 0)) }} req</h3>
            <span class="fs-8 text-muted">
                {{ (int) ($metrics['totalEndpoints'] ?? 0) }} Endpoints &bull; {{ number_format((float) ($metrics['bandwidthGb24h'] ?? 0), 2) }} GB
                @if ((int) ($metrics['failingEndpoints'] ?? 0) > 0)
                    (<span class="text-danger fw-bold">{{ (int) $metrics['failingEndpoints'] }} err</span>)
                @endif
            </span>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <span class="fs-8 fw-bold text-uppercase text-muted">SSL &amp; Domain Security</span>
            <h3 class="fw-bold my-1 text-success">{{ (int) ($metrics['validSslCount'] ?? 0) }} SSL Valid</h3>
            <span class="fs-8 text-muted">
                WAF ON: <strong>{{ (int) ($metrics['wafEnabledCount'] ?? 0) }}</strong>
                &bull; Domain Exp Min: <strong>{{ (int) ($metrics['nearestDomainDays'] ?? 0) }}d</strong>
            </span>
        </div>
    </div>
</div>

{{-- ROW 2: 3 CHARTS --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <h6 class="fw-bold fs-7 text-dark mb-2"><i class="fa-solid fa-gauge-high text-primary me-2"></i>Domain Latency (ms)</h6>
            <div style="position: relative; height: 230px; width: 100%;"><canvas id="netDomLatencyChart"></canvas></div>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <h6 class="fw-bold fs-7 text-dark mb-2"><i class="fa-solid fa-microchip text-info me-2"></i>Server CPU &amp; RAM Load (%)</h6>
            <div style="position: relative; height: 230px; width: 100%;"><canvas id="netSrvUtilChart"></canvas></div>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <h6 class="fw-bold fs-7 text-dark mb-2"><i class="fa-solid fa-chart-line text-success me-2"></i>Top API Endpoints (24h)</h6>
            <div style="position: relative; height: 230px; width: 100%;"><canvas id="netTrfReqChart"></canvas></div>
        </div>
    </div>
</div>

{{-- ROW 3: SNAPSHOT TABLES --}}
<div class="row g-3">
    <div class="col-12 col-lg-6">
        <div class="card shadow-sm border-0 rounded-4 overflow-hidden bg-white h-100">
            <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0"><i class="fa-solid fa-globe text-success me-2"></i>Domains &amp; SSL Snapshot</h2>
                <a href="{{ route('monitoring.domains') }}" class="fs-8 text-decoration-none fw-semibold">Kelola Domains &rarr;</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 fs-7">
                    <thead class="table-light fs-8 text-uppercase text-muted fw-bold">
                        <tr>
                            <th class="ps-3">FQDN</th>
                            <th>SSL</th>
                            <th class="text-end">Latency</th>
                            <th class="pe-3 text-end">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($domains as $dom)
                            <tr>
                                <td class="ps-3 fw-bold font-monospace text-dark">{{ $dom->fqdn }}</td>
                                <td><span class="badge {{ $dom->ssl_status === 'valid' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis' }} border fs-9">{{ strtoupper($dom->ssl_status) }}</span></td>
                                <td class="text-end font-monospace fs-8">{{ (int) $dom->latency_ms }} ms</td>
                                <td class="pe-3 text-end"><span class="badge {{ $dom->node_status === 'online' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} border fs-9">{{ ucfirst($dom->node_status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada data domain.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="card shadow-sm border-0 rounded-4 overflow-hidden bg-white h-100">
            <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0"><i class="fa-solid fa-server text-info me-2"></i>Top Server Nodes</h2>
                <a href="{{ route('monitoring.servers') }}" class="fs-8 text-decoration-none fw-semibold">Kelola Servers &rarr;</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 fs-7">
                    <thead class="table-light fs-8 text-uppercase text-muted fw-bold">
                        <tr>
                            <th class="ps-3">Node</th>
                            <th>Region</th>
                            <th class="text-end">CPU / RAM</th>
                            <th class="pe-3 text-end">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($servers as $srv)
                            <tr>
                                <td class="ps-3 fw-bold font-monospace text-dark">{{ $srv->node_name }}</td>
                                <td class="fs-8 text-muted">{{ $srv->region ?: '-' }}</td>
                                <td class="text-end font-monospace fs-8">{{ number_format((float) $srv->cpu_usage_pct, 1) }}% / {{ number_format((float) $srv->ram_usage_pct, 1) }}%</td>
                                <td class="pe-3 text-end"><span class="badge {{ $srv->status === 'online' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis' }} border fs-9">{{ ucfirst($srv->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada data server.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const domData = @json($charts['domainLatency'] ?? []);
    const srvData = @json($charts['serverUtilization'] ?? []);
    const trfData = @json($charts['topEndpoints'] ?? []);

    function renderNetworkDashCharts() {
        if (typeof Chart === 'undefined') return;
        window.__netDashCharts = window.__netDashCharts || {};
        ['dom', 'srv', 'trf'].forEach(k => {
            if (window.__netDashCharts[k]) {
                try { window.__netDashCharts[k].destroy(); } catch (e) {}
                window.__netDashCharts[k] = null;
            }
        });

        const elDom = document.getElementById('netDomLatencyChart');
        if (elDom) {
            Chart.getChart(elDom)?.destroy();
            window.__netDashCharts.dom = new Chart(elDom, {
                type: 'bar',
                data: {
                    labels: domData.map(d => d.label),
                    datasets: [{
                        label: 'Latency (ms)',
                        data: domData.map(d => Number(d.latency_ms || 0)),
                        backgroundColor: domData.map(d => d.node_status === 'online' ? '#2563eb' : '#ef4444'),
                        borderRadius: 5
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false, animation: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
            });
        }

        const elSrv = document.getElementById('netSrvUtilChart');
        if (elSrv) {
            Chart.getChart(elSrv)?.destroy();
            window.__netDashCharts.srv = new Chart(elSrv, {
                type: 'bar',
                data: {
                    labels: srvData.map(s => s.label),
                    datasets: [
                        { label: 'CPU (%)', data: srvData.map(s => Number(s.cpu || 0)), backgroundColor: '#0ea5e9', borderRadius: 4 },
                        { label: 'RAM (%)', data: srvData.map(s => Number(s.ram || 0)), backgroundColor: '#10b981', borderRadius: 4 }
                    ]
                },
                options: { responsive: true, maintainAspectRatio: false, animation: false, plugins: { legend: { position: 'bottom' } }, scales: { y: { beginAtZero: true, max: 100 } } }
            });
        }

        const elTrf = document.getElementById('netTrfReqChart');
        if (elTrf) {
            Chart.getChart(elTrf)?.destroy();
            window.__netDashCharts.trf = new Chart(elTrf, {
                type: 'bar',
                data: {
                    labels: trfData.map(t => t.label),
                    datasets: [{ label: 'Requests (24h)', data: trfData.map(t => Number(t.requests_24h || 0)), backgroundColor: '#6366f1', borderRadius: 5 }]
                },
                options: { responsive: true, maintainAspectRatio: false, animation: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
            });
        }
    }

    if (typeof requestAnimationFrame === 'function') {
        requestAnimationFrame(renderNetworkDashCharts);
    } else {
        setTimeout(renderNetworkDashCharts, 30);
    }
})();
</script>
