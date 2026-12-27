@php
    $displayName = $user->name ?? 'User';
    $avatarPath = $profile->avatar_path ?? null;
    $avatarUrl = \App\Models\Setting\SettingsUserProfile::resolveAvatarUrl($avatarPath, $displayName);
@endphp

<div class="row g-4">
    <!-- Left Column: Primary Profile -->
    <div class="col-12 col-xl-7">
        <!-- 1. Profile Details & Avatar Card -->
        <div class="card shadow-sm border rounded-4 bg-white p-4 h-100">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <div>
                    <h2 class="h6 fw-bold mb-1 text-dark">Profile Details</h2>
                    <p class="text-muted fs-7 mb-0">Informasi profil publik Anda dari akun <code>users</code> dan <code>settings_user_profiles</code>.</p>
                </div>
                <span class="badge bg-dark-subtle text-dark px-2.5 py-1.5 fs-8">
                    <i class="fa-solid fa-user-shield me-1"></i> {{ $role_names ?? 'User' }}
                </span>
            </div>

            <!-- Avatar Upload Section -->
            <div class="d-flex flex-wrap align-items-center gap-4 mb-4 pb-4 border-bottom">
                <div class="position-relative">
                    <img src="{{ $avatarUrl }}" alt="{{ $displayName }}"
                         class="rounded-circle border border-3 border-white shadow-sm"
                         style="width: 88px; height: 88px; object-fit: cover;" id="userAvatarPreview">
                    <label for="avatarFileInput" class="btn btn-primary btn-sm position-absolute bottom-0 end-0 rounded-circle border shadow-sm p-1.5" style="cursor: pointer;" title="Ganti Foto">
                        <i class="fa-solid fa-camera fs-8 text-white"></i>
                    </label>
                    <input type="file" id="avatarFileInput" class="d-none" accept="image/png,image/jpeg,image/webp,image/gif">
                </div>
                <div class="flex-grow-1">
                    <h3 class="h6 fw-bold mb-1">Foto Profil Akun</h3>
                    <p class="text-muted fs-8 mb-2">Format yang didukung: JPG, PNG, WEBP atau GIF. Maksimal ukuran 3MB.</p>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-primary btn-sm rounded-3 fs-8" id="btnTriggerAvatarUpload">
                            <i class="fa-solid fa-cloud-arrow-up me-1"></i> Upload Foto Baru
                        </button>
                        <button type="button" class="btn btn-outline-danger btn-sm rounded-3 fs-8 {{ $avatarPath ? '' : 'd-none' }}" id="btnRemoveAvatar">
                            <i class="fa-regular fa-trash-can me-1"></i> Hapus
                        </button>
                    </div>
                </div>
            </div>

            <!-- Basic Fields Form -->
            <form id="accountProfileForm">
                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label fs-7 fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control fs-7 rounded-3" id="inputFullName" value="{{ $user->name }}" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label fs-7 fw-bold">Username <span class="badge bg-light text-muted border fw-normal ms-1" style="font-size: 10px;">Read-only</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light fs-7">@</span>
                            <input type="text" class="form-control fs-7 rounded-end-3 bg-light text-muted" id="inputUsername" value="{{ $user->username }}" readonly disabled>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label fs-7 fw-bold">Alamat Email <span class="badge bg-light text-muted border fw-normal ms-1" style="font-size: 10px;">Read-only</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light fs-7"><i class="fa-regular fa-envelope text-muted"></i></span>
                            <input type="email" class="form-control fs-7 bg-light text-muted" id="inputEmail" value="{{ $user->email }}" readonly disabled>
                            @if ($user->email_verified_at)
                                <span class="input-group-text bg-success-subtle text-success fs-8 fw-semibold border-start-0 rounded-end-3">Verified</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label fs-7 fw-bold">Nomor Telepon / WhatsApp</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light fs-7"><i class="fa-solid fa-phone text-muted"></i></span>
                            <input type="text" class="form-control fs-7 rounded-end-3" id="inputPhone"
                                   value="{{ $karyawan->no_hp ?? '' }}"
                                   placeholder="{{ $karyawan ? 'Nomor HP karyawan' : 'Belum terhubung ke data karyawan' }}"
                                   {{ $karyawan ? '' : 'disabled' }}>
                        </div>
                    </div>
                </div>

                @if ($karyawan)
                    <div class="row g-3 mb-3">
                        <div class="col-12">
                            <label class="form-label fs-7 fw-bold">Alamat Domisili (Karyawan)</label>
                            <input type="text" class="form-control fs-7 rounded-3" id="inputAlamat" value="{{ $karyawan->alamat ?? '' }}">
                        </div>
                    </div>
                @endif

                <div class="mb-0">
                    <label class="form-label fs-7 fw-bold">Biografi Singkat</label>
                    <textarea class="form-control fs-7 rounded-3" rows="3" id="inputBio" maxlength="250"
                              placeholder="Ceritakan peran atau deskripsi singkat mengenai Anda...">{{ $profile->bio ?? '' }}</textarea>
                    <span class="fs-8 text-muted">Maksimal 250 karakter. Disimpan di <code>settings_user_profiles</code>.</span>
                </div>
            </form>
        </div>
    </div>

    <!-- Right Column: Employment Data & Account Security -->
    <div class="col-12 col-xl-5 d-flex flex-column gap-4">
        <!-- 2. Employment Data Card (Pivot users_karyawan -> karyawan -> cabang, departemen, jabatan) -->
        <div class="card shadow-sm border rounded-4 bg-white p-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <div>
                    <h2 class="h6 fw-bold mb-1 text-dark">Data Kepegawaian (<code>users_karyawan</code>)</h2>
                    <p class="text-muted fs-7 mb-0">Informasi organisasi dari Master HR (Cabang, Departemen, Jabatan) yang tertaut ke akun Anda.</p>
                </div>
                @if ($karyawan)
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 fs-8">
                        <i class="fa-solid fa-link me-1"></i> NIK: {{ $karyawan->nik }}
                    </span>
                @else
                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2.5 py-1 fs-8">
                        <i class="fa-solid fa-link-slash me-1"></i> Belum Ditautkan
                    </span>
                @endif
            </div>

            @if ($karyawan)
                <div class="row g-3">
                    <div class="col-12 col-md-4">
                        <label class="form-label fs-8 text-muted fw-semibold mb-1">Cabang</label>
                        <input type="text" class="form-control fs-7 bg-light" value="{{ $karyawan->cabang?->nama_cabang ?? $karyawan->kode_cabang }}" readonly>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label fs-8 text-muted fw-semibold mb-1">Departemen</label>
                        <input type="text" class="form-control fs-7 bg-light" value="{{ $karyawan->departemen?->nama_dept ?? $karyawan->kode_dept }}" readonly>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label fs-8 text-muted fw-semibold mb-1">Jabatan</label>
                        <input type="text" class="form-control fs-7 bg-light" value="{{ $karyawan->jabatan?->nama_jabatan ?? $karyawan->kode_jabatan }}" readonly>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label fs-8 text-muted fw-semibold mb-1">Nama Resmi Karyawan</label>
                        <input type="text" class="form-control fs-7 bg-light" value="{{ $karyawan->nama_karyawan }}" readonly>
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label fs-8 text-muted fw-semibold mb-1">Tanggal Masuk</label>
                        <input type="text" class="form-control fs-7 bg-light" value="{{ optional($karyawan->tanggal_masuk)->format('d/m/Y') ?? '-' }}" readonly>
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label fs-8 text-muted fw-semibold mb-1">Status</label>
                        <input type="text" class="form-control fs-7 bg-light" value="{{ $karyawan->status_aktif_karyawan === '1' ? 'Aktif' : 'Non-Aktif' }}" readonly>
                    </div>
                </div>
            @else
                <div class="alert alert-light border rounded-3 mb-0 fs-7 text-muted">
                    Akun Anda belum terhubung dengan data <code>karyawan</code>. Hubungi administrator untuk menautkan akun di menu <strong>Master → Karyawan</strong>.
                </div>
            @endif
        </div>

        <!-- 3. Account Security Banner Card -->
        @can('setting.account-security.view')
            <div class="card shadow-sm border rounded-4 p-4 bg-gradient text-white" style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle bg-danger bg-opacity-25 text-danger p-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                            <i class="fa-solid fa-user-shield fs-4"></i>
                        </div>
                        <div>
                            <h3 class="h6 fw-bold mb-1 text-white">Password &amp; Keamanan Akun</h3>
                            <span class="text-white-50 fs-8">Kelola kata sandi, Autentikasi 2FA, dan sesi login perangkat.</span>
                        </div>
                    </div>
                    <a href="{{ route('setting.account-security') }}" class="btn btn-primary btn-sm px-3 py-2 rounded-3 fw-semibold shadow-sm d-flex align-items-center gap-1.5">
                        <span>Buka Account Security</span> <i class="fa-solid fa-arrow-right fs-8"></i>
                    </a>
                </div>
            </div>
        @endcan
    </div>
</div>
