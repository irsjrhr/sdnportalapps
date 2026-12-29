<?php

namespace Database\Seeders\sql_postgree;

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Seeder;

class MasterHrSeeder extends Seeder
{
    protected string $connection = 'db_core';

    public function run(): void
    {
        PostgresScriptRunner::run('01_db_core/master_hr/db_sdnportalapps_master_hr_seed.sql', $this->connection);
    }
}
