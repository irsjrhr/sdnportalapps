<?php

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    protected $connection = 'db_sdnprojectmanagement';

    public function up(): void
    {
        SqlServerScriptRunner::run('05_cms_templates_seed/db_sdnprojectmanagement_documents_template_ddl_seed.sql', $this->connection);
    }

    public function down(): void
    {
        // Forward-only SQL Server DDL script: 05_cms_templates_seed/db_sdnprojectmanagement_documents_template_ddl_seed.sql
    }
};