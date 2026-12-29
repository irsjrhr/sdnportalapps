<?php

namespace Database\Seeders\sql_postgree;

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Seeder;

class HrisTrafficEndpointsSeeder extends Seeder
{
    protected string $connection = 'db_monitoring';

    public function run(): void
    {
        PostgresScriptRunner::run('03_db_monitoring/seed_hris_traffic_endpoints.sql', $this->connection);
    }
}