<div class="table-responsive">
    <table class="table table-hover align-middle mb-0 fs-7">
        <thead class="table-light">
            <tr>
                <th>NIK</th>
                <th>Nama Karyawan</th>
                <th>Kantor Cabang</th>
                <th>Departemen</th>
                <th>Jabatan</th>
                <th>Akun User (<code>users_karyawan</code>)</th>
                <th>Status</th>
                <th class="text-end">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($karyawans ?? [] as $row)
                @php
                    $linkedUser = $row->userKaryawan?->user;
                @endphp
                <tr>
                    <td><span class="badge bg-dark-subtle text-dark fw-semibold">{{ $row->nik }}</span></td>
                    <td>
                        <div class="fw-semibold">{{ $row->nama_karyawan }}</div>
                        <small class="text-muted">{{ $row->no_hp ?: '-' }}</small>
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $row->cabang?->nama_cabang ?? $row->kode_cabang }}</div>
                        <small class="text-muted d-block mb-1">
                            <i class="fa-solid fa-location-dot me-1 text-secondary"></i>{{ $row->cabang?->alamat_cabang ?: '-' }}
                        </small>
                        @if ($row->cabangs && $row->cabangs->isNotEmpty())
                            <div class="d-flex flex-wrap gap-1 align-items-center">
                                <span class="text-muted" style="font-size: 10px;">Akses:</span>
                                @foreach ($row->cabangs as $cb)
                                    <span class="badge {{ $cb->kode_cabang === $row->kode_cabang ? 'bg-primary-subtle text-primary border border-primary-subtle' : 'bg-light text-dark border' }}"
                                          style="font-size: 10px;" title="{{ $cb->nama_cabang }}">
                                        {{ $cb->kode_cabang }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </td>
                    <td>{{ $row->departemen?->nama_dept ?? $row->kode_dept }}</td>
                    <td>{{ $row->jabatan?->nama_jabatan ?? $row->kode_jabatan }}</td>
                    <td>
                        @if ($linkedUser)
                            <span class="badge bg-success-subtle text-success border border-success-subtle">
                                <i class="fa-solid fa-link me-1"></i> {{ $linkedUser->username ?: $linkedUser->name }}
                            </span>
                        @else
                            <span class="text-muted fs-8">Belum terhubung</span>
                        @endif
                    </td>
                    <td>
                        @if ($row->status_aktif_karyawan === '1')
                            <span class="badge bg-primary-subtle text-primary">Aktif</span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary">Non-Aktif</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="d-flex flex-column align-items-end gap-1">
                            <div class="btn-group" role="group">
                                @can('master.karyawan.update')
                                    <button type="button"
                                        class="btn btn-sm btn-outline-secondary btn-set-cabang-karyawan"
                                        data-nik="{{ $row->nik }}"
                                        data-nama="{{ $row->nama_karyawan }}"
                                        data-primary-cabang="{{ $row->kode_cabang }}"
                                        data-akses-cabang='@json($row->cabangs ? $row->cabangs->pluck("kode_cabang")->values() : [])'
                                        title="Set Multi-Cabang Karyawan">
                                        <i class="fa-solid fa-map"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-primary btn-edit-karyawan"
                                        data-nik="{{ $row->nik }}"
                                        data-bpjs="{{ $row->no_bpjs }}"
                                        data-ktp="{{ $row->no_ktp }}"
                                        data-nama="{{ $row->nama_karyawan }}"
                                        data-tempat-lahir="{{ $row->tempat_lahir }}"
                                        data-tgl-lahir="{{ optional($row->tanggal_lahir)->format('Y-m-d') }}"
                                        data-status-kawin="{{ $row->kode_status_kawin }}"
                                        data-pendidikan="{{ $row->pendidikan_terakhir }}"
                                        data-cabang="{{ $row->kode_cabang }}"
                                        data-akses-cabang='@json($row->cabangs ? $row->cabangs->pluck("kode_cabang")->values() : [])'
                                        data-dept="{{ $row->kode_dept }}"
                                        data-jabatan="{{ $row->kode_jabatan }}"
                                        data-region="{{ $row->kode_region }}"
                                        data-hp="{{ $row->no_hp }}"
                                        data-jk="{{ $row->jenis_kelamin }}"
                                        data-status="{{ $row->status_karyawan }}"
                                        data-tgl-masuk="{{ optional($row->tanggal_masuk)->format('Y-m-d') }}"
                                        data-aktif="{{ $row->status_aktif_karyawan }}"
                                        data-nik-atasan="{{ $row->nik_atasan }}"
                                        data-kode-jadwal="{{ $row->kode_jadwal }}"
                                        data-pin="{{ $row->pin }}"
                                        data-lock-location="{{ $row->lock_location ?? '1' }}"
                                        data-lock-jam-kerja="{{ $row->lock_jam_kerja ?? '1' }}"
                                        data-tgl-nonaktif="{{ optional($row->tanggal_nonaktif)->format('Y-m-d') }}"
                                        data-tgl-off-gaji="{{ optional($row->tanggal_off_gaji)->format('Y-m-d') }}"
                                        data-user-id="{{ $linkedUser?->id }}"
                                        data-alamat="{{ $row->alamat }}"
                                        title="Edit">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </button>
                                @endcan
                                @can('master.karyawan.delete')
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-delete-karyawan"
                                        data-nik="{{ $row->nik }}" data-nama="{{ $row->nama_karyawan }}" title="Delete">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </button>
                                @endcan
                            </div>
                            <div class="d-flex gap-1 justify-content-end flex-wrap">
                                @can('master.karyawan.update')
                                    @if (!$linkedUser)
                                        <button type="button"
                                            class="btn btn-sm btn-outline-primary py-0 px-2 btn-create-user-karyawan"
                                            style="font-size: 11px;"
                                            data-nik="{{ $row->nik }}"
                                            data-nama="{{ $row->nama_karyawan }}"
                                            title="Tautkan atau Buat User (1 User = 1 Karyawan)">
                                            <i class="fa-solid fa-user-plus me-1"></i> Buat / Link User
                                        </button>
                                    @else
                                        <button type="button"
                                            class="btn btn-sm btn-outline-danger py-0 px-2 btn-delete-user-karyawan"
                                            style="font-size: 11px;"
                                            data-nik="{{ $row->nik }}"
                                            data-nama="{{ $row->nama_karyawan }}"
                                            data-username="{{ $linkedUser->username ?: $linkedUser->email }}"
                                            title="Lepas Relasi User (Akun User tetap ada)">
                                            <i class="fa-solid fa-link-slash me-1"></i> Lepas User
                                        </button>
                                    @endif
                                @endcan
                            </div>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center py-4 text-muted">Belum ada data karyawan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if (isset($karyawans) && $karyawans instanceof \Illuminate\Pagination\LengthAwarePaginator && $karyawans->total() > 0)
    <div class="mt-3 pt-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2 fs-8 text-muted">
        <div>Menampilkan {{ $karyawans->firstItem() }}–{{ $karyawans->lastItem() }} dari {{ $karyawans->total() }} karyawan</div>
        <div>{{ $karyawans->links('pagination::bootstrap-5') }}</div>
    </div>
@endif

<script type="application/json" id="unlinkedUsersPayload">@json($unlinkedUsers ?? [])</script>
