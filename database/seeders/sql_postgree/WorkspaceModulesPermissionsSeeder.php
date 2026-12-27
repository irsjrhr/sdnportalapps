<?php

namespace Database\Seeders\sql_postgree;

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Seeder;

class WorkspaceModulesPermissionsSeeder extends Seeder
{
    protected string $connection = 'pqsql_db_sdnportalapps';

    public function run(): void
    {
        PostgresScriptRunner::run('01_core_rbac_logging/db_sdnportalapps_workspace_modules_permissions_seed.sql', $this->connection);
    }
}