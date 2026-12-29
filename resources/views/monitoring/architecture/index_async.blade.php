@if (!empty($dbError))
    <div class="alert alert-danger rounded-4 fs-7">
        <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $dbError }}
    </div>
@else
    {{-- 1. KPI Summary --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card border rounded-4 shadow-xs bg-white h-100">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="fs-9 fw-bold text-uppercase text-muted">Koneksi Domain</span>
                        <span class="badge bg-success-subtle text-success fs-9">LIVE</span>
                    </div>
                    <h3 class="fw-extrabold mb-0 text-dark">
                        {{ $kpis['online_connections'] ?? 0 }} <span class="fs-6 text-muted fw-normal">/ {{ $kpis['total_connections'] ?? 0 }}</span>
                    </h3>
                    <span class="fs-9 text-muted">Database-per-Bounded-Context aktif</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border rounded-4 shadow-xs bg-white h-100">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="fs-9 fw-bold text-uppercase text-muted">Eloquent Models</span>
                        <i class="fa-solid fa-cubes text-primary"></i>
                    </div>
                    <h3 class="fw-extrabold mb-0 text-dark">{{ $kpis['total_models'] ?? 0 }}</h3>
                    <span class="fs-9 text-muted">Terpetakan di app/Models/*</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border rounded-4 shadow-xs bg-white h-100">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="fs-9 fw-bold text-uppercase text-muted">Services Pipeline</span>
                        <i class="fa-solid fa-gears text-info"></i>
                    </div>
                    <h3 class="fw-extrabold mb-0 text-dark">{{ $kpis['total_services'] ?? 0 }}</h3>
                    <span class="fs-9 text-muted">{{ $kpis['cross_db_services'] ?? 0 }} service menyentuh &gt;1 DB</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border rounded-4 shadow-xs bg-white h-100">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="fs-9 fw-bold text-uppercase text-muted">Relasi Cross-DB</span>
                        <i class="fa-solid fa-link-slash text-warning"></i>
                    </div>
                    <h3 class="fw-extrabold mb-0 text-dark">{{ $kpis['cross_db_relations'] ?? 0 }}</h3>
                    <span class="fs-9 text-muted">Logical FK (tanpa FK fisik lintas DB)</span>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. Peta Koneksi Database per Domain --}}
    <div class="mb-4">
        <h6 class="fw-bold text-uppercase text-muted fs-8 mb-3" style="letter-spacing: 0.04em;">
            <i class="fa-solid fa-database me-1 text-primary"></i> Peta Koneksi Database Domain (config/database.php)
        </h6>
        <div class="row g-3">
            @foreach ($connections as $conn)
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card border rounded-4 shadow-xs bg-white h-100">
                        <div class="card-body p-3 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge bg-{{ $conn['badge'] }}-subtle text-{{ $conn['badge'] }} border border-{{ $conn['badge'] }}-subtle font-monospace fs-8 px-2 py-1">
                                            <i class="{{ $conn['icon'] }} me-1"></i> {{ $conn['name'] }}
                                        </span>
                                        @if ($conn['is_default'])
                                            <span class="badge bg-dark text-white fs-9">DEFAULT</span>
                                        @endif
                                    </div>
                                    <span class="badge {{ $conn['online'] ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} fs-9">
                                        <i class="fa-solid fa-circle me-1" style="font-size: 0.45rem;"></i>
                                        {{ $conn['online'] ? 'ONLINE' : 'OFFLINE' }}
                                    </span>
                                </div>
                                <div class="fw-bold text-dark fs-7 mb-1">{{ $conn['label'] }}</div>
                                <p class="text-muted fs-9 mb-2">{{ $conn['scope'] }}</p>
                            </div>
                            <div class="border-top pt-2 mt-1 d-flex flex-wrap align-items-center justify-content-between gap-2 fs-9">
                                <span class="font-monospace text-dark">
                                    <i class="fa-solid fa-server text-muted me-1"></i>{{ $conn['database'] }}
                                    <span class="text-muted">({{ $conn['driver'] }} · {{ $conn['host'] }}:{{ $conn['port'] }})</span>
                                </span>
                                <div class="d-flex gap-1">
                                    <span class="badge bg-light text-dark border font-monospace">{{ $conn['table_count'] }} tbl</span>
                                    <span class="badge bg-light text-dark border font-monospace">{{ $conn['model_count'] }} mdl</span>
                                    <span class="badge bg-light text-dark border font-monospace">{{ $conn['service_count'] }} svc</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- 3. Tabs: Models & Relations vs Services Pipeline --}}
    <div class="card border rounded-4 shadow-xs bg-white overflow-hidden">
        <div class="card-header bg-white border-bottom px-4 pt-3 pb-0">
            <ul class="nav nav-tabs border-bottom-0 gap-2" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active fw-semibold fs-7" data-bs-toggle="tab" data-bs-target="#tabArchModels" type="button" role="tab">
                        <i class="fa-solid fa-cubes me-1 text-primary"></i> Mapping Model &amp; Relasi DB
                        <span class="badge bg-primary-subtle text-primary ms-1">{{ count($models) }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold fs-7" data-bs-toggle="tab" data-bs-target="#tabArchServices" type="button" role="tab">
                        <i class="fa-solid fa-gears me-1 text-info"></i> Mapping Services &amp; Koneksi DB
                        <span class="badge bg-info-subtle text-info ms-1">{{ count($services) }}</span>
                    </button>
                </li>
            </ul>
        </div>

        <div class="tab-content">
            {{-- TAB 1: MODELS & RELATIONS --}}
            <div class="tab-pane fade show active" id="tabArchModels" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 fs-7">
                        <thead class="table-light fs-8 text-uppercase text-muted">
                            <tr>
                                <th class="ps-4">Model &amp; Domain</th>
                                <th>Koneksi &amp; Database</th>
                                <th>Tabel</th>
                                <th class="text-end">Baris</th>
                                <th class="pe-4">Relasi Eloquent (Intra-DB vs Cross-DB)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($models as $m)
                                <tr>
                                    <td class="ps-4">
                                        <strong class="text-dark d-block font-monospace fs-8">{{ $m['name'] }}</strong>
                                        <span class="badge bg-light text-secondary border fs-9">{{ $m['domain'] }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $m['badge'] }}-subtle text-{{ $m['badge'] }} border border-{{ $m['badge'] }}-subtle font-monospace fs-9 d-inline-block mb-1">
                                            {{ $m['connection'] }}
                                        </span>
                                        <span class="d-block fs-9 text-muted font-monospace">{{ $m['database'] }}</span>
                                    </td>
                                    <td class="font-monospace fs-8 text-dark">{{ $m['table'] }}</td>
                                    <td class="text-end font-monospace fs-8 fw-semibold">
                                        {{ $m['row_count'] !== null ? number_format($m['row_count']) : '—' }}
                                    </td>
                                    <td class="pe-4">
                                        @if (empty($m['relations']))
                                            <span class="text-muted fs-9">—</span>
                                        @else
                                            <div class="d-flex flex-wrap gap-1">
                                                @foreach ($m['relations'] as $rel)
                                                    @if ($rel['is_cross_db'])
                                                        <span class="badge bg-warning-subtle text-dark border border-warning fs-9 font-monospace"
                                                              title="Cross-DB Logical Relation ke {{ $rel['target_connection'] }}">
                                                            <i class="fa-solid fa-shuffle text-warning me-1"></i>{{ $rel['name'] }}() → {{ $rel['target'] }}
                                                            <span class="text-muted">[{{ $rel['target_connection'] }}]</span>
                                                        </span>
                                                    @else
                                                        <span class="badge bg-light text-dark border fs-9 font-monospace"
                                                              title="Intra-DB ({{ $rel['type'] }})">
                                                            {{ $rel['name'] }}() → {{ $rel['target'] }}
                                                        </span>
                                                    @endif
                                                @endforeach
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted fs-8">Tidak ada Model yang cocok dengan filter.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- TAB 2: SERVICES PIPELINE --}}
            <div class="tab-pane fade" id="tabArchServices" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 fs-7">
                        <thead class="table-light fs-8 text-uppercase text-muted">
                            <tr>
                                <th class="ps-4">Domain &amp; Service (Facade → BusinessClass)</th>
                                <th>Koneksi DB yang Disentuh</th>
                                <th>Models Digunakan</th>
                                <th class="pe-4">Methods (Read <code>get_*</code> / Write)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($services as $s)
                                <tr>
                                    <td class="ps-4">
                                        <span class="badge bg-light text-secondary border fs-9 mb-1">{{ $s['domain'] }}</span>
                                        <strong class="text-dark d-block font-monospace fs-8">{{ $s['name'] }}</strong>
                                        <span class="fs-9 text-muted font-monospace">Facade: {{ $s['facade'] }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-1">
                                            @forelse ($s['connections'] as $cName)
                                                @php $cBadge = $connections[$cName]['badge'] ?? 'secondary'; @endphp
                                                <span class="badge bg-{{ $cBadge }}-subtle text-{{ $cBadge }} border border-{{ $cBadge }}-subtle font-monospace fs-9">
                                                    {{ $cName }}
                                                </span>
                                            @empty
                                                <span class="text-muted fs-9">—</span>
                                            @endforelse
                                            @if ($s['is_cross_db'])
                                                <span class="badge bg-warning-subtle text-dark border border-warning fs-9">Cross-DB</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-1">
                                            @forelse ($s['models'] as $mName)
                                                <span class="badge bg-light text-dark border font-monospace fs-9">{{ $mName }}</span>
                                            @empty
                                                <span class="text-muted fs-9">—</span>
                                            @endforelse
                                        </div>
                                    </td>
                                    <td class="pe-4">
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach ($s['read_methods'] as $rm)
                                                <span class="badge bg-info-subtle text-info border border-info-subtle font-monospace fs-9">{{ $rm }}</span>
                                            @endforeach
                                            @foreach ($s['write_methods'] as $wm)
                                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle font-monospace fs-9">{{ $wm }}</span>
                                            @endforeach
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted fs-8">Tidak ada Service yang cocok dengan filter.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endif
