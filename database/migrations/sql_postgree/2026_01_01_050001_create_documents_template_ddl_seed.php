<?php

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    protected $connection = 'pqsql_db_sdnportalapps';

    public function up(): void
    {
        PostgresScriptRunner::run('05_cms_templates_seed/db_sdnportalapps_documents_template_ddl_seed.sql', $this->connection);
    }

    public function down(): void
    {
        // Forward-only PostgreSQL DDL script: 05_cms_templates_seed/db_sdnportalapps_documents_template_ddl_seed.sql
    }
};