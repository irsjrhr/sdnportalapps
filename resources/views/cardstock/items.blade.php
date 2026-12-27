@extends('layouts.app', [
    'currentModule' => 'master',
    'currentPage' => 'cardstock-items',
    'pageTitleClean' => 'Master Barang & Barcode',
])

@section('title', 'Master Barang & Barcode — Cardstock')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/warehouse.css') }}">
@endpush

@php
    $categories = [
        ['id' => 1, 'name' => 'Personal Care'],
        ['id' => 2, 'name' => 'Oral Care'],
        ['id' => 3, 'name' => 'Foods & Seasoning'],
        ['id' => 4, 'name' => 'Home Care'],
    ];

    $initialItems = [
        [
            'id' => 1,
            'sku' => 'SKU-ULI-001',
            'name' => 'Lifebuoy Bodywash Refill 450ml',
            'category_name' => 'Personal Care',
            'stock' => 240,
            'default_uom' => 'Karton',
            'uoms' => ['Karton', 'Pack', 'Pcs'],
            'barcodes' => ['8991002101011', '8991002101018'],
            'is_deleted' => false,
        ],
        [
            'id' => 2,
            'sku' => 'SKU-ULI-002',
            'name' => 'Pepsodent White 190gr',
            'category_name' => 'Oral Care',
            'stock' => 185,
            'default_uom' => 'Karton',
            'uoms' => ['Karton', 'Pack', 'Pcs'],
            'barcodes' => ['8991002102025'],
            'is_deleted' => false,
        ],
        [
            'id' => 3,
            'sku' => 'SKU-ULI-003',
            'name' => 'Kecap Bango Manis Pouch 520ml',
            'category_name' => 'Foods & Seasoning',
            'stock' => 320,
            'default_uom' => 'Karton',
            'uoms' => ['Karton', 'Pack', 'Pcs'],
            'barcodes' => ['8991002103039', '8991002103046'],
            'is_deleted' => false,
        ],
        [
            'id' => 4,
            'sku' => 'SKU-ULI-004',
            'name' => 'Rinso Anti Noda Molto 770gr',
            'category_name' => 'Home Care',
            'stock' => 95,
            'default_uom' => 'Karton',
            'uoms' => ['Karton', 'Pack', 'Pcs'],
            'barcodes' => ['8991002104043'],
            'is_deleted' => true,
        ],
    ];
@endphp

@section('content')
    <section
        class="project-header p-4 bg-white border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="project-title-area d-flex align-items-center gap-3">
            <div class="rounded-3 d-flex align-items-center justify-content-center text-white bg-primary shadow-xs"
                style="width: 48px; height: 48px;">
                <i class="fa-solid fa-box fs-4"></i>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2">
                    <h1 class="project-title h4 fw-extrabold mb-0 text-dark">Master Data Barang & Label Barcode</h1>
                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle fs-9">UI
                        STATIS</span>
                </div>
                <span class="text-muted fs-7">Katalog SKU barang, multiple barcode per SKU, serta UOM (Karton, Pack,
                    Pcs)</span>
            </div>
        </div>

        <button class="btn btn-primary px-3 py-2 fw-semibold rounded-3 d-flex align-items-center gap-2 shadow-sm"
            data-bs-toggle="modal" data-bs-target="#addItemModal">
            <i class="fa-solid fa-plus"></i> Tambah Barang
        </button>
    </section>

    <div class="view-wrapper flex-grow-1 p-4 bg-main">
        <div class="card border rounded-4 shadow-xs bg-white overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 fs-7">
                    <thead class="table-light fs-8 text-uppercase text-muted">
                        <tr>
                            <th class="ps-4">SKU & Barcode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>UOM</th>
                            <th>Deleted</th>
                            <th class="pe-4 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="itemsTableBody"></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add Item Modal -->
    <div class="modal fade" id="addItemModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form onsubmit="handleAddItem(event)" class="modal-content rounded-4">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Tambah Master Barang</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label fs-8 fw-bold">SKU</label>
                        <input type="text" id="newItemSku" class="form-control form-control-sm font-mono"
                            placeholder="SKU-ULI-005" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fs-8 fw-bold">Nama Barang</label>
                        <input type="text" id="newItemName" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fs-8 fw-bold">Kategori</label>
                        <select id="newItemCat" class="form-select form-select-sm" required>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat['name'] }}">{{ $cat['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fs-8 fw-bold">Barcode Utama</label>
                        <input type="text" id="newItemBarcode" class="form-control form-control-sm font-mono"
                            placeholder="8991002105050" required>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label fs-8 fw-bold">Default UOM</label>
                            <select id="newItemUom" class="form-select form-select-sm">
                                <option value="Pcs">Pcs</option>
                                <option value="Pack">Pack</option>
                                <option value="Karton" selected>Karton</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fs-8 fw-bold">Stok Awal</label>
                            <input type="number" id="newItemStock" class="form-control form-control-sm" value="10"
                                min="0" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary fw-bold">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const staticItems = @json($initialItems);
        let nextItemId = 10;

        function renderItemsTable() {
            const tbody = document.getElementById('itemsTableBody');
            tbody.innerHTML = staticItems.map((item) => {
                const del = item.is_deleted;
                const barcodesHtml = item.barcodes.map(b =>
                    `<span class="badge bg-light text-dark border font-mono fs-9">${b}</span>`).join(' ');
                const uomsHtml = item.uoms.map(u =>
                    `<span class="badge bg-light text-dark border font-mono fs-9">${u}</span>`).join(' ');
                return `
            <tr class="${del ? 'opacity-60 bg-slate-50 dark:bg-slate-800/20 soft-deleted-row' : ''}">
                <td class="ps-4">
                    <span class="badge bg-primary-subtle text-primary font-mono d-inline-block mb-1">${item.sku}</span>
                    <div class="d-flex flex-wrap gap-1">${barcodesHtml}</div>
                </td>
                <td><strong class="text-dark">${item.name}</strong></td>
                <td class="fs-8 text-muted">${item.category_name}</td>
                <td class="fw-bold font-mono">${item.stock} ${item.default_uom}</td>
                <td>${uomsHtml}</td>
                <td>${del ? '<span class="badge bg-danger-subtle text-danger border border-danger">Deleted</span>' : '<span class="badge bg-success-subtle text-success">Active</span>'}</td>
                <td class="pe-4 text-end">
                    ${del
                        ? `<button type="button" class="btn btn-sm btn-outline-success" onclick="toggleItemTrash(${item.id}, false)"><i class="fa-solid fa-rotate-left"></i> Restore</button>`
                        : `<button type="button" class="btn btn-sm btn-light border text-danger" onclick="toggleItemTrash(${item.id}, true)" title="Soft Delete"><i class="fa-solid fa-trash"></i></button>`}
                </td>
            </tr>
        `;
            }).join('');
        }

        function toggleItemTrash(id, isDeleted) {
            const found = staticItems.find(i => i.id === id);
            if (!found) return;
            found.is_deleted = isDeleted;
            renderItemsTable();
            if (typeof window.showAppToast === 'function') {
                window.showAppToast(isDeleted ? 'Barang di-soft delete (UI statis).' : 'Barang di-restore (UI statis).',
                    isDeleted ? 'warning' : 'success');
            }
        }

        function handleAddItem(e) {
            e.preventDefault();
            staticItems.unshift({
                id: ++nextItemId,
                sku: document.getElementById('newItemSku').value.trim(),
                name: document.getElementById('newItemName').value.trim(),
                category_name: document.getElementById('newItemCat').value,
                barcodes: [document.getElementById('newItemBarcode').value.trim()],
                default_uom: document.getElementById('newItemUom').value,
                stock: parseInt(document.getElementById('newItemStock').value || '0', 10),
                uoms: ['Karton', 'Pack', 'Pcs'],
                is_deleted: false,
            });
            bootstrap.Modal.getInstance(document.getElementById('addItemModal'))?.hide();
            e.target.reset();
            renderItemsTable();
            if (typeof window.showAppToast === 'function') {
                window.showAppToast('Barang ditambahkan ke daftar statis.', 'success');
            }
        }

        document.addEventListener('DOMContentLoaded', renderItemsTable);
    </script>
@endpush
