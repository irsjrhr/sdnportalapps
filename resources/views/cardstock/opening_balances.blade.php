@extends('layouts.app', [
    'currentModule' => 'master',
    'currentPage' => 'cardstock-opening-balance',
    'pageTitle' => 'Saldo Awal Bulan Cardstock',
    'pageTitleClean' => 'Saldo Awal Bulan',
])

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/warehouse.css') }}?v={{ filemtime(public_path('assets/css/warehouse.css')) }}">
@endpush

@section('content')
    <section class="project-header p-4 bg-white border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="project-title-area d-flex align-items-center gap-3">
            <div class="rounded-3 d-flex align-items-center justify-content-center text-white bg-primary shadow-xs" style="width: 48px; height: 48px;">
                <i class="fa-solid fa-scale-balanced fs-4"></i>
            </div>
            <div>
                <h1 class="project-title h4 fw-extrabold mb-0 text-dark">Saldo Awal Bulan (Opening Balance)</h1>
                <span class="text-muted fs-7">Saldo awal per Cabang, Periode Bulan, SKU, Lokasi Stok (<code>GOOD</code>/<code>BAD</code>), &amp; UoM (<code>NUMERIC(18,4)</code>)</span>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            @can('master.cardstock-opening-balance.roll-forward')
                <button type="button" class="btn btn-outline-primary px-3 py-2 fw-semibold rounded-3 d-flex align-items-center gap-2"
                        data-bs-toggle="modal" data-bs-target="#rollForwardModal">
                    <i class="fa-solid fa-forward-step"></i> Roll-Forward Bln Lalu
                </button>
            @endcan
            @can('master.cardstock-opening-balance.create')
                <button type="button" class="btn btn-primary px-3 py-2 fw-semibold rounded-3 d-flex align-items-center gap-2 shadow-sm"
                        data-bs-toggle="modal" data-bs-target="#openingBalanceModal">
                    <i class="fa-solid fa-plus"></i> Input Saldo Awal
                </button>
            @endcan
        </div>
    </section>

    <div class="view-wrapper flex-grow-1 p-3 p-md-4 bg-main">
        <div class="filter-control-card mb-4 p-3 p-md-4">
            <form id="filterObForm" class="row g-3 align-items-end">
                <div class="col-6 col-md-3 col-xl-2">
                    <label for="filterObPeriod" class="form-label fs-9 fw-bold text-uppercase text-muted mb-1">Periode Bulan</label>
                    <input type="month" id="filterObPeriod" class="form-control form-control-sm" value="{{ $defaultPeriod }}">
                </div>
                <div class="col-6 col-md-3 col-xl-3">
                    <label for="filterObCabang" class="form-label fs-9 fw-bold text-uppercase text-muted mb-1">Cabang</label>
                    <select id="filterObCabang" class="form-select form-select-sm">
                        <option value="">Semua Cabang (Sesuai Scope)</option>
                        @foreach ($cabangs as $c)
                            <option value="{{ $c->kode_cabang }}">{{ $c->kode_cabang }} — {{ $c->nama_cabang }} ({{ $c->timezone }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3 col-xl-2">
                    <label for="filterObLokasi" class="form-label fs-9 fw-bold text-uppercase text-muted mb-1">Lokasi Stok</label>
                    <select id="filterObLokasi" class="form-select form-select-sm">
                        <option value="">Semua (GOOD &amp; BAD)</option>
                        <option value="GOOD">GOOD STOCK</option>
                        <option value="BAD">BAD STOCK</option>
                    </select>
                </div>
                <div class="col-6 col-md-3 col-xl-3">
                    <label for="filterObSearch" class="form-label fs-9 fw-bold text-uppercase text-muted mb-1">Cari SKU</label>
                    <input type="text" id="filterObSearch" class="form-control form-control-sm" placeholder="Kode / Nama SKU...">
                </div>
                <div class="col-12 col-xl-2 d-flex align-items-center gap-2">
                    <button type="submit" class="btn btn-sm btn-primary fw-semibold flex-grow-1">
                        <i class="fa-solid fa-magnifying-glass me-1"></i> Cari
                    </button>
                    <button type="button" id="btnResetObFilter" class="btn btn-sm btn-light border" title="Reset">
                        <i class="fa-solid fa-rotate-left"></i>
                    </button>
                </div>
            </form>
        </div>

        <div id="asyncObContainer"></div>
    </div>

    <!-- Modal Input / Upsert Saldo Awal -->
    <div class="modal fade" id="openingBalanceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form id="openingBalanceForm" class="modal-content rounded-4">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Input / Update Saldo Awal Bulan</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fs-8 fw-bold">Periode Bulan <span class="text-danger">*</span></label>
                            <input type="month" id="obPeriod" class="form-control form-control-sm" value="{{ $defaultPeriod }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fs-8 fw-bold">Lokasi Stok <span class="text-danger">*</span></label>
                            <select id="obLokasi" class="form-select form-select-sm" required>
                                <option value="GOOD">GOOD STOCK</option>
                                <option value="BAD">BAD STOCK</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fs-8 fw-bold">Cabang <span class="text-danger">*</span></label>
                        <select id="obCabang" class="form-select form-select-sm" required>
                            <option value="">-- Pilih Cabang --</option>
                            @foreach ($cabangs as $c)
                                <option value="{{ $c->kode_cabang }}">{{ $c->kode_cabang }} — {{ $c->nama_cabang }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fs-8 fw-bold">Cari &amp; Pilih SKU (min. 3 karakter) <span class="text-danger">*</span></label>
                        <div class="input-group input-group-sm mb-2">
                            <input type="text" id="obSkuSearch" class="form-control" placeholder="Ketik min. 3 karakter SKU / Barcode / Nama...">
                            <button type="button" class="btn btn-outline-primary" id="btnLookupObSku">Cari SKU</button>
                        </div>
                        <select id="obSkuSelect" class="form-select form-select-sm" required>
                            <option value="">-- Cari SKU terlebih dahulu --</option>
                        </select>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fs-8 fw-bold">UoM Aktif <span class="text-danger">*</span></label>
                            <select id="obUomSelect" class="form-select form-select-sm font-mono" required>
                                <option value="">-- Pilih SKU dulu --</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fs-8 fw-bold">Opening Qty (NUMERIC 18,4) <span class="text-danger">*</span></label>
                            <input type="number" step="0.0001" min="0" id="obQty" class="form-control form-control-sm font-mono" placeholder="0.0000" required>
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fs-8 fw-bold">Catatan</label>
                        <textarea id="obNotes" rows="2" class="form-control form-control-sm" placeholder="Opsional (mis. cut-over saldo fisik)"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary fw-bold px-3" id="btnSaveOb">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Saldo Awal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Roll-Forward -->
    <div class="modal fade" id="rollForwardModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <form id="rollForwardForm" class="modal-content rounded-4">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Roll-Forward Saldo Akhir</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="fs-8 text-muted">Menghitung saldo akhir bulan sebelumnya (Opening + Masuk VALIDATED − Keluar VALIDATED) dan menyimpannya ke periode target.</p>
                    <div class="mb-3">
                        <label class="form-label fs-8 fw-bold">Cabang <span class="text-danger">*</span></label>
                        <select id="rfCabang" class="form-select form-select-sm" required>
                            <option value="">-- Pilih Cabang --</option>
                            @foreach ($cabangs as $c)
                                <option value="{{ $c->kode_cabang }}">{{ $c->kode_cabang }} — {{ $c->nama_cabang }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fs-8 fw-bold">Periode Target <span class="text-danger">*</span></label>
                        <input type="month" id="rfTargetPeriod" class="form-control form-control-sm" value="{{ $defaultPeriod }}" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary fw-bold" id="btnRunRollForward">Jalankan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const obAsyncUrl = "{{ route('cardstock.opening-balances.async') }}";
        const obStoreUrl = "{{ route('cardstock.opening-balances.store') }}";
        const obRollForwardUrl = "{{ route('cardstock.opening-balances.roll-forward') }}";
        const obBaseApiUrl = "{{ url('/master/api-data/cardstock/opening-balances') }}";
        const skuQuickLookupUrl = "{{ route('cardstock.items.quick-lookup') }}";
        let cachedSkus = {};

        function loadObAsync(pageUrl = null) {
            const url = pageUrl || obAsyncUrl;
            const params = pageUrl ? {} : {
                period_month: $('#filterObPeriod').val(),
                kode_cabang: $('#filterObCabang').val(),
                lokasi_stok: $('#filterObLokasi').val(),
                search: $('#filterObSearch').val().trim(),
            };
            AppApi.loadHtml(url, params, '#asyncObContainer');
        }

        $(document).ready(function () {
            loadObAsync();

            $('#filterObForm').on('submit', function (e) {
                e.preventDefault();
                loadObAsync();
            });

            $('#btnResetObFilter').on('click', function () {
                $('#filterObPeriod').val("{{ $defaultPeriod }}");
                $('#filterObCabang').val('');
                $('#filterObLokasi').val('');
                $('#filterObSearch').val('');
                loadObAsync();
            });

            $(document).on('click', '#asyncObContainer .pagination a', function (e) {
                e.preventDefault();
                const href = $(this).attr('href');
                if (href) loadObAsync(href);
            });

            $('#btnLookupObSku').on('click', function () {
                const q = $('#obSkuSearch').val().trim();
                if (q.length < 3) {
                    window.showAppToast('Ketik minimal 3 karakter untuk mencari SKU.', 'warning');
                    return;
                }
                AppApi.get(skuQuickLookupUrl, { q: q }, {
                    onSuccess: function (res) {
                        const list = (res && res.data && res.data.skus) ? res.data.skus : [];
                        cachedSkus = {};
                        const $sel = $('#obSkuSelect').empty();
                        if (!list.length) {
                            $sel.append('<option value="">Tidak ditemukan SKU aktif</option>');
                            $('#obUomSelect').html('<option value="">-- Pilih SKU dulu --</option>');
                            return;
                        }
                        $sel.append('<option value="">-- Pilih SKU --</option>');
                        list.forEach(s => {
                            cachedSkus[s.id] = s;
                            const label = `${s.sku_code} — ${s.sku_name}${s.variant_label ? ' (' + s.variant_label + ')' : ''}`;
                            $sel.append(`<option value="${s.id}">${label}</option>`);
                        });
                    }
                });
            });

            $('#obSkuSelect').on('change', function () {
                const sku = cachedSkus[$(this).val()];
                const $uom = $('#obUomSelect').empty();
                if (!sku || !sku.uoms || !sku.uoms.length) {
                    $uom.append('<option value="">Tidak ada UoM aktif</option>');
                    return;
                }
                sku.uoms.forEach(u => {
                    $uom.append(`<option value="${u.id}">L${u.uom_level} · ${u.uom_code} (${u.uom_name})</option>`);
                });
            });

            $('#openingBalanceForm').on('submit', function (e) {
                e.preventDefault();
                AppApi.post(obStoreUrl, {
                    kode_cabang: $('#obCabang').val(),
                    period_month: $('#obPeriod').val(),
                    sku_id: $('#obSkuSelect').val(),
                    lokasi_stok: $('#obLokasi').val(),
                    uom_id: $('#obUomSelect').val(),
                    opening_qty: $('#obQty').val(),
                    notes: $('#obNotes').val().trim(),
                }, {
                    button: '#btnSaveOb',
                    onSuccess: function () {
                        bootstrap.Modal.getInstance(document.getElementById('openingBalanceModal'))?.hide();
                        $('#filterObPeriod').val($('#obPeriod').val());
                        loadObAsync();
                    }
                });
            });

            $('#rollForwardForm').on('submit', function (e) {
                e.preventDefault();
                AppApi.post(obRollForwardUrl, {
                    kode_cabang: $('#rfCabang').val(),
                    target_period_month: $('#rfTargetPeriod').val(),
                }, {
                    button: '#btnRunRollForward',
                    onSuccess: function () {
                        bootstrap.Modal.getInstance(document.getElementById('rollForwardModal'))?.hide();
                        $('#filterObPeriod').val($('#rfTargetPeriod').val());
                        loadObAsync();
                    }
                });
            });

            $(document).on('click', '.btn-delete-ob', async function () {
                const id = $(this).data('id');
                const label = $(this).data('label');
                const ok = await window.appConfirm(
                    `Hapus permanen Saldo Awal Bulan untuk ${label}? Tindakan ini tidak dapat dibatalkan.`,
                    { title: 'Hapus Permanen Saldo Awal', icon: 'warning', confirmText: 'Ya, Hapus Permanen' }
                );
                if (!ok) return;

                AppApi.post(`${obBaseApiUrl}/${id}`, { _method: 'DELETE' }, {
                    onSuccess: function () { loadObAsync(); }
                });
            });
        });
    </script>
@endpush
