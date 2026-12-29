<?php

namespace Database\Seeders\sql_postgree;

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Seeder;

class OmniInvoiceAiProjectSeeder extends Seeder
{
    protected string $connection = 'db_workspace';

    public function run(): void
    {
        PostgresScriptRunner::run('02_db_workspace/projects/db_sdnportalapps_omniinvoice_ai_project_seed.sql', $this->connection);
    }
}