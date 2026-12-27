@php
    $appName = config('app.name', 'SDN Portal Apps');
    $pageTitle = $appName . ' | Enterprise Portal Sign In';
    $metaDescription = 'Masuk ke SDN Portal Apps — Portal enterprise terpadu untuk Workspace Project & Documentation CMS, Master HR & RBAC, Barcode Warehouse, dan Infrastructure Monitoring.';
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="application-name" content="{{ $appName }}">
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="author" content="SDN Enterprise Platform">
    <meta name="theme-color" content="#0f172a">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $appName }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/img/sdnicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/img/sdnicon.png') }}">
    <title>{{ $pageTitle }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom Unified Stylesheet -->
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
</head>

<body class="bg-dark">

    <!-- Main Auth Viewport Wrapper with 2-Column Split Curtain -->
    <div class="auth-split-wrapper" id="authWrapper">

        <!-- Behind-the-Curtains Portal Reveal (Visible when Left & Right Curtains Slide Away) -->
        <div class="auth-portal-reveal" id="authPortalReveal">
            <div class="portal-pulse-logo mb-3">
                <img src="{{ asset('assets/img/sdn.png') }}" alt="SDN Logo" style="width: 100%; height: 100%; object-fit: contain;" onerror="this.onerror=null; this.src='https://cdn-icons-png.flaticon.com/512/906/906338.png';">
            </div>
            <h3 class="fw-extrabold text-white text-uppercase tracking-wider mb-2" id="portalStatusTitle">
                ENTERING SDN PORTAL...
            </h3>
            <p class="text-white-50 fs-7 mb-3" id="portalStatusSub">
                Memverifikasi kredensial &amp; menyiapkan ekosistem aplikasi SDN Portal Apps...
            </p>
            <div class="spinner-border text-primary" role="status" style="width: 2rem; height: 2rem;">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>

        <!-- 2-Column Split Card Container -->
        <div class="auth-split-card" id="authSplitCard">

            <!-- =============================================================== -->
            <!-- KOLOM KIRI: FORM LOGIN (Curtain Left)                          -->
            <!-- =============================================================== -->
            <div class="auth-curtain-left" id="authColLeft">
                <div class="auth-form-container">

                    <!-- Brand Header -->
                    <div class="mb-4">
                        <div class="auth-brand-badge mb-3">
                            <img src="{{ asset('assets/img/sdn.png') }}" alt="SDN Logo" style="width: 32px; height: 32px; object-fit: contain;" onerror="this.onerror=null; this.src='https://cdn-icons-png.flaticon.com/512/906/906338.png';">
                        </div>
                        <h1 class="h3 fw-extrabold text-dark mb-1">Sign In</h1>
                        <p class="text-muted fs-7 mb-0">Masuk dengan akun <strong>@sdn.id</strong> (Active Directory) atau akun lokal untuk mengakses <strong>{{ $appName }}</strong>.</p>
                    </div>

                    <!-- Alert Feedback Box -->
                    @if (session('status'))
                        <div id="loginSuccessAlert" class="alert alert-success fs-7 py-2 px-3 rounded-3 mb-3">
                            <i class="fa-solid fa-circle-check me-1"></i> {{ session('status') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div id="loginAlert" class="alert alert-danger fs-7 py-2 px-3 rounded-3 mb-3">
                            <i class="fa-solid fa-circle-exclamation me-1"></i> {{ session('error') }}
                        </div>
                    @elseif ($errors->any())
                        <div id="loginAlert" class="alert alert-danger fs-7 py-2 px-3 rounded-3 mb-3">
                            <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $errors->first() }}
                        </div>
                    @else
                        <div id="loginAlert" class="alert alert-danger fs-7 py-2 px-3 rounded-3 d-none mb-3"></div>
                    @endif

                    <!-- Main Login Form -->
                    <form id="loginForm" method="POST" action="{{ route('login') }}" novalidate>
                        @csrf
                        <input type="hidden" id="loginRedirectTarget" value="{{ route('entry.index') }}">

                        <!-- Username / Email Input -->
                        <div class="mb-3">
                            <label for="inputEmail" class="form-label fs-7 fw-bold text-dark mb-1">Username / Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white text-muted border-end-0"><i class="fa-solid fa-user fs-7"></i></span>
                                <input type="text" class="form-control border-start-0 ps-0 fs-7 @error('id_user') is-invalid @enderror" id="inputEmail" name="id_user" value="{{ old('id_user') }}" placeholder="nama@sdn.id atau username" required autocomplete="username" autofocus>
                            </div>
                        </div>

                        <!-- Password Input -->
                        <div class="mb-3">
                            <label for="inputPassword" class="form-label fs-7 fw-bold text-dark mb-1">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white text-muted border-end-0"><i class="fa-solid fa-lock fs-7"></i></span>
                                <input type="password" class="form-control border-start-0 border-end-0 ps-0 fs-7 @error('password') is-invalid @enderror" id="inputPassword" name="password" placeholder="Masukkan password" required autocomplete="current-password">
                                <button class="btn btn-outline-secondary border-start-0 text-muted" type="button" id="togglePasswordBtn" title="Lihat password">
                                    <i class="fa-solid fa-eye fs-7"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Remember Me & Forgot Password Row -->
                        <div class="d-flex align-items-center justify-content-between mb-4 fs-7">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="rememberMe" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label text-secondary fs-8" for="rememberMe">Ingat saya</label>
                            </div>
                            <a href="{{ route('password.request') }}" class="fs-8 text-primary text-decoration-none fw-semibold">Lupa password?</a>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary w-100 py-2.5 rounded-3 fw-bold fs-7 shadow-sm d-flex align-items-center justify-content-center gap-2" id="btnSubmitLogin">
                            <span>Masuk</span>
                            <i class="fa-solid fa-arrow-right fs-8"></i>
                        </button>
                    </form>

                    <!-- Footer Info -->
                    <div class="text-center text-muted fs-8 mt-4 pt-3 border-top">
                        <span>Belum punya akun? <a href="javascript:void(0)" class="text-primary text-decoration-none fw-semibold" onclick="alert('Silakan hubungi administrator sistem untuk pendaftaran akun baru.')">Hubungi Admin</a></span>
                    </div>

                </div>
            </div>

            <!-- =============================================================== -->
            <!-- KOLOM KANAN: SLIDESHOW SHOWCASE (Curtain Right)                -->
            <!-- =============================================================== -->
            <div class="auth-curtain-right" id="authColRight">

                <!-- Ambient Glow Orbs -->
                <div class="slide-glow-orb bg-primary" style="top: 10%; right: 10%;"></div>
                <div class="slide-glow-orb bg-info" style="bottom: 10%; left: 10%;"></div>

                <div class="auth-slideshow-container">

                    <!-- Top Bar Badges -->
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-white bg-opacity-10 text-white border border-white border-opacity-10 px-2.5 py-1.5 rounded-pill fs-8">
                                <i class="fa-solid fa-table-cells-large text-warning me-1"></i> SDN Portal Apps
                            </span>
                            <span class="badge bg-success bg-opacity-20 text-success border border-success border-opacity-20 px-2.5 py-1.5 rounded-pill fs-8">
                                <span class="dot dot-complete me-1"></span> Multi-App Hub Active
                            </span>
                        </div>
                        <span class="text-white-50 fs-8 font-monospace">SDN HQ &bull; Unified Portal</span>
                    </div>

                    <!-- Carousel Slideshow Showcase -->
                    <div id="authShowcaseCarousel" class="carousel slide carousel-fade my-auto" data-bs-ride="carousel" data-bs-interval="4800">

                        <!-- Carousel Indicators -->
                        <div class="carousel-indicators position-static justify-content-start mb-4">
                            <button type="button" data-bs-target="#authShowcaseCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="SDN Portal Entry Hub & Master"></button>
                            <button type="button" data-bs-target="#authShowcaseCarousel" data-bs-slide-to="1" aria-label="Workspace & Documentation CMS"></button>
                            <button type="button" data-bs-target="#authShowcaseCarousel" data-bs-slide-to="2" aria-label="Barcode Warehouse Terminal"></button>
                            <button type="button" data-bs-target="#authShowcaseCarousel" data-bs-slide-to="3" aria-label="Infrastructure Monitoring & Audit Logs"></button>
                        </div>

                        <div class="carousel-inner">

                            <!-- SLIDE 1: SDN Portal Entry Hub, Master HR & Dual-Layer RBAC -->
                            <div class="carousel-item active">
                                <div class="auth-slide-card mb-4">
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="badge bg-primary text-white p-2 rounded-3">
                                                <i class="fa-solid fa-cubes fs-7"></i>
                                            </div>
                                            <div>
                                                <h6 class="text-white fw-bold mb-0">SDN Portal Hub &amp; Master Enterprise</h6>
                                                <small class="text-white-50 fs-9">Entry Hub &bull; Master RBAC &bull; Master HR &amp; Organisasi</small>
                                            </div>
                                        </div>
                                        <span class="badge bg-primary bg-opacity-25 text-info border border-info border-opacity-25 fs-8">5 Core Apps</span>
                                    </div>

                                    <!-- Multi-App Portal Grid Preview -->
                                    <div class="row g-2 mb-3">
                                        <div class="col-6">
                                            <div class="p-2.5 rounded-3 bg-white bg-opacity-5 border border-white border-opacity-10 h-100">
                                                <div class="d-flex align-items-center gap-2 mb-1">
                                                    <span class="badge bg-primary bg-opacity-25 text-primary p-1.5 rounded-2"><i class="fa-solid fa-layer-group fs-8"></i></span>
                                                    <span class="text-white fw-bold fs-8">Workspace</span>
                                                </div>
                                                <div class="text-white-50 fs-9">Kanban, CMS Docs, Teams &amp; SLA</div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="p-2.5 rounded-3 bg-white bg-opacity-5 border border-white border-opacity-10 h-100">
                                                <div class="d-flex align-items-center gap-2 mb-1">
                                                    <span class="badge bg-info bg-opacity-25 text-info p-1.5 rounded-2"><i class="fa-solid fa-users-gear fs-8"></i></span>
                                                    <span class="text-white fw-bold fs-8">Master HR &amp; RBAC</span>
                                                </div>
                                                <div class="text-white-50 fs-9">App/Module/Role, Karyawan &amp; Geo Cabang</div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="p-2.5 rounded-3 bg-white bg-opacity-5 border border-white border-opacity-10 h-100">
                                                <div class="d-flex align-items-center gap-2 mb-1">
                                                    <span class="badge bg-warning bg-opacity-25 text-warning p-1.5 rounded-2"><i class="fa-solid fa-barcode fs-8"></i></span>
                                                    <span class="text-white fw-bold fs-8">Barcode Warehouse</span>
                                                </div>
                                                <div class="text-white-50 fs-9">Scanner IN/OUT, Inventory &amp; Mutasi</div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="p-2.5 rounded-3 bg-white bg-opacity-5 border border-white border-opacity-10 h-100">
                                                <div class="d-flex align-items-center gap-2 mb-1">
                                                    <span class="badge bg-success bg-opacity-25 text-success p-1.5 rounded-2"><i class="fa-solid fa-heart-pulse fs-8"></i></span>
                                                    <span class="text-white fw-bold fs-8">Monitoring &amp; Logs</span>
                                                </div>
                                                <div class="text-white-50 fs-9">Domain SSL, DB SP, Traffic &amp; Audit Trail</div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Governance & Access Highlights -->
                                    <div class="d-flex align-items-center justify-content-between text-white-50 fs-8 pt-2 border-top border-white border-opacity-10">
                                        <span><i class="fa-solid fa-id-badge text-info me-1"></i> 1 User = 1 Karyawan &amp; Multi-Cabang</span>
                                        <span class="text-success fw-semibold"><i class="fa-solid fa-shield-halved me-1"></i> Active Auth Matrix</span>
                                    </div>
                                </div>

                                <h4 class="text-white fw-extrabold mb-2">Satu Portal Terpadu untuk Ekosistem SDN</h4>
                                <p class="text-white-50 fs-7 mb-0">
                                    Akses seluruh aplikasi internal melalui Entry Hub dengan kendali hak akses terpusat (App &rarr; Module &rarr; Permission), manajemen Master HR, serta UI Templating per aplikasi.
                                </p>
                            </div>

                            <!-- SLIDE 2: Workspace — Kanban, Timeline, Documentation CMS & Project RBAC -->
                            <div class="carousel-item">
                                <div class="auth-slide-card mb-4">
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="badge bg-primary text-white p-2 rounded-3">
                                                <i class="fa-solid fa-table-columns fs-7"></i>
                                            </div>
                                            <div>
                                                <h6 class="text-white fw-bold mb-0">Workspace &amp; Documentation CMS</h6>
                                                <small class="text-white-50 fs-9">Kanban Board, Gantt Timeline &amp; Unified CMS Studio</small>
                                            </div>
                                        </div>
                                        <span class="badge bg-info-subtle text-info fs-8">Per-Project RBAC</span>
                                    </div>

                                    <!-- Workspace Feature Matrix -->
                                    <div class="p-3 rounded-3 bg-black bg-opacity-45 border border-white border-opacity-10 mb-3">
                                        <div class="d-flex align-items-center justify-content-between py-1.5 border-bottom border-white border-opacity-10 text-white fs-8">
                                            <span><i class="fa-solid fa-diagram-project text-primary me-2"></i>Kanban Project &amp; Task (11 Section Tabs)</span>
                                            <span class="badge bg-primary bg-opacity-25 text-info fs-9">Sprint &amp; SLA</span>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between py-1.5 border-bottom border-white border-opacity-10 text-white fs-8">
                                            <span><i class="fa-solid fa-file-lines text-warning me-2"></i>Documentation Suite &amp; CMS Studio</span>
                                            <span class="badge bg-warning bg-opacity-25 text-warning fs-9">BRD / FSD / PRD / ERD</span>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between pt-1.5 text-white fs-8">
                                            <span><i class="fa-solid fa-chalkboard text-success me-2"></i>Whiteboard, Teams, Messages &amp; GitHub Stream</span>
                                            <span class="badge bg-success bg-opacity-25 text-success fs-9">Real-Time Sync</span>
                                        </div>
                                    </div>

                                    <!-- Interactive Stat Badges -->
                                    <div class="row g-2 text-white">
                                        <div class="col-4">
                                            <div class="p-2 rounded-2 bg-white bg-opacity-5 border border-white border-opacity-10 text-center">
                                                <div class="fs-9 text-white-50">Project Modules</div>
                                                <div class="fw-bold fs-7 text-info">11 Modules</div>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="p-2 rounded-2 bg-white bg-opacity-5 border border-white border-opacity-10 text-center">
                                                <div class="fs-9 text-white-50">Doc Versioning</div>
                                                <div class="fw-bold fs-7 text-warning">Matrix &amp; Tree</div>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="p-2 rounded-2 bg-white bg-opacity-5 border border-white border-opacity-10 text-center">
                                                <div class="fs-9 text-white-50">SLA Policy</div>
                                                <div class="fw-bold fs-7 text-success">Tier Override</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <h4 class="text-white fw-extrabold mb-2">Kolaborasi Proyek &amp; Dokumentasi Terstandar</h4>
                                <p class="text-white-50 fs-7 mb-0">
                                    Kelola portofolio proyek, jadwal Gantt, dokumen teknis BRD/FSD/PRD/ERD/Blueprint lengkap dengan Tracking Version, komentar review, dan izin terpisah per proyek.
                                </p>
                            </div>

                            <!-- SLIDE 3: Barcode Warehouse & Inventory Terminal -->
                            <div class="carousel-item">
                                <div class="auth-slide-card mb-4">
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="badge bg-warning text-dark p-2 rounded-3">
                                                <i class="fa-solid fa-barcode fs-7"></i>
                                            </div>
                                            <div>
                                                <h6 class="text-white fw-bold mb-0">Barcode Warehouse Terminal</h6>
                                                <small class="text-white-50 fs-9">Quantum Scanner IN/OUT &amp; Stock Mutations</small>
                                            </div>
                                        </div>
                                        <span class="badge bg-warning bg-opacity-25 text-warning border border-warning border-opacity-25 fs-8"><i class="fa-solid fa-camera me-1"></i> Camera Ready</span>
                                    </div>

                                    <!-- Mockup Warehouse Scan Feed -->
                                    <div class="p-3 rounded-3 bg-black bg-opacity-50 border border-white border-opacity-10 font-monospace mb-3">
                                        <div class="d-flex align-items-center justify-content-between mb-2 text-white-50 fs-8">
                                            <span>SKU / BARCODE</span>
                                            <span>TIPE</span>
                                            <span>STATUS</span>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between py-1 border-bottom border-white border-opacity-10 text-white fs-8">
                                            <span class="text-warning fw-bold"><i class="fa-solid fa-qrcode me-1"></i> SDN-WH-884102</span>
                                            <span class="badge bg-success-subtle text-success fs-9">STOCK IN</span>
                                            <span class="text-success fw-bold">+24 Unit</span>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between py-1 border-bottom border-white border-opacity-10 text-white fs-8">
                                            <span class="text-warning fw-bold"><i class="fa-solid fa-qrcode me-1"></i> SDN-WH-510294</span>
                                            <span class="badge bg-info-subtle text-info fs-9">STOCK OUT</span>
                                            <span class="text-info fw-bold">-8 Unit</span>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between pt-1 text-white fs-8">
                                            <span class="text-warning fw-bold"><i class="fa-solid fa-boxes-stacked me-1"></i> Master Items &amp; Categories</span>
                                            <span class="badge bg-primary-subtle text-primary fs-9">SYNCED</span>
                                            <span class="text-white-50">RBAC Guarded</span>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center justify-content-between text-white-50 fs-8">
                                        <span><i class="fa-solid fa-gauge-high text-warning me-1"></i> Dashboard Inventory</span>
                                        <span><i class="fa-solid fa-clock-rotate-left text-info me-1"></i> Log Mutasi Stok</span>
                                    </div>
                                </div>

                                <h4 class="text-white fw-extrabold mb-2">Kendali Gudang &amp; Pemindaian Barcode Cepat</h4>
                                <p class="text-white-50 fs-7 mb-0">
                                    Operasikan terminal scan barcode &amp; kamera untuk transaksi masuk/keluar barang, pantau ringkasan stok, kelola data scan, dan audit mutasi inventaris secara terstruktur.
                                </p>
                            </div>

                            <!-- SLIDE 4: Infrastructure Monitoring, DB Collector & Audit Logs -->
                            <div class="carousel-item">
                                <div class="auth-slide-card mb-4">
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="badge bg-success text-white p-2 rounded-3">
                                                <i class="fa-solid fa-server fs-7"></i>
                                            </div>
                                            <div>
                                                <h6 class="text-white fw-bold mb-0">Infrastructure Monitoring &amp; Audit Logs</h6>
                                                <small class="text-white-50 fs-9">Domains, Servers, API Traffic &amp; DB SP Collector</small>
                                            </div>
                                        </div>
                                        <span class="badge bg-success text-white fs-8"><i class="fa-solid fa-wifi me-1"></i> Live Ping OK</span>
                                    </div>

                                    <!-- Telemetry Stream Panel -->
                                    <div class="p-3 rounded-3 bg-black bg-opacity-50 border border-white border-opacity-10 font-monospace mb-3">
                                        <div class="d-flex align-items-center justify-content-between mb-2 text-white-50 fs-8">
                                            <span>TELEMETRY MODULE</span>
                                            <span>CAPABILITY</span>
                                            <span>STATUS</span>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between py-1 border-bottom border-white border-opacity-10 text-white fs-8">
                                            <span class="text-info fw-bold"><i class="fa-solid fa-globe text-success me-1"></i> Domains &amp; SSL</span>
                                            <span class="text-white-50 fs-9">Ping + Scan SSL</span>
                                            <span class="text-success fw-bold">200 OK</span>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between py-1 border-bottom border-white border-opacity-10 text-white fs-8">
                                            <span class="text-info fw-bold"><i class="fa-solid fa-database text-warning me-1"></i> Database Explorer</span>
                                            <span class="text-white-50 fs-9">SP Collector + XLSX</span>
                                            <span class="text-success fw-bold">PG / SQLSRV</span>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between pt-1 text-white fs-8">
                                            <span class="text-info fw-bold"><i class="fa-solid fa-shield-halved text-primary me-1"></i> System Audit Logs</span>
                                            <span class="text-white-50 fs-9">Model / Service / Login</span>
                                            <span class="text-success fw-bold">Active</span>
                                        </div>
                                    </div>

                                    <!-- Telemetry Metrics Bar -->
                                    <div class="d-flex align-items-center justify-content-between text-white fs-8">
                                        <span><i class="fa-solid fa-plug text-info me-1"></i> API Traffic Tester</span>
                                        <span><i class="fa-solid fa-chart-line text-primary me-1"></i> Chart.js Analytics</span>
                                        <span class="text-success fw-bold">Dual-Engine Ready</span>
                                    </div>
                                </div>

                                <h4 class="text-white fw-extrabold mb-2">Pemantauan Produksi &amp; Jejak Audit Penuh</h4>
                                <p class="text-white-50 fs-7 mb-0">
                                    Pantau kesehatan server, latensi API, sertifikat SSL domain, kapasitas tabel database lintas server, serta histori lengkap Log Model, Log Services, dan Log Login.
                                </p>
                            </div>

                        </div>
                    </div>

                    <!-- Bottom Enterprise Security SLA Footer -->
                    <div class="pt-3 border-top border-white border-opacity-10 d-flex align-items-center justify-content-between text-white-50 fs-8">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-shield-halved text-success"></i>
                            <span>LDAP @sdn.id &amp; Local Auth &bull; Dual-Layer RBAC</span>
                        </div>
                        <span>SDN Portal Apps</span>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <!-- Core Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Authentication Controller & 2-Column Split Curtain Animation Script -->
    <script src="{{ asset('assets/js/auth.js') }}"></script>
</body>

</html>
