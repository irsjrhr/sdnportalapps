<?php

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    protected $connection = 'db_sdnprojectmanagement';

    public function up(): void
    {
        SqlServerScriptRunner::run('01_core_rbac_logging/db_sdnprojectmanagement_rename_permission_module_to_module.sql', $this->connection);
    }

    public function down(): void
    {
        // Forward-only SQL Server DDL script: 01_core_rbac_logging/db_sdnprojectmanagement_rename_permission_module_to_module.sql
    }
};