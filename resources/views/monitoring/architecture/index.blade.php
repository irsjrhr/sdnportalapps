@extends('layouts.app')

@php
    $pageTitle = 'Architecture & Database Mapping — Monitoring';
    $currentPage = 'monitoring-architecture';
    $currentModule = 'monitoring';
@endphp

@section('content')
<section class="project-header p-4 bg-white border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div class="project-title-area d-flex align-items-center gap-3">
        <div class="project-icon-badge rounded-3 d-flex align-items-center justify-content-center text-white bg-primary shadow-xs" style="width: 48px; height: 48px;">
            <i class="fa-solid fa-diagram-project fs-4"></i>
        </div>
        <div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <h1 class="project-title h4 fw-extrabold mb-0 text-dark">Architecture &amp; Database Mapping</h1>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-9">Live Auto-Discovery</span>
            </div>
            <span class="text-muted fs-7">Dokumentasi live pemetaan koneksi database per domain, Eloquent Model, relasi Intra/Cross-DB, dan 3-Tier Services Pipeline</span>
        </div>
    </div>
    <div class="d-flex align-items-center gap-2">
        <button type="button" id="btnRefreshArch" class="btn btn-outline-primary px-3 py-2 fw-semibold rounded-3 d-flex align-items-center gap-2 fs-7">
            <i class="fa-solid fa-rotate"></i> Refresh Live Scan
        </button>
    </div>
</section>

<div class="view-wrapper flex-grow-1 p-3 p-md-4 bg-main">
    {{-- Filter Bar (Submit-Only: Cari / Reset) --}}
    <div class="card border rounded-4 shadow-xs bg-white mb-4">
        <div class="card-body p-3 p-md-4">
            <form id="filterArchForm" class="row g-3 align-items-end">
                <div class="col-12 col-md-4 col-xl-3">
                    <label for="filterArchConn" class="form-label fs-9 fw-bold text-uppercase text-muted mb-1">Koneksi Database Domain</label>
                    <select id="filterArchConn" name="connection" class="form-select form-select-sm">
                        <option value="">Semua Koneksi Domain</option>
                        @foreach ($connectionsList as $connName)
                            <option value="{{ $connName }}">{{ $connName }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-5 col-xl-6">
                    <label for="filterArchSearch" class="form-label fs-9 fw-bold text-uppercase text-muted mb-1">Cari Model / Tabel / Service / Relasi</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                        <input type="text" id="filterArchSearch" name="search" class="form-control border-start-0"
                               placeholder="Ketik nama model, tabel, service, atau relasi lalu klik Cari...">
                    </div>
                </div>
                <div class="col-12 col-md-3 col-xl-3 d-flex align-items-center gap-2">
                    <button type="submit" class="btn btn-sm btn-primary fw-semibold px-3 flex-grow-1">
                        <i class="fa-solid fa-magnifying-glass me-1"></i> Cari
                    </button>
                    <button type="button" id="btnResetArchFilter" class="btn btn-sm btn-light border" title="Reset Filter">
                        <i class="fa-solid fa-rotate-left"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Async Container --}}
    <div id="asyncArchContainer">
        <div class="card shadow-sm border rounded-4 p-5 text-center text-muted bg-white">
            <div class="spinner-border spinner-border-sm text-primary mx-auto mb-2" role="status"></div>
            <div class="fs-7">Memindai koneksi database, Eloquent Model, dan Services Pipeline...</div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const archAsyncUrl = "{{ route('monitoring.architecture.async') }}";

    function loadArchAsync() {
        AppApi.loadHtml(archAsyncUrl, {
            connection: $('#filterArchConn').val(),
            search: $('#filterArchSearch').val().trim(),
        }, '#asyncArchContainer');
    }

    $(document).ready(function () {
        loadArchAsync();

        $('#filterArchForm').on('submit', function (e) {
            e.preventDefault();
            loadArchAsync();
        });

        $('#btnResetArchFilter').on('click', function () {
            $('#filterArchConn').val('');
            $('#filterArchSearch').val('');
            loadArchAsync();
        });

        $('#btnRefreshArch').on('click', function () {
            loadArchAsync();
        });
    });
</script>
@endpush
