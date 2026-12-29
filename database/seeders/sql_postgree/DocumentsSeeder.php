<?php

namespace Database\Seeders\sql_postgree;

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Seeder;

class DocumentsSeeder extends Seeder
{
    protected string $connection = 'db_workspace';

    public function run(): void
    {
        PostgresScriptRunner::run('02_db_workspace/documentation_cms/db_sdnportalapps_documents_seed.sql', $this->connection);
    }
}