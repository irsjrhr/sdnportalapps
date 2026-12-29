<?php

declare(strict_types=1);

namespace App\Services\MonitoringServices\BusinessClass;

use App\Services\Core\Pattern\BaseBusinessService;
use App\Services\Core\Pattern\ResponseContract;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use ReflectionClass;
use ReflectionMethod;

class MonitoringArchitectureService extends BaseBusinessService
{
    /**
     * Metadata label & warna badge per koneksi domain.
     *
     * @var array<string, array{label: string, scope: string, badge: string, icon: string}>
     */
    private const CONNECTION_META = [
        'db_core' => [
            'label' => 'Core Domain',
            'scope' => 'Auth, Spatie RBAC, Master HR & Organisasi, Settings',
            'badge' => 'primary',
            'icon' => 'fa-solid fa-shield-halved',
        ],
        'db_cardstock' => [
            'label' => 'Cardstock Domain',
            'scope' => 'Master SKU/UoM/Barcode, Kategori, Saldo Awal, Scanner & Mutasi',
            'badge' => 'success',
            'icon' => 'fa-solid fa-barcode',
        ],
        'db_workspace' => [
            'label' => 'Workspace Domain',
            'scope' => 'Projects, Tasks, Documentation CMS, Teams, SLA, Whiteboard, Project RBAC',
            'badge' => 'info',
            'icon' => 'fa-solid fa-layer-group',
        ],
        'db_monitoring' => [
            'label' => 'Monitoring Domain',
            'scope' => 'Domains, Servers, Traffic API, Database Explorer',
            'badge' => 'warning',
            'icon' => 'fa-solid fa-heart-pulse',
        ],
        'db_logging' => [
            'label' => 'Logging Domain',
            'scope' => 'System Audit & Activity Logs (log_models, log_services, log_logins)',
            'badge' => 'secondary',
            'icon' => 'fa-solid fa-clock-rotate-left',
        ],
    ];

    /**
     * Mengambil pemetaan live koneksi database, model (+ relasi Intra/Cross-DB), dan services pipeline.
     */
    public function get_data(): array
    {
        $filterConn = trim((string) $this->getPayloadValue('connection', ''));
        $filterSearch = strtolower(trim((string) $this->getPayloadValue('search', '')));

        // 1. Discover semua koneksi DB yang terkonfigurasi
        $connections = $this->discoverConnections();

        // 2. Discover semua Eloquent Model + koneksi + tabel + live count + relasi
        $allModels = $this->discoverModels($connections);

        // Index model short-name & FQCN -> connection untuk deteksi Intra-DB vs Cross-DB
        $modelConnMap = [];
        foreach ($allModels as $m) {
            $modelConnMap[$m['fqcn']] = $m['connection'];
            $modelConnMap[$m['name']] = $m['connection'];
        }

        // Lengkapi status Intra-DB vs Cross-DB pada setiap relasi model
        $crossDbRelationCount = 0;
        foreach ($allModels as &$m) {
            foreach ($m['relations'] as &$rel) {
                $targetConn = $modelConnMap[$rel['target_fqcn']] ?? $modelConnMap[$rel['target']] ?? null;
                $rel['target_connection'] = $targetConn;
                $rel['is_cross_db'] = $targetConn !== null && $targetConn !== $m['connection'];
                if ($rel['is_cross_db']) {
                    $crossDbRelationCount++;
                }
            }
            unset($rel);
        }
        unset($m);

        // Hitung jumlah model per koneksi
        foreach ($connections as $connKey => &$cInfo) {
            $cInfo['model_count'] = count(array_filter($allModels, fn ($m) => $m['connection'] === $connKey));
        }
        unset($cInfo);

        // 3. Discover semua BusinessClass Services + Facade + Models + Connections
        $allServices = $this->discoverServices($modelConnMap);

        // Hitung jumlah service yang menyentuh tiap koneksi
        foreach ($connections as $connKey => &$cInfo) {
            $cInfo['service_count'] = count(array_filter(
                $allServices,
                fn ($s) => in_array($connKey, $s['connections'], true)
            ));
        }
        unset($cInfo);

        // 4. Terapkan filter submit-only (connection & search)
        $models = array_values(array_filter($allModels, function ($m) use ($filterConn, $filterSearch) {
            if ($filterConn !== '' && $m['connection'] !== $filterConn) {
                return false;
            }
            if ($filterSearch !== '') {
                $haystack = strtolower(implode(' ', [
                    $m['name'],
                    $m['domain'],
                    $m['connection'],
                    $m['database'],
                    $m['table'],
                    implode(' ', array_column($m['relations'], 'name')),
                    implode(' ', array_column($m['relations'], 'target')),
                ]));

                return str_contains($haystack, $filterSearch);
            }

            return true;
        }));

        $services = array_values(array_filter($allServices, function ($s) use ($filterConn, $filterSearch) {
            if ($filterConn !== '' && ! in_array($filterConn, $s['connections'], true)) {
                return false;
            }
            if ($filterSearch !== '') {
                $haystack = strtolower(implode(' ', [
                    $s['name'],
                    $s['facade'],
                    $s['domain'],
                    implode(' ', $s['connections']),
                    implode(' ', $s['models']),
                    implode(' ', $s['read_methods']),
                    implode(' ', $s['write_methods']),
                ]));

                return str_contains($haystack, $filterSearch);
            }

            return true;
        }));

        $onlineConnections = count(array_filter($connections, fn ($c) => $c['online']));
        $crossDbServices = count(array_filter($allServices, fn ($s) => $s['is_cross_db']));

        return ResponseContract::success_ok('Peta arsitektur services, model, dan database dimuat.', [
            'kpis' => [
                'total_connections' => count($connections),
                'online_connections' => $onlineConnections,
                'total_models' => count($allModels),
                'total_services' => count($allServices),
                'cross_db_relations' => $crossDbRelationCount,
                'cross_db_services' => $crossDbServices,
            ],
            'connections' => $connections,
            'models' => $models,
            'services' => $services,
            'filters' => [
                'connection' => $filterConn,
                'search' => $filterSearch,
            ],
        ]);
    }

    /**
     * Memindai koneksi database aktif di config/database.php beserta live ping & jumlah tabel.
     *
     * @return array<string, array<string, mixed>>
     */
    private function discoverConnections(): array
    {
        $configured = (array) config('database.connections', []);
        $result = [];

        foreach ($configured as $connName => $cfg) {
            // Abaikan koneksi stub bawaan Laravel (sqlite, mysql, mariadb, pgsql, sqlsrv)
            if (! isset(self::CONNECTION_META[$connName]) && ! str_starts_with($connName, 'db_')) {
                continue;
            }

            $meta = self::CONNECTION_META[$connName] ?? [
                'label' => strtoupper($connName),
                'scope' => 'Koneksi database kustom',
                'badge' => 'dark',
                'icon' => 'fa-solid fa-database',
            ];

            $driver = (string) ($cfg['driver'] ?? 'unknown');
            $online = false;
            $tableCount = 0;
            $error = null;

            try {
                $db = DB::connection($connName);
                $db->select('SELECT 1');
                $online = true;

                if ($driver === 'pgsql') {
                    $schema = (string) ($cfg['search_path'] ?? 'public');
                    $row = $db->selectOne(
                        'SELECT COUNT(*) AS cnt FROM pg_tables WHERE schemaname = ?',
                        [$schema]
                    );
                    $tableCount = (int) ($row->cnt ?? 0);
                } elseif ($driver === 'sqlsrv') {
                    $row = $db->selectOne("SELECT COUNT(*) AS cnt FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_TYPE = 'BASE TABLE'");
                    $tableCount = (int) ($row->cnt ?? 0);
                }
            } catch (\Throwable $e) {
                $error = $e->getMessage();
            }

            $result[$connName] = [
                'name' => $connName,
                'label' => $meta['label'],
                'scope' => $meta['scope'],
                'badge' => $meta['badge'],
                'icon' => $meta['icon'],
                'driver' => $driver,
                'host' => (string) ($cfg['host'] ?? '-'),
                'port' => (string) ($cfg['port'] ?? '-'),
                'database' => (string) ($cfg['database'] ?? '-'),
                'is_default' => config('database.default') === $connName,
                'online' => $online,
                'table_count' => $tableCount,
                'model_count' => 0,
                'service_count' => 0,
                'error' => $error,
            ];
        }

        return $result;
    }

    /**
     * Memindai seluruh Eloquent Model di app/Models/* beserta tabel, koneksi, jumlah baris, dan relasi.
     *
     * @param  array<string, array<string, mixed>>  $connections
     * @return array<int, array<string, mixed>>
     */
    private function discoverModels(array $connections): array
    {
        $modelsPath = app_path('Models');
        if (! File::isDirectory($modelsPath)) {
            return [];
        }

        $rows = [];
        $defaultConn = (string) config('database.default', 'db_core');

        foreach (File::allFiles($modelsPath) as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }

            $relPath = str_replace(['/', '\\'], '\\', $file->getRelativePathname());
            $fqcn = 'App\\Models\\' . preg_replace('/\.php$/', '', $relPath);
            if (! class_exists($fqcn)) {
                continue;
            }

            $ref = new ReflectionClass($fqcn);
            if ($ref->isAbstract() || ! $ref->isSubclassOf(Model::class)) {
                continue;
            }

            /** @var Model $instance */
            $instance = $ref->newInstanceWithoutConstructor();
            $connName = $instance->getConnectionName() ?: $defaultConn;
            $tableName = $instance->getTable();
            $domain = explode('\\', $relPath)[0] ?? 'Core';

            $rowCount = null;
            if (($connections[$connName]['online'] ?? false) === true) {
                try {
                    $rowCount = DB::connection($connName)->table($tableName)->count();
                } catch (\Throwable) {
                    $rowCount = null;
                }
            }

            $relations = $this->parseModelRelations($ref);

            $rows[] = [
                'domain' => $domain,
                'name' => $ref->getShortName(),
                'fqcn' => $fqcn,
                'connection' => $connName,
                'badge' => $connections[$connName]['badge'] ?? 'secondary',
                'database' => $connections[$connName]['database'] ?? '-',
                'table' => $tableName,
                'row_count' => $rowCount,
                'relations' => $relations,
            ];
        }

        usort($rows, fn ($a, $b) => [$a['connection'], $a['domain'], $a['name']] <=> [$b['connection'], $b['domain'], $b['name']]);

        return $rows;
    }

    /**
     * Mengekstrak deklarasi relasi Eloquent (belongsTo, hasMany, hasOne, belongsToMany, morphTo)
     * menggunakan ReflectionMethod per-method (O(n), bebas regex backtracking).
     *
     * @param  ReflectionClass<Model>  $ref
     * @return array<int, array<string, mixed>>
     */
    private function parseModelRelations(ReflectionClass $ref): array
    {
        $filePath = $ref->getFileName();
        if (! $filePath || ! File::exists($filePath)) {
            return [];
        }

        $content = File::get($filePath);
        $lines = preg_split('/\R/', $content) ?: [];
        $namespace = $ref->getNamespaceName();

        // Peta alias use statements -> FQCN
        $imports = [];
        if (preg_match_all('/^use\s+([A-Za-z0-9_\\\\]+)(?:\s+as\s+([A-Za-z0-9_]+))?;/m', $content, $m, PREG_SET_ORDER)) {
            foreach ($m as $imp) {
                $full = $imp[1];
                $alias = $imp[2] ?? basename(str_replace('\\', '/', $full));
                $imports[$alias] = $full;
            }
        }

        $relations = [];
        foreach ($ref->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
            if ($method->getDeclaringClass()->getName() !== $ref->getName()) {
                continue;
            }
            if ($method->isStatic() || $method->getNumberOfRequiredParameters() > 0) {
                continue;
            }

            $start = $method->getStartLine();
            $end = $method->getEndLine();
            if ($start === false || $end === false || $end < $start) {
                continue;
            }

            $body = implode("\n", array_slice($lines, $start - 1, $end - $start + 1));
            if (! preg_match('/\$this->(belongsTo|hasMany|hasOne|belongsToMany|hasManyThrough|morphTo|morphMany)\s*\(([^;]*)/', $body, $rm)) {
                continue;
            }

            $relType = $rm[1];
            $args = $rm[2];
            $targetShort = 'Dynamic';
            $targetFqcn = '';

            if (preg_match('/([A-Za-z0-9_\\\\]+)::class/', $args, $cm)) {
                $rawClass = ltrim($cm[1], '\\');
                if (str_contains($rawClass, '\\')) {
                    $targetFqcn = $rawClass;
                    $targetShort = basename(str_replace('\\', '/', $rawClass));
                } elseif (isset($imports[$rawClass])) {
                    $targetFqcn = $imports[$rawClass];
                    $targetShort = $rawClass;
                } else {
                    $targetFqcn = $namespace . '\\' . $rawClass;
                    $targetShort = $rawClass;
                }
            }

            $relations[] = [
                'name' => $method->getName(),
                'type' => $relType,
                'target' => $targetShort,
                'target_fqcn' => $targetFqcn,
                'target_connection' => null,
                'is_cross_db' => false,
            ];
        }

        return $relations;
    }

    /**
     * Memindai seluruh BusinessClass Services + Facade + Models & koneksi DB yang digunakan.
     *
     * @param  array<string, string>  $modelConnMap
     * @return array<int, array<string, mixed>>
     */
    private function discoverServices(array $modelConnMap): array
    {
        $servicesPath = app_path('Services');
        if (! File::isDirectory($servicesPath)) {
            return [];
        }

        $rows = [];
        foreach (File::allFiles($servicesPath) as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }

            $relPath = str_replace(['/', '\\'], '/', $file->getRelativePathname());
            if (! str_contains($relPath, '/BusinessClass/') || ! str_ends_with($relPath, 'Service.php')) {
                continue;
            }

            $fqcn = 'App\\Services\\' . str_replace('/', '\\', preg_replace('/\.php$/', '', $relPath));
            if (! class_exists($fqcn)) {
                continue;
            }

            $ref = new ReflectionClass($fqcn);
            if ($ref->isAbstract()) {
                continue;
            }

            $domain = explode('/', $relPath)[0] ?? 'Core';
            $serviceName = $ref->getShortName();
            $facadeGuess = preg_replace('/Service$/', 'Facade', $serviceName);
            $facadePath = app_path("Services/{$domain}/FaceCade/{$facadeGuess}.php");
            $facadeName = File::exists($facadePath) ? $facadeGuess : '—';

            $content = File::get($file->getPathname());

            // Model yang di-import
            $usedModels = [];
            $touchedConns = [];
            if (preg_match_all('/^use\s+(App\\\\Models\\\\[A-Za-z0-9_\\\\]+);/m', $content, $mm)) {
                foreach ($mm[1] as $mFqcn) {
                    $short = basename(str_replace('\\', '/', $mFqcn));
                    $usedModels[] = $short;
                    if (isset($modelConnMap[$mFqcn])) {
                        $touchedConns[] = $modelConnMap[$mFqcn];
                    }
                }
            }

            // Koneksi eksplisit DB::connection('...') / Schema::connection('...')
            if (preg_match_all('/(?:DB|Schema)::connection\(\s*[\'"]([a-zA-Z0-9_]+)[\'"]\s*\)/', $content, $cm)) {
                foreach ($cm[1] as $cName) {
                    $touchedConns[] = $cName;
                }
            }

            $usedModels = array_values(array_unique($usedModels));
            $touchedConns = array_values(array_unique($touchedConns));
            sort($touchedConns);

            // Daftar public method Read (get_*) vs Write
            $readMethods = [];
            $writeMethods = [];
            foreach ($ref->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
                if ($method->getDeclaringClass()->getName() !== $fqcn) {
                    continue;
                }
                $mName = $method->getName();
                if (str_starts_with($mName, '__') || $method->isStatic()) {
                    continue;
                }
                if (str_starts_with($mName, 'get_')) {
                    $readMethods[] = $mName;
                } else {
                    $writeMethods[] = $mName;
                }
            }

            $rows[] = [
                'domain' => $domain,
                'name' => $serviceName,
                'facade' => $facadeName,
                'models' => $usedModels,
                'connections' => $touchedConns,
                'is_cross_db' => count($touchedConns) > 1,
                'read_methods' => $readMethods,
                'write_methods' => $writeMethods,
            ];
        }

        usort($rows, fn ($a, $b) => [$a['domain'], $a['name']] <=> [$b['domain'], $b['name']]);

        return $rows;
    }
}
