<?php

namespace Database\Seeders\sql_postgree;

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Seeder;

class BlueprintEnterpriseTemplateSeeder extends Seeder
{
    protected string $connection = 'db_workspace';

    public function run(): void
    {
        PostgresScriptRunner::run('02_db_workspace/cms_templates_seed/db_sdnportalapps_blueprint_enterprise_template_seed.sql', $this->connection);
    }
}