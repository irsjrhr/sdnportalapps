@php
    $appName = config('app.name', 'SDN Portal Apps');
    $currentModule = $currentModule ?? 'workspace';
    $currentPage = $currentPage ?? 'dashboard';
    $fullTitle = isset($pageTitle) && $pageTitle !== '' ? $appName . ' | ' . $pageTitle : $appName;
    $metaDescription =
        $metaDescription ??
        'SDN Portal Apps — Platform portal enterprise terpadu untuk Workspace Project & Documentation CMS, Master HR & RBAC, Cardstock, serta Infrastructure Monitoring.';
    $hideSidebar = isset($hideSidebar) ? (bool) $hideSidebar : false;
    $hideNavbar = isset($hideNavbar) ? (bool) $hideNavbar : false;
    $includeTracker = isset($includeTracker) ? (bool) $includeTracker : true;
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="application-name" content="{{ $appName }}">
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="author" content="SDN Enterprise Platform">
    <meta name="theme-color" content="#0f172a">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $appName }}">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">

    <link rel="icon" type="image/png" href="{{ asset('assets/img/sdnicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/img/sdnicon.png') }}">

    <title>{{ $fullTitle }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Nunito:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700&family=Roboto:wght@400;500;700&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5 CSS (Local Self-Hosted) -->
    <link href="{{ asset('assets/vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- FontAwesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom Unified Stylesheet -->
    <link rel="stylesheet"
        href="{{ asset('assets/css/styles.css') }}?v={{ filemtime(public_path('assets/css/styles.css')) }}">
    <link rel="stylesheet"
        href="{{ asset('assets/css/layout.css') }}?v={{ filemtime(public_path('assets/css/layout.css')) }}">

    @stack('styles')
</head>

<body class="bg-main">
    @include('layouts.partials.splash_screen', ['appName' => $appName])

    <div class="app-container d-flex">
        @if (!$hideSidebar)
            @include('layouts.partials.sidebar', [
                'currentModule' => $currentModule,
                'currentPage' => $currentPage,
            ])
        @endif

        <!-- Main Content Area -->
        <main class="main-content flex-grow-1 d-flex flex-column min-vh-100" style="min-width: 0;">
            @if (!$hideNavbar)
                @include('layouts.partials.navbar', [
                    'currentModule' => $currentModule,
                    'pageTitle' => $pageTitle ?? '',
                    'breadcrumbs' => $breadcrumbs ?? null,
                ])
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Toast Notification Container (Global CRUD Feedback) -->
    <div class="toast-container position-fixed top-0 end-0 p-3" id="appToastContainer" style="z-index: 1090;"></div>

    <!-- Core Libraries: jQuery, Bootstrap 5 Bundle JS & SweetAlert2 -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="{{ asset('assets/vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>

    <!-- Global SweetAlert2 & Toast Helper -->
    <script>
        window.showAppToast = function(message, type = 'success') {
            if (!message) return;

            if (typeof Swal !== 'undefined') {
                const swalIcon = type === 'danger' ? 'error' : (['success', 'error', 'warning', 'info', 'question']
                    .includes(type) ? type : 'info');
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: swalIcon,
                    title: message,
                    showConfirmButton: false,
                    timer: 3500,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.onmouseenter = Swal.stopTimer;
                        toast.onmouseleave = Swal.resumeTimer;
                    }
                });
                return;
            }

            const container = document.getElementById('appToastContainer');
            if (!container) return;

            const palette = {
                success: {
                    bg: 'text-bg-success',
                    icon: 'fa-circle-check',
                    title: 'Berhasil'
                },
                error: {
                    bg: 'text-bg-danger',
                    icon: 'fa-circle-exclamation',
                    title: 'Gagal'
                },
                danger: {
                    bg: 'text-bg-danger',
                    icon: 'fa-circle-exclamation',
                    title: 'Gagal'
                },
                warning: {
                    bg: 'text-bg-warning',
                    icon: 'fa-triangle-exclamation',
                    title: 'Peringatan'
                },
                info: {
                    bg: 'text-bg-primary',
                    icon: 'fa-circle-info',
                    title: 'Informasi'
                }
            };
            const cfg = palette[type] || palette.info;

            const toastEl = document.createElement('div');
            toastEl.className = `toast align-items-center ${cfg.bg} border-0 shadow-lg rounded-3 mb-2`;
            toastEl.setAttribute('role', 'alert');
            toastEl.setAttribute('aria-live', 'assertive');
            toastEl.setAttribute('aria-atomic', 'true');

            toastEl.innerHTML = `
                <div class="d-flex">
                    <div class="toast-body d-flex align-items-center gap-2 fs-7 fw-medium">
                        <i class="fa-solid ${cfg.icon} fs-6"></i>
                        <span></span>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            `;
            toastEl.querySelector('.toast-body span').textContent = message;
            container.appendChild(toastEl);

            const instance = new bootstrap.Toast(toastEl, {
                delay: 4000
            });
            toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
            instance.show();
        };

        window.appConfirm = function(message, options = {}) {
            if (typeof Swal !== 'undefined') {
                return Swal.fire({
                    icon: options.icon || 'warning',
                    title: options.title || 'Konfirmasi',
                    text: message || 'Yakin ingin melanjutkan tindakan ini?',
                    showCancelButton: true,
                    confirmButtonText: options.confirmText || 'Ya, Lanjutkan',
                    cancelButtonText: options.cancelText || 'Batal',
                    confirmButtonColor: options.confirmColor || '#dc2626',
                    cancelButtonColor: '#64748b',
                    reverseButtons: true,
                }).then((res) => Boolean(res.isConfirmed));
            }
            return Promise.resolve(window.confirm(message || 'Yakin ingin melanjutkan?'));
        };

        window.appAlert = function(message, type = 'info', title = '') {
            if (typeof Swal !== 'undefined') {
                const swalIcon = type === 'danger' ? 'error' : (['success', 'error', 'warning', 'info', 'question']
                    .includes(type) ? type : 'info');
                const defaultTitle = {
                    success: 'Berhasil',
                    error: 'Gagal',
                    warning: 'Peringatan',
                    info: 'Informasi'
                } [swalIcon] || 'Informasi';
                return Swal.fire({
                    icon: swalIcon,
                    title: title || defaultTitle,
                    text: message || '',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#2563eb',
                });
            }
            window.alert(message || '');
            return Promise.resolve();
        };

        document.addEventListener('DOMContentLoaded', function() {
            @if (session('success'))
                window.showAppToast(@json(session('success')), 'success');
            @endif
            @if (session('error'))
                window.showAppToast(@json(session('error')), 'error');
            @endif
            @if (session('warning'))
                window.showAppToast(@json(session('warning')), 'warning');
            @endif
            @if (session('status'))
                window.showAppToast(@json(session('status')), 'info');
            @endif
            @if ($errors->any())
                window.showAppToast(@json($errors->first()), 'error');
            @endif
        });
    </script>

    <!-- Application Core Script -->
    <script src="{{ asset('assets/js/app.js') }}"></script>
    <!-- Generic AJAX API Client & Debug Config -->
    <script>
        window.APP_API_CONFIG = {
            debug: {{ config('app.debug') ? 'true' : 'false' }}
        };
    </script>
    <script src="{{ asset('assets/js/api-client.js') }}"></script>
    <!-- Splash Screen Curtain Animation Controller -->
    <script src="{{ asset('assets/js/splash_screen.js') }}"></script>

    @if ($includeTracker)
        <!-- Centralized Documentation Tracker & Versioning Script -->
        <script src="{{ asset('assets/js/doc-tracker.js') }}"></script>
    @endif

    @auth
        {{-- Global Comments & Review Discussion Sidebar Drawer --}}
        @include('workspace.documentation.partials.comments_drawer')
        @include('workspace.documentation.partials.comments_scripts')
    @endauth

    @stack('scripts')

    <!-- Global UI View Templating Applier -->
    <script>
        (function() {
            function hexToRgb(hex) {
                const clean = (hex || '').replace('#', '').trim();
                if (!/^[0-9a-fA-F]{6}$/.test(clean)) return null;
                return {
                    r: parseInt(clean.slice(0, 2), 16),
                    g: parseInt(clean.slice(2, 4), 16),
                    b: parseInt(clean.slice(4, 6), 16),
                };
            }

            function isDarkColor(hex) {
                const rgb = hexToRgb(hex);
                if (!rgb) return false;
                const luminance = (0.299 * rgb.r + 0.587 * rgb.g + 0.114 * rgb.b) / 255;
                return luminance < 0.55;
            }

            window.applyUiTemplateConfig = function(cfg) {
                const sb2 = document.getElementById('nav_project_sidebar');
                if (!sb2) return;

                const font = cfg && (cfg.secondary_sidebar_font || cfg.secondarySidebarFont) ?
                    String(cfg.secondary_sidebar_font || cfg.secondarySidebarFont).trim() :
                    '';
                if (font && font !== 'System Default') {
                    sb2.style.setProperty('font-family',
                        `'${font}', 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif`);
                } else if (font === 'System Default') {
                    sb2.style.setProperty('font-family',
                        'system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif');
                } else {
                    sb2.style.removeProperty('font-family');
                }

                const bg = cfg && (cfg.secondary_sidebar_bg || cfg.secondarySidebarBg) ?
                    String(cfg.secondary_sidebar_bg || cfg.secondarySidebarBg).trim() :
                    '';
                const fontColorRaw = cfg && (cfg.secondary_sidebar_font_color || cfg.secondarySidebarFontColor) ?
                    String(cfg.secondary_sidebar_font_color || cfg.secondarySidebarFontColor).trim() :
                    'auto';
                const hasCustomFontColor = /^#[0-9a-fA-F]{6}$/.test(fontColorRaw);

                if ((!bg || bg.toLowerCase() === '#ffffff') && !hasCustomFontColor) {
                    sb2.classList.remove('sb2-themed');
                    sb2.classList.add('bg-white');
                    sb2.style.removeProperty('background-color');
                    ['--sb2-bg', '--sb2-text', '--sb2-muted', '--sb2-hover-bg', '--sb2-active-bg', '--sb2-border']
                    .forEach(v => sb2.style.removeProperty(v));
                    return;
                }

                const effectiveBg = bg || '#ffffff';
                const dark = isDarkColor(effectiveBg);
                sb2.classList.remove('bg-white');
                sb2.classList.add('sb2-themed');
                sb2.style.setProperty('background-color', effectiveBg, 'important');
                sb2.style.setProperty('--sb2-bg', effectiveBg);
                sb2.style.setProperty('--sb2-text', hasCustomFontColor ? fontColorRaw : (dark ? '#f8fafc' :
                    '#0f172a'));
                sb2.style.setProperty('--sb2-muted', hasCustomFontColor ?
                    `color-mix(in srgb, ${fontColorRaw} 72%, transparent)` : (dark ? '#cbd5e1' : '#475569'));
                sb2.style.setProperty('--sb2-hover-bg', dark ? 'rgba(255, 255, 255, 0.10)' :
                    'rgba(15, 23, 42, 0.06)');
                sb2.style.setProperty('--sb2-active-bg', dark ? 'rgba(255, 255, 255, 0.16)' :
                    'rgba(15, 23, 42, 0.09)');
                sb2.style.setProperty('--sb2-border', dark ? 'rgba(255, 255, 255, 0.12)' : '#e2e8f0');
            };

            if (window.innerWidth >= 992 && localStorage.getItem('sdn_desktop_sidebar_collapsed') === '1') {
                document.body.classList.add('sidebar-collapsed');
            }

            const serverUiTemplate = @json($resolvedUiTemplate ?? []);
            if (serverUiTemplate && typeof serverUiTemplate === 'object' && Object.keys(serverUiTemplate).length > 0) {
                window.applyUiTemplateConfig(serverUiTemplate);
            } else {
                try {
                    const saved = JSON.parse(localStorage.getItem('sdn_ui_template_config') || 'null');
                    if (saved && typeof saved === 'object') {
                        window.applyUiTemplateConfig(saved);
                    }
                } catch (e) {}
            }
        })();
    </script>
</body>

</html>
