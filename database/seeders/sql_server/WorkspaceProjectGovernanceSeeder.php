<?php

namespace Database\Seeders\sql_server;

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Seeder;

class WorkspaceProjectGovernanceSeeder extends Seeder
{
    protected string $connection = 'db_workspace';

    public function run(): void
    {
        SqlServerScriptRunner::run(
            '02_workspace_projects/db_sdnportalapps_workspace_project_governance_seed.sql',
            $this->connection
        );
    }
}
