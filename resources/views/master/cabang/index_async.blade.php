<div class="table-responsive">
    <table class="table table-hover align-middle mb-0 fs-7">
        <thead class="table-light">
            <tr>
                <th>Kode</th>
                <th>Nama Cabang</th>
                <th>Alamat</th>
                <th>Telepon</th>
                <th>Koordinat &amp; Maps</th>
                <th class="text-center">Karyawan</th>
                <th class="text-end">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($cabangs ?? [] as $row)
                <tr>
                    <td><span class="badge bg-primary-subtle text-primary fw-semibold">{{ $row->kode_cabang }}</span></td>
                    <td class="fw-semibold">{{ $row->nama_cabang }}</td>
                    <td class="text-muted">{{ $row->alamat_cabang ?: '-' }}</td>
                    <td>{{ $row->telepon_cabang ?: '-' }}</td>
                    <td>
                        @if ($row->lat !== null && $row->lat !== '' && $row->long !== null && $row->long !== '')
                            <div class="d-flex flex-column align-items-start gap-1">
                                <span class="badge bg-light text-dark border font-monospace fs-8">
                                    {{ $row->lat }}, {{ $row->long }}
                                </span>
                                <button type="button"
                                    class="btn btn-sm btn-outline-success py-0 px-2 btn-view-cabang-map"
                                    style="font-size: 11px;"
                                    data-kode="{{ $row->kode_cabang }}"
                                    data-nama="{{ $row->nama_cabang }}"
                                    data-alamat="{{ $row->alamat_cabang }}"
                                    data-lat="{{ $row->lat }}"
                                    data-long="{{ $row->long }}"
                                    data-radius="{{ $row->radius_cabang ?? 100 }}">
                                    <i class="fa-solid fa-map-location-dot me-1"></i> Lihat Map
                                </button>
                            </div>
                        @else
                            <span class="text-muted fs-8">Belum diset</span>
                        @endif
                    </td>
                    <td class="text-center"><span class="badge bg-light text-dark border">{{ $row->karyawans_count ?? 0 }}</span></td>
                    <td class="text-end">
                        @can('master.cabang.update')
                            <button type="button" class="btn btn-sm btn-outline-primary btn-edit-cabang"
                                data-kode="{{ $row->kode_cabang }}"
                                data-nama="{{ $row->nama_cabang }}"
                                data-alamat="{{ $row->alamat_cabang }}"
                                data-telepon="{{ $row->telepon_cabang }}"
                                data-lat="{{ $row->lat }}"
                                data-long="{{ $row->long }}"
                                data-radius="{{ $row->radius_cabang }}">
                                <i class="fa-regular fa-pen-to-square"></i>
                            </button>
                        @endcan
                        @can('master.cabang.delete')
                            <button type="button" class="btn btn-sm btn-outline-danger btn-delete-cabang"
                                data-kode="{{ $row->kode_cabang }}" data-nama="{{ $row->nama_cabang }}">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">Belum ada data cabang.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if (isset($cabangs) && $cabangs instanceof \Illuminate\Pagination\LengthAwarePaginator && $cabangs->total() > 0)
    <div class="mt-3 pt-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2 fs-8 text-muted">
        <div>Menampilkan {{ $cabangs->firstItem() }}–{{ $cabangs->lastItem() }} dari {{ $cabangs->total() }} cabang</div>
        <div>{{ $cabangs->links('pagination::bootstrap-5') }}</div>
    </div>
@endif
