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
                        <th class="ps-4">Cabang</th>
                        <th>Periode</th>
                        <th>SKU</th>
                        <th>Lokasi</th>
                        <th>UoM</th>
                        <th class="text-end">Opening Qty (18,4)</th>
                        <th>Snapshot Konversi</th>
                        <th>Sumber</th>
                        <th>Catatan</th>
                        <th class="pe-4 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($balances as $row)
                        <tr>
                            <td class="ps-4">
                                <span class="badge bg-light text-dark border font-mono">{{ $row->kode_cabang }}</span>
                                <span class="d-block fs-9 text-muted">{{ $row->cabang?->nama_cabang }}</span>
                            </td>
                            <td class="font-mono fs-8">{{ optional($row->period_month)->format('Y-m-d') }}</td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary font-mono">{{ $row->sku?->sku_code }}</span>
                                <strong class="d-block text-dark fs-8">{{ $row->sku?->sku_name }}</strong>
                            </td>
                            <td>
                                <span class="badge {{ $row->lokasi_stok === 'GOOD' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                    {{ $row->lokasi_stok }}
                                </span>
                            </td>
                            <td class="font-mono fs-8">L{{ $row->uom_level }} · {{ $row->uom_code_snapshot }}</td>
                            <td class="text-end font-mono fw-bold text-dark">{{ $row->opening_qty }}</td>
                            <td class="font-mono fs-9 text-muted">{{ $row->conv_to_base_pcs_snapshot ?? '—' }}</td>
                            <td>
                                <span class="badge bg-info-subtle text-info fs-9">{{ $row->source_type }}</span>
                            </td>
                            <td class="fs-9 text-muted">{{ $row->notes ?? '—' }}</td>
                            <td class="pe-4 text-end text-nowrap">
                                @canany(['master.cardstock-opening-balance.delete', 'master.cardstock-opening-balance.update'])
                                    <button type="button"
                                            class="btn btn-sm btn-light border text-danger btn-delete-ob"
                                            data-id="{{ $row->id }}"
                                            data-label="{{ $row->sku?->sku_code ?? 'SKU' }} ({{ $row->uom_code_snapshot }})"
                                            title="Hapus Permanen Saldo Awal">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                @endcanany
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-5 text-muted fs-8">
                                Belum ada data Saldo Awal Bulan untuk filter ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($balances instanceof \Illuminate\Pagination\LengthAwarePaginator && $balances->total() > 0)
            <div class="card-footer bg-white border-top py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2 fs-8 text-muted">
                <div>Menampilkan {{ $balances->firstItem() }}–{{ $balances->lastItem() }} dari {{ $balances->total() }} saldo awal</div>
                <div>{{ $balances->links('pagination::bootstrap-5') }}</div>
            </div>
        @endif
    </div>
@endif
