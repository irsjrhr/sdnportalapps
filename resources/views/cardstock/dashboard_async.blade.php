@php
    $totalSku = (int) ($kpi['total_sku'] ?? 0);
    $stockAwal = $kpi['stock_awal'] ?? '0';
    $stockIn = $kpi['stock_in'] ?? '0';
    $stockOut = $kpi['stock_out'] ?? '0';
    $saldoAkhir = $kpi['saldo_akhir'] ?? '0';
    $totalTransactions = (int) ($kpi['total_transactions'] ?? 0);
@endphp

<!-- KPI Cards Horizontal Overflow Slider -->
<div class="kpi-slider-wrapper mb-4">
    <div class="d-flex align-items-center justify-content-between mb-2">
        <span class="fs-9 fw-bold text-uppercase text-muted">
            <i class="fa-solid fa-gauge-high text-primary me-1"></i> Ringkasan Metrik Inventory ({{ $periodLabel }})
        </span>
        <div class="btn-group btn-group-sm" role="group" aria-label="Geser Kartu KPI">
            <button type="button" class="btn btn-light border px-2 py-0.5" data-kpi-scroll="prev" title="Geser Kiri">
                <i class="fa-solid fa-chevron-left fs-9"></i>
            </button>
            <button type="button" class="btn btn-light border px-2 py-0.5" data-kpi-scroll="next" title="Geser Kanan">
                <i class="fa-solid fa-chevron-right fs-9"></i>
            </button>
        </div>
    </div>

    <div class="kpi-slider-track">
        <div class="kpi-slider-item">
            <div class="card border rounded-4 shadow-xs bg-white p-3 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted fs-8 fw-bold text-uppercase d-block mb-1">Stock Awal</span>
                        <h2 class="fw-extrabold mb-0 text-dark">{{ $stockAwal }}</h2>
                        <span class="fs-9 text-muted">Saldo awal bulan periode</span>
                    </div>
                    <div class="rounded-3 bg-secondary-subtle text-secondary p-3">
                        <i class="fa-solid fa-warehouse fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="kpi-slider-item">
            <div class="card border rounded-4 shadow-xs bg-white p-3 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted fs-8 fw-bold text-uppercase d-block mb-1">Stock In</span>
                        <h2 class="fw-extrabold mb-0 text-success">+{{ $stockIn }}</h2>
                        <span class="fs-9 text-success fw-semibold">Total barang masuk</span>
                    </div>
                    <div class="rounded-3 bg-success-subtle text-success p-3">
                        <i class="fa-solid fa-circle-plus fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="kpi-slider-item">
            <div class="card border rounded-4 shadow-xs bg-white p-3 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted fs-8 fw-bold text-uppercase d-block mb-1">Stock Out</span>
                        <h2 class="fw-extrabold mb-0 text-danger">-{{ $stockOut }}</h2>
                        <span class="fs-9 text-danger fw-semibold">Total barang keluar</span>
                    </div>
                    <div class="rounded-3 bg-danger-subtle text-danger p-3">
                        <i class="fa-solid fa-circle-minus fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="kpi-slider-item">
            <div class="card border rounded-4 shadow-xs bg-white p-3 h-100" style="border-color: rgba(79, 70, 229, 0.3) !important;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted fs-8 fw-bold text-uppercase d-block mb-1">Saldo Akhir</span>
                        <h2 class="fw-extrabold mb-0 text-primary">{{ $saldoAkhir }}</h2>
                        <span class="fs-9 text-muted">Stock Awal + In − Out</span>
                    </div>
                    <div class="rounded-3 bg-primary-subtle text-primary p-3">
                        <i class="fa-solid fa-scale-balanced fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="kpi-slider-item">
            <div class="card border rounded-4 shadow-xs bg-white p-3 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted fs-8 fw-bold text-uppercase d-block mb-1">Total SKU Barang</span>
                        <h2 class="fw-extrabold mb-0 text-dark">{{ number_format($totalSku, 0, ',', '.') }}</h2>
                        <span class="fs-9 text-muted">SKU aktif di Master Barang</span>
                    </div>
                    <div class="rounded-3 bg-primary-subtle text-primary p-3">
                        <i class="fa-solid fa-boxes-stacked fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="kpi-slider-item">
            <div class="card border rounded-4 shadow-xs bg-white p-3 h-100 border-primary border-opacity-25">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted fs-8 fw-bold text-uppercase d-block mb-1">Total Transaksi Scan</span>
                        <h2 class="fw-extrabold mb-0 text-primary">{{ number_format($totalTransactions, 0, ',', '.') }}</h2>
                        <span class="fs-9 text-dark fw-semibold">Tercatat otomatis</span>
                    </div>
                    <div class="rounded-3 bg-primary-subtle text-primary p-3">
                        <i class="fa-solid fa-database fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Grouped Per-SKU Scan Summary (Persis Mockup Asli) -->
<div class="row g-4">
    <div class="col-12">
        <div class="card border rounded-4 shadow-xs bg-white overflow-hidden">
            <div class="p-3 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h6 class="fw-bold text-dark mb-0"><i class="fa-solid fa-layer-group text-primary me-2"></i> Ringkasan Scan IN &amp; OUT (Grouped Per SKU)</h6>
                    <span class="fs-9 text-muted">Periode: {{ $periodLabel }} · 1 SKU dapat memiliki beberapa barcode berbeda dari aktivitas scan gudang</span>
                </div>
                <a href="{{ route('cardstock.scans') }}" class="fs-8 fw-semibold text-decoration-none">Kelola Semua &raquo;</a>
            </div>

            <div class="p-3 d-flex flex-column gap-3 bg-main">
                @forelse ($skuGroups as $sg)
                    @php
                        $rows = $sg['rows'] ?? [];
                        $totals = $sg['totals'] ?? [];
                    @endphp
                    <div class="border rounded-4 overflow-hidden bg-white shadow-xs">
                        <div class="px-3 py-2 bg-light border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-primary text-white font-mono fs-9 px-2.5 py-1">{{ $sg['sku'] }}</span>
                                <strong class="text-dark fs-7">{{ $sg['name'] }}</strong>
                                <span class="text-muted fs-9 d-none d-sm-inline">· {{ $sg['cat'] }}</span>
                            </div>
                            <div class="d-flex align-items-center gap-1">
                                <span class="badge bg-white text-dark border fs-9 font-mono">{{ count($rows) }} Transaksi</span>
                                <button type="button" class="btn btn-sm btn-light border px-2 py-0 ms-1" data-bs-toggle="collapse" data-bs-target="#{{ $sg['id'] }}" aria-expanded="true">
                                    <i class="fa-solid fa-chevron-down fs-9"></i>
                                </button>
                            </div>
                        </div>
                        <div class="collapse show" id="{{ $sg['id'] }}">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover align-middle mb-0 fs-7">
                                    <thead class="table-light fs-8 text-uppercase text-muted text-center align-middle">
                                        <tr>
                                            <th rowspan="2" style="width: 48px;">No</th>
                                            <th rowspan="2" class="text-start">Tanggal</th>
                                            <th rowspan="2" class="text-start">Keterangan</th>
                                            <th rowspan="2" class="text-start">Lokasi</th>
                                            <th colspan="3" class="bg-success-subtle text-success">Masuk</th>
                                            <th colspan="3" class="bg-danger-subtle text-danger">Keluar</th>
                                            <th rowspan="2" class="text-start">Petugas</th>
                                        </tr>
                                        <tr>
                                            <th class="bg-success-subtle text-success" style="width: 56px;">Kar</th>
                                            <th class="bg-success-subtle text-success" style="width: 56px;">Pack</th>
                                            <th class="bg-success-subtle text-success" style="width: 56px;">Pcs</th>
                                            <th class="bg-danger-subtle text-danger" style="width: 56px;">Kar</th>
                                            <th class="bg-danger-subtle text-danger" style="width: 56px;">Pack</th>
                                            <th class="bg-danger-subtle text-danger" style="width: 56px;">Pcs</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($rows as $i => $row)
                                            <tr>
                                                <td class="text-center fw-semibold text-muted">{{ $i + 1 }}</td>
                                                <td class="text-nowrap fs-8 text-dark">{{ $row['tanggal'] }}</td>
                                                <td>
                                                    <span class="fw-semibold text-dark d-block">{{ $row['keterangan'] }}</span>
                                                    <span class="badge bg-light text-secondary border font-mono fs-9">{{ $row['barcode'] }}</span>
                                                </td>
                                                <td class="fs-8 text-secondary text-nowrap">
                                                    <i class="fa-solid fa-location-dot text-primary me-1"></i>{{ $row['lokasi'] }}
                                                </td>
                                                <td class="text-center font-mono {{ $row['in_l1'] > 0 ? 'fw-bold text-success' : 'text-muted' }}">{{ rtrim(rtrim(number_format($row['in_l1'], 2, '.', ''), '0'), '.') }}</td>
                                                <td class="text-center font-mono {{ $row['in_l2'] > 0 ? 'fw-bold text-success' : 'text-muted' }}">{{ rtrim(rtrim(number_format($row['in_l2'], 2, '.', ''), '0'), '.') }}</td>
                                                <td class="text-center font-mono {{ $row['in_l3'] > 0 ? 'fw-bold text-success' : 'text-muted' }}">{{ rtrim(rtrim(number_format($row['in_l3'], 2, '.', ''), '0'), '.') }}</td>
                                                <td class="text-center font-mono {{ $row['out_l1'] > 0 ? 'fw-bold text-danger' : 'text-muted' }}">{{ rtrim(rtrim(number_format($row['out_l1'], 2, '.', ''), '0'), '.') }}</td>
                                                <td class="text-center font-mono {{ $row['out_l2'] > 0 ? 'fw-bold text-danger' : 'text-muted' }}">{{ rtrim(rtrim(number_format($row['out_l2'], 2, '.', ''), '0'), '.') }}</td>
                                                <td class="text-center font-mono {{ $row['out_l3'] > 0 ? 'fw-bold text-danger' : 'text-muted' }}">{{ rtrim(rtrim(number_format($row['out_l3'], 2, '.', ''), '0'), '.') }}</td>
                                                <td class="fs-8 text-dark text-nowrap">{{ $row['petugas'] }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="table-light fw-bold fs-8">
                                        <tr>
                                            <td colspan="4" class="text-end text-muted text-uppercase">Total {{ $sg['sku'] }}</td>
                                            <td class="text-center font-mono text-success">{{ $totals['in_l1'] ?? 0 }}</td>
                                            <td class="text-center font-mono text-success">{{ $totals['in_l2'] ?? 0 }}</td>
                                            <td class="text-center font-mono text-success">{{ $totals['in_l3'] ?? 0 }}</td>
                                            <td class="text-center font-mono text-danger">{{ $totals['out_l1'] ?? 0 }}</td>
                                            <td class="text-center font-mono text-danger">{{ $totals['out_l2'] ?? 0 }}</td>
                                            <td class="text-center font-mono text-danger">{{ $totals['out_l3'] ?? 0 }}</td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 text-muted border rounded-4 bg-white">
                        <i class="fa-solid fa-layer-group fs-2 d-block mb-2 opacity-25"></i>
                        <div class="fw-semibold text-dark">Belum ada transaksi scan untuk filter &amp; periode ini</div>
                        <small>Ubah rentang tanggal atau filter di atas, atau lakukan scan barang melalui Terminal Scanner.</small>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
