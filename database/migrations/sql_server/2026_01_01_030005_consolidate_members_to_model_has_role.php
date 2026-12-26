<?php

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    protected $connection = 'db_sdnprojectmanagement';

    public function up(): void
    {
        SqlServerScriptRunner::run('03_project_authorization/db_sdnprojectmanagement_consolidate_members_to_model_has_role_ddl.sql', $this->connection);
    }

    public function down(): void
    {
        // Forward-only SQL Server DDL script: 03_project_authorization/db_sdnprojectmanagement_consolidate_members_to_model_has_role_ddl.sql
    }
};