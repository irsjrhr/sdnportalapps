<?php

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    protected $connection = 'db_workspace';

    public function up(): void
    {
        PostgresScriptRunner::run('02_db_workspace/project_authorization/db_sdnportalapps_rename_role_has_permission_ddl.sql', $this->connection);
    }

    public function down(): void
    {
        // Forward-only PostgreSQL DDL script: 03_project_authorization/db_sdnportalapps_rename_role_has_permission_ddl.sql
    }
};