<?php

namespace Database\Seeders\sql_server;

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Seeder;

class SdnMiddlewareTrafficEndpointsSeeder extends Seeder
{
    protected string $connection = 'db_sdnprojectmanagement';

    public function run(): void
    {
        SqlServerScriptRunner::run('07_monitoring/seed_sdn_middleware_traffic_endpoints.sql', $this->connection);
    }
}