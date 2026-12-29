@extends('layouts.app')

@section('title', ($appMeta['title'] ?? 'App') . ' — Entry Point | SDN Portal Apps')

@section('content')
    <div class="container-fluid py-4 px-4">
        {{-- Hero Banner App Entry Point --}}
        <div class="card border-0 shadow-sm mb-4 overflow-hidden">
            <div class="card-body p-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3"
                style="background: linear-gradient(135deg, rgba(13, 110, 253, 0.08) 0%, rgba(16, 185, 129, 0.06) 100%);">
                <div class="d-flex align-items-start gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center bg-white border shadow-sm flex-shrink-0"
                        style="width: 54px; height: 54px;">
                        <i class="{{ $appMeta['icon'] ?? 'fa-solid fa-layer-group' }} fs-4 text-primary"></i>
                    </div>
                    <div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1">
                                <i class="fa-solid fa-door-open me-1"></i> App Entry Point
                            </span>
                            <span class="badge bg-light text-secondary border font-monospace px-2.5 py-1" title="Handler Route App Entry">
                                <i class="fa-solid fa-code me-1 text-primary"></i> AppLauncherController:appEntry
                            </span>
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1">
                                <i class="fa-solid fa-shield-halved me-1"></i> {{ $totalModules }} Modul Terotorisasi
                            </span>
                        </div>
                        <h3 class="fw-bold mb-1 text-dark">{{ $appMeta['title'] ?? 'Aplikasi' }}</h3>
                        <p class="text-muted mb-0 fs-7">
                            {{ $appMeta['description'] ?? 'Pilih modul fitur sesuai hak akses yang dimiliki akun Anda.' }}
                        </p>
                    </div>
                </div>
                <div class="d-flex flex-column align-items-md-end gap-2 flex-shrink-0">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-dark-subtle text-dark px-3 py-2 fs-7">
                            <i class="fa-solid fa-user-shield me-1"></i> {{ $roleNames }}
                        </span>
                        <a href="{{ route('applauncher.index') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="fa-solid fa-grip me-1"></i> App Launcher
                        </a>
                    </div>
                    <span class="text-muted fs-8">Menampilkan modul berdasarkan izin aktif akun Anda</span>
                </div>
            </div>
        </div>

        {{-- Daftar Section & Kartu Modul yang Dimiliki User --}}
        @foreach ($sections as $section)
            <div class="mb-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <h6 class="fw-bold text-uppercase text-muted mb-0 fs-7" style="letter-spacing: 0.04em;">
                            {{ $section['section_title'] }}
                        </h6>
                        <span class="badge rounded-pill bg-light text-secondary border fs-8">
                            {{ count($section['modules']) }}
                        </span>
                    </div>
                </div>

                <div class="row g-3">
                    @foreach ($section['modules'] as $mod)
                        <div class="col-12 col-md-6 col-xl-4">
                            <a href="{{ $mod['url'] }}" class="text-decoration-none d-block h-100">
                                <div class="card h-100 border shadow-sm app-entry-module-card">
                                    <div class="card-body d-flex flex-column p-3">
                                        <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                            <div class="d-flex align-items-center gap-3 min-w-0">
                                                <div class="rounded-3 d-flex align-items-center justify-content-center bg-light border flex-shrink-0"
                                                    style="width: 42px; height: 42px;">
                                                    <i
                                                        class="{{ $mod['icon'] ?? 'fa-solid fa-cube' }} fs-6 text-primary"></i>
                                                </div>
                                                <div class="min-w-0">
                                                    <h6 class="fw-bold text-dark mb-0 text-truncate">{{ $mod['title'] }}
                                                    </h6>
                                                    <span class="text-muted font-monospace" style="font-size: 0.72rem;">
                                                        {{ $mod['permission'] }}
                                                    </span>
                                                </div>
                                            </div>
                                            @if (!empty($mod['badge']))
                                                <span
                                                    class="badge bg-success-subtle text-success border border-success-subtle fs-8 flex-shrink-0">
                                                    {{ $mod['badge'] }}
                                                </span>
                                            @endif
                                        </div>

                                        @if (!empty($mod['description']))
                                            <p class="text-muted fs-7 mb-3 flex-grow-1">
                                                {{ $mod['description'] }}
                                            </p>
                                        @endif

                                        <div
                                            class="pt-2 border-top d-flex align-items-center justify-content-between text-primary fs-8 fw-semibold">
                                            <span>Buka Modul</span>
                                            <i class="fa-solid fa-arrow-right"></i>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <style>
        .app-entry-module-card {
            transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
        }

        .app-entry-module-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.5rem 1.25rem rgba(15, 23, 42, 0.08) !important;
            border-color: rgba(13, 110, 253, 0.35) !important;
        }
    </style>
@endsection
