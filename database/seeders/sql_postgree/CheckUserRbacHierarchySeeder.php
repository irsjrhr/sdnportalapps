<?php

namespace Database\Seeders\sql_postgree;

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Seeder;

class CheckUserRbacHierarchySeeder extends Seeder
{
    protected string $connection = 'pqsql_db_sdnportalapps';

    public function run(): void
    {
        PostgresScriptRunner::run('01_core_rbac_logging/db_sdnportalapps_check_user_rbac_hierarchy.sql', $this->connection);
    }
}