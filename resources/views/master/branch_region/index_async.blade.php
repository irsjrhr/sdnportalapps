<div class="table-responsive">
    <table class="table table-hover align-middle mb-0 fs-7">
        <thead class="table-light">
            <tr>
                <th>Territory Code</th>
                <th>Nama Region</th>
                <th class="text-center">Status</th>
                <th class="text-center">Karyawan</th>
                <th class="text-end">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($branchRegions ?? [] as $row)
                <tr>
                    <td><span class="badge bg-primary-subtle text-primary fw-semibold font-monospace">{{ $row->territory_code }}</span></td>
                    <td class="fw-semibold">{{ $row->region }}</td>
                    <td class="text-center">
                        @if ($row->is_active)
                            <span class="badge bg-success-subtle text-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary">Non-Aktif</span>
                        @endif
                    </td>
                    <td class="text-center"><span class="badge bg-light text-dark border">{{ $row->karyawans_count ?? 0 }}</span></td>
                    <td class="text-end">
                        @can('master.branch-region.update')
                            <button type="button" class="btn btn-sm btn-outline-primary btn-edit-region"
                                data-kode="{{ $row->territory_code }}" data-nama="{{ $row->region }}" data-active="{{ $row->is_active ? 1 : 0 }}">
                                <i class="fa-regular fa-pen-to-square"></i>
                            </button>
                        @endcan
                        @can('master.branch-region.delete')
                            <button type="button" class="btn btn-sm btn-outline-danger btn-delete-region"
                                data-kode="{{ $row->territory_code }}" data-nama="{{ $row->region }}">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">Belum ada data branch region.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if (isset($branchRegions) && $branchRegions instanceof \Illuminate\Pagination\LengthAwarePaginator && $branchRegions->total() > 0)
    <div class="mt-3 pt-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2 fs-8 text-muted">
        <div>Menampilkan {{ $branchRegions->firstItem() }}–{{ $branchRegions->lastItem() }} dari {{ $branchRegions->total() }} region</div>
        <div>{{ $branchRegions->links('pagination::bootstrap-5') }}</div>
    </div>
@endif
