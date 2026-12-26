<?php

namespace Database\Seeders\sql_postgree;

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Seeder;

class SdnMiddlewareTrafficEndpointsSeeder extends Seeder
{
    protected string $connection = 'pqsql-dbsdnprojectmanagement';

    public function run(): void
    {
        PostgresScriptRunner::run('07_monitoring/seed_sdn_middleware_traffic_endpoints.sql', $this->connection);
    }
}