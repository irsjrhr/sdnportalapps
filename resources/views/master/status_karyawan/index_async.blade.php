<div class="table-responsive">
    <table class="table table-hover align-middle mb-0 fs-7">
        <thead class="table-light">
            <tr>
                <th>Kode</th>
                <th>Status Karyawan</th>
                <th class="text-center">Karyawan</th>
                <th class="text-end">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($statusKaryawans ?? [] as $row)
                <tr>
                    <td><span class="badge bg-primary-subtle text-primary fw-semibold font-monospace">{{ $row->kode_status_karyawan }}</span></td>
                    <td class="fw-semibold">{{ $row->status_karyawan }}</td>
                    <td class="text-center"><span class="badge bg-light text-dark border">{{ $row->karyawans_count ?? 0 }}</span></td>
                    <td class="text-end">
                        @can('master.status-karyawan.update')
                            <button type="button" class="btn btn-sm btn-outline-primary btn-edit-sk"
                                data-kode="{{ $row->kode_status_karyawan }}" data-nama="{{ $row->status_karyawan }}">
                                <i class="fa-regular fa-pen-to-square"></i>
                            </button>
                        @endcan
                        @can('master.status-karyawan.delete')
                            <button type="button" class="btn btn-sm btn-outline-danger btn-delete-sk"
                                data-kode="{{ $row->kode_status_karyawan }}" data-nama="{{ $row->status_karyawan }}">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center py-4 text-muted">Belum ada data status karyawan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if (isset($statusKaryawans) && $statusKaryawans instanceof \Illuminate\Pagination\LengthAwarePaginator && $statusKaryawans->total() > 0)
    <div class="mt-3 pt-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2 fs-8 text-muted">
        <div>Menampilkan {{ $statusKaryawans->firstItem() }}–{{ $statusKaryawans->lastItem() }} dari {{ $statusKaryawans->total() }} status karyawan</div>
        <div>{{ $statusKaryawans->links('pagination::bootstrap-5') }}</div>
    </div>
@endif
