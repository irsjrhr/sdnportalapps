@extends('layouts.app')

@php
    $pageTitle = 'Master Status Kawin - Syncboard';
    $currentPage = 'status-kawin';
    $currentModule = 'master';
@endphp

@section('content')
<section class="project-header p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div class="project-title-area d-flex align-items-center gap-3">
        <div class="project-icon-badge rounded-3 d-flex align-items-center justify-content-center text-white bg-primary">
            <i class="fa-solid fa-heart fs-4"></i>
        </div>
        <div>
            <h1 class="project-title h3 fw-extrabold mb-0">Master Status Kawin</h1>
            <span class="text-muted fs-7">Kelola referensi status perkawinan &amp; tanggungan (<code>status_kawin</code>)</span>
        </div>
    </div>
    @can('master.status-kawin.create')
        <button type="button" class="btn btn-primary btn-sm rounded-3 px-3" data-bs-toggle="modal" data-bs-target="#kawinModal" id="btnAddKawin">
            <i class="fa-solid fa-plus me-1"></i> Tambah Status Kawin
        </button>
    @endcan
</section>

<div class="view-wrapper flex-grow-1 p-4">
    <div class="card shadow-sm border rounded-4 bg-white p-4">
        <form id="filterKawinForm" class="row g-2 align-items-center mb-3">
            <div class="col-12 col-md-5">
                <input type="text" class="form-control form-control-sm" id="filterSearch" placeholder="Cari kode atau status kawin...">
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

        <div id="kawinTableContainer">
            <div class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Memuat data...</div>
        </div>
    </div>
</div>

<!-- Modal Add/Edit Status Kawin -->
<div class="modal fade" id="kawinModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content rounded-4 border-0 shadow" id="kawinForm">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold" id="kawinModalTitle">Tambah Status Kawin</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="kawinEditMode" value="create">
                <div class="mb-3">
                    <label class="form-label fs-7 fw-bold">Kode Status Kawin <span class="text-danger">*</span></label>
                    <input type="text" class="form-control fs-7 text-uppercase" name="kode_status_kawin" id="fKodeKawin" maxlength="10" placeholder="mis. TK, K0, K1, K2, K3" required>
                </div>
                <div class="mb-0">
                    <label class="form-label fs-7 fw-bold">Keterangan Status Kawin <span class="text-danger">*</span></label>
                    <input type="text" class="form-control fs-7" name="status_kawin" id="fNamaKawin" maxlength="100" placeholder="mis. Tidak Kawin" required>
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
    const asyncUrl = "{{ route('master.status-kawin.async') }}";
    const storeUrl = "{{ route('master.status-kawin.store') }}";
    const updateBaseUrl = "{{ url('/master/api-data/status-kawin') }}";
    const $container = $('#kawinTableContainer');

    function loadTable(page = 1) {
        AppApi.loadHtml(asyncUrl, {
            search: $('#filterSearch').val(),
            per_page: $('#filterPerPage').val(),
            page: page
        }, $container);
    }

    $('#filterKawinForm').on('submit', function (e) { e.preventDefault(); loadTable(1); });
    $('#btnResetFilter').on('click', function () { $('#filterSearch').val(''); $('#filterPerPage').val('10'); loadTable(1); });
    $(document).on('click', '#kawinTableContainer .pagination a', function (e) {
        e.preventDefault();
        const url = new URL($(this).attr('href'), window.location.origin);
        loadTable(url.searchParams.get('page') || 1);
    });

    $('#btnAddKawin').on('click', function () {
        $('#kawinEditMode').val('create');
        $('#kawinModalTitle').text('Tambah Status Kawin');
        $('#kawinForm')[0].reset();
        $('#fKodeKawin').prop('readonly', false);
    });

    $container.on('click', '.btn-edit-kawin', function () {
        const d = $(this).data();
        $('#kawinEditMode').val('edit');
        $('#kawinModalTitle').text('Edit Status Kawin');
        $('#fKodeKawin').val(d.kode).prop('readonly', true);
        $('#fNamaKawin').val(d.nama);
        bootstrap.Modal.getOrCreateInstance(document.getElementById('kawinModal')).show();
    });

    $('#kawinForm').on('submit', function (e) {
        e.preventDefault();
        const isEdit = $('#kawinEditMode').val() === 'edit';
        const kode = $('#fKodeKawin').val();
        const payload = $(this).serialize();
        const req = isEdit
            ? AppApi.put(`${updateBaseUrl}/${encodeURIComponent(kode)}`, payload)
            : AppApi.post(storeUrl, payload);

        req.then(() => {
            bootstrap.Modal.getOrCreateInstance(document.getElementById('kawinModal')).hide();
            loadTable(1);
        });
    });

    $container.on('click', '.btn-delete-kawin', function () {
        const kode = $(this).data('kode');
        const nama = $(this).data('nama');
        window.appConfirm(`Hapus status kawin "${nama}" (${kode})?`).then((ok) => {
            if (!ok) return;
            AppApi.delete(`${updateBaseUrl}/${encodeURIComponent(kode)}`).then(() => loadTable(1));
        });
    });

    loadTable(1);
});
</script>
@endpush
