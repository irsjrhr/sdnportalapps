<?php

namespace Database\Seeders\sql_server;

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Seeder;

class ReconSuiteTemplatesSeeder extends Seeder
{
    protected string $connection = 'sqlsrv_db_sdnportalapps';

    public function run(): void
    {
        SqlServerScriptRunner::run('05_cms_templates_seed/db_sdnportalapps_recon_suite_templates_seed.sql', $this->connection);
    }
}