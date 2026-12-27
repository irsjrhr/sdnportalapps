@extends('layouts.app', [
    'currentModule' => 'cardstock',
    'currentPage' => 'scans',
    'pageTitleClean' => 'Manage Data Scan',
])

@section('title', 'Manage Data Scan — Cardstock')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/warehouse.css') }}?v={{ filemtime(public_path('assets/css/warehouse.css')) }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/flatpickr/flatpickr.min.css') }}">
@endpush

@section('content')
<section class="project-header p-4 bg-white border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div class="project-title-area d-flex align-items-center gap-3">
        <div class="rounded-3 d-flex align-items-center justify-content-center text-white bg-primary shadow-xs" style="width: 48px; height: 48px;">
            <i class="fa-solid fa-list-check fs-4"></i>
        </div>
        <div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <h1 class="project-title h4 fw-extrabold mb-0 text-dark">Manage Data Scan (Grouped Per Cabang)</h1>
                <span class="badge bg-primary text-white rounded-pill fs-8">Per-Cabang &amp; Per-Item</span>
                <span class="badge bg-success-subtle text-success border border-success-subtle fs-9">LIVE DB</span>
            </div>
            <span class="text-muted fs-7">Data item hasil scan dikelompokkan per cabang dengan filter cabang, kalender, &amp; kontrol koreksi/void</span>
        </div>
    </div>

    <div class="d-flex align-items-center gap-2">
        @can('cardstock.scanner.view')
            <a href="{{ route('cardstock.scanner') }}" class="btn btn-success btn-sm rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2 shadow-xs">
                <i class="fa-solid fa-qrcode"></i> Buka Scanner
            </a>
        @endcan
        @can('cardstock.dashboard.view')
            <a href="{{ route('cardstock.dashboard') }}" class="btn btn-outline-primary btn-sm rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2">
                <i class="fa-solid fa-chart-pie"></i> Dashboard
            </a>
        @endcan
    </div>
</section>

<div class="view-wrapper flex-grow-1 p-4 bg-main">
    {{-- Filter Bar (Identik dengan Dashboard Inventory — Submit-Only) --}}
    <div class="card border rounded-4 shadow-xs bg-white p-3 mb-4">
        <form id="scansFilterForm" class="row g-2 align-items-end">
            <div class="col-12 col-md-6 col-xl-3">
                <label class="form-label fs-9 fw-bold text-uppercase text-muted mb-1">Periode Tanggal (Calendar)</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light border-end-0 text-primary">
                        <i class="fa-regular fa-calendar-days"></i>
                    </span>
                    <input type="text" id="filterDateRange" class="form-control border-start-0 bg-white cursor-pointer"
                           placeholder="Pilih rentang tanggal..." readonly>
                    <button type="button" class="btn btn-light border" id="btnClearDateFilter" title="Hapus Tanggal">
                        <i class="fa-solid fa-xmark text-muted"></i>
                    </button>
                </div>
                <input type="hidden" id="filterDateFrom" name="date_from" value="{{ $defaultDate }}">
                <input type="hidden" id="filterDateTo" name="date_to" value="{{ $defaultDate }}">
            </div>

            <div class="col-12 col-sm-6 col-xl-2">
                <label class="form-label fs-9 fw-bold text-uppercase text-muted mb-1">Cabang</label>
                <select id="filterBranchSelect" name="kode_cabang" class="form-select form-select-sm">
                    <option value="">Semua Cabang Akses</option>
                    @foreach ($cabangs as $cab)
                        <option value="{{ $cab->kode_cabang }}">{{ $cab->kode_cabang }} · {{ $cab->nama_cabang }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-sm-6 col-xl-2">
                <label class="form-label fs-9 fw-bold text-uppercase text-muted mb-1">Kategori Kegiatan</label>
                <select id="filterKategoriSelect" name="kategori_kegiatan_id" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-sm-4 col-xl-1">
                <label class="form-label fs-9 fw-bold text-uppercase text-muted mb-1">Lokasi</label>
                <select id="filterLokasiSelect" name="lokasi_stok" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    <option value="GOOD">GOOD</option>
                    <option value="BAD">BAD</option>
                </select>
            </div>

            <div class="col-6 col-sm-4 col-xl-1">
                <label class="form-label fs-9 fw-bold text-uppercase text-muted mb-1">Tipe</label>
                <select id="filterTypeSelect" name="tipe" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    <option value="IN">IN</option>
                    <option value="OUT">OUT</option>
                </select>
            </div>

            <div class="col-6 col-sm-4 col-xl-3">
                <label class="form-label fs-9 fw-bold text-uppercase text-muted mb-1">Cari SKU / Barcode / Operator</label>
                <div class="input-group input-group-sm">
                    <input type="text" id="filterSearchInput" name="search" class="form-control"
                           placeholder="SKU / Nama / Barcode...">
                    <button type="submit" class="btn btn-primary fw-semibold px-3">
                        <i class="fa-solid fa-magnifying-glass me-1"></i> Cari
                    </button>
                    <button type="button" id="btnResetScansFilter" class="btn btn-light border" title="Reset Filter">
                        <i class="fa-solid fa-rotate-left"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div id="asyncScansContainer">
        <div class="text-center py-5 text-muted">
            <div class="spinner-border text-primary mb-2" role="status"></div>
            <div class="small">Memuat data scan...</div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/vendor/flatpickr/flatpickr.min.js') }}"></script>
<script src="{{ asset('assets/vendor/flatpickr/id.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const asyncUrl = @json(route('cardstock.scans.async'));
    const updateUrl = (id) => @json(url('/cardstock/api-data/scans/items')) + '/' + id;
    const voidUrl = (id) => @json(url('/cardstock/api-data/scans/items')) + '/' + id + '/void';
    const restoreUrl = (id) => @json(url('/cardstock/api-data/scans/items')) + '/' + id + '/restore';

    const form = document.getElementById('scansFilterForm');
    const inputDateFrom = document.getElementById('filterDateFrom');
    const inputDateTo = document.getElementById('filterDateTo');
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
        fpInstance = window.flatpickr('#filterDateRange', {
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

    function getParamsObject() {
        const obj = {};
        for (const [k, v] of new FormData(form).entries()) {
            obj[k] = v;
        }
        return obj;
    }

    function loadScansAsync() {
        const paramsObj = getParamsObject();
        if (typeof window.AppApi !== 'undefined' && typeof window.AppApi.loadHtml === 'function') {
            window.AppApi.loadHtml(asyncUrl, paramsObj, '#asyncScansContainer');
            return;
        }

        const qs = new URLSearchParams(paramsObj).toString();
        fetch(asyncUrl + (qs ? '?' + qs : ''), { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then((r) => r.text())
            .then((html) => {
                document.getElementById('asyncScansContainer').innerHTML = html;
            });
    }

    // Submit-Only: Form submit tombol Cari
    form?.addEventListener('submit', function (e) {
        e.preventDefault();
        loadScansAsync();
    });

    document.getElementById('btnClearDateFilter')?.addEventListener('click', function () {
        inputDateFrom.value = '';
        inputDateTo.value = '';
        if (fpInstance) fpInstance.clear();
    });

    document.getElementById('btnResetScansFilter')?.addEventListener('click', function () {
        form.reset();
        inputDateFrom.value = defaultDate;
        inputDateTo.value = defaultDate;
        if (fpInstance) fpInstance.setDate([parseYmd(defaultDate), parseYmd(defaultDate)], false);
        loadScansAsync();
    });

    async function apiMutate(url, method, payload = {}) {
        const res = await fetch(url, {
            method,
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify(payload),
        });
        const json = await res.json().catch(() => ({ message: 'Respons server tidak valid.' }));
        return { ok: res.ok, status: res.status, json };
    }

    // Event delegation untuk Edit, Void, & Restore item scan
    document.getElementById('asyncScansContainer')?.addEventListener('click', async function (e) {
        const editBtn = e.target.closest('.btn-edit-scan');
        if (editBtn) {
            const id = Number(editBtn.getAttribute('data-id'));
            const version = Number(editBtn.getAttribute('data-version'));
            const itemName = editBtn.getAttribute('data-name') || '';
            const currentQty = editBtn.getAttribute('data-qty') || '1';
            const currentUomId = Number(editBtn.getAttribute('data-uom-id'));
            const uoms = JSON.parse(editBtn.getAttribute('data-uoms') || '[]');

            const uomOptionsHtml = uoms.map((u) =>
                `<option value="${u.id}" ${Number(u.id) === currentUomId ? 'selected' : ''}>L${u.level} · ${u.code} (${u.name})</option>`
            ).join('');

            const res = await Swal.fire({
                title: `Edit Item: ${itemName}`,
                html: `
                    <div class="text-start">
                        <label class="form-label fs-8 fw-bold text-muted">Qty (mendukung desimal maks. 4 digit)</label>
                        <input id="swalEditQty" type="number" step="0.0001" min="0.0001" class="form-control form-control-sm mb-3" value="${currentQty}" required>
                        <label class="form-label fs-8 fw-bold text-muted">Satuan (UoM)</label>
                        <select id="swalEditUom" class="form-select form-select-sm font-mono mb-3">${uomOptionsHtml}</select>
                        <label class="form-label fs-8 fw-bold text-muted">Alasan Koreksi</label>
                        <input id="swalEditReason" type="text" class="form-control form-control-sm" value="Koreksi Admin pada Manage Data Scan">
                    </div>
                `,
                showCancelButton: true,
                confirmButtonColor: '#4f46e5',
                confirmButtonText: 'Simpan Perubahan',
                cancelButtonText: 'Batal',
                preConfirm: () => ({
                    qty: document.getElementById('swalEditQty').value,
                    uom_id: Number(document.getElementById('swalEditUom').value),
                    reason: document.getElementById('swalEditReason').value,
                })
            });

            if (!res.isConfirmed) return;
            const { ok, json } = await apiMutate(updateUrl(id), 'PUT', Object.assign({ version }, res.value));
            if (ok) {
                if (typeof window.showAppToast === 'function') window.showAppToast(json.message || 'Perubahan disimpan.', 'success');
                loadScansAsync();
            } else {
                Swal.fire({ icon: 'error', title: 'Gagal Menyimpan', text: json.message || 'Gagal memperbarui item.' });
            }
            return;
        }

        const voidBtn = e.target.closest('.btn-void-scan');
        if (voidBtn) {
            const id = Number(voidBtn.getAttribute('data-id'));
            const sku = voidBtn.getAttribute('data-sku') || '';
            const res = await Swal.fire({
                icon: 'warning',
                title: `Batalkan (Void) Item ${sku}?`,
                input: 'text',
                inputLabel: 'Alasan pembatalan (void)',
                inputValue: 'Dibatalkan (Void) oleh Admin',
                showCancelButton: true,
                confirmButtonColor: '#e11d48',
                confirmButtonText: 'Ya, Void Item',
                cancelButtonText: 'Batal',
            });
            if (!res.isConfirmed) return;

            const { ok, json } = await apiMutate(voidUrl(id), 'POST', { reason: res.value || 'Dibatalkan oleh Admin' });
            if (ok) {
                if (typeof window.showAppToast === 'function') window.showAppToast(json.message || 'Item berhasil di-void.', 'warning');
                loadScansAsync();
            } else {
                Swal.fire({ icon: 'error', title: 'Gagal', text: json.message || 'Gagal melakukan void item.' });
            }
            return;
        }

        const restoreBtn = e.target.closest('.btn-restore-scan');
        if (restoreBtn) {
            const id = Number(restoreBtn.getAttribute('data-id'));
            const sku = restoreBtn.getAttribute('data-sku') || '';
            const res = await Swal.fire({
                icon: 'question',
                title: `Aktifkan Kembali Item ${sku}?`,
                text: 'Item akan dikembalikan menjadi Active dan masuk kembali ke perhitungan Dashboard.',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                confirmButtonText: 'Ya, Aktifkan',
                cancelButtonText: 'Batal',
            });
            if (!res.isConfirmed) return;

            const { ok, json } = await apiMutate(restoreUrl(id), 'POST', {});
            if (ok) {
                if (typeof window.showAppToast === 'function') window.showAppToast(json.message || 'Item diaktifkan kembali.', 'success');
                loadScansAsync();
            } else {
                Swal.fire({ icon: 'error', title: 'Gagal', text: json.message || 'Gagal mengaktifkan item.' });
            }
        }
    });

    // Load awal
    loadScansAsync();
});
</script>
@endpush
