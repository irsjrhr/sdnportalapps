@extends('layouts.app', [
    'currentModule' => 'cardstock',
    'currentPage' => 'scanner',
    'pageTitleClean' => 'Terminal Scanner',
])

@section('title', 'Quantum Barcode & Camera Scanner — Cardstock')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/scanner.css') }}">
@endpush

@php
    $initialMode = strtolower(request()->query('mode', 'in')) === 'out' ? 'out' : 'in';
@endphp

@section('content')
<div class="scanner-terminal {{ $initialMode === 'out' ? 'mode-out' : '' }} flex-grow-1 d-flex flex-column" id="scannerTerminal">

    <!-- FUTURISTIC CYBER HEADER (MOCKUP ASLI + LIVE DB) -->
    <section class="cyber-header cyber-grid-bg p-3 p-md-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-4 d-flex align-items-center justify-content-center text-white shadow-lg"
                     id="headerModeIconBox"
                     style="width: 50px; height: 50px; background: linear-gradient(135deg, #10b981, #059669);">
                    <i class="fa-solid fa-qrcode fs-4" id="headerModeIcon"></i>
                </div>
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <h1 class="h4 fw-extrabold mb-0 text-white">Quantum Barcode &amp; Camera Terminal</h1>
                        <span class="badge rounded-pill font-mono fs-9 px-2 py-1" id="modeTelemetryBadge"
                              style="background: var(--scan-accent-soft); color: var(--scan-accent); border: 1px solid var(--scan-accent);">
                            MODE: INBOUND (IN)
                        </span>
                        <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-50 rounded-pill fs-9 px-2 py-1">
                            LIVE DB
                        </span>
                    </div>
                    <p class="mb-0 fs-8 text-slate-300 opacity-75 mt-1">
                        Satu terminal terpadu untuk Camera Scanner &amp; USB Gun — pilih mode <strong>Scan IN</strong> atau <strong>Scan OUT</strong>, atur qty UoM, lalu klik <strong>Konfirm</strong>
                    </p>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('cardstock.scans') }}" class="btn btn-outline-light btn-sm rounded-3 px-3 py-2 d-inline-flex align-items-center gap-2">
                    <i class="fa-solid fa-list-check"></i> Manage Data Scan
                </a>
            </div>
        </div>
    </section>

    <!-- MAIN WORKSPACE -->
    <div class="view-wrapper flex-grow-1 p-3 p-md-4 bg-main">
        @if (empty($cabangs))
            <div class="alert alert-warning border shadow-sm rounded-4 mb-3">
                <i class="fa-solid fa-triangle-exclamation me-2"></i>
                Akun Anda belum terhubung dengan cabang aktif pada Master HR (<code>users_karyawan</code> / <code>karyawan_cabang</code>) dan tidak memiliki izin <code>cardstock.scope.all</code>.
            </div>
        @endif

        <div class="row g-4">

            <!-- LEFT COLUMN: MODE SWITCHER + HUD -->
            <div class="col-12 col-lg-5">
                <div class="mode-switcher-pill mb-3" role="group" aria-label="Pilih Mode Scanner">
                    <button type="button" class="mode-btn {{ $initialMode === 'in' ? 'active-in' : '' }}" id="btnModeIn" onclick="switchScanMode('in')">
                        <i class="fa-solid fa-arrow-right-to-bracket"></i>
                        <span>SCAN IN</span>
                        <span class="badge bg-white bg-opacity-25 text-white rounded-pill fs-9" id="badgeCountIn">0</span>
                    </button>
                    <button type="button" class="mode-btn {{ $initialMode === 'out' ? 'active-out' : '' }}" id="btnModeOut" onclick="switchScanMode('out')">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        <span>SCAN OUT</span>
                        <span class="badge bg-white bg-opacity-25 text-white rounded-pill fs-9" id="badgeCountOut">0</span>
                    </button>
                </div>

                <div class="hud-scanner-card p-3 p-md-4" id="hudScannerCard">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="accent-dot"></span>
                            <span class="font-mono fs-8 fw-bold text-uppercase tracking-wider text-white">Optical &amp; Laser HUD</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="telemetry-pill font-mono" id="cameraStatusPill">
                                <i class="fa-solid fa-video-slash me-1 text-warning"></i> Standby
                            </span>
                            <button type="button" class="btn btn-sm btn-outline-light rounded-pill fs-9 px-2 py-1" id="btnSoundToggle" onclick="toggleBeepSound()" title="Toggle Suara Beep">
                                <i class="fa-solid fa-volume-high" id="soundIcon"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-light rounded-pill fs-9 px-2 py-1" id="btnFullscreenToggle" onclick="toggleScannerFullscreen()" title="Layar Penuh">
                                <i class="fa-solid fa-expand" id="fullscreenIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="hud-viewport mb-3" id="hudViewport">
                        <div class="hud-corner tl"></div>
                        <div class="hud-corner tr"></div>
                        <div class="hud-corner bl"></div>
                        <div class="hud-corner br"></div>
                        <div class="laser-beam"></div>
                        <div class="scan-flash-overlay" id="scanFlashOverlay">
                            <span class="scan-status-pill" id="scanStatusPill">SCAN LOCKED</span>
                        </div>
                        <div id="qrReader" style="display: none;"></div>

                        <div id="hudLoadingOverlay" class="hud-loading-overlay d-none">
                            <div class="cyber-spinner"></div>
                            <span class="font-mono fs-8 fw-bold text-white tracking-wider">MEMPROSES BARCODE...</span>
                            <span class="font-mono fs-9 text-secondary" id="hudLoadingCode">Mapping barcode...</span>
                        </div>

                        <div id="cameraStandbyOverlay" class="text-center p-4">
                            <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center"
                                 style="width: 68px; height: 68px; background: var(--scan-accent-soft); border: 1px solid var(--scan-accent);">
                                <i class="fa-solid fa-camera fs-3" style="color: var(--scan-accent);"></i>
                            </div>
                            <h6 class="fw-bold text-white mb-1">Kamera Scanner Siap</h6>
                            <p class="fs-8 text-secondary mb-3">Aktifkan kamera HP / Webcam untuk auto-detect barcode 1D &amp; QR, atau gunakan USB Barcode Gun di bawah.</p>
                            <button type="button" class="btn btn-sm fw-bold rounded-pill px-4 py-2 text-white shadow"
                                    onclick="startCameraScanner()" style="background: var(--scan-accent);">
                                <i class="fa-solid fa-power-off me-1"></i> Aktifkan Kamera Live
                            </button>
                        </div>
                    </div>

                    <div id="cameraControlsBar" class="d-none justify-content-between align-items-center gap-2 mb-3">
                        <button type="button" class="btn btn-sm btn-outline-light rounded-pill px-3 fs-8" onclick="switchCameraFacing()">
                            <i class="fa-solid fa-camera-rotate me-1"></i> Ganti Kamera
                        </button>
                        <button type="button" class="btn btn-sm btn-danger rounded-pill px-3 fs-8" onclick="stopCameraScanner()">
                            <i class="fa-solid fa-stop me-1"></i> Matikan Kamera
                        </button>
                    </div>

                    <!-- Mandatory Branch Dropdown + Kategori & Lokasi -->
                    <div class="mb-2">
                        <label for="branchSelect" class="form-label font-mono fs-9 text-uppercase text-secondary mb-1 d-flex align-items-center justify-content-between">
                            <span class="d-flex align-items-center gap-1">
                                <i class="fa-solid fa-warehouse" style="color: var(--scan-accent);"></i>
                                <span>Pilih Cabang <span class="text-danger fw-bold">*</span></span>
                            </span>
                            <span class="font-mono fs-9 text-info" id="branchLocalDateHint">-</span>
                        </label>
                        <select id="branchSelect" required class="form-select form-select-sm bg-dark text-white border-secondary font-mono fs-8 fw-semibold"
                                onchange="handleBranchChange(this.value)">
                            <option value="">-- Pilih Cabang Terlebih Dahulu --</option>
                            @foreach($cabangs as $cab)
                                <option value="{{ $cab['kode_cabang'] }}"
                                        data-name="{{ $cab['kode_cabang'] }} · {{ $cab['nama_cabang'] }}"
                                        data-date="{{ $cab['local_date_formatted'] }}"
                                        data-tz="{{ $cab['timezone'] }}">
                                    {{ $cab['kode_cabang'] }} · {{ $cab['nama_cabang'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-7">
                            <label for="categorySelect" class="form-label font-mono fs-9 text-uppercase text-secondary mb-1">
                                <i class="fa-solid fa-tags me-1" style="color: var(--scan-accent);"></i> Kategori <span class="text-danger">*</span>
                            </label>
                            <select id="categorySelect" class="form-select form-select-sm bg-dark text-white border-secondary font-mono fs-8 fw-semibold"
                                    onchange="handleCategoryChange()">
                                <option value="">-- Kategori --</option>
                            </select>
                        </div>
                        <div class="col-5">
                            <label for="lokasiSelect" class="form-label font-mono fs-9 text-uppercase text-secondary mb-1">
                                <i class="fa-solid fa-cubes me-1" style="color: var(--scan-accent);"></i> Lokasi <span class="text-danger">*</span>
                            </label>
                            <select id="lokasiSelect" class="form-select form-select-sm bg-dark text-white border-secondary font-mono fs-8 fw-semibold">
                                <option value="">-- Lokasi --</option>
                            </select>
                        </div>
                    </div>

                    <!-- USB / Manual Barcode Input -->
                    <form onsubmit="handleScanSubmit(event)" class="mb-2">
                        <label class="form-label font-mono fs-9 text-uppercase text-secondary mb-1">
                            <i class="fa-solid fa-keyboard me-1"></i> USB Barcode Gun / Input Barcode
                        </label>
                        <div class="cyber-input-group d-flex align-items-center">
                            <span class="px-3" style="color: var(--scan-accent);">
                                <i class="fa-solid fa-barcode fs-5"></i>
                            </span>
                            <input type="text" id="barcodeInput" class="form-control font-mono fw-bold"
                                   placeholder="Tembak / ketik barcode lalu Enter..." autofocus autocomplete="off">
                            <button type="submit" class="btn fw-bold text-white px-3 rounded-3"
                                    id="btnScanSubmit" style="background: var(--scan-accent);">
                                SCAN
                            </button>
                        </div>
                    </form>

                    <!-- Cari SKU Manual (Submit-Only, min 3 karakter) -->
                    <form onsubmit="handleManualSkuSearch(event)" class="mb-3">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-dark text-secondary border-secondary"><i class="fa-solid fa-magnifying-glass"></i></span>
                            <input type="text" id="manualSkuSearchInput" class="form-control bg-dark text-white border-secondary font-mono fs-8"
                                   placeholder="Atau cari SKU / Nama (min. 3 huruf)..." autocomplete="off">
                            <button type="submit" class="btn btn-outline-light fs-9 px-3">Cari SKU</button>
                        </div>
                        <div id="manualSkuResults" class="list-group mt-1 d-none" style="max-height: 180px; overflow-y: auto;"></div>
                    </form>

                    <!-- Last Scan Telemetry -->
                    <div class="rounded-3 p-2 px-3 d-flex align-items-center justify-content-between font-mono fs-8 mb-3"
                         style="background: rgba(255,255,255,0.04); border: 1px dashed rgba(255,255,255,0.12);">
                        <span class="text-secondary">LAST SCAN:</span>
                        <span class="text-white fw-bold text-truncate ms-2" id="lastScanTelemetry">Menunggu input...</span>
                    </div>

                    <!-- Pending Multi-UOM Confirmation Box (1x Klik Konfirm -> Langsung Tersimpan SUBMITTED) -->
                    <div id="pendingConfirmBox" class="d-none rounded-4 p-3 mb-2"
                         style="background: rgba(15, 23, 42, 0.92); border: 1px solid var(--scan-accent); box-shadow: var(--scan-glow);">
                        <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom border-secondary border-opacity-25">
                            <span class="font-mono fs-9 fw-bold text-uppercase text-white">
                                <i class="fa-solid fa-list-check me-1" style="color: var(--scan-accent);"></i>
                                Konfirmasi Item Scan (<span id="pendingCountLabel">0</span>)
                            </span>
                            <button type="button" class="btn btn-sm fw-bold text-white px-2 py-1 fs-9 rounded-3"
                                    id="btnConfirmAllPending" onclick="confirmAllPending()" style="background: var(--scan-accent);">
                                <i class="fa-solid fa-check-double me-1"></i> Konfirm Semua
                            </button>
                        </div>
                        <div id="pendingConfirmList" class="d-flex flex-column gap-2" style="max-height: 300px; overflow-y: auto;"></div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: RIWAYAT SCAN OPERATOR (GROUPED BY CABANG — PERSIS MOCKUP ASLI) -->
            <div class="col-12 col-lg-7">
                <div class="card border rounded-4 shadow-sm bg-white overflow-hidden" id="riwayatSection">
                    <div class="cart-accent-bar"></div>
                    <div class="p-3 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-3 bg-primary-subtle text-primary d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                <i class="fa-solid fa-clock-rotate-left"></i>
                            </div>
                            <div>
                                <h6 class="fw-extrabold text-dark mb-0">Riwayat Scan Operator</h6>
                                <span class="fs-9 text-muted">Dikelompokkan per cabang · tersimpan live &amp; siap divalidasi Admin/BLC</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="btn btn-sm btn-light border" onclick="loadOperatorLogs()" title="Refresh Riwayat">
                                <i class="fa-solid fa-rotate"></i>
                            </button>
                            <span class="badge bg-light text-dark border rounded-pill px-3 py-1.5 font-mono" id="totalQtyBadge">0 Unit</span>
                            <span class="badge rounded-pill px-3 py-1.5 text-white font-mono" id="riwayatCountBadge" style="background: var(--scan-accent);">0 Log</span>
                        </div>
                    </div>

                    {{-- Filter Submit-Only (Sesuai Aturan Sistem: Cari & Reset) --}}
                    <div class="p-3 border-bottom bg-white">
                        <form onsubmit="handleRiwayatFilterSubmit(event)" class="row g-2 align-items-center">
                            <div class="col-12 col-md-4">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-search text-muted"></i></span>
                                    <input type="text" id="riwayatSearchInput" class="form-control border-start-0"
                                           placeholder="Cari Barcode / SKU / Barang...">
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <select id="riwayatBranchFilter" class="form-select form-select-sm">
                                    <option value="">Semua Cabang</option>
                                    @foreach($cabangs as $cab)
                                        <option value="{{ $cab['kode_cabang'] }}">{{ $cab['kode_cabang'] }} · {{ $cab['nama_cabang'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-6 col-md-2">
                                <select id="riwayatTypeFilter" class="form-select form-select-sm">
                                    <option value="">Semua</option>
                                    <option value="in">IN</option>
                                    <option value="out">OUT</option>
                                </select>
                            </div>
                            <div class="col-6 col-md-2">
                                <button type="submit" class="btn btn-sm btn-primary w-100 fw-semibold">
                                    <i class="fa-solid fa-magnifying-glass me-1"></i> Cari
                                </button>
                            </div>
                            <div class="col-6 col-md-1">
                                <button type="button" class="btn btn-sm btn-light border w-100" onclick="resetRiwayatFilters()" title="Reset">
                                    <i class="fa-solid fa-rotate-left"></i>
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="p-3 d-flex flex-column gap-3 bg-main" id="riwayatGroupedContainer">
                        <div class="text-center py-5 text-muted small">Memuat riwayat scan operator...</div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- Modal Pilihan Multi-SKU (1 Barcode : Banyak SKU) --}}
<div class="modal fade" id="multiSkuModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">
                    <i class="fa-solid fa-boxes-stacked me-2 text-primary"></i>Pilih SKU untuk Barcode <span class="font-mono" id="multiSkuBarcodeLabel">-</span>
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted mb-2">Barcode ini terhubung ke lebih dari 1 SKU aktif. Pilih SKU yang sesuai:</p>
                <div class="list-group" id="multiSkuList"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
const categoriesData = @json($categories);

const routes = {
    operatorLogs: @json(route('cardstock.scanner.operator-logs')),
    byBarcode: @json(route('cardstock.items.by-barcode')),
    quickLookup: @json(route('cardstock.items.quick-lookup')),
    quickCommit: @json(route('cardstock.counting.quick-commit')),
};

const scanState = {
    mode: @json($initialMode), // 'in' -> MASUK, 'out' -> KELUAR
    soundEnabled: true,
    pending: [],
    logs: [],
};

let cameraStream = null;
let cameraScanRaf = null;
let cameraActive = false;
let currentFacingMode = 'environment';
let lastDecodedCode = '';
let lastDecodedTime = 0;
let isMappingBarcode = false;

const scanToast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 2600,
    timerProgressBar: true
});

function escapeHtml(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;').replace(/'/g, '&#039;');
}

async function apiFetch(url, options = {}) {
    const headers = Object.assign({
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
    }, options.headers || {});

    if (options.method && options.method !== 'GET') {
        headers['X-CSRF-TOKEN'] = csrfToken;
        if (!headers['Content-Type']) {
            headers['Content-Type'] = 'application/json';
        }
    }

    const res = await fetch(url, Object.assign({}, options, { headers }));
    const json = await res.json().catch(() => ({ message: 'Respons server tidak valid.' }));
    return { ok: res.ok, status: res.status, json };
}

function playBeepAudio(type) {
    try {
        const AudioCtx = window.AudioContext || window.webkitAudioContext;
        if (!AudioCtx) return;
        const ctx = new AudioCtx();
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.connect(gain);
        gain.connect(ctx.destination);
        if (type === 'error') {
            osc.type = 'sawtooth';
            osc.frequency.setValueAtTime(220, ctx.currentTime);
            gain.gain.setValueAtTime(0.12, ctx.currentTime);
            osc.start();
            osc.stop(ctx.currentTime + 0.18);
        } else if (type === 'mode') {
            osc.type = 'sine';
            osc.frequency.setValueAtTime(660, ctx.currentTime);
            gain.gain.setValueAtTime(0.08, ctx.currentTime);
            osc.start();
            osc.stop(ctx.currentTime + 0.08);
        } else {
            osc.type = 'square';
            osc.frequency.setValueAtTime(1480, ctx.currentTime);
            gain.gain.setValueAtTime(0.09, ctx.currentTime);
            osc.start();
            osc.stop(ctx.currentTime + 0.09);
        }
    } catch (e) {}
}

function triggerBeep(type) {
    if (scanState.soundEnabled) playBeepAudio(type);
}

function toggleBeepSound() {
    scanState.soundEnabled = !scanState.soundEnabled;
    document.getElementById('soundIcon').className = scanState.soundEnabled ? 'fa-solid fa-volume-high' : 'fa-solid fa-volume-xmark text-danger';
}

function getCurrentTipe() {
    return scanState.mode === 'out' ? 'KELUAR' : 'MASUK';
}

function populateCategoriesForCurrentMode() {
    const tipe = getCurrentTipe();
    const catSel = document.getElementById('categorySelect');
    const prevVal = catSel.value;
    catSel.innerHTML = '<option value="">-- Kategori --</option>';

    const matchingCats = categoriesData.filter((c) => (c.rules || []).some((r) => r.tipe_transaksi === tipe));
    matchingCats.forEach((c) => {
        const opt = document.createElement('option');
        opt.value = c.id;
        opt.textContent = `${c.kode_kategori} · ${c.nama_kategori}`;
        catSel.appendChild(opt);
    });

    if (prevVal && matchingCats.some((c) => String(c.id) === String(prevVal))) {
        catSel.value = prevVal;
    } else if (matchingCats.length > 0) {
        catSel.value = matchingCats[0].id;
    }
    handleCategoryChange();
}

function handleCategoryChange() {
    const tipe = getCurrentTipe();
    const catId = Number(document.getElementById('categorySelect').value);
    const lokSel = document.getElementById('lokasiSelect');
    const prevLok = lokSel.value;
    lokSel.innerHTML = '<option value="">-- Lokasi --</option>';

    const cat = categoriesData.find((c) => Number(c.id) === catId);
    if (!cat) return;

    const validLok = [...new Set((cat.rules || []).filter((r) => r.tipe_transaksi === tipe).map((r) => r.lokasi_stok))];
    validLok.forEach((l) => {
        const opt = document.createElement('option');
        opt.value = l;
        opt.textContent = l;
        lokSel.appendChild(opt);
    });

    if (prevLok && validLok.includes(prevLok)) {
        lokSel.value = prevLok;
    } else if (validLok.length > 0) {
        lokSel.value = validLok[0];
    }
}

function switchScanMode(newMode) {
    if (newMode !== 'in' && newMode !== 'out') return;
    if (scanState.mode !== newMode) triggerBeep('mode');
    scanState.mode = newMode;

    const terminal = document.getElementById('scannerTerminal');
    const btnIn = document.getElementById('btnModeIn');
    const btnOut = document.getElementById('btnModeOut');
    const headerIconBox = document.getElementById('headerModeIconBox');
    const headerIcon = document.getElementById('headerModeIcon');

    if (newMode === 'out') {
        terminal.classList.add('mode-out');
        btnIn.classList.remove('active-in');
        btnOut.classList.add('active-out');
        headerIconBox.style.background = 'linear-gradient(135deg, #f43f5e, #e11d48)';
        headerIcon.className = 'fa-solid fa-dolly fs-4';
        document.getElementById('modeTelemetryBadge').innerText = 'MODE: OUTBOUND (OUT)';
    } else {
        terminal.classList.remove('mode-out');
        btnOut.classList.remove('active-out');
        btnIn.classList.add('active-in');
        headerIconBox.style.background = 'linear-gradient(135deg, #10b981, #059669)';
        headerIcon.className = 'fa-solid fa-qrcode fs-4';
        document.getElementById('modeTelemetryBadge').innerText = 'MODE: INBOUND (IN)';
    }

    populateCategoriesForCurrentMode();
    document.getElementById('barcodeInput')?.focus();
}

function handleBranchChange(kodeCabang) {
    const sel = document.getElementById('branchSelect');
    const opt = sel.options[sel.selectedIndex];
    const dateStr = opt?.getAttribute('data-date') || '-';
    const tz = opt?.getAttribute('data-tz') || '';
    document.getElementById('branchLocalDateHint').textContent = tz ? `${dateStr} (${tz})` : '-';

    if (kodeCabang) {
        sel.classList.remove('border-danger');
        sel.classList.add('border-secondary');
        triggerBeep('mode');
        document.getElementById('barcodeInput')?.focus();
    }
}

function setScanLoading(isLoading, code = '') {
    isMappingBarcode = isLoading;
    const overlay = document.getElementById('hudLoadingOverlay');
    const btnSubmit = document.getElementById('btnScanSubmit');
    const telemetry = document.getElementById('lastScanTelemetry');

    if (isLoading) {
        document.getElementById('hudLoadingCode').innerText = `Mapping Barcode: ${code}`;
        overlay.classList.remove('d-none');
        btnSubmit.disabled = true;
        btnSubmit.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';
        telemetry.innerText = `Mencari ${code} di Master Barang...`;
    } else {
        overlay.classList.add('d-none');
        btnSubmit.disabled = false;
        btnSubmit.innerHTML = 'SCAN';
    }
}

function triggerScanVisualFX(status = 'locked', label = 'SCAN DETECTED ✓') {
    const vp = document.getElementById('hudViewport');
    const pill = document.getElementById('scanStatusPill');
    if (!vp) return;
    vp.classList.remove('scan-locked', 'scan-error', 'is-scanning');
    void vp.offsetWidth;
    if (pill) pill.innerText = label;
    if (status === 'scanning') {
        vp.classList.add('is-scanning');
        return;
    }
    vp.classList.add(status === 'error' ? 'scan-error' : 'scan-locked');
    if (navigator.vibrate) {
        navigator.vibrate(status === 'error' ? [60, 40, 60] : 55);
    }
    clearTimeout(vp._fxTimer);
    vp._fxTimer = setTimeout(() => {
        vp.classList.remove('scan-locked', 'scan-error');
    }, 620);
}

function handleScanSubmit(e) {
    e.preventDefault();
    const input = document.getElementById('barcodeInput');
    const code = input.value.trim();
    if (code) {
        processBarcode(code, 'SCAN');
        input.value = '';
    }
    input.focus();
}

async function processBarcode(code, method = 'SCAN') {
    if (isMappingBarcode) return;

    const branchSel = document.getElementById('branchSelect');
    const kodeCabang = branchSel.value;
    const branchName = branchSel.options[branchSel.selectedIndex]?.dataset?.name || kodeCabang;
    const kategoriId = Number(document.getElementById('categorySelect').value);
    const lokasi = document.getElementById('lokasiSelect').value;

    if (!kodeCabang || !kategoriId || !lokasi) {
        triggerBeep('error');
        triggerScanVisualFX('error', 'PILIH CABANG!');
        branchSel.classList.remove('border-secondary');
        branchSel.classList.add('border-danger');
        Swal.fire({
            icon: 'warning',
            title: 'Cabang, Kategori & Lokasi Wajib Dipilih!',
            text: 'Silakan lengkapi Cabang, Kategori Kegiatan, dan Lokasi Stok terlebih dahulu sebelum scan.',
            confirmButtonColor: '#f59e0b'
        }).then(() => branchSel.focus());
        return;
    }

    triggerScanVisualFX('scanning');
    setScanLoading(true, code);

    const { ok, json } = await apiFetch(routes.byBarcode + '?barcode=' + encodeURIComponent(code));
    setScanLoading(false);

    const telemetry = document.getElementById('lastScanTelemetry');
    if (!ok) {
        triggerBeep('error');
        triggerScanVisualFX('error', 'LOOKUP GAGAL');
        telemetry.innerText = json.message || 'Gagal mencari barcode';
        return;
    }

    const skus = json.data?.skus || [];
    if (skus.length === 0) {
        triggerBeep('error');
        triggerScanVisualFX('error', 'BARCODE TIDAK ADA ✕');
        telemetry.innerText = `${code} (TIDAK TERDAFTAR)`;
        Swal.fire({
            icon: 'error',
            title: 'Barcode Tidak Terdaftar!',
            html: `Kode barcode <code class="font-mono fw-bold">${escapeHtml(code)}</code> belum terdaftar di Master Barang aktif.`,
            confirmButtonColor: '#e11d48'
        }).then(() => document.getElementById('barcodeInput').focus());
        return;
    }

    if (skus.length === 1) {
        queueSkuToPending(skus[0], code, method, kodeCabang, branchName, kategoriId, lokasi);
        return;
    }

    // 1 Barcode : N SKU -> modal pilihan SKU
    document.getElementById('multiSkuBarcodeLabel').textContent = code;
    const list = document.getElementById('multiSkuList');
    list.innerHTML = skus.map((s, idx) => `
        <button type="button" class="list-group-item list-group-item-action" data-idx="${idx}">
            <div class="fw-bold text-dark">${escapeHtml(s.sku_name)}</div>
            <div class="small text-muted font-mono">${escapeHtml(s.sku_code)}${s.variant_label ? ' · ' + escapeHtml(s.variant_label) : ''}</div>
        </button>
    `).join('');

    const modalEl = document.getElementById('multiSkuModal');
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    list.querySelectorAll('button').forEach((btn) => {
        btn.addEventListener('click', () => {
            const chosen = skus[Number(btn.getAttribute('data-idx'))];
            modal.hide();
            queueSkuToPending(chosen, code, method, kodeCabang, branchName, kategoriId, lokasi);
        });
    });
    modal.show();
}

async function handleManualSkuSearch(e) {
    e.preventDefault();
    const branchSel = document.getElementById('branchSelect');
    const kodeCabang = branchSel.value;
    const branchName = branchSel.options[branchSel.selectedIndex]?.dataset?.name || kodeCabang;
    const kategoriId = Number(document.getElementById('categorySelect').value);
    const lokasi = document.getElementById('lokasiSelect').value;

    if (!kodeCabang || !kategoriId || !lokasi) {
        scanToast.fire({ icon: 'warning', title: 'Pilih Cabang, Kategori & Lokasi dulu.' });
        return;
    }

    const q = document.getElementById('manualSkuSearchInput').value.trim();
    const resBox = document.getElementById('manualSkuResults');
    if (q.length < 3) {
        scanToast.fire({ icon: 'warning', title: 'Minimal 3 Karakter', text: 'Ketik minimal 3 huruf lalu klik Cari SKU.' });
        return;
    }

    resBox.classList.remove('d-none');
    resBox.innerHTML = '<div class="list-group-item bg-dark text-secondary border-secondary small">Mencari produk...</div>';

    const { ok, json } = await apiFetch(routes.quickLookup + '?q=' + encodeURIComponent(q));
    const skus = (ok && json.data?.skus) ? json.data.skus : [];
    if (skus.length === 0) {
        resBox.innerHTML = '<div class="list-group-item bg-dark text-secondary border-secondary small">Produk tidak ditemukan.</div>';
        return;
    }

    resBox.innerHTML = skus.map((s, idx) => `
        <button type="button" class="list-group-item list-group-item-action bg-dark text-white border-secondary py-2" data-idx="${idx}">
            <div class="fw-semibold fs-8">${escapeHtml(s.sku_name)}</div>
            <div class="font-mono fs-9 text-info">${escapeHtml(s.sku_code)}${s.variant_label ? ' · ' + escapeHtml(s.variant_label) : ''}</div>
        </button>
    `).join('');

    resBox.querySelectorAll('button').forEach((btn) => {
        btn.addEventListener('click', () => {
            const chosen = skus[Number(btn.getAttribute('data-idx'))];
            resBox.classList.add('d-none');
            document.getElementById('manualSkuSearchInput').value = '';
            queueSkuToPending(chosen, '', 'MANUAL', kodeCabang, branchName, kategoriId, lokasi);
        });
    });
}

function queueSkuToPending(sku, barcode, method, kodeCabang, branchName, kategoriId, lokasi) {
    const uoms = sku.uoms || [];
    if (uoms.length === 0) {
        triggerBeep('error');
        Swal.fire({ icon: 'warning', title: 'UoM Kosong', text: `SKU ${sku.sku_code} belum memiliki satuan UoM aktif.` });
        return;
    }

    const initialUomQtys = {};
    uoms.forEach((u, idx) => {
        initialUomQtys[u.id] = idx === 0 ? 1 : 0;
    });

    scanState.pending.unshift({
        skuId: sku.id,
        skuCode: sku.sku_code,
        skuName: sku.sku_name,
        barcode: barcode,
        inputMethod: method,
        mode: scanState.mode,
        tipe: getCurrentTipe(),
        kodeCabang: kodeCabang,
        branch: branchName,
        kategoriId: kategoriId,
        lokasi: lokasi,
        uoms: uoms,
        uomQtys: initialUomQtys,
    });

    triggerBeep('scan');
    triggerScanVisualFX('locked', `TIITT! ${sku.sku_code}`);
    document.getElementById('lastScanTelemetry').innerText = `${barcode || 'MANUAL'} · ${sku.sku_code} · ${kodeCabang} [${scanState.mode.toUpperCase()}]`;
    renderPendingConfirmBox();
    scanToast.fire({
        icon: 'info',
        title: `Siap Konfirm: ${sku.sku_code} (${scanState.mode.toUpperCase()})`,
        text: `${sku.sku_name} — atur box UoM lalu klik Konfirm Item`
    });
}

function renderPendingConfirmBox() {
    const box = document.getElementById('pendingConfirmBox');
    const list = document.getElementById('pendingConfirmList');
    const items = scanState.pending;
    document.getElementById('pendingCountLabel').innerText = items.length;

    if (items.length === 0) {
        box.classList.add('d-none');
        list.innerHTML = '';
        return;
    }

    box.classList.remove('d-none');
    list.innerHTML = items.map((entry, idx) => {
        const modeBadge = entry.mode === 'out'
            ? '<span class="badge bg-danger fs-9">OUT</span>'
            : '<span class="badge bg-success fs-9">IN</span>';

        const uomBoxesHtml = entry.uoms.map((u, uIdx) => {
            const qtyVal = entry.uomQtys[u.id] ?? 0;
            return `
                <div class="rounded-3 p-2 flex-fill" style="min-width: 112px; background: rgba(255,255,255,0.05); border: 1px solid ${qtyVal > 0 ? 'var(--scan-accent)' : 'rgba(148,163,184,0.22)'};">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="font-mono fs-9 fw-bold text-white">L${u.uom_level} · ${escapeHtml(u.uom_code)}</span>
                        ${uIdx === 0 ? '<span class="badge bg-primary-subtle text-primary" style="font-size: 9px;">Utama</span>' : ''}
                    </div>
                    <div class="input-group input-group-sm">
                        <button class="btn btn-outline-secondary text-white px-2" type="button" onclick="changePendingUomQty(${idx}, ${u.id}, -1)">-</button>
                        <input type="number" step="0.0001" min="0" class="form-control text-center fw-bold bg-dark text-white border-secondary px-1"
                               value="${qtyVal}" onchange="setPendingUomQty(${idx}, ${u.id}, this.value)">
                        <button class="btn btn-outline-secondary text-white px-2" type="button" onclick="changePendingUomQty(${idx}, ${u.id}, 1)">+</button>
                    </div>
                </div>
            `;
        }).join('');

        return `
            <div class="rounded-3 p-2 p-md-3 bg-dark bg-opacity-75 border border-secondary border-opacity-25">
                <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                    <div class="min-w-0">
                        <div class="d-flex align-items-center gap-1 flex-wrap">
                            ${modeBadge}
                            <span class="badge bg-primary-subtle text-primary font-mono fs-9">${escapeHtml(entry.skuCode)}</span>
                            <span class="badge bg-info-subtle text-info-emphasis font-mono fs-9"><i class="fa-solid fa-location-dot me-1"></i>${escapeHtml(entry.kodeCabang)} · ${escapeHtml(entry.lokasi)}</span>
                            <span class="font-mono fs-9 text-secondary">${escapeHtml(entry.barcode || 'MANUAL')}</span>
                        </div>
                        <div class="fw-bold text-white fs-8 text-truncate mt-1">${escapeHtml(entry.skuName)}</div>
                    </div>
                    <button type="button" class="btn btn-sm btn-link text-danger p-0" onclick="removePendingItem(${idx})" title="Batal">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <div class="d-flex flex-wrap gap-2 mb-2">${uomBoxesHtml}</div>
                <div class="d-flex justify-content-end">
                    <button type="button" class="btn btn-sm btn-success fw-bold px-3" onclick="confirmPendingItem(${idx})">
                        <i class="fa-solid fa-check me-1"></i> Konfirm Item
                    </button>
                </div>
            </div>
        `;
    }).join('');
}

function changePendingUomQty(idx, uomId, delta) {
    const entry = scanState.pending[idx];
    if (!entry) return;
    let next = Number(((Number(entry.uomQtys[uomId] || 0)) + delta).toFixed(4));
    if (next < 0) next = 0;
    entry.uomQtys[uomId] = next;
    renderPendingConfirmBox();
}

function setPendingUomQty(idx, uomId, val) {
    const entry = scanState.pending[idx];
    if (!entry) return;
    let next = parseFloat(val);
    if (isNaN(next) || next < 0) next = 0;
    entry.uomQtys[uomId] = Number(next.toFixed(4));
    renderPendingConfirmBox();
}

function removePendingItem(idx) {
    scanState.pending.splice(idx, 1);
    renderPendingConfirmBox();
}

// 1x Klik Konfirm -> Langsung Simpan & Submit ke DB (SUBMITTED)
async function commitPendingGroup(entries) {
    const first = entries[0];
    const payloadEntries = entries.map((entry) => ({
        sku_id: entry.skuId,
        barcode_scanned: entry.barcode,
        input_method: entry.inputMethod,
        items: Object.entries(entry.uomQtys)
            .filter(([, q]) => Number(q) > 0)
            .map(([uomId, qty]) => ({ uom_id: Number(uomId), qty: Number(qty) })),
    })).filter((e) => e.items.length > 0);

    if (payloadEntries.length === 0) {
        return { ok: false, message: 'Minimal 1 box UoM harus memiliki Qty > 0.' };
    }

    const { ok, json } = await apiFetch(routes.quickCommit, {
        method: 'POST',
        body: JSON.stringify({
            kode_cabang: first.kodeCabang,
            kategori_kegiatan_id: first.kategoriId,
            tipe_transaksi: first.tipe,
            lokasi_stok: first.lokasi,
            entries: payloadEntries,
        }),
    });

    if (ok && json.data?.logs) {
        scanState.logs = json.data.logs;
    }
    return { ok, json };
}

async function confirmPendingItem(idx) {
    const entry = scanState.pending[idx];
    if (!entry) return;

    const { ok, json, message } = await commitPendingGroup([entry]);
    if (!ok) {
        triggerBeep('error');
        Swal.fire({ icon: 'warning', title: 'Gagal Konfirmasi', text: json?.message || message || 'Periksa kembali qty UoM.' });
        return;
    }

    scanState.pending.splice(idx, 1);
    triggerBeep('success');
    renderPendingConfirmBox();
    renderRiwayat(json.data?.last_detail_id || null);
    scanToast.fire({
        icon: 'success',
        title: `Terkonfirmasi: ${entry.skuCode}`,
        text: json.message || 'Langsung tersimpan & masuk antrean validasi.'
    });
    document.getElementById('barcodeInput')?.focus();
}

async function confirmAllPending() {
    if (scanState.pending.length === 0) return;
    const btn = document.getElementById('btnConfirmAllPending');
    btn.disabled = true;

    // Kelompokkan berdasarkan konteks (kodeCabang + kategoriId + tipe + lokasi)
    const buckets = {};
    scanState.pending.forEach((entry) => {
        const k = `${entry.kodeCabang}|${entry.kategoriId}|${entry.tipe}|${entry.lokasi}`;
        if (!buckets[k]) buckets[k] = [];
        buckets[k].push(entry);
    });

    let allOk = true;
    let lastHighlightId = null;
    for (const group of Object.values(buckets)) {
        const res = await commitPendingGroup(group);
        if (res.ok) {
            lastHighlightId = res.json?.data?.last_detail_id || lastHighlightId;
        } else {
            allOk = false;
            Swal.fire({ icon: 'warning', title: 'Sebagian Gagal', text: res.json?.message || res.message || 'Periksa qty UoM.' });
        }
    }

    btn.disabled = false;
    if (allOk) {
        scanState.pending = [];
        triggerBeep('success');
        scanToast.fire({ icon: 'success', title: 'Semua Item Terkonfirmasi!', text: 'Langsung tersimpan & siap divalidasi Admin/BLC.' });
    }
    renderPendingConfirmBox();
    renderRiwayat(lastHighlightId);
    document.getElementById('barcodeInput')?.focus();
}

// -----------------------------------------------------------------------------
// RIWAYAT SCAN OPERATOR (GROUPED BY CABANG, LIVE DB, SUBMIT-ONLY FILTER)
// -----------------------------------------------------------------------------
async function loadOperatorLogs() {
    const { ok, json } = await apiFetch(routes.operatorLogs);
    if (ok) {
        scanState.logs = json.data?.logs || [];
        renderRiwayat();
    }
}

function handleRiwayatFilterSubmit(e) {
    e.preventDefault();
    renderRiwayat();
}

function resetRiwayatFilters() {
    document.getElementById('riwayatSearchInput').value = '';
    document.getElementById('riwayatBranchFilter').value = '';
    document.getElementById('riwayatTypeFilter').value = '';
    renderRiwayat();
}

function renderRiwayat(highlightId = null) {
    const container = document.getElementById('riwayatGroupedContainer');
    const search = (document.getElementById('riwayatSearchInput')?.value || '').trim().toLowerCase();
    const branchFilter = document.getElementById('riwayatBranchFilter')?.value || '';
    const typeFilter = document.getElementById('riwayatTypeFilter')?.value || '';

    const filteredLogs = scanState.logs.filter((entry) => {
        const matchBranch = !branchFilter || entry.kode_cabang === branchFilter;
        const matchType = !typeFilter || entry.mode === typeFilter;
        const matchSearch = !search || `${entry.barcode} ${entry.sku} ${entry.name} ${entry.branch} ${entry.session_code}`.toLowerCase().includes(search);
        return matchBranch && matchType && matchSearch;
    });

    if (filteredLogs.length === 0) {
        container.innerHTML = `<div class="text-center py-5 text-muted border rounded-4 bg-white"><i class="fa-solid fa-barcode fs-2 d-block mb-2 opacity-25"></i>Belum ada riwayat scan hari ini.</div>`;
    } else {
        const groups = {};
        filteredLogs.forEach((e) => {
            if (!groups[e.branch]) groups[e.branch] = [];
            groups[e.branch].push(e);
        });

        container.innerHTML = Object.entries(groups).map(([branch, items], gIdx) => {
            const inCount = items.filter(i => i.mode === 'in').length;
            const outCount = items.filter(i => i.mode === 'out').length;
            const collapseId = `riwayat-branch-${gIdx}`;

            const rowsHtml = items.map((entry) => {
                const tipeBadge = entry.mode === 'out'
                    ? '<span class="badge bg-danger-subtle text-danger border border-danger">OUT</span>'
                    : '<span class="badge bg-success-subtle text-success border border-success">IN</span>';

                const statusBadge = '<span class="badge bg-success text-white fs-9"><i class="fa-solid fa-check me-1"></i>Terkonfirmasi</span>';

                return `
                    <tr class="${highlightId === entry.id ? 'row-flash-in' : ''}">
                        <td class="ps-3">
                            <strong class="text-dark d-block">${escapeHtml(entry.name)}</strong>
                            <div class="d-flex flex-wrap gap-1 mt-1">
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle font-mono fs-9">${escapeHtml(entry.sku)}</span>
                                <span class="badge bg-light text-secondary border font-mono fs-9">${escapeHtml(entry.barcode)}</span>
                                <span class="badge bg-light text-muted border fs-9">${escapeHtml(entry.kategori)} · ${escapeHtml(entry.lokasi)}</span>
                            </div>
                        </td>
                        <td class="text-nowrap">${tipeBadge}</td>
                        <td class="text-nowrap"><span class="fw-bold text-dark">${escapeHtml(entry.qty_display)}</span> <span class="badge bg-light text-dark border font-mono ms-1">${escapeHtml(entry.uom)}</span></td>
                        <td class="pe-3 text-end text-nowrap"><span class="d-block fs-8 text-muted">${escapeHtml(entry.time)}</span>${statusBadge}</td>
                    </tr>
                `;
            }).join('');

            return `
                <div class="border rounded-4 overflow-hidden bg-white shadow-xs">
                    <div class="px-3 py-2 bg-light border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-2 bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width: 26px; height: 26px;"><i class="fa-solid fa-warehouse fs-9"></i></span>
                            <span class="fw-extrabold text-dark fs-7">${escapeHtml(branch)}</span>
                            <span class="badge bg-white text-dark border fs-9 font-mono">${items.length} Item</span>
                        </div>
                        <div class="d-flex align-items-center gap-1">
                            ${inCount > 0 ? `<span class="badge bg-success-subtle text-success fs-9">${inCount} IN</span>` : ''}
                            ${outCount > 0 ? `<span class="badge bg-danger-subtle text-danger fs-9">${outCount} OUT</span>` : ''}
                            <button type="button" class="btn btn-sm btn-light border px-2 py-0 ms-1" data-bs-toggle="collapse" data-bs-target="#${collapseId}"><i class="fa-solid fa-chevron-down fs-9"></i></button>
                        </div>
                    </div>
                    <div class="collapse show" id="${collapseId}">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 fs-7">
                                <thead class="table-light fs-8 text-uppercase text-muted">
                                    <tr><th class="ps-3">Barang, SKU &amp; Barcode</th><th>Tipe</th><th>Qty &amp; UOM</th><th class="pe-3 text-end">Waktu &amp; Status</th></tr>
                                </thead>
                                <tbody>${rowsHtml}</tbody>
                            </table>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    document.getElementById('badgeCountIn').innerText = scanState.logs.filter(l => l.mode === 'in').length;
    document.getElementById('badgeCountOut').innerText = scanState.logs.filter(l => l.mode === 'out').length;
    document.getElementById('riwayatCountBadge').innerText = filteredLogs.length + ' Log';
    const totalUnit = filteredLogs.reduce((s, i) => s + Number(i.qty || 0), 0);
    document.getElementById('totalQtyBadge').innerText = Number(totalUnit.toFixed(4)) + ' Unit';
}

// -----------------------------------------------------------------------------
// KAMERA LIVE (Native BarcodeDetector API + Fallback) & FULLSCREEN
// -----------------------------------------------------------------------------
async function startCameraScanner() {
    if (cameraActive) return;
    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        Swal.fire('Kamera Tidak Tersedia', 'Akses kamera membutuhkan HTTPS atau localhost. Gunakan USB Barcode Gun / input manual.', 'warning');
        return;
    }
    if (typeof window.BarcodeDetector === 'undefined') {
        Swal.fire('Browser Belum Mendukung', 'Gunakan Chrome/Edge terbaru untuk deteksi kamera native, atau gunakan USB Barcode Gun / input manual.', 'info');
        return;
    }

    document.getElementById('cameraStandbyOverlay').style.display = 'none';
    const qrBox = document.getElementById('qrReader');
    qrBox.style.display = 'block';
    qrBox.innerHTML = '<video id="hudCameraVideo" class="w-100 h-100" autoplay playsinline muted style="object-fit: cover;"></video>';
    document.getElementById('cameraControlsBar').classList.remove('d-none');
    document.getElementById('cameraControlsBar').classList.add('d-flex');
    document.getElementById('cameraStatusPill').innerHTML = '<i class="fa-solid fa-circle-dot me-1 text-success"></i> Live';

    try {
        const detector = new window.BarcodeDetector({ formats: ['ean_13', 'ean_8', 'code_128', 'code_39', 'qr_code', 'upc_a'] });
        cameraStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: currentFacingMode } });
        const video = document.getElementById('hudCameraVideo');
        video.srcObject = cameraStream;
        cameraActive = true;

        const scanLoop = async () => {
            if (!cameraActive || !cameraStream) return;
            try {
                const barcodes = await detector.detect(video);
                if (barcodes && barcodes.length > 0 && barcodes[0].rawValue) {
                    const code = barcodes[0].rawValue.trim();
                    const now = Date.now();
                    if (code !== lastDecodedCode || (now - lastDecodedTime) >= 1500) {
                        lastDecodedCode = code;
                        lastDecodedTime = now;
                        processBarcode(code, 'SCAN');
                    }
                }
            } catch (_) {}
            cameraScanRaf = requestAnimationFrame(scanLoop);
        };
        cameraScanRaf = requestAnimationFrame(scanLoop);
    } catch (err) {
        stopCameraScanner();
        Swal.fire('Akses Kamera Gagal', 'Izin kamera ditolak atau perangkat tidak memiliki kamera.', 'warning');
    }
}

function stopCameraScanner() {
    if (cameraScanRaf) {
        cancelAnimationFrame(cameraScanRaf);
        cameraScanRaf = null;
    }
    if (cameraStream) {
        cameraStream.getTracks().forEach((t) => t.stop());
        cameraStream = null;
    }
    cameraActive = false;
    const qrBox = document.getElementById('qrReader');
    if (qrBox) {
        qrBox.style.display = 'none';
        qrBox.innerHTML = '';
    }
    document.getElementById('cameraStandbyOverlay').style.display = 'block';
    document.getElementById('cameraControlsBar').classList.add('d-none');
    document.getElementById('cameraControlsBar').classList.remove('d-flex');
    document.getElementById('cameraStatusPill').innerHTML = '<i class="fa-solid fa-video-slash me-1 text-warning"></i> Standby';
}

async function switchCameraFacing() {
    currentFacingMode = (currentFacingMode === 'environment') ? 'user' : 'environment';
    if (cameraActive) {
        stopCameraScanner();
        await startCameraScanner();
    }
}

function syncFullscreenUI(isFs) {
    const card = document.getElementById('hudScannerCard');
    card.classList.toggle('hud-fullscreen', isFs);
    document.getElementById('fullscreenIcon').className = isFs ? 'fa-solid fa-compress' : 'fa-solid fa-expand';
    document.body.style.overflow = isFs ? 'hidden' : '';
}

async function toggleScannerFullscreen() {
    const card = document.getElementById('hudScannerCard');
    if (document.fullscreenElement) { await document.exitFullscreen(); syncFullscreenUI(false); return; }
    if (card.classList.contains('hud-fullscreen')) { syncFullscreenUI(false); return; }
    if (card.requestFullscreen) {
        try { await card.requestFullscreen(); syncFullscreenUI(true); return; } catch (e) {}
    }
    syncFullscreenUI(true);
}

document.addEventListener('fullscreenchange', () => syncFullscreenUI(!!document.fullscreenElement));
document.addEventListener('DOMContentLoaded', () => {
    const branchSel = document.getElementById('branchSelect');
    if (branchSel && branchSel.options.length === 2) {
        branchSel.selectedIndex = 1;
        handleBranchChange(branchSel.value);
    }
    switchScanMode(scanState.mode);
    loadOperatorLogs();
});
</script>
@endpush
