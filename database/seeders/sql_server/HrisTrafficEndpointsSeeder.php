<?php

namespace Database\Seeders\sql_server;

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Seeder;

class HrisTrafficEndpointsSeeder extends Seeder
{
    protected string $connection = 'db_sdnprojectmanagement';

    public function run(): void
    {
        SqlServerScriptRunner::run('07_monitoring/seed_hris_traffic_endpoints.sql', $this->connection);
    }
}