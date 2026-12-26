<?php

namespace Database\Seeders\sql_server;

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Seeder;

class WorkspaceSeeder extends Seeder
{
    protected string $connection = 'db_sdnprojectmanagement';

    public function run(): void
    {
        SqlServerScriptRunner::run('02_workspace_projects/db_sdnprojectmanagement_workspace_seed.sql', $this->connection);
    }
}