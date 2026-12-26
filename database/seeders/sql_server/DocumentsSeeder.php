<?php

namespace Database\Seeders\sql_server;

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Seeder;

class DocumentsSeeder extends Seeder
{
    protected string $connection = 'db_sdnprojectmanagement';

    public function run(): void
    {
        SqlServerScriptRunner::run('04_documentation_cms/db_sdnprojectmanagement_documents_seed.sql', $this->connection);
    }
}