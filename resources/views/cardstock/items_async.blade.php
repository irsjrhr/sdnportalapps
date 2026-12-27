@if (!empty($dbError))
    <div class="alert alert-danger rounded-4 fs-7">
        <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $dbError }}
    </div>
@elseif ($blankStart)
    <div class="card border rounded-4 shadow-xs bg-white p-5 text-center">
        <div class="rounded-circle bg-primary-subtle text-primary mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
            <i class="fa-solid fa-magnifying-glass fs-4"></i>
        </div>
        <h6 class="fw-bold text-dark mb-1">Mode Blank Start Aktif</h6>
        <p class="fs-8 text-muted mb-0">
            Ketik minimal <strong>3 karakter</strong> (Kode SKU, Barcode, atau Nama Produk) lalu klik <strong>Cari</strong> untuk menampilkan data Master Product.
        </p>
    </div>
@else
    <div class="card border rounded-4 shadow-xs bg-white overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 fs-7">
                <thead class="table-light fs-8 text-uppercase text-muted">
                    <tr>
                        <th class="ps-4">SKU &amp; Nama Produk</th>
                        <th>Barcode (1:N)</th>
                        <th>UoM Dinamis (L1 → Ln)</th>
                        <th>Status</th>
                        <th class="pe-4 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr class="{{ !$item->is_active ? 'soft-deleted-row' : '' }}">
                            <td class="ps-4">
                                <span class="badge bg-primary-subtle text-primary font-mono d-inline-block mb-1">{{ $item->sku_code }}</span>
                                <strong class="text-dark d-block">{{ $item->sku_name }}</strong>
                                @if ($item->variant_label)
                                    <span class="fs-9 text-muted">Varian: {{ $item->variant_label }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @forelse ($item->barcodes->where('is_active', true) as $bc)
                                        <span class="badge bg-light text-dark border font-mono fs-9">{{ $bc->barcode }}</span>
                                    @empty
                                        <span class="text-muted fs-9">—</span>
                                    @endforelse
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach ($item->uoms->where('is_active', true) as $u)
                                        <span class="badge bg-light text-dark border font-mono fs-9" title="Konversi ke L1: {{ $u->conv_to_base_pcs ?? 'Opsional' }}">
                                            L{{ $u->uom_level }}: {{ $u->uom_code }} ({{ $u->uom_name }})
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td>
                                @if ($item->is_active)
                                    <span class="badge bg-success-subtle text-success">Active</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">Non-Active</span>
                                @endif
                            </td>
                            <td class="pe-4 text-end text-nowrap">
                                @can('master.cardstock-items.update')
                                    <button type="button" class="btn btn-sm btn-light border text-primary me-1 btn-edit-sku"
                                            data-sku='@json($item)' title="Edit SKU">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                @endcan
                                @can('master.cardstock-items.delete')
                                    <button type="button"
                                            class="btn btn-sm {{ $item->is_active ? 'btn-light border text-danger' : 'btn-outline-success' }} btn-toggle-sku"
                                            data-id="{{ $item->id }}"
                                            data-code="{{ $item->sku_code }}"
                                            data-active="{{ $item->is_active ? 1 : 0 }}"
                                            title="{{ $item->is_active ? 'Nonaktifkan SKU' : 'Aktifkan SKU' }}">
                                        <i class="fa-solid {{ $item->is_active ? 'fa-ban' : 'fa-rotate-left' }}"></i>
                                    </button>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted fs-8">
                                @if ($search !== '')
                                    Tidak ada SKU yang cocok dengan kata kunci <strong>"{{ $search }}"</strong>.
                                @else
                                    Belum ada data Master Product.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($items instanceof \Illuminate\Pagination\LengthAwarePaginator && $items->total() > 0)
            <div class="card-footer bg-white border-top py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2 fs-8 text-muted">
                <div>Menampilkan {{ $items->firstItem() }}–{{ $items->lastItem() }} dari {{ $items->total() }} SKU</div>
                <div>{{ $items->links('pagination::bootstrap-5') }}</div>
            </div>
        @endif
    </div>
@endif
