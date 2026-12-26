@extends('layouts.app', [
    'currentModule' => 'barcode-warehouse',
    'currentPage' => 'dashboard',
    'pageTitleClean' => 'Dashboard Inventory',
])

@section('title', 'Dashboard Inventory — Barcode Warehouse')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/warehouse.css') }}">
@endpush

@php
    $totalSku = 48;
    $stockAwal = 1250;
    $stockIn = 640;
    $stockOut = 415;
    $saldoAkhir = $stockAwal + $stockIn - $stockOut;
    $totalTransactions = 124;

    $skuGroups = [
        [
            'id' => 'sku-grp-1',
            'sku' => 'SKU-ULI-001',
            'name' => 'Lifebuoy Bodywash Refill 450ml',
            'cat' => 'Personal Care',
            'rows' => [
                ['tanggal' => '26 Des 2026 10:24', 'keterangan' => 'Penerimaan Gudang Utama', 'barcode' => '8991002101011', 'lokasi' => 'JKT-DC1 · Gudang Utama', 'in_kar' => 12, 'in_pack' => 0, 'in_pcs' => 0, 'out_kar' => 0, 'out_pack' => 0, 'out_pcs' => 0, 'petugas' => 'Budi Santoso'],
                ['tanggal' => '26 Des 2026 09:40', 'keterangan' => 'Pengiriman Depo Bekasi', 'barcode' => '8991002101011', 'lokasi' => 'BKS-01 · Depo Bekasi', 'in_kar' => 0, 'in_pack' => 0, 'in_pcs' => 0, 'out_kar' => 4, 'out_pack' => 2, 'out_pcs' => 0, 'petugas' => 'Rina Wijaya'],
            ],
        ],
        [
            'id' => 'sku-grp-2',
            'sku' => 'SKU-ULI-003',
            'name' => 'Kecap Bango Manis Pouch 520ml',
            'cat' => 'Foods & Seasoning',
            'rows' => [
                ['tanggal' => '26 Des 2026 10:18', 'keterangan' => 'Retur & Repackaging', 'barcode' => '8991002103039', 'lokasi' => 'JKT-DC1 · Gudang Utama', 'in_kar' => 6, 'in_pack' => 4, 'in_pcs' => 12, 'out_kar' => 0, 'out_pack' => 0, 'out_pcs' => 0, 'petugas' => 'Andi Pratama'],
                ['tanggal' => '26 Des 2026 08:50', 'keterangan' => 'Dispatch Outlet Surabaya', 'barcode' => '8991002103046', 'lokasi' => 'SBY-01 · Hub Surabaya', 'in_kar' => 0, 'in_pack' => 0, 'in_pcs' => 0, 'out_kar' => 5, 'out_pack' => 0, 'out_pcs' => 0, 'petugas' => 'Siti Aminah'],
            ],
        ],
    ];
@endphp

@section('content')
<section class="project-header p-4 bg-white border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div class="project-title-area d-flex align-items-center gap-3">
        <div class="rounded-3 d-flex align-items-center justify-content-center text-white bg-primary shadow-xs" style="width: 48px; height: 48px;">
            <i class="fa-solid fa-chart-pie fs-4"></i>
        </div>
        <div>
            <div class="d-flex align-items-center gap-2">
                <h1 class="project-title h4 fw-extrabold mb-0 text-dark">Admin Panel & Monitoring Gudang</h1>
                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle fs-9">UI STATIS</span>
            </div>
            <span class="text-muted fs-7">Ringkasan stok barang, aktivitas scan IN/OUT, dan manajemen data transaksi</span>
        </div>
    </div>

    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('barcode-warehouse.scanner', ['mode' => 'in']) }}" class="btn btn-success px-3 py-2 fw-semibold rounded-3 d-flex align-items-center gap-2 shadow-xs">
            <i class="fa-solid fa-barcode"></i> Mulai Scan IN
        </a>
        <a href="{{ route('barcode-warehouse.scans') }}" class="btn btn-primary px-3 py-2 fw-semibold rounded-3 d-flex align-items-center gap-2 shadow-xs">
            <i class="fa-solid fa-list-check"></i> Manage Data Scan
        </a>
    </div>
</section>

<div class="view-wrapper flex-grow-1 p-4 bg-main">
    <!-- KPI Cards Row 1 -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border rounded-4 shadow-xs bg-white p-3 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted fs-8 fw-bold text-uppercase d-block mb-1">Total SKU Barang</span>
                        <h2 class="fw-extrabold mb-0 text-dark">{{ $totalSku }}</h2>
                        <span class="fs-9 text-muted">Terdaftar dengan Barcode</span>
                    </div>
                    <div class="rounded-3 bg-primary-subtle text-primary p-3">
                        <i class="fa-solid fa-boxes-stacked fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border rounded-4 shadow-xs bg-white p-3 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted fs-8 fw-bold text-uppercase d-block mb-1">Scan Masuk (IN)</span>
                        <h2 class="fw-extrabold mb-0 text-success">+{{ number_format($stockIn, 0, ',', '.') }}</h2>
                        <span class="fs-9 text-success fw-semibold">Total unit masuk</span>
                    </div>
                    <div class="rounded-3 bg-success-subtle text-success p-3">
                        <i class="fa-solid fa-arrow-right-to-bracket fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border rounded-4 shadow-xs bg-white p-3 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted fs-8 fw-bold text-uppercase d-block mb-1">Scan Keluar (OUT)</span>
                        <h2 class="fw-extrabold mb-0 text-danger">-{{ number_format($stockOut, 0, ',', '.') }}</h2>
                        <span class="fs-9 text-danger fw-semibold">Total unit keluar</span>
                    </div>
                    <div class="rounded-3 bg-danger-subtle text-danger p-3">
                        <i class="fa-solid fa-arrow-right-from-bracket fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border rounded-4 shadow-xs bg-white p-3 h-100 border-primary border-opacity-25">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted fs-8 fw-bold text-uppercase d-block mb-1">Total Transaksi Scan</span>
                        <h2 class="fw-extrabold mb-0 text-primary">{{ $totalTransactions }}</h2>
                        <span class="fs-9 text-dark fw-semibold">Tercatat otomatis</span>
                    </div>
                    <div class="rounded-3 bg-primary-subtle text-primary p-3">
                        <i class="fa-solid fa-database fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- KPI Cards Row 2 -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border rounded-4 shadow-xs bg-white p-3 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted fs-8 fw-bold text-uppercase d-block mb-1">Stock Awal</span>
                        <h2 class="fw-extrabold mb-0 text-dark">{{ number_format($stockAwal, 0, ',', '.') }}</h2>
                        <span class="fs-9 text-muted">Saldo awal periode</span>
                    </div>
                    <div class="rounded-3 bg-secondary-subtle text-secondary p-3">
                        <i class="fa-solid fa-warehouse fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border rounded-4 shadow-xs bg-white p-3 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted fs-8 fw-bold text-uppercase d-block mb-1">Stock In</span>
                        <h2 class="fw-extrabold mb-0 text-success">+{{ number_format($stockIn, 0, ',', '.') }}</h2>
                        <span class="fs-9 text-success fw-semibold">Total barang masuk</span>
                    </div>
                    <div class="rounded-3 bg-success-subtle text-success p-3">
                        <i class="fa-solid fa-circle-plus fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border rounded-4 shadow-xs bg-white p-3 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted fs-8 fw-bold text-uppercase d-block mb-1">Stock Out</span>
                        <h2 class="fw-extrabold mb-0 text-danger">-{{ number_format($stockOut, 0, ',', '.') }}</h2>
                        <span class="fs-9 text-danger fw-semibold">Total barang keluar</span>
                    </div>
                    <div class="rounded-3 bg-danger-subtle text-danger p-3">
                        <i class="fa-solid fa-circle-minus fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border rounded-4 shadow-xs bg-white p-3 h-100" style="border-color: rgba(79, 70, 229, 0.3) !important;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted fs-8 fw-bold text-uppercase d-block mb-1">Saldo Akhir</span>
                        <h2 class="fw-extrabold mb-0 text-primary">{{ number_format($saldoAkhir, 0, ',', '.') }}</h2>
                        <span class="fs-9 text-muted">Stock Awal + In − Out</span>
                    </div>
                    <div class="rounded-3 bg-primary-subtle text-primary p-3">
                        <i class="fa-solid fa-scale-balanced fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Grouped Per-SKU Scan Summary -->
    <div class="row g-4">
        <div class="col-12">
            <div class="card border rounded-4 shadow-xs bg-white overflow-hidden">
                <div class="p-3 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h6 class="fw-bold text-dark mb-0"><i class="fa-solid fa-layer-group text-primary me-2"></i> Ringkasan Scan IN & OUT (Grouped Per SKU)</h6>
                        <span class="fs-9 text-muted">1 SKU dapat memiliki beberapa barcode berbeda dari aktivitas scan gudang</span>
                    </div>
                    <a href="{{ route('barcode-warehouse.scans') }}" class="fs-8 fw-semibold text-decoration-none">Kelola Semua &raquo;</a>
                </div>

                <div class="p-3 d-flex flex-column gap-3 bg-main">
                    @foreach($skuGroups as $sg)
                        @php
                            $rows = collect($sg['rows']);
                            $totInKar = $rows->sum('in_kar');
                            $totInPack = $rows->sum('in_pack');
                            $totInPcs = $rows->sum('in_pcs');
                            $totOutKar = $rows->sum('out_kar');
                            $totOutPack = $rows->sum('out_pack');
                            $totOutPcs = $rows->sum('out_pcs');
                        @endphp
                        <div class="border rounded-4 overflow-hidden bg-white shadow-xs">
                            <div class="px-3 py-2 bg-light border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-primary text-white font-mono fs-9 px-2.5 py-1">{{ $sg['sku'] }}</span>
                                    <strong class="text-dark fs-7">{{ $sg['name'] }}</strong>
                                    <span class="text-muted fs-9 d-none d-sm-inline">· {{ $sg['cat'] }}</span>
                                </div>
                                <div class="d-flex align-items-center gap-1">
                                    <span class="badge bg-white text-dark border fs-9 font-mono">{{ $rows->count() }} Transaksi</span>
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
                                            @foreach($rows as $i => $row)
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
                                                    <td class="text-center font-mono {{ $row['in_kar'] > 0 ? 'fw-bold text-success' : 'text-muted' }}">{{ $row['in_kar'] }}</td>
                                                    <td class="text-center font-mono {{ $row['in_pack'] > 0 ? 'fw-bold text-success' : 'text-muted' }}">{{ $row['in_pack'] }}</td>
                                                    <td class="text-center font-mono {{ $row['in_pcs'] > 0 ? 'fw-bold text-success' : 'text-muted' }}">{{ $row['in_pcs'] }}</td>
                                                    <td class="text-center font-mono {{ $row['out_kar'] > 0 ? 'fw-bold text-danger' : 'text-muted' }}">{{ $row['out_kar'] }}</td>
                                                    <td class="text-center font-mono {{ $row['out_pack'] > 0 ? 'fw-bold text-danger' : 'text-muted' }}">{{ $row['out_pack'] }}</td>
                                                    <td class="text-center font-mono {{ $row['out_pcs'] > 0 ? 'fw-bold text-danger' : 'text-muted' }}">{{ $row['out_pcs'] }}</td>
                                                    <td class="fs-8 text-dark text-nowrap">{{ $row['petugas'] }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot class="table-light fw-bold fs-8">
                                            <tr>
                                                <td colspan="4" class="text-end text-muted text-uppercase">Total {{ $sg['sku'] }}</td>
                                                <td class="text-center font-mono text-success">{{ $totInKar }}</td>
                                                <td class="text-center font-mono text-success">{{ $totInPack }}</td>
                                                <td class="text-center font-mono text-success">{{ $totInPcs }}</td>
                                                <td class="text-center font-mono text-danger">{{ $totOutKar }}</td>
                                                <td class="text-center font-mono text-danger">{{ $totOutPack }}</td>
                                                <td class="text-center font-mono text-danger">{{ $totOutPcs }}</td>
                                                <td></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
