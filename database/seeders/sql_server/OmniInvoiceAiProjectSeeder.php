<?php

namespace Database\Seeders\sql_server;

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Seeder;

class OmniInvoiceAiProjectSeeder extends Seeder
{
    protected string $connection = 'db_sdnprojectmanagement';

    public function run(): void
    {
        SqlServerScriptRunner::run('02_workspace_projects/db_sdnprojectmanagement_omniinvoice_ai_project_seed.sql', $this->connection);
    }
}