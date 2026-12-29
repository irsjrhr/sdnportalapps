<?php

namespace Database\Seeders\sql_postgree;

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Seeder;

class MonitoringSeeder extends Seeder
{
    protected string $connection = 'db_monitoring';

    public function run(): void
    {
        PostgresScriptRunner::run('03_db_monitoring/db_sdnportalapps_monitoring_seed.sql', $this->connection);
    }
}