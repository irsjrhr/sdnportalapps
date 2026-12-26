<?php

namespace Database\Seeders\sql_postgree;

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Seeder;

class ProjectAuthSeeder extends Seeder
{
    protected string $connection = 'pqsql-dbsdnprojectmanagement';

    public function run(): void
    {
        PostgresScriptRunner::run('03_project_authorization/db_sdnprojectmanagement_project_auth_seed.sql', $this->connection);
    }
}