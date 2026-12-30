<?php

namespace Database\Seeders\sql_postgree;

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Seeder;

class WorkspaceProjectGovernanceSeeder extends Seeder
{
    protected string $connection = 'db_workspace';

    public function run(): void
    {
        PostgresScriptRunner::run(
            '02_db_workspace/projects/db_sdnportalapps_workspace_project_governance_seed.sql',
            $this->connection
        );
    }
}
