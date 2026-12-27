<?php

namespace Database\Seeders\sql_postgree;

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Seeder;

class SlaSeeder extends Seeder
{
    protected string $connection = 'pqsql_db_sdnportalapps';

    public function run(): void
    {
        PostgresScriptRunner::run('06_master_sla/db_sdnportalapps_sla_seed.sql', $this->connection);
    }
}