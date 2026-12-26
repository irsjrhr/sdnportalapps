@extends('layouts.app', [
    'currentModule' => 'barcode-warehouse',
    'currentPage' => 'scanner',
    'pageTitleClean' => 'Terminal Scanner',
])

@section('title', 'Quantum Barcode & Camera Scanner')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/scanner.css') }}">
@endpush

@php
    $initialMode = strtolower(request()->query('mode', 'in')) === 'out' ? 'out' : 'in';

    $branches = [
        ['id' => 1, 'name' => 'JKT-DC1 · Gudang Utama Jakarta'],
        ['id' => 2, 'name' => 'BKS-01 · Depo Bekasi Timur'],
        ['id' => 3, 'name' => 'SBY-01 · Hub Surabaya'],
        ['id' => 4, 'name' => 'BDG-01 · Gudang Bandung'],
    ];

    $staticCatalog = [
        [
            'item_id' => 101,
            'barcode' => '8991002101011',
            'sku' => 'SKU-ULI-001',
            'item_name' => 'Lifebuoy Bodywash Refill 450ml',
            'cat' => 'Personal Care',
            'stock' => 240,
            'unit' => 'Karton',
            'uoms' => ['Karton', 'Pack', 'Pcs'],
        ],
        [
            'item_id' => 102,
            'barcode' => '8991002102025',
            'sku' => 'SKU-ULI-002',
            'item_name' => 'Pepsodent White 190gr',
            'cat' => 'Oral Care',
            'stock' => 185,
            'unit' => 'Karton',
            'uoms' => ['Karton', 'Pack', 'Pcs'],
        ],
        [
            'item_id' => 103,
            'barcode' => '8991002103039',
            'sku' => 'SKU-ULI-003',
            'item_name' => 'Kecap Bango Manis Pouch 520ml',
            'cat' => 'Foods & Seasoning',
            'stock' => 320,
            'unit' => 'Karton',
            'uoms' => ['Karton', 'Pack', 'Pcs'],
        ],
        [
            'item_id' => 104,
            'barcode' => '8991002104043',
            'sku' => 'SKU-ULI-004',
            'item_name' => 'Rinso Anti Noda Molto 770gr',
            'cat' => 'Home Care',
            'stock' => 95,
            'unit' => 'Karton',
            'uoms' => ['Karton', 'Pack', 'Pcs'],
        ],
    ];

    $initialLogs = [
        [
            'id' => 1,
            'barcode' => '8991002101011',
            'sku' => 'SKU-ULI-001',
            'name' => 'Lifebuoy Bodywash Refill 450ml',
            'cat' => 'Personal Care',
            'mode' => 'in',
            'branch' => 'JKT-DC1 · Gudang Utama Jakarta',
            'qty' => 12,
            'uom' => 'Karton',
            'time' => '10:24 WIB',
        ],
        [
            'id' => 2,
            'barcode' => '8991002103039',
            'sku' => 'SKU-ULI-003',
            'name' => 'Kecap Bango Manis Pouch 520ml',
            'cat' => 'Foods & Seasoning',
            'mode' => 'out',
            'branch' => 'BKS-01 · Depo Bekasi Timur',
            'qty' => 5,
            'uom' => 'Karton',
            'time' => '10:18 WIB',
        ],
        [
            'id' => 3,
            'barcode' => '8991002102025',
            'sku' => 'SKU-ULI-002',
            'name' => 'Pepsodent White 190gr',
            'cat' => 'Oral Care',
            'mode' => 'in',
            'branch' => 'JKT-DC1 · Gudang Utama Jakarta',
            'qty' => 8,
            'uom' => 'Pack',
            'time' => '09:55 WIB',
        ],
    ];
@endphp

@section('content')
<div class="scanner-terminal {{ $initialMode === 'out' ? 'mode-out' : '' }} flex-grow-1 d-flex flex-column" id="scannerTerminal">

    <!-- FUTURISTIC CYBER HEADER -->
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
                        <h1 class="h4 fw-extrabold mb-0 text-white">Quantum Barcode & Camera Terminal</h1>
                        <span class="badge rounded-pill font-mono fs-9 px-2 py-1" id="modeTelemetryBadge"
                              style="background: var(--scan-accent-soft); color: var(--scan-accent); border: 1px solid var(--scan-accent);">
                            MODE: INBOUND (IN)
                        </span>
                        <span class="badge bg-warning bg-opacity-25 text-warning border border-warning border-opacity-50 rounded-pill fs-9 px-2 py-1">
                            UI STATIS
                        </span>
                    </div>
                    <p class="mb-0 fs-8 text-slate-300 opacity-75 mt-1">
                        Satu terminal terpadu untuk Camera Scanner & USB Gun — pilih mode <strong>Scan IN</strong> atau <strong>Scan OUT</strong> secara real-time
                    </p>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('barcode-warehouse.scans') }}" class="btn btn-outline-light btn-sm rounded-3 px-3 py-2 d-inline-flex align-items-center gap-2">
                    <i class="fa-solid fa-list-check"></i> Manage Data Scan
                </a>
            </div>
        </div>
    </section>

    <!-- MAIN WORKSPACE -->
    <div class="view-wrapper flex-grow-1 p-3 p-md-4 bg-main">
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
                            <span class="font-mono fs-8 fw-bold text-uppercase tracking-wider text-white">Optical & Laser HUD</span>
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
                            <p class="fs-8 text-secondary mb-3">Aktifkan kamera HP / Webcam untuk auto-detect barcode 1D & QR, atau gunakan USB Barcode Gun di bawah.</p>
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

                    <!-- Mandatory Branch Dropdown -->
                    <div class="mb-3">
                        <label for="branchSelect" class="form-label font-mono fs-9 text-uppercase text-secondary mb-1 d-flex align-items-center justify-content-between">
                            <span class="d-flex align-items-center gap-1">
                                <i class="fa-solid fa-warehouse" style="color: var(--scan-accent);"></i>
                                <span>Pilih Cabang <span class="text-danger fw-bold">*</span></span>
                            </span>
                            <span class="badge bg-danger-subtle text-danger fs-9">WAJIB</span>
                        </label>
                        <select id="branchSelect" required class="form-select form-select-sm bg-dark text-white border-secondary font-mono fs-8 fw-semibold"
                                onchange="handleBranchChange(this.value)">
                            <option value="" selected>-- Pilih Cabang Terlebih Dahulu --</option>
                            @foreach($branches as $b)
                                <option value="{{ $b['id'] }}" data-name="{{ $b['name'] }}">{{ $b['name'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- USB / Manual Barcode Input -->
                    <form onsubmit="handleScanSubmit(event)" class="mb-3">
                        <label class="form-label font-mono fs-9 text-uppercase text-secondary mb-1">
                            <i class="fa-solid fa-keyboard me-1"></i> USB Barcode Gun / Input Manual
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

                    <!-- Last Scan Telemetry -->
                    <div class="rounded-3 p-2 px-3 d-flex align-items-center justify-content-between font-mono fs-8 mb-3"
                         style="background: rgba(255,255,255,0.04); border: 1px dashed rgba(255,255,255,0.12);">
                        <span class="text-secondary">LAST SCAN:</span>
                        <span class="text-white fw-bold text-truncate ms-2" id="lastScanTelemetry">Menunggu input...</span>
                    </div>

                    <!-- Pending Multi-UOM Confirmation Box -->
                    <div id="pendingConfirmBox" class="d-none rounded-4 p-3 mb-3"
                         style="background: rgba(15, 23, 42, 0.92); border: 1px solid var(--scan-accent); box-shadow: var(--scan-glow);">
                        <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom border-secondary border-opacity-25">
                            <span class="font-mono fs-9 fw-bold text-uppercase text-white">
                                <i class="fa-solid fa-list-check me-1" style="color: var(--scan-accent);"></i>
                                Konfirmasi Item Scan (<span id="pendingCountLabel">0</span>)
                            </span>
                            <button type="button" class="btn btn-sm fw-bold text-white px-2 py-1 fs-9 rounded-3"
                                    onclick="confirmAllPending()" style="background: var(--scan-accent);">
                                <i class="fa-solid fa-check-double me-1"></i> Konfirm Semua
                            </button>
                        </div>
                        <div id="pendingConfirmList" class="d-flex flex-column gap-2" style="max-height: 280px; overflow-y: auto;"></div>
                    </div>

                    <!-- Quick Simulation Chips -->
                    <div class="border-top border-secondary border-opacity-25 pt-3">
                        <span class="font-mono fs-9 fw-bold text-uppercase text-secondary d-block mb-2">
                            <i class="fa-solid fa-bolt me-1 text-warning"></i> Simulasi Cepat (Klik untuk tes):
                        </span>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($staticCatalog as $sample)
                                <button type="button" class="sim-chip font-mono" onclick="processBarcode('{{ $sample['barcode'] }}')">
                                    {{ $sample['barcode'] }} · {{ \Illuminate\Support\Str::limit($sample['item_name'], 16) }} ({{ $sample['stock'] }})
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: RIWAYAT SCAN OPERATOR (GROUPED BY CABANG) -->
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
                                <span class="fs-9 text-muted">Dikelompokkan per cabang · mode statis (tanpa database)</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-light text-dark border rounded-pill px-3 py-1.5 font-mono" id="totalQtyBadge">0 Unit</span>
                            <span class="badge rounded-pill px-3 py-1.5 text-white font-mono" id="riwayatCountBadge" style="background: var(--scan-accent);">0 Log</span>
                        </div>
                    </div>

                    <div class="p-3 border-bottom bg-white">
                        <div class="row g-2 align-items-center">
                            <div class="col-12 col-md-5">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-search text-muted"></i></span>
                                    <input type="text" id="riwayatSearchInput" class="form-control border-start-0"
                                           placeholder="Cari Barcode / SKU / Barang..." oninput="renderRiwayat()">
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <select id="riwayatBranchFilter" class="form-select form-select-sm" onchange="renderRiwayat()">
                                    <option value="">Semua Cabang</option>
                                    @foreach($branches as $b)
                                        <option value="{{ $b['name'] }}">{{ $b['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-4 col-md-2">
                                <select id="riwayatTypeFilter" class="form-select form-select-sm" onchange="renderRiwayat()">
                                    <option value="">Semua</option>
                                    <option value="in">IN</option>
                                    <option value="out">OUT</option>
                                </select>
                            </div>
                            <div class="col-2 col-md-2">
                                <button type="button" class="btn btn-sm btn-light border w-100 d-flex align-items-center justify-content-center gap-1" onclick="resetRiwayatFilters()">
                                    <i class="fa-solid fa-rotate-left"></i>
                                    <span class="d-none d-xl-inline">Reset</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="p-3 d-flex flex-column gap-3 bg-main" id="riwayatGroupedContainer"></div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
const staticCatalog = @json($staticCatalog);

const scanState = {
    mode: @json($initialMode),
    soundEnabled: true,
    pending: [],
    logs: @json($initialLogs),
    nextLogId: 100
};

let html5QrCode = null;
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
    if (scanState.soundEnabled) {
        playBeepAudio(type);
    }
}

function toggleBeepSound() {
    scanState.soundEnabled = !scanState.soundEnabled;
    document.getElementById('soundIcon').className = scanState.soundEnabled ? 'fa-solid fa-volume-high' : 'fa-solid fa-volume-xmark text-danger';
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
    document.getElementById('barcodeInput').focus();
}

function handleBranchChange(branchId) {
    const sel = document.getElementById('branchSelect');
    if (branchId) {
        sel.classList.remove('border-danger');
        sel.classList.add('border-secondary');
        triggerBeep('mode');
        document.getElementById('barcodeInput').focus();
    }
}

function handleScanSubmit(e) {
    e.preventDefault();
    const input = document.getElementById('barcodeInput');
    const code = input.value.trim();
    if (code) {
        processBarcode(code);
        input.value = '';
    }
    input.focus();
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
        telemetry.innerText = `Memproses ${code} (katalog statis)...`;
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

async function processBarcode(code) {
    if (isMappingBarcode) return;
    const branchSel = document.getElementById('branchSelect');
    const branchId = branchSel.value;
    const branchName = branchSel.options[branchSel.selectedIndex]?.dataset?.name || '';
    const telemetry = document.getElementById('lastScanTelemetry');

    if (!branchId) {
        triggerBeep('error');
        triggerScanVisualFX('error', 'PILIH CABANG!');
        branchSel.classList.remove('border-secondary');
        branchSel.classList.add('border-danger');
        telemetry.innerText = 'GAGAL: Pilih cabang terlebih dahulu!';
        Swal.fire({
            icon: 'warning',
            title: 'Cabang Wajib Dipilih!',
            text: 'Silakan pilih cabang terlebih dahulu sebelum melakukan scan barcode.',
            confirmButtonText: 'Pilih Cabang',
            confirmButtonColor: '#f59e0b'
        }).then(() => branchSel.focus());
        return;
    }

    triggerScanVisualFX('scanning');
    setScanLoading(true, code);
    await new Promise((r) => setTimeout(r, 180));

    const prod = staticCatalog.find((p) => p.barcode === code || p.sku.toLowerCase() === code.toLowerCase()) || null;
    setScanLoading(false);

    if (!prod) {
        triggerBeep('error');
        triggerScanVisualFX('error', 'BARCODE TIDAK ADA ✕');
        telemetry.innerText = `${code} (TIDAK TERDAFTAR)`;
        Swal.fire({
            icon: 'error',
            title: 'Barcode Tidak Terdaftar!',
            html: `Kode barcode <code class="font-mono fw-bold">${code}</code> belum terdaftar di katalog statis.`,
            confirmButtonText: 'Tutup',
            confirmButtonColor: '#e11d48'
        }).then(() => document.getElementById('barcodeInput').focus());
        return;
    }

    const existing = scanState.pending.find(i => i.barcode === prod.barcode && i.mode === scanState.mode && i.branchId === branchId);

    if (scanState.mode === 'out') {
        const currentTotal = existing ? (existing.uomQtys[prod.unit] || 0) : 0;
        if (currentTotal + 1 > prod.stock) {
            triggerBeep('error');
            triggerScanVisualFX('error', `STOK MAKS ${prod.stock}`);
            telemetry.innerText = `${prod.barcode} (STOK HABIS / MAKS ${prod.stock})`;
            scanToast.fire({ icon: 'warning', title: 'Stok Tidak Cukup', text: `Maksimal stok ${prod.item_name}: ${prod.stock} ${prod.unit}.` });
            return;
        }
    }

    if (existing) {
        existing.uomQtys[prod.unit] = (existing.uomQtys[prod.unit] || 0) + 1;
    } else {
        const initialUomQtys = {};
        (prod.uoms || ['Karton', 'Pack', 'Pcs']).forEach((u) => {
            initialUomQtys[u] = (u === prod.unit) ? 1 : 0;
        });
        scanState.pending.unshift({
            itemId: prod.item_id,
            barcode: prod.barcode,
            sku: prod.sku,
            name: prod.item_name,
            cat: prod.cat,
            stock: prod.stock,
            unit: prod.unit,
            uoms: prod.uoms,
            mode: scanState.mode,
            branchId: branchId,
            branch: branchName,
            uomQtys: initialUomQtys
        });
    }

    triggerBeep('scan');
    triggerScanVisualFX('locked', `TIITT! ${prod.sku}`);
    telemetry.innerText = `${prod.barcode} · ${prod.sku} · ${branchName} [${scanState.mode.toUpperCase()}]`;
    renderPendingConfirmBox();
    scanToast.fire({
        icon: 'info',
        title: `Siap Konfirm: ${prod.sku} (${scanState.mode.toUpperCase()})`,
        text: `${prod.item_name} (+1 ${prod.unit}) — atur box UOM lalu klik Konfirm`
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
        const modeBadge = entry.mode === 'out' ? '<span class="badge bg-danger fs-9">OUT</span>' : '<span class="badge bg-success fs-9">IN</span>';
        const uomBoxesHtml = entry.uoms.map((uom) => {
            const qtyVal = entry.uomQtys[uom] ?? 0;
            return `
                <div class="rounded-3 p-2 flex-fill" style="min-width: 112px; background: rgba(255,255,255,0.05); border: 1px solid ${qtyVal > 0 ? 'var(--scan-accent)' : 'rgba(148,163,184,0.22)'};">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="font-mono fs-9 fw-bold text-white">${uom}</span>
                        ${uom === entry.unit ? '<span class="badge bg-primary-subtle text-primary" style="font-size: 9px;">Default</span>' : ''}
                    </div>
                    <div class="input-group input-group-sm">
                        <button class="btn btn-outline-secondary text-white px-2" type="button" onclick="changePendingUomQty(${idx}, '${uom}', -1)">-</button>
                        <input type="number" class="form-control text-center fw-bold bg-dark text-white border-secondary px-1" value="${qtyVal}" min="0"
                               onchange="setPendingUomQty(${idx}, '${uom}', this.value)">
                        <button class="btn btn-outline-secondary text-white px-2" type="button" onclick="changePendingUomQty(${idx}, '${uom}', 1)">+</button>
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
                            <span class="badge bg-primary-subtle text-primary font-mono fs-9">${entry.sku}</span>
                            <span class="badge bg-info-subtle text-info-emphasis font-mono fs-9"><i class="fa-solid fa-location-dot me-1"></i>${entry.branch}</span>
                            <span class="font-mono fs-9 text-secondary">${entry.barcode}</span>
                        </div>
                        <div class="fw-bold text-white fs-8 text-truncate mt-1">${entry.name}</div>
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

function changePendingUomQty(idx, uom, delta) {
    const entry = scanState.pending[idx];
    if (!entry) return;
    let next = (entry.uomQtys[uom] || 0) + delta;
    if (next < 0) next = 0;
    if (entry.mode === 'out' && uom === entry.unit && next > entry.stock) {
        triggerBeep('error');
        scanToast.fire({ icon: 'warning', title: 'Batas Stok', text: `Maksimal stok: ${entry.stock} ${entry.unit}.` });
        next = entry.stock;
    }
    entry.uomQtys[uom] = next;
    renderPendingConfirmBox();
}

function setPendingUomQty(idx, uom, val) {
    const entry = scanState.pending[idx];
    if (!entry) return;
    let next = parseInt(val || 0, 10);
    if (isNaN(next) || next < 0) next = 0;
    if (entry.mode === 'out' && uom === entry.unit && next > entry.stock) {
        triggerBeep('error');
        next = entry.stock;
    }
    entry.uomQtys[uom] = next;
    renderPendingConfirmBox();
}

function removePendingItem(idx) {
    scanState.pending.splice(idx, 1);
    renderPendingConfirmBox();
}

function commitStaticEntries(entries) {
    entries.forEach((entry) => {
        Object.entries(entry.uomQtys)
            .filter(([, q]) => q > 0)
            .forEach(([uom, qty]) => {
                scanState.logs.unshift({
                    id: ++scanState.nextLogId,
                    barcode: entry.barcode,
                    sku: entry.sku,
                    name: entry.name,
                    cat: entry.cat,
                    mode: entry.mode,
                    branch: entry.branch,
                    qty: qty,
                    uom: uom,
                    time: 'Baru saja',
                });
            });
    });
}

function confirmPendingItem(idx) {
    const entry = scanState.pending[idx];
    if (!entry) return;
    const activeUoms = Object.entries(entry.uomQtys).filter(([, q]) => q > 0);
    if (activeUoms.length === 0) {
        triggerBeep('error');
        Swal.fire({ icon: 'warning', title: 'Qty UOM Kosong!', text: 'Minimal 1 box UOM harus memiliki Qty > 0.' });
        return;
    }
    commitStaticEntries([entry]);
    scanState.pending.splice(idx, 1);
    triggerBeep('success');
    renderPendingConfirmBox();
    renderRiwayat(scanState.logs[0]?.id);
    scanToast.fire({ icon: 'success', title: `Terkonfirmasi: ${entry.sku}`, text: `${entry.name} ditambahkan ke riwayat (mode statis).` });
}

function confirmAllPending() {
    if (scanState.pending.length === 0) return;
    const valid = scanState.pending.filter(e => Object.values(e.uomQtys).some(q => q > 0));
    if (valid.length === 0) {
        triggerBeep('error');
        Swal.fire({ icon: 'warning', title: 'Qty UOM Kosong!', text: 'Minimal 1 box UOM harus memiliki Qty > 0.' });
        return;
    }
    commitStaticEntries(valid);
    scanState.pending = [];
    triggerBeep('success');
    renderPendingConfirmBox();
    renderRiwayat(scanState.logs[0]?.id);
    scanToast.fire({ icon: 'success', title: 'Semua Item Terkonfirmasi!', text: 'Ditambahkan ke riwayat (mode statis).' });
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
        const matchBranch = !branchFilter || entry.branch === branchFilter;
        const matchType = !typeFilter || entry.mode === typeFilter;
        const matchSearch = !search || `${entry.barcode} ${entry.sku} ${entry.name} ${entry.branch}`.toLowerCase().includes(search);
        return matchBranch && matchType && matchSearch;
    });

    if (filteredLogs.length === 0) {
        container.innerHTML = `<div class="text-center py-5 text-muted border rounded-4 bg-light"><i class="fa-solid fa-barcode fs-2 d-block mb-2 opacity-25"></i>Tidak ada riwayat scan.</div>`;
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
                return `
                    <tr class="${highlightId === entry.id ? 'row-flash-in' : ''}">
                        <td class="ps-3">
                            <strong class="text-dark d-block">${entry.name}</strong>
                            <div class="d-flex flex-wrap gap-1 mt-1">
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle font-mono fs-9">${entry.sku}</span>
                                <span class="badge bg-light text-secondary border font-mono fs-9">${entry.barcode}</span>
                            </div>
                        </td>
                        <td class="text-nowrap">${tipeBadge}</td>
                        <td class="text-nowrap"><span class="fw-bold text-dark">${entry.qty}</span> <span class="badge bg-light text-dark border font-mono ms-1">${entry.uom}</span></td>
                        <td class="text-nowrap"><span class="d-block fs-8 text-muted">${entry.time}</span><span class="badge bg-success text-white fs-9"><i class="fa-solid fa-check me-1"></i>Terkonfirmasi</span></td>
                        <td class="pe-3 text-end"><button type="button" class="btn btn-sm btn-light border text-danger" onclick="removeLogItemById(${entry.id})"><i class="fa-solid fa-trash"></i></button></td>
                    </tr>
                `;
            }).join('');

            return `
                <div class="border rounded-4 overflow-hidden bg-white shadow-xs">
                    <div class="px-3 py-2 bg-light border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-2 bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width: 26px; height: 26px;"><i class="fa-solid fa-warehouse fs-9"></i></span>
                            <span class="fw-extrabold text-dark fs-7">${branch}</span>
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
                                    <tr><th class="ps-3">Barang, SKU & Barcode</th><th>Tipe</th><th>Qty & UOM</th><th>Waktu & Status</th><th class="pe-3 text-end">Aksi</th></tr>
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
    document.getElementById('totalQtyBadge').innerText = filteredLogs.reduce((s, i) => s + i.qty, 0) + ' Unit';
}

function removeLogItemById(id) {
    scanState.logs = scanState.logs.filter(i => i.id !== id);
    renderRiwayat();
}

async function startCameraScanner() {
    if (cameraActive || typeof Html5Qrcode === 'undefined') return;
    document.getElementById('cameraStandbyOverlay').style.display = 'none';
    document.getElementById('qrReader').style.display = 'block';
    document.getElementById('cameraControlsBar').classList.remove('d-none');
    document.getElementById('cameraControlsBar').classList.add('d-flex');
    document.getElementById('cameraStatusPill').innerHTML = '<i class="fa-solid fa-circle-dot me-1 text-success"></i> Live';

    try {
        html5QrCode = new Html5Qrcode('qrReader');
        await html5QrCode.start(
            { facingMode: currentFacingMode },
            { fps: 12, qrbox: { width: 220, height: 130 } },
            (decodedText) => {
                const now = Date.now();
                if (decodedText === lastDecodedCode && (now - lastDecodedTime) < 1500) return;
                lastDecodedCode = decodedText;
                lastDecodedTime = now;
                processBarcode(decodedText.trim());
            },
            () => {}
        );
        cameraActive = true;
    } catch (err) {
        stopCameraScanner();
        Swal.fire('Akses Kamera Gagal', 'Izin kamera ditolak atau perangkat tidak memiliki kamera.', 'warning');
    }
}

async function stopCameraScanner() {
    if (html5QrCode && cameraActive) {
        try { await html5QrCode.stop(); await html5QrCode.clear(); } catch (e) {}
    }
    cameraActive = false;
    document.getElementById('qrReader').style.display = 'none';
    document.getElementById('cameraStandbyOverlay').style.display = 'block';
    document.getElementById('cameraControlsBar').classList.add('d-none');
    document.getElementById('cameraStatusPill').innerHTML = '<i class="fa-solid fa-video-slash me-1 text-warning"></i> Standby';
}

async function switchCameraFacing() {
    currentFacingMode = (currentFacingMode === 'environment') ? 'user' : 'environment';
    if (cameraActive) { await stopCameraScanner(); await startCameraScanner(); }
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
    switchScanMode(scanState.mode);
    renderRiwayat();
});
</script>
@endpush
