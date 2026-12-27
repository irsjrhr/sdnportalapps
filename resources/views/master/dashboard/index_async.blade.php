@if (!empty($dbError))
    <div class="alert alert-warning rounded-3 fs-7 mb-4">
        <i class="fa-solid fa-triangle-exclamation me-1"></i> {{ $dbError }}
    </div>
@endif

{{-- Section Scope Tabs --}}
<div class="mb-4">
    <ul class="nav nav-pills nav-fill gap-1.5" id="masterDashboardScopeTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-semibold fs-7 py-2 px-3" id="tabBtnScopeRbac" data-bs-toggle="pill"
                data-bs-target="#tabScopeRbac" type="button" role="tab" aria-selected="true">
                <i class="fa-solid fa-shield-halved text-primary me-1.5"></i> RBAC &amp; App Access
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold fs-7 py-2 px-3" id="tabBtnScopeHr" data-bs-toggle="pill"
                data-bs-target="#tabScopeHr" type="button" role="tab" aria-selected="false">
                <i class="fa-solid fa-id-card-clip text-info me-1.5"></i> Master HR &amp; Organisasi
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold fs-7 py-2 px-3" id="tabBtnScopeWorkspace" data-bs-toggle="pill"
                data-bs-target="#tabScopeWorkspace" type="button" role="tab" aria-selected="false">
                <i class="fa-solid fa-diagram-project text-purple me-1.5" style="color: #7c3aed;"></i> Workspace &amp; Project RBAC
            </button>
        </li>
    </ul>
</div>

<div class="tab-content" id="masterDashboardScopeContent">
    {{-- ===================================================================== --}}
    {{-- TAB 1: RBAC & APP ACCESS                                              --}}
    {{-- ===================================================================== --}}
    <div class="tab-pane fade show active" id="tabScopeRbac" role="tabpanel">
        {{-- Row 1: KPI Ringkasan RBAC (5 Kartu) --}}
        <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-5 g-3 mb-4">
            <div class="col">
                <div class="card shadow-sm border rounded-4 p-3 bg-white h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div>
                            <span class="fs-8 text-uppercase fw-bold text-muted d-block mb-1">Total Apps</span>
                            <h3 class="h4 fw-extrabold text-primary mb-0">{{ $kpis['totalApps'] ?? 0 }}</h3>
                        </div>
                        <div class="stat-icon bg-primary-subtle text-primary rounded-3 p-3 d-flex align-items-center justify-content-center">
                            <i class="fa-solid fa-layer-group fs-4"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between fs-8">
                        <span class="text-muted">{{ $kpis['activeApps'] ?? 0 }} Aktif &bull; {{ $kpis['inactiveApps'] ?? 0 }} Nonaktif</span>
                        <a href="{{ route('master.app') }}" class="text-primary text-decoration-none fw-semibold">Apps &rarr;</a>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card shadow-sm border rounded-4 p-3 bg-white h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div>
                            <span class="fs-8 text-uppercase fw-bold text-muted d-block mb-1">Total Modules</span>
                            <h3 class="h4 fw-extrabold text-info mb-0">{{ $kpis['totalModules'] ?? 0 }}</h3>
                        </div>
                        <div class="stat-icon bg-info-subtle text-info rounded-3 p-3 d-flex align-items-center justify-content-center">
                            <i class="fa-solid fa-cubes fs-4"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between fs-8">
                        <span class="text-muted">{{ $kpis['assignedModules'] ?? 0 }} Punya App &bull; {{ $kpis['unassignedModules'] ?? 0 }} Kosong</span>
                        <a href="{{ route('master.module') }}" class="text-primary text-decoration-none fw-semibold">Modules &rarr;</a>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card shadow-sm border rounded-4 p-3 bg-white h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div>
                            <span class="fs-8 text-uppercase fw-bold text-muted d-block mb-1">Permissions</span>
                            <h3 class="h4 fw-extrabold text-success mb-0">{{ $kpis['totalPermissions'] ?? 0 }}</h3>
                        </div>
                        <div class="stat-icon bg-success-subtle text-success rounded-3 p-3 d-flex align-items-center justify-content-center">
                            <i class="fa-solid fa-key fs-4"></i>
                        </div>
                    </div>
                    <a href="{{ route('master.permission') }}" class="fs-8 text-primary text-decoration-none fw-semibold">Kelola Permissions &rarr;</a>
                </div>
            </div>

            <div class="col">
                <div class="card shadow-sm border rounded-4 p-3 bg-white h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div>
                            <span class="fs-8 text-uppercase fw-bold text-muted d-block mb-1">Total Roles</span>
                            <h3 class="h4 fw-extrabold text-warning mb-0">{{ $kpis['totalRoles'] ?? 0 }}</h3>
                        </div>
                        <div class="stat-icon bg-warning-subtle text-warning rounded-3 p-3 d-flex align-items-center justify-content-center">
                            <i class="fa-solid fa-user-shield fs-4"></i>
                        </div>
                    </div>
                    <a href="{{ route('master.role') }}" class="fs-8 text-primary text-decoration-none fw-semibold">Kelola Roles &rarr;</a>
                </div>
            </div>

            <div class="col">
                <div class="card shadow-sm border rounded-4 p-3 bg-white h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div>
                            <span class="fs-8 text-uppercase fw-bold text-muted d-block mb-1">Total Users</span>
                            <h3 class="h4 fw-extrabold mb-0">{{ $kpis['totalUsers'] ?? 0 }}</h3>
                        </div>
                        <div class="stat-icon bg-secondary-subtle text-dark rounded-3 p-3 d-flex align-items-center justify-content-center">
                            <i class="fa-solid fa-users-gear fs-4"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between fs-8">
                        <span class="text-muted">{{ $kpis['assignedUsers'] ?? 0 }} Punya Role &bull; {{ $kpis['unassignedUsers'] ?? 0 }} Kosong</span>
                        <a href="{{ route('master.users') }}" class="text-primary text-decoration-none fw-semibold">Users &rarr;</a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Row 2: Grafik User per Role & Komposisi Tipe Akun --}}
        <div class="row g-4 mb-4">
            <div class="col-12 col-lg-7">
                <div class="card shadow-sm border rounded-4 bg-white h-100">
                    <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="fw-bold mb-0">Distribusi User per Role</h6>
                            <span class="text-muted fs-8">Jumlah user aktif yang terhubung ke masing-masing role</span>
                        </div>
                        <a href="{{ route('master.role') }}" class="btn btn-sm btn-light border fs-8">Manage Roles</a>
                    </div>
                    <div class="card-body p-4" style="height: 290px;">
                        <canvas id="chartUsersPerRole"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-5">
                <div class="card shadow-sm border rounded-4 bg-white h-100">
                    <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="fw-bold mb-0">Komposisi Tipe Akun</h6>
                            <span class="text-muted fs-8">Perbandingan akun Lokal dan SSO (@sdn.id)</span>
                        </div>
                        <a href="{{ route('master.users') }}" class="btn btn-sm btn-light border fs-8">Manage Users</a>
                    </div>
                    <div class="card-body p-4 d-flex align-items-center justify-content-center" style="height: 290px;">
                        <canvas id="chartUserComposition"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Row 3: Grafik Module per App & Permission per Module --}}
        <div class="row g-4 mb-4">
            <div class="col-12 col-lg-6">
                <div class="card shadow-sm border rounded-4 bg-white h-100">
                    <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="fw-bold mb-0">Module per App</h6>
                            <span class="text-muted fs-8">Sebaran jumlah module yang berada di bawah setiap App</span>
                        </div>
                        <a href="{{ route('master.app') }}" class="btn btn-sm btn-light border fs-8">Manage Apps</a>
                    </div>
                    <div class="card-body p-4" style="height: 300px;">
                        <canvas id="chartModulesPerApp"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <div class="card shadow-sm border rounded-4 bg-white h-100">
                    <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="fw-bold mb-0">Permission per Module</h6>
                            <span class="text-muted fs-8">Sebaran jumlah hak akses pada setiap modul aplikasi</span>
                        </div>
                        <a href="{{ route('master.module') }}" class="btn btn-sm btn-light border fs-8">Manage Modules</a>
                    </div>
                    <div class="card-body p-4" style="height: 300px;">
                        <canvas id="chartPermissionsPerModule"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Row 4: Grafik Cakupan Permission per Role --}}
        <div class="row g-4">
            <div class="col-12">
                <div class="card shadow-sm border rounded-4 bg-white">
                    <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="fw-bold mb-0">Cakupan Permission per Role</h6>
                            <span class="text-muted fs-8">Total permission yang dimiliki setiap role</span>
                        </div>
                        <a href="{{ route('master.permission') }}" class="btn btn-sm btn-light border fs-8">Manage Permissions</a>
                    </div>
                    <div class="card-body p-4" style="height: 290px;">
                        <canvas id="chartPermissionsPerRole"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================================================================== --}}
    {{-- TAB 2: MASTER HR & ORGANISASI                                         --}}
    {{-- ===================================================================== --}}
    <div class="tab-pane fade" id="tabScopeHr" role="tabpanel">
        <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 mb-4">
            <div class="col">
                <div class="card shadow-sm border rounded-4 p-3 bg-white h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div>
                            <span class="fs-8 text-uppercase fw-bold text-muted d-block mb-1">Kantor Cabang</span>
                            <h3 class="h4 fw-extrabold text-primary mb-0">{{ $kpis['totalCabang'] ?? 0 }}</h3>
                        </div>
                        <div class="stat-icon bg-primary-subtle text-primary rounded-3 p-3 d-flex align-items-center justify-content-center">
                            <i class="fa-solid fa-building fs-4"></i>
                        </div>
                    </div>
                    <a href="{{ route('master.cabang') }}" class="fs-8 text-primary text-decoration-none fw-semibold">Kelola Cabang &rarr;</a>
                </div>
            </div>

            <div class="col">
                <div class="card shadow-sm border rounded-4 p-3 bg-white h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div>
                            <span class="fs-8 text-uppercase fw-bold text-muted d-block mb-1">Departemen</span>
                            <h3 class="h4 fw-extrabold text-info mb-0">{{ $kpis['totalDepartemen'] ?? 0 }}</h3>
                        </div>
                        <div class="stat-icon bg-info-subtle text-info rounded-3 p-3 d-flex align-items-center justify-content-center">
                            <i class="fa-solid fa-sitemap fs-4"></i>
                        </div>
                    </div>
                    <a href="{{ route('master.departemen') }}" class="fs-8 text-primary text-decoration-none fw-semibold">Kelola Departemen &rarr;</a>
                </div>
            </div>

            <div class="col">
                <div class="card shadow-sm border rounded-4 p-3 bg-white h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div>
                            <span class="fs-8 text-uppercase fw-bold text-muted d-block mb-1">Jabatan</span>
                            <h3 class="h4 fw-extrabold text-warning mb-0">{{ $kpis['totalJabatan'] ?? 0 }}</h3>
                        </div>
                        <div class="stat-icon bg-warning-subtle text-warning rounded-3 p-3 d-flex align-items-center justify-content-center">
                            <i class="fa-solid fa-briefcase fs-4"></i>
                        </div>
                    </div>
                    <a href="{{ route('master.jabatan') }}" class="fs-8 text-primary text-decoration-none fw-semibold">Kelola Jabatan &rarr;</a>
                </div>
            </div>

            <div class="col">
                <div class="card shadow-sm border rounded-4 p-3 bg-white h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div>
                            <span class="fs-8 text-uppercase fw-bold text-muted d-block mb-1">Total Karyawan</span>
                            <h3 class="h4 fw-extrabold text-success mb-0">{{ $kpis['totalKaryawan'] ?? 0 }}</h3>
                        </div>
                        <div class="stat-icon bg-success-subtle text-success rounded-3 p-3 d-flex align-items-center justify-content-center">
                            <i class="fa-solid fa-id-card-clip fs-4"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between fs-8">
                        <span class="text-muted">{{ $kpis['aktifKaryawan'] ?? 0 }} Aktif &bull; {{ $kpis['linkedKaryawan'] ?? 0 }} Tautan User</span>
                        <a href="{{ route('master.karyawan') }}" class="text-primary text-decoration-none fw-semibold">Karyawan &rarr;</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-12 col-lg-7">
                <div class="card shadow-sm border rounded-4 bg-white h-100">
                    <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="fw-bold mb-0">Distribusi Karyawan per Cabang Utama</h6>
                            <span class="text-muted fs-8">Jumlah karyawan berdasarkan penempatan cabang utama</span>
                        </div>
                        <a href="{{ route('master.cabang') }}" class="btn btn-sm btn-light border fs-8">Manage Cabang</a>
                    </div>
                    <div class="card-body p-4" style="height: 290px;">
                        <canvas id="chartKaryawanPerCabang"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-5">
                <div class="card shadow-sm border rounded-4 bg-white h-100">
                    <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="fw-bold mb-0">Relasi Akun User (<code>users_karyawan</code>)</h6>
                            <span class="text-muted fs-8">Perbandingan karyawan yang sudah &amp; belum terhubung ke akun login</span>
                        </div>
                        <a href="{{ route('master.karyawan') }}" class="btn btn-sm btn-light border fs-8">Manage Karyawan</a>
                    </div>
                    <div class="card-body p-4 d-flex align-items-center justify-content-center" style="height: 290px;">
                        <canvas id="chartKaryawanAccountLink"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-12 col-lg-6">
                <div class="card shadow-sm border rounded-4 bg-white h-100">
                    <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="fw-bold mb-0">Karyawan per Departemen</h6>
                            <span class="text-muted fs-8">Sebaran SDM pada masing-masing departemen</span>
                        </div>
                        <a href="{{ route('master.departemen') }}" class="btn btn-sm btn-light border fs-8">Manage Departemen</a>
                    </div>
                    <div class="card-body p-4" style="height: 300px;">
                        <canvas id="chartKaryawanPerDept"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <div class="card shadow-sm border rounded-4 bg-white h-100">
                    <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="fw-bold mb-0">Karyawan per Jabatan</h6>
                            <span class="text-muted fs-8">Sebaran posisi jabatan seluruh karyawan</span>
                        </div>
                        <a href="{{ route('master.jabatan') }}" class="btn btn-sm btn-light border fs-8">Manage Jabatan</a>
                    </div>
                    <div class="card-body p-4" style="height: 300px;">
                        <canvas id="chartKaryawanPerJabatan"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================================================================== --}}
    {{-- TAB 3: WORKSPACE & PROJECT RBAC                                       --}}
    {{-- ===================================================================== --}}
    <div class="tab-pane fade" id="tabScopeWorkspace" role="tabpanel">
        <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 mb-4">
            <div class="col">
                <div class="card shadow-sm border rounded-4 p-3 bg-white h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div>
                            <span class="fs-8 text-uppercase fw-bold text-muted d-block mb-1">Project Roles</span>
                            <h3 class="h4 fw-extrabold text-primary mb-0">{{ $kpis['totalProjectRoles'] ?? 0 }}</h3>
                        </div>
                        <div class="stat-icon bg-primary-subtle text-primary rounded-3 p-3 d-flex align-items-center justify-content-center">
                            <i class="fa-solid fa-user-shield fs-4"></i>
                        </div>
                    </div>
                    <a href="{{ route('master.project-role') }}" class="fs-8 text-primary text-decoration-none fw-semibold">Project Roles &rarr;</a>
                </div>
            </div>

            <div class="col">
                <div class="card shadow-sm border rounded-4 p-3 bg-white h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div>
                            <span class="fs-8 text-uppercase fw-bold text-muted d-block mb-1">Project Modules</span>
                            <h3 class="h4 fw-extrabold text-info mb-0">{{ $kpis['totalProjectModules'] ?? 0 }}</h3>
                        </div>
                        <div class="stat-icon bg-info-subtle text-info rounded-3 p-3 d-flex align-items-center justify-content-center">
                            <i class="fa-solid fa-cubes fs-4"></i>
                        </div>
                    </div>
                    <a href="{{ route('master.project-module') }}" class="fs-8 text-primary text-decoration-none fw-semibold">Project Modules &rarr;</a>
                </div>
            </div>

            <div class="col">
                <div class="card shadow-sm border rounded-4 p-3 bg-white h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div>
                            <span class="fs-8 text-uppercase fw-bold text-muted d-block mb-1">Project Permissions</span>
                            <h3 class="h4 fw-extrabold text-success mb-0">{{ $kpis['totalProjectPermissions'] ?? 0 }}</h3>
                        </div>
                        <div class="stat-icon bg-success-subtle text-success rounded-3 p-3 d-flex align-items-center justify-content-center">
                            <i class="fa-solid fa-key fs-4"></i>
                        </div>
                    </div>
                    <a href="{{ route('master.project-permission') }}" class="fs-8 text-primary text-decoration-none fw-semibold">Project Permissions &rarr;</a>
                </div>
            </div>

            <div class="col">
                <div class="card shadow-sm border rounded-4 p-3 bg-white h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div>
                            <span class="fs-8 text-uppercase fw-bold text-muted d-block mb-1">Master SLA Tier</span>
                            <h3 class="h4 fw-extrabold text-warning mb-0">{{ $kpis['totalSlaTiers'] ?? 0 }}</h3>
                        </div>
                        <div class="stat-icon bg-warning-subtle text-warning rounded-3 p-3 d-flex align-items-center justify-content-center">
                            <i class="fa-solid fa-stopwatch-20 fs-4"></i>
                        </div>
                    </div>
                    <a href="{{ route('master.sla-tier') }}" class="fs-8 text-primary text-decoration-none fw-semibold">Master SLA Tier &rarr;</a>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-12 col-lg-6">
                <div class="card shadow-sm border rounded-4 bg-white h-100">
                    <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="fw-bold mb-0">Project Permission per Module</h6>
                            <span class="text-muted fs-8">Sebaran hak akses level project pada setiap module workspace</span>
                        </div>
                        <a href="{{ route('master.project-module') }}" class="btn btn-sm btn-light border fs-8">Project Modules</a>
                    </div>
                    <div class="card-body p-4" style="height: 310px;">
                        <canvas id="chartProjectPermissionsPerModule"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <div class="card shadow-sm border rounded-4 bg-white h-100">
                    <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="fw-bold mb-0">Cakupan Permission per Project Role</h6>
                            <span class="text-muted fs-8">Jumlah permission yang di-assign ke setiap role project</span>
                        </div>
                        <a href="{{ route('master.project-role') }}" class="btn btn-sm btn-light border fs-8">Project Roles</a>
                    </div>
                    <div class="card-body p-4" style="height: 310px;">
                        <canvas id="chartProjectPermissionsPerRole"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="application/json" id="masterDashboardChartData">@json($charts)</script>
