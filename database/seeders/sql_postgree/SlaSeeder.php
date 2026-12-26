<?php

namespace Database\Seeders\sql_postgree;

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Seeder;

class SlaSeeder extends Seeder
{
    protected string $connection = 'pqsql-dbsdnprojectmanagement';

    public function run(): void
    {
        PostgresScriptRunner::run('06_master_sla/db_sdnprojectmanagement_sla_seed.sql', $this->connection);
    }
}