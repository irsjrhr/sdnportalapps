<?php

namespace Database\Seeders\sql_postgree;

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Seeder;

class ReconSuiteTemplatesSeeder extends Seeder
{
    protected string $connection = 'pqsql-dbsdnprojectmanagement';

    public function run(): void
    {
        PostgresScriptRunner::run('05_cms_templates_seed/db_sdnprojectmanagement_recon_suite_templates_seed.sql', $this->connection);
    }
}