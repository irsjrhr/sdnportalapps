<?php

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    protected $connection = 'db_workspace';

    public function up(): void
    {
        PostgresScriptRunner::run('02_db_workspace/documentation_cms/db_sdnportalapps_cms_templates_doctype_ddl.sql', $this->connection);
    }

    public function down(): void
    {
        // Forward-only PostgreSQL DDL script: 04_documentation_cms/db_sdnportalapps_cms_templates_doctype_ddl.sql
    }
};