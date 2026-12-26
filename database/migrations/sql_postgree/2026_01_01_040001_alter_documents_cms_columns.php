<?php

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    protected $connection = 'pqsql-dbsdnprojectmanagement';

    public function up(): void
    {
        PostgresScriptRunner::run('04_documentation_cms/db_sdnprojectmanagement_documents_cms_alter.sql', $this->connection);
    }

    public function down(): void
    {
        // Forward-only PostgreSQL DDL script: 04_documentation_cms/db_sdnprojectmanagement_documents_cms_alter.sql
    }
};