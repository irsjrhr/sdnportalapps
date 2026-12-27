<!-- Splash Screen Curtain Loader -->
<div class="splash_screen" id="appSplashScreen" role="status" aria-live="polite"
    aria-label="Memuat {{ $appName ?? 'SDN Portal Apps' }}">
    <div class="container_content">
        <div class="content_screen left"></div>
        <div class="content_screen right"></div>
        <div class="splash_center_box">
            <div class="splash_icon_badge mb-3">
                <img src="{{ asset('assets/img/sdn.png') }}" alt="SDN Portal Apps Logo"
                    class="w-100 h-100 object-fit-contain"
                    onerror="this.onerror=null; this.src='https://cdn-icons-png.flaticon.com/512/906/906338.png';">
            </div>
            <h4 class="fw-extrabold text-white text-center mb-1 tracking-tight">
                {{ strtoupper($appName ?? 'SDN PORTAL APPS') }}
            </h4>
            <p class="text-white-50 fs-8 text-center mb-2">
                Unified Enterprise Portal &bull; Workspace, HR, Warehouse &amp; Monitoring
            </p>
            <div class="d-flex flex-wrap align-items-center justify-content-center gap-1.5 mb-3">
                <span
                    class="badge bg-white bg-opacity-10 text-white-50 border border-white border-opacity-10 rounded-pill px-2 py-1"
                    style="font-size: 0.65rem;">
                    <i class="fa-solid fa-layer-group text-primary me-1"></i>Workspace
                </span>
                <span
                    class="badge bg-white bg-opacity-10 text-white-50 border border-white border-opacity-10 rounded-pill px-2 py-1"
                    style="font-size: 0.65rem;">
                    <i class="fa-solid fa-users-gear text-info me-1"></i>Master HR &amp; RBAC
                </span>
                <span
                    class="badge bg-white bg-opacity-10 text-white-50 border border-white border-opacity-10 rounded-pill px-2 py-1"
                    style="font-size: 0.65rem;">
                    <i class="fa-solid fa-barcode text-warning me-1"></i>Warehouse
                </span>
                <span
                    class="badge bg-white bg-opacity-10 text-white-50 border border-white border-opacity-10 rounded-pill px-2 py-1"
                    style="font-size: 0.65rem;">
                    <i class="fa-solid fa-heart-pulse text-success me-1"></i>Monitoring
                </span>
            </div>
            <div class="splash_loading_bar">
                <div class="splash_loading_progress"></div>
            </div>

            <!-- Emergency Stuck Bypass Trigger -->
            <div class="splash_stuck_handler mt-3 text-center" id="splashStuckHandler" style="display: none;">
                <button type="button"
                    class="btn btn-sm btn-outline-light rounded-pill px-3.5 py-1.5 fs-8 fw-semibold shadow d-inline-flex align-items-center gap-2"
                    id="btnDismissSplashForce"
                    onclick="if(window.SplashScreen) window.SplashScreen.dismiss(true); else { document.getElementById('appSplashScreen').classList.add('loaded'); document.getElementById('appSplashScreen').style.display='none'; }">
                    <i class="fa-solid fa-bolt-lightning text-warning"></i>
                    <span>Lewati Loading (Buka Halaman)</span>
                </button>
                <span class="d-block text-white-50 fs-9 mt-1.5 opacity-75">Halaman belum terbuka? Klik tombol di atas
                    untuk langsung masuk.</span>
            </div>
        </div>
    </div>
</div>

<!-- Instant Native Anti-Stuck & Back/Forward Navigation Guard Script -->
<script>
    (function() {
        function forceDismissSplash() {
            var el = document.getElementById('appSplashScreen');
            if (el) {
                el.classList.add('loaded');
                el.style.opacity = '0';
                el.style.visibility = 'hidden';
                el.style.display = 'none';
                el.style.pointerEvents = 'none';
            }
            if (window.SplashScreen) {
                window.SplashScreen.isDismissed = true;
            }
        }

        try {
            var navEntries = performance.getEntriesByType && performance.getEntriesByType('navigation');
            var navType = navEntries && navEntries.length ? navEntries[0].type : '';
            var legacyType = performance.navigation ? performance.navigation.type : 0;
            if (navType === 'back_forward' || legacyType === 2) {
                forceDismissSplash();
            }
        } catch (e) {}

        window.addEventListener('pageshow', function(event) {
            if (event.persisted) {
                forceDismissSplash();
            }
        });

        window.addEventListener('popstate', function() {
            forceDismissSplash();
        });

        window.addEventListener('pagehide', function() {
            forceDismissSplash();
        });
    })();
</script>
