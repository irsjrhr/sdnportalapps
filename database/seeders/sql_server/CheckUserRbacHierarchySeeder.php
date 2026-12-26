<?php

namespace Database\Seeders\sql_server;

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Seeder;

class CheckUserRbacHierarchySeeder extends Seeder
{
    protected string $connection = 'db_sdnprojectmanagement';

    public function run(): void
    {
        SqlServerScriptRunner::run('01_core_rbac_logging/db_sdnprojectmanagement_check_user_rbac_hierarchy.sql', $this->connection);
    }
}