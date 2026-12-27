@extends('layouts.app', [
    'currentModule' => 'cardstock',
    'currentPage' => 'dashboard',
    'pageTitleClean' => 'Dashboard Inventory',
])

@section('title', 'Dashboard Inventory — Cardstock')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/warehouse.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/flatpickr/flatpickr.min.css') }}">
<style>
    .kpi-slider-wrapper {
        position: relative;
    }
    .kpi-slider-track {
        display: flex;
        flex-wrap: nowrap;
        gap: 0.875rem;
        overflow-x: auto;
        scroll-behavior: smooth;
        scroll-snap-type: x proximity;
        padding-bottom: 0.5rem;
        scrollbar-width: thin;
        scrollbar-color: rgba(100, 116, 139, 0.35) transparent;
    }
    .kpi-slider-track::-webkit-scrollbar {
        height: 6px;
    }
    .kpi-slider-track::-webkit-scrollbar-track {
        background: transparent;
    }
    .kpi-slider-track::-webkit-scrollbar-thumb {
        background: rgba(100, 116, 139, 0.3);
        border-radius: 999px;
    }
    .kpi-slider-item {
        flex: 0 0 265px;
        scroll-snap-align: start;
    }
</style>
@endpush

@section('content')
<section class="project-header p-4 bg-white border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div class="project-title-area d-flex align-items-center gap-3">
        <div class="rounded-3 d-flex align-items-center justify-content-center text-white bg-primary shadow-xs" style="width: 48px; height: 48px;">
            <i class="fa-solid fa-chart-pie fs-4"></i>
        </div>
        <div>
            <div class="d-flex align-items-center gap-2">
                <h1 class="project-title h4 fw-extrabold mb-0 text-dark">Admin Panel &amp; Monitoring Gudang</h1>
                <span class="badge bg-success-subtle text-success border border-success-subtle fs-9">LIVE DB</span>
            </div>
            <span class="text-muted fs-7">Ringkasan stok barang, aktivitas scan IN/OUT, dan analisis kartu stok per cabang</span>
        </div>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
        @can('cardstock.dashboard.export')
            <button type="button" id="btnExportDashboardCsv" class="btn btn-outline-secondary px-3 py-2 fw-semibold rounded-3 d-flex align-items-center gap-2 shadow-xs">
                <i class="fa-solid fa-file-csv text-success"></i> Export CSV
            </button>
        @endcan
        @can('cardstock.scanner.view')
            <a href="{{ route('cardstock.scanner', ['mode' => 'in']) }}" class="btn btn-success px-3 py-2 fw-semibold rounded-3 d-flex align-items-center gap-2 shadow-xs">
                <i class="fa-solid fa-barcode"></i> Mulai Scan IN
            </a>
        @endcan
        @can('cardstock.scans.view')
            <a href="{{ route('cardstock.scans') }}" class="btn btn-primary px-3 py-2 fw-semibold rounded-3 d-flex align-items-center gap-2 shadow-xs">
                <i class="fa-solid fa-list-check"></i> Manage Data Scan
            </a>
        @endcan
    </div>
</section>

<div class="view-wrapper flex-grow-1 p-4 bg-main">
    {{-- Filter Bar (Submit-Only + Proper Flatpickr Calendar Date-Range Picker) --}}
    <div class="card border rounded-4 shadow-xs bg-white p-3 mb-4">
        <form id="dashboardFilterForm" class="row g-2 align-items-end">
            <div class="col-12 col-md-6 col-xl-3">
                <label class="form-label fs-9 fw-bold text-uppercase text-muted mb-1">Periode Tanggal (Calendar)</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light border-end-0 text-primary">
                        <i class="fa-regular fa-calendar-days"></i>
                    </span>
                    <input type="text" class="form-control border-start-0 bg-white cursor-pointer" id="filterCalendarRange" placeholder="Pilih rentang tanggal..." readonly>
                    <button type="button" class="btn btn-light border" id="btnResetCalendarMonth" title="Bulan Berjalan">
                        <i class="fa-solid fa-calendar-day text-muted"></i>
                    </button>
                </div>
                <input type="hidden" id="filterDateFrom" name="date_from" value="{{ $defaultDateFrom }}">
                <input type="hidden" id="filterDateTo" name="date_to" value="{{ $defaultDateTo }}">
            </div>

            <div class="col-12 col-sm-6 col-xl-2">
                <label class="form-label fs-9 fw-bold text-uppercase text-muted mb-1">Cabang</label>
                <select class="form-select form-select-sm" id="filterCabang" name="kode_cabang">
                    <option value="">Semua Cabang Akses</option>
                    @foreach ($cabangs as $cab)
                        <option value="{{ $cab->kode_cabang }}">{{ $cab->kode_cabang }} · {{ $cab->nama_cabang }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-sm-6 col-xl-2">
                <label class="form-label fs-9 fw-bold text-uppercase text-muted mb-1">Kategori Kegiatan</label>
                <select class="form-select form-select-sm" id="filterKategori" name="kategori_kegiatan_id">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-sm-4 col-xl-1">
                <label class="form-label fs-9 fw-bold text-uppercase text-muted mb-1">Lokasi</label>
                <select class="form-select form-select-sm" id="filterLokasi" name="lokasi_stok">
                    <option value="">Semua</option>
                    <option value="GOOD">GOOD</option>
                    <option value="BAD">BAD</option>
                </select>
            </div>

            <div class="col-6 col-sm-4 col-xl-1">
                <label class="form-label fs-9 fw-bold text-uppercase text-muted mb-1">Tipe</label>
                <select class="form-select form-select-sm" id="filterTipe" name="tipe_transaksi">
                    <option value="">Semua</option>
                    <option value="MASUK">IN</option>
                    <option value="KELUAR">OUT</option>
                </select>
            </div>

            <div class="col-6 col-sm-4 col-xl-3">
                <label class="form-label fs-9 fw-bold text-uppercase text-muted mb-1">Cari SKU / Barcode</label>
                <div class="input-group input-group-sm">
                    <input type="text" class="form-control" id="filterSearch" name="search" placeholder="SKU / Nama / Barcode...">
                    <button type="submit" id="btnSubmitDashboardFilter" class="btn btn-primary fw-semibold px-3">
                        <i class="fa-solid fa-magnifying-glass me-1"></i> Cari
                    </button>
                    <button type="button" id="btnResetDashboardFilter" class="btn btn-light border" title="Reset Filter">
                        <i class="fa-solid fa-rotate-left"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- Async Container: KPI Row 1, KPI Row 2 & Grouped Per-SKU Summary --}}
    <div id="asyncDashboardContainer">
        <div class="text-center py-5 text-muted">
            <div class="spinner-border text-primary mb-2" role="status"></div>
            <div class="small">Memuat data Dashboard Inventory...</div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/vendor/flatpickr/flatpickr.min.js') }}"></script>
<script src="{{ asset('assets/vendor/flatpickr/id.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const asyncUrl = @json(route('cardstock.dashboard.async'));
    const exportUrl = @json(route('cardstock.dashboard.export'));
    const form = document.getElementById('dashboardFilterForm');
    const container = document.getElementById('asyncDashboardContainer');
    const defaultDateFrom = @json($defaultDateFrom);
    const defaultDateTo = @json($defaultDateTo);
    const inputDateFrom = document.getElementById('filterDateFrom');
    const inputDateTo = document.getElementById('filterDateTo');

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

    // Inisialisasi Proper Flatpickr Calendar Date-Range Picker (Self-Hosted, Default Hari Ini)
    let fpInstance = null;
    if (typeof window.flatpickr === 'function') {
        fpInstance = window.flatpickr('#filterCalendarRange', {
            mode: 'range',
            locale: 'id',
            dateFormat: 'd M Y',
            defaultDate: [parseYmd(defaultDateFrom), parseYmd(defaultDateTo)],
            allowInput: false,
            onChange: function (selectedDates) {
                if (selectedDates.length === 1) {
                    const d1 = formatYmd(selectedDates[0]);
                    inputDateFrom.value = d1;
                    inputDateTo.value = d1;
                } else if (selectedDates.length >= 2) {
                    inputDateFrom.value = formatYmd(selectedDates[0]);
                    inputDateTo.value = formatYmd(selectedDates[1]);
                }
            }
        });
    } else {
        document.getElementById('filterCalendarRange').value = `${defaultDateFrom} s/d ${defaultDateTo}`;
    }

    document.getElementById('btnResetCalendarMonth')?.addEventListener('click', function () {
        inputDateFrom.value = defaultDateFrom;
        inputDateTo.value = defaultDateTo;
        if (fpInstance) {
            fpInstance.setDate([parseYmd(defaultDateFrom), parseYmd(defaultDateTo)], false);
        }
    });

    function getFilterParamsObject() {
        const obj = {};
        for (const [k, v] of new FormData(form).entries()) {
            obj[k] = v;
        }
        return obj;
    }

    function buildQueryString() {
        return new URLSearchParams(new FormData(form)).toString();
    }

    async function loadDashboardAsync() {
        const paramsObj = getFilterParamsObject();

        if (typeof window.AppApi !== 'undefined' && typeof window.AppApi.loadHtml === 'function') {
            window.AppApi.loadHtml(asyncUrl, paramsObj, '#asyncDashboardContainer');
            return;
        }

        const qs = buildQueryString();
        const url = asyncUrl + (qs ? '?' + qs : '');
        container.innerHTML = '<div class="text-center py-5 text-muted"><div class="spinner-border text-primary mb-2"></div><div class="small">Memuat data...</div></div>';
        try {
            const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            container.innerHTML = await res.text();
        } catch (err) {
            container.innerHTML = '<div class="alert alert-danger rounded-4">Gagal memuat data dashboard.</div>';
        }
    }

    form?.addEventListener('submit', function (e) {
        e.preventDefault();
        loadDashboardAsync();
    });

    document.getElementById('btnResetDashboardFilter')?.addEventListener('click', function () {
        form.reset();
        inputDateFrom.value = defaultDateFrom;
        inputDateTo.value = defaultDateTo;
        if (fpInstance) {
            fpInstance.setDate([parseYmd(defaultDateFrom), parseYmd(defaultDateTo)], false);
        }
        loadDashboardAsync();
    });

    document.getElementById('btnExportDashboardCsv')?.addEventListener('click', function () {
        const qs = buildQueryString();
        window.location.href = exportUrl + (qs ? '?' + qs : '');
    });

    // Event delegation tombol geser kiri/kanan pada KPI Slider Overflow
    container?.addEventListener('click', function (e) {
        const prevBtn = e.target.closest('[data-kpi-scroll="prev"]');
        const nextBtn = e.target.closest('[data-kpi-scroll="next"]');
        if (!prevBtn && !nextBtn) return;
        const track = container.querySelector('.kpi-slider-track');
        if (!track) return;
        const delta = prevBtn ? -320 : 320;
        track.scrollBy({ left: delta, behavior: 'smooth' });
    });

    // Load awal saat halaman dibuka
    loadDashboardAsync();
});
</script>
@endpush
