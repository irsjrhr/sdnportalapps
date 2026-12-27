@if (!($table_ready ?? true))
    <div class="alert alert-warning border rounded-4 d-flex align-items-center gap-3 mb-4">
        <i class="fa-solid fa-triangle-exclamation fs-5 text-warning"></i>
        <div class="fs-7">
            <strong>Tabel <code>settings_ui_templates</code> belum tersedia di database.</strong>
            Jalankan migration &amp; seeder terlebih dahulu sebelum menyimpan konfigurasi dinamis.
        </div>
    </div>
@endif

<!-- Target Scope Selector (Global Default vs Per-App dari tabel app) -->
<div class="card shadow-sm border rounded-4 bg-white p-4 mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <h2 class="h6 fw-bold mb-1 text-dark">Target Scope Aplikasi (<code>app</code>)</h2>
            <p class="text-muted fs-7 mb-0">Atur warna Secondary Sidebar secara <strong>Global Default</strong> atau buat override khusus per App dari tabel <code>app</code>.</p>
        </div>
        @if ($selected_app_id === null)
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Global Default</span>
        @elseif ($is_override)
            <span class="badge bg-success-subtle text-success border border-success-subtle">Custom App Override</span>
        @else
            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Mengikuti Global Default</span>
        @endif
    </div>

    <div class="row g-3 align-items-end">
        <div class="col-12 col-md-6">
            <label class="form-label fs-7 fw-bold">Pilih Target App</label>
            <select class="form-select fs-7 rounded-3" id="tplTargetAppSelect">
                <option value="global" {{ $selected_app_id === null ? 'selected' : '' }}>
                    Global Default (Berlaku untuk Semua App)
                </option>
                @foreach ($apps ?? [] as $app)
                    @php
                        $hasOverride = isset($templates) && $templates->has((string) $app->id);
                    @endphp
                    <option value="{{ $app->id }}" {{ (int) $selected_app_id === (int) $app->id ? 'selected' : '' }}>
                        {{ $app->name }} ({{ $app->slug }}){{ $hasOverride ? ' ★ Custom' : '' }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-6">
            <label class="form-label fs-7 fw-bold">Nama Template</label>
            <input type="text" class="form-control fs-7 rounded-3 ui-tpl-input" id="tplTemplateName"
                   value="{{ $active_template['template_name'] ?? 'Global Default' }}"
                   placeholder="Mis. Workspace Slate / Barcode Dark">
        </div>
    </div>
</div>

<!-- Warna Secondary Sidebar -->
<div class="card shadow-sm border rounded-4 bg-white p-4">
    <div class="d-flex align-items-center justify-content-between mb-2">
        <div>
            <h2 class="h6 fw-bold mb-1 text-dark">Warna Secondary Sidebar</h2>
            <p class="text-muted fs-7 mb-0">Atur warna latar panel sidebar kedua (<code>#nav_project_sidebar</code>) dengan kontras teks otomatis.</p>
        </div>
        <span class="badge bg-info-subtle text-info border border-info-subtle">Live Apply</span>
    </div>

    @php
        $currentSb2Bg = strtolower((string) ($active_template['secondary_sidebar_bg'] ?? '#ffffff'));
        $sb2LightPresets = [
            ['label' => 'Clean White',  'hex' => '#ffffff'],
            ['label' => 'Cool Slate',   'hex' => '#f1f5f9'],
            ['label' => 'Warm Gray',    'hex' => '#f5f5f4'],
            ['label' => 'Soft Indigo',  'hex' => '#eef2ff'],
            ['label' => 'Sky Mist',     'hex' => '#f0f9ff'],
            ['label' => 'Mint Frost',   'hex' => '#ecfdf5'],
            ['label' => 'Soft Amber',   'hex' => '#fffbeb'],
            ['label' => 'Butter Cream', 'hex' => '#fef9c3'],
            ['label' => 'Warm Lemon',   'hex' => '#fef08a'],
            ['label' => 'Golden Glow',  'hex' => '#fde047'],
            ['label' => 'Blush Rose',   'hex' => '#fff1f2'],
        ];
        $sb2DarkPresets = [
            ['label' => 'Dark Slate',    'hex' => '#0f172a'],
            ['label' => 'Charcoal',      'hex' => '#18181b'],
            ['label' => 'Midnight Navy', 'hex' => '#1e1b4b'],
            ['label' => 'Deep Ocean',    'hex' => '#0c4a6e'],
            ['label' => 'Forest Pine',   'hex' => '#064e3b'],
            ['label' => 'Royal Plum',    'hex' => '#3b0764'],
            ['label' => 'Dark Mustard',  'hex' => '#854d0e'],
            ['label' => 'Antique Gold',  'hex' => '#713f12'],
            ['label' => 'Bronze Ochre',  'hex' => '#422006'],
            ['label' => 'Espresso',      'hex' => '#292524'],
            ['label' => 'Crimson Dark',  'hex' => '#4c0519'],
        ];
    @endphp

    <div class="mt-3" id="tplSb2Group">
        <div class="fs-8 fw-bold text-uppercase text-muted mb-2">Light &amp; Soft</div>
        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
            @foreach ($sb2LightPresets as $preset)
                <button type="button"
                    class="btn btn-sm btn-light border rounded-3 px-3 py-2 d-flex align-items-center gap-2 tpl-sb2-btn {{ $currentSb2Bg === $preset['hex'] ? 'border-primary fw-semibold' : '' }}"
                    data-sb2-bg="{{ $preset['hex'] }}">
                    <span class="rounded-circle border d-inline-block" style="width: 14px; height: 14px; background: {{ $preset['hex'] }};"></span>
                    <span class="fs-7">{{ $preset['label'] }}</span>
                </button>
            @endforeach
        </div>

        <div class="fs-8 fw-bold text-uppercase text-muted mb-2">Dark &amp; Rich</div>
        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
            @foreach ($sb2DarkPresets as $preset)
                <button type="button"
                    class="btn btn-sm btn-light border rounded-3 px-3 py-2 d-flex align-items-center gap-2 tpl-sb2-btn {{ $currentSb2Bg === $preset['hex'] ? 'border-primary fw-semibold' : '' }}"
                    data-sb2-bg="{{ $preset['hex'] }}">
                    <span class="rounded-circle border d-inline-block" style="width: 14px; height: 14px; background: {{ $preset['hex'] }};"></span>
                    <span class="fs-7">{{ $preset['label'] }}</span>
                </button>
            @endforeach
        </div>

        <div class="d-inline-flex align-items-center gap-2 border rounded-3 px-3 py-1.5 bg-light">
            <label for="tplSb2CustomColor" class="fs-8 fw-semibold text-muted mb-0">Custom Color:</label>
            <input type="color" class="form-control form-control-color border-0 p-0 bg-transparent" id="tplSb2CustomColor"
                   value="{{ $currentSb2Bg }}" title="Pilih Warna Custom Secondary Sidebar" style="width: 28px; height: 24px;">
            <span class="fs-8 font-monospace text-dark" id="tplSb2HexLabel">{{ $currentSb2Bg }}</span>
        </div>
    </div>
</div>

<!-- Font Secondary Sidebar -->
@php
    $currentSb2Font = (string) ($active_template['secondary_sidebar_font'] ?? 'Plus Jakarta Sans');
    $sb2FontPresets = [
        ['label' => 'Plus Jakarta Sans', 'desc' => 'Default Modern'],
        ['label' => 'Inter',             'desc' => 'Clean UI'],
        ['label' => 'Poppins',           'desc' => 'Geometric'],
        ['label' => 'Roboto',            'desc' => 'Classic Material'],
        ['label' => 'Nunito',            'desc' => 'Soft Rounded'],
        ['label' => 'DM Sans',           'desc' => 'Minimalist'],
        ['label' => 'JetBrains Mono',    'desc' => 'Developer Mono'],
        ['label' => 'System Default',    'desc' => 'OS Native Font'],
    ];
@endphp
<div class="card shadow-sm border rounded-4 bg-white p-4 mt-4">
    <div class="d-flex align-items-center justify-content-between mb-2">
        <div>
            <h2 class="h6 fw-bold mb-1 text-dark">Font Secondary Sidebar</h2>
            <p class="text-muted fs-7 mb-0">Pilih jenis huruf untuk seluruh label menu dan section pada sidebar kedua (<code>#nav_project_sidebar</code>).</p>
        </div>
        <span class="badge bg-info-subtle text-info border border-info-subtle">Live Apply</span>
    </div>

    <div class="row g-2 mt-2" id="tplSb2FontGroup">
        @foreach ($sb2FontPresets as $fp)
            @php
                $isActiveFont = $currentSb2Font === $fp['label'];
                $previewFamily = $fp['label'] === 'System Default'
                    ? 'system-ui, -apple-system, sans-serif'
                    : "'{$fp['label']}', sans-serif";
            @endphp
            <div class="col-6 col-md-3">
                <button type="button"
                    class="btn btn-light border rounded-3 w-100 p-2.5 text-start tpl-sb2-font-btn {{ $isActiveFont ? 'border-primary bg-primary-subtle bg-opacity-25 fw-semibold' : '' }}"
                    data-sb2-font="{{ $fp['label'] }}">
                    <div class="fs-5 fw-bold text-dark lh-1 mb-1" style="font-family: {{ $previewFamily }};">Aa Bb</div>
                    <div class="fs-8 fw-semibold text-dark text-truncate" style="font-family: {{ $previewFamily }};">{{ $fp['label'] }}</div>
                    <div class="fs-9 text-muted">{{ $fp['desc'] }}</div>
                </button>
            </div>
        @endforeach
    </div>

    <!-- Warna Font Secondary Sidebar -->
    @php
        $currentSb2FontColor = strtolower((string) ($active_template['secondary_sidebar_font_color'] ?? 'auto'));
        $sb2FontColorPresets = [
            ['label' => 'Dark Slate', 'hex' => '#0f172a'],
            ['label' => 'Slate',      'hex' => '#334155'],
            ['label' => 'Navy Blue',  'hex' => '#1e3a8a'],
            ['label' => 'Indigo',     'hex' => '#4338ca'],
            ['label' => 'Pure White', 'hex' => '#ffffff'],
            ['label' => 'Soft White', 'hex' => '#f8fafc'],
            ['label' => 'Soft Gold',  'hex' => '#fef08a'],
            ['label' => 'Soft Mint',  'hex' => '#a7f3d0'],
        ];
        $pickerFontColor = preg_match('/^#[0-9a-f]{6}$/', $currentSb2FontColor) ? $currentSb2FontColor : '#0f172a';
    @endphp
    <div class="pt-3 mt-3 border-top">
        <div class="fs-8 fw-bold text-uppercase text-muted mb-2">Warna Teks / Font Sidebar</div>
        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
            <button type="button"
                class="btn btn-sm btn-light border rounded-3 px-3 py-2 d-flex align-items-center gap-2 tpl-sb2-font-color-btn {{ $currentSb2FontColor === 'auto' ? 'border-primary fw-semibold' : '' }}"
                data-sb2-font-color="auto">
                <i class="fa-solid fa-wand-magic-sparkles text-primary fs-8"></i>
                <span class="fs-7">Auto (Kontras Otomatis)</span>
            </button>
            @foreach ($sb2FontColorPresets as $fc)
                <button type="button"
                    class="btn btn-sm btn-light border rounded-3 px-3 py-2 d-flex align-items-center gap-2 tpl-sb2-font-color-btn {{ $currentSb2FontColor === $fc['hex'] ? 'border-primary fw-semibold' : '' }}"
                    data-sb2-font-color="{{ $fc['hex'] }}">
                    <span class="rounded-circle border d-inline-block" style="width: 14px; height: 14px; background: {{ $fc['hex'] }};"></span>
                    <span class="fs-7">{{ $fc['label'] }}</span>
                </button>
            @endforeach
        </div>

        <div class="d-inline-flex align-items-center gap-2 border rounded-3 px-3 py-1.5 bg-light">
            <label for="tplSb2FontCustomColor" class="fs-8 fw-semibold text-muted mb-0">Custom Font Color:</label>
            <input type="color" class="form-control form-control-color border-0 p-0 bg-transparent" id="tplSb2FontCustomColor"
                   value="{{ $pickerFontColor }}" title="Pilih Warna Font Custom" style="width: 28px; height: 24px;">
            <span class="fs-8 font-monospace text-dark" id="tplSb2FontHexLabel">{{ $currentSb2FontColor }}</span>
        </div>
    </div>
</div>

<input type="hidden" id="tplStateSb2Bg" value="{{ $currentSb2Bg }}">
<input type="hidden" id="tplStateSb2Font" value="{{ $currentSb2Font }}">
<input type="hidden" id="tplStateSb2FontColor" value="{{ $currentSb2FontColor }}">
