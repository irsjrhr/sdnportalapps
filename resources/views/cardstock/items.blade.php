@extends('layouts.app', [
    'currentModule' => 'master',
    'currentPage' => 'cardstock-items',
    'pageTitle' => 'Master Product & UoM Dinamis',
    'pageTitleClean' => 'Master Barang & Barcode',
])

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/warehouse.css') }}?v={{ filemtime(public_path('assets/css/warehouse.css')) }}">
    <style>
        .barcode-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            background: #eef2ff;
            border: 1px solid #c7d2fe;
            color: #3730a3;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .barcode-chip .btn-remove-chip {
            border: none;
            background: transparent;
            color: #6366f1;
            padding: 0;
            line-height: 1;
            cursor: pointer;
        }
        .barcode-chip .btn-remove-chip:hover {
            color: #dc2626;
        }
        .uom-preset-btn {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
            font-size: 0.72rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 999px;
            transition: all 0.15s ease;
        }
        .uom-preset-btn:hover {
            background: #eef2ff;
            border-color: #6366f1;
            color: #4338ca;
        }
    </style>
@endpush

@section('content')
    <section class="project-header p-4 bg-white border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="project-title-area d-flex align-items-center gap-3">
            <div class="rounded-3 d-flex align-items-center justify-content-center text-white bg-primary shadow-xs" style="width: 48px; height: 48px;">
                <i class="fa-solid fa-box fs-4"></i>
            </div>
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <h1 class="project-title h4 fw-extrabold mb-0 text-dark">Master Product &amp; UoM Dinamis</h1>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-9">Multi-Barcode &amp; UoM L1–L4+</span>
                </div>
                <span class="text-muted fs-7">Katalog SKU produk, multi-barcode 1:N, serta konfigurasi UoM dinamis (L1 = satuan terkecil s/d L4+)</span>
            </div>
        </div>

        @can('master.cardstock-items.create')
            <button type="button" id="btnAddSku"
                class="btn btn-primary px-3 py-2 fw-semibold rounded-3 d-flex align-items-center gap-2 shadow-sm"
                data-bs-toggle="modal" data-bs-target="#skuFormModal">
                <i class="fa-solid fa-plus"></i> Tambah SKU
            </button>
        @endcan
    </section>

    <div class="view-wrapper flex-grow-1 p-3 p-md-4 bg-main">
        <!-- Filter Bar (Blank Start min. 3 karakter) -->
        <div class="filter-control-card mb-4 p-3 p-md-4">
            <form id="filterSkuForm" class="row g-3 align-items-end">
                <div class="col-12 col-md-6 col-xl-5">
                    <label for="filterSkuSearch" class="form-label fs-9 fw-bold text-uppercase text-muted mb-1">
                        Cari Kode SKU / Barcode / Nama Produk
                    </label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                        <input type="text" id="filterSkuSearch" name="search" class="form-control border-start-0"
                               placeholder="Cari SKU, Barcode, atau Nama Produk...">
                    </div>
                </div>
                <div class="col-6 col-md-3 col-xl-2">
                    <label for="filterSkuStatus" class="form-label fs-9 fw-bold text-uppercase text-muted mb-1">Status</label>
                    <select id="filterSkuStatus" name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <option value="active" selected>Active</option>
                        <option value="inactive">Non-Active</option>
                    </select>
                </div>
                <div class="col-6 col-md-3 col-xl-2">
                    <label for="filterSkuPerPage" class="form-label fs-9 fw-bold text-uppercase text-muted mb-1">Per Halaman</label>
                    <select id="filterSkuPerPage" name="per_page" class="form-select form-select-sm">
                        <option value="10" selected>10 / hal</option>
                        <option value="25">25 / hal</option>
                        <option value="50">50 / hal</option>
                        <option value="100">100 / hal</option>
                    </select>
                </div>
                <div class="col-12 col-xl-3 d-flex align-items-center gap-2">
                    <button type="submit" class="btn btn-sm btn-primary fw-semibold px-3 flex-grow-1">
                        <i class="fa-solid fa-magnifying-glass me-1"></i> Cari
                    </button>
                    <button type="button" id="btnResetSkuFilter" class="btn btn-sm btn-light border" title="Reset Filter">
                        <i class="fa-solid fa-rotate-left"></i>
                    </button>
                </div>
            </form>
        </div>

        <!-- Async Container -->
        <div id="asyncSkuContainer"></div>
    </div>

    <!-- Modal Interaktif Add / Edit Master SKU -->
    <div class="modal fade" id="skuFormModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <form id="skuMasterForm" class="modal-content rounded-4 border-0 shadow-lg">
                <div class="modal-header bg-light border-bottom py-3 px-4">
                    <div class="d-flex align-items-center gap-2.5">
                        <div class="rounded-3 bg-primary text-white d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                            <i class="fa-solid fa-box-open"></i>
                        </div>
                        <div>
                            <h6 class="modal-title fw-bold mb-0 text-dark" id="skuModalTitle">Tambah Master SKU Baru</h6>
                            <span class="fs-9 text-muted">Atur identitas SKU, multi-barcode 1:N, dan hierarki UoM dinamis</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill fs-9 px-2.5 py-1" id="btnFillDummySku" title="Isi Data Contoh">
                            <i class="fa-solid fa-wand-magic-sparkles text-primary me-1"></i> Isi Contoh
                        </button>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                </div>

                <div class="modal-body p-4">
                    <input type="hidden" id="skuFormId" value="">

                    <!-- Live Preview Card -->
                    <div class="rounded-3 border bg-primary bg-opacity-10 border-primary border-opacity-25 p-3 mb-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="badge bg-primary font-mono" id="previewSkuCode">SKU-BARU</span>
                                <strong class="text-dark fs-7" id="previewSkuName">Nama Produk Belum Diisi</strong>
                                <span class="badge bg-white text-secondary border fs-9 d-none" id="previewSkuVariant"></span>
                            </div>
                            <div class="fs-9 text-muted" id="previewUomChain">
                                <i class="fa-solid fa-cubes me-1 text-primary"></i> L1: PCS (Base)
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-white text-dark border fs-9 font-mono" id="previewBarcodeCount">0 Barcode</span>
                            <span class="badge bg-white text-dark border fs-9 font-mono" id="previewUomCount">1 Level UoM</span>
                        </div>
                    </div>

                    <!-- 1. Identitas SKU -->
                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-4">
                            <label class="form-label fs-8 fw-bold">Kode SKU <span class="text-danger">*</span></label>
                            <input type="text" id="skuFormCode" name="sku_code" class="form-control form-control-sm font-mono text-uppercase" placeholder="SKU-ULI-001" required>
                        </div>
                        <div class="col-12 col-md-5">
                            <label class="form-label fs-8 fw-bold">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" id="skuFormName" name="sku_name" class="form-control form-control-sm" placeholder="Nama lengkap produk..." required>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label fs-8 fw-bold">Variant Label</label>
                            <input type="text" id="skuFormVariant" name="variant_label" class="form-control form-control-sm" placeholder="mis. 5 Kg / Original">
                        </div>
                    </div>

                    <!-- 2. Interactive Multi-Barcode Chip Input -->
                    <div class="border rounded-3 p-3 bg-white mb-4">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                            <label class="form-label fs-8 fw-bold mb-0">
                                <i class="fa-solid fa-barcode text-primary me-1"></i> Daftar Barcode (1:N)
                            </label>
                            <button type="button" class="btn btn-sm btn-light border rounded-pill fs-9 px-2.5 py-0.5" id="btnGenSampleBarcode">
                                <i class="fa-solid fa-shuffle text-primary me-1"></i> Generate EAN-13
                            </button>
                        </div>
                        <div class="input-group input-group-sm mb-2">
                            <span class="input-group-text bg-light"><i class="fa-solid fa-qrcode text-muted"></i></span>
                            <input type="text" id="barcodeChipInput" class="form-control font-mono"
                                   placeholder="Scan / ketik barcode lalu tekan Enter (bisa paste banyak dipisah koma)...">
                            <button type="button" class="btn btn-outline-primary fw-semibold" id="btnAddBarcodeChip">
                                <i class="fa-solid fa-plus me-1"></i> Tambah
                            </button>
                        </div>
                        <div id="barcodeChipsContainer" class="d-flex flex-wrap gap-1.5 min-h-25">
                            <span class="fs-9 text-muted fst-italic" id="barcodeEmptyHint">Belum ada barcode ditambahkan (opsional, bisa ditambah kapan saja).</span>
                        </div>
                    </div>

                    <!-- 3. Interactive UoM Dinamis Builder + Preset -->
                    <div class="border rounded-3 p-3 bg-light">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                            <div>
                                <span class="fw-bold fs-8 text-dark"><i class="fa-solid fa-layer-group text-primary me-1"></i> Konfigurasi UoM Dinamis (L1 = Base → L4+)</span>
                                <span class="d-block fs-9 text-muted">Klik preset cepat atau tambah level manual. Konversi mengacu langsung ke L1.</span>
                            </div>
                            <button type="button" class="btn btn-sm btn-primary rounded-pill px-2.5 py-1 fs-9 fw-semibold" onclick="window.addUomRow()">
                                <i class="fa-solid fa-plus me-1"></i> Tambah Level
                            </button>
                        </div>

                        <!-- Quick UoM Presets -->
                        <div class="d-flex flex-wrap align-items-center gap-1.5 mb-3">
                            <span class="fs-9 fw-bold text-uppercase text-muted me-1">Preset:</span>
                            <button type="button" class="uom-preset-btn" onclick="window.applyUomPreset('pcs_pak_kar')">PCS → PAK (6) → KAR (24)</button>
                            <button type="button" class="uom-preset-btn" onclick="window.applyUomPreset('pcs_lsn_kar')">PCS → LSN (12) → KAR (72)</button>
                            <button type="button" class="uom-preset-btn" onclick="window.applyUomPreset('4level')">4 Level: PC → IPAK → PAK → KAR</button>
                            <button type="button" class="uom-preset-btn" onclick="window.applyUomPreset('gr_kg')">GR → KG (1000)</button>
                        </div>

                        <div class="table-responsive bg-white rounded-3 border">
                            <table class="table table-sm align-middle mb-0 fs-8">
                                <thead class="table-light">
                                    <tr class="text-muted text-uppercase fs-9">
                                        <th class="ps-2" style="width: 78px;">Level</th>
                                        <th style="width: 115px;">Kode UoM</th>
                                        <th>Nama UoM</th>
                                        <th style="width: 165px;">Konversi ke L1</th>
                                        <th style="width: 44px;"></th>
                                    </tr>
                                </thead>
                                <tbody id="uomRowsContainer"></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-light border-top px-4 py-3">
                    <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary fw-bold px-4" id="btnSaveSku">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan SKU
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const skuAsyncUrl = "{{ route('cardstock.items.async') }}";
        const skuStoreUrl = "{{ route('cardstock.items.store') }}";
        const skuBaseApiUrl = "{{ url('/master/api-data/cardstock/items') }}";
        let modalBarcodes = [];

        function loadSkuAsync(pageUrl = null) {
            const url = pageUrl || skuAsyncUrl;
            const params = pageUrl ? {} : {
                search: $('#filterSkuSearch').val().trim(),
                status: $('#filterSkuStatus').val(),
                per_page: $('#filterSkuPerPage').val(),
            };
            AppApi.loadHtml(url, params, '#asyncSkuContainer');
        }

        function renderBarcodeChips() {
            const $wrap = $('#barcodeChipsContainer').empty();
            if (!modalBarcodes.length) {
                $wrap.html('<span class="fs-9 text-muted fst-italic">Belum ada barcode ditambahkan (opsional, bisa ditambah kapan saja).</span>');
            } else {
                modalBarcodes.forEach((code, idx) => {
                    $wrap.append(`
                        <span class="barcode-chip font-mono">
                            <i class="fa-solid fa-barcode fs-9"></i>
                            <span>${code}</span>
                            <button type="button" class="btn-remove-chip" data-idx="${idx}" title="Hapus barcode">
                                <i class="fa-solid fa-circle-xmark"></i>
                            </button>
                        </span>
                    `);
                });
            }
            updateSkuLivePreview();
        }

        function addBarcodesFromText(raw) {
            const parts = String(raw || '').split(/[\r\n,;]+/).map(s => s.trim()).filter(Boolean);
            let added = 0;
            parts.forEach(code => {
                if (!modalBarcodes.includes(code)) {
                    modalBarcodes.push(code);
                    added++;
                }
            });
            if (added > 0) renderBarcodeChips();
        }

        function updateSkuLivePreview() {
            const code = $('#skuFormCode').val().trim().toUpperCase() || 'SKU-BARU';
            const name = $('#skuFormName').val().trim() || 'Nama Produk Belum Diisi';
            const variant = $('#skuFormVariant').val().trim();

            $('#previewSkuCode').text(code);
            $('#previewSkuName').text(name);
            if (variant) {
                $('#previewSkuVariant').text(variant).removeClass('d-none');
            } else {
                $('#previewSkuVariant').addClass('d-none');
            }

            $('#previewBarcodeCount').text(`${modalBarcodes.length} Barcode`);

            const rows = $('#uomRowsContainer tr');
            $('#previewUomCount').text(`${rows.length} Level UoM`);

            const parts = [];
            let baseCode = 'BASE';
            rows.each(function (i) {
                const lvl = $(this).find('.uom-level').val() || (i + 1);
                const uCode = ($(this).find('.uom-code').val() || '').trim().toUpperCase() || `L${lvl}`;
                const conv = $(this).find('.uom-conv').val().trim();
                if (i === 0) {
                    baseCode = uCode;
                    parts.push(`L${lvl}: ${uCode} (Base)`);
                } else {
                    parts.push(conv ? `L${lvl}: ${uCode} = ${conv} ${baseCode}` : `L${lvl}: ${uCode}`);
                }
            });
            $('#previewUomChain').html(`<i class="fa-solid fa-cubes me-1 text-primary"></i> ${parts.join(' &nbsp;·&nbsp; ') || 'Belum ada UoM'}`);
        }

        function reindexUomRows() {
            $('#uomRowsContainer tr').each(function (idx) {
                const lvl = idx + 1;
                $(this).find('.uom-level').val(lvl);
                const $badge = $(this).find('.uom-lvl-badge');
                $badge.text(lvl === 1 ? 'L1 BASE' : `L${lvl}`);
                $badge.toggleClass('bg-primary text-white', lvl === 1).toggleClass('bg-light text-dark border', lvl !== 1);
            });
            updateSkuLivePreview();
        }

        window.addUomRow = function (data = null) {
            const tbody = $('#uomRowsContainer');
            const nextLevel = data ? data.uom_level : (tbody.find('tr').length + 1);
            const code = data ? (data.uom_code || '') : (nextLevel === 1 ? 'PCS' : '');
            const name = data ? (data.uom_name || '') : (nextLevel === 1 ? 'Pcs' : '');
            const conv = data && data.conv_to_base_pcs !== null && data.conv_to_base_pcs !== undefined
                ? parseFloat(data.conv_to_base_pcs)
                : (nextLevel === 1 ? 1 : '');

            tbody.append(`
                <tr>
                    <td class="ps-2">
                        <input type="hidden" class="uom-level" value="${nextLevel}">
                        <span class="badge font-mono fs-9 uom-lvl-badge ${nextLevel === 1 ? 'bg-primary text-white' : 'bg-light text-dark border'}">
                            ${nextLevel === 1 ? 'L1 BASE' : 'L' + nextLevel}
                        </span>
                    </td>
                    <td><input type="text" class="form-control form-control-sm font-mono text-uppercase uom-code" value="${code}" placeholder="PCS" required></td>
                    <td><input type="text" class="form-control form-control-sm uom-name" value="${name}" placeholder="Pcs / Pak / Karton" required></td>
                    <td><input type="number" step="0.000001" min="0.000001" class="form-control form-control-sm font-mono uom-conv" value="${conv}" placeholder="Opsional"></td>
                    <td class="text-end pe-2">
                        <button type="button" class="btn btn-sm btn-light border text-danger px-2 py-0 btn-remove-uom" title="Hapus level">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </td>
                </tr>
            `);
            updateSkuLivePreview();
        };

        window.applyUomPreset = function (presetKey) {
            const presets = {
                pcs_pak_kar: [
                    { uom_level: 1, uom_code: 'PCS', uom_name: 'Pcs', conv_to_base_pcs: 1 },
                    { uom_level: 2, uom_code: 'PAK', uom_name: 'Pack', conv_to_base_pcs: 6 },
                    { uom_level: 3, uom_code: 'KAR', uom_name: 'Karton', conv_to_base_pcs: 24 },
                ],
                pcs_lsn_kar: [
                    { uom_level: 1, uom_code: 'PCS', uom_name: 'Pcs', conv_to_base_pcs: 1 },
                    { uom_level: 2, uom_code: 'LSN', uom_name: 'Lusin', conv_to_base_pcs: 12 },
                    { uom_level: 3, uom_code: 'KAR', uom_name: 'Karton', conv_to_base_pcs: 72 },
                ],
                '4level': [
                    { uom_level: 1, uom_code: 'PC', uom_name: 'Pcs', conv_to_base_pcs: 1 },
                    { uom_level: 2, uom_code: 'IPAK', uom_name: 'Inner Pak', conv_to_base_pcs: 6 },
                    { uom_level: 3, uom_code: 'PAK', uom_name: 'Pack', conv_to_base_pcs: 12 },
                    { uom_level: 4, uom_code: 'KAR', uom_name: 'Karton', conv_to_base_pcs: 48 },
                ],
                gr_kg: [
                    { uom_level: 1, uom_code: 'GR', uom_name: 'Gram', conv_to_base_pcs: 1 },
                    { uom_level: 2, uom_code: 'KG', uom_name: 'Kilogram', conv_to_base_pcs: 1000 },
                ],
            };
            const list = presets[presetKey];
            if (!list) return;
            $('#uomRowsContainer').empty();
            list.forEach(u => window.addUomRow(u));
            updateSkuLivePreview();
        };

        window.openSkuModal = function (skuData, showModal = true) {
            $('#skuMasterForm')[0].reset();
            $('#uomRowsContainer').empty();
            $('#barcodeChipInput').val('');
            modalBarcodes = [];

            if (skuData) {
                $('#skuModalTitle').text('Edit Master SKU — ' + skuData.sku_code);
                $('#skuFormId').val(skuData.id);
                $('#skuFormCode').val(skuData.sku_code);
                $('#skuFormName').val(skuData.sku_name);
                $('#skuFormVariant').val(skuData.variant_label || '');
                modalBarcodes = (skuData.barcodes || []).filter(b => b.is_active).map(b => b.barcode);
                const activeUoms = (skuData.uoms || []).filter(u => u.is_active);
                if (activeUoms.length) {
                    activeUoms.forEach(u => window.addUomRow(u));
                } else {
                    window.addUomRow();
                }
            } else {
                $('#skuModalTitle').text('Tambah Master SKU Baru');
                $('#skuFormId').val('');
                window.applyUomPreset('pcs_pak_kar');
            }

            renderBarcodeChips();

            if (showModal && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('skuFormModal')).show();
            }
        };

        $(document).ready(function () {
            loadSkuAsync();

            $(document).on('click', '#btnAddSku', function () {
                window.openSkuModal(null, false);
            });

            $(document).on('input', '#skuFormCode, #skuFormName, #skuFormVariant, .uom-code, .uom-name, .uom-conv', updateSkuLivePreview);

            $(document).on('click', '.btn-remove-uom', function () {
                if ($('#uomRowsContainer tr').length <= 1) {
                    window.showAppToast('Minimal harus ada 1 level UoM (L1 Base).', 'warning');
                    return;
                }
                $(this).closest('tr').remove();
                reindexUomRows();
            });

            $('#btnAddBarcodeChip').on('click', function () {
                addBarcodesFromText($('#barcodeChipInput').val());
                $('#barcodeChipInput').val('').focus();
            });

            $('#barcodeChipInput').on('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    addBarcodesFromText($(this).val());
                    $(this).val('');
                }
            });

            $(document).on('click', '.btn-remove-chip', function () {
                const idx = parseInt($(this).data('idx'), 10);
                modalBarcodes.splice(idx, 1);
                renderBarcodeChips();
            });

            $('#btnGenSampleBarcode').on('click', function () {
                const rand = '899' + Math.floor(1000000000 + Math.random() * 9000000000);
                addBarcodesFromText(rand);
            });

            $('#btnFillDummySku').on('click', function () {
                const num = Math.floor(100 + Math.random() * 899);
                $('#skuFormCode').val(`SKU-DMO-${num}`);
                $('#skuFormName').val(`Produk Demo Cardstock #${num}`);
                $('#skuFormVariant').val('Reguler 500ml');
                modalBarcodes = [`8991009${num}001`, `8991009${num}002`];
                window.applyUomPreset('pcs_pak_kar');
                renderBarcodeChips();
            });

            $('#filterSkuForm').on('submit', function (e) {
                e.preventDefault();
                loadSkuAsync();
            });

            $('#btnResetSkuFilter').on('click', function () {
                $('#filterSkuSearch').val('');
                $('#filterSkuStatus').val('active');
                $('#filterSkuPerPage').val('10');
                loadSkuAsync();
            });

            $(document).on('click', '#asyncSkuContainer .pagination a', function (e) {
                e.preventDefault();
                const href = $(this).attr('href');
                if (href) loadSkuAsync(href);
            });

            $(document).on('click', '.btn-edit-sku', function () {
                const raw = $(this).attr('data-sku');
                if (!raw) return;
                window.openSkuModal(JSON.parse(raw), true);
            });

            $(document).on('click', '.btn-toggle-sku', async function () {
                const id = $(this).data('id');
                const code = $(this).data('code');
                const active = $(this).data('active') === 1 || $(this).data('active') === '1';
                const ok = await window.appConfirm(
                    active ? `Nonaktifkan SKU ${code}? (Tidak ada hard delete)` : `Aktifkan kembali SKU ${code}?`,
                    { title: active ? 'Nonaktifkan SKU' : 'Aktifkan SKU', icon: 'warning' }
                );
                if (!ok) return;

                AppApi.post(`${skuBaseApiUrl}/${id}/toggle-active`, { _method: 'PATCH' }, {
                    onSuccess: function () {
                        loadSkuAsync();
                    }
                });
            });

            $('#skuMasterForm').on('submit', function (e) {
                e.preventDefault();
                // Tangkap input barcode yang belum sempat di-Enter
                if ($('#barcodeChipInput').val().trim() !== '') {
                    addBarcodesFromText($('#barcodeChipInput').val());
                    $('#barcodeChipInput').val('');
                }

                const id = $('#skuFormId').val();
                const uoms = [];
                $('#uomRowsContainer tr').each(function (idx) {
                    uoms.push({
                        uom_level: idx + 1,
                        uom_code: $(this).find('.uom-code').val().trim(),
                        uom_name: $(this).find('.uom-name').val().trim(),
                        conv_to_base_pcs: $(this).find('.uom-conv').val().trim() || null,
                    });
                });

                const payload = {
                    sku_code: $('#skuFormCode').val().trim(),
                    sku_name: $('#skuFormName').val().trim(),
                    variant_label: $('#skuFormVariant').val().trim(),
                    barcodes: modalBarcodes,
                    uoms: uoms,
                };
                if (id) payload._method = 'PUT';

                const url = id ? `${skuBaseApiUrl}/${id}` : skuStoreUrl;
                AppApi.post(url, payload, {
                    button: '#btnSaveSku',
                    onSuccess: function () {
                        bootstrap.Modal.getInstance(document.getElementById('skuFormModal'))?.hide();
                        loadSkuAsync();
                    }
                });
            });
        });
    </script>
@endpush
