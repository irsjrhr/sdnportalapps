@php
    // =========================================================================
    // 1. RESOLUSI KONTEKS MODUL & HALAMAN AKTIF
    // Menentukan modul/app mana yang sedang dibuka agar rail & secondary
    // sidebar menampilkan menu yang sesuai (fallback default: 'workspace').
    // =========================================================================
    $currentModule = strtolower(
        request()->query('app') === 'cardstock' ? 'cardstock' : $currentModule ?? 'workspace',
    );
    $currentPage = strtolower($currentPage ?? '');

    // =========================================================================
    // 2. HELPER OTORISASI LEVEL APLIKASI ($canAppPerm)
    // Digunakan untuk memfilter item di Rail Utama (#sidebarRail), dropdown
    // Switch Module, dan menu Secondary Sidebar berdasarkan permission user.
    // Mendukung input null (terbuka), string tunggal, atau array (logika OR).
    // =========================================================================
    $canAppPerm = static function (string|array|null $perm): bool {
        if (!$perm) {
            return true;
        }

        // Ambil user yang sedang login saat ini
        $u = auth()->user();
        if (!$u) {
            return false;
        }
        // Role 'super admin' otomatis lolos seluruh pengecekan menu
        if ($u->hasRole('super admin')) {
            return true;
        }

        // Cek permission melalui Spatie/Laravel Gate (@can): lolos jika punya minimal 1 izin
        foreach ((array) $perm as $p) {
            if ($u->can($p)) {
                return true;
            }
        }
        return false;
    };

    // Daftar izin view per aplikasi agar ikon Rail & Switch Module tampil hanya jika user punya minimal 1 akses di app tsb
    $appPermissionsMap = [
        'master' => [
            'master.dashboard.view',
            'master.users.view',
            'master.role.view',
            'master.permission.view',
            'master.module.view',
            'master.app.view',
            'master.active-authorization.view',
            'master.sla-tier.view',
            'master.project-role.view',
            'master.project-module.view',
            'master.project-permission.view',
            'master.project-active-authorization.view',
            'master.cardstock-items.view',
            'master.cardstock-categories.view',
            'master.cardstock-opening-balance.view',
            'master.cabang.view',
            'master.departemen.view',
            'master.jabatan.view',
            'master.karyawan.view',
        ],
        'workspace' => [
            'workspace.kanban-project.view',
            'workspace.dashboard.view',
            'workspace.kanban-task.view',
            'workspace.timeline.view',
            'workspace.teams.view',
            'workspace.sla.view',
            'workspace.board.view',
            'workspace.messages.view',
            'workspace.category-status.view',
            'workspace.setting.view',
            'workspace.documentation.brd.view',
            'workspace.documentation.fsd.view',
            'workspace.documentation.prd.view',
            'workspace.documentation.erd.view',
            'workspace.documentation.blueprints.view',
            'workspace.documentation.tracking-version.view',
            'workspace.documentation.templates.view',
        ],
        'monitoring' => [
            'monitoring.dashboard.view',
            'monitoring.servers.view',
            'monitoring.traffic.view',
            'monitoring.database.view',
            'monitoring.domains.view',
            'monitoring.logs.models.view',
            'monitoring.logs.services.view',
            'monitoring.logs.logins.view',
        ],
        'cardstock' => [
            'cardstock.scanner.view',
            'cardstock.dashboard.view',
            'cardstock.scans.view',
            'cardstock.mutations.view',
        ],
        'setting' => ['setting.account.view', 'setting.account-security.view', 'setting.ui-templating.view'],
    ];

    // =========================================================================
    // 3. MENU RAIL UTAMA (#sidebarRail - Icon Far-Left)
    // URL setiap App diarahkan ke App Entry Point masing-masing (/master, /workspace,
    // /cardstock, /monitoring, /setting) yang menampilkan modul sesuai permission user.
    // =========================================================================
    $landingUrls = [
        'master' => \App\Support\Navigation\AppLandingResolver::entryUrl('master'),
        'workspace' => \App\Support\Navigation\AppLandingResolver::entryUrl('workspace'),
        'cardstock' => \App\Support\Navigation\AppLandingResolver::entryUrl('cardstock'),
        'monitoring' => \App\Support\Navigation\AppLandingResolver::entryUrl('monitoring'),
        'setting' => \App\Support\Navigation\AppLandingResolver::entryUrl('setting'),
    ];

    $railMenu = [
        [
            'title' => 'App Launcher',
            'url' => route('applauncher.index'),
            'icon' => 'fa-solid fa-grip fs-5',
            'key' => 'entry',
            'active' => $currentModule === 'entry',
            'permission' => null,
        ],
        [
            'title' => 'Master',
            'url' => $landingUrls['master'],
            'icon' => 'fa-regular fa-compass fs-5',
            'key' => 'master',
            'active' => $currentModule === 'master',
            'permission' => $appPermissionsMap['master'],
        ],
        [
            'title' => 'Workspace',
            'url' => $landingUrls['workspace'],
            'icon' => 'fa-solid fa-layer-group fs-5',
            'key' => 'workspace',
            'active' => $currentModule === 'workspace',
            'permission' => $appPermissionsMap['workspace'],
        ],

        [
            'title' => 'Cardstock',
            'url' => $landingUrls['cardstock'],
            'icon' => 'fa-solid fa-barcode fs-5',
            'key' => 'cardstock',
            'active' => $currentModule === 'cardstock',
            'permission' => $appPermissionsMap['cardstock'],
        ],
        // RULE: Menu App Monitoring WAJIB selalu berada di posisi paling bawah $railMenu (di atas Settings).
        // Penambahan menu App baru wajib diletakkan di atas item Monitoring ini.
        [
            'title' => 'Monitoring',
            'url' => $landingUrls['monitoring'],
            'icon' => 'fa-solid fa-sliders fs-5',
            'key' => 'monitoring',
            'active' => $currentModule === 'monitoring',
            'permission' => $appPermissionsMap['monitoring'],
        ],
    ];

    $railBottomMenu = [
        'title' => 'Settings',
        'url' => $landingUrls['setting'],
        'icon' => 'fa-solid fa-gear fs-5',
        'key' => 'setting',
        'active' => $currentModule === 'setting',
        'permission' => $appPermissionsMap['setting'],
    ];

    // =========================================================================
    // 4. KONFIGURASI SECONDARY SIDEBAR PER MODUL ($sidebarMenu)
    // Membangun header, section, item menu, dan widget tambahan (Categories &
    // Messages) sesuai $currentModule yang aktif.
    // =========================================================================
    switch ($currentModule) {
        // --- MODUL: ENTRY HUB (Entry bebas autorisasi modul) ---
        case 'entry':
            $sidebarMenu = [
                'header' => [
                    'title' => 'App Launcher',
                    'subtitle' => 'Portal Hub',
                ],
                'sections' => [
                    [
                        'section_title' => 'APP LAUNCHER',
                        'add_button' => false,
                        'items' => [
                            [
                                'title' => 'App Launcher',
                                'url' => route('applauncher.index'),
                                'icon' => 'fa-solid fa-grip',
                                'active' => in_array($currentPage, ['entry-home', 'entry']),
                            ],
                        ],
                    ],
                    [
                        'section_title' => 'QUICK ACCESS',
                        'add_button' => false,
                        'items' => [
                            [
                                'title' => 'Workspace',
                                'url' => $landingUrls['workspace'],
                                'icon' => 'fa-solid fa-layer-group',
                                'active' => false,
                                'permission' => $appPermissionsMap['workspace'],
                            ],
                            [
                                'title' => 'Master Admin',
                                'url' => $landingUrls['master'],
                                'icon' => 'fa-regular fa-compass',
                                'active' => false,
                                'permission' => $appPermissionsMap['master'],
                            ],

                            [
                                'title' => 'Cardstock',
                                'url' => $landingUrls['cardstock'],
                                'icon' => 'fa-solid fa-barcode',
                                'active' => false,
                                'permission' => $appPermissionsMap['cardstock'],
                            ],

                            [
                                'title' => 'Monitoring',
                                'url' => $landingUrls['monitoring'],
                                'icon' => 'fa-solid fa-sliders',
                                'active' => false,
                                'permission' => $appPermissionsMap['monitoring'],
                            ],

                            [
                                'title' => 'Settings',
                                'url' => $landingUrls['setting'],
                                'icon' => 'fa-solid fa-gear',
                                'active' => false,
                                'permission' => $appPermissionsMap['setting'],
                            ],
                        ],
                    ],
                ],
            ];
            break;

        // --- MODUL: MASTER ADMIN (RBAC, Users, Project RBAC & Master Barcode) ---
        case 'master':
            $sidebarMenu = [
                'header' => [
                    'title' => 'Master Admin',
                    'subtitle' => 'System Control & Management',
                ],
                'sections' => [
                    [
                        'section_title' => 'General',
                        'add_button' => false,
                        'items' => [
                            [
                                'title' => 'Dashboard',
                                'url' => route('master.dashboard'),
                                'icon' => 'fa-solid fa-dashboard',
                                'active' => in_array($currentPage, ['master-dashboard', 'dashboard']),
                                'permission' => 'master.dashboard.view',
                            ],
                        ],
                    ],

                    [
                        'section_title' => 'Master HR & Organisasi',
                        'items' => [
                            [
                                'title' => 'Cabang',
                                'url' => route('master.cabang'),
                                'icon' => 'fa-solid fa-building',
                                'active' => $currentPage === 'cabang',
                                'permission' => 'master.cabang.view',
                            ],
                            [
                                'title' => 'Departemen',
                                'url' => route('master.departemen'),
                                'icon' => 'fa-solid fa-sitemap',
                                'active' => $currentPage === 'departemen',
                                'permission' => 'master.departemen.view',
                            ],
                            [
                                'title' => 'Jabatan',
                                'url' => route('master.jabatan'),
                                'icon' => 'fa-solid fa-briefcase',
                                'active' => $currentPage === 'jabatan',
                                'permission' => 'master.jabatan.view',
                            ],
                            [
                                'title' => 'Karyawan',
                                'url' => route('master.karyawan'),
                                'icon' => 'fa-solid fa-id-card-clip',
                                'active' => $currentPage === 'karyawan',
                                'permission' => 'master.karyawan.view',
                            ],
                            [
                                'title' => 'Status Karyawan',
                                'url' => route('master.status-karyawan'),
                                'icon' => 'fa-solid fa-user-tag',
                                'active' => $currentPage === 'status-karyawan',
                                'permission' => 'master.status-karyawan.view',
                            ],
                            [
                                'title' => 'Branch Region',
                                'url' => route('master.branch-region'),
                                'icon' => 'fa-solid fa-map-location-dot',
                                'active' => $currentPage === 'branch-region',
                                'permission' => 'master.branch-region.view',
                            ],
                            [
                                'title' => 'Status Kawin',
                                'url' => route('master.status-kawin'),
                                'icon' => 'fa-solid fa-heart',
                                'active' => $currentPage === 'status-kawin',
                                'permission' => 'master.status-kawin.view',
                            ],
                        ],
                    ],

                    [
                        'section_title' => 'Master Workspace',
                        'items' => [
                            [
                                'title' => 'Master SLA Tier',
                                'url' => route('master.sla-tier'),
                                'icon' => 'fa-solid fa-stopwatch-20',
                                'active' => in_array($currentPage, ['master-sla-tier', 'sla-tier']),
                                'permission' => 'master.sla-tier.view',
                            ],
                            [
                                'title' => 'RBAC Workspace',
                                'url' => '#',
                                'icon' => 'fa-solid fa-diagram-project',
                                'has_submenu' => true,
                                'open' => in_array($currentPage, [
                                    'master-project-role',
                                    'project-role',
                                    'master-project-module',
                                    'project-module',
                                    'master-project-permission',
                                    'project-permission',
                                    'master-project-active-authorization',
                                    'project-active-authorization',
                                ]),
                                'active' => in_array($currentPage, [
                                    'master-project-role',
                                    'project-role',
                                    'master-project-module',
                                    'project-module',
                                    'master-project-permission',
                                    'project-permission',
                                    'master-project-active-authorization',
                                    'project-active-authorization',
                                ]),
                                'submenu' => [
                                    [
                                        'title' => 'Project Role',
                                        'url' => route('master.project-role'),
                                        'icon' => 'fa-solid fa-user-shield',
                                        'active' => in_array($currentPage, ['master-project-role', 'project-role']),
                                        'permission' => 'master.project-role.view',
                                    ],
                                    [
                                        'title' => 'Project Module',
                                        'url' => route('master.project-module'),
                                        'icon' => 'fa-solid fa-cubes',
                                        'active' => in_array($currentPage, ['master-project-module', 'project-module']),
                                        'permission' => 'master.project-module.view',
                                    ],
                                    [
                                        'title' => 'Project Permission',
                                        'url' => route('master.project-permission'),
                                        'icon' => 'fa-solid fa-key',
                                        'active' => in_array($currentPage, [
                                            'master-project-permission',
                                            'project-permission',
                                        ]),
                                        'permission' => 'master.project-permission.view',
                                    ],
                                    [
                                        'title' => 'Project Auth Matrix',
                                        'url' => route('master.project-active-authorization'),
                                        'icon' => 'fa-solid fa-table-cells',
                                        'active' => in_array($currentPage, [
                                            'master-project-active-authorization',
                                            'project-active-authorization',
                                        ]),
                                        'permission' => 'master.project-active-authorization.view',
                                    ],
                                ],
                            ],
                        ],
                    ],
                    [
                        'section_title' => 'Master Cardstock',
                        'items' => [
                            [
                                'title' => 'Master Barang & Barcode',
                                'url' => route('cardstock.items'),
                                'icon' => 'fa-solid fa-box',
                                'active' => $currentPage === 'cardstock-items',
                                'permission' => 'master.cardstock-items.view',
                            ],
                            [
                                'title' => 'Kategori Kegiatan',
                                'url' => route('cardstock.categories'),
                                'icon' => 'fa-solid fa-tags',
                                'active' => $currentPage === 'cardstock-categories',
                                'permission' => 'master.cardstock-categories.view',
                            ],
                            [
                                'title' => 'Saldo Awal Bulan',
                                'url' => route('cardstock.opening-balances'),
                                'icon' => 'fa-solid fa-scale-balanced',
                                'active' => $currentPage === 'cardstock-opening-balance',
                                'permission' => 'master.cardstock-opening-balance.view',
                            ],
                        ],
                    ],

                    [
                        'section_title' => 'RBAC Apps Management',
                        'add_button' => false,
                        'items' => [
                            [
                                'title' => 'Role Management',
                                'url' => route('master.role'),
                                'icon' => 'fa-solid fa-user-shield',
                                'active' => in_array($currentPage, ['master-role', 'role']),
                                'permission' => 'master.role.view',
                            ],
                            [
                                'title' => 'Permission',
                                'url' => route('master.permission'),
                                'icon' => 'fa-solid fa-key',
                                'active' => in_array($currentPage, ['master-permission', 'permission']),
                                'permission' => 'master.permission.view',
                            ],
                            [
                                'title' => 'Module Management',
                                'url' => route('master.module'),
                                'icon' => 'fa-solid fa-cubes',
                                'active' => in_array($currentPage, ['master-module', 'module']),
                                'permission' => 'master.module.view',
                            ],
                            [
                                'title' => 'App Management',
                                'url' => route('master.app'),
                                'icon' => 'fa-solid fa-layer-group',
                                'active' => in_array($currentPage, ['master-app', 'app']),
                                'permission' => 'master.app.view',
                            ],
                            [
                                'title' => 'Users List',
                                'url' => route('master.users'),
                                'icon' => 'fa-solid fa-users-gear',
                                'active' => in_array($currentPage, ['master-users', 'users']),
                                'permission' => 'master.users.view',
                            ],
                            [
                                'title' => 'Active Auth Matrix',
                                'url' => route('master.active-authorization'),
                                'icon' => 'fa-solid fa-table-cells',
                                'active' => in_array($currentPage, [
                                    'master-active-authorization',
                                    'active-authorization',
                                ]),
                                'permission' => 'master.active-authorization.view',
                            ],
                        ],
                    ],
                ],
            ];
            break;

        // --- MODUL: MONITORING (Network, Server, Traffic, Database & Logs) ---
        case 'monitoring':
            $sidebarMenu = [
                'header' => [
                    'title' => 'Project Monitoring',
                    'subtitle' => 'Live Telemetry & Production',
                ],
                'sections' => [
                    [
                        'section_title' => 'General',
                        'add_button' => false,
                        'items' => [
                            [
                                'title' => 'Dashboard',
                                'url' => route('monitoring.dashboard'),
                                'icon' => 'fa-solid fa-gauge-high',
                                'active' => in_array($currentPage, ['monitoring-dashboard', 'dashboard', 'overview']),
                                'permission' => 'monitoring.dashboard.view',
                            ],
                            [
                                'title' => 'Architecture & DB Map',
                                'url' => route('monitoring.architecture'),
                                'icon' => 'fa-solid fa-diagram-project',
                                'active' => $currentPage === 'monitoring-architecture',
                                'permission' => 'monitoring.dashboard.view',
                            ],
                        ],
                    ],
                    [
                        'section_title' => 'Live Infrastructure',
                        'add_button' => false,
                        'items' => [
                            [
                                'title' => 'Network & Servers',
                                'url' => '#',
                                'icon' => 'fa-solid fa-network-wired',
                                'has_submenu' => true,
                                'open' => in_array($currentPage, [
                                    'monitoring-network-dashboard',
                                    'monitoring-servers',
                                    'servers',
                                    'monitoring-traffic',
                                    'traffic',
                                    'monitoring-domains',
                                    'domains',
                                ]),
                                'active' => in_array($currentPage, [
                                    'monitoring-network-dashboard',
                                    'monitoring-servers',
                                    'servers',
                                    'monitoring-traffic',
                                    'traffic',
                                    'monitoring-domains',
                                    'domains',
                                ]),
                                'submenu' => [
                                    [
                                        'title' => 'Dashboard',
                                        'url' => route('monitoring.network.dashboard'),
                                        'icon' => 'fa-solid fa-chart-pie fs-7 text-primary',
                                        'active' => $currentPage === 'monitoring-network-dashboard',
                                        'permission' => 'monitoring.dashboard.view',
                                    ],
                                    [
                                        'title' => 'Server & Specs',
                                        'url' => route('monitoring.servers'),
                                        'icon' => 'fa-solid fa-server fs-7 text-info',
                                        'active' => in_array($currentPage, ['monitoring-servers', 'servers']),
                                        'permission' => 'monitoring.servers.view',
                                    ],
                                    [
                                        'title' => 'Traffic & Network',
                                        'url' => route('monitoring.traffic'),
                                        'icon' => 'fa-solid fa-chart-line fs-7 text-primary',
                                        'active' => in_array($currentPage, ['monitoring-traffic', 'traffic']),
                                        'permission' => 'monitoring.traffic.view',
                                    ],
                                    [
                                        'title' => 'Domains & SSL',
                                        'url' => route('monitoring.domains'),
                                        'icon' => 'fa-solid fa-globe fs-7 text-success',
                                        'active' => in_array($currentPage, ['monitoring-domains', 'domains']),
                                        'permission' => 'monitoring.domains.view',
                                    ],
                                ],
                            ],
                        ],
                    ],

                    [
                        'section_title' => 'Database & Storage',
                        'add_button' => false,
                        'items' => [
                            [
                                'title' => 'Production Tables',
                                'url' => '#',
                                'icon' => 'fa-solid fa-database',
                                'has_submenu' => true,
                                'open' => in_array($currentPage, [
                                    'monitoring-database',
                                    'database',
                                    'monitoring-database-dashboard',
                                    'monitoring-database-connections',
                                    'monitoring-database-sources',
                                    'monitoring-database-sp-templates',
                                ]),
                                'active' => in_array($currentPage, [
                                    'monitoring-database',
                                    'database',
                                    'monitoring-database-dashboard',
                                    'monitoring-database-connections',
                                    'monitoring-database-sources',
                                    'monitoring-database-sp-templates',
                                ]),
                                'submenu' => [
                                    [
                                        'title' => 'Dashboard',
                                        'url' => route('monitoring.database.dashboard'),
                                        'icon' => 'fa-solid fa-chart-pie fs-7 text-primary',
                                        'active' => in_array($currentPage, [
                                            'monitoring-database',
                                            'database',
                                            'monitoring-database-dashboard',
                                        ]),
                                        'permission' => 'monitoring.database.view',
                                    ],
                                    [
                                        'title' => 'Konfig Koneksi',
                                        'url' => route('monitoring.database.connections'),
                                        'icon' => 'fa-solid fa-server fs-7 text-info',
                                        'active' => $currentPage === 'monitoring-database-connections',
                                        'permission' => 'monitoring.database.view',
                                    ],
                                    [
                                        'title' => 'Konfig Database',
                                        'url' => route('monitoring.database.sources'),
                                        'icon' => 'fa-solid fa-database fs-7 text-success',
                                        'active' => $currentPage === 'monitoring-database-sources',
                                        'permission' => 'monitoring.database.view',
                                    ],
                                    [
                                        'title' => 'Konfig SP',
                                        'url' => route('monitoring.database.sp-templates'),
                                        'icon' => 'fa-solid fa-code fs-7 text-warning',
                                        'active' => $currentPage === 'monitoring-database-sp-templates',
                                        'permission' => 'monitoring.database.view',
                                    ],
                                ],
                            ],
                        ],
                    ],

                    [
                        'section_title' => 'System & Audit Logs',
                        'add_button' => false,
                        'items' => [
                            [
                                'title' => 'Log Model',
                                'url' => route('monitoring.logs.models'),
                                'icon' => 'fa-solid fa-cubes-stacked',
                                'active' => $currentPage === 'monitoring-logs-models',
                                'permission' => 'monitoring.logs.models.view',
                            ],
                            [
                                'title' => 'Log Services',
                                'url' => route('monitoring.logs.services'),
                                'icon' => 'fa-solid fa-gears',
                                'active' => $currentPage === 'monitoring-logs-services',
                                'permission' => 'monitoring.logs.services.view',
                            ],
                            [
                                'title' => 'Log Login',
                                'url' => route('monitoring.logs.logins'),
                                'icon' => 'fa-solid fa-right-to-bracket',
                                'active' => $currentPage === 'monitoring-logs-logins',
                                'permission' => 'monitoring.logs.logins.view',
                            ],
                        ],
                    ],
                ],
            ];
            break;

        // --- MODUL: SETTINGS (Preferensi Umum, Akun & Keamanan) ---
        case 'setting':
        case 'settings':
            $sidebarMenu = [
                'header' => [
                    'title' => 'Master Settings',
                    'subtitle' => 'Global Workspace Configuration',
                ],
                'sections' => [
                    [
                        'section_title' => 'Personal Account',
                        'add_button' => false,
                        'items' => [
                            [
                                'title' => 'Account Information',
                                'url' => route('setting.account'),
                                'icon' => 'fa-regular fa-id-badge',
                                'active' => in_array($currentPage, ['setting-account', 'account']),
                                'permission' => 'setting.account.view',
                            ],
                            [
                                'title' => 'Account Security',
                                'url' => route('setting.account-security'),
                                'icon' => 'fa-solid fa-user-shield',
                                'active' => in_array($currentPage, ['setting-account-security', 'account-security']),
                                'permission' => 'setting.account-security.view',
                            ],
                        ],
                    ],
                    [
                        'section_title' => 'General Settings',
                        'add_button' => false,
                        'items' => [
                            [
                                'title' => 'UI View Templating',
                                'url' => route('setting.ui-templating'),
                                'icon' => 'fa-solid fa-palette',
                                'active' => in_array($currentPage, ['setting-ui-templating', 'ui-templating']),
                                'permission' => 'setting.ui-templating.view',
                            ],
                        ],
                    ],
                ],
            ];
            break;

        // --- MODUL: WORKSPACE (Project, Kanban Task, Docs, SLA, Board & Chat) ---
        case 'workspace':
        default:
            $isDocActive = in_array($currentPage, [
                'brd',
                'fsd',
                'erd',
                'prd',
                'blueprints',
                'documentation',
                'tracking-version',
                'version-tracking',
                'document-templates',
            ]);
            $isKanbanTaskActive = in_array($currentPage, [
                'kanban',
                'kanban-task',
                'project-company',
                'project-middleware',
                'project-landing',
            ]);
            $statusFilter = request()->query('status');

            $sidebarMenu = [
                'header' => [
                    'title' => 'Team Workspace',
                    'subtitle' => 'Syncboard.Company',
                ],
                'sections' => [
                    [
                        'section_title' => 'Navigate Project',
                        'add_button' => true,
                        'items' => [
                            [
                                'title' => 'Dashboard',
                                'url' => route('workspace.dashboard'),
                                'icon' => 'fa-solid fa-chart-pie',
                                'permission' => 'workspace.dashboard.view',
                                'active' => $currentPage === 'dashboard',
                            ],
                            [
                                'title' => 'Kanban Project',
                                'url' => route('workspace.kanban-project'),
                                'icon' => 'fa-solid fa-layer-group',
                                'permission' => 'workspace.kanban-project.view',
                                'active' => in_array($currentPage, ['kanban-project', 'kanban-master']),
                            ],
                            [
                                'title' => 'Kanban Task',
                                'url' => '#',
                                'icon' => 'fa-solid fa-table-columns',
                                'permission' => 'workspace.kanban-task.view',
                                'has_submenu' => true,
                                'searchable_submenu' => true,
                                'search_placeholder' => 'Cari proyek / kode...',
                                'open' => $isKanbanTaskActive,
                                'active' => $isKanbanTaskActive,
                                'submenu' => (function () use ($currentPage) {
                                    $items = [
                                        [
                                            'title' => 'All Tasks',
                                            'url' => route('workspace.kanban-task'),
                                            'badge_class' => 'badge-ecommerce',
                                            'badge_icon' => 'fa-solid fa-layer-group',
                                            'always_visible' => true,
                                            'active' =>
                                                $currentPage === 'kanban-task' && !request()->filled('project_id'),
                                        ],
                                    ];

                                    try {
                                        $accessibleIds = app(
                                            \App\Services\WorkspaceServices\ProjectAuthorizationService::class,
                                        )->getAccessibleProjectIds(auth()->user());

                                        $sidebarProjects = \App\Models\Workspace\WorkspaceProject::when(
                                            $accessibleIds !== null,
                                            fn($q) => $q->whereIn('id', $accessibleIds ?: [0]),
                                        )
                                            ->orderBy('title')
                                            ->get(['id', 'code', 'title', 'badge_class', 'icon']);
                                        foreach ($sidebarProjects as $prj) {
                                            $items[] = [
                                                'title' => $prj->title,
                                                'search_text' => strtolower(trim(($prj->code ?? '') . ' ' . ($prj->title ?? ''))),
                                                'url' => route('workspace.kanban-task', ['project_id' => $prj->id]),
                                                'badge_class' => $prj->badge_class ?: 'badge-company',
                                                'badge_icon' => $prj->icon ?: 'fa-solid fa-folder-open',
                                                'active' =>
                                                    $currentPage === 'kanban-task' &&
                                                    (string) request()->query('project_id') === (string) $prj->id,
                                            ];
                                        }
                                    } catch (\Throwable $e) {
                                        // Abaikan jika tabel workspace_projects belum dibuat di SQL Server
                                    }

                                    return $items;
                                })(),
                            ],
                            [
                                'title' => 'Calendar & Timeline',
                                'url' => route('workspace.calendar-timeline'),
                                'icon' => 'fa-solid fa-calendar-days',
                                'permission' => 'workspace.calendar-timeline.view',
                                'active' => in_array($currentPage, ['calendar-timeline', 'timeline', 'calendar']),
                            ],
                            [
                                'title' => 'Documentation',
                                'url' => '#',
                                'icon' => 'fa-solid fa-book-bookmark',
                                'has_submenu' => true,
                                'open' => $isDocActive,
                                'active' => $isDocActive,
                                'submenu' => [
                                    [
                                        'title' => 'BRD',
                                        'url' => route('workspace.documentation.brd'),
                                        'icon' => 'fa-solid fa-file-invoice fs-7 text-primary',
                                        'permission' => 'workspace.documentation.brd.view',
                                        'active' => $currentPage === 'brd',
                                    ],
                                    [
                                        'title' => 'FSD',
                                        'url' => route('workspace.documentation.fsd'),
                                        'icon' => 'fa-solid fa-file-code fs-7 text-success',
                                        'permission' => 'workspace.documentation.fsd.view',
                                        'active' => $currentPage === 'fsd',
                                    ],
                                    [
                                        'title' => 'PRD',
                                        'url' => route('workspace.documentation.prd'),
                                        'icon' => 'fa-solid fa-rectangle-list fs-7 text-info',
                                        'permission' => 'workspace.documentation.prd.view',
                                        'active' => $currentPage === 'prd',
                                    ],
                                    [
                                        'title' => 'ERD',
                                        'url' => route('workspace.documentation.erd'),
                                        'icon' => 'fa-solid fa-diagram-project fs-7 text-warning',
                                        'permission' => 'workspace.documentation.erd.view',
                                        'active' => $currentPage === 'erd',
                                    ],
                                    [
                                        'title' => 'Blueprints',
                                        'url' => route('workspace.documentation.blueprints'),
                                        'icon' => 'fa-solid fa-cubes-stacked fs-7 text-danger',
                                        'permission' => 'workspace.documentation.blueprints.view',
                                        'active' => $currentPage === 'blueprints',
                                    ],
                                    [
                                        'title' => 'Tracking Version',
                                        'url' => route('workspace.documentation.tracking-version'),
                                        'icon' => 'fa-solid fa-code-compare fs-7 text-primary',
                                        'permission' => 'workspace.documentation.tracking-version.view',
                                        'active' => in_array($currentPage, ['tracking-version', 'version-tracking']),
                                    ],
                                    [
                                        'title' => 'Document Templates',
                                        'url' => route('workspace.documentation.document-templates'),
                                        'icon' => 'fa-solid fa-wand-magic-sparkles fs-7 text-success',
                                        'permission' => 'workspace.documentation.templates.view',
                                        'active' => $currentPage === 'document-templates',
                                    ],
                                ],
                            ],
                            [
                                'title' => 'Teams',
                                'url' => route('workspace.teams'),
                                'icon' => 'fa-solid fa-user-group',
                                'permission' => 'workspace.teams.view',
                                'active' => $currentPage === 'teams',
                            ],
                            [
                                'title' => 'SLA Tracking',
                                'url' => route('workspace.sla'),
                                'icon' => 'fa-solid fa-stopwatch-20',
                                'permission' => 'workspace.sla.view',
                                'active' => in_array($currentPage, ['sla', 'sla-tracking', 'sla-management']),
                            ],
                            [
                                'title' => 'Whiteboard Studio',
                                'url' => route('workspace.board'),
                                'icon' => 'fa-solid fa-chalkboard-user',
                                'permission' => 'workspace.board.view',
                                'active' => in_array($currentPage, ['board', 'whiteboard', 'sketch']),
                            ],
                        ],
                    ],
                ],
                'categories' => (function () use ($currentPage, $statusFilter) {
                    $counts = [];
                    try {
                        $accessibleIds = app(
                            \App\Services\WorkspaceServices\ProjectAuthorizationService::class,
                        )->getAccessibleProjectIds(auth()->user());

                        $counts = \App\Models\Workspace\WorkspaceTask::selectRaw('status, COUNT(*) as total')
                            ->when($accessibleIds !== null, fn($q) => $q->whereIn('project_id', $accessibleIds ?: [0]))
                            ->groupBy('status')
                            ->pluck('total', 'status')
                            ->toArray();
                    } catch (\Throwable $e) {
                        $counts = [];
                    }

                    return [
                        [
                            'name' => 'To Do',
                            'dot_class' => 'dot-todo',
                            'count' => (int) ($counts['todo'] ?? 0),
                            'filter' => 'todo',
                            'url' => route('workspace.category-status', ['status' => 'todo']),
                            'active' =>
                                $currentPage === 'category-todo' ||
                                ($currentPage === 'category-status' && $statusFilter === 'todo'),
                        ],
                        [
                            'name' => 'In Progress',
                            'dot_class' => 'dot-progress',
                            'count' => (int) ($counts['in-progress'] ?? 0),
                            'filter' => 'in-progress',
                            'url' => route('workspace.category-status', ['status' => 'in-progress']),
                            'active' =>
                                $currentPage === 'category-in-progress' ||
                                ($currentPage === 'category-status' && $statusFilter === 'in-progress'),
                        ],
                        [
                            'name' => 'Review',
                            'dot_class' => 'dot-review',
                            'count' => (int) ($counts['review'] ?? 0),
                            'filter' => 'review',
                            'url' => route('workspace.category-status', ['status' => 'review']),
                            'active' =>
                                $currentPage === 'category-review' ||
                                ($currentPage === 'category-status' && $statusFilter === 'review'),
                        ],
                        [
                            'name' => 'Completed',
                            'dot_class' => 'dot-complete',
                            'count' => (int) ($counts['completed'] ?? 0),
                            'filter' => 'completed',
                            'url' => route('workspace.category-status', ['status' => 'completed']),
                            'active' =>
                                $currentPage === 'category-completed' ||
                                ($currentPage === 'category-status' && $statusFilter === 'completed'),
                        ],
                    ];
                })(),
                'messages' => (function () {
                    $items = [];
                    try {
                        $currentUserId = auth()->id();
                        $members = \App\Models\Workspace\WorkspaceProjectModelHasRole::with('user:id,name,email')
                            ->where('model_type', \App\Models\Rbac\User::class)
                            ->when($currentUserId, fn($q) => $q->where('model_id', '!=', $currentUserId))
                            ->orderByDesc('id')
                            ->get()
                            ->unique('model_id')
                            ->take(5);

                        foreach ($members as $m) {
                            if (!$m->user) {
                                continue;
                            }
                            $items[] = [
                                'id' => $m->user->id,
                                'name' => $m->user->name,
                                'role' => $m->project_role ?: ($m->user->email ?: 'Team Member'),
                                'status' => in_array($m->availability_status, ['online', 'busy', 'offline'], true)
                                    ? $m->availability_status
                                    : 'online',
                                'avatar' =>
                                    'https://ui-avatars.com/api/?name=' .
                                    urlencode($m->user->name) .
                                    '&background=eef2ff&color=4f46e5&bold=true',
                                'url' => route('workspace.messages', ['peer_id' => $m->user->id]),
                            ];
                        }

                        if (empty($items)) {
                            $users = \App\Models\Rbac\User::when(
                                $currentUserId,
                                fn($q) => $q->where('id', '!=', $currentUserId),
                            )
                                ->orderBy('name')
                                ->limit(5)
                                ->get(['id', 'name', 'email']);

                            foreach ($users as $u) {
                                $items[] = [
                                    'id' => $u->id,
                                    'name' => $u->name,
                                    'role' => $u->email ?: 'Workspace User',
                                    'status' => 'online',
                                    'avatar' =>
                                        'https://ui-avatars.com/api/?name=' .
                                        urlencode($u->name) .
                                        '&background=eef2ff&color=4f46e5&bold=true',
                                    'url' => route('workspace.messages', ['peer_id' => $u->id]),
                                ];
                            }
                        }
                    } catch (\Throwable $e) {
                        $items = [];
                    }

                    return $items;
                })(),
            ];
            break;

        // --- MODUL: CARDSTOCK (Operasional Scanner, Stok & Mutasi) ---
        case 'cardstock':
            $sidebarMenu = [
                'header' => [
                    'title' => 'Cardstock',
                    'subtitle' => 'WMS & Operasional Gudang',
                ],
                'sections' => [
                    [
                        'section_title' => 'Terminal Scanning',
                        'add_button' => false,
                        'items' => [
                            [
                                'title' => 'Scanner (IN / OUT)',
                                'url' => route('cardstock.scanner'),
                                'icon' => 'fa-solid fa-qrcode',
                                'active' => $currentPage === 'scanner',
                                'badge' => 'LIVE',
                                'permission' => 'cardstock.scanner.view',
                            ],
                        ],
                    ],
                    [
                        'section_title' => 'Monitoring & Manajemen',
                        'add_button' => false,
                        'items' => [
                            [
                                'title' => 'Dashboard Inventory',
                                'url' => route('cardstock.dashboard'),
                                'icon' => 'fa-solid fa-chart-pie',
                                'active' => $currentPage === 'dashboard',
                                'permission' => 'cardstock.dashboard.view',
                            ],
                            [
                                'title' => 'Manage Data Scan',
                                'url' => route('cardstock.scans'),
                                'icon' => 'fa-solid fa-list-check',
                                'active' => $currentPage === 'scans',
                                'permission' => 'cardstock.scans.view',
                            ],
                            [
                                'title' => 'Log Mutasi Stok',
                                'url' => route('cardstock.mutations'),
                                'icon' => 'fa-solid fa-right-left',
                                'active' => $currentPage === 'mutations',
                                'permission' => 'cardstock.mutations.view',
                            ],
                        ],
                    ],
                ],
            ];
            break;
    }
@endphp

<!-- Mobile / Tablet Sidebar Backdrop -->
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<!-- 1. Primary Far-Left Icon Rail Navigation -->
<aside class="sidebar-rail d-flex flex-column align-items-center justify-content-between py-3" id="sidebarRail">
    <div class="rail-top d-flex flex-column align-items-center gap-3 w-100">
        <!-- Brand Logo Icon Top -->
        <a href="{{ route('applauncher.index') }}"
            class="rail-brand-icon d-flex align-items-center justify-content-center rounded-3 shadow-sm mb-1 text-decoration-none overflow-hidden"
            title="App Launcher">
            <img src="{{ asset('assets/img/sdn.png') }}" alt="SDN Logo" class="w-100 h-100 object-fit-contain p-1"
                onerror="this.onerror=null; this.src='https://cdn-icons-png.flaticon.com/512/906/906338.png';">
        </a>

        <!-- Main Navigation Module Icons -->
        <nav class="rail-nav d-flex flex-column align-items-center gap-2 w-100 px-2">
            @foreach ($railMenu as $item)
                @continue(!$canAppPerm($item['permission'] ?? null))
                <a href="{{ $item['url'] }}"
                    class="rail-item rounded-3 d-flex align-items-center justify-content-center {{ $item['active'] ? 'active' : '' }}"
                    data-bs-toggle="tooltip" data-bs-placement="right" title="{{ $item['title'] }}">
                    <i class="{{ $item['icon'] }}"></i>
                </a>
            @endforeach
        </nav>
    </div>

    <!-- Bottom Settings Icon Button -->
    @if ($canAppPerm($railBottomMenu['permission'] ?? null))
        <div class="rail-bottom d-flex flex-column align-items-center gap-2 w-100 px-2">
            <a href="{{ $railBottomMenu['url'] }}"
                class="rail-item rounded-3 d-flex align-items-center justify-content-center {{ $railBottomMenu['active'] ? 'active' : '' }}"
                id="btnRailSettings" data-bs-toggle="tooltip" data-bs-placement="right"
                title="{{ $railBottomMenu['title'] }}">
                <i class="{{ $railBottomMenu['icon'] }}"></i>
            </a>
        </div>
    @endif
</aside>

<!-- 2. Secondary Panel Sidebar Navigation -->
<aside class="sidebar bg-white border-end d-flex flex-column" id="nav_project_sidebar">
    @if (isset($sidebarMenu['header']))
        <!-- Header Secondary Sidebar & Dropdown Switch Module (terfilter otorisasi) -->
        <div class="sidebar-header p-3 border-bottom d-flex align-items-center gap-2">
            <div class="dropdown flex-grow-1 min-w-0">
                <div class="workspace-selector d-flex align-items-center justify-content-between p-2 rounded cursor-pointer"
                    id="workspaceDropdownToggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="workspace-brand d-flex align-items-center gap-2 min-w-0">
                        <div class="brand-info d-flex flex-column min-w-0">
                            <span
                                class="workspace-title fw-bold text-truncate">{{ $sidebarMenu['header']['title'] }}</span>
                            <span
                                class="workspace-sub text-muted text-truncate">{{ $sidebarMenu['header']['subtitle'] }}</span>
                        </div>
                    </div>
                    <i class="fa-solid fa-chevron-down dropdown-arrow text-muted fs-8 flex-shrink-0"></i>
                </div>
                <ul class="dropdown-menu w-100 shadow-sm border" aria-labelledby="workspaceDropdownToggle">
                    <li>
                        <h6 class="dropdown-header fs-8 text-uppercase">Switch Module</h6>
                    </li>
                    <li><a class="dropdown-item fs-7 {{ $currentModule === 'entry' ? 'active fw-semibold' : '' }}"
                            href="{{ route('applauncher.index') }}"><i class="fa-solid fa-grip me-2 text-primary"></i>
                            App Launcher</a></li>
                    @if ($canAppPerm($appPermissionsMap['workspace']))
                        <li><a class="dropdown-item fs-7 fw-semibold {{ $currentModule === 'workspace' ? 'active' : '' }}"
                                href="{{ $landingUrls['workspace'] }}"><i
                                    class="fa-solid fa-layer-group me-2 text-primary"></i> Team Workspace</a></li>
                    @endif
                    @if ($canAppPerm($appPermissionsMap['master']))
                        <li><a class="dropdown-item fs-7 {{ $currentModule === 'master' ? 'active' : '' }}"
                                href="{{ $landingUrls['master'] }}"><i
                                    class="fa-regular fa-compass me-2 text-muted"></i> Master Management</a></li>
                    @endif
                    @if ($canAppPerm($appPermissionsMap['monitoring']))
                        <li><a class="dropdown-item fs-7 {{ $currentModule === 'monitoring' ? 'active' : '' }}"
                                href="{{ $landingUrls['monitoring'] }}"><i
                                    class="fa-solid fa-sliders me-2 text-muted"></i> Project Monitoring</a></li>
                    @endif
                    @if ($canAppPerm($appPermissionsMap['cardstock']))
                        <li><a class="dropdown-item fs-7 {{ $currentModule === 'cardstock' ? 'active' : '' }}"
                                href="{{ $landingUrls['cardstock'] }}"><i
                                    class="fa-solid fa-barcode me-2 text-muted"></i> Cardstock</a></li>
                    @endif
                    @if ($canAppPerm($appPermissionsMap['setting']))
                        <li><a class="dropdown-item fs-7 {{ $currentModule === 'setting' ? 'active' : '' }}"
                                href="{{ $landingUrls['setting'] }}"><i class="fa-solid fa-gear me-2 text-muted"></i>
                                Master Settings</a></li>
                    @endif
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li><a class="dropdown-item fs-7 text-primary" href="#"><i class="fa-solid fa-plus me-2"></i>
                            Create Workspace</a></li>
                </ul>
            </div>
            <button type="button" class="btn btn-sm btn-light border d-lg-none px-2 py-1 flex-shrink-0"
                id="sidebarCloseBtn" aria-label="Tutup Sidebar">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

    <!-- Daftar Section Menu, Categories Status & Team Messages -->
    <div class="sidebar-scrollable flex-grow-1 p-3 overflow-y-auto">
        @if (!empty($sidebarMenu['sections']))
            @foreach ($sidebarMenu['sections'] as $secIndex => $sec)
                @php
                    // Filter item & submenu yang boleh diakses user agar judul section kosong tidak ikut tampil
                    $visibleSectionItems = [];
                    foreach ($sec['items'] ?? [] as $item) {
                        if (!$canAppPerm($item['permission'] ?? null)) {
                            continue;
                        }
                        if (!empty($item['has_submenu'])) {
                            $visibleSub = array_values(
                                array_filter(
                                    $item['submenu'] ?? [],
                                    fn($s) => $canAppPerm($s['permission'] ?? null),
                                ),
                            );
                            if (empty($visibleSub)) {
                                continue;
                            }
                            $item['_visible_submenu'] = $visibleSub;
                        }
                        $visibleSectionItems[] = $item;
                    }
                @endphp
                @continue(empty($visibleSectionItems))
                <div class="sidebar-section mb-4">
                    <div class="section-header d-flex align-items-center justify-content-between px-1 mb-2">
                        <span
                            class="section-title text-uppercase fw-bold text-muted fs-8">{{ $sec['section_title'] }}</span>
                        @if (!empty($sec['add_button']))
                            <button class="btn btn-sm btn-icon-xs text-muted p-0 border-0" title="Add Item"
                                id="btnAddSectionItem_{{ $secIndex }}">
                                <i class="fa-solid fa-plus fs-7"></i>
                            </button>
                        @endif
                    </div>

                    <ul class="nav flex-column nav-list">
                        @foreach ($visibleSectionItems as $item)
                            @if (!empty($item['has_submenu']))
                                @php
                                    $visibleSubmenu = $item['_visible_submenu'] ?? [];
                                @endphp
                                <li class="nav-item has-submenu {{ !empty($item['open']) ? 'open' : '' }}">
                                    <a href="#"
                                        class="nav-link d-flex align-items-center justify-content-between px-2.5 py-2 rounded {{ !empty($item['active']) ? 'text-dark fw-semibold active' : 'text-secondary' }}"
                                        onclick="event.preventDefault(); event.stopPropagation(); this.closest('.has-submenu').classList.toggle('open');">
                                        <span class="d-flex align-items-center gap-3">
                                            <i class="{{ $item['icon'] }} icon"></i>
                                            <span class="nav-text">{{ $item['title'] }}</span>
                                        </span>
                                        <i class="fa-solid fa-chevron-down submenu-arrow fs-8 text-muted"></i>
                                    </a>
                                    <ul class="submenu list-unstyled my-1">
                                        @if (!empty($item['searchable_submenu']))
                                            <li class="pb-1.5">
                                                <div class="sidebar-submenu-search-wrap" onclick="event.stopPropagation();">
                                                    <i class="fa-solid fa-magnifying-glass text-muted flex-shrink-0" style="font-size: 10.5px;"></i>
                                                    <input type="text"
                                                        class="sidebar-submenu-search"
                                                        placeholder="{{ $item['search_placeholder'] ?? 'Cari...' }}"
                                                        autocomplete="off">
                                                    <button type="button"
                                                        class="sidebar-submenu-search-clear d-none"
                                                        title="Hapus pencarian">
                                                        <i class="fa-solid fa-xmark"></i>
                                                    </button>
                                                </div>
                                            </li>
                                            <li>
                                                <ul class="list-unstyled m-0 sidebar-submenu-scroll">
                                                    @foreach ($visibleSubmenu as $sub)
                                                        <li class="py-0.5 sidebar-submenu-item"
                                                            data-always-visible="{{ !empty($sub['always_visible']) ? '1' : '0' }}"
                                                            data-submenu-search="{{ $sub['search_text'] ?? strtolower($sub['title'] ?? '') }}">
                                                            <a href="{{ $sub['url'] }}"
                                                                class="submenu-link {{ !empty($sub['view']) ? 'nav-view-link' : '' }} d-flex align-items-center gap-2 {{ !empty($sub['active']) ? 'active text-dark fw-bold' : 'text-secondary' }} text-decoration-none"
                                                                @if (!empty($sub['view'])) data-view="{{ $sub['view'] }}" @endif
                                                                @if (!empty($sub['subview'])) data-subview="{{ $sub['subview'] }}" @endif>
                                                                @if (!empty($sub['badge_class']))
                                                                    <span class="badge-icon-sm flex-shrink-0 {{ $sub['badge_class'] }}"><i
                                                                            class="{{ $sub['badge_icon'] ?? 'fa-solid fa-folder' }}"></i></span>
                                                                @elseif (!empty($sub['icon']))
                                                                    <i class="{{ $sub['icon'] }} text-center flex-shrink-0"
                                                                        style="width: 16px;"></i>
                                                                @else
                                                                    <i class="fa-regular fa-circle-dot fs-9 text-muted opacity-75 text-center flex-shrink-0"
                                                                        style="width: 16px;"></i>
                                                                @endif
                                                                <span class="text-truncate" title="{{ $sub['title'] }}">{{ $sub['title'] }}</span>
                                                            </a>
                                                        </li>
                                                    @endforeach
                                                    <li class="py-2 px-2 text-muted fs-8 d-none sidebar-submenu-empty">
                                                        <i class="fa-regular fa-circle-xmark me-1"></i>Proyek tidak ditemukan
                                                    </li>
                                                </ul>
                                            </li>
                                        @else
                                            @foreach ($visibleSubmenu as $sub)
                                                <li class="py-0.5">
                                                    <a href="{{ $sub['url'] }}"
                                                        class="submenu-link {{ !empty($sub['view']) ? 'nav-view-link' : '' }} d-flex align-items-center gap-2 {{ !empty($sub['active']) ? 'active text-dark fw-bold' : 'text-secondary' }} text-decoration-none"
                                                        @if (!empty($sub['view'])) data-view="{{ $sub['view'] }}" @endif
                                                        @if (!empty($sub['subview'])) data-subview="{{ $sub['subview'] }}" @endif>
                                                        @if (!empty($sub['badge_class']))
                                                            <span class="badge-icon-sm flex-shrink-0 {{ $sub['badge_class'] }}"><i
                                                                    class="{{ $sub['badge_icon'] ?? 'fa-solid fa-folder' }}"></i></span>
                                                        @elseif (!empty($sub['icon']))
                                                            <i class="{{ $sub['icon'] }} text-center flex-shrink-0"
                                                                style="width: 16px;"></i>
                                                        @else
                                                            <i class="fa-regular fa-circle-dot fs-9 text-muted opacity-75 text-center flex-shrink-0"
                                                                style="width: 16px;"></i>
                                                        @endif
                                                        <span class="text-truncate" title="{{ $sub['title'] }}">{{ $sub['title'] }}</span>
                                                    </a>
                                                </li>
                                            @endforeach
                                        @endif
                                    </ul>
                                </li>
                            @else
                                <li class="nav-item">
                                    <a href="{{ $item['url'] }}"
                                        class="nav-link {{ !empty($item['view']) ? 'nav-view-link' : '' }} d-flex align-items-center gap-3 px-2.5 py-2 rounded {{ !empty($item['active']) ? 'active text-dark fw-semibold' : 'text-secondary' }}"
                                        @if (!empty($item['view'])) data-view="{{ $item['view'] }}" @endif
                                        @if (!empty($item['static_ui'])) onclick="event.preventDefault(); if (typeof window.showAppToast === 'function') { window.showAppToast('Menu {{ $item['title'] }} (Cardstock - UI Statis)', 'info'); }" @endif>
                                        <i class="{{ $item['icon'] }} icon"></i>
                                        <span class="nav-text">{{ $item['title'] }}</span>
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            @endforeach
        @endif

        <!-- Widget Categories Status (khusus Workspace, butuh workspace.category-status.view) -->
        @if (
            !empty($sidebarMenu['categories']) &&
                (auth()->user()?->hasRole('super admin') || auth()->user()?->can('workspace.category-status.view')))
            <div class="sidebar-section mb-4">
                <div class="section-header px-1 mb-2 d-flex align-items-center justify-content-between">
                    <span class="section-title text-uppercase fw-bold text-muted fs-8">Categories</span>
                    <a href="{{ route('workspace.category-status', ['status' => 'all']) }}"
                        class="fs-8 text-decoration-none text-muted" title="View All Category Statuses">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </a>
                </div>
                <ul class="list-unstyled category-list d-flex flex-column gap-1 mb-0">
                    @foreach ($sidebarMenu['categories'] as $cat)
                        <li>
                            <a href="{{ $cat['url'] }}"
                                class="category-item d-flex align-items-center px-2.5 py-1.5 rounded text-decoration-none {{ !empty($cat['active']) ? 'bg-light text-dark fw-bold border' : '' }}"
                                data-filter-status="{{ $cat['filter'] }}">
                                <span class="dot {{ $cat['dot_class'] }} me-2"></span>
                                <span
                                    class="category-name flex-grow-1 fs-7 fw-medium {{ !empty($cat['active']) ? 'text-dark fw-bold' : 'text-secondary' }}">{{ $cat['name'] }}</span>
                                <span
                                    class="category-count badge rounded-pill bg-light text-dark fs-8 border">{{ $cat['count'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Widget Team Messages / Quick Chat (khusus Workspace, butuh workspace.messages.view) -->
        @if (
            !empty($sidebarMenu['messages']) &&
                (auth()->user()?->hasRole('super admin') || auth()->user()?->can('workspace.messages.view')))
            <div class="sidebar-section mb-2">
                <div class="section-header px-1 mb-2 d-flex align-items-center justify-content-between">
                    <span class="section-title text-uppercase fw-bold text-muted fs-8">Message</span>
                    <a href="{{ route('workspace.messages') }}" class="fs-8 text-decoration-none text-muted"
                        title="Open Team Messages Hub">
                        <i class="fa-solid fa-comments"></i>
                    </a>
                </div>
                <ul class="list-unstyled team-list d-flex flex-column gap-1 mb-0">
                    @foreach ($sidebarMenu['messages'] as $msg)
                        <li>
                            <a href="{{ $msg['url'] }}"
                                class="team-item d-flex align-items-center gap-2.5 px-2.5 py-1.5 rounded text-decoration-none">
                                <div class="user-avatar-wrap position-relative">
                                    <img src="{{ $msg['avatar'] }}" alt="{{ $msg['name'] }}"
                                        class="avatar-sm rounded-circle">
                                    <span class="status-indicator {{ $msg['status'] }}"></span>
                                </div>
                                <div class="team-info d-flex flex-column">
                                    <span class="team-name fw-semibold fs-7 text-dark">{{ $msg['name'] }}</span>
                                    <span class="team-role text-muted fs-8">{{ $msg['role'] }}</span>
                                </div>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</aside>

<script>
(function () {
    document.querySelectorAll('.sidebar-submenu-search').forEach(function (input) {
        const submenu = input.closest('.submenu');
        if (!submenu) return;
        const clearBtn = submenu.querySelector('.sidebar-submenu-search-clear');
        const items = submenu.querySelectorAll('.sidebar-submenu-item');
        const emptyEl = submenu.querySelector('.sidebar-submenu-empty');

        function filterSubmenu() {
            const q = (input.value || '').trim().toLowerCase();
            if (clearBtn) clearBtn.classList.toggle('d-none', q === '');

            let matchedProjects = 0;
            items.forEach(function (li) {
                const alwaysVisible = li.getAttribute('data-always-visible') === '1';
                if (alwaysVisible) {
                    li.style.display = q === '' ? '' : 'none';
                    return;
                }
                const haystack = (li.getAttribute('data-submenu-search') || '').toLowerCase();
                const show = (q === '' || haystack.includes(q));
                li.style.display = show ? '' : 'none';
                if (show) matchedProjects++;
            });

            if (emptyEl) {
                emptyEl.classList.toggle('d-none', q === '' || matchedProjects > 0);
            }
        }

        input.addEventListener('input', filterSubmenu);
        if (clearBtn) {
            clearBtn.addEventListener('click', function () {
                input.value = '';
                input.focus();
                filterSubmenu();
            });
        }
    });
})();
</script>
