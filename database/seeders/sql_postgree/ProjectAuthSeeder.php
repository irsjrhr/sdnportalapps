<?php

namespace Database\Seeders\sql_postgree;

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Seeder;

class ProjectAuthSeeder extends Seeder
{
    protected string $connection = 'db_workspace';

    public function run(): void
    {
        PostgresScriptRunner::run('02_db_workspace/project_authorization/db_sdnportalapps_project_auth_seed.sql', $this->connection);
    }
}