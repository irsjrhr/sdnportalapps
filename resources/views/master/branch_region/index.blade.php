@extends('layouts.app')

@php
    $pageTitle = 'Master Branch Region - Syncboard';
    $currentPage = 'branch-region';
    $currentModule = 'master';
@endphp

@section('content')
<section class="project-header p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div class="project-title-area d-flex align-items-center gap-3">
        <div class="project-icon-badge rounded-3 d-flex align-items-center justify-content-center text-white bg-primary">
            <i class="fa-solid fa-map-location-dot fs-4"></i>
        </div>
        <div>
            <h1 class="project-title h3 fw-extrabold mb-0">Master Branch Region</h1>
            <span class="text-muted fs-7">Kelola referensi wilayah / region cabang (<code>mst_branch_region</code>)</span>
        </div>
    </div>
    @can('master.branch-region.create')
        <button type="button" class="btn btn-primary btn-sm rounded-3 px-3" data-bs-toggle="modal" data-bs-target="#regionModal" id="btnAddRegion">
            <i class="fa-solid fa-plus me-1"></i> Tambah Region
        </button>
    @endcan
</section>

<div class="view-wrapper flex-grow-1 p-4">
    <div class="card shadow-sm border rounded-4 bg-white p-4">
        <form id="filterRegionForm" class="row g-2 align-items-center mb-3">
            <div class="col-12 col-md-5">
                <input type="text" class="form-control form-control-sm" id="filterSearch" placeholder="Cari territory code atau nama region...">
            </div>
            <div class="col-auto">
                <select class="form-select form-select-sm" id="filterPerPage">
                    <option value="10">10 / hal</option>
                    <option value="25">25 / hal</option>
                    <option value="50">50 / hal</option>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-sm btn-primary px-3"><i class="fa-solid fa-magnifying-glass me-1"></i> Cari</button>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="btnResetFilter">Reset</button>
            </div>
        </form>

        <div id="regionTableContainer">
            <div class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Memuat data...</div>
        </div>
    </div>
</div>

<!-- Modal Add/Edit Branch Region -->
<div class="modal fade" id="regionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content rounded-4 border-0 shadow" id="regionForm">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold" id="regionModalTitle">Tambah Branch Region</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="regionEditMode" value="create">
                <div class="mb-3">
                    <label class="form-label fs-7 fw-bold">Territory Code <span class="text-danger">*</span></label>
                    <input type="text" class="form-control fs-7 text-uppercase" name="territory_code" id="fTerritoryCode" maxlength="20" placeholder="mis. REG-1, HO" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fs-7 fw-bold">Nama Region <span class="text-danger">*</span></label>
                    <input type="text" class="form-control fs-7" name="region" id="fRegionName" maxlength="100" placeholder="mis. Region 1 — Sumatera" required>
                </div>
                <div class="mb-0">
                    <label class="form-label fs-7 fw-bold">Status Aktif</label>
                    <select class="form-select fs-7" name="is_active" id="fRegionActive">
                        <option value="1">Aktif</option>
                        <option value="0">Non-Aktif</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm px-3">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const asyncUrl = "{{ route('master.branch-region.async') }}";
    const storeUrl = "{{ route('master.branch-region.store') }}";
    const updateBaseUrl = "{{ url('/master/api-data/branch-region') }}";
    const $container = $('#regionTableContainer');

    function loadTable(page = 1) {
        AppApi.loadHtml(asyncUrl, {
            search: $('#filterSearch').val(),
            per_page: $('#filterPerPage').val(),
            page: page
        }, $container);
    }

    $('#filterRegionForm').on('submit', function (e) { e.preventDefault(); loadTable(1); });
    $('#btnResetFilter').on('click', function () { $('#filterSearch').val(''); $('#filterPerPage').val('10'); loadTable(1); });
    $(document).on('click', '#regionTableContainer .pagination a', function (e) {
        e.preventDefault();
        const url = new URL($(this).attr('href'), window.location.origin);
        loadTable(url.searchParams.get('page') || 1);
    });

    $('#btnAddRegion').on('click', function () {
        $('#regionEditMode').val('create');
        $('#regionModalTitle').text('Tambah Branch Region');
        $('#regionForm')[0].reset();
        $('#fTerritoryCode').prop('readonly', false);
        $('#fRegionActive').val('1');
    });

    $container.on('click', '.btn-edit-region', function () {
        const d = $(this).data();
        $('#regionEditMode').val('edit');
        $('#regionModalTitle').text('Edit Branch Region');
        $('#fTerritoryCode').val(d.kode).prop('readonly', true);
        $('#fRegionName').val(d.nama);
        $('#fRegionActive').val(d.active ? '1' : '0');
        bootstrap.Modal.getOrCreateInstance(document.getElementById('regionModal')).show();
    });

    $('#regionForm').on('submit', function (e) {
        e.preventDefault();
        const isEdit = $('#regionEditMode').val() === 'edit';
        const kode = $('#fTerritoryCode').val();
        const payload = $(this).serialize();
        const req = isEdit
            ? AppApi.put(`${updateBaseUrl}/${encodeURIComponent(kode)}`, payload)
            : AppApi.post(storeUrl, payload);

        req.then(() => {
            bootstrap.Modal.getOrCreateInstance(document.getElementById('regionModal')).hide();
            loadTable(1);
        });
    });

    $container.on('click', '.btn-delete-region', function () {
        const kode = $(this).data('kode');
        const nama = $(this).data('nama');
        window.appConfirm(`Hapus region "${nama}" (${kode})?`).then((ok) => {
            if (!ok) return;
            AppApi.delete(`${updateBaseUrl}/${encodeURIComponent(kode)}`).then(() => loadTable(1));
        });
    });

    loadTable(1);
});
</script>
@endpush
