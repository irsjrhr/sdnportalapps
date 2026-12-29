<?php

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    protected $connection = 'db_logging';

    public function up(): void
    {
        PostgresScriptRunner::run('05_db_logging/db_sdnportalapps_monitoring_logs_ddl.sql', $this->connection);
    }

    public function down(): void
    {
        // Forward-only PostgreSQL DDL script: 07_monitoring/db_sdnportalapps_monitoring_logs_ddl.sql
    }
};