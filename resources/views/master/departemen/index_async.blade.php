<div class="table-responsive">
    <table class="table table-hover align-middle mb-0 fs-7">
        <thead class="table-light">
            <tr>
                <th>Kode</th>
                <th>Nama Departemen</th>
                <th class="text-center">Karyawan</th>
                <th class="text-end">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($departemens ?? [] as $row)
                <tr>
                    <td><span class="badge bg-primary-subtle text-primary fw-semibold">{{ $row->kode_dept }}</span></td>
                    <td class="fw-semibold">{{ $row->nama_dept }}</td>
                    <td class="text-center"><span class="badge bg-light text-dark border">{{ $row->karyawans_count ?? 0 }}</span></td>
                    <td class="text-end">
                        @can('master.departemen.update')
                            <button type="button" class="btn btn-sm btn-outline-primary btn-edit-dept"
                                data-kode="{{ $row->kode_dept }}" data-nama="{{ $row->nama_dept }}">
                                <i class="fa-regular fa-pen-to-square"></i>
                            </button>
                        @endcan
                        @can('master.departemen.delete')
                            <button type="button" class="btn btn-sm btn-outline-danger btn-delete-dept"
                                data-kode="{{ $row->kode_dept }}" data-nama="{{ $row->nama_dept }}">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center py-4 text-muted">Belum ada data departemen.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if (isset($departemens) && $departemens instanceof \Illuminate\Pagination\LengthAwarePaginator && $departemens->total() > 0)
    <div class="mt-3 pt-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2 fs-8 text-muted">
        <div>Menampilkan {{ $departemens->firstItem() }}–{{ $departemens->lastItem() }} dari {{ $departemens->total() }} departemen</div>
        <div>{{ $departemens->links('pagination::bootstrap-5') }}</div>
    </div>
@endif
