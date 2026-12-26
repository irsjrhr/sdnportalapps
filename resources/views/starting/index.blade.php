@extends('layouts.app')

@section('title', 'Starting — SDN Project Management')

@section('content')
<div class="container-fluid py-4 px-4">
    {{-- Hero Banner (Bebas Autorisasi) --}}
    <div class="card border-0 shadow-sm mb-4 overflow-hidden">
        <div class="card-body p-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3"
             style="background: linear-gradient(135deg, rgba(13, 110, 253, 0.08) 0%, rgba(16, 185, 129, 0.06) 100%);">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1">
                        <i class="fa-solid fa-door-open me-1"></i> Starting Hub
                    </span>
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1">
                        <i class="fa-solid fa-unlock me-1"></i> Terbuka Tanpa Batasan Autorisasi
                    </span>
                </div>
                <h3 class="fw-bold mb-1 text-dark">
                    Selamat datang, {{ $user->name ?? $user->username ?? 'User' }}
                </h3>
                <p class="text-muted mb-0 fs-7">
                    Halaman awal ini selalu dapat diakses oleh seluruh akun terautentikasi,
                    terlepas dari konfigurasi role atau permission modul.
                </p>
            </div>
            <div class="d-flex flex-column align-items-md-end flex-shrink-0">
                <span class="text-muted fs-8 text-uppercase fw-semibold mb-1">Identitas &amp; Role Aktif</span>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-dark-subtle text-dark px-3 py-2 fs-7">
                        <i class="fa-solid fa-user-shield me-1"></i> {{ $roleNames }}
                    </span>
                </div>
                <span class="text-muted fs-8 mt-1">{{ $user->email ?? $user->username ?? '-' }}</span>
            </div>
        </div>
    </div>

    {{-- App Launcher Grid --}}
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h5 class="fw-bold mb-0">Daftar Aplikasi</h5>
            <small class="text-muted">Pilih modul aplikasi sesuai hak akses yang dimiliki akun Anda.</small>
        </div>
    </div>

    <div class="row g-3">
        @forelse ($apps as $app)
            <div class="col-12 col-md-6 col-xl-4">
                <div class="card h-100 border shadow-sm">
                    <div class="card-body d-flex flex-column p-4">
                        <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-3 d-flex align-items-center justify-content-center bg-light border"
                                     style="width: 46px; height: 46px;">
                                    <i class="{{ $app['icon'] }} fs-5 text-primary"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0">{{ $app['title'] }}</h6>
                                    <small class="text-muted">{{ $app['subtitle'] }}</small>
                                </div>
                            </div>
                            <span class="badge bg-success-subtle text-success border border-success-subtle">
                                <i class="fa-solid fa-check me-1"></i> Tersedia
                            </span>
                        </div>

                        <p class="text-muted fs-7 mb-3 flex-grow-1">
                            {{ $app['description'] }}
                        </p>

                        <div class="d-flex flex-wrap gap-1 mb-3">
                            @foreach ($app['links'] as $link)
                                <a href="{{ $link['url'] }}" class="btn btn-sm btn-outline-primary py-1 px-2 fs-8">
                                    {{ $link['label'] }}
                                </a>
                            @endforeach
                        </div>

                        <div class="pt-2 border-top d-flex justify-content-end">
                            <a href="{{ $app['primary_url'] }}" class="btn btn-sm btn-primary px-3">
                                Buka {{ $app['title'] }} <i class="fa-solid fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border shadow-sm">
                    <div class="card-body p-4 text-center text-muted">
                        <i class="fa-solid fa-lock fs-3 mb-2"></i>
                        <p class="mb-0">Belum ada aplikasi yang diizinkan untuk role akun Anda. Hubungi administrator untuk penambahan akses.</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
