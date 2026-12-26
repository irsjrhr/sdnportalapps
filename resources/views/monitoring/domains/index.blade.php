@extends('layouts.app')

@php
    $pageTitle = 'Project Domains & SSL Certificates - Syncboard';
    $currentPage = 'monitoring-domains';
    $currentModule = 'monitoring';
@endphp

@section('content')
<section class="project-header p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div class="project-title-area d-flex align-items-center gap-3">
        <div class="project-icon-badge rounded-3 d-flex align-items-center justify-content-center text-white bg-primary">
            <i class="fa-solid fa-globe fs-4"></i>
        </div>
        <div>
            <h1 class="project-title h3 fw-extrabold mb-0">Project Domains &amp; SSL Certificates</h1>
            <span class="text-muted fs-7">Kelola registry FQDN, relasi proyek workspace, status ping, dan masa berlaku sertifikat TLS/SSL</span>
        </div>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
        <div class="input-group" style="width: 220px;">
            <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-muted fs-8"></i></span>
            <input type="text" id="filterDomainSearch" class="form-control fs-7" placeholder="Cari FQDN / label...">
        </div>
        <button type="button" id="btnSyncWorkspaceDomains" class="btn btn-outline-primary fs-7 rounded-3 fw-semibold px-3 py-2 d-flex align-items-center gap-2">
            <i class="fa-solid fa-arrows-rotate"></i> Sync dari Workspace
        </button>
        @can('monitoring.domains.create')
            <button type="button" class="btn btn-primary fs-7 rounded-3 fw-semibold px-3 py-2 d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#addDomainModal">
                <i class="fa-solid fa-plus"></i> Tambah Domain
            </button>
        @endcan
    </div>
</section>

<div class="view-wrapper flex-grow-1 p-4">
    @include('monitoring.partials.domain-selector', ['domains' => $domains, 'showScanSsl' => true])

    <div id="monitoringDomainsAsyncContainer">
        <div class="card shadow-sm border rounded-4 p-5 text-center text-muted bg-white">
            <div class="spinner-border spinner-border-sm text-primary mx-auto mb-2" role="status"></div>
            <div class="fs-7">Memuat daftar Domain &amp; SSL...</div>
        </div>
    </div>
</div>

<!-- Modal: View SSL Certificate Details -->
<div class="modal fade" id="certDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-bottom px-4 py-3">
                <h5 class="modal-title fw-bold mb-0"><i class="fa-solid fa-shield-halved text-success me-2"></i>SSL Certificate Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 d-flex flex-column gap-2 fs-7">
                <div class="d-flex justify-content-between"><span class="text-muted">FQDN</span><span class="fw-bold font-monospace" id="certFqdn">-</span></div>
                <div class="d-flex justify-content-between"><span class="text-muted">Issuer</span><span class="fw-semibold" id="certIssuer">-</span></div>
                <div class="d-flex justify-content-between"><span class="text-muted">TLS Version</span><span class="badge bg-success-subtle text-success" id="certTls">-</span></div>
                <div class="d-flex justify-content-between"><span class="text-muted">Expires At</span><span class="font-monospace" id="certExpires">-</span></div>
                <div class="d-flex justify-content-between"><span class="text-muted">Gateway / WAF</span><span id="certGateway">-</span></div>
            </div>
        </div>
    </div>
</div>

@can('monitoring.domains.create')
    <div class="modal fade" id="addDomainModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <div class="modal-header border-bottom px-4 py-3">
                    <h5 class="modal-title fw-bold mb-0">Tambah Project Domain</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="addDomainForm" action="{{ route('monitoring.domains.store') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4 d-flex flex-column gap-3">
                        <div>
                            <label class="form-label fs-7 fw-semibold">FQDN <span class="text-danger">*</span></label>
                            <input type="text" name="fqdn" class="form-control fs-7 font-monospace" placeholder="api.sdn.internal" required>
                        </div>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label fs-7 fw-semibold">Label Aplikasi</label>
                                <input type="text" name="app_label" class="form-control fs-7" placeholder="Portal SDN">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fs-7 fw-semibold">Source Project Code (Opsional)</label>
                                <input type="text" name="source_project_code" class="form-control fs-7 font-monospace" placeholder="mis. PRJ-KBP">
                            </div>
                        </div>
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label class="form-label fs-7 fw-semibold">Environment</label>
                                <select name="environment" class="form-select fs-7">
                                    <option value="Production">Production</option>
                                    <option value="Staging">Staging</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fs-7 fw-semibold">TLS Version</label>
                                <input type="text" name="tls_version" class="form-control fs-7" value="TLS 1.3">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fs-7 fw-semibold">SSL Expired</label>
                                <input type="date" name="ssl_expires_at" class="form-control fs-7" value="{{ now()->addDays(90)->toDateString() }}">
                            </div>
                        </div>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label fs-7 fw-semibold">Gateway</label>
                                <input type="text" name="gateway_type" class="form-control fs-7" value="Nginx Ingress">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fs-7 fw-semibold">SSL Issuer</label>
                                <input type="text" name="ssl_issuer" class="form-control fs-7" value="Let's Encrypt R3">
                            </div>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="waf_enabled" value="1" id="addDomWaf" checked>
                            <label class="form-check-label fs-7 fw-semibold" for="addDomWaf">WAF Aktif</label>
                        </div>
                    </div>
                    <div class="modal-footer border-top px-4 py-3">
                        <button type="button" class="btn btn-light border rounded-3 fs-7" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-4 fs-7 fw-semibold rounded-3">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endcan

@can('monitoring.domains.update')
    <div class="modal fade" id="editDomainModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <div class="modal-header border-bottom px-4 py-3">
                    <h5 class="modal-title fw-bold mb-0">Edit Project Domain</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editDomainForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body p-4 d-flex flex-column gap-3">
                        <div>
                            <label class="form-label fs-7 fw-semibold">FQDN <span class="text-danger">*</span></label>
                            <input type="text" name="fqdn" id="editDomFqdn" class="form-control fs-7 font-monospace" required>
                        </div>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label fs-7 fw-semibold">Label Aplikasi</label>
                                <input type="text" name="app_label" id="editDomLabel" class="form-control fs-7">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fs-7 fw-semibold">Source Project Code</label>
                                <input type="text" name="source_project_code" id="editDomSourceCode" class="form-control fs-7 font-monospace">
                            </div>
                        </div>
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label class="form-label fs-7 fw-semibold">Status Node</label>
                                <select name="node_status" id="editDomStatus" class="form-select fs-7">
                                    <option value="online">Online</option>
                                    <option value="degraded">Degraded</option>
                                    <option value="offline">Offline</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fs-7 fw-semibold">TLS Version</label>
                                <input type="text" name="tls_version" id="editDomTls" class="form-control fs-7">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fs-7 fw-semibold">SSL Expired</label>
                                <input type="date" name="ssl_expires_at" id="editDomExpires" class="form-control fs-7">
                            </div>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="waf_enabled" value="1" id="editDomWaf">
                            <label class="form-check-label fs-7 fw-semibold" for="editDomWaf">WAF Aktif</label>
                        </div>
                    </div>
                    <div class="modal-footer border-top px-4 py-3">
                        <button type="button" class="btn btn-light border rounded-3 fs-7" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-4 fs-7 fw-semibold rounded-3">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endcan

<!-- Modal: Delete Domain Impact Analysis -->
<div class="modal fade" id="deleteDomainImpactModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-bottom px-4 py-3 bg-danger-subtle">
                <h5 class="modal-title fw-bold mb-0 text-danger">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i>Analisis Resiko Hapus Domain
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p class="fs-7 text-dark mb-3">
                    Menghapus domain <strong id="delDomImpactFqdn" class="font-monospace"></strong> akan ikut menghapus seluruh resource terkait di bawah ini:
                </p>
                <ul class="list-group list-group-flush border rounded-3 fs-7 mb-3">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="fa-solid fa-server text-primary me-2"></i>Server Nodes (<code>monitoring_servers</code>)</span>
                        <span class="badge bg-danger rounded-pill font-monospace" id="delDomImpServers">0</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="fa-solid fa-database text-warning me-2"></i>Database Tables (<code>monitoring_databases</code>)</span>
                        <span class="badge bg-danger rounded-pill font-monospace" id="delDomImpDatabases">0</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="fa-solid fa-wave-square text-info me-2"></i>Traffic Endpoints (<code>monitoring_traffic_endpoints</code>)</span>
                        <span class="badge bg-danger rounded-pill font-monospace" id="delDomImpEndpoints">0</span>
                    </li>
                </ul>
                <div class="alert alert-warning rounded-3 fs-8 mb-0 py-2">
                    <i class="fa-solid fa-circle-info me-1"></i> Penghapusan bersifat permanen (Hard Delete) dan tetap tercatat di <code>log_models</code>.
                </div>
            </div>
            <div class="modal-footer border-top px-4 py-3">
                <button type="button" class="btn btn-light border rounded-3 fs-7" data-bs-dismiss="modal">Batal</button>
                <form id="confirmDeleteDomainForm" method="POST" class="m-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger px-4 fs-7 fw-semibold rounded-3">
                        <i class="fa-solid fa-trash me-1"></i> Ya, Hapus Domain &amp; Child
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Modal Ping Domain Progress & Result --}}
<div class="modal fade" id="pingDomainProgressModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-bottom px-4 py-3">
                <h5 class="modal-title fw-bold mb-0"><i class="fa-solid fa-satellite-dish text-primary me-2"></i>Monitoring Ping Domain</h5>
                <button type="button" class="btn-close" id="pingModalHeaderClose" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex align-items-center justify-content-between rounded-3 border bg-light p-3 mb-3">
                    <div>
                        <div class="fs-8 text-uppercase fw-bold text-muted">Target Domain</div>
                        <div class="fw-bold font-monospace text-dark fs-6" id="pingModalFqdn">-</div>
                    </div>
                    <div class="text-end">
                        <div class="fs-8 text-uppercase fw-bold text-muted">Elapsed</div>
                        <div class="fw-bold font-monospace text-primary fs-6" id="pingModalElapsed">0.0s</div>
                    </div>
                </div>

                <div class="progress mb-3" style="height: 8px;">
                    <div id="pingModalProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" style="width: 100%"></div>
                </div>

                <div id="pingModalStatusBox" class="d-flex align-items-start gap-3 rounded-3 border p-3 bg-white">
                    <div id="pingModalStatusIcon" class="pt-1">
                        <span class="spinner-border spinner-border-sm text-primary" role="status"></span>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold text-dark fs-7" id="pingModalStatusTitle">Mengirim probe koneksi ke server...</div>
                        <div class="text-muted fs-8 mt-1" id="pingModalStatusDetail">Menunggu respons socket &amp; pengukuran latency.</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top px-4 py-3">
                <button type="button" id="pingModalCloseBtn" class="btn btn-light border rounded-3 fs-7 px-4" data-bs-dismiss="modal" disabled>Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal WHOIS / RDAP Inspector --}}
<div class="modal fade" id="whoisDomainModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-bottom px-4 py-3">
                <div>
                    <h5 class="modal-title fw-bold mb-0"><i class="fa-solid fa-address-card text-info me-2"></i>WHOIS / RDAP Domain Inspector</h5>
                    <div class="fs-8 text-muted font-monospace" id="whoisModalTargetFqdn">-</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div id="whoisLoadingBox" class="text-center py-4 d-none">
                    <div class="spinner-border text-info mb-2" role="status"></div>
                    <div class="fw-semibold fs-7 text-dark">Mengambil data WHOIS / RDAP dari Registry resmi...</div>
                    <div class="fs-8 text-muted">Menghubungi PANDI / RDAP Bootstrap / WHOIS Port 43</div>
                </div>

                <div id="whoisErrorBox" class="alert alert-danger rounded-3 fs-7 d-none mb-0"></div>

                <div id="whoisContentBox" class="d-none">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="rounded-3 border bg-light p-3 h-100 fs-7">
                                <div class="fs-8 fw-bold text-uppercase text-muted mb-2">Identitas &amp; Registrar</div>
                                <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Domain Name</span><span class="fw-bold font-monospace text-dark" id="wDomainName">-</span></div>
                                <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Registry ID</span><span class="font-monospace" id="wRegistryId">-</span></div>
                                <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Registrar</span><span class="fw-semibold text-end" id="wRegistrar">-</span></div>
                                <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Registrar URL</span><span class="font-monospace fs-8 text-end" id="wRegistrarUrl">-</span></div>
                                <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">IANA ID</span><span class="font-monospace" id="wIanaId">-</span></div>
                                <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Abuse Email</span><span class="font-monospace fs-8" id="wAbuseEmail">-</span></div>
                                <div class="d-flex justify-content-between pt-1"><span class="text-muted">Abuse Phone</span><span class="font-monospace fs-8" id="wAbusePhone">-</span></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="rounded-3 border bg-light p-3 h-100 fs-7">
                                <div class="fs-8 fw-bold text-uppercase text-muted mb-2">Tanggal, Status &amp; DNSSEC</div>
                                <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Creation Date</span><span class="font-monospace" id="wCreatedAt">-</span></div>
                                <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Updated Date</span><span class="font-monospace" id="wUpdatedAt">-</span></div>
                                <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Registry Expiry</span><span class="fw-bold font-monospace text-primary" id="wExpiresAt">-</span></div>
                                <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">DNSSEC</span><span class="badge bg-secondary-subtle text-dark border font-monospace" id="wDnssec">-</span></div>
                                <div class="py-1 border-bottom">
                                    <div class="text-muted mb-1">Domain Status</div>
                                    <div class="font-monospace fs-8 text-dark" id="wStatus">-</div>
                                </div>
                                <div class="pt-1">
                                    <div class="text-muted mb-1">Name Servers</div>
                                    <div id="wNameservers" class="d-flex flex-wrap gap-1">-</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fs-8 text-muted">Last WHOIS Sync: <strong id="wSyncedAt">-</strong></span>
                        <button class="btn btn-sm btn-link text-decoration-none p-0 fs-8" type="button" data-bs-toggle="collapse" data-bs-target="#whoisRawCollapse">
                            <i class="fa-solid fa-code me-1"></i>Toggle Raw WHOIS / RDAP
                        </button>
                    </div>
                    <div class="collapse" id="whoisRawCollapse">
                        <pre id="whoisRawOutput" class="bg-dark text-light rounded-3 p-3 fs-8 font-monospace mb-0" style="max-height: 240px; overflow: auto;"></pre>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top px-4 py-3 d-flex justify-content-between">
                <button type="button" id="btnRefreshWhoisLive" class="btn btn-info text-white fw-semibold rounded-3 fs-7 px-3">
                    <i class="fa-solid fa-arrows-rotate me-1"></i> Refresh WHOIS Live
                </button>
                <button type="button" class="btn btn-light border rounded-3 fs-7 px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
$(function () {
    const asyncUrl = "{{ route('monitoring.domains.async') }}";

    function loadDomainsAsync() {
        const slug = $('#projectDomainSelect').val() || 'all';
        const label = $('#projectDomainSelect option:selected').text().trim();
        $('#currentActiveDomainBadge').html('<i class="fa-solid fa-globe text-primary me-1"></i> ' + label);
        AppApi.loadHtml(asyncUrl, {
            domain_slug: slug,
            search: $('#filterDomainSearch').val() || ''
        }, '#monitoringDomainsAsyncContainer');
    }

    loadDomainsAsync();

    let timer = null;
    $('#filterDomainSearch').on('input', function () {
        clearTimeout(timer);
        timer = setTimeout(loadDomainsAsync, 300);
    });
    $('#projectDomainSelect').on('change', loadDomainsAsync);

    AppApi.bindCrud({
        addForm: '#addDomainForm',
        addModal: '#addDomainModal',
        editForm: '#editDomainForm',
        editModal: '#editDomainModal',
        onReload: loadDomainsAsync
    });

    $(document).on('click', '.btn-edit-domain', function () {
        const btn = $(this);
        $('#editDomainForm').attr('action', "{{ url('monitoring/api-data/domains') }}/" + btn.data('id'));
        $('#editDomFqdn').val(btn.data('fqdn'));
        $('#editDomLabel').val(btn.data('label') || '');
        $('#editDomSourceCode').val(btn.data('source-code') || '');
        $('#editDomStatus').val(btn.data('status'));
        $('#editDomTls').val(btn.data('tls'));
        $('#editDomExpires').val(btn.data('expires') || '');
        $('#editDomWaf').prop('checked', Boolean(Number(btn.data('waf'))));
    });

    $(document).on('click', '.btn-view-cert', function () {
        const btn = $(this);
        $('#certFqdn').text(btn.data('fqdn'));
        $('#certIssuer').text(btn.data('issuer') || '-');
        $('#certTls').text(btn.data('tls') || 'TLS 1.3');
        $('#certExpires').text(btn.data('expires') || '-');
        $('#certGateway').text((btn.data('gateway') || '-') + (Number(btn.data('waf')) ? ' (WAF ON)' : ''));
    });

    let activeWhoisDomainId = null;

    function populateWhoisModal(w) {
        $('#wDomainName').text(w.whois_domain || '-');
        $('#wRegistryId').text(w.whois_registry_id || '-');
        $('#wRegistrar').text(w.whois_registrar || '-');
        $('#wRegistrarUrl').text(w.whois_registrar_url || '-');
        $('#wIanaId').text(w.whois_iana_id || '-');
        $('#wAbuseEmail').text(w.whois_abuse_email || '-');
        $('#wAbusePhone').text(w.whois_abuse_phone || '-');
        $('#wCreatedAt').text(w.whois_created_at_fmt || '-');
        $('#wUpdatedAt').text(w.whois_updated_at_fmt || '-');
        $('#wExpiresAt').text(w.whois_expires_at_fmt || '-');
        $('#wDnssec').text(w.whois_dnssec || '-');
        $('#wStatus').text(w.whois_status || '-');
        $('#wSyncedAt').text(w.whois_synced_at_fmt || '-');
        $('#whoisRawOutput').text(w.whois_raw || '-');

        const $nsWrap = $('#wNameservers').empty();
        const nsList = Array.isArray(w.whois_nameservers) ? w.whois_nameservers : [];
        if (nsList.length === 0) {
            $nsWrap.text('-');
        } else {
            nsList.forEach(ns => {
                $nsWrap.append($('<span class="badge bg-white text-dark border font-monospace fs-9"></span>').text(ns));
            });
        }

        $('#whoisLoadingBox').addClass('d-none');
        $('#whoisErrorBox').addClass('d-none');
        $('#whoisContentBox').removeClass('d-none');
    }

    function runWhoisLive(id) {
        if (!id) return;
        const $refreshBtn = $('#btnRefreshWhoisLive');
        const origBtnHtml = $refreshBtn.html();
        $refreshBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Fetching...');
        $('#whoisErrorBox').addClass('d-none');
        $('#whoisContentBox').addClass('d-none');
        $('#whoisLoadingBox').removeClass('d-none');

        $.ajax({
            url: "{{ url('monitoring/api-data/domains') }}/" + id + "/whois",
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: (res) => {
                const whois = res?.data?.whois;
                if (whois) {
                    populateWhoisModal(whois);
                }
                loadDomainsAsync();
                if (window.showAppToast) window.showAppToast(res.message || 'WHOIS berhasil diperbarui.', 'success');
            },
            error: (xhr) => {
                const msg = xhr.responseJSON?.message || 'Gagal mengambil data WHOIS.';
                $('#whoisLoadingBox').addClass('d-none');
                $('#whoisErrorBox').text(msg).removeClass('d-none');
                if (window.showAppToast) window.showAppToast(msg, 'danger');
            },
            complete: () => {
                $refreshBtn.prop('disabled', false).html(origBtnHtml);
            }
        });
    }

    $(document).on('click', '.btn-whois-domain', function () {
        const $btn = $(this);
        activeWhoisDomainId = $btn.data('id');
        const fqdn = $btn.data('fqdn') || ('Domain #' + activeWhoisDomainId);
        const cachedRaw = $btn.attr('data-whois');
        let cached = null;
        try { cached = cachedRaw ? JSON.parse(cachedRaw) : null; } catch (e) { cached = null; }

        $('#whoisModalTargetFqdn').text(fqdn);
        const modalEl = document.getElementById('whoisDomainModal');
        if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();

        if (cached && cached.whois_domain) {
            populateWhoisModal(cached);
        } else {
            runWhoisLive(activeWhoisDomainId);
        }
    });

    $('#btnRefreshWhoisLive').on('click', function () {
        runWhoisLive(activeWhoisDomainId);
    });

    let pingElapsedTimer = null;

    $(document).on('click', '.btn-ping-domain', function () {
        const $btn = $(this);
        const id = $btn.data('id');
        const fqdn = $btn.data('fqdn') || ('Domain #' + id);
        const origHtml = $btn.html();

        const modalEl = document.getElementById('pingDomainProgressModal');
        const modal = modalEl ? bootstrap.Modal.getOrCreateInstance(modalEl, { backdrop: 'static', keyboard: false }) : null;

        $('#pingModalFqdn').text(fqdn);
        $('#pingModalElapsed').text('0.0s');
        $('#pingModalProgressBar')
            .removeClass('bg-success bg-danger')
            .addClass('progress-bar-striped progress-bar-animated bg-primary');
        $('#pingModalStatusIcon').html('<span class="spinner-border spinner-border-sm text-primary" role="status"></span>');
        $('#pingModalStatusTitle').text('Mengirim probe koneksi ke server...');
        $('#pingModalStatusDetail').text('Menunggu respons socket & pengukuran latency.');
        $('#pingModalCloseBtn').prop('disabled', true);
        $('#pingModalHeaderClose').prop('disabled', true);

        if (modal) modal.show();

        const startedAt = Date.now();
        clearInterval(pingElapsedTimer);
        pingElapsedTimer = setInterval(() => {
            const sec = ((Date.now() - startedAt) / 1000).toFixed(1);
            $('#pingModalElapsed').text(sec + 's');
        }, 100);

        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');

        $.ajax({
            url: "{{ url('monitoring/api-data/domains') }}/" + id + "/ping",
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: (res) => {
                clearInterval(pingElapsedTimer);
                const totalSec = ((Date.now() - startedAt) / 1000).toFixed(2);
                $('#pingModalElapsed').text(totalSec + 's');
                $('#pingModalProgressBar')
                    .removeClass('progress-bar-striped progress-bar-animated bg-primary bg-danger')
                    .addClass('bg-success');
                $('#pingModalStatusIcon').html('<i class="fa-solid fa-circle-check text-success fs-5"></i>');
                $('#pingModalStatusTitle').text('Ping Selesai');
                $('#pingModalStatusDetail').text(res.message || 'Domain berhasil di-ping.');
                loadDomainsAsync();
                if (window.showAppToast) window.showAppToast(res.message || 'Ping selesai.', 'success');
            },
            error: (xhr) => {
                clearInterval(pingElapsedTimer);
                const totalSec = ((Date.now() - startedAt) / 1000).toFixed(2);
                const errMsg = xhr.responseJSON?.message || 'Ping gagal atau host tidak terjangkau.';
                $('#pingModalElapsed').text(totalSec + 's');
                $('#pingModalProgressBar')
                    .removeClass('progress-bar-striped progress-bar-animated bg-primary bg-success')
                    .addClass('bg-danger');
                $('#pingModalStatusIcon').html('<i class="fa-solid fa-circle-xmark text-danger fs-5"></i>');
                $('#pingModalStatusTitle').text('Ping Gagal / Unreachable');
                $('#pingModalStatusDetail').text(errMsg);
                loadDomainsAsync();
                if (window.showAppToast) window.showAppToast(errMsg, 'danger');
            },
            complete: () => {
                $btn.prop('disabled', false).html(origHtml);
                $('#pingModalCloseBtn').prop('disabled', false);
                $('#pingModalHeaderClose').prop('disabled', false);
            }
        });
    });

    $('#btnScanAllSsl').on('click', function () {
        $.ajax({
            url: "{{ route('monitoring.domains.scan-ssl') }}",
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: (res) => {
                loadDomainsAsync();
                if (window.showAppToast) window.showAppToast(res.message || 'Scan SSL selesai.', 'success');
            },
            error: (xhr) => {
                if (window.showAppToast) window.showAppToast(xhr.responseJSON?.message || 'Scan SSL gagal.', 'danger');
            }
        });
    });

    $('#btnSyncWorkspaceDomains').on('click', function () {
        $.ajax({
            url: "{{ route('monitoring.sync-workspace') }}",
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: (res) => {
                loadDomainsAsync();
                if (window.showAppToast) window.showAppToast(res.message || 'Sinkronisasi berhasil.', 'success');
            },
            error: (xhr) => {
                if (window.showAppToast) window.showAppToast(xhr.responseJSON?.message || 'Sinkronisasi gagal.', 'danger');
            }
        });
    });

    $(document).on('click', '.btn-delete-domain-impact', function () {
        const btn = $(this);
        const id = btn.data('id');
        const fqdn = btn.data('fqdn');

        $('#delDomImpactFqdn').text(fqdn || '-');
        $('#delDomImpServers').text('...');
        $('#delDomImpDatabases').text('...');
        $('#delDomImpEndpoints').text('...');
        $('#confirmDeleteDomainForm').attr('action', "{{ url('monitoring/api-data/domains') }}/" + id);

        const modalEl = document.getElementById('deleteDomainImpactModal');
        bootstrap.Modal.getOrCreateInstance(modalEl).show();

        $.get("{{ url('monitoring/api-data/domains') }}/" + id + "/delete-impact")
            .done((res) => {
                const imp = res?.data?.impact || {};
                $('#delDomImpServers').text(imp.servers ?? 0);
                $('#delDomImpDatabases').text(imp.databases ?? 0);
                $('#delDomImpEndpoints').text(imp.traffic_endpoints ?? 0);
            });
    });

    $(document).on('submit', '#confirmDeleteDomainForm', function (e) {
        e.preventDefault();
        const form = $(this);
        if (form.data('submitting')) {
            return;
        }
        form.data('submitting', true);
        const submitBtn = form.find('button[type="submit"]');
        submitBtn.prop('disabled', true);

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: (res) => {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('deleteDomainImpactModal')).hide();
                $('#projectDomainSelect').val('all');
                loadDomainsAsync();
                if (window.showAppToast) window.showAppToast(res.message || 'Domain dan child resource berhasil dihapus.', 'success');
            },
            error: (xhr) => {
                if (window.showAppToast) window.showAppToast(xhr.responseJSON?.message || 'Gagal menghapus domain.', 'danger');
            },
            complete: () => {
                form.data('submitting', false);
                submitBtn.prop('disabled', false);
            }
        });
    });

    $(document).on('submit', '.form-monitoring-action', function (e) {
        e.preventDefault();
        const form = $(this);
        const msg = form.data('confirm') || 'Lanjutkan aksi ini?';
        const title = form.data('title') || 'Konfirmasi';
        const confirmText = form.data('confirm-text') || 'Ya, Lanjutkan';

        const exec = () => $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: (res) => {
                loadDomainsAsync();
                if (window.showAppToast) window.showAppToast(res.message || 'Berhasil diproses.', 'success');
            },
            error: (xhr) => {
                if (window.showAppToast) window.showAppToast(xhr.responseJSON?.message || 'Gagal memproses.', 'danger');
            }
        });

        if (typeof window.appConfirm === 'function') {
            window.appConfirm(msg, { title: title, confirmText: confirmText }).then((ok) => { if (ok) exec(); });
        } else if (confirm(msg)) {
            exec();
        }
    });
});
</script>
@endpush
