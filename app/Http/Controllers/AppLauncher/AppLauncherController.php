<?php

namespace App\Http\Controllers\AppLauncher;

use App\Http\Controllers\Controller;
use App\Support\Navigation\AppLandingResolver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller App Launcher & App Entry Points (0-Query View Orchestrator).
 *
 * Menangani dua pintu masuk utama portal:
 * 1. App Launcher (/applauncher): halaman awal netral (bebas autorisasi modul) yang menampilkan
 *    ringkasan seluruh App yang boleh diakses user.
 * 2. App Entry Point (/master, /workspace, /cardstock, /monitoring, /setting): halaman
 *    launcher khusus per App yang hanya menampilkan section & kartu modul sesuai
 *    permission `.view` milik user (mengembalikan 403 bila 0 modul diizinkan).
 */
class AppLauncherController extends Controller
{
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: VIEW / CLIENT FE (App Launcher — Bebas Autorisasi Modul)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menampilkan halaman App Launcher yang dapat diakses oleh seluruh pengguna terautentikasi
     * tanpa terikat autorisasi role atau permission modul apa pun.
     *
     * @route GET /applauncher (applauncher.index)
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $isSuperAdmin = $user && method_exists($user, 'hasRole') && $user->hasRole('super admin');

        $canAccess = static function (?string $permission) use ($user, $isSuperAdmin): bool {
            if ($permission === null || $permission === '') {
                return true;
            }
            if ($isSuperAdmin) {
                return true;
            }

            return $user !== null && $user->can($permission);
        };

        $allApps = [
            [
                'key' => 'master',
                'title' => 'Master Admin',
                'subtitle' => 'RBAC, Apps, Modules & Master Data',
                'description' => 'Pusat pengaturan role, permission, module, user, matriks autorisasi aktif, dan master data.',
                'icon' => 'fa-regular fa-compass',
                'accent' => 'indigo',
                'url' => route('master.dashboard'),
                'accessible' => $canAccess('master.dashboard.view'),
                'links' => [
                    ['label' => 'Master Dashboard', 'url' => route('master.dashboard'), 'allowed' => $canAccess('master.dashboard.view')],
                    ['label' => 'Users & Role', 'url' => route('master.users'), 'allowed' => $canAccess('master.users.view')],
                    ['label' => 'Role Management', 'url' => route('master.role'), 'allowed' => $canAccess('master.role.view')],
                    ['label' => 'Master Barang Cardstock', 'url' => route('cardstock.items'), 'allowed' => $canAccess('master.cardstock-items.view')],
                    ['label' => 'Kategori Kegiatan Cardstock', 'url' => route('cardstock.categories'), 'allowed' => $canAccess('master.cardstock-categories.view')],
                    ['label' => 'Saldo Awal Bulan Cardstock', 'url' => route('cardstock.opening-balances'), 'allowed' => $canAccess('master.cardstock-opening-balance.view')],
                ],
            ],

            [
                'key' => 'workspace',
                'title' => 'Workspace',
                'subtitle' => 'Project Management & Collaboration',
                'description' => 'Kelola proyek, Kanban Board, Sprint, Timeline, Dokumentasi, SLA, dan diskusi tim.',
                'icon' => 'fa-solid fa-layer-group',
                'accent' => 'primary',
                'url' => route('workspace.kanban-project'),
                'accessible' => $canAccess('workspace.kanban-project.view'),
                'links' => [
                    ['label' => 'Kanban Project', 'url' => route('workspace.kanban-project'), 'allowed' => $canAccess('workspace.kanban-project.view')],
                    ['label' => 'Dashboard Workspace', 'url' => route('workspace.dashboard'), 'allowed' => $canAccess('workspace.dashboard.view')],
                    ['label' => 'Kanban Task', 'url' => route('workspace.kanban-task'), 'allowed' => $canAccess('workspace.kanban-task.view')],
                    ['label' => 'Calendar & Timeline', 'url' => route('workspace.timeline'), 'allowed' => $canAccess('workspace.timeline.view')],
                    ['label' => 'Teams', 'url' => route('workspace.teams'), 'allowed' => $canAccess('workspace.teams.view')],
                ],
            ],

            [
                'key' => 'monitoring',
                'title' => 'Monitoring',
                'subtitle' => 'Infrastructure, Database & Logs',
                'description' => 'Pantau server, traffic API, kapasitas database, domain/SSL, dan audit log sistem.',
                'icon' => 'fa-solid fa-sliders',
                'accent' => 'info',
                'url' => route('monitoring.dashboard'),
                'accessible' => $canAccess('monitoring.dashboard.view'),
                'links' => [
                    ['label' => 'Monitoring Dashboard', 'url' => route('monitoring.dashboard'), 'allowed' => $canAccess('monitoring.dashboard.view')],
                    ['label' => 'Network Dashboard', 'url' => route('monitoring.network.dashboard'), 'allowed' => $canAccess('monitoring.dashboard.view')],
                    ['label' => 'Database Monitoring', 'url' => route('monitoring.database'), 'allowed' => $canAccess('monitoring.database.view')],
                    ['label' => 'Servers', 'url' => route('monitoring.servers'), 'allowed' => $canAccess('monitoring.servers.view')],
                    ['label' => 'Traffic API', 'url' => route('monitoring.traffic'), 'allowed' => $canAccess('monitoring.traffic.view')],
                    ['label' => 'Domains & SSL', 'url' => route('monitoring.domains'), 'allowed' => $canAccess('monitoring.domains.view')],
                ],
            ],
            [
                'key' => 'cardstock',
                'title' => 'Cardstock',
                'subtitle' => 'WMS Scanner & Inventory Control',
                'description' => 'Terminal scanner barcode IN/OUT, dashboard stok gudang, manajemen scan, dan log mutasi.',
                'icon' => 'fa-solid fa-barcode',
                'accent' => 'success',
                'url' => route('cardstock.scanner'),
                'accessible' => $canAccess('cardstock.scanner.view'),
                'links' => [
                    ['label' => 'Scanner (IN / OUT)', 'url' => route('cardstock.scanner'), 'allowed' => $canAccess('cardstock.scanner.view')],
                    ['label' => 'Dashboard Inventory', 'url' => route('cardstock.dashboard'), 'allowed' => $canAccess('cardstock.dashboard.view')],
                    ['label' => 'Manage Data Scan', 'url' => route('cardstock.scans'), 'allowed' => $canAccess('cardstock.scans.view')],
                    ['label' => 'Log Mutasi Stok', 'url' => route('cardstock.mutations'), 'allowed' => $canAccess('cardstock.mutations.view')],
                ],
            ],
            [
                'key' => 'setting',
                'title' => 'Settings',
                'subtitle' => 'Account & UI View Templating',
                'description' => 'Konfigurasi akun pribadi, keamanan akun, dan UI View Templating Secondary Sidebar.',
                'icon' => 'fa-solid fa-gear',
                'accent' => 'secondary',
                'url' => route('setting.account'),
                'accessible' => $canAccess('setting.account.view'),
                'links' => [
                    ['label' => 'Account Information', 'url' => route('setting.account'), 'allowed' => $canAccess('setting.account.view')],
                    ['label' => 'Account Security', 'url' => route('setting.account-security'), 'allowed' => $canAccess('setting.account-security.view')],
                    ['label' => 'UI View Templating', 'url' => route('setting.ui-templating'), 'allowed' => $canAccess('setting.ui-templating.view')],
                ],
            ],
        ];

        // Saring daftar App untuk kartu App Launcher:
        // - `links` hanya menampilkan quick-link modul yang diizinkan.
        // - `primary_url` diarahkan ke App Entry Point kanonis (/master, /cardstock, dst.)
        //   agar user tanpa izin dashboard App tidak pernah terkena 403 saat membuka App.
        $apps = collect($allApps)
            ->map(function (array $app) use ($user): array {
                $allowedLinks = array_values(array_filter($app['links'], fn(array $link) => (bool) ($link['allowed'] ?? false)));
                $canAccessThisApp = AppLandingResolver::canAccessApp($user, $app['key']);
                $app['links'] = $allowedLinks;
                $app['accessible'] = $canAccessThisApp;
                $app['primary_url'] = AppLandingResolver::entryUrl($app['key']);

                return $app;
            })
            ->filter(fn(array $app) => $app['accessible'] || ! empty($app['links']))
            ->values()
            ->all();

        $roleNames = $user && method_exists($user, 'getRoleNames')
            ? $user->getRoleNames()->implode(', ')
            : '-';

        return view('entry.index', [
            'currentModule' => 'entry',
            'currentPage' => 'entry-home',
            'user' => $user,
            'roleNames' => $roleNames !== '' ? $roleNames : 'Tanpa Role',
            'isSuperAdmin' => $isSuperAdmin,
            'apps' => $apps,
        ]);
    }

    /**
     * Menampilkan halaman Entry Point khusus per App (/master, /workspace, /cardstock,
     * /monitoring, /setting) yang merender daftar section & kartu modul sesuai permission
     * `.view` milik user (App Entry Launcher).
     *
     * Alur penjagaan:
     * 1. Validasi `$appKey` terhadap katalog resmi `AppLandingResolver::appMeta()` (404 jika tidak dikenal).
     * 2. Saring section & modul via `AppLandingResolver::accessibleSectionsFor()` (section kosong otomatis dibuang).
     * 3. Jika user tidak memiliki izin pada satu pun modul di App tersebut, hentikan dengan 403
     *    berlabel `[Autorisasi Aplikasi]` agar konsisten dengan halaman error global.
     * 4. Jika user hanya memiliki tepat 1 modul terotorisasi pada App tersebut, langsung
     *    redirect ke URL modul tersebut tanpa transit di halaman kartu launcher.
     * 5. Jika user memiliki >= 2 modul, render view shared `entry.app_entry`.
     *
     * @route GET /master (master.entry)
     * @route GET /workspace (workspace.entry)
     * @route GET /cardstock (cardstock.entry)
     * @route GET /monitoring (monitoring.entry)
     * @route GET /setting (setting.entry)
     */
    public function appEntry(Request $request, string $appKey): View|RedirectResponse
    {
        // 1. Pastikan key App terdaftar di Single Source of Truth AppLandingResolver
        $appMeta = AppLandingResolver::appMeta($appKey);
        if (! $appMeta) {
            abort(404);
        }

        // 2. Ambil hanya section & modul yang permission `.view`-nya dimiliki user aktif
        $user = $request->user();
        $sections = AppLandingResolver::accessibleSectionsFor($user, $appKey);

        // 3. Tolak akses dengan 403 standar [Autorisasi Aplikasi] jika 0 modul diizinkan
        if (empty($sections)) {
            abort(403, "[Autorisasi Aplikasi] Anda tidak memiliki hak akses pada aplikasi '{$appMeta['title']}'.");
        }

        // 4. Hitung total modul terotorisasi; jika hanya 1 modul, langsung arahkan ke modul tersebut
        $totalModules = collect($sections)->sum(fn(array $sec) => count($sec['modules'] ?? []));
        if ($totalModules === 1) {
            $onlyModuleUrl = $sections[0]['modules'][0]['url'] ?? null;
            if (is_string($onlyModuleUrl) && $onlyModuleUrl !== '') {
                return redirect()->to($onlyModuleUrl);
            }
        }

        // 5. Render view shared `entry.app_entry` untuk user yang memiliki >= 2 modul
        $roleNames = $user && method_exists($user, 'getRoleNames')
            ? $user->getRoleNames()->implode(', ')
            : '-';

        return view('entry.app_entry', [
            'currentModule' => $appKey,
            'currentPage' => $appKey . '-entry',
            'appMeta' => $appMeta,
            'sections' => $sections,
            'totalModules' => $totalModules,
            'user' => $user,
            'roleNames' => $roleNames !== '' ? $roleNames : 'Tanpa Role',
        ]);
    }
}
