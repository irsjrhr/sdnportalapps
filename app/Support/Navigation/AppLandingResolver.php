<?php

declare(strict_types=1);

namespace App\Support\Navigation;

use Illuminate\Contracts\Auth\Authenticatable;

/**
 * Single Source of Truth untuk katalog App, Entry Point per App, dan daftar modul
 * terotorisasi pada setiap App (Master, Workspace, Cardstock, Monitoring, Setting).
 */
class AppLandingResolver
{
    /**
     * Katalog lengkap metadata App beserta section & modul (urutan deterministik).
     *
     * @return array<string, array<string, mixed>>
     */
    public static function catalog(): array
    {
        return [
            'master' => [
                'key' => 'master',
                'entry_route' => 'master.entry',
                'title' => 'Master Admin',
                'subtitle' => 'System Control, HR, RBAC & Master Data',
                'description' => 'Pusat pengelolaan master organisasi HR, RBAC aplikasi & project, SLA tier, serta master barang Cardstock.',
                'icon' => 'fa-regular fa-compass',
                'accent' => 'indigo',
                'sections' => [
                    [
                        'section_title' => 'General',
                        'modules' => [
                            [
                                'title' => 'Dashboard',
                                'description' => 'Ringkasan metrik user, role, permission, dan kesehatan master data.',
                                'route' => 'master.dashboard',
                                'icon' => 'fa-solid fa-dashboard',
                                'permission' => 'master.dashboard.view',
                            ],
                        ],
                    ],
                    [
                        'section_title' => 'Master HR & Organisasi',
                        'modules' => [
                            [
                                'title' => 'Cabang',
                                'description' => 'Kelola kantor cabang, koordinat geografis, dan timezone operasional.',
                                'route' => 'master.cabang',
                                'icon' => 'fa-solid fa-building',
                                'permission' => 'master.cabang.view',
                            ],
                            [
                                'title' => 'Departemen',
                                'description' => 'Kelola struktur departemen perusahaan.',
                                'route' => 'master.departemen',
                                'icon' => 'fa-solid fa-sitemap',
                                'permission' => 'master.departemen.view',
                            ],
                            [
                                'title' => 'Jabatan',
                                'description' => 'Kelola daftar jabatan dan level posisi karyawan.',
                                'route' => 'master.jabatan',
                                'icon' => 'fa-solid fa-briefcase',
                                'permission' => 'master.jabatan.view',
                            ],
                            [
                                'title' => 'Karyawan',
                                'description' => 'Data karyawan, multi-cabang akses, dan tautan akun 1 User = 1 Karyawan.',
                                'route' => 'master.karyawan',
                                'icon' => 'fa-solid fa-id-card-clip',
                                'permission' => 'master.karyawan.view',
                            ],
                            [
                                'title' => 'Status Karyawan',
                                'description' => 'Master referensi status kepegawaian (mst_status_karyawan).',
                                'route' => 'master.status-karyawan',
                                'icon' => 'fa-solid fa-user-tag',
                                'permission' => 'master.status-karyawan.view',
                            ],
                            [
                                'title' => 'Branch Region',
                                'description' => 'Master wilayah / region cabang (mst_branch_region).',
                                'route' => 'master.branch-region',
                                'icon' => 'fa-solid fa-map-location-dot',
                                'permission' => 'master.branch-region.view',
                            ],
                            [
                                'title' => 'Status Kawin',
                                'description' => 'Master referensi status perkawinan & PTKP (status_kawin).',
                                'route' => 'master.status-kawin',
                                'icon' => 'fa-solid fa-heart',
                                'permission' => 'master.status-kawin.view',
                            ],
                        ],
                    ],
                    [
                        'section_title' => 'Master Workspace',
                        'modules' => [
                            [
                                'title' => 'Master SLA Tier',
                                'description' => 'Standar target SLA respon dan penyelesaian untuk proyek Workspace.',
                                'route' => 'master.sla-tier',
                                'icon' => 'fa-solid fa-stopwatch-20',
                                'permission' => 'master.sla-tier.view',
                            ],
                            [
                                'title' => 'Project Role',
                                'description' => 'Kelola role khusus di dalam level proyek Workspace.',
                                'route' => 'master.project-role',
                                'icon' => 'fa-solid fa-user-shield',
                                'permission' => 'master.project-role.view',
                            ],
                            [
                                'title' => 'Project Module',
                                'description' => 'Daftar modul yang tersedia di setiap proyek Workspace.',
                                'route' => 'master.project-module',
                                'icon' => 'fa-solid fa-cubes',
                                'permission' => 'master.project-module.view',
                            ],
                            [
                                'title' => 'Project Permission',
                                'description' => 'Daftar permission aksi per modul proyek Workspace.',
                                'route' => 'master.project-permission',
                                'icon' => 'fa-solid fa-key',
                                'permission' => 'master.project-permission.view',
                            ],
                            [
                                'title' => 'Project Auth Matrix',
                                'description' => 'Matriks pemetaan aktif role dan permission level proyek.',
                                'route' => 'master.project-active-authorization',
                                'icon' => 'fa-solid fa-table-cells',
                                'permission' => 'master.project-active-authorization.view',
                            ],
                        ],
                    ],
                    [
                        'section_title' => 'Master Cardstock',
                        'modules' => [
                            [
                                'title' => 'Master Barang & Barcode',
                                'description' => 'Kelola katalog SKU, multi-barcode, dan konversi satuan (UoM).',
                                'route' => 'cardstock.items',
                                'icon' => 'fa-solid fa-box',
                                'permission' => 'master.cardstock-items.view',
                            ],
                            [
                                'title' => 'Kategori Kegiatan',
                                'description' => 'Konfigurasi jenis kegiatan stok beserta aturan tipe & lokasi.',
                                'route' => 'cardstock.categories',
                                'icon' => 'fa-solid fa-tags',
                                'permission' => 'master.cardstock-categories.view',
                            ],
                            [
                                'title' => 'Saldo Awal Bulan',
                                'description' => 'Penetapan saldo awal bulanan per cabang dan SKU.',
                                'route' => 'cardstock.opening-balances',
                                'icon' => 'fa-solid fa-scale-balanced',
                                'permission' => 'master.cardstock-opening-balance.view',
                            ],
                        ],
                    ],
                    [
                        'section_title' => 'RBAC Apps Management',
                        'modules' => [
                            [
                                'title' => 'Role Management',
                                'description' => 'Kelola role global dan pemetaan hak akses per App & Module.',
                                'route' => 'master.role',
                                'icon' => 'fa-solid fa-user-shield',
                                'permission' => 'master.role.view',
                            ],
                            [
                                'title' => 'Permission',
                                'description' => 'Daftar permission aplikasi dengan format builder terstandarisasi.',
                                'route' => 'master.permission',
                                'icon' => 'fa-solid fa-key',
                                'permission' => 'master.permission.view',
                            ],
                            [
                                'title' => 'Module Management',
                                'description' => 'Pengelompokan modul fitur di bawah masing-masing App.',
                                'route' => 'master.module',
                                'icon' => 'fa-solid fa-cubes',
                                'permission' => 'master.module.view',
                            ],
                            [
                                'title' => 'App Management',
                                'description' => 'Kelola registrasi aplikasi aktif pada ekosistem portal.',
                                'route' => 'master.app',
                                'icon' => 'fa-solid fa-layer-group',
                                'permission' => 'master.app.view',
                            ],
                            [
                                'title' => 'Users List',
                                'description' => 'Manajemen akun pengguna, assignment role tunggal, dan relasi karyawan.',
                                'route' => 'master.users',
                                'icon' => 'fa-solid fa-users-gear',
                                'permission' => 'master.users.view',
                            ],
                            [
                                'title' => 'Active Auth Matrix',
                                'description' => 'Audit matriks aktif user, role, app, module, dan permission.',
                                'route' => 'master.active-authorization',
                                'icon' => 'fa-solid fa-table-cells',
                                'permission' => 'master.active-authorization.view',
                            ],
                        ],
                    ],
                ],
            ],
            'workspace' => [
                'key' => 'workspace',
                'entry_route' => 'workspace.entry',
                'title' => 'Workspace',
                'subtitle' => 'Project Management & Collaboration',
                'description' => 'Kelola proyek, Kanban Board, Sprint, Timeline, Dokumentasi CMS, SLA, Whiteboard, dan diskusi tim.',
                'icon' => 'fa-solid fa-layer-group',
                'accent' => 'primary',
                'sections' => [
                    [
                        'section_title' => 'Navigate Project',
                        'modules' => [
                            [
                                'title' => 'Dashboard Workspace',
                                'description' => 'Ringkasan KPI, progres lintas proyek, dan distribusi status tugas.',
                                'route' => 'workspace.dashboard',
                                'icon' => 'fa-solid fa-chart-pie',
                                'permission' => 'workspace.dashboard.view',
                            ],
                            [
                                'title' => 'Kanban Project',
                                'description' => 'Portofolio seluruh proyek, timeline, dan pengaturan role proyek.',
                                'route' => 'workspace.kanban-project',
                                'icon' => 'fa-solid fa-layer-group',
                                'permission' => 'workspace.kanban-project.view',
                            ],
                            [
                                'title' => 'Kanban Task',
                                'description' => 'Papan tugas harian, sprint analytics, dan kolaborasi per proyek.',
                                'route' => 'workspace.kanban-task',
                                'icon' => 'fa-solid fa-table-columns',
                                'permission' => 'workspace.kanban-task.view',
                            ],
                            [
                                'title' => 'Calendar & Timeline',
                                'description' => 'Jadwal milestone dan Gantt timeline seluruh proyek.',
                                'route' => 'workspace.calendar-timeline',
                                'icon' => 'fa-solid fa-calendar-days',
                                'permission' => 'workspace.calendar-timeline.view',
                            ],
                            [
                                'title' => 'Teams',
                                'description' => 'Manajemen anggota tim dan peran kolaborasi proyek.',
                                'route' => 'workspace.teams',
                                'icon' => 'fa-solid fa-user-group',
                                'permission' => 'workspace.teams.view',
                            ],
                            [
                                'title' => 'SLA Tracking',
                                'description' => 'Pemantauan kepatuhan SLA per proyek dan prioritas tugas.',
                                'route' => 'workspace.sla',
                                'icon' => 'fa-solid fa-stopwatch-20',
                                'permission' => 'workspace.sla.view',
                            ],
                            [
                                'title' => 'Whiteboard Studio',
                                'description' => 'Kanvas sketsa arsitektur dan brainstorming tim.',
                                'route' => 'workspace.board',
                                'icon' => 'fa-solid fa-chalkboard-user',
                                'permission' => 'workspace.board.view',
                            ],
                        ],
                    ],
                    [
                        'section_title' => 'Documentation & CMS',
                        'modules' => [
                            [
                                'title' => 'BRD',
                                'description' => 'Business Requirement Document lintas proyek.',
                                'route' => 'workspace.documentation.brd',
                                'icon' => 'fa-solid fa-file-invoice',
                                'permission' => 'workspace.documentation.brd.view',
                            ],
                            [
                                'title' => 'FSD',
                                'description' => 'Functional Specification Document.',
                                'route' => 'workspace.documentation.fsd',
                                'icon' => 'fa-solid fa-file-code',
                                'permission' => 'workspace.documentation.fsd.view',
                            ],
                            [
                                'title' => 'PRD',
                                'description' => 'Product Requirement Document.',
                                'route' => 'workspace.documentation.prd',
                                'icon' => 'fa-solid fa-rectangle-list',
                                'permission' => 'workspace.documentation.prd.view',
                            ],
                            [
                                'title' => 'ERD',
                                'description' => 'Entity Relationship Diagram & rancangan skema database.',
                                'route' => 'workspace.documentation.erd',
                                'icon' => 'fa-solid fa-diagram-project',
                                'permission' => 'workspace.documentation.erd.view',
                            ],
                            [
                                'title' => 'Blueprints',
                                'description' => 'Cetak biru arsitektur sistem dan integrasi.',
                                'route' => 'workspace.documentation.blueprints',
                                'icon' => 'fa-solid fa-cubes-stacked',
                                'permission' => 'workspace.documentation.blueprints.view',
                            ],
                            [
                                'title' => 'Tracking Version',
                                'description' => 'Riwayat versi perubahan dokumen per proyek.',
                                'route' => 'workspace.documentation.tracking-version',
                                'icon' => 'fa-solid fa-code-compare',
                                'permission' => 'workspace.documentation.tracking-version.view',
                            ],
                            [
                                'title' => 'Document Templates',
                                'description' => 'Master template CMS untuk standar penulisan dokumen.',
                                'route' => 'workspace.documentation.document-templates',
                                'icon' => 'fa-solid fa-wand-magic-sparkles',
                                'permission' => 'workspace.documentation.templates.view',
                            ],
                        ],
                    ],
                    [
                        'section_title' => 'Status & Komunikasi',
                        'modules' => [
                            [
                                'title' => 'Category Status',
                                'description' => 'Filter cepat tugas berdasarkan status To Do, In Progress, Review, dan Completed.',
                                'route' => 'workspace.category-status',
                                'icon' => 'fa-solid fa-list-check',
                                'permission' => 'workspace.category-status.view',
                            ],
                            [
                                'title' => 'Team Messages',
                                'description' => 'Pesan langsung dan koordinasi antar anggota tim.',
                                'route' => 'workspace.messages',
                                'icon' => 'fa-solid fa-comments',
                                'permission' => 'workspace.messages.view',
                            ],
                        ],
                    ],
                ],
            ],
            'cardstock' => [
                'key' => 'cardstock',
                'entry_route' => 'cardstock.entry',
                'title' => 'Cardstock',
                'subtitle' => 'WMS Scanner & Inventory Control',
                'description' => 'Terminal scanner barcode counting gudang, validasi data scan, laporan stok, dan audit log mutasi.',
                'icon' => 'fa-solid fa-barcode',
                'accent' => 'success',
                'sections' => [
                    [
                        'section_title' => 'Terminal Scanning',
                        'modules' => [
                            [
                                'title' => 'Scanner (IN / OUT)',
                                'description' => 'Terminal counting picker untuk pemindaian barcode dan input qty multi-UoM.',
                                'route' => 'cardstock.scanner',
                                'icon' => 'fa-solid fa-qrcode',
                                'permission' => 'cardstock.scanner.view',
                                'badge' => 'LIVE',
                            ],
                        ],
                    ],
                    [
                        'section_title' => 'Monitoring & Manajemen',
                        'modules' => [
                            [
                                'title' => 'Dashboard Inventory',
                                'description' => 'Analisis rekapitulasi stok tervalidasi per cabang, lokasi, dan SKU.',
                                'route' => 'cardstock.dashboard',
                                'icon' => 'fa-solid fa-chart-pie',
                                'permission' => 'cardstock.dashboard.view',
                            ],
                            [
                                'title' => 'Manage Data Scan',
                                'description' => 'Monitoring sesi counting, revisi qty, validasi/reject, dan evaluasi cut-off.',
                                'route' => 'cardstock.scans',
                                'icon' => 'fa-solid fa-list-check',
                                'permission' => 'cardstock.scans.view',
                            ],
                            [
                                'title' => 'Log Mutasi Stok',
                                'description' => 'Jejak audit trail perubahan transaksi counting dan status validasi.',
                                'route' => 'cardstock.mutations',
                                'icon' => 'fa-solid fa-right-left',
                                'permission' => 'cardstock.mutations.view',
                            ],
                        ],
                    ],
                ],
            ],
            'monitoring' => [
                'key' => 'monitoring',
                'entry_route' => 'monitoring.entry',
                'title' => 'Monitoring',
                'subtitle' => 'Infrastructure, Database & Audit Logs',
                'description' => 'Pantau performa server, traffic API, kapasitas database produksi, domain/SSL, dan log sistem.',
                'icon' => 'fa-solid fa-sliders',
                'accent' => 'info',
                'sections' => [
                    [
                        'section_title' => 'General',
                        'modules' => [
                            [
                                'title' => 'Monitoring Dashboard',
                                'description' => 'Ringkasan telemetri infrastruktur dan kesehatan layanan.',
                                'route' => 'monitoring.dashboard',
                                'icon' => 'fa-solid fa-gauge-high',
                                'permission' => 'monitoring.dashboard.view',
                            ],
                        ],
                    ],
                    [
                        'section_title' => 'Live Infrastructure',
                        'modules' => [
                            [
                                'title' => 'Network Dashboard',
                                'description' => 'Pantauan ringkas status jaringan, ping latency, dan node aktif.',
                                'route' => 'monitoring.network.dashboard',
                                'icon' => 'fa-solid fa-chart-pie',
                                'permission' => 'monitoring.dashboard.view',
                            ],
                            [
                                'title' => 'Server & Specs',
                                'description' => 'Inventaris spesifikasi server dan status operasional host.',
                                'route' => 'monitoring.servers',
                                'icon' => 'fa-solid fa-server',
                                'permission' => 'monitoring.servers.view',
                            ],
                            [
                                'title' => 'Traffic & Network',
                                'description' => 'Uji endpoint API, headers/payload, dan pantauan latency.',
                                'route' => 'monitoring.traffic',
                                'icon' => 'fa-solid fa-chart-line',
                                'permission' => 'monitoring.traffic.view',
                            ],
                            [
                                'title' => 'Domains & SSL',
                                'description' => 'Pantauan domain, masa berlaku SSL, dan sinkronisasi proyek.',
                                'route' => 'monitoring.domains',
                                'icon' => 'fa-solid fa-globe',
                                'permission' => 'monitoring.domains.view',
                            ],
                        ],
                    ],
                    [
                        'section_title' => 'Database & Storage',
                        'modules' => [
                            [
                                'title' => 'Database Dashboard',
                                'description' => 'Statistik kapasitas tabel produksi dan eksekusi SP collector.',
                                'route' => 'monitoring.database.dashboard',
                                'icon' => 'fa-solid fa-database',
                                'permission' => 'monitoring.database.view',
                            ],
                            [
                                'title' => 'Konfig Koneksi',
                                'description' => 'Pengaturan koneksi server database target (SQL Server, PostgreSQL, MySQL).',
                                'route' => 'monitoring.database.connections',
                                'icon' => 'fa-solid fa-server',
                                'permission' => 'monitoring.database.view',
                            ],
                            [
                                'title' => 'Konfig Database',
                                'description' => 'Registrasi daftar database target pada masing-masing server.',
                                'route' => 'monitoring.database.sources',
                                'icon' => 'fa-solid fa-database',
                                'permission' => 'monitoring.database.view',
                            ],
                            [
                                'title' => 'Konfig SP',
                                'description' => 'Template Stored Procedure untuk sinkronisasi statistik kapasitas.',
                                'route' => 'monitoring.database.sp-templates',
                                'icon' => 'fa-solid fa-code',
                                'permission' => 'monitoring.database.view',
                            ],
                        ],
                    ],
                    [
                        'section_title' => 'System & Audit Logs',
                        'modules' => [
                            [
                                'title' => 'Log Model',
                                'description' => 'Audit trail perubahan data model (CREATE, UPDATE, DELETE) beserta diff JSON.',
                                'route' => 'monitoring.logs.models',
                                'icon' => 'fa-solid fa-cubes-stacked',
                                'permission' => 'monitoring.logs.models.view',
                            ],
                            [
                                'title' => 'Log Services',
                                'description' => 'Riwayat eksekusi pipeline service dan status pemrosesan.',
                                'route' => 'monitoring.logs.services',
                                'icon' => 'fa-solid fa-gears',
                                'permission' => 'monitoring.logs.services.view',
                            ],
                            [
                                'title' => 'Log Login',
                                'description' => 'Catatan aktivitas login, IP address, dan user agent pengguna.',
                                'route' => 'monitoring.logs.logins',
                                'icon' => 'fa-solid fa-right-to-bracket',
                                'permission' => 'monitoring.logs.logins.view',
                            ],
                        ],
                    ],
                    [
                        'section_title' => 'System Architecture',
                        'modules' => [
                            [
                                'title' => 'Architecture & DB Map',
                                'description' => 'Dokumentasi live pemetaan 5 koneksi database domain, Eloquent Model, relasi Intra/Cross-DB, dan 3-Tier Services Pipeline.',
                                'route' => 'monitoring.architecture',
                                'icon' => 'fa-solid fa-diagram-project',
                                'permission' => 'monitoring.dashboard.view',
                            ],
                        ],
                    ],
                ],
            ],
            'setting' => [
                'key' => 'setting',
                'entry_route' => 'setting.entry',
                'title' => 'Settings',
                'subtitle' => 'Account & Global Workspace Configuration',
                'description' => 'Pengaturan profil akun pribadi, keamanan kata sandi, dan kustomisasi tampilan UI sidebar.',
                'icon' => 'fa-solid fa-gear',
                'accent' => 'secondary',
                'sections' => [
                    [
                        'section_title' => 'Personal Account',
                        'modules' => [
                            [
                                'title' => 'Account Information',
                                'description' => 'Kelola informasi profil pengguna dan foto avatar akun.',
                                'route' => 'setting.account',
                                'icon' => 'fa-regular fa-id-badge',
                                'permission' => 'setting.account.view',
                            ],
                            [
                                'title' => 'Account Security',
                                'description' => 'Perbarui kata sandi akun dan pantau riwayat login terakhir.',
                                'route' => 'setting.account-security',
                                'icon' => 'fa-solid fa-user-shield',
                                'permission' => 'setting.account-security.view',
                            ],
                        ],
                    ],
                    [
                        'section_title' => 'General Settings',
                        'modules' => [
                            [
                                'title' => 'UI View Templating',
                                'description' => 'Atur tema warna, jenis font, dan gaya tampilan Secondary Sidebar per App.',
                                'route' => 'setting.ui-templating',
                                'icon' => 'fa-solid fa-palette',
                                'permission' => 'setting.ui-templating.view',
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * Ambil metadata sebuah App dari katalog (atau null jika tidak dikenal).
     *
     * @return array<string, mixed>|null
     */
    public static function appMeta(string $appKey): ?array
    {
        return self::catalog()[$appKey] ?? null;
    }

    /**
     * Kembalikan URL entry point resmi sebuah App (misal /master, /cardstock, /setting).
     */
    public static function entryUrl(string $appKey): string
    {
        $meta = self::appMeta($appKey);
        if ($meta && ! empty($meta['entry_route'])) {
            return route($meta['entry_route']);
        }

        return route('applauncher.index');
    }

    /**
     * Peta prioritas [permission => route_name] per App (diturunkan dari catalog()).
     *
     * @return array<string, array<string, string>>
     */
    public static function map(): array
    {
        $result = [];
        foreach (self::catalog() as $appKey => $meta) {
            $pairs = [];
            foreach ($meta['sections'] ?? [] as $section) {
                foreach ($section['modules'] ?? [] as $mod) {
                    $perm = $mod['permission'] ?? null;
                    $routeName = $mod['route'] ?? null;
                    if ($perm && $routeName && ! isset($pairs[$perm])) {
                        $pairs[$perm] = $routeName;
                    }
                }
            }
            $result[$appKey] = $pairs;
        }

        return $result;
    }

    /**
     * Daftar seluruh permission `.view` milik sebuah App.
     *
     * @return array<int, string>
     */
    public static function permissionsFor(string $appKey): array
    {
        return array_keys(self::map()[$appKey] ?? []);
    }

    /**
     * Mengembalikan daftar section beserta modul yang BOLEH diakses user pada App tertentu.
     *
     * Digunakan oleh `AppLauncherController::appEntry()` untuk merender halaman App Entry Point
     * (`/master`, `/workspace`, `/cardstock`, `/monitoring`, `/setting`).
     * - Role `super admin` otomatis meloloskan seluruh modul.
     * - User non-super-admin dicek per modul melalui `$user->can($permission)` (Spatie Gate).
     * - Section yang tidak memiliki satu pun modul terizinkan otomatis dibuang agar
     *   judul section kosong tidak pernah muncul di UI.
     *
     * @return array<int, array{section_title: string, modules: array<int, array<string, mixed>>}>
     */
    public static function accessibleSectionsFor(?Authenticatable $user, string $appKey): array
    {
        $meta = self::appMeta($appKey);
        if (! $meta || ! $user) {
            return [];
        }

        // Super admin bypass seluruh pengecekan permission modul
        $isSuperAdmin = method_exists($user, 'hasRole') && $user->hasRole('super admin');
        $sections = [];

        foreach ($meta['sections'] ?? [] as $section) {
            $visibleModules = [];
            foreach ($section['modules'] ?? [] as $mod) {
                $perm = $mod['permission'] ?? null;
                $allowed = $isSuperAdmin
                    || $perm === null
                    || (method_exists($user, 'can') && $user->can($perm));

                // Hanya masukkan modul yang diizinkan beserta URL route finalnya
                if ($allowed) {
                    $mod['url'] = route($mod['route']);
                    $visibleModules[] = $mod;
                }
            }

            // Hanya sertakan section yang memiliki minimal 1 modul terizinkan
            if (! empty($visibleModules)) {
                $sections[] = [
                    'section_title' => $section['section_title'],
                    'modules' => $visibleModules,
                ];
            }
        }

        return $sections;
    }

    /**
     * Mengembalikan nama route pertama yang boleh diakses user untuk App tertentu (atau null).
     */
    public static function resolveRouteName(?Authenticatable $user, string $appKey): ?string
    {
        $entries = self::map()[$appKey] ?? [];
        if (empty($entries) || ! $user) {
            return null;
        }

        $isSuperAdmin = method_exists($user, 'hasRole') && $user->hasRole('super admin');
        if ($isSuperAdmin) {
            return (string) reset($entries);
        }

        foreach ($entries as $permission => $routeName) {
            if (method_exists($user, 'can') && $user->can($permission)) {
                return $routeName;
            }
        }

        return null;
    }

    /**
     * Mengembalikan URL final landing pertama yang boleh diakses user untuk App tertentu.
     */
    public static function resolveUrl(?Authenticatable $user, string $appKey, ?string $fallbackRoute = null): string
    {
        $routeName = self::resolveRouteName($user, $appKey);
        if ($routeName !== null) {
            return route($routeName);
        }

        if ($fallbackRoute !== null) {
            return route($fallbackRoute);
        }

        return route('applauncher.index');
    }

    /**
     * Memeriksa apakah user memiliki minimal 1 modul yang boleh diakses pada App tertentu.
     */
    public static function canAccessApp(?Authenticatable $user, string $appKey): bool
    {
        return self::resolveRouteName($user, $appKey) !== null;
    }
}
