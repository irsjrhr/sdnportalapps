@extends('layouts.app')

@php
    $pageTitle = 'Master Jabatan - Syncboard';
    $currentPage = 'jabatan';
    $currentModule = 'master';
@endphp

@section('content')
<section class="project-header p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div class="project-title-area d-flex align-items-center gap-3">
        <div class="project-icon-badge rounded-3 d-flex align-items-center justify-content-center text-white bg-primary">
            <i class="fa-solid fa-briefcase fs-4"></i>
        </div>
        <div>
            <h1 class="project-title h3 fw-extrabold mb-0">Master Jabatan</h1>
            <span class="text-muted fs-7">Kelola daftar jabatan struktural &amp; fungsional karyawan</span>
        </div>
    </div>
    @can('master.jabatan.create')
        <button type="button" class="btn btn-primary btn-sm rounded-3 px-3" data-bs-toggle="modal" data-bs-target="#jabatanModal" id="btnAddJabatan">
            <i class="fa-solid fa-plus me-1"></i> Tambah Jabatan
        </button>
    @endcan
</section>

<div class="view-wrapper flex-grow-1 p-4">
    <div class="card shadow-sm border rounded-4 bg-white p-4">
        <form id="filterJabatanForm" class="row g-2 align-items-center mb-3">
            <div class="col-12 col-md-5">
                <input type="text" class="form-control form-control-sm" id="filterSearch" placeholder="Cari kode atau nama jabatan...">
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

        <div id="jabatanTableContainer">
            <div class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Memuat data...</div>
        </div>
    </div>
</div>

<!-- Modal Add/Edit Jabatan -->
<div class="modal fade" id="jabatanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content rounded-4 border-0 shadow" id="jabatanForm">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold" id="jabatanModalTitle">Tambah Jabatan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="jabatanEditMode" value="create">
                <div class="mb-3">
                    <label class="form-label fs-7 fw-bold">Kode Jabatan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control fs-7 text-uppercase" name="kode_jabatan" id="fKodeJabatan" maxlength="10" required>
                </div>
                <div class="mb-0">
                    <label class="form-label fs-7 fw-bold">Nama Jabatan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control fs-7" name="nama_jabatan" id="fNamaJabatan" maxlength="100" required>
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
    const asyncUrl = "{{ route('master.jabatan.async') }}";
    const storeUrl = "{{ route('master.jabatan.store') }}";
    const updateBaseUrl = "{{ url('/master/api-data/jabatan') }}";
    const $container = $('#jabatanTableContainer');

    function loadTable(page = 1) {
        AppApi.loadHtml(asyncUrl, {
            search: $('#filterSearch').val(),
            per_page: $('#filterPerPage').val(),
            page: page
        }, $container);
    }

    $('#filterJabatanForm').on('submit', function (e) { e.preventDefault(); loadTable(1); });
    $('#btnResetFilter').on('click', function () { $('#filterSearch').val(''); $('#filterPerPage').val('10'); loadTable(1); });
    $(document).on('click', '#jabatanTableContainer .pagination a', function (e) {
        e.preventDefault();
        const url = new URL($(this).attr('href'), window.location.origin);
        loadTable(url.searchParams.get('page') || 1);
    });

    $('#btnAddJabatan').on('click', function () {
        $('#jabatanEditMode').val('create');
        $('#jabatanModalTitle').text('Tambah Jabatan');
        $('#jabatanForm')[0].reset();
        $('#fKodeJabatan').prop('readonly', false);
    });

    $container.on('click', '.btn-edit-jabatan', function () {
        const d = $(this).data();
        $('#jabatanEditMode').val('edit');
        $('#jabatanModalTitle').text('Edit Jabatan');
        $('#fKodeJabatan').val(d.kode).prop('readonly', true);
        $('#fNamaJabatan').val(d.nama);
        bootstrap.Modal.getOrCreateInstance(document.getElementById('jabatanModal')).show();
    });

    $('#jabatanForm').on('submit', function (e) {
        e.preventDefault();
        const isEdit = $('#jabatanEditMode').val() === 'edit';
        const kode = $('#fKodeJabatan').val();
        const payload = $(this).serialize();
        const req = isEdit
            ? AppApi.put(`${updateBaseUrl}/${encodeURIComponent(kode)}`, payload)
            : AppApi.post(storeUrl, payload);

        req.then(() => {
            bootstrap.Modal.getOrCreateInstance(document.getElementById('jabatanModal')).hide();
            loadTable(1);
        });
    });

    $container.on('click', '.btn-delete-jabatan', function () {
        const kode = $(this).data('kode');
        const nama = $(this).data('nama');
        window.appConfirm(`Hapus jabatan "${nama}" (${kode})?`).then((ok) => {
            if (!ok) return;
            AppApi.delete(`${updateBaseUrl}/${encodeURIComponent(kode)}`).then(() => loadTable(1));
        });
    });

    loadTable(1);
});
</script>
@endpush
