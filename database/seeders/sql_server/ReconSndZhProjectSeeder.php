<?php

namespace Database\Seeders\sql_server;

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Seeder;

class ReconSndZhProjectSeeder extends Seeder
{
    protected string $connection = 'sqlsrv_db_sdnportalapps';

    public function run(): void
    {
        SqlServerScriptRunner::run('02_workspace_projects/db_sdnportalapps_recon_snd_zh_project_seed.sql', $this->connection);
    }
}