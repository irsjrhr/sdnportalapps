<?php

namespace Database\Seeders\sql_postgree;

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Seeder;

class OmniInvoiceAiProjectSeeder extends Seeder
{
    protected string $connection = 'pqsql-dbsdnprojectmanagement';

    public function run(): void
    {
        PostgresScriptRunner::run('02_workspace_projects/db_sdnprojectmanagement_omniinvoice_ai_project_seed.sql', $this->connection);
    }
}