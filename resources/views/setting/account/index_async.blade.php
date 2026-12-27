@php
    $displayName = $user->name ?? 'User';
    $avatarPath = $profile->avatar_path ?? null;
    $avatarUrl = $avatarPath
        ? asset('storage/' . $avatarPath)
        : 'https://ui-avatars.com/api/?name=' . urlencode($displayName) . '&background=0d6efd&color=ffffff&size=150&bold=true';
    $skills = is_array($profile->skills ?? null) ? $profile->skills : [];
    $language = $profile->language ?? 'id';
    $timezone = $profile->timezone ?? 'wib';
    $dateFormat = $profile->date_format ?? 'dd-mm-yyyy';
    $themeMode = $profile->theme_mode ?? 'light';
@endphp

<div class="row g-4">
    <!-- Left Column: Primary Profile, HR Employment Info & Skills -->
    <div class="col-12 col-xl-8">
        <!-- 1. Profile Details & Avatar Card -->
        <div class="card shadow-sm border rounded-4 bg-white p-4 mb-4">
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
                        <label class="form-label fs-7 fw-bold">Username</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light fs-7">@</span>
                            <input type="text" class="form-control fs-7 rounded-end-3" id="inputUsername" value="{{ $user->username }}">
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label fs-7 fw-bold">Alamat Email <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light fs-7"><i class="fa-regular fa-envelope text-muted"></i></span>
                            <input type="email" class="form-control fs-7" id="inputEmail" value="{{ $user->email }}" required>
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
                              placeholder="Ceritakan keahlian, peran, atau deskripsi singkat mengenai Anda...">{{ $profile->bio ?? '' }}</textarea>
                    <span class="fs-8 text-muted">Maksimal 250 karakter. Disimpan di <code>settings_user_profiles</code>.</span>
                </div>
            </form>
        </div>

        <!-- 2. Employment Data Card (Pivot users_karyawan -> karyawan -> cabang, departemen, jabatan) -->
        <div class="card shadow-sm border rounded-4 bg-white p-4 mb-4">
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

        <!-- 3. Skills & Expertise -->
        <div class="card shadow-sm border rounded-4 bg-white p-4 mb-4">
            <h2 class="h6 fw-bold mb-1 text-dark">Keahlian &amp; Spesialisasi Teknis</h2>
            <p class="text-muted fs-7 mb-3">Tag keahlian yang membantu rekan tim mengenali spesialisasi Anda.</p>

            <div class="mb-0">
                <label class="form-label fs-7 fw-bold">Keahlian Utama (Skills &amp; Tags)</label>
                <div class="d-flex flex-wrap gap-2 mb-2" id="skillTagsContainer">
                    @foreach ($skills as $skill)
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1.5 fs-8 rounded-pill d-inline-flex align-items-center gap-1 skill-tag-badge" data-skill="{{ $skill }}">
                            {{ $skill }} <i class="fa-solid fa-xmark cursor-pointer fs-9 btn-remove-skill"></i>
                        </span>
                    @endforeach
                </div>
                <div class="input-group input-group-sm">
                    <input type="text" class="form-control fs-7 rounded-start-3" id="inputNewSkill" placeholder="Ketik keahlian baru lalu tekan Enter / Tambah...">
                    <button class="btn btn-outline-primary fs-8 rounded-end-3 px-3" type="button" id="btnAddSkill"><i class="fa-solid fa-plus me-1"></i> Tambah Tag</button>
                </div>
            </div>
        </div>

        <!-- 4. Account Security Banner Card -->
        @can('setting.account-security.view')
            <div class="card shadow-sm border rounded-4 p-4 bg-gradient text-white mb-4" style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);">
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

    <!-- Right Column: Preferences -->
    <div class="col-12 col-xl-4">
        <div class="card shadow-sm border rounded-4 bg-white p-4 mb-4">
            <h3 class="h6 fw-bold mb-3 text-dark"><i class="fa-solid fa-sliders text-primary me-2"></i>Preferensi Akun</h3>

            <div class="mb-3">
                <label class="form-label fs-7 fw-bold">Bahasa Antarmuka (Language)</label>
                <select class="form-select fs-7 rounded-3" id="selectLanguage">
                    <option value="id" {{ $language === 'id' ? 'selected' : '' }}>Bahasa Indonesia (ID)</option>
                    <option value="en" {{ $language === 'en' ? 'selected' : '' }}>English (US)</option>
                    <option value="ja" {{ $language === 'ja' ? 'selected' : '' }}>日本語 (Japanese)</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fs-7 fw-bold">Zona Waktu (Timezone)</label>
                <select class="form-select fs-7 rounded-3" id="selectTimezone">
                    <option value="wib" {{ $timezone === 'wib' ? 'selected' : '' }}>(GMT+07:00) Asia/Jakarta (WIB)</option>
                    <option value="wita" {{ $timezone === 'wita' ? 'selected' : '' }}>(GMT+08:00) Asia/Makassar (WITA)</option>
                    <option value="wit" {{ $timezone === 'wit' ? 'selected' : '' }}>(GMT+09:00) Asia/Jayapura (WIT)</option>
                    <option value="utc" {{ $timezone === 'utc' ? 'selected' : '' }}>(GMT+00:00) UTC Universal Time</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fs-7 fw-bold">Format Tanggal</label>
                <select class="form-select fs-7 rounded-3" id="selectDateFormat">
                    <option value="dd-mm-yyyy" {{ $dateFormat === 'dd-mm-yyyy' ? 'selected' : '' }}>DD/MM/YYYY</option>
                    <option value="yyyy-mm-dd" {{ $dateFormat === 'yyyy-mm-dd' ? 'selected' : '' }}>YYYY-MM-DD</option>
                    <option value="mm-dd-yyyy" {{ $dateFormat === 'mm-dd-yyyy' ? 'selected' : '' }}>MM/DD/YYYY</option>
                </select>
            </div>

            <div class="mb-0">
                <label class="form-label fs-7 fw-bold">Tema Tampilan (Theme)</label>
                <div class="btn-group w-100 btn-group-sm" id="themeSelector">
                    <button type="button" class="btn btn-outline-secondary fs-8 py-1.5 {{ $themeMode === 'light' ? 'active' : '' }}" data-theme="light"><i class="fa-solid fa-sun me-1"></i> Light</button>
                    <button type="button" class="btn btn-outline-secondary fs-8 py-1.5 {{ $themeMode === 'dark' ? 'active' : '' }}" data-theme="dark"><i class="fa-solid fa-moon me-1"></i> Dark</button>
                    <button type="button" class="btn btn-outline-secondary fs-8 py-1.5 {{ $themeMode === 'auto' ? 'active' : '' }}" data-theme="auto"><i class="fa-solid fa-circle-half-stroke me-1"></i> Auto</button>
                </div>
                <input type="hidden" id="inputThemeMode" value="{{ $themeMode }}">
            </div>
        </div>
    </div>
</div>
