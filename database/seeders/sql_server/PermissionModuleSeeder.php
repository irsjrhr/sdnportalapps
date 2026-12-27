<?php

namespace Database\Seeders\sql_server;

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Seeder;

class PermissionModuleSeeder extends Seeder
{
    protected string $connection = 'sqlsrv_db_sdnportalapps';

    public function run(): void
    {
        SqlServerScriptRunner::run('01_core_rbac_logging/db_sdnportalapps_permission_module_seed.sql', $this->connection);
    }
}