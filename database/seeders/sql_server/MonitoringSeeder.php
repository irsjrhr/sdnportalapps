<?php

namespace Database\Seeders\sql_server;

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Seeder;

class MonitoringSeeder extends Seeder
{
    protected string $connection = 'sqlsrv_db_sdnportalapps';

    public function run(): void
    {
        SqlServerScriptRunner::run('07_monitoring/db_sdnportalapps_monitoring_seed.sql', $this->connection);
    }
}