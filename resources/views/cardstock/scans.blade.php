@extends('layouts.app', [
    'currentModule' => 'cardstock',
    'currentPage' => 'scans',
    'pageTitleClean' => 'Manage Data Scan',
])

@section('title', 'Manage Data Scan — Cardstock')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/warehouse.css') }}?v={{ filemtime(public_path('assets/css/warehouse.css')) }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endpush

@php
    $branches = [
        ['id' => 1, 'code' => 'JKT-DC1', 'name' => 'Gudang Utama Jakarta', 'city' => 'Jakarta Timur'],
        ['id' => 2, 'code' => 'BKS-01',  'name' => 'Depo Bekasi Timur',    'city' => 'Bekasi'],
        ['id' => 3, 'code' => 'SBY-01',  'name' => 'Hub Surabaya',         'city' => 'Surabaya'],
    ];

    $today = date('Y-m-d');
    $yesterday = date('Y-m-d', strtotime('-1 day'));

    $initialScans = [
        ['id' => 1, 'branch_id' => 1, 'branch_code' => 'JKT-DC1', 'branch_name' => 'Gudang Utama Jakarta', 'branch_city' => 'Jakarta Timur', 'barcode' => '8991002101011', 'sku' => 'SKU-ULI-001', 'item_name' => 'Lifebuoy Bodywash Refill 450ml', 'category_name' => 'Personal Care', 'type' => 'IN', 'qty' => 12, 'uom' => 'Karton', 'operator_name' => 'Budi Santoso', 'scan_date' => $today, 'scan_date_label' => 'Hari Ini · 10:24', 'is_deleted' => false],
        ['id' => 2, 'branch_id' => 1, 'branch_code' => 'JKT-DC1', 'branch_name' => 'Gudang Utama Jakarta', 'branch_city' => 'Jakarta Timur', 'barcode' => '8991002102025', 'sku' => 'SKU-ULI-002', 'item_name' => 'Pepsodent White 190gr', 'category_name' => 'Oral Care', 'type' => 'IN', 'qty' => 8, 'uom' => 'Pack', 'operator_name' => 'Andi Pratama', 'scan_date' => $today, 'scan_date_label' => 'Hari Ini · 09:55', 'is_deleted' => false],
        ['id' => 3, 'branch_id' => 2, 'branch_code' => 'BKS-01', 'branch_name' => 'Depo Bekasi Timur', 'branch_city' => 'Bekasi', 'barcode' => '8991002103039', 'sku' => 'SKU-ULI-003', 'item_name' => 'Kecap Bango Manis Pouch 520ml', 'category_name' => 'Foods & Seasoning', 'type' => 'OUT', 'qty' => 5, 'uom' => 'Karton', 'operator_name' => 'Rina Wijaya', 'scan_date' => $yesterday, 'scan_date_label' => 'Kemarin · 16:10', 'is_deleted' => false],
        ['id' => 4, 'branch_id' => 3, 'branch_code' => 'SBY-01', 'branch_name' => 'Hub Surabaya', 'branch_city' => 'Surabaya', 'barcode' => '8991002104043', 'sku' => 'SKU-ULI-004', 'item_name' => 'Rinso Anti Noda Molto 770gr', 'category_name' => 'Home Care', 'type' => 'OUT', 'qty' => 3, 'uom' => 'Karton', 'operator_name' => 'Siti Aminah', 'scan_date' => $yesterday, 'scan_date_label' => 'Kemarin · 14:30', 'is_deleted' => true],
    ];
@endphp

@section('content')
<section class="project-header p-4 bg-white border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div class="project-title-area d-flex align-items-center gap-3">
        <div class="rounded-3 d-flex align-items-center justify-content-center text-white bg-primary shadow-xs" style="width: 48px; height: 48px;">
            <i class="fa-solid fa-list-check fs-4"></i>
        </div>
        <div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <h1 class="project-title h4 fw-extrabold mb-0 text-dark">Manage Data Scan (Grouped Per Cabang)</h1>
                <span class="badge bg-primary text-white rounded-pill fs-8">Per-Cabang & Per-Item</span>
                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle fs-9">UI STATIS</span>
            </div>
            <span class="text-muted fs-7">Data item hasil scan dikelompokkan per cabang dengan filter cabang, kalender, & withTrashed</span>
        </div>
    </div>
</section>

<div class="view-wrapper flex-grow-1 p-3 p-md-4 bg-main">
    <div class="filter-control-card mb-4 p-3 p-md-4">
        <div class="row g-3 align-items-end">
            <div class="col-12 col-md-6 col-xl-4">
                <label class="form-label fs-9 fw-bold text-uppercase text-muted mb-1">Pencarian Cepat</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-search text-muted"></i></span>
                    <input type="text" id="filterSearchInput" class="form-control border-start-0"
                           placeholder="Cari Barcode / SKU / Barang / Operator..." oninput="renderStaticScans()">
                </div>
            </div>

            <div class="col-12 col-md-6 col-xl-3">
                <label class="form-label fs-9 fw-bold text-uppercase text-muted mb-1">Filter Cabang</label>
                <select id="filterBranchSelect" class="form-select form-select-sm" onchange="renderStaticScans()">
                    <option value="">Semua Cabang</option>
                    @foreach($branches as $b)
                        <option value="{{ $b['id'] }}">{{ $b['name'] }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-6 col-xl-3">
                <label class="form-label fs-9 fw-bold text-uppercase text-muted mb-1">Filter Tanggal (Calendar)</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light border-end-0 text-primary"><i class="fa-regular fa-calendar-days"></i></span>
                    <input type="text" id="filterDateRange" class="form-control border-start-0 bg-white cursor-pointer"
                           placeholder="Pilih rentang tanggal..." readonly>
                    <button type="button" class="btn btn-light border" onclick="clearDateFilter()" title="Hapus Tanggal">
                        <i class="fa-solid fa-xmark text-muted"></i>
                    </button>
                </div>
            </div>

            <div class="col-12 col-md-6 col-xl-2">
                <label class="form-label fs-9 fw-bold text-uppercase text-muted mb-1">Tipe Scan</label>
                <select id="filterTypeSelect" class="form-select form-select-sm" onchange="renderStaticScans()">
                    <option value="">Semua (IN & OUT)</option>
                    <option value="IN">Barang Masuk (IN)</option>
                    <option value="OUT">Barang Keluar (OUT)</option>
                </select>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mt-3 pt-3 border-top">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="fs-9 fw-bold text-uppercase text-muted me-1">Mode Data:</span>
                <div class="trashed-pill-group" role="group" aria-label="Filter withTrashed">
                    <button type="button" class="trashed-pill-btn active" data-status="" onclick="setStatusFilter(this, '')">
                        <i class="fa-solid fa-layer-group"></i> Semua (withTrashed)
                        <span class="badge bg-primary-subtle text-primary rounded-pill" id="countAllBadge">0</span>
                    </button>
                    <button type="button" class="trashed-pill-btn" data-status="active" onclick="setStatusFilter(this, 'active')">
                        <i class="fa-solid fa-circle-check text-success"></i> Active
                        <span class="badge bg-success-subtle text-success rounded-pill" id="countActiveBadge">0</span>
                    </button>
                    <button type="button" class="trashed-pill-btn" data-status="deleted" onclick="setStatusFilter(this, 'deleted')">
                        <i class="fa-solid fa-trash-can text-danger"></i> Deleted
                        <span class="badge bg-danger-subtle text-danger rounded-pill" id="countDeletedBadge">0</span>
                    </button>
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="fs-9 fw-bold text-uppercase text-muted">Cepat:</span>
                <button type="button" class="date-preset-btn active" onclick="applyDatePreset(this, 'all')">Semua</button>
                <button type="button" class="date-preset-btn" onclick="applyDatePreset(this, 'today')">Hari Ini</button>
                <button type="button" class="date-preset-btn" onclick="applyDatePreset(this, 'yesterday')">Kemarin</button>
                <button type="button" class="date-preset-btn" onclick="applyDatePreset(this, '7days')">7 Hari</button>
                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-2.5 py-1 fs-9 fw-semibold ms-1" onclick="resetFilters()" title="Reset Semua Filter">
                    <i class="fa-solid fa-rotate-left me-1"></i> Reset
                </button>
            </div>
        </div>
    </div>

    <div id="asyncScansContainer"></div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
const scanRecords = @json($initialScans);
let currentStatusFilter = '';
let selectedDateStart = '';
let selectedDateEnd = '';
let fpInstance = null;

document.addEventListener('DOMContentLoaded', function () {
    if (typeof flatpickr !== 'undefined') {
        fpInstance = flatpickr('#filterDateRange', {
            mode: 'range',
            dateFormat: 'Y-m-d',
            altInput: true,
            altFormat: 'd M Y',
            altInputClass: 'form-control form-control-sm border-start-0 bg-white cursor-pointer',
            allowInput: false,
            onChange: function (selectedDates) {
                if (selectedDates.length === 1) {
                    const d = fpInstance.formatDate(selectedDates[0], 'Y-m-d');
                    selectedDateStart = d;
                    selectedDateEnd = d;
                } else if (selectedDates.length === 2) {
                    selectedDateStart = fpInstance.formatDate(selectedDates[0], 'Y-m-d');
                    selectedDateEnd = fpInstance.formatDate(selectedDates[1], 'Y-m-d');
                } else {
                    selectedDateStart = '';
                    selectedDateEnd = '';
                }
                document.querySelectorAll('.date-preset-btn').forEach(b => b.classList.remove('active'));
                renderStaticScans();
            }
        });
    }
    renderStaticScans();
});

function setStatusFilter(btn, status) {
    currentStatusFilter = status;
    document.querySelectorAll('.trashed-pill-btn').forEach((b) => b.classList.remove('active', 'active-deleted'));
    btn.classList.add(status === 'deleted' ? 'active-deleted' : 'active');
    renderStaticScans();
}

function applyDatePreset(btn, preset) {
    document.querySelectorAll('.date-preset-btn').forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');

    const now = new Date();
    const fmt = (d) => d.toISOString().slice(0, 10);
    const today = fmt(now);
    const yest = new Date(now); yest.setDate(now.getDate() - 1);
    const seven = new Date(now); seven.setDate(now.getDate() - 7);

    if (preset === 'today') {
        selectedDateStart = today; selectedDateEnd = today;
        if (fpInstance) fpInstance.setDate([today, today], false);
    } else if (preset === 'yesterday') {
        selectedDateStart = fmt(yest); selectedDateEnd = fmt(yest);
        if (fpInstance) fpInstance.setDate([fmt(yest), fmt(yest)], false);
    } else if (preset === '7days') {
        selectedDateStart = fmt(seven); selectedDateEnd = today;
        if (fpInstance) fpInstance.setDate([fmt(seven), today], false);
    } else {
        selectedDateStart = ''; selectedDateEnd = '';
        if (fpInstance) fpInstance.clear();
    }
    renderStaticScans();
}

function clearDateFilter() {
    applyDatePreset(document.querySelector('.date-preset-btn'), 'all');
}

function resetFilters() {
    document.getElementById('filterSearchInput').value = '';
    document.getElementById('filterBranchSelect').value = '';
    document.getElementById('filterTypeSelect').value = '';
    setStatusFilter(document.querySelector('.trashed-pill-btn[data-status=""]'), '');
    clearDateFilter();
}

function renderStaticScans() {
    document.getElementById('countAllBadge').innerText = scanRecords.length;
    document.getElementById('countActiveBadge').innerText = scanRecords.filter(s => !s.is_deleted).length;
    document.getElementById('countDeletedBadge').innerText = scanRecords.filter(s => s.is_deleted).length;

    const search = document.getElementById('filterSearchInput').value.trim().toLowerCase();
    const branchId = document.getElementById('filterBranchSelect').value;
    const type = document.getElementById('filterTypeSelect').value;

    const filtered = scanRecords.filter((s) => {
        if (currentStatusFilter === 'active' && s.is_deleted) return false;
        if (currentStatusFilter === 'deleted' && !s.is_deleted) return false;
        if (branchId && String(s.branch_id) !== branchId) return false;
        if (type && s.type !== type) return false;
        if (selectedDateStart && s.scan_date < selectedDateStart) return false;
        if (selectedDateEnd && s.scan_date > selectedDateEnd) return false;
        if (search && !`${s.barcode} ${s.sku} ${s.item_name} ${s.operator_name} ${s.branch_name}`.toLowerCase().includes(search)) return false;
        return true;
    });

    const container = document.getElementById('asyncScansContainer');
    if (filtered.length === 0) {
        container.innerHTML = `<div class="card border rounded-4 shadow-xs bg-white p-5 text-center"><i class="fa-regular fa-calendar-xmark fs-1 text-muted opacity-50 mb-2"></i><h6 class="fw-bold text-dark mb-1">Tidak Ada Data yang Cocok</h6><p class="fs-8 text-muted mb-0">Coba ubah kata kunci, cabang, status withTrashed, atau rentang tanggal pada kalender.</p></div>`;
        return;
    }

    const grouped = {};
    filtered.forEach((s) => {
        if (!grouped[s.branch_id]) grouped[s.branch_id] = [];
        grouped[s.branch_id].push(s);
    });

    container.innerHTML = `<div class="d-flex flex-column gap-4">` + Object.entries(grouped).map(([bId, items]) => {
        const first = items[0];
        const activeCount = items.filter(i => !i.is_deleted).length;
        const inCount = items.filter(i => i.type === 'IN' && !i.is_deleted).length;
        const outCount = items.filter(i => i.type === 'OUT' && !i.is_deleted).length;

        const rowsHtml = items.map((scan) => {
            const del = scan.is_deleted;
            const typeBadge = del
                ? `<span class="badge bg-secondary">${scan.type}</span>`
                : (scan.type === 'OUT'
                    ? `<span class="badge bg-danger text-white px-2.5 py-1"><i class="fa-solid fa-arrow-up me-1"></i> OUT</span>`
                    : `<span class="badge bg-success text-white px-2.5 py-1"><i class="fa-solid fa-arrow-down me-1"></i> IN</span>`);
            const actionsHtml = del
                ? `<button type="button" class="btn btn-sm btn-outline-success" onclick="toggleScanTrash(${scan.id}, false)"><i class="fa-solid fa-rotate-left"></i> Restore</button>`
                : `<button type="button" class="btn btn-sm btn-light border text-primary me-1" onclick="openEditScanModal(${scan.id})"><i class="fa-solid fa-pen"></i></button>
                   <button type="button" class="btn btn-sm btn-light border text-danger" onclick="toggleScanTrash(${scan.id}, true)"><i class="fa-solid fa-trash"></i></button>`;

            return `
                <tr class="${del ? 'opacity-60 bg-slate-50 dark:bg-slate-800/20 soft-deleted-row' : ''}">
                    <td class="ps-4"><span class="badge bg-light ${del ? 'text-muted' : 'text-dark'} border font-mono">${scan.barcode}</span></td>
                    <td><span class="badge ${del ? 'bg-light text-muted border' : 'bg-primary-subtle text-primary border border-primary-subtle'} font-mono">${scan.sku}</span></td>
                    <td><strong class="${del ? 'text-muted fw-normal' : 'text-dark'} d-block">${scan.item_name}</strong><span class="fs-9 text-muted">${scan.category_name}</span></td>
                    <td>${typeBadge}</td>
                    <td class="fw-bold ${del ? 'text-muted fw-normal' : 'text-dark'}">${scan.qty}</td>
                    <td><span class="badge bg-light ${del ? 'text-muted' : 'text-dark'} border font-mono">${scan.uom}</span></td>
                    <td><strong class="${del ? 'text-muted fw-normal' : 'text-dark'} d-block fs-8">${scan.operator_name}</strong><span class="text-muted fs-9">${scan.scan_date_label}</span></td>
                    <td>${del ? '<span class="badge bg-danger-subtle text-danger border border-danger">Deleted</span>' : '<span class="badge bg-success-subtle text-success">Active</span>'}</td>
                    <td class="pe-4 text-end text-nowrap">${actionsHtml}</td>
                </tr>
            `;
        }).join('');

        return `
            <div class="card border rounded-4 shadow-xs bg-white overflow-hidden">
                <div class="p-3 border-bottom bg-light d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-3 bg-primary text-white fw-bold d-flex align-items-center justify-content-center shadow-xs" style="width: 40px; height: 40px;"><i class="fa-solid fa-warehouse"></i></div>
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <h6 class="fw-extrabold text-dark mb-0">${first.branch_name}</h6>
                                <span class="badge bg-white text-dark border font-mono fs-9">${first.branch_code}</span>
                                <span class="badge bg-white text-dark border fs-9">${items.length} Item</span>
                            </div>
                            <span class="fs-9 text-muted">${first.branch_city}</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        ${inCount > 0 ? `<span class="badge bg-success-subtle text-success border border-success-subtle fs-9">${inCount} IN</span>` : ''}
                        ${outCount > 0 ? `<span class="badge bg-danger-subtle text-danger border border-danger-subtle fs-9">${outCount} OUT</span>` : ''}
                        <span class="badge bg-primary-subtle text-primary fs-9">${activeCount} Active</span>
                        <button type="button" class="btn btn-sm btn-light border px-2 py-1" data-bs-toggle="collapse" data-bs-target="#collapse-branch-${bId}" aria-expanded="true"><i class="fa-solid fa-chevron-down fs-9"></i></button>
                    </div>
                </div>
                <div class="collapse show" id="collapse-branch-${bId}">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 fs-7">
                            <thead class="table-light fs-8 text-uppercase text-muted">
                                <tr><th class="ps-4">Barcode</th><th>SKU</th><th>Nama Barang</th><th>Tipe</th><th>Qty</th><th>UOM</th><th>Operator & Waktu</th><th>Deleted</th><th class="pe-4 text-end">Aksi Admin</th></tr>
                            </thead>
                            <tbody>${rowsHtml}</tbody>
                        </table>
                    </div>
                </div>
            </div>
        `;
    }).join('') + `</div>`;
}

function toggleScanTrash(id, isDeleted) {
    const rec = scanRecords.find(s => s.id === id);
    if (!rec) return;
    rec.is_deleted = isDeleted;
    renderStaticScans();
    if (typeof window.showAppToast === 'function') {
        window.showAppToast(isDeleted ? 'Data scan di-soft delete (UI statis).' : 'Data scan berhasil di-restore (UI statis).', isDeleted ? 'warning' : 'success');
    }
}

function openEditScanModal(id) {
    const rec = scanRecords.find(s => s.id === id);
    if (!rec) return;
    Swal.fire({
        title: `Edit Item: ${rec.item_name}`,
        html: `
            <div class="text-start">
                <label class="form-label fs-8 fw-bold text-muted">Qty</label>
                <input id="swalEditQty" type="number" class="form-control form-control-sm mb-3" value="${rec.qty}" min="1" required>
                <label class="form-label fs-8 fw-bold text-muted">UOM</label>
                <select id="swalEditUom" class="form-select form-select-sm font-mono">
                    ${['Karton', 'Pack', 'Pcs'].map(u => `<option value="${u}" ${u === rec.uom ? 'selected' : ''}>${u}</option>`).join('')}
                </select>
            </div>
        `,
        showCancelButton: true,
        confirmButtonColor: '#4f46e5',
        confirmButtonText: 'Simpan Perubahan',
        preConfirm: () => {
            rec.qty = Math.max(1, parseInt(document.getElementById('swalEditQty').value || '1', 10));
            rec.uom = document.getElementById('swalEditUom').value;
        }
    }).then((res) => {
        if (res.isConfirmed) {
            renderStaticScans();
            if (typeof window.showAppToast === 'function') {
                window.showAppToast('Perubahan disimpan (UI statis).', 'success');
            }
        }
    });
}
</script>
@endpush
