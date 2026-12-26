@if (!empty($dbError))
    <div class="alert alert-danger rounded-4 border-0 shadow-sm fs-7 mb-3">{{ $dbError }}</div>
@endif

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <span class="fs-8 fw-bold text-uppercase text-muted">Active Nodes</span>
            <h3 class="fw-bold my-1 text-dark">{{ (int) ($metrics['onlineNodes'] ?? 0) }}/{{ (int) ($metrics['totalNodes'] ?? 0) }} Online</h3>
            <span class="fs-8 text-muted">Total node terdaftar: <strong>{{ (int) ($metrics['totalNodes'] ?? 0) }}</strong></span>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <span class="fs-8 fw-bold text-uppercase text-muted">Total vCPUs</span>
            <h3 class="fw-bold my-1 text-primary">{{ (int) ($metrics['totalVcpu'] ?? 0) }} vCPUs</h3>
            <span class="fs-8 text-muted">Avg CPU Load: <strong>{{ number_format((float) ($metrics['avgCpuPct'] ?? 0), 1) }}%</strong></span>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <span class="fs-8 fw-bold text-uppercase text-muted">Total Memory</span>
            <h3 class="fw-bold my-1 text-success">{{ (int) ($metrics['totalRamGb'] ?? 0) }} GB RAM</h3>
            <span class="fs-8 text-muted">Avg RAM Load: <strong>{{ number_format((float) ($metrics['avgRamPct'] ?? 0), 1) }}%</strong></span>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <span class="fs-8 fw-bold text-uppercase text-muted">Total Storage</span>
            <h3 class="fw-bold my-1 text-warning">{{ number_format((float) ($metrics['totalStorageTb'] ?? 0), 2) }} TB</h3>
            <span class="fs-8 text-muted">Kapasitas disk teralokasi</span>
        </div>
    </div>
</div>

{{-- GRAFIK STATISTIK UTILISASI & KAPASITAS SERVER --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <h6 class="fw-bold fs-7 text-dark mb-2"><i class="fa-solid fa-microchip text-primary me-2"></i>Utilisasi CPU &amp; RAM per Node (%)</h6>
            <div style="position: relative; height: 240px; width: 100%;"><canvas id="srvUtilizationChart"></canvas></div>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <h6 class="fw-bold fs-7 text-dark mb-2"><i class="fa-solid fa-server text-info me-2"></i>Alokasi vCPU &amp; RAM per Region</h6>
            <div style="position: relative; height: 240px; width: 100%;"><canvas id="srvRegionSpecsChart"></canvas></div>
        </div>
    </div>
    <div class="col-12 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
            <h6 class="fw-bold fs-7 text-dark mb-2"><i class="fa-solid fa-heart-pulse text-success me-2"></i>Status Node Server</h6>
            <div style="position: relative; height: 240px; width: 100%;"><canvas id="srvStatusChart"></canvas></div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4 overflow-hidden bg-white">
    <div class="card-header bg-white border-bottom p-3">
        <h2 class="h6 fw-bold mb-0">Production Node Allocation per Project Domain</h2>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 fs-7">
            <thead class="table-light fs-8 text-uppercase text-muted fw-bold">
                <tr>
                    <th class="ps-4">Node &amp; Domain</th>
                    <th>Specs (vCPU / RAM / Disk)</th>
                    <th>Utilization (CPU / RAM)</th>
                    <th class="text-center">Status</th>
                    <th class="pe-4 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($servers as $srv)
                    <tr>
                        <td class="ps-4 py-3">
                            <div class="fw-bold text-dark font-monospace">{{ $srv->node_name }}</div>
                            <div class="fs-8 text-muted">{{ $srv->domain->fqdn ?? '-' }} &bull; {{ $srv->host_ip ?: '-' }} ({{ $srv->region ?: '-' }})</div>
                        </td>
                        <td class="font-monospace fs-8">{{ $srv->vcpu }} vCPU / {{ $srv->ram_gb }} GB / {{ $srv->storage_tb }} TB</td>
                        <td class="fs-8">
                            <div>CPU: <strong>{{ number_format((float) $srv->cpu_usage_pct, 1) }}%</strong> &bull; RAM: <strong>{{ number_format((float) $srv->ram_usage_pct, 1) }}%</strong></div>
                        </td>
                        <td class="text-center">
                            <span class="badge {{ $srv->status === 'online' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis' }} border">{{ ucfirst($srv->status) }}</span>
                        </td>
                        <td class="pe-4 text-end">
                            <div class="d-inline-flex align-items-center gap-1">
                                    @can('monitoring.servers.update')
                                        <button type="button" class="btn btn-sm btn-light border btn-edit-server"
                                            data-bs-toggle="modal" data-bs-target="#editServerModal"
                                            data-id="{{ $srv->id }}" data-domain-id="{{ $srv->domain_id }}"
                                            data-name="{{ $srv->node_name }}" data-ip="{{ $srv->host_ip }}"
                                            data-vcpu="{{ $srv->vcpu }}" data-ram="{{ $srv->ram_gb }}" data-disk="{{ $srv->storage_tb }}"
                                            data-cpu-use="{{ $srv->cpu_usage_pct }}" data-ram-use="{{ $srv->ram_usage_pct }}"
                                            data-status="{{ $srv->status }}" title="Edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </button>
                                    @endcan
                                    @can('monitoring.servers.delete')
                                        <form action="{{ route('monitoring.servers.destroy', $srv->id) }}" method="POST" class="d-inline-flex m-0 form-monitoring-action" data-title="Konfirmasi Hapus" data-confirm-text="Ya, Hapus" data-confirm="Hapus server {{ $srv->node_name }}?">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light border text-danger" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                                        </form>
                                    @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-5 text-muted">Belum ada data server node.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
(function () {
    const utilData = @json($charts['utilizationByNode'] ?? []);
    const regionData = @json($charts['specsByRegion'] ?? []);
    const statusData = @json($charts['statusBreakdown'] ?? []);

    function renderServerCharts() {
        if (typeof Chart === 'undefined') return;
        window.__serverCharts = window.__serverCharts || {};
        ['util', 'region', 'status'].forEach(k => {
            if (window.__serverCharts[k]) {
                try { window.__serverCharts[k].destroy(); } catch (e) {}
                window.__serverCharts[k] = null;
            }
        });

        const elUtil = document.getElementById('srvUtilizationChart');
        if (elUtil) {
            Chart.getChart(elUtil)?.destroy();
            window.__serverCharts.util = new Chart(elUtil, {
                type: 'bar',
                data: {
                    labels: utilData.map(u => u.label),
                    datasets: [
                        { label: 'CPU (%)', data: utilData.map(u => Number(u.cpu_usage_pct || 0)), backgroundColor: '#2563eb', borderRadius: 4 },
                        { label: 'RAM (%)', data: utilData.map(u => Number(u.ram_usage_pct || 0)), backgroundColor: '#10b981', borderRadius: 4 }
                    ]
                },
                options: {
                    responsive: true, maintainAspectRatio: false, animation: false,
                    plugins: { legend: { position: 'bottom' } },
                    scales: { y: { beginAtZero: true, max: 100, title: { display: true, text: '%' } } }
                }
            });
        }

        const elReg = document.getElementById('srvRegionSpecsChart');
        if (elReg) {
            Chart.getChart(elReg)?.destroy();
            window.__serverCharts.region = new Chart(elReg, {
                type: 'bar',
                data: {
                    labels: regionData.map(r => r.label),
                    datasets: [
                        { label: 'vCPU', data: regionData.map(r => Number(r.vcpu || 0)), backgroundColor: '#0ea5e9', borderRadius: 4 },
                        { label: 'RAM (GB)', data: regionData.map(r => Number(r.ram_gb || 0)), backgroundColor: '#6366f1', borderRadius: 4 }
                    ]
                },
                options: { responsive: true, maintainAspectRatio: false, animation: false, plugins: { legend: { position: 'bottom' } }, scales: { y: { beginAtZero: true } } }
            });
        }

        const elSt = document.getElementById('srvStatusChart');
        if (elSt) {
            Chart.getChart(elSt)?.destroy();
            window.__serverCharts.status = new Chart(elSt, {
                type: 'doughnut',
                data: {
                    labels: statusData.map(s => s.label),
                    datasets: [{ data: statusData.map(s => Number(s.total || 0)), backgroundColor: ['#10b981', '#f59e0b', '#ef4444'] }]
                },
                options: { responsive: true, maintainAspectRatio: false, animation: false, plugins: { legend: { position: 'bottom' } } }
            });
        }
    }

    if (typeof requestAnimationFrame === 'function') {
        requestAnimationFrame(renderServerCharts);
    } else {
        setTimeout(renderServerCharts, 30);
    }
})();
</script>
