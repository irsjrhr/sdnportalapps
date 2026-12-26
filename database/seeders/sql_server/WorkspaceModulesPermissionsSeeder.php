<?php

namespace Database\Seeders\sql_server;

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Seeder;

class WorkspaceModulesPermissionsSeeder extends Seeder
{
    protected string $connection = 'db_sdnprojectmanagement';

    public function run(): void
    {
        SqlServerScriptRunner::run('01_core_rbac_logging/db_sdnprojectmanagement_workspace_modules_permissions_seed.sql', $this->connection);
    }
}