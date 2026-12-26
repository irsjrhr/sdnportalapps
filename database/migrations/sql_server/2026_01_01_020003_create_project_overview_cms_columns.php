<?php

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    protected $connection = 'db_sdnprojectmanagement';

    public function up(): void
    {
        SqlServerScriptRunner::run('02_workspace_projects/db_sdnprojectmanagement_project_overview_cms_ddl.sql', $this->connection);
    }

    public function down(): void
    {
        // Forward-only SQL Server DDL script: 02_workspace_projects/db_sdnprojectmanagement_project_overview_cms_ddl.sql
    }
};