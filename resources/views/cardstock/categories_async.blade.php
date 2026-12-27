@if (!empty($dbError))
    <div class="alert alert-danger rounded-4 fs-7">
        <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $dbError }}
    </div>
@else
    <div class="card border rounded-4 shadow-xs bg-white overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 fs-7">
                <thead class="table-light fs-8 text-uppercase text-muted">
                    <tr>
                        <th class="ps-4">Kode</th>
                        <th>Nama Kategori Kegiatan</th>
                        <th>Aturan Kombinasi Valid (Tipe × Lokasi)</th>
                        <th>Status</th>
                        <th class="pe-4 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $cat)
                        <tr class="{{ !$cat->is_active ? 'soft-deleted-row' : '' }}">
                            <td class="ps-4 font-mono fw-bold text-primary">{{ $cat->code }}</td>
                            <td><strong class="text-dark">{{ $cat->name }}</strong></td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @forelse ($cat->rules as $r)
                                        <span class="badge {{ $r->tipe_transaksi === 'MASUK' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle' }} fs-9">
                                            {{ $r->tipe_transaksi }} · {{ $r->lokasi_stok }}
                                        </span>
                                    @empty
                                        <span class="text-muted fs-9">Belum ada aturan aktif</span>
                                    @endforelse
                                </div>
                            </td>
                            <td>
                                @if ($cat->is_active)
                                    <span class="badge bg-success-subtle text-success">Active</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">Non-Active</span>
                                @endif
                            </td>
                            <td class="pe-4 text-end text-nowrap">
                                @can('master.cardstock-categories.update')
                                    <button type="button" class="btn btn-sm btn-light border text-primary me-1 btn-edit-cat"
                                            data-cat='@json($cat)' title="Edit Kategori">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                @endcan
                                @can('master.cardstock-categories.delete')
                                    <button type="button"
                                            class="btn btn-sm {{ $cat->is_active ? 'btn-light border text-danger' : 'btn-outline-success' }} btn-toggle-cat"
                                            data-id="{{ $cat->id }}"
                                            data-name="{{ $cat->name }}"
                                            data-active="{{ $cat->is_active ? 1 : 0 }}"
                                            title="{{ $cat->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                        <i class="fa-solid {{ $cat->is_active ? 'fa-ban' : 'fa-rotate-left' }}"></i>
                                    </button>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted fs-8">Belum ada data Kategori Kegiatan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($categories instanceof \Illuminate\Pagination\LengthAwarePaginator && $categories->total() > 0)
            <div class="card-footer bg-white border-top py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2 fs-8 text-muted">
                <div>Menampilkan {{ $categories->firstItem() }}–{{ $categories->lastItem() }} dari {{ $categories->total() }} kategori</div>
                <div>{{ $categories->links('pagination::bootstrap-5') }}</div>
            </div>
        @endif
    </div>
@endif
