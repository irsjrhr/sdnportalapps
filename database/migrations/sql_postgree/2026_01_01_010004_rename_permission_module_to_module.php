<?php

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    protected $connection = 'pqsql-dbsdnprojectmanagement';

    public function up(): void
    {
        PostgresScriptRunner::run('01_core_rbac_logging/db_sdnprojectmanagement_rename_permission_module_to_module.sql', $this->connection);
    }

    public function down(): void
    {
        // Forward-only PostgreSQL DDL script: 01_core_rbac_logging/db_sdnprojectmanagement_rename_permission_module_to_module.sql
    }
};