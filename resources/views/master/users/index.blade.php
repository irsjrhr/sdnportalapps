@extends('layouts.app')

@php
    $pageTitle = 'Users - Master - Syncboard';
    $currentPage = 'users';
    $currentModule = 'master';
@endphp

@section('content')
<section class="project-header p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div class="project-title-area d-flex align-items-center gap-3">
        <div class="project-icon-badge rounded-3 d-flex align-items-center justify-content-center text-white bg-success">
            <i class="fa-solid fa-users-gear fs-4"></i>
        </div>
        <div>
            <h1 class="project-title h3 fw-extrabold mb-0">Users Directory</h1>
            <span class="text-muted fs-7">Manage active user accounts, role memberships, and role permissions</span>
        </div>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
        <form id="filterForm" class="d-flex flex-wrap align-items-center gap-2">
            <div class="input-group" style="width: 220px;">
                <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-muted fs-8"></i></span>
                <input type="text" class="form-control fs-7" id="filterSearch" placeholder="Cari nama / username / email...">
            </div>
            <select class="form-select fs-7" id="filterRole" style="width: 170px;">
                <option value="">Semua Role</option>
                @foreach ($roles as $r)
                    <option value="{{ $r->name }}">{{ $r->name }}</option>
                @endforeach
                <option value="no_role">No Role</option>
            </select>
            <select class="form-select fs-7" id="filterPerPage" style="width: 110px;">
                <option value="10">10 / hal</option>
                <option value="25">25 / hal</option>
                <option value="50">50 / hal</option>
                <option value="100">100 / hal</option>
            </select>
            <button type="submit" class="btn btn-outline-primary fs-7 fw-semibold" title="Terapkan Filter">
                <i class="fa-solid fa-magnifying-glass me-1"></i> Cari
            </button>
            <button type="button" class="btn btn-light border fs-7" id="btnResetFilter" title="Reset Filter">
                <i class="fa-solid fa-rotate-left"></i>
            </button>
        </form>
        @can('master.users.create')
        <button class="btn btn-primary px-3 py-2 fw-semibold rounded-3 d-flex align-items-center gap-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#addUserModal">
            <i class="fa-solid fa-user-plus"></i> Add User
        </button>
        @endcan
    </div>
</section>

<div class="view-wrapper flex-grow-1 p-4">
    <div id="asyncTableContainer">
        <div class="card shadow-sm border rounded-4 p-5 text-center text-muted bg-white">
            <div class="spinner-border text-primary mx-auto mb-2" role="status"></div>
            <div class="fs-7">Memuat data user...</div>
        </div>
    </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('master.users.store') }}" class="modal-content rounded-4">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold fs-7">Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold fs-7">Username (Optional)</label>
                    <input type="text" name="username" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold fs-7">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold fs-7">Password</label>
                    <input type="password" name="password" class="form-control" minlength="8" required>
                </div>
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <label class="form-label fw-semibold fs-7 mb-0">Role (1 User = 1 Role)</label>
                    <input type="text" class="form-control form-control-sm" id="searchAddUserRole" placeholder="Cari role..." style="width: 170px;">
                </div>
                <div class="border rounded-3 p-2 bg-light" style="max-height: 180px; overflow-y: auto;">
                    <div class="row g-2" id="addUserRolesList">
                        @foreach ($roles as $r)
                            <div class="col-6 role-checkbox-item">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="role" value="{{ $r->name }}" id="add_user_role_{{ $r->id }}">
                                    <label class="form-check-label fs-8" for="add_user_role_{{ $r->id }}">{{ $r->name }}</label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save User</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" id="editUserForm" class="modal-content rounded-4">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold fs-7">Name</label>
                    <input type="text" name="name" id="editUserName" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold fs-7">Username</label>
                    <input type="text" name="username" id="editUserUsername" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold fs-7">Email</label>
                    <input type="email" name="email" id="editUserEmail" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold fs-7">New Password (Optional)</label>
                    <input type="password" name="password" class="form-control" minlength="8" placeholder="Kosongkan jika tidak diubah">
                </div>
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <label class="form-label fw-semibold fs-7 mb-0">Role (1 User = 1 Role)</label>
                    <input type="text" class="form-control form-control-sm" id="searchEditUserRole" placeholder="Cari role..." style="width: 170px;">
                </div>
                <div class="border rounded-3 p-2 bg-light" style="max-height: 180px; overflow-y: auto;">
                    <div class="row g-2" id="editUserRolesList">
                        @foreach ($roles as $r)
                            <div class="col-6 role-checkbox-item">
                                <div class="form-check">
                                    <input class="form-check-input edit-user-role" type="radio" name="role" value="{{ $r->name }}" id="edit_user_role_{{ $r->id }}">
                                    <label class="form-check-label fs-8" for="edit_user_role_{{ $r->id }}">{{ $r->name }}</label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Update User</button>
            </div>
        </form>
    </div>
</div>

<!-- View Relasi Karyawan Modal -->
<div class="modal fade" id="userKaryawanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
            <div class="modal-header border-bottom bg-white px-4 py-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-info text-white d-flex align-items-center justify-content-center shadow-sm" style="width: 42px; height: 42px;">
                        <i class="fa-solid fa-id-card-clip fs-5"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0">Detail User &amp; Relasi Karyawan</h5>
                        <small class="text-muted">Informasi akun login dan pemetaan data karyawan pada <code>users_karyawan</code></small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 bg-light">
                <!-- Card 1: Detail Akun User -->
                <div class="card border rounded-4 shadow-sm mb-3">
                    <div class="card-body p-3 p-md-4">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pb-3 mb-3 border-bottom">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center flex-shrink-0"
                                     id="ukUserAvatar" style="width: 46px; height: 46px; font-size: 1rem;">U</div>
                                <div>
                                    <div class="fw-bold text-dark fs-6 lh-sm" id="ukUserName">-</div>
                                    <div class="text-muted fs-8 mt-1">
                                        <span class="font-monospace" id="ukUserUsername">-</span>
                                        <span class="mx-1">·</span>
                                        <span id="ukUserIdBadge">ID #-</span>
                                    </div>
                                </div>
                            </div>
                            <span class="badge rounded-pill px-3 py-2 fs-8" id="ukRelationStatusBadge">-</span>
                        </div>

                        <div class="row g-3 fs-7">
                            <div class="col-12 col-md-5">
                                <div class="text-muted fs-8 mb-1">Email Akun</div>
                                <div class="fw-semibold text-dark text-break" id="ukUserEmail">-</div>
                            </div>
                            <div class="col-6 col-md-4">
                                <div class="text-muted fs-8 mb-1">Role Aplikasi</div>
                                <div class="d-flex flex-wrap gap-1" id="ukUserRoles">-</div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="text-muted fs-8 mb-1">Terdaftar Sejak</div>
                                <div class="fw-semibold text-dark" id="ukUserCreatedAt">-</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Detail Karyawan & Cabang (jika terhubung) -->
                <div id="ukHasKaryawan" class="d-none">
                    <div class="card border rounded-4 shadow-sm mb-3">
                        <div class="card-body p-3 p-md-4">
                            <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-info-subtle text-info rounded-circle p-2"><i class="fa-solid fa-user-tie"></i></span>
                                    <h6 class="fw-bold mb-0 text-dark">Profil Karyawan</h6>
                                </div>
                                <span class="badge rounded-pill px-2.5 py-1 fs-8" id="ukStatus">-</span>
                            </div>
                            <div class="row g-3 fs-7">
                                <div class="col-6 col-md-4">
                                    <div class="text-muted fs-8">NIK</div>
                                    <div class="fw-bold font-monospace text-dark" id="ukNik">-</div>
                                </div>
                                <div class="col-6 col-md-8">
                                    <div class="text-muted fs-8">Nama Lengkap</div>
                                    <div class="fw-semibold text-dark" id="ukNama">-</div>
                                </div>
                                <div class="col-6 col-md-4">
                                    <div class="text-muted fs-8">Departemen</div>
                                    <div class="fw-semibold text-dark" id="ukDepartemen">-</div>
                                </div>
                                <div class="col-6 col-md-4">
                                    <div class="text-muted fs-8">Jabatan</div>
                                    <div class="fw-semibold text-dark" id="ukJabatan">-</div>
                                </div>
                                <div class="col-6 col-md-4">
                                    <div class="text-muted fs-8">No. HP / WhatsApp</div>
                                    <div class="fw-semibold text-dark" id="ukNoHp">-</div>
                                </div>
                                <div class="col-6 col-md-4">
                                    <div class="text-muted fs-8">Status Kerja</div>
                                    <div class="fw-semibold text-dark" id="ukStatusKerja">-</div>
                                </div>
                                <div class="col-6 col-md-4">
                                    <div class="text-muted fs-8">Jenis Kelamin</div>
                                    <div class="fw-semibold text-dark" id="ukJenisKelamin">-</div>
                                </div>
                                <div class="col-6 col-md-4">
                                    <div class="text-muted fs-8">Tanggal Masuk</div>
                                    <div class="fw-semibold text-dark" id="ukTanggalMasuk">-</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3: Penempatan Cabang Utama & Multi-Cabang -->
                    <div class="card border rounded-4 shadow-sm mb-0">
                        <div class="card-body p-3 p-md-4">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-2 border-bottom">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-primary-subtle text-primary rounded-circle p-2"><i class="fa-solid fa-building-user"></i></span>
                                    <h6 class="fw-bold mb-0 text-dark">Kantor Cabang &amp; Akses Multi-Cabang</h6>
                                </div>
                                <span class="badge bg-light text-dark border fs-8" id="ukCabangCountBadge">0 cabang</span>
                            </div>

                            <!-- Highlight Cabang Utama -->
                            <div class="p-3 rounded-3 border border-primary-subtle bg-primary-subtle bg-opacity-25 mb-3">
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-1">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge bg-primary text-white fs-8">Cabang Utama</span>
                                        <span class="fw-bold text-dark fs-7" id="ukCabang">-</span>
                                    </div>
                                    <span class="badge bg-white text-dark border font-monospace fs-8" id="ukKodeCabang">-</span>
                                </div>
                                <div class="text-muted fs-8 mb-1" id="ukAlamatCabang">-</div>
                                <div class="text-muted fs-8" id="ukGeoCabang"></div>
                            </div>

                            <div class="text-muted fs-8 fw-semibold mb-2">Daftar Akses Multi-Cabang (<code>karyawan_cabang</code>)</div>
                            <div class="row g-2" id="ukAksesCabang"></div>
                        </div>
                    </div>
                </div>

                <!-- Empty State jika belum terhubung ke Karyawan -->
                <div id="ukEmptyKaryawan" class="card border rounded-4 shadow-sm d-none">
                    <div class="card-body p-4 text-center text-muted">
                        <i class="fa-solid fa-link-slash fs-3 mb-2 text-secondary"></i>
                        <div class="fw-semibold text-dark mb-1">Tidak Ada Relasi Karyawan</div>
                        <p class="fs-8 mb-3">Akun user ini belum terhubung ke data karyawan pada pivot <code>users_karyawan</code>.</p>
                        @can('master.karyawan.view')
                            <a href="{{ route('master.karyawan') }}" class="btn btn-outline-primary btn-sm rounded-3 px-3">
                                <i class="fa-solid fa-id-card-clip me-1"></i> Kelola di Master Karyawan
                            </a>
                        @endcan
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top bg-white px-4 py-2">
                <button type="button" class="btn btn-light border btn-sm rounded-3 px-3" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function () {
    function loadUsersAsync(pageUrl) {
        const url = pageUrl || "{{ route('master.users.async') }}";
        const params = pageUrl ? {} : {
            search: $('#filterSearch').val() || '',
            role: $('#filterRole').val() || '',
            per_page: $('#filterPerPage').val() || 10
        };

        AppApi.loadHtml(url, params, '#asyncTableContainer', {
            errorMessage: 'Gagal memuat data user.'
        });
    }

    function filterRoleItems(containerSelector, keyword) {
        const q = keyword.toLowerCase();
        $(containerSelector + ' .role-checkbox-item').each(function () {
            $(this).toggle($(this).text().toLowerCase().includes(q));
        });
    }

    $('#filterForm').on('submit', function (e) {
        e.preventDefault();
        $(document).on('click', '.btn-view-user-karyawan', function () {
        const user = $(this).data('user') || {};
        const kar = $(this).data('karyawan');

        $('#ukUserAvatar').text(user.initials || 'U');
        $('#ukUserName').text(user.name || '-');
        $('#ukUserUsername').text(user.username && user.username !== '-' ? `@${user.username}` : '-');
        $('#ukUserIdBadge').text(`ID #${user.id || '-'}`);
        $('#ukUserEmail').text(user.email || '-');
        $('#ukUserCreatedAt').text(user.created_at || '-');

        const $roles = $('#ukUserRoles').empty();
        if (Array.isArray(user.roles) && user.roles.length > 0) {
            user.roles.forEach((roleName) => {
                $roles.append($('<span class="badge bg-primary-subtle text-primary border border-primary-subtle"></span>').text(roleName));
            });
        } else {
            $roles.append('<span class="badge bg-light text-muted border">No Role</span>');
        }

        if (kar && kar.nik) {
            $('#ukRelationStatusBadge')
                .removeClass('bg-secondary-subtle text-secondary border-secondary-subtle')
                .addClass('bg-success-subtle text-success border border-success-subtle')
                .html('<i class="fa-solid fa-link me-1"></i> Terhubung ke Karyawan');

            $('#ukNik').text(kar.nik);
            $('#ukNama').text(kar.nama || '-');
            $('#ukDepartemen').text(kar.departemen || '-');
            $('#ukJabatan').text(kar.jabatan || '-');
            $('#ukNoHp').text(kar.no_hp || '-');
            $('#ukStatusKerja').text(kar.status_kerja || '-');
            $('#ukJenisKelamin').text(kar.jenis_kelamin || '-');
            $('#ukTanggalMasuk').text(kar.tanggal_masuk || '-');

            const isAktif = kar.status === 'Aktif';
            $('#ukStatus')
                .removeClass('bg-success-subtle text-success bg-danger-subtle text-danger')
                .addClass(isAktif ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger')
                .text(kar.status || '-');

            $('#ukCabang').text(kar.cabang || '-');
            $('#ukKodeCabang').text(kar.kode_cabang || '-');
            $('#ukAlamatCabang').text(kar.alamat_cabang || '-');
            if (kar.lat && kar.long) {
                $('#ukGeoCabang').html(`<i class="fa-solid fa-location-dot text-primary me-1"></i>Koordinat: <code>${kar.lat}, ${kar.long}</code> · Radius <strong>${kar.radius_cabang || 100}m</strong>`);
            } else {
                $('#ukGeoCabang').html('<i class="fa-solid fa-triangle-exclamation text-warning me-1"></i>Koordinat lokasi belum diatur');
            }

            const $akses = $('#ukAksesCabang').empty();
            const branches = Array.isArray(kar.akses_cabang_detail) ? kar.akses_cabang_detail : [];
            $('#ukCabangCountBadge').text(`${branches.length} cabang`);

            if (branches.length > 0) {
                branches.forEach((b) => {
                    const $col = $('<div class="col-12 col-md-6"></div>');
                    const $card = $(`<div class="p-2.5 rounded-3 border h-100 ${b.is_primary ? 'border-primary bg-white' : 'bg-light'}"></div>`);
                    const $top = $('<div class="d-flex align-items-center justify-content-between gap-2 mb-1"></div>');
                    const $title = $('<span class="fw-semibold fs-7 text-dark"></span>').text(b.nama_cabang || b.kode_cabang);
                    const $badges = $('<span class="d-flex align-items-center gap-1"></span>');
                    if (b.is_primary) {
                        $badges.append('<span class="badge bg-primary text-white" style="font-size: 10px;">Utama</span>');
                    }
                    $badges.append($('<span class="badge bg-white text-dark border font-monospace fs-8"></span>').text(b.kode_cabang));
                    $top.append($title, $badges);

                    const $alamat = $('<div class="text-muted fs-8"></div>').text(b.alamat_cabang || '-');
                    const $geo = $('<div class="text-muted fs-8 mt-1"></div>');
                    if (b.lat && b.long) {
                        $geo.html(`<i class="fa-solid fa-location-dot text-info me-1"></i><code>${Number(b.lat).toFixed(5)}, ${Number(b.long).toFixed(5)}</code> · ${b.radius_cabang || 100}m`);
                    } else {
                        $geo.html('<i class="fa-solid fa-circle-info text-secondary me-1"></i>Tanpa koordinat');
                    }

                    $card.append($top, $alamat, $geo);
                    $col.append($card);
                    $akses.append($col);
                });
            } else {
                $akses.append('<div class="col-12 text-muted fs-8">Tidak ada data akses cabang.</div>');
            }

            $('#ukHasKaryawan').removeClass('d-none');
            $('#ukEmptyKaryawan').addClass('d-none');
        } else {
            $('#ukRelationStatusBadge')
                .removeClass('bg-success-subtle text-success border-success-subtle')
                .addClass('bg-secondary-subtle text-secondary border border-secondary-subtle')
                .html('<i class="fa-solid fa-link-slash me-1"></i> Belum Terhubung');

            $('#ukHasKaryawan').addClass('d-none');
            $('#ukEmptyKaryawan').removeClass('d-none');
        }

        bootstrap.Modal.getOrCreateInstance(document.getElementById('userKaryawanModal')).show();
    });

    loadUsersAsync();
    });

    $('#btnResetFilter').on('click', function () {
        $('#filterSearch').val('');
        $('#filterRole').val('');
        $('#filterPerPage').val('10');
        $(document).on('click', '.btn-view-user-karyawan', function () {
        const user = $(this).data('user') || {};
        const kar = $(this).data('karyawan');

        $('#ukUserAvatar').text(user.initials || 'U');
        $('#ukUserName').text(user.name || '-');
        $('#ukUserUsername').text(user.username && user.username !== '-' ? `@${user.username}` : '-');
        $('#ukUserIdBadge').text(`ID #${user.id || '-'}`);
        $('#ukUserEmail').text(user.email || '-');
        $('#ukUserCreatedAt').text(user.created_at || '-');

        const $roles = $('#ukUserRoles').empty();
        if (Array.isArray(user.roles) && user.roles.length > 0) {
            user.roles.forEach((roleName) => {
                $roles.append($('<span class="badge bg-primary-subtle text-primary border border-primary-subtle"></span>').text(roleName));
            });
        } else {
            $roles.append('<span class="badge bg-light text-muted border">No Role</span>');
        }

        if (kar && kar.nik) {
            $('#ukRelationStatusBadge')
                .removeClass('bg-secondary-subtle text-secondary border-secondary-subtle')
                .addClass('bg-success-subtle text-success border border-success-subtle')
                .html('<i class="fa-solid fa-link me-1"></i> Terhubung ke Karyawan');

            $('#ukNik').text(kar.nik);
            $('#ukNama').text(kar.nama || '-');
            $('#ukDepartemen').text(kar.departemen || '-');
            $('#ukJabatan').text(kar.jabatan || '-');
            $('#ukNoHp').text(kar.no_hp || '-');
            $('#ukStatusKerja').text(kar.status_kerja || '-');
            $('#ukJenisKelamin').text(kar.jenis_kelamin || '-');
            $('#ukTanggalMasuk').text(kar.tanggal_masuk || '-');

            const isAktif = kar.status === 'Aktif';
            $('#ukStatus')
                .removeClass('bg-success-subtle text-success bg-danger-subtle text-danger')
                .addClass(isAktif ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger')
                .text(kar.status || '-');

            $('#ukCabang').text(kar.cabang || '-');
            $('#ukKodeCabang').text(kar.kode_cabang || '-');
            $('#ukAlamatCabang').text(kar.alamat_cabang || '-');
            if (kar.lat && kar.long) {
                $('#ukGeoCabang').html(`<i class="fa-solid fa-location-dot text-primary me-1"></i>Koordinat: <code>${kar.lat}, ${kar.long}</code> · Radius <strong>${kar.radius_cabang || 100}m</strong>`);
            } else {
                $('#ukGeoCabang').html('<i class="fa-solid fa-triangle-exclamation text-warning me-1"></i>Koordinat lokasi belum diatur');
            }

            const $akses = $('#ukAksesCabang').empty();
            const branches = Array.isArray(kar.akses_cabang_detail) ? kar.akses_cabang_detail : [];
            $('#ukCabangCountBadge').text(`${branches.length} cabang`);

            if (branches.length > 0) {
                branches.forEach((b) => {
                    const $col = $('<div class="col-12 col-md-6"></div>');
                    const $card = $(`<div class="p-2.5 rounded-3 border h-100 ${b.is_primary ? 'border-primary bg-white' : 'bg-light'}"></div>`);
                    const $top = $('<div class="d-flex align-items-center justify-content-between gap-2 mb-1"></div>');
                    const $title = $('<span class="fw-semibold fs-7 text-dark"></span>').text(b.nama_cabang || b.kode_cabang);
                    const $badges = $('<span class="d-flex align-items-center gap-1"></span>');
                    if (b.is_primary) {
                        $badges.append('<span class="badge bg-primary text-white" style="font-size: 10px;">Utama</span>');
                    }
                    $badges.append($('<span class="badge bg-white text-dark border font-monospace fs-8"></span>').text(b.kode_cabang));
                    $top.append($title, $badges);

                    const $alamat = $('<div class="text-muted fs-8"></div>').text(b.alamat_cabang || '-');
                    const $geo = $('<div class="text-muted fs-8 mt-1"></div>');
                    if (b.lat && b.long) {
                        $geo.html(`<i class="fa-solid fa-location-dot text-info me-1"></i><code>${Number(b.lat).toFixed(5)}, ${Number(b.long).toFixed(5)}</code> · ${b.radius_cabang || 100}m`);
                    } else {
                        $geo.html('<i class="fa-solid fa-circle-info text-secondary me-1"></i>Tanpa koordinat');
                    }

                    $card.append($top, $alamat, $geo);
                    $col.append($card);
                    $akses.append($col);
                });
            } else {
                $akses.append('<div class="col-12 text-muted fs-8">Tidak ada data akses cabang.</div>');
            }

            $('#ukHasKaryawan').removeClass('d-none');
            $('#ukEmptyKaryawan').addClass('d-none');
        } else {
            $('#ukRelationStatusBadge')
                .removeClass('bg-success-subtle text-success border-success-subtle')
                .addClass('bg-secondary-subtle text-secondary border border-secondary-subtle')
                .html('<i class="fa-solid fa-link-slash me-1"></i> Belum Terhubung');

            $('#ukHasKaryawan').addClass('d-none');
            $('#ukEmptyKaryawan').removeClass('d-none');
        }

        bootstrap.Modal.getOrCreateInstance(document.getElementById('userKaryawanModal')).show();
    });

    loadUsersAsync();
    });

    $(document).on('click', '#asyncTableContainer .pagination a', function (e) {
        e.preventDefault();
        const href = $(this).attr('href');
        if (href) loadUsersAsync(href);
    });

    $(document).on('click', '.btn-edit-user', function () {
        $('#editUserForm').attr('action', "{{ url('master/api-data/users') }}/" + $(this).data('id'));
        $('#editUserName').val($(this).data('name'));
        $('#editUserUsername').val($(this).data('username'));
        $('#editUserEmail').val($(this).data('email'));

        const roles = $(this).data('roles') || [];
        const activeRole = roles.length ? roles[0] : '';
        $('.edit-user-role').each(function () {
            $(this).prop('checked', $(this).val() === activeRole);
        });

        $('#searchEditUserRole').val('');
        filterRoleItems('#editUserRolesList', '');
    });

    $('#searchAddUserRole').on('input', function () {
        filterRoleItems('#addUserRolesList', $(this).val());
    });

    $('#searchEditUserRole').on('input', function () {
        filterRoleItems('#editUserRolesList', $(this).val());
    });

    AppApi.bindCrud({
        addForm: '#addUserModal form',
        editForm: '#editUserForm',
        onReload: function () { loadUsersAsync(); }
    });

    $(document).on('click', '.btn-view-user-karyawan', function () {
        const user = $(this).data('user') || {};
        const kar = $(this).data('karyawan');

        $('#ukUserAvatar').text(user.initials || 'U');
        $('#ukUserName').text(user.name || '-');
        $('#ukUserUsername').text(user.username && user.username !== '-' ? `@${user.username}` : '-');
        $('#ukUserIdBadge').text(`ID #${user.id || '-'}`);
        $('#ukUserEmail').text(user.email || '-');
        $('#ukUserCreatedAt').text(user.created_at || '-');

        const $roles = $('#ukUserRoles').empty();
        if (Array.isArray(user.roles) && user.roles.length > 0) {
            user.roles.forEach((roleName) => {
                $roles.append($('<span class="badge bg-primary-subtle text-primary border border-primary-subtle"></span>').text(roleName));
            });
        } else {
            $roles.append('<span class="badge bg-light text-muted border">No Role</span>');
        }

        if (kar && kar.nik) {
            $('#ukRelationStatusBadge')
                .removeClass('bg-secondary-subtle text-secondary border-secondary-subtle')
                .addClass('bg-success-subtle text-success border border-success-subtle')
                .html('<i class="fa-solid fa-link me-1"></i> Terhubung ke Karyawan');

            $('#ukNik').text(kar.nik);
            $('#ukNama').text(kar.nama || '-');
            $('#ukDepartemen').text(kar.departemen || '-');
            $('#ukJabatan').text(kar.jabatan || '-');
            $('#ukNoHp').text(kar.no_hp || '-');
            $('#ukStatusKerja').text(kar.status_kerja || '-');
            $('#ukJenisKelamin').text(kar.jenis_kelamin || '-');
            $('#ukTanggalMasuk').text(kar.tanggal_masuk || '-');

            const isAktif = kar.status === 'Aktif';
            $('#ukStatus')
                .removeClass('bg-success-subtle text-success bg-danger-subtle text-danger')
                .addClass(isAktif ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger')
                .text(kar.status || '-');

            $('#ukCabang').text(kar.cabang || '-');
            $('#ukKodeCabang').text(kar.kode_cabang || '-');
            $('#ukAlamatCabang').text(kar.alamat_cabang || '-');
            if (kar.lat && kar.long) {
                $('#ukGeoCabang').html(`<i class="fa-solid fa-location-dot text-primary me-1"></i>Koordinat: <code>${kar.lat}, ${kar.long}</code> · Radius <strong>${kar.radius_cabang || 100}m</strong>`);
            } else {
                $('#ukGeoCabang').html('<i class="fa-solid fa-triangle-exclamation text-warning me-1"></i>Koordinat lokasi belum diatur');
            }

            const $akses = $('#ukAksesCabang').empty();
            const branches = Array.isArray(kar.akses_cabang_detail) ? kar.akses_cabang_detail : [];
            $('#ukCabangCountBadge').text(`${branches.length} cabang`);

            if (branches.length > 0) {
                branches.forEach((b) => {
                    const $col = $('<div class="col-12 col-md-6"></div>');
                    const $card = $(`<div class="p-2.5 rounded-3 border h-100 ${b.is_primary ? 'border-primary bg-white' : 'bg-light'}"></div>`);
                    const $top = $('<div class="d-flex align-items-center justify-content-between gap-2 mb-1"></div>');
                    const $title = $('<span class="fw-semibold fs-7 text-dark"></span>').text(b.nama_cabang || b.kode_cabang);
                    const $badges = $('<span class="d-flex align-items-center gap-1"></span>');
                    if (b.is_primary) {
                        $badges.append('<span class="badge bg-primary text-white" style="font-size: 10px;">Utama</span>');
                    }
                    $badges.append($('<span class="badge bg-white text-dark border font-monospace fs-8"></span>').text(b.kode_cabang));
                    $top.append($title, $badges);

                    const $alamat = $('<div class="text-muted fs-8"></div>').text(b.alamat_cabang || '-');
                    const $geo = $('<div class="text-muted fs-8 mt-1"></div>');
                    if (b.lat && b.long) {
                        $geo.html(`<i class="fa-solid fa-location-dot text-info me-1"></i><code>${Number(b.lat).toFixed(5)}, ${Number(b.long).toFixed(5)}</code> · ${b.radius_cabang || 100}m`);
                    } else {
                        $geo.html('<i class="fa-solid fa-circle-info text-secondary me-1"></i>Tanpa koordinat');
                    }

                    $card.append($top, $alamat, $geo);
                    $col.append($card);
                    $akses.append($col);
                });
            } else {
                $akses.append('<div class="col-12 text-muted fs-8">Tidak ada data akses cabang.</div>');
            }

            $('#ukHasKaryawan').removeClass('d-none');
            $('#ukEmptyKaryawan').addClass('d-none');
        } else {
            $('#ukRelationStatusBadge')
                .removeClass('bg-success-subtle text-success border-success-subtle')
                .addClass('bg-secondary-subtle text-secondary border border-secondary-subtle')
                .html('<i class="fa-solid fa-link-slash me-1"></i> Belum Terhubung');

            $('#ukHasKaryawan').addClass('d-none');
            $('#ukEmptyKaryawan').removeClass('d-none');
        }

        bootstrap.Modal.getOrCreateInstance(document.getElementById('userKaryawanModal')).show();
    });

    loadUsersAsync();
});
</script>
@endpush
@endsection
