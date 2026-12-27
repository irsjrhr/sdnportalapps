<?php

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    protected $connection = 'sqlsrv_db_sdnportalapps';

    public function up(): void
    {
        SqlServerScriptRunner::run('04_documentation_cms/db_sdnportalapps_documents_file_columns_alter.sql', $this->connection);
    }

    public function down(): void
    {
        // Forward-only SQL Server DDL script: 04_documentation_cms/db_sdnportalapps_documents_file_columns_alter.sql
    }
};