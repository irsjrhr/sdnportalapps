<?php

namespace Database\Seeders\sql_server;

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Seeder;

class PrdMiddlewareTemplateSeeder extends Seeder
{
    protected string $connection = 'db_sdnprojectmanagement';

    public function run(): void
    {
        SqlServerScriptRunner::run('05_cms_templates_seed/db_sdnprojectmanagement_prd_middleware_template_seed.sql', $this->connection);
    }
}