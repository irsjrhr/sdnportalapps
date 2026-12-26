<?php

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    protected $connection = 'pqsql-dbsdnprojectmanagement';

    public function up(): void
    {
        PostgresScriptRunner::run('07_monitoring/db_sdnprojectmanagement_monitoring_logs_ddl.sql', $this->connection);
    }

    public function down(): void
    {
        // Forward-only PostgreSQL DDL script: 07_monitoring/db_sdnprojectmanagement_monitoring_logs_ddl.sql
    }
};