<?php

namespace Database\Seeders\sql_postgree;

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Seeder;

class KanbanProjectSeeder extends Seeder
{
    protected string $connection = 'db_workspace';

    public function run(): void
    {
        PostgresScriptRunner::run('02_db_workspace/projects/db_sdnportalapps_kanban_project_seed.sql', $this->connection);
    }
}