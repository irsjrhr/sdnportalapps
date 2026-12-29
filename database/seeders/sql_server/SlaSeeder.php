<?php

namespace Database\Seeders\sql_server;

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Seeder;

class SlaSeeder extends Seeder
{
    protected string $connection = 'db_workspace';

    public function run(): void
    {
        SqlServerScriptRunner::run('06_master_sla/db_sdnportalapps_sla_seed.sql', $this->connection);
    }
}