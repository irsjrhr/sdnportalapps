<?php

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    protected $connection = 'sqlsrv_db_sdnportalapps';

    public function up(): void
    {
        SqlServerScriptRunner::run('01_core_rbac_logging/db_sdnportalapps_permission_module_ddl.sql', $this->connection);
    }

    public function down(): void
    {
        // Forward-only SQL Server DDL script: 01_core_rbac_logging/db_sdnportalapps_permission_module_ddl.sql
    }
};