<?php

namespace Database\Seeders\sql_postgree;

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Seeder;

class ConcatAppSlugPermissionsSeeder extends Seeder
{
    protected string $connection = 'pqsql-dbsdnprojectmanagement';

    public function run(): void
    {
        PostgresScriptRunner::run('01_core_rbac_logging/db_sdnprojectmanagement_concat_app_slug_permissions.sql', $this->connection);
    }
}