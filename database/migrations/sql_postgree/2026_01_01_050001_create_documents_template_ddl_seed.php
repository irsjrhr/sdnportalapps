<?php

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    protected $connection = 'db_workspace';

    public function up(): void
    {
        PostgresScriptRunner::run('02_db_workspace/cms_templates_seed/db_sdnportalapps_documents_template_ddl_seed.sql', $this->connection);
    }

    public function down(): void
    {
        // Forward-only PostgreSQL DDL script: 05_cms_templates_seed/db_sdnportalapps_documents_template_ddl_seed.sql
    }
};