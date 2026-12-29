@extends('layouts.app', [
    'currentModule' => 'cardstock',
    'currentPage' => 'mutations',
    'pageTitleClean' => 'Log Mutasi Stok',
])

@section('title', 'Log Mutasi Stok Barang — Cardstock')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/warehouse.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/flatpickr/flatpickr.min.css') }}">
@endpush

@section('content')
<section class="project-header p-4 bg-white border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div class="project-title-area d-flex align-items-center gap-3">
        <div class="rounded-3 d-flex align-items-center justify-content-center text-white bg-primary shadow-xs" style="width: 48px; height: 48px;">
            <i class="fa-solid fa-right-left fs-4"></i>
        </div>
        <div>
            <div class="d-flex align-items-center gap-2">
                <h1 class="project-title h4 fw-extrabold mb-0 text-dark">Log Mutasi &amp; Pergerakan Stok</h1>
                <span class="badge bg-success-subtle text-success border border-success-subtle fs-9">LIVE DB</span>
            </div>
            <span class="text-muted fs-7">Audit trail lengkap setiap perubahan transaksi stok barang (IN, OUT, Koreksi, &amp; Hapus) di gudang</span>
        </div>
    </div>

    <div class="d-flex align-items-center gap-2">
        @can('cardstock.scans.view')
            <a href="{{ route('cardstock.scans') }}" class="btn btn-outline-primary btn-sm rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2">
                <i class="fa-solid fa-list-check"></i> Manage Data Scan
            </a>
        @endcan
        @can('cardstock.dashboard.view')
            <a href="{{ route('cardstock.dashboard') }}" class="btn btn-primary btn-sm rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2 shadow-xs">
                <i class="fa-solid fa-chart-pie"></i> Dashboard
            </a>
        @endcan
    </div>
</section>

<div class="view-wrapper flex-grow-1 p-4 bg-main">
    {{-- Filter Bar (Seragam dengan Dashboard & Manage Data Scan — Submit-Only) --}}
    <div class="card border rounded-4 shadow-xs bg-white p-3 mb-4">
        <form id="mutationsFilterForm" class="row g-2 align-items-end">
            <div class="col-12 col-md-6 col-xl-3">
                <label class="form-label fs-9 fw-bold text-uppercase text-muted mb-1">Periode Tanggal (Calendar)</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light border-end-0 text-primary">
                        <i class="fa-regular fa-calendar-days"></i>
                    </span>
                    <input type="text" id="filterMutationDateRange" class="form-control border-start-0 bg-white cursor-pointer"
                           placeholder="Pilih rentang tanggal..." readonly>
                    <button type="button" class="btn btn-light border" id="btnClearMutationDate" title="Hapus Tanggal">
                        <i class="fa-solid fa-xmark text-muted"></i>
                    </button>
                </div>
                <input type="hidden" id="filterMutationDateFrom" name="date_from" value="{{ $defaultDate }}">
                <input type="hidden" id="filterMutationDateTo" name="date_to" value="{{ $defaultDate }}">
            </div>

            <div class="col-12 col-sm-6 col-xl-2">
                <label class="form-label fs-9 fw-bold text-uppercase text-muted mb-1">Cabang</label>
                <select id="filterMutationCabang" name="kode_cabang" class="form-select form-select-sm">
                    <option value="">Semua Cabang Akses</option>
                    @foreach ($cabangs as $cab)
                        <option value="{{ $cab->kode_cabang }}">{{ $cab->kode_cabang }} · {{ $cab->nama_cabang }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-sm-6 col-xl-2">
                <label class="form-label fs-9 fw-bold text-uppercase text-muted mb-1">Aksi Mutasi</label>
                <select id="filterMutationAction" name="action" class="form-select form-select-sm">
                    <option value="">Semua Aksi</option>
                    <option value="ITEM_ADDED">Scan Baru (ITEM_ADDED)</option>
                    <option value="ITEM_UPDATED">Koreksi Qty (ITEM_UPDATED)</option>
                    <option value="ITEM_DELETED">Hapus Item (ITEM_DELETED)</option>
                    <option value="HEADER_CREATED">Sesi Baru (HEADER_CREATED)</option>
                </select>
            </div>

            <div class="col-6 col-sm-4 col-xl-1">
                <label class="form-label fs-9 fw-bold text-uppercase text-muted mb-1">Tipe</label>
                <select id="filterMutationTipe" name="tipe" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    <option value="IN">IN</option>
                    <option value="OUT">OUT</option>
                </select>
            </div>

            <div class="col-12 col-sm-8 col-xl-4">
                <label class="form-label fs-9 fw-bold text-uppercase text-muted mb-1">Cari SKU / Sesi / Petugas / Keterangan</label>
                <div class="input-group input-group-sm">
                    <input type="text" id="filterMutationSearch" name="search" class="form-control"
                           placeholder="SKU / Kode Sesi / Petugas...">
                    <button type="submit" class="btn btn-primary fw-semibold px-3">
                        <i class="fa-solid fa-magnifying-glass me-1"></i> Cari
                    </button>
                    <button type="button" id="btnResetMutationFilter" class="btn btn-light border" title="Reset Filter">
                        <i class="fa-solid fa-rotate-left"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div id="asyncMutationsContainer">
        <div class="text-center py-5 text-muted">
            <div class="spinner-border text-primary mb-2" role="status"></div>
            <div class="small">Memuat log mutasi stok...</div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/vendor/flatpickr/flatpickr.min.js') }}"></script>
<script src="{{ asset('assets/vendor/flatpickr/id.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const asyncUrl = @json(route('cardstock.mutations.async'));
    const form = document.getElementById('mutationsFilterForm');
    const container = document.getElementById('asyncMutationsContainer');
    const inputDateFrom = document.getElementById('filterMutationDateFrom');
    const inputDateTo = document.getElementById('filterMutationDateTo');
    const defaultDate = @json($defaultDate);
    let fpInstance = null;

    const parseYmd = (ymd) => {
        const [y, m, d] = String(ymd).split('-').map(Number);
        return new Date(y, (m || 1) - 1, d || 1);
    };

    const formatYmd = (d) => {
        const y = d.getFullYear();
        const m = String(d.getMonth() + 1).padStart(2, '0');
        const day = String(d.getDate()).padStart(2, '0');
        return `${y}-${m}-${day}`;
    };

    if (typeof window.flatpickr === 'function') {
        fpInstance = window.flatpickr('#filterMutationDateRange', {
            mode: 'range',
            locale: 'id',
            dateFormat: 'd M Y',
            defaultDate: [parseYmd(defaultDate), parseYmd(defaultDate)],
            allowInput: false,
            onChange: function (selectedDates) {
                if (selectedDates.length === 1) {
                    const d = formatYmd(selectedDates[0]);
                    inputDateFrom.value = d;
                    inputDateTo.value = d;
                } else if (selectedDates.length >= 2) {
                    inputDateFrom.value = formatYmd(selectedDates[0]);
                    inputDateTo.value = formatYmd(selectedDates[1]);
                } else {
                    inputDateFrom.value = '';
                    inputDateTo.value = '';
                }
            }
        });
    }

    function getParamsObject(page = 1) {
        const obj = { page };
        for (const [k, v] of new FormData(form).entries()) {
            obj[k] = v;
        }
        return obj;
    }

    function loadMutationsAsync(page = 1) {
        const paramsObj = getParamsObject(page);
        if (typeof window.AppApi !== 'undefined' && typeof window.AppApi.loadHtml === 'function') {
            window.AppApi.loadHtml(asyncUrl, paramsObj, '#asyncMutationsContainer');
            return;
        }

        const qs = new URLSearchParams(paramsObj).toString();
        fetch(asyncUrl + (qs ? '?' + qs : ''), { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then((r) => r.text())
            .then((html) => {
                container.innerHTML = html;
            });
    }

    form?.addEventListener('submit', function (e) {
        e.preventDefault();
        loadMutationsAsync(1);
    });

    document.getElementById('btnClearMutationDate')?.addEventListener('click', function () {
        inputDateFrom.value = '';
        inputDateTo.value = '';
        if (fpInstance) fpInstance.clear();
    });

    document.getElementById('btnResetMutationFilter')?.addEventListener('click', function () {
        form.reset();
        inputDateFrom.value = defaultDate;
        inputDateTo.value = defaultDate;
        if (fpInstance) fpInstance.setDate([parseYmd(defaultDate), parseYmd(defaultDate)], false);
        loadMutationsAsync(1);
    });

    // Pagination AJAX handler
    container?.addEventListener('click', function (e) {
        const link = e.target.closest('.pagination a');
        if (!link) return;
        e.preventDefault();
        const url = new URL(link.href, window.location.origin);
        const page = Number(url.searchParams.get('page') || 1);
        loadMutationsAsync(page);
    });

    // Load awal
    loadMutationsAsync(1);
});
</script>
@endpush
