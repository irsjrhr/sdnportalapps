<?php

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    protected $connection = 'db_workspace';

    public function up(): void
    {
        SqlServerScriptRunner::run('06_master_sla/db_sdnportalapps_sla_ddl.sql', $this->connection);
    }

    public function down(): void
    {
        // Forward-only SQL Server DDL script: 06_master_sla/db_sdnportalapps_sla_ddl.sql
    }
};