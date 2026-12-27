<?php

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    protected $connection = 'pqsql_db_sdnportalapps';

    public function up(): void
    {
        PostgresScriptRunner::run('04_documentation_cms/db_sdnportalapps_documents_file_columns_alter.sql', $this->connection);
    }

    public function down(): void
    {
        // Forward-only PostgreSQL DDL script: 04_documentation_cms/db_sdnportalapps_documents_file_columns_alter.sql
    }
};