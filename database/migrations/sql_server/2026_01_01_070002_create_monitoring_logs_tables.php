<?php

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    protected $connection = 'sqlsrv_db_sdnportalapps';

    public function up(): void
    {
        SqlServerScriptRunner::run('07_monitoring/db_sdnportalapps_monitoring_logs_ddl.sql', $this->connection);
    }

    public function down(): void
    {
        // Forward-only SQL Server DDL script: 07_monitoring/db_sdnportalapps_monitoring_logs_ddl.sql
    }
};