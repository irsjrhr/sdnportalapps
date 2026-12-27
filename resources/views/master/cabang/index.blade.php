@extends('layouts.app')

@php
    $pageTitle = 'Master Cabang - Syncboard';
    $currentPage = 'cabang';
    $currentModule = 'master';
@endphp

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
@endpush

@section('content')
<section class="project-header p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div class="project-title-area d-flex align-items-center gap-3">
        <div class="project-icon-badge rounded-3 d-flex align-items-center justify-content-center text-white bg-primary">
            <i class="fa-solid fa-building fs-4"></i>
        </div>
        <div>
            <h1 class="project-title h3 fw-extrabold mb-0">Master Cabang</h1>
            <span class="text-muted fs-7">Kelola daftar kantor pusat dan cabang operasional perusahaan</span>
        </div>
    </div>
    @can('master.cabang.create')
        <button type="button" class="btn btn-primary btn-sm rounded-3 px-3" data-bs-toggle="modal" data-bs-target="#cabangModal" id="btnAddCabang">
            <i class="fa-solid fa-plus me-1"></i> Tambah Cabang
        </button>
    @endcan
</section>

<div class="view-wrapper flex-grow-1 p-4">
    <div class="card shadow-sm border rounded-4 bg-white p-4">
        <form id="filterCabangForm" class="row g-2 align-items-center mb-3">
            <div class="col-12 col-md-5">
                <input type="text" class="form-control form-control-sm" id="filterSearch" placeholder="Cari kode, nama, atau alamat cabang...">
            </div>
            <div class="col-auto">
                <select class="form-select form-select-sm" id="filterPerPage">
                    <option value="10">10 / hal</option>
                    <option value="25">25 / hal</option>
                    <option value="50">50 / hal</option>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-sm btn-primary px-3"><i class="fa-solid fa-magnifying-glass me-1"></i> Cari</button>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="btnResetFilter">Reset</button>
            </div>
        </form>

        <div id="cabangTableContainer">
            <div class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Memuat data...</div>
        </div>
    </div>
</div>

<!-- Modal Add/Edit Cabang -->
<div class="modal fade" id="cabangModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <form class="modal-content rounded-4 border-0 shadow-lg overflow-hidden" id="cabangForm">
            <div class="modal-header border-bottom bg-white px-4 py-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-primary text-white d-flex align-items-center justify-content-center shadow-sm" style="width: 42px; height: 42px;">
                        <i class="fa-solid fa-building fs-5"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="cabangModalTitle">Tambah Cabang</h5>
                        <small class="text-muted" id="cabangModalSubtitle">Atur identitas cabang, koordinat geo lokasi, dan radius geofence</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body bg-light p-4">
                <input type="hidden" id="cabangEditMode" value="create">
                <div class="row g-4">
                    <!-- Kolom Kiri: Form Data Cabang -->
                    <div class="col-12 col-lg-5">
                        <div class="card border rounded-4 shadow-sm h-100">
                            <div class="card-body p-3 p-md-4">
                                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                                    <span class="badge bg-primary-subtle text-primary rounded-circle p-2"><i class="fa-solid fa-circle-info"></i></span>
                                    <h6 class="fw-bold mb-0 text-dark">Informasi Cabang</h6>
                                </div>
                                <div class="row g-3">
                                    <div class="col-12 col-md-4">
                                        <label class="form-label fs-7 fw-bold">Kode <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-sm fs-7 text-uppercase" name="kode_cabang" id="fKodeCabang" maxlength="10" placeholder="PST" required>
                                    </div>
                                    <div class="col-12 col-md-8">
                                        <label class="form-label fs-7 fw-bold">Nama Cabang <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-sm fs-7" name="nama_cabang" id="fNamaCabang" maxlength="100" placeholder="Kantor Pusat" required>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label class="form-label fs-7 fw-bold">Telepon</label>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-phone"></i></span>
                                            <input type="text" class="form-control fs-7" name="telepon_cabang" id="fTeleponCabang" maxlength="20" placeholder="021-5550100">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label class="form-label fs-7 fw-bold">Radius Geofence (m)</label>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-bullseye"></i></span>
                                            <input type="number" class="form-control fs-7" name="radius_cabang" id="fRadiusCabang" value="100" min="0" max="32767">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label class="form-label fs-7 fw-bold">Latitude (<code>lat</code>)</label>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-location-dot"></i></span>
                                            <input type="text" class="form-control fs-7 font-monospace" name="lat" id="fLatCabang" maxlength="30" placeholder="-6.200000">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label class="form-label fs-7 fw-bold">Longitude (<code>long</code>)</label>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-location-crosshairs"></i></span>
                                            <input type="text" class="form-control fs-7 font-monospace" name="long" id="fLongCabang" maxlength="30" placeholder="106.816666">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fs-7 fw-bold">Alamat Lengkap</label>
                                        <textarea class="form-control form-control-sm fs-7" name="alamat_cabang" id="fAlamatCabang" rows="3" maxlength="255" placeholder="Jl. Raya Utama No. 1..."></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Geo Map Leaflet -->
                    <div class="col-12 col-lg-7">
                        <div class="card border rounded-4 shadow-sm h-100">
                            <div class="card-body p-3 p-md-4 d-flex flex-column">
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-2 border-bottom">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge bg-success-subtle text-success rounded-circle p-2"><i class="fa-solid fa-map-location-dot"></i></span>
                                        <div>
                                            <h6 class="fw-bold mb-0 text-dark">Geo Map &amp; Radius Picker (Leaflet)</h6>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-outline-primary btn-sm rounded-3 fs-8" id="btnUseCurrentGps">
                                        <i class="fa-solid fa-crosshairs me-1"></i> Lokasi Saya (GPS)
                                    </button>
                                </div>
                                <div id="cabangMap" class="rounded-3 border flex-grow-1" style="min-height: 320px; width: 100%; z-index: 1;"></div>
                                <div class="d-flex align-items-center justify-content-between mt-2 fs-8 text-muted">
                                    <span><i class="fa-regular fa-hand-pointer me-1"></i> Klik peta / drag marker untuk menentukan titik cabang.</span>
                                    <span id="cabangMapCoordBadge" class="badge bg-light text-dark border font-monospace">-6.200000, 106.816666</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer border-top bg-white px-4 py-3">
                <button type="button" class="btn btn-light border btn-sm rounded-3 px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm rounded-3 px-4 shadow-sm">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Cabang
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Preview Geo Map Cabang -->
<div class="modal fade" id="cabangViewMapModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
            <div class="modal-header border-bottom bg-white px-4 py-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-success text-white d-flex align-items-center justify-content-center shadow-sm" style="width: 38px; height: 38px;">
                        <i class="fa-solid fa-map-location-dot"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="viewMapTitle">Lokasi Cabang</h5>
                        <small class="text-muted font-monospace" id="viewMapCoords">-</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-3 bg-light">
                <div id="cabangViewMapCanvas" class="rounded-3 border" style="height: 360px; width: 100%; z-index: 1;"></div>
            </div>
            <div class="modal-footer border-top bg-white px-4 py-2 d-flex justify-content-between">
                <span class="text-muted fs-8" id="viewMapAlamat">-</span>
                <button type="button" class="btn btn-light border btn-sm rounded-3 px-3" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const asyncUrl = "{{ route('master.cabang.async') }}";
    const storeUrl = "{{ route('master.cabang.store') }}";
    const updateBaseUrl = "{{ url('/master/api-data/cabang') }}";
    const $container = $('#cabangTableContainer');

    // Leaflet Map State
    const DEFAULT_LAT = -6.200000;
    const DEFAULT_LNG = 106.816666;
    let mapInstance = null;
    let mapMarker = null;
    let mapCircle = null;

    function getLatLngFromInputs() {
        const lat = parseFloat(String($('#fLatCabang').val() || '').trim());
        const lng = parseFloat(String($('#fLongCabang').val() || '').trim());
        if (!Number.isNaN(lat) && !Number.isNaN(lng)) {
            return { lat, lng };
        }
        return null;
    }

    function updateMapPosition(lat, lng, centerMap = true) {
        const radius = Math.max(0, parseInt($('#fRadiusCabang').val() || '100', 10));
        $('#fLatCabang').val(lat.toFixed(6));
        $('#fLongCabang').val(lng.toFixed(6));
        $('#cabangMapCoordBadge').text(`${lat.toFixed(6)}, ${lng.toFixed(6)}`);

        if (!mapInstance) return;
        mapMarker.setLatLng([lat, lng]);
        mapCircle.setLatLng([lat, lng]).setRadius(radius);
        if (centerMap) {
            mapInstance.setView([lat, lng], Math.max(mapInstance.getZoom(), 15));
        }
    }

    function initOrRefreshMap() {
        const parsed = getLatLngFromInputs() || { lat: DEFAULT_LAT, lng: DEFAULT_LNG };
        const radius = Math.max(0, parseInt($('#fRadiusCabang').val() || '100', 10));

        if (!mapInstance && typeof L !== 'undefined') {
            mapInstance = L.map('cabangMap').setView([parsed.lat, parsed.lng], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }).addTo(mapInstance);

            mapMarker = L.marker([parsed.lat, parsed.lng], { draggable: true }).addTo(mapInstance);
            mapCircle = L.circle([parsed.lat, parsed.lng], {
                color: '#0d6efd',
                fillColor: '#0d6efd',
                fillOpacity: 0.15,
                radius: radius
            }).addTo(mapInstance);

            mapInstance.on('click', function (e) {
                updateMapPosition(e.latlng.lat, e.latlng.lng, false);
            });
            mapMarker.on('dragend', function (e) {
                const pos = e.target.getLatLng();
                updateMapPosition(pos.lat, pos.lng, false);
            });
        }

        if (mapInstance) {
            setTimeout(() => {
                mapInstance.invalidateSize();
                updateMapPosition(parsed.lat, parsed.lng, true);
            }, 180);
        }
    }

    document.getElementById('cabangModal').addEventListener('shown.bs.modal', initOrRefreshMap);

    $('#fRadiusCabang').on('input change', function () {
        const parsed = getLatLngFromInputs();
        if (parsed && mapCircle) {
            mapCircle.setRadius(Math.max(0, parseInt($(this).val() || '0', 10)));
        }
    });

    $('#fLatCabang, #fLongCabang').on('change', function () {
        const parsed = getLatLngFromInputs();
        if (parsed) {
            updateMapPosition(parsed.lat, parsed.lng, true);
        }
    });

    $('#btnUseCurrentGps').on('click', function () {
        if (!navigator.geolocation) {
            if (typeof window.showAppToast === 'function') window.showAppToast('Browser tidak mendukung GPS Geolocation.', 'warning');
            return;
        }
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                updateMapPosition(pos.coords.latitude, pos.coords.longitude, true);
                if (typeof window.showAppToast === 'function') window.showAppToast('Koordinat GPS berhasil diambil.', 'success');
            },
            () => {
                if (typeof window.showAppToast === 'function') window.showAppToast('Gagal mengambil lokasi GPS. Pastikan izin lokasi aktif.', 'error');
            }
        );
    });

    function loadTable(page = 1) {
        AppApi.loadHtml(asyncUrl, {
            search: $('#filterSearch').val(),
            per_page: $('#filterPerPage').val(),
            page: page
        }, $container);
    }

    $('#filterCabangForm').on('submit', function (e) { e.preventDefault(); loadTable(1); });
    $('#btnResetFilter').on('click', function () { $('#filterSearch').val(''); $('#filterPerPage').val('10'); loadTable(1); });
    $container.on('click', '.pagination a', function (e) {
        e.preventDefault();
        const url = new URL($(this).attr('href'), window.location.origin);
        loadTable(url.searchParams.get('page') || 1);
    });

    $('#btnAddCabang').on('click', function () {
        $('#cabangEditMode').val('create');
        $('#cabangModalTitle').text('Tambah Cabang');
        $('#cabangModalSubtitle').text('Atur identitas cabang, koordinat geo lokasi, dan radius geofence');
        $('#cabangForm')[0].reset();
        $('#fKodeCabang').prop('readonly', false);
        $('#fRadiusCabang').val(100);
        $('#fLatCabang').val(DEFAULT_LAT.toFixed(6));
        $('#fLongCabang').val(DEFAULT_LNG.toFixed(6));
    });

    $container.on('click', '.btn-edit-cabang', function () {
        const d = $(this).data();
        $('#cabangEditMode').val('edit');
        $('#cabangModalTitle').text('Edit Cabang');
        $('#cabangModalSubtitle').text(`Perbarui informasi & titik lokasi cabang ${d.kode}`);
        $('#fKodeCabang').val(d.kode).prop('readonly', true);
        $('#fNamaCabang').val(d.nama);
        $('#fAlamatCabang').val(d.alamat || '');
        $('#fTeleponCabang').val(d.telepon || '');
        $('#fLatCabang').val(d.lat || DEFAULT_LAT.toFixed(6));
        $('#fLongCabang').val(d.long || DEFAULT_LNG.toFixed(6));
        $('#fRadiusCabang').val(d.radius ?? 100);
        bootstrap.Modal.getOrCreateInstance(document.getElementById('cabangModal')).show();
    });

    $('#cabangForm').on('submit', function (e) {
        e.preventDefault();
        const isEdit = $('#cabangEditMode').val() === 'edit';
        const kode = $('#fKodeCabang').val();
        const payload = $(this).serialize();
        const req = isEdit
            ? AppApi.put(`${updateBaseUrl}/${encodeURIComponent(kode)}`, payload)
            : AppApi.post(storeUrl, payload);

        req.then(() => {
            bootstrap.Modal.getOrCreateInstance(document.getElementById('cabangModal')).hide();
            let viewMapInstance = null;
    let viewMapMarker = null;
    let viewMapCircle = null;
    let pendingViewMapData = null;

    document.getElementById('cabangViewMapModal').addEventListener('shown.bs.modal', function () {
        if (!pendingViewMapData || typeof L === 'undefined') return;
        const { lat, lng, radius, nama, kode } = pendingViewMapData;

        if (!viewMapInstance) {
            viewMapInstance = L.map('cabangViewMapCanvas').setView([lat, lng], 16);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }).addTo(viewMapInstance);
            viewMapMarker = L.marker([lat, lng]).addTo(viewMapInstance);
            viewMapCircle = L.circle([lat, lng], {
                color: '#198754',
                fillColor: '#198754',
                fillOpacity: 0.16,
                radius: radius
            }).addTo(viewMapInstance);
        }

        setTimeout(() => {
            viewMapInstance.invalidateSize();
            viewMapInstance.setView([lat, lng], 16);
            viewMapMarker.setLatLng([lat, lng]).bindPopup(`<strong>${nama}</strong> (${kode})`).openPopup();
            viewMapCircle.setLatLng([lat, lng]).setRadius(radius);
        }, 160);
    });

    $container.on('click', '.btn-view-cabang-map', function () {
        const d = $(this).data();
        const lat = parseFloat(d.lat);
        const lng = parseFloat(d.long);
        const radius = Math.max(0, parseInt(d.radius || '100', 10));
        if (Number.isNaN(lat) || Number.isNaN(lng)) return;

        pendingViewMapData = { lat, lng, radius, nama: d.nama, kode: d.kode };
        $('#viewMapTitle').text(`${d.nama} (${d.kode})`);
        $('#viewMapCoords').text(`lat: ${lat.toFixed(6)} | long: ${lng.toFixed(6)} | radius: ${radius}m`);
        $('#viewMapAlamat').text(d.alamat || '-');
        bootstrap.Modal.getOrCreateInstance(document.getElementById('cabangViewMapModal')).show();
    });

    loadTable(1);
        });
    });

    $container.on('click', '.btn-delete-cabang', function () {
        const kode = $(this).data('kode');
        const nama = $(this).data('nama');
        window.appConfirm(`Hapus cabang "${nama}" (${kode})?`).then((ok) => {
            if (!ok) return;
            AppApi.delete(`${updateBaseUrl}/${encodeURIComponent(kode)}`).then(() => loadTable(1));
        });
    });

    let viewMapInstance = null;
    let viewMapMarker = null;
    let viewMapCircle = null;
    let pendingViewMapData = null;

    document.getElementById('cabangViewMapModal').addEventListener('shown.bs.modal', function () {
        if (!pendingViewMapData || typeof L === 'undefined') return;
        const { lat, lng, radius, nama, kode } = pendingViewMapData;

        if (!viewMapInstance) {
            viewMapInstance = L.map('cabangViewMapCanvas').setView([lat, lng], 16);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }).addTo(viewMapInstance);
            viewMapMarker = L.marker([lat, lng]).addTo(viewMapInstance);
            viewMapCircle = L.circle([lat, lng], {
                color: '#198754',
                fillColor: '#198754',
                fillOpacity: 0.16,
                radius: radius
            }).addTo(viewMapInstance);
        }

        setTimeout(() => {
            viewMapInstance.invalidateSize();
            viewMapInstance.setView([lat, lng], 16);
            viewMapMarker.setLatLng([lat, lng]).bindPopup(`<strong>${nama}</strong> (${kode})`).openPopup();
            viewMapCircle.setLatLng([lat, lng]).setRadius(radius);
        }, 160);
    });

    $container.on('click', '.btn-view-cabang-map', function () {
        const d = $(this).data();
        const lat = parseFloat(d.lat);
        const lng = parseFloat(d.long);
        const radius = Math.max(0, parseInt(d.radius || '100', 10));
        if (Number.isNaN(lat) || Number.isNaN(lng)) return;

        pendingViewMapData = { lat, lng, radius, nama: d.nama, kode: d.kode };
        $('#viewMapTitle').text(`${d.nama} (${d.kode})`);
        $('#viewMapCoords').text(`lat: ${lat.toFixed(6)} | long: ${lng.toFixed(6)} | radius: ${radius}m`);
        $('#viewMapAlamat').text(d.alamat || '-');
        bootstrap.Modal.getOrCreateInstance(document.getElementById('cabangViewMapModal')).show();
    });

    loadTable(1);
});
</script>
@endpush
