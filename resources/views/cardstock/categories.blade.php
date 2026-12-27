@extends('layouts.app', [
    'currentModule' => 'master',
    'currentPage' => 'cardstock-categories',
    'pageTitle' => 'Kategori Kegiatan & Rules',
    'pageTitleClean' => 'Kategori Kegiatan',
])

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/warehouse.css') }}?v={{ filemtime(public_path('assets/css/warehouse.css')) }}">
@endpush

@section('content')
    <section class="project-header p-4 bg-white border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="project-title-area d-flex align-items-center gap-3">
            <div class="rounded-3 d-flex align-items-center justify-content-center text-white bg-primary shadow-xs" style="width: 48px; height: 48px;">
                <i class="fa-solid fa-tags fs-4"></i>
            </div>
            <div>
                <h1 class="project-title h4 fw-extrabold mb-0 text-dark">Master Kategori Kegiatan &amp; Matriks Rules</h1>
                <span class="text-muted fs-7">Mengatur kategori kegiatan counting serta kombinasi valid <code>Tipe Transaksi (MASUK/KELUAR)</code> × <code>Lokasi Stok (GOOD/BAD)</code></span>
            </div>
        </div>

        @can('master.cardstock-categories.create')
            <button type="button" id="btnAddCategory"
                class="btn btn-primary px-3 py-2 fw-semibold rounded-3 d-flex align-items-center gap-2 shadow-sm"
                data-bs-toggle="modal" data-bs-target="#catFormModal">
                <i class="fa-solid fa-plus"></i> Tambah Kategori
            </button>
        @endcan
    </section>

    <div class="view-wrapper flex-grow-1 p-3 p-md-4 bg-main">
        <div class="filter-control-card mb-4 p-3 p-md-4">
            <form id="filterCatForm" class="row g-3 align-items-end">
                <div class="col-12 col-md-5 col-xl-5">
                    <label for="filterCatSearch" class="form-label fs-9 fw-bold text-uppercase text-muted mb-1">Cari Kode / Nama Kategori</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-search text-muted"></i></span>
                        <input type="text" id="filterCatSearch" class="form-control border-start-0" placeholder="Cari kategori kegiatan...">
                    </div>
                </div>
                <div class="col-6 col-md-3 col-xl-2">
                    <label for="filterCatStatus" class="form-label fs-9 fw-bold text-uppercase text-muted mb-1">Status</label>
                    <select id="filterCatStatus" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        <option value="active" selected>Active</option>
                        <option value="inactive">Non-Active</option>
                    </select>
                </div>
                <div class="col-6 col-md-4 col-xl-3 d-flex align-items-center gap-2">
                    <button type="submit" class="btn btn-sm btn-primary fw-semibold px-3 flex-grow-1">
                        <i class="fa-solid fa-magnifying-glass me-1"></i> Cari
                    </button>
                    <button type="button" id="btnResetCatFilter" class="btn btn-sm btn-light border" title="Reset Filter">
                        <i class="fa-solid fa-rotate-left"></i>
                    </button>
                </div>
            </form>
        </div>

        <div id="asyncCatContainer"></div>
    </div>

    <!-- Modal Add / Edit Kategori Kegiatan -->
    <div class="modal fade" id="catFormModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form id="catForm" class="modal-content rounded-4">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold" id="catModalTitle">Tambah Kategori Kegiatan</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="catFormId" value="">
                    <div class="mb-3">
                        <label class="form-label fs-8 fw-bold">Kode Kategori <span class="text-danger">*</span></label>
                        <input type="text" id="catFormCode" class="form-control form-control-sm font-mono text-uppercase" placeholder="KAT-RCV" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fs-8 fw-bold">Nama Kategori Kegiatan <span class="text-danger">*</span></label>
                        <input type="text" id="catFormName" class="form-control form-control-sm" placeholder="Penerimaan Supplier" required>
                    </div>
                    <div class="border rounded-3 p-3 bg-light">
                        <label class="form-label fs-8 fw-bold d-block mb-2">Kombinasi Aturan Valid (Tipe × Lokasi Stok) <span class="text-danger">*</span></label>
                        <div class="row g-2 fs-8">
                            <div class="col-6">
                                <label class="d-flex align-items-center gap-2 p-2 bg-white border rounded-2 cursor-pointer">
                                    <input type="checkbox" class="form-check-input mt-0 cat-combo-cb" value="MASUK|GOOD">
                                    <span><span class="badge bg-success-subtle text-success">MASUK</span> × <strong>GOOD</strong></span>
                                </label>
                            </div>
                            <div class="col-6">
                                <label class="d-flex align-items-center gap-2 p-2 bg-white border rounded-2 cursor-pointer">
                                    <input type="checkbox" class="form-check-input mt-0 cat-combo-cb" value="MASUK|BAD">
                                    <span><span class="badge bg-success-subtle text-success">MASUK</span> × <strong>BAD</strong></span>
                                </label>
                            </div>
                            <div class="col-6">
                                <label class="d-flex align-items-center gap-2 p-2 bg-white border rounded-2 cursor-pointer">
                                    <input type="checkbox" class="form-check-input mt-0 cat-combo-cb" value="KELUAR|GOOD">
                                    <span><span class="badge bg-danger-subtle text-danger">KELUAR</span> × <strong>GOOD</strong></span>
                                </label>
                            </div>
                            <div class="col-6">
                                <label class="d-flex align-items-center gap-2 p-2 bg-white border rounded-2 cursor-pointer">
                                    <input type="checkbox" class="form-check-input mt-0 cat-combo-cb" value="KELUAR|BAD">
                                    <span><span class="badge bg-danger-subtle text-danger">KELUAR</span> × <strong>BAD</strong></span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary fw-bold px-3" id="btnSaveCat">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const catAsyncUrl = "{{ route('cardstock.categories.async') }}";
        const catStoreUrl = "{{ route('cardstock.categories.store') }}";
        const catBaseApiUrl = "{{ url('/master/api-data/cardstock/categories') }}";

        function loadCatAsync(pageUrl = null) {
            const url = pageUrl || catAsyncUrl;
            const params = pageUrl ? {} : {
                search: $('#filterCatSearch').val().trim(),
                status: $('#filterCatStatus').val(),
            };
            AppApi.loadHtml(url, params, '#asyncCatContainer');
        }

        window.openCategoryModal = function (catData, showModal = true) {
            $('#catForm')[0].reset();
            $('.cat-combo-cb').prop('checked', false);

            if (catData) {
                $('#catModalTitle').text('Edit Kategori Kegiatan — ' + catData.code);
                $('#catFormId').val(catData.id);
                $('#catFormCode').val(catData.code);
                $('#catFormName').val(catData.name);
                (catData.rules || []).forEach(r => {
                    if (r.is_active) {
                        $(`.cat-combo-cb[value="${r.tipe_transaksi}|${r.lokasi_stok}"]`).prop('checked', true);
                    }
                });
            } else {
                $('#catModalTitle').text('Tambah Kategori Kegiatan');
                $('#catFormId').val('');
                $('.cat-combo-cb[value="MASUK|GOOD"]').prop('checked', true);
            }

            if (showModal && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('catFormModal')).show();
            }
        };

        $(document).ready(function () {
            loadCatAsync();

            $(document).on('click', '#btnAddCategory', function () {
                window.openCategoryModal(null, false);
            });

            $('#filterCatForm').on('submit', function (e) {
                e.preventDefault();
                loadCatAsync();
            });

            $('#btnResetCatFilter').on('click', function () {
                $('#filterCatSearch').val('');
                $('#filterCatStatus').val('active');
                loadCatAsync();
            });

            $(document).on('click', '#asyncCatContainer .pagination a', function (e) {
                e.preventDefault();
                const href = $(this).attr('href');
                if (href) loadCatAsync(href);
            });

            $(document).on('click', '.btn-edit-cat', function () {
                const raw = $(this).attr('data-cat');
                if (raw) openCategoryModal(JSON.parse(raw));
            });

            $(document).on('click', '.btn-toggle-cat', async function () {
                const id = $(this).data('id');
                const name = $(this).data('name');
                const active = $(this).data('active') === 1 || $(this).data('active') === '1';
                const ok = await window.appConfirm(
                    active ? `Nonaktifkan kategori "${name}"?` : `Aktifkan kembali kategori "${name}"?`,
                    { title: active ? 'Nonaktifkan Kategori' : 'Aktifkan Kategori', icon: 'warning' }
                );
                if (!ok) return;

                AppApi.post(`${catBaseApiUrl}/${id}/toggle-active`, { _method: 'PATCH' }, {
                    onSuccess: function () { loadCatAsync(); }
                });
            });

            $('#catForm').on('submit', function (e) {
                e.preventDefault();
                const id = $('#catFormId').val();
                const combos = $('.cat-combo-cb:checked').map(function () { return $(this).val(); }).get();
                if (!combos.length) {
                    window.showAppToast('Pilih minimal 1 kombinasi aturan valid.', 'warning');
                    return;
                }

                const payload = {
                    code: $('#catFormCode').val().trim(),
                    name: $('#catFormName').val().trim(),
                    combos: combos,
                };
                if (id) payload._method = 'PUT';

                const url = id ? `${catBaseApiUrl}/${id}` : catStoreUrl;
                AppApi.post(url, payload, {
                    button: '#btnSaveCat',
                    onSuccess: function () {
                        bootstrap.Modal.getInstance(document.getElementById('catFormModal'))?.hide();
                        loadCatAsync();
                    }
                });
            });
        });
    </script>
@endpush
