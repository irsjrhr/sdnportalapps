@extends('layouts.app')

@php
    $pageTitle = 'Master Status Karyawan - Syncboard';
    $currentPage = 'status-karyawan';
    $currentModule = 'master';
@endphp

@section('content')
<section class="project-header p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div class="project-title-area d-flex align-items-center gap-3">
        <div class="project-icon-badge rounded-3 d-flex align-items-center justify-content-center text-white bg-primary">
            <i class="fa-solid fa-user-tag fs-4"></i>
        </div>
        <div>
            <h1 class="project-title h3 fw-extrabold mb-0">Master Status Karyawan</h1>
            <span class="text-muted fs-7">Kelola referensi status kepegawaian (<code>mst_status_karyawan</code>)</span>
        </div>
    </div>
    @can('master.status-karyawan.create')
        <button type="button" class="btn btn-primary btn-sm rounded-3 px-3" data-bs-toggle="modal" data-bs-target="#skModal" id="btnAddSk">
            <i class="fa-solid fa-plus me-1"></i> Tambah Status Karyawan
        </button>
    @endcan
</section>

<div class="view-wrapper flex-grow-1 p-4">
    <div class="card shadow-sm border rounded-4 bg-white p-4">
        <form id="filterSkForm" class="row g-2 align-items-center mb-3">
            <div class="col-12 col-md-5">
                <input type="text" class="form-control form-control-sm" id="filterSearch" placeholder="Cari kode atau nama status karyawan...">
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

        <div id="skTableContainer">
            <div class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Memuat data...</div>
        </div>
    </div>
</div>

<!-- Modal Add/Edit Status Karyawan -->
<div class="modal fade" id="skModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content rounded-4 border-0 shadow" id="skForm">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold" id="skModalTitle">Tambah Status Karyawan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="skEditMode" value="create">
                <div class="mb-3">
                    <label class="form-label fs-7 fw-bold">Kode Status Karyawan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control fs-7 text-uppercase" name="kode_status_karyawan" id="fKodeSk" maxlength="10" placeholder="mis. T, K, M, O" required>
                </div>
                <div class="mb-0">
                    <label class="form-label fs-7 fw-bold">Nama Status Karyawan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control fs-7" name="status_karyawan" id="fNamaSk" maxlength="100" placeholder="mis. Tetap, Kontrak" required>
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
    const asyncUrl = "{{ route('master.status-karyawan.async') }}";
    const storeUrl = "{{ route('master.status-karyawan.store') }}";
    const updateBaseUrl = "{{ url('/master/api-data/status-karyawan') }}";
    const $container = $('#skTableContainer');

    function loadTable(page = 1) {
        AppApi.loadHtml(asyncUrl, {
            search: $('#filterSearch').val(),
            per_page: $('#filterPerPage').val(),
            page: page
        }, $container);
    }

    $('#filterSkForm').on('submit', function (e) { e.preventDefault(); loadTable(1); });
    $('#btnResetFilter').on('click', function () { $('#filterSearch').val(''); $('#filterPerPage').val('10'); loadTable(1); });
    $(document).on('click', '#skTableContainer .pagination a', function (e) {
        e.preventDefault();
        const url = new URL($(this).attr('href'), window.location.origin);
        loadTable(url.searchParams.get('page') || 1);
    });

    $('#btnAddSk').on('click', function () {
        $('#skEditMode').val('create');
        $('#skModalTitle').text('Tambah Status Karyawan');
        $('#skForm')[0].reset();
        $('#fKodeSk').prop('readonly', false);
    });

    $container.on('click', '.btn-edit-sk', function () {
        const d = $(this).data();
        $('#skEditMode').val('edit');
        $('#skModalTitle').text('Edit Status Karyawan');
        $('#fKodeSk').val(d.kode).prop('readonly', true);
        $('#fNamaSk').val(d.nama);
        bootstrap.Modal.getOrCreateInstance(document.getElementById('skModal')).show();
    });

    $('#skForm').on('submit', function (e) {
        e.preventDefault();
        const isEdit = $('#skEditMode').val() === 'edit';
        const kode = $('#fKodeSk').val();
        const payload = $(this).serialize();
        const req = isEdit
            ? AppApi.put(`${updateBaseUrl}/${encodeURIComponent(kode)}`, payload)
            : AppApi.post(storeUrl, payload);

        req.then(() => {
            bootstrap.Modal.getOrCreateInstance(document.getElementById('skModal')).hide();
            loadTable(1);
        });
    });

    $container.on('click', '.btn-delete-sk', function () {
        const kode = $(this).data('kode');
        const nama = $(this).data('nama');
        window.appConfirm(`Hapus status karyawan "${nama}" (${kode})?`).then((ok) => {
            if (!ok) return;
            AppApi.delete(`${updateBaseUrl}/${encodeURIComponent(kode)}`).then(() => loadTable(1));
        });
    });

    loadTable(1);
});
</script>
@endpush
