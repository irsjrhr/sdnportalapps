@if (!empty($dbError))
    <div class="alert alert-danger rounded-4 border-0 shadow-sm fs-7 mb-3">{{ $dbError }}</div>
@endif

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <span class="fs-8 fw-bold text-uppercase text-muted">Total Domains</span>
            <h3 class="fw-bold my-1 text-dark">{{ (int) ($metrics['totalDomains'] ?? 0) }} Domains</h3>
            <span class="fs-8 text-muted">WAF Protected: <strong>{{ (int) ($metrics['wafEnabledCount'] ?? 0) }}</strong></span>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <span class="fs-8 fw-bold text-uppercase text-muted">SSL Certificates</span>
            <h3 class="fw-bold my-1 text-success">{{ (int) ($metrics['validSslCount'] ?? 0) }} Valid</h3>
            <span class="fs-8 text-muted">
                Expiring: <strong class="text-warning-emphasis">{{ (int) ($metrics['expiringSslCount'] ?? 0) }}</strong>
                &bull; Expired: <strong class="text-danger">{{ (int) ($metrics['expiredSslCount'] ?? 0) }}</strong>
            </span>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <span class="fs-8 fw-bold text-uppercase text-muted">Nearest Expiry</span>
            <h3 class="fw-bold my-1 text-primary">{{ (int) ($metrics['minSslDaysLeft'] ?? 0) }} Days</h3>
            <span class="fs-8 text-muted">Batas terdekat sertifikat TLS</span>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <span class="fs-8 fw-bold text-uppercase text-muted">Nodes Online</span>
            <h3 class="fw-bold my-1 text-info">{{ (int) ($metrics['onlineCount'] ?? 0) }}/{{ (int) ($metrics['totalDomains'] ?? 0) }} Online</h3>
            <span class="fs-8 text-muted">Avg Latency: <strong>{{ (int) ($metrics['avgLatencyMs'] ?? 0) }} ms</strong></span>
        </div>
    </div>
</div>

{{-- GRAFIK STATISTIK DOMAIN & SSL --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <h6 class="fw-bold fs-7 text-dark mb-2"><i class="fa-solid fa-gauge-high text-primary me-2"></i>Top Domain Latency (ms)</h6>
            <div style="position: relative; height: 240px; width: 100%;"><canvas id="domLatencyChart"></canvas></div>
        </div>
    </div>
    <div class="col-12 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <h6 class="fw-bold fs-7 text-dark mb-2"><i class="fa-solid fa-shield-halved text-success me-2"></i>Status Sertifikat SSL</h6>
            <div style="position: relative; height: 240px; width: 100%;"><canvas id="domSslChart"></canvas></div>
        </div>
    </div>
    <div class="col-12 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <h6 class="fw-bold fs-7 text-dark mb-2"><i class="fa-solid fa-satellite-dish text-info me-2"></i>Status Koneksi Node</h6>
            <div style="position: relative; height: 240px; width: 100%;"><canvas id="domNodeChart"></canvas></div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4 overflow-hidden bg-white">
    <div class="card-header bg-white border-bottom p-3">
        <h2 class="h6 fw-bold mb-0">Project Domain Registry &amp; SSL Expiry Matrix</h2>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 fs-7">
            <thead class="table-light fs-8 text-uppercase text-muted fw-bold">
                <tr>
                    <th class="ps-4">FQDN &amp; Aplikasi</th>
                    <th>SSL &amp; Expiry</th>
                    <th class="text-center">Resources</th>
                    <th class="text-center">Ping / Latency</th>
                    <th class="pe-4 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($domains as $dom)
                    <tr>
                        <td class="ps-4 py-3">
                            <div class="fw-bold text-dark font-monospace">{{ $dom->fqdn }}</div>
                            <div class="fs-8 text-muted">
                                {{ $dom->app_label ?: '-' }}
                                @if ($dom->source_project_code)
                                    &bull; <span class="text-primary font-monospace">{{ $dom->source_project_code }}</span>
                                @endif
                            </div>
                        </td>
                        <td class="fs-8">
                            <span class="badge {{ $dom->ssl_status === 'valid' ? 'bg-success-subtle text-success' : ($dom->ssl_status === 'expiring' ? 'bg-warning-subtle text-warning-emphasis' : 'bg-danger-subtle text-danger') }} border">
                                {{ strtoupper($dom->ssl_status) }} ({{ $dom->tls_version }})
                            </span>
                            <div class="text-muted mt-1">SSL: {{ $dom->ssl_expires_at ? $dom->ssl_expires_at->format('d M Y') : '-' }}</div>
                            @if (!empty($dom->whois_expires_at) || !empty($dom->whois_registrar))
                                <div class="fs-9 text-muted mt-1">
                                    Domain Exp: <strong class="text-dark">{{ $dom->whois_expires_at ? $dom->whois_expires_at->format('d M Y') : '-' }}</strong>
                                    @if (!empty($dom->whois_registrar))
                                        &bull; {{ \Illuminate\Support\Str::limit($dom->whois_registrar, 24) }}
                                    @endif
                                </div>
                            @endif
                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border font-monospace">{{ (int) ($dom->servers_count ?? 0) }} srv</span>
                            <span class="badge bg-light text-dark border font-monospace">{{ (int) ($dom->databases_count ?? 0) }} db</span>
                            <span class="badge bg-light text-dark border font-monospace">{{ (int) ($dom->traffic_endpoints_count ?? 0) }} ep</span>
                        </td>
                        <td class="text-center font-monospace">
                            <div>
                                <span class="badge {{ $dom->node_status === 'online' ? 'bg-success-subtle text-success' : ($dom->node_status === 'degraded' ? 'bg-warning-subtle text-warning-emphasis' : 'bg-danger-subtle text-danger') }} border me-1">{{ ucfirst($dom->node_status) }}</span>
                                {{ (int) $dom->latency_ms }} ms
                            </div>
                            <div class="fs-9 text-muted mt-1">{{ $dom->last_ping_at ? $dom->last_ping_at->format('H:i:s') . ' (' . $dom->last_ping_at->diffForHumans() . ')' : '-' }}</div>
                        </td>
                        <td class="pe-4 text-end">
                            <div class="d-inline-flex align-items-center gap-1">
                                <button type="button" class="btn btn-sm btn-light border btn-ping-domain" data-id="{{ $dom->id }}" data-fqdn="{{ $dom->fqdn }}" title="Ping Domain">
                                        <i class="fa-solid fa-satellite-dish"></i>
                                    </button>
                                    @php
                                        $whoisCached = $dom->whois_synced_at ? [
                                            'whois_domain' => $dom->whois_domain,
                                            'whois_registry_id' => $dom->whois_registry_id,
                                            'whois_registrar' => $dom->whois_registrar,
                                            'whois_registrar_url' => $dom->whois_registrar_url,
                                            'whois_iana_id' => $dom->whois_iana_id,
                                            'whois_abuse_email' => $dom->whois_abuse_email,
                                            'whois_abuse_phone' => $dom->whois_abuse_phone,
                                            'whois_created_at_fmt' => $dom->whois_created_at ? $dom->whois_created_at->format('d M Y H:i') : '-',
                                            'whois_updated_at_fmt' => $dom->whois_updated_at ? $dom->whois_updated_at->format('d M Y H:i') : '-',
                                            'whois_expires_at_fmt' => $dom->whois_expires_at ? $dom->whois_expires_at->format('d M Y H:i') : '-',
                                            'whois_status' => $dom->whois_status,
                                            'whois_nameservers' => $dom->whois_nameservers ?? [],
                                            'whois_dnssec' => $dom->whois_dnssec,
                                            'whois_raw' => $dom->whois_raw,
                                            'whois_synced_at_fmt' => $dom->whois_synced_at->format('d M Y H:i:s'),
                                        ] : null;
                                    @endphp
                                    <button type="button"
                                        class="btn btn-sm btn-light border text-info btn-whois-domain"
                                        data-id="{{ $dom->id }}"
                                        data-fqdn="{{ $dom->fqdn }}"
                                        data-whois='@json($whoisCached)'
                                        title="WHOIS / RDAP Lookup">
                                        <i class="fa-solid fa-address-card"></i>
                                    </button>
                                    <button type="button"
                                        class="btn btn-sm btn-light border text-primary btn-view-cert"
                                        data-bs-toggle="modal"
                                        data-bs-target="#certDetailsModal"
                                        data-fqdn="{{ $dom->fqdn }}"
                                        data-issuer="{{ $dom->ssl_issuer }}"
                                        data-tls="{{ $dom->tls_version }}"
                                        data-expires="{{ $dom->ssl_expires_at ? $dom->ssl_expires_at->format('d M Y') : '-' }}"
                                        data-gateway="{{ $dom->gateway_type }}"
                                        data-waf="{{ $dom->waf_enabled ? 1 : 0 }}"
                                        title="View SSL Certificate">
                                        <i class="fa-solid fa-shield-halved"></i>
                                    </button>
                                    @can('monitoring.domains.update')
                                        <button type="button"
                                            class="btn btn-sm btn-light border btn-edit-domain"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editDomainModal"
                                            data-id="{{ $dom->id }}"
                                            data-fqdn="{{ $dom->fqdn }}"
                                            data-label="{{ $dom->app_label }}"
                                            data-source-code="{{ $dom->source_project_code }}"
                                            data-status="{{ $dom->node_status }}"
                                            data-tls="{{ $dom->tls_version }}"
                                            data-expires="{{ $dom->ssl_expires_at ? $dom->ssl_expires_at->toDateString() : '' }}"
                                            data-waf="{{ $dom->waf_enabled ? 1 : 0 }}"
                                            title="Edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </button>
                                    @endcan
                                    @can('monitoring.domains.delete')
                                        <button type="button"
                                            class="btn btn-sm btn-light border text-danger btn-delete-domain-impact"
                                            data-id="{{ $dom->id }}"
                                            data-fqdn="{{ $dom->fqdn }}"
                                            title="Hapus &amp; Lihat Resiko">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">Belum ada data domain monitoring.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
(function () {
    const latencyData = @json($charts['latencyByDomain'] ?? []);
    const sslData = @json($charts['sslStatusBreakdown'] ?? []);
    const nodeData = @json($charts['nodeStatusBreakdown'] ?? []);

    function renderDomainCharts() {
        if (typeof Chart === 'undefined') return;
        window.__domainCharts = window.__domainCharts || {};
        ['latency', 'ssl', 'node'].forEach(k => {
            if (window.__domainCharts[k]) {
                try { window.__domainCharts[k].destroy(); } catch (e) {}
                window.__domainCharts[k] = null;
            }
        });

        const elLat = document.getElementById('domLatencyChart');
        if (elLat) {
            Chart.getChart(elLat)?.destroy();
            window.__domainCharts.latency = new Chart(elLat, {
                type: 'bar',
                data: {
                    labels: latencyData.map(d => d.label),
                    datasets: [{
                        label: 'Latency (ms)',
                        data: latencyData.map(d => Number(d.latency_ms || 0)),
                        backgroundColor: latencyData.map(d => d.node_status === 'online' ? '#2563eb' : (d.node_status === 'degraded' ? '#f59e0b' : '#ef4444')),
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: false,
                    plugins: { legend: { display: false } },
                    scales: { x: { ticks: { maxRotation: 30, minRotation: 0 } }, y: { beginAtZero: true, title: { display: true, text: 'ms' } } }
                }
            });
        }

        const elSsl = document.getElementById('domSslChart');
        if (elSsl) {
            Chart.getChart(elSsl)?.destroy();
            window.__domainCharts.ssl = new Chart(elSsl, {
                type: 'doughnut',
                data: {
                    labels: sslData.map(s => s.label),
                    datasets: [{ data: sslData.map(s => Number(s.total || 0)), backgroundColor: ['#10b981', '#f59e0b', '#ef4444'] }]
                },
                options: { responsive: true, maintainAspectRatio: false, animation: false, plugins: { legend: { position: 'bottom' } } }
            });
        }

        const elNode = document.getElementById('domNodeChart');
        if (elNode) {
            Chart.getChart(elNode)?.destroy();
            window.__domainCharts.node = new Chart(elNode, {
                type: 'doughnut',
                data: {
                    labels: nodeData.map(n => n.label),
                    datasets: [{ data: nodeData.map(n => Number(n.total || 0)), backgroundColor: ['#0ea5e9', '#f59e0b', '#ef4444'] }]
                },
                options: { responsive: true, maintainAspectRatio: false, animation: false, plugins: { legend: { position: 'bottom' } } }
            });
        }
    }

    if (typeof requestAnimationFrame === 'function') {
        requestAnimationFrame(renderDomainCharts);
    } else {
        setTimeout(renderDomainCharts, 30);
    }
})();
</script>
