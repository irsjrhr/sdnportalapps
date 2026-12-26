@extends('layouts.app')

@php
    $pageTitle = 'Network & Infrastructure Dashboard - Monitoring';
    $currentPage = 'monitoring-network-dashboard';
    $currentModule = 'monitoring';
@endphp

@section('content')
<section class="project-header p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div class="project-title-area d-flex align-items-center gap-3">
        <div class="project-icon-badge rounded-3 d-flex align-items-center justify-content-center text-white bg-info">
            <i class="fa-solid fa-network-wired fs-4"></i>
        </div>
        <div>
            <h1 class="project-title h3 fw-extrabold mb-0">Network &amp; Infrastructure Dashboard</h1>
            <span class="text-muted fs-7">Ringkasan terpadu server nodes, endpoint API traffic, domain latency, sertifikat SSL, dan WHOIS</span>
        </div>
    </div>
    <div class="d-flex align-items-center gap-2">
        <button type="button" id="btnRefreshNetworkDashboard" class="btn btn-outline-secondary px-3 py-2 fw-semibold rounded-3 d-flex align-items-center gap-2 fs-7">
            <i class="fa-solid fa-rotate"></i> Refresh
        </button>
        @can('monitoring.domains.view')
            <a href="{{ route('monitoring.domains') }}" class="btn btn-primary px-3 py-2 fw-semibold rounded-3 d-flex align-items-center gap-2 fs-7">
                <i class="fa-solid fa-globe"></i> Domains &amp; SSL
            </a>
        @endcan
    </div>
</section>

<div class="view-wrapper flex-grow-1 p-4">
    @include('monitoring.partials.domain-selector', ['domains' => $domains])

    <div id="networkDashboardAsyncContainer">
        <div class="card shadow-sm border rounded-4 p-5 text-center text-muted bg-white">
            <div class="spinner-border spinner-border-sm text-primary mx-auto mb-2" role="status"></div>
            <div class="fs-7">Memuat data Network &amp; Infrastructure Dashboard...</div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
$(function () {
    const asyncUrl = "{{ route('monitoring.network.dashboard.async') }}";

    function loadNetworkDashboardAsync() {
        const slug = $('#projectDomainSelect').val() || 'all';
        const label = $('#projectDomainSelect option:selected').text().trim();
        $('#currentActiveDomainBadge').html('<i class="fa-solid fa-globe text-primary me-1"></i> ' + label);
        AppApi.loadHtml(asyncUrl, { domain_slug: slug }, '#networkDashboardAsyncContainer');
    }

    loadNetworkDashboardAsync();
    $('#projectDomainSelect').on('change', loadNetworkDashboardAsync);
    $('#btnRefreshNetworkDashboard').on('click', loadNetworkDashboardAsync);
});
</script>
@endpush
