<div class="table-responsive">
    <table class="table table-hover align-middle mb-0 fs-7">
        <thead class="table-light">
            <tr>
                <th>Kode</th>
                <th>Status Kawin</th>
                <th class="text-center">Karyawan</th>
                <th class="text-end">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($statusKawins ?? [] as $row)
                <tr>
                    <td><span class="badge bg-primary-subtle text-primary fw-semibold font-monospace">{{ $row->kode_status_kawin }}</span></td>
                    <td class="fw-semibold">{{ $row->status_kawin }}</td>
                    <td class="text-center"><span class="badge bg-light text-dark border">{{ $row->karyawans_count ?? 0 }}</span></td>
                    <td class="text-end">
                        @can('master.status-kawin.update')
                            <button type="button" class="btn btn-sm btn-outline-primary btn-edit-kawin"
                                data-kode="{{ $row->kode_status_kawin }}" data-nama="{{ $row->status_kawin }}">
                                <i class="fa-regular fa-pen-to-square"></i>
                            </button>
                        @endcan
                        @can('master.status-kawin.delete')
                            <button type="button" class="btn btn-sm btn-outline-danger btn-delete-kawin"
                                data-kode="{{ $row->kode_status_kawin }}" data-nama="{{ $row->status_kawin }}">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center py-4 text-muted">Belum ada data status kawin.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if (isset($statusKawins) && $statusKawins instanceof \Illuminate\Pagination\LengthAwarePaginator && $statusKawins->total() > 0)
    <div class="mt-3 pt-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2 fs-8 text-muted">
        <div>Menampilkan {{ $statusKawins->firstItem() }}–{{ $statusKawins->lastItem() }} dari {{ $statusKawins->total() }} status kawin</div>
        <div>{{ $statusKawins->links('pagination::bootstrap-5') }}</div>
    </div>
@endif
