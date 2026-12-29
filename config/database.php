<?php

use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Default Database Connection Name
    |--------------------------------------------------------------------------
    |
    | Here you may specify which of the database connections below you wish
    | to use as your default connection for database operations. This is
    | the connection which will be utilized unless another connection
    | is explicitly specified when you execute a query / statement.
    |
    */

    'default' => env('DB_CONNECTION', 'db_core'),

    /*
    |--------------------------------------------------------------------------
    | Database Connections
    |--------------------------------------------------------------------------
    |
    | Below are all of the database connections defined for your application.
    | An example configuration is provided for each database system which
    | is supported by Laravel. You're free to add / remove connections.
    |
    */

    'connections' => [


        // =====================================================================
        // DOMAIN CONNECTIONS (Modular Monolith — Database-per-Bounded-Context)
        // =====================================================================

        // 1. Core Domain: Auth, Spatie RBAC, Master HR & Organisasi, Settings
        'db_core' => [
            'driver' => env('DB_CORE_DRIVER', 'pgsql'),
            'url' => env('PGSQL_DB_URL'),
            'host' => env('PGSQL_DB_HOST', '127.0.0.1'),
            'port' => env('PGSQL_DB_PORT', '5432'),
            'database' => env('PGSQL_CORE_DB_DATABASE', 'db_sdnportalapps'),
            'username' => env('PGSQL_DB_USERNAME', 'postgres'),
            'password' => env('PGSQL_DB_PASSWORD', ''),
            'charset' => env('PGSQL_DB_CHARSET', 'utf8'),
            'prefix' => '',
            'prefix_indexes' => true,
            'search_path' => env('PGSQL_DB_SCHEMA', 'public'),
            'sslmode' => env('PGSQL_DB_SSLMODE', 'prefer'),
        ],

        // 2. Cardstock Domain: Master SKU/UoM/Barcode, Kategori, Saldo Awal, Scanner & Mutasi
        'db_cardstock' => [
            'driver' => env('DB_CARDSTOCK_DRIVER', 'pgsql'),
            'url' => env('PGSQL_DB_URL'),
            'host' => env('PGSQL_CARDSTOCK_DB_HOST', env('PGSQL_DB_HOST', '127.0.0.1')),
            'port' => env('PGSQL_CARDSTOCK_DB_PORT', env('PGSQL_DB_PORT', '5432')),
            'database' => env('PGSQL_CARDSTOCK_DB_DATABASE', 'db_sdn_cardstock'),
            'username' => env('PGSQL_CARDSTOCK_DB_USERNAME', env('PGSQL_DB_USERNAME', 'postgres')),
            'password' => env('PGSQL_CARDSTOCK_DB_PASSWORD', env('PGSQL_DB_PASSWORD', '')),
            'charset' => env('PGSQL_DB_CHARSET', 'utf8'),
            'prefix' => '',
            'prefix_indexes' => true,
            'search_path' => env('PGSQL_DB_SCHEMA', 'public'),
            'sslmode' => env('PGSQL_DB_SSLMODE', 'prefer'),
        ],

        // 3. Workspace Domain: Projects, Tasks, Documentation CMS, Teams, SLA, Whiteboard, Project RBAC
        'db_workspace' => [
            'driver' => env('DB_WORKSPACE_DRIVER', 'pgsql'),
            'url' => env('PGSQL_DB_URL'),
            'host' => env('PGSQL_WORKSPACE_DB_HOST', env('PGSQL_DB_HOST', '127.0.0.1')),
            'port' => env('PGSQL_WORKSPACE_DB_PORT', env('PGSQL_DB_PORT', '5432')),
            'database' => env('PGSQL_WORKSPACE_DB_DATABASE', 'db_sdn_workspace'),
            'username' => env('PGSQL_WORKSPACE_DB_USERNAME', env('PGSQL_DB_USERNAME', 'postgres')),
            'password' => env('PGSQL_WORKSPACE_DB_PASSWORD', env('PGSQL_DB_PASSWORD', '')),
            'charset' => env('PGSQL_DB_CHARSET', 'utf8'),
            'prefix' => '',
            'prefix_indexes' => true,
            'search_path' => env('PGSQL_DB_SCHEMA', 'public'),
            'sslmode' => env('PGSQL_DB_SSLMODE', 'prefer'),
        ],

        // 4. Monitoring Domain: Domains, Servers, Traffic API, Database Explorer
        'db_monitoring' => [
            'driver' => env('DB_MONITORING_DRIVER', 'pgsql'),
            'url' => env('PGSQL_DB_URL'),
            'host' => env('PGSQL_MONITORING_DB_HOST', env('PGSQL_DB_HOST', '127.0.0.1')),
            'port' => env('PGSQL_MONITORING_DB_PORT', env('PGSQL_DB_PORT', '5432')),
            'database' => env('PGSQL_MONITORING_DB_DATABASE', 'db_sdn_monitoring'),
            'username' => env('PGSQL_MONITORING_DB_USERNAME', env('PGSQL_DB_USERNAME', 'postgres')),
            'password' => env('PGSQL_MONITORING_DB_PASSWORD', env('PGSQL_DB_PASSWORD', '')),
            'charset' => env('PGSQL_DB_CHARSET', 'utf8'),
            'prefix' => '',
            'prefix_indexes' => true,
            'search_path' => env('PGSQL_DB_SCHEMA', 'public'),
            'sslmode' => env('PGSQL_DB_SSLMODE', 'prefer'),
        ],

        // 5. Logging Domain: System Audit & Activity Logs (log_models, log_services, log_logins)
        'db_logging' => [
            'driver' => env('DB_LOGGING_DRIVER', 'pgsql'),
            'url' => env('PGSQL_DB_URL'),
            'host' => env('PGSQL_LOGGING_DB_HOST', env('PGSQL_DB_HOST', '127.0.0.1')),
            'port' => env('PGSQL_LOGGING_DB_PORT', env('PGSQL_DB_PORT', '5432')),
            'database' => env('PGSQL_LOGGING_DB_DATABASE', 'db_sdn_logging'),
            'username' => env('PGSQL_LOGGING_DB_USERNAME', env('PGSQL_DB_USERNAME', 'postgres')),
            'password' => env('PGSQL_LOGGING_DB_PASSWORD', env('PGSQL_DB_PASSWORD', '')),
            'charset' => env('PGSQL_DB_CHARSET', 'utf8'),
            'prefix' => '',
            'prefix_indexes' => true,
            'search_path' => env('PGSQL_DB_SCHEMA', 'public'),
            'sslmode' => env('PGSQL_DB_SSLMODE', 'prefer'),
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Migration Repository Table
    |--------------------------------------------------------------------------
    |
    | This table keeps track of all the migrations that have already run for
    | your application. Using this information, we can determine which of
    | the migrations on disk haven't actually been run on the database.
    |
    */

    'migrations' => [
        'table' => 'migrations',
        'update_date_on_publish' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Redis Databases
    |--------------------------------------------------------------------------
    |
    | Redis is an open source, fast, and advanced key-value store that also
    | provides a richer body of commands than a typical key-value system
    | such as Memcached. You may define your connection settings here.
    |
    */

    'redis' => [

        'client' => env('REDIS_CLIENT', 'phpredis'),

        'options' => [
            'cluster' => env('REDIS_CLUSTER', 'redis'),
            'prefix' => env('REDIS_PREFIX', Str::slug((string) env('APP_NAME', 'laravel')) . '-database-'),
            'persistent' => env('REDIS_PERSISTENT', false),
        ],

        'default' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_DB', '0'),
            'max_retries' => env('REDIS_MAX_RETRIES', 3),
            'backoff_algorithm' => env('REDIS_BACKOFF_ALGORITHM', 'decorrelated_jitter'),
            'backoff_base' => env('REDIS_BACKOFF_BASE', 100),
            'backoff_cap' => env('REDIS_BACKOFF_CAP', 1000),
        ],

        'cache' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_CACHE_DB', '1'),
            'max_retries' => env('REDIS_MAX_RETRIES', 3),
            'backoff_algorithm' => env('REDIS_BACKOFF_ALGORITHM', 'decorrelated_jitter'),
            'backoff_base' => env('REDIS_BACKOFF_BASE', 100),
            'backoff_cap' => env('REDIS_BACKOFF_CAP', 1000),
        ],

    ],
];
