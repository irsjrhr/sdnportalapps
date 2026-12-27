<?php

namespace Database\Seeders\sql_postgree;

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Seeder;

class ReconSndZhProjectSeeder extends Seeder
{
    protected string $connection = 'pqsql_db_sdnportalapps';

    public function run(): void
    {
        PostgresScriptRunner::run('02_workspace_projects/db_sdnportalapps_recon_snd_zh_project_seed.sql', $this->connection);
    }
}