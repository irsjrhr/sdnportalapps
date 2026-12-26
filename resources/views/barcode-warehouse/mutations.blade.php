@extends('layouts.app', [
    'currentModule' => 'barcode-warehouse',
    'currentPage' => 'mutations',
    'pageTitleClean' => 'Log Mutasi Stok',
])

@section('title', 'Log Mutasi Stok Barang — Barcode Warehouse')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/warehouse.css') }}">
@endpush

@php
    $mutations = [
        ['created_at_label' => '26 Des 2026 10:24', 'item_name' => 'Lifebuoy Bodywash Refill 450ml', 'barcode' => '8991002101011', 'branch_name' => 'JKT-DC1 · Gudang Utama Jakarta', 'type' => 'IN', 'qty' => 12, 'uom' => 'Karton', 'stock_before' => 228, 'stock_after' => 240, 'operator_name' => 'Budi Santoso', 'is_deleted' => false],
        ['created_at_label' => '26 Des 2026 10:18', 'item_name' => 'Kecap Bango Manis Pouch 520ml', 'barcode' => '8991002103039', 'branch_name' => 'BKS-01 · Depo Bekasi Timur', 'type' => 'OUT', 'qty' => 5, 'uom' => 'Karton', 'stock_before' => 325, 'stock_after' => 320, 'operator_name' => 'Rina Wijaya', 'is_deleted' => false],
        ['created_at_label' => '26 Des 2026 09:55', 'item_name' => 'Pepsodent White 190gr', 'barcode' => '8991002102025', 'branch_name' => 'JKT-DC1 · Gudang Utama Jakarta', 'type' => 'IN', 'qty' => 8, 'uom' => 'Pack', 'stock_before' => 177, 'stock_after' => 185, 'operator_name' => 'Andi Pratama', 'is_deleted' => false],
        ['created_at_label' => '25 Des 2026 14:30', 'item_name' => 'Rinso Anti Noda Molto 770gr', 'barcode' => '8991002104043', 'branch_name' => 'SBY-01 · Hub Surabaya', 'type' => 'OUT', 'qty' => 3, 'uom' => 'Karton', 'stock_before' => 98, 'stock_after' => 95, 'operator_name' => 'Siti Aminah', 'is_deleted' => true],
    ];
@endphp

@section('content')
<section class="project-header p-4 bg-white border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div class="project-title-area d-flex align-items-center gap-3">
        <div class="rounded-3 d-flex align-items-center justify-content-center text-white bg-primary shadow-xs" style="width: 48px; height: 48px;">
            <i class="fa-solid fa-right-left fs-4"></i>
        </div>
        <div>
            <div class="d-flex align-items-center gap-2">
                <h1 class="project-title h4 fw-extrabold mb-0 text-dark">Log Mutasi & Pergerakan Stok</h1>
                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle fs-9">UI STATIS</span>
            </div>
            <span class="text-muted fs-7">Audit trail lengkap setiap perubahan stok barang (IN, OUT, Adjustment) di gudang</span>
        </div>
    </div>
</section>

<div class="view-wrapper flex-grow-1 p-4 bg-main">
    <div class="card border rounded-4 shadow-xs bg-white overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 fs-7">
                <thead class="table-light fs-8 text-uppercase text-muted">
                    <tr>
                        <th class="ps-4">Waktu</th>
                        <th>Barcode & Barang</th>
                        <th>Cabang</th>
                        <th>Jenis Mutasi</th>
                        <th>Qty & UOM</th>
                        <th>Stok Sebelum</th>
                        <th>Stok Sesudah</th>
                        <th class="pe-4">Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mutations as $m)
                        @php $isDeleted = !empty($m['is_deleted']); @endphp
                        <tr class="{{ $isDeleted ? 'opacity-60 bg-slate-50 dark:bg-slate-800/20 soft-deleted-row' : '' }}">
                            <td class="ps-4 fs-8 text-muted">{{ $m['created_at_label'] }}</td>
                            <td>
                                <strong class="text-dark d-block">{{ $m['item_name'] }}</strong>
                                <span class="badge bg-light text-dark border font-mono fs-9">{{ $m['barcode'] }}</span>
                            </td>
                            <td class="fs-8 text-secondary">{{ $m['branch_name'] }}</td>
                            <td>
                                @if($m['type'] === 'OUT')
                                    <span class="badge bg-danger-subtle text-danger">OUT</span>
                                @else
                                    <span class="badge bg-success-subtle text-success">{{ $m['type'] }}</span>
                                @endif
                            </td>
                            <td class="fw-bold">{{ $m['qty'] }} {{ $m['uom'] }}</td>
                            <td class="font-mono text-muted">{{ $m['stock_before'] }}</td>
                            <td class="font-mono fw-bold text-primary">{{ $m['stock_after'] }}</td>
                            <td class="pe-4 fs-8">{{ $m['operator_name'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
