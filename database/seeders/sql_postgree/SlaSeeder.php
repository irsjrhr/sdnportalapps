<?php

namespace Database\Seeders\sql_postgree;

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Seeder;

class SlaSeeder extends Seeder
{
    protected string $connection = 'db_workspace';

    public function run(): void
    {
        PostgresScriptRunner::run('02_db_workspace/master_sla/db_sdnportalapps_sla_seed.sql', $this->connection);
    }
}