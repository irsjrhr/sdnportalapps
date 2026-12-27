<?php

namespace App\Http\Controllers\Entry;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EntryController extends Controller
{
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: VIEW / CLIENT FE (Entry Hub — Bebas Autorisasi Modul)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menampilkan halaman Entry Hub yang dapat diakses oleh seluruh pengguna terautentikasi
     * tanpa terikat autorisasi role atau permission modul apa pun.
     *
     * @route GET /entry (entry.index)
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
                    ['label' => 'Master Barang Barcode', 'url' => route('barcode-warehouse.items'), 'allowed' => $canAccess('master.barcode-items.view')],
                    ['label' => 'Kategori Barang Barcode', 'url' => route('barcode-warehouse.categories'), 'allowed' => $canAccess('master.barcode-categories.view')],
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
                'key' => 'barcode-warehouse',
                'title' => 'Barcode Warehouse',
                'subtitle' => 'WMS Scanner & Inventory Control',
                'description' => 'Terminal scanner barcode IN/OUT, dashboard stok gudang, manajemen scan, dan log mutasi.',
                'icon' => 'fa-solid fa-barcode',
                'accent' => 'success',
                'url' => route('barcode-warehouse.scanner'),
                'accessible' => $canAccess('barcode-warehouse.scanner.view'),
                'links' => [
                    ['label' => 'Scanner (IN / OUT)', 'url' => route('barcode-warehouse.scanner'), 'allowed' => $canAccess('barcode-warehouse.scanner.view')],
                    ['label' => 'Dashboard Inventory', 'url' => route('barcode-warehouse.dashboard'), 'allowed' => $canAccess('barcode-warehouse.dashboard.view')],
                    ['label' => 'Manage Data Scan', 'url' => route('barcode-warehouse.scans'), 'allowed' => $canAccess('barcode-warehouse.scans.view')],
                    ['label' => 'Log Mutasi Stok', 'url' => route('barcode-warehouse.mutations'), 'allowed' => $canAccess('barcode-warehouse.mutations.view')],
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

        $apps = collect($allApps)
            ->map(function (array $app): array {
                $allowedLinks = array_values(array_filter($app['links'], fn(array $link) => (bool) ($link['allowed'] ?? false)));
                $app['links'] = $allowedLinks;
                $app['primary_url'] = $app['accessible']
                    ? $app['url']
                    : ($allowedLinks[0]['url'] ?? $app['url']);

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
}
