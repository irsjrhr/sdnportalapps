@extends('layouts.app')

@php
    $pageTitle = 'UI View Templating - Syncboard';
    $currentPage = 'setting-ui-templating';
    $currentModule = 'setting';
@endphp

@section('content')
    <!-- Page Header -->
    <section class="project-header p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="project-title-area d-flex align-items-center gap-3">
            <div class="project-icon-badge rounded-3 d-flex align-items-center justify-content-center text-white bg-primary">
                <i class="fa-solid fa-palette fs-4"></i>
            </div>
            <div>
                <h1 class="project-title h3 fw-extrabold mb-0">UI View Templating (Sidebar)</h1>
                <span class="text-muted fs-7">Atur warna Secondary Sidebar per App atau Global Default melalui tabel <code>settings_ui_templates</code></span>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-outline-secondary btn-sm rounded-3 px-3" id="btnResetUiTemplate">
                <i class="fa-solid fa-rotate-left me-1"></i> Reset / Hapus Override
            </button>
            <button type="button" class="btn btn-primary btn-sm rounded-3 px-3" id="btnSaveUiTemplate">
                <i class="fa-solid fa-floppy-disk me-1"></i> Simpan ke Database
            </button>
        </div>
    </section>

    <!-- Content Area -->
    <div class="view-wrapper flex-grow-1 p-4">
        <div class="row g-4">
            <!-- Left Configuration Column (Async Loaded from settings_ui_templates + app) -->
            <div class="col-12 col-xl-8" id="uiTemplatingAsyncContainer">
                <div class="card shadow-sm border rounded-4 bg-white p-5 text-center text-muted">
                    <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
                    Memuat konfigurasi Secondary Sidebar...
                </div>
            </div>

            <!-- Right Live Preview Column (Secondary Sidebar Only) -->
            <div class="col-12 col-xl-4">
                <div class="card shadow-sm border rounded-4 bg-white p-4 sticky-top" style="top: 84px;">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h2 class="h6 fw-bold mb-0 text-dark">Preview Secondary Sidebar</h2>
                        <span class="badge bg-success-subtle text-success border border-success-subtle fs-8">Real-Time</span>
                    </div>

                    <div class="border p-3 shadow-sm" id="uiTplPreviewSb2" style="border-radius: 12px; background: #ffffff;">
                        <div class="d-flex align-items-center justify-content-between pb-2 mb-3 border-bottom" id="uiTplPreviewSb2Head">
                            <div>
                                <div class="fw-bold fs-7" id="uiTplPreviewSb2Title">Master Settings</div>
                                <div class="fs-8" id="uiTplPreviewSb2Sub">Secondary Sidebar Panel</div>
                            </div>
                            <i class="fa-solid fa-chevron-down fs-8" id="uiTplPreviewSb2Icon"></i>
                        </div>
                        <div class="fs-8 fw-bold text-uppercase mb-2" id="uiTplPreviewSb2Section">General Settings</div>
                        <div class="px-2.5 py-2 rounded-3 fs-7 fw-semibold mb-1" id="uiTplPreviewSb2Active">
                            <i class="fa-solid fa-palette me-2"></i> UI View Templating
                        </div>
                        <div class="px-2.5 py-2 rounded-3 fs-7" id="uiTplPreviewSb2Item">
                            <i class="fa-regular fa-id-badge me-2"></i> Account Information
                        </div>
                    </div>

                    <div class="mt-3 pt-3 border-top fs-8 text-muted">
                        <i class="fa-solid fa-database me-1 text-primary"></i>
                        Disimpan di <code>settings_ui_templates</code> dengan relasi ke tabel <code>app</code>.
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const asyncUrl = "{{ route('setting.ui-templating.async') }}";
    const saveUrl = "{{ route('setting.ui-templating.save') }}";
    const resetUrl = "{{ route('setting.ui-templating.reset') }}";
    const $container = $('#uiTemplatingAsyncContainer');

    let currentAppId = 'global';

    function isDarkHex(hex) {
        const clean = (hex || '').replace('#', '').trim();
        if (!/^[0-9a-fA-F]{6}$/.test(clean)) return false;
        const r = parseInt(clean.slice(0, 2), 16);
        const g = parseInt(clean.slice(2, 4), 16);
        const b = parseInt(clean.slice(4, 6), 16);
        return (0.299 * r + 0.587 * g + 0.114 * b) / 255 < 0.55;
    }

    function collectState() {
        return {
            app_id: $('#tplTargetAppSelect').val() || 'global',
            template_name: $('#tplTemplateName').val() || '',
            secondary_sidebar_bg: $('#tplStateSb2Bg').val() || '#ffffff',
            secondary_sidebar_font: $('#tplStateSb2Font').val() || 'Plus Jakarta Sans',
            secondary_sidebar_font_color: $('#tplStateSb2FontColor').val() || 'auto',
        };
    }

    function renderPreview() {
        if (!$('#tplStateSb2Bg').length) return;
        const state = collectState();
        const sb2Bg = state.secondary_sidebar_bg || '#ffffff';
        const sb2Font = state.secondary_sidebar_font || 'Plus Jakarta Sans';
        const sb2FontColor = (state.secondary_sidebar_font_color || 'auto').trim();
        const hasCustomFontColor = /^#[0-9a-fA-F]{6}$/.test(sb2FontColor);
        const sb2Dark = isDarkHex(sb2Bg);
        const textMain = hasCustomFontColor ? sb2FontColor : (sb2Dark ? '#f8fafc' : '#0f172a');
        const textMuted = hasCustomFontColor ? sb2FontColor : (sb2Dark ? '#cbd5e1' : '#64748b');
        const activeBg = sb2Dark ? 'rgba(255,255,255,0.16)' : 'rgba(15,23,42,0.08)';
        const borderCol = sb2Dark ? 'rgba(255,255,255,0.14)' : '#e2e8f0';
        const fontCss = sb2Font === 'System Default'
            ? 'system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif'
            : `'${sb2Font}', 'Plus Jakarta Sans', system-ui, sans-serif`;

        $('#uiTplPreviewSb2').css({ backgroundColor: sb2Bg, borderColor: borderCol, fontFamily: fontCss });
        $('#uiTplPreviewSb2Head').css({ borderColor: borderCol });
        $('#uiTplPreviewSb2Title, #uiTplPreviewSb2Active').css({ color: textMain, opacity: 1 });
        $('#uiTplPreviewSb2Sub, #uiTplPreviewSb2Icon, #uiTplPreviewSb2Section, #uiTplPreviewSb2Item').css({
            color: textMuted,
            opacity: hasCustomFontColor ? 0.72 : 1
        });
        $('#uiTplPreviewSb2Active').css({ backgroundColor: activeBg });

        if (typeof window.applyUiTemplateConfig === 'function') {
            window.applyUiTemplateConfig(state);
        }
    }

    function loadAsync(appId) {
        currentAppId = appId || 'global';
        AppApi.loadHtml(asyncUrl, { app_id: currentAppId }, $container, {
            onSuccess: function () {
                renderPreview();
            }
        });
    }

    $container.on('change', '#tplTargetAppSelect', function () {
        loadAsync($(this).val());
    });

    $container.on('click', '.tpl-sb2-btn', function () {
        const hex = $(this).data('sb2-bg');
        $('#tplStateSb2Bg').val(hex);
        $('#tplSb2CustomColor').val(hex);
        $('#tplSb2HexLabel').text(hex);
        $('.tpl-sb2-btn').removeClass('border-primary fw-semibold');
        $(this).addClass('border-primary fw-semibold');
        renderPreview();
    });

    $container.on('input', '#tplSb2CustomColor', function () {
        const hex = $(this).val();
        $('#tplStateSb2Bg').val(hex);
        $('#tplSb2HexLabel').text(hex);
        $('.tpl-sb2-btn').removeClass('border-primary fw-semibold');
        renderPreview();
    });

    $container.on('click', '.tpl-sb2-font-btn', function () {
        const fontName = $(this).data('sb2-font') || 'Plus Jakarta Sans';
        $('#tplStateSb2Font').val(fontName);
        $('.tpl-sb2-font-btn').removeClass('border-primary bg-primary-subtle bg-opacity-25 fw-semibold');
        $(this).addClass('border-primary bg-primary-subtle bg-opacity-25 fw-semibold');
        renderPreview();
    });

    $container.on('click', '.tpl-sb2-font-color-btn', function () {
        const val = $(this).data('sb2-font-color') || 'auto';
        $('#tplStateSb2FontColor').val(val);
        $('#tplSb2FontHexLabel').text(val);
        if (/^#[0-9a-fA-F]{6}$/.test(val)) {
            $('#tplSb2FontCustomColor').val(val);
        }
        $('.tpl-sb2-font-color-btn').removeClass('border-primary fw-semibold');
        $(this).addClass('border-primary fw-semibold');
        renderPreview();
    });

    $container.on('input', '#tplSb2FontCustomColor', function () {
        const hex = $(this).val();
        $('#tplStateSb2FontColor').val(hex);
        $('#tplSb2FontHexLabel').text(hex);
        $('.tpl-sb2-font-color-btn').removeClass('border-primary fw-semibold');
        renderPreview();
    });

    $('#btnSaveUiTemplate').on('click', function () {
        const payload = collectState();
        AppApi.post(saveUrl, payload, {
            onSuccess: function () {
                loadAsync(payload.app_id);
            }
        });
    });

    $('#btnResetUiTemplate').on('click', function () {
        const appId = $('#tplTargetAppSelect').val() || 'global';
        const msg = appId === 'global'
            ? 'Kembalikan warna Secondary Sidebar Global Default ke #ffffff?'
            : 'Hapus custom override App ini dan kembali mengikuti Global Default?';

        window.appConfirm(msg, { confirmText: 'Ya, Reset' }).then(function (confirmed) {
            if (!confirmed) return;
            AppApi.post(resetUrl, { app_id: appId }, {
                onSuccess: function () {
                    loadAsync(appId);
                }
            });
        });
    });

    loadAsync(currentAppId);
});
</script>
@endpush
