<?php

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    protected $connection = 'db_monitoring';

    public function up(): void
    {
        PostgresScriptRunner::run('03_db_monitoring/db_sdnportalapps_monitoring_ddl.sql', $this->connection);
    }

    public function down(): void
    {
        // Forward-only PostgreSQL DDL script: 07_monitoring/db_sdnportalapps_monitoring_ddl.sql
    }
};