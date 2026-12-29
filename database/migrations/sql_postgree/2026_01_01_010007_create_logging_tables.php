<?php

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    protected $connection = 'db_logging';

    public function up(): void
    {
        PostgresScriptRunner::run('05_db_logging/db_sdnportalapps_logging_ddl.sql', $this->connection);
    }

    public function down(): void
    {
        // Forward-only PostgreSQL DDL script: 01_core_rbac_logging/db_sdnportalapps_logging_ddl.sql
    }
};
