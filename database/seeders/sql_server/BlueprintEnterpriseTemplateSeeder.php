<?php

namespace Database\Seeders\sql_server;

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Seeder;

class BlueprintEnterpriseTemplateSeeder extends Seeder
{
    protected string $connection = 'sqlsrv_db_sdnportalapps';

    public function run(): void
    {
        SqlServerScriptRunner::run('05_cms_templates_seed/db_sdnportalapps_blueprint_enterprise_template_seed.sql', $this->connection);
    }
}